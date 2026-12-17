<?php

declare(strict_types=1);

namespace OursPrivacy;

use Http\Discovery\Psr17FactoryDiscovery;
use Http\Discovery\Psr18ClientDiscovery;
use OursPrivacy\Core\BaseClient;
use OursPrivacy\Core\Implementation\StreamingHttpClient;
use OursPrivacy\Core\Util;
use OursPrivacy\Services\BatchService;
use OursPrivacy\Services\ExperimentsService;
use OursPrivacy\Services\TrackService;
use OursPrivacy\Services\VisitorService;

/**
 * @phpstan-import-type RequestOpts from \OursPrivacy\RequestOptions
 */
class Client extends BaseClient
{
    public bool $baseUrlOverridden;

    /**
     * @api
     */
    public BatchService $batch;

    /**
     * @api
     */
    public TrackService $track;

    /**
     * @api
     */
    public VisitorService $visitor;

    /**
     * @api
     */
    public ExperimentsService $experiments;

    /**
     * @param RequestOpts|null $requestOptions
     */
    public function __construct(
        ?string $baseUrl = null,
        RequestOptions|array|null $requestOptions = null
    ) {
        $baseUrl ??= trim(Util::getenv('OURS_PRIVACY_BASE_URL') ?? '') ?: null;
        $this->baseUrlOverridden = !is_null($baseUrl);
        $baseUrl ??= 'https://api.oursprivacy.com/api/v1';

        $options = RequestOptions::parse(
            RequestOptions::with(
                uriFactory: Psr17FactoryDiscovery::findUriFactory(),
                streamFactory: Psr17FactoryDiscovery::findStreamFactory(),
                requestFactory: Psr17FactoryDiscovery::findRequestFactory(),
                transporter: Psr18ClientDiscovery::find(),
            ),
            $requestOptions,
        );

        if (is_null($options->streamingTransporter)) {
            assert(!is_null($options->transporter));
            $options->streamingTransporter = new StreamingHttpClient($options->transporter);
        }

        /** @var array<string, string|null> $headers */
        $headers = [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'User-Agent' => sprintf('ours-privacy/PHP %s', VERSION),
            'X-Stainless-Lang' => 'php',
            'X-Stainless-Package-Version' => VERSION,
            'X-Stainless-Arch' => Util::machtype(),
            'X-Stainless-OS' => Util::ostype(),
            'X-Stainless-Runtime' => php_sapi_name(),
            'X-Stainless-Runtime-Version' => phpversion(),
        ];

        $customHeadersEnv = Util::getenv('OURS_PRIVACY_CUSTOM_HEADERS');
        if (null !== $customHeadersEnv) {
            foreach (explode("\n", $customHeadersEnv) as $line) {
                $colon = strpos($line, ':');
                if (false !== $colon) {
                    $headers[trim(substr($line, 0, $colon))] = trim(substr($line, $colon + 1));
                }
            }
        }

        parent::__construct(
            headers: $headers,
            baseUrl: $baseUrl,
            options: $options
        );

        $this->batch = new BatchService($this);
        $this->track = new TrackService($this);
        $this->visitor = new VisitorService($this);
        $this->experiments = new ExperimentsService($this);
    }
}
