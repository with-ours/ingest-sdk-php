<?php

declare(strict_types=1);

namespace OursPrivacy\Core;

use OursPrivacy\Core\Contracts\BasePage;
use OursPrivacy\Core\Contracts\BaseResponse;
use OursPrivacy\Core\Contracts\BaseStream;
use OursPrivacy\Core\Conversion\Contracts\Converter;
use OursPrivacy\Core\Conversion\Contracts\ConverterSource;
use OursPrivacy\Core\Exceptions\APIConnectionException;
use OursPrivacy\Core\Exceptions\APIStatusException;
use OursPrivacy\Core\Exceptions\APITimeoutException;
use OursPrivacy\Core\Implementation\RawResponse;
use OursPrivacy\Core\Implementation\StreamingHttpClient;
use OursPrivacy\RequestOptions;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\UriInterface;

/**
 * @phpstan-import-type RequestOpts from \OursPrivacy\RequestOptions
 *
 * @phpstan-type NormalizedRequest = array{
 *   method: string,
 *   path: string,
 *   query: array<string,mixed>,
 *   headers: array<string,string|null|list<string>>,
 *   body: mixed,
 * }
 */
abstract class BaseClient
{
    protected UriInterface $baseUrl;

    /**
     * @internal
     *
     * @param array<string,string|int|list<string|int>|null> $headers
     */
    public function __construct(
        protected array $headers,
        string $baseUrl,
        protected ?string $idempotencyHeader = null,
        protected RequestOptions $options = new RequestOptions,
    ) {
        assert(!is_null($this->options->uriFactory));
        $this->baseUrl = $this->options->uriFactory->createUri($baseUrl);
    }

    /** @return array<string,mixed> */
    public function __debugInfo(): array
    {
        // @phpstan-ignore-next-line return.type
        return Util::redactSensitive(get_object_vars($this));
    }

    /**
     * @param string|list<mixed> $path
     * @param array<string,mixed> $query
     * @param array<string,mixed> $headers
     * @param string|int|list<string|int>|null $unwrap
     * @param class-string<BasePage<mixed>>|null $page
     * @param class-string<BaseStream<mixed>>|null $stream
     * @param RequestOptions|array<string,mixed>|null $options
     *
     * @return BaseResponse<mixed>
     */
    public function request(
        string $method,
        string|array $path,
        array $query = [],
        array $headers = [],
        mixed $body = null,
        string|int|array|null $unwrap = null,
        string|Converter|ConverterSource|null $convert = null,
        ?string $page = null,
        ?string $stream = null,
        RequestOptions|array|null $options = [],
    ): BaseResponse {
        [$req, $opts] = $this->buildRequest(
            method: $method,
            // @phpstan-ignore argument.type
            path: $path,
            query: $query,
            // @phpstan-ignore argument.type
            headers: $headers,
            body: $body,
            // @phpstan-ignore argument.type
            opts: $options,
        );
        ['method' => $method, 'path' => $uri, 'headers' => $headers, 'body' => $data] = $req;
        assert(!is_null($opts->requestFactory));

        $request = $opts->requestFactory->createRequest($method, uri: $uri);
        $request = Util::withSetHeaders($request, headers: $headers);
        $request = $this->transformRequest($request);

        // @phpstan-ignore-next-line argument.type
        $rsp = $this->sendRequest($opts, req: $request, data: $data, redirectCount: 0, retryCount: 0);

        // @phpstan-ignore-next-line argument.type
        return new RawResponse(client: $this, request: $request, response: $rsp, options: $opts, requestInfo: $req, unwrap: $unwrap, stream: $stream, page: $page, convert: $convert ?? 'null');
    }

    /**
     * @internal
     */
    protected function generateIdempotencyKey(): string
    {
        $hex = bin2hex(random_bytes(32));

        return "stainless-php-retry-{$hex}";
    }

    /**
     * @internal
     *
     * @param string|list<string> $path
     * @param array<string,mixed> $query
     * @param array<string,string|int|list<string|int>|null> $headers
     * @param RequestOpts|null $opts
     *
     * @return array{NormalizedRequest, RequestOptions}
     */
    protected function buildRequest(
        string $method,
        string|array $path,
        array $query,
        array $headers,
        mixed $body,
        RequestOptions|array|null $opts,
    ): array {
        $options = RequestOptions::parse($this->options, $opts);

        $parsedPath = Util::parsePath($path);

        /** @var array<string,mixed> $mergedQuery */
        $mergedQuery = [...$query, ...($options->extraQueryParams ?? [])];
        $uri = Util::joinUri($this->baseUrl, path: $parsedPath, query: $mergedQuery)->__toString();
        $idempotencyHeaders = $this->idempotencyHeader && !array_key_exists($this->idempotencyHeader, array: $headers)
            ? [$this->idempotencyHeader => $this->generateIdempotencyKey()]
            : [];

        /** @var array<string,string|list<string>|null> $mergedHeaders */
        $mergedHeaders = [
            ...$this->headers,
            ...$headers,
            ...($options->extraHeaders ?? []),
            ...$idempotencyHeaders,
        ];

        // Client-wide extra fields also reach GET requests, which carry no body.
        $extraBody = $options->extraBodyParams ?? null;
        if (!is_null($extraBody) && 'GET' !== strtoupper($method)) {
            $fields = $body ?? [];
            $named = static fn (mixed $value): bool => $value instanceof \stdClass || [] === $value || (is_array($value) && !array_is_list($value));
            if (!$named($fields) || !$named($extraBody)) {
                throw new \InvalidArgumentException('extraBodyParams can only be added to a body of named fields');
            }
            $body = (object) array_replace((array) $fields, (array) Conversion::dump('mixed', value: $extraBody));
        }

        $req = ['method' => strtoupper($method), 'path' => $uri, 'query' => $mergedQuery, 'headers' => $mergedHeaders, 'body' => $body];

        return [$req, $options];
    }

    protected function transformRequest(
        RequestInterface $request
    ): RequestInterface {
        return $request;
    }

    /**
     * @internal
     */
    protected function followRedirect(
        ResponseInterface $rsp,
        RequestInterface $req
    ): RequestInterface {
        $location = $rsp->getHeaderLine('Location');
        if (!$location) {
            throw new APIConnectionException($req, message: 'Redirection without Location header');
        }

        $uri = Util::joinUri($req->getUri(), path: $location);

        return $req->withUri($uri);
    }

    /**
     * @internal
     */
    protected function shouldRetry(
        RequestOptions $opts,
        int $retryCount,
        ?ResponseInterface $rsp
    ): bool {
        if ($retryCount >= $opts->maxRetries) {
            return false;
        }

        // No response means a connection error or timeout, which are retried.
        if (is_null($rsp)) {
            return true;
        }

        $code = $rsp->getStatusCode();
        if (408 == $code || 409 == $code || 429 == $code || $code >= 500) {
            return true;
        }

        return false;
    }

    /**
     * @internal
     */
    protected function retryDelay(
        RequestOptions $opts,
        int $retryCount,
        ?ResponseInterface $rsp
    ): float {
        if (!empty($header = $rsp?->getHeaderLine('retry-after'))) {
            if (is_numeric($header)) {
                return floatval($header);
            }

            try {
                $date = new \DateTimeImmutable($header);
                $span = $date->getTimestamp() - time();

                return max(0.0, $span);
            } catch (\Exception) {
                // Malformed dates throw \Exception before PHP 8.3; fall back to backoff.
            }
        }

        $scale = 2 ** $retryCount;
        $jitter = 1 - (0.25 * mt_rand() / mt_getrandmax());
        $naive = $opts->initialRetryDelay * $scale * $jitter;

        return max(0.0, min($naive, $opts->maxRetryDelay));
    }

    /**
     * @internal
     *
     * @param bool|int|float|string|resource|\Traversable<mixed,>|array<string,mixed>|null $data
     */
    protected function sendRequest(
        RequestOptions $opts,
        RequestInterface $req,
        mixed $data,
        int $retryCount,
        int $redirectCount,
    ): ResponseInterface {
        assert(null !== $opts->streamFactory && null !== $opts->transporter);

        /** @var RequestInterface */
        $req = $req->withHeader('X-Stainless-Retry-Count', strval($retryCount));
        $req = Util::withSetBody($opts->streamFactory, req: $req, body: $data);

        $transporter = Util::isStreamingRequest($req)
            ? ($opts->streamingTransporter ?? $opts->transporter)
            : $opts->transporter;

        $rsp = null;
        $err = null;

        try {
            if ($transporter instanceof StreamingHttpClient) {
                $rsp = $transporter->sendRequest($req, timeout: $opts->timeout);
            } elseif (is_a($transporter, '\GuzzleHttp\Client')) {
                // Match PSR-18 sendRequest(): error statuses are responses, not exceptions.
                $rsp = $transporter->send($req, ['timeout' => $opts->timeout, 'http_errors' => false]);
            } else {
                $rsp = $transporter->sendRequest($req);
            }
        } catch (ClientExceptionInterface $e) {
            $err = $e;
        }

        $code = $rsp?->getStatusCode();

        if ($code >= 300 && $code < 400) {
            if ($redirectCount >= 20) {
                throw new APIConnectionException($req, message: 'Maximum redirects exceeded');
            }

            $req = $this->followRedirect($rsp, req: $req);

            return $this->sendRequest($opts, req: $req, data: $data, retryCount: $retryCount, redirectCount: ++$redirectCount);
        }

        if ($code >= 400 || is_null($rsp)) {
            if (!$this->shouldRetry($opts, retryCount: $retryCount, rsp: $rsp)) {
                if (!is_null($rsp)) {
                    throw APIStatusException::from(request: $req, response: $rsp);
                }

                // PSR-18 has no timeout exception: check Guzzle's cURL errno 28,
                // Symfony's TimeoutExceptionInterface, then the message.
                for ($cause = $err; !is_null($cause); $cause = $cause->getPrevious()) {
                    $context = method_exists($cause, 'getHandlerContext') ? $cause->getHandlerContext() : null;
                    if (
                        (is_array($context) && 28 === ($context['errno'] ?? null))
                        || is_a($cause, 'Symfony\Contracts\HttpClient\Exception\TimeoutExceptionInterface')
                        || str_contains(strtolower($cause->getMessage()), 'timed out')
                    ) {
                        throw new APITimeoutException($req, previous: $err);
                    }
                }

                throw new APIConnectionException($req, previous: $err);
            }

            $seconds = $this->retryDelay($opts, retryCount: $retryCount, rsp: $rsp);
            $floor = floor($seconds);
            time_nanosleep((int) $floor, nanoseconds: (int) (($seconds - $floor) * 10 ** 9));

            return $this->sendRequest($opts, req: $req, data: $data, retryCount: ++$retryCount, redirectCount: $redirectCount);
        }

        return $rsp;
    }
}
