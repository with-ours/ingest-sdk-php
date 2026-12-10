<?php

namespace Tests\Conformance;

use Http\Discovery\Psr17FactoryDiscovery;
use Http\Discovery\Psr18ClientDiscovery;
use OursPrivacy\Core\BaseClient;
use OursPrivacy\Core\Exceptions\APIStatusException;
use OursPrivacy\Core\Exceptions\AuthenticationException;
use OursPrivacy\Core\Exceptions\BadRequestException;
use OursPrivacy\Core\Exceptions\InternalServerException;
use OursPrivacy\RequestOptions;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

/**
 * Shared error-handling cases, run against a local loopback server.
 *
 * @internal
 *
 * @coversNothing
 */
#[CoversNothing]
final class ErrorsTest extends TestCase
{
    private const ROUTER = <<<'ROUTER'
        <?php
        ini_set('default_mimetype', '');
        $respond = json_decode((string) file_get_contents(__DIR__.'/respond.json'), true, flags: JSON_THROW_ON_ERROR);
        http_response_code($respond['status']);
        foreach ($respond['headers'] as $name => $value) {
            header($name.': '.$value);
        }
        echo $respond['body'];
        ROUTER;

    private static string $directory = '';

    private static string $address = '';

    /** @var resource|null */
    private static $server;

    public static function setUpBeforeClass(): void
    {
        self::$directory = sys_get_temp_dir().DIRECTORY_SEPARATOR.'sdk-conformance-'.bin2hex(random_bytes(8));
        mkdir(self::$directory);
        file_put_contents(self::$directory.'/router.php', self::ROUTER);

        $probe = stream_socket_server('tcp://127.0.0.1:0');
        if (false === $probe) {
            throw new \RuntimeException('no free loopback port');
        }
        self::$address = (string) stream_socket_get_name($probe, false);
        fclose($probe);

        $null = '\\' === DIRECTORY_SEPARATOR ? 'NUL' : '/dev/null';
        $server = proc_open(
            [PHP_BINARY, '-S', self::$address, self::$directory.'/router.php'],
            [['pipe', 'r'], ['file', $null, 'w'], ['file', $null, 'w']],
            $pipes,
        );
        if (false === $server) {
            throw new \RuntimeException('the loopback server did not start');
        }
        self::$server = $server;

        $deadline = microtime(true) + 10;
        while (false === ($connection = @stream_socket_client('tcp://'.self::$address, timeout: 0.2))) {
            if (microtime(true) > $deadline) {
                throw new \RuntimeException('the loopback server did not listen');
            }
            usleep(20_000);
        }
        fclose($connection);
    }

    public static function tearDownAfterClass(): void
    {
        if (null !== self::$server) {
            proc_terminate(self::$server);
            proc_close(self::$server);
            self::$server = null;
        }
        foreach (['router.php', 'respond.json'] as $file) {
            @unlink(self::$directory.DIRECTORY_SEPARATOR.$file);
        }
        @rmdir(self::$directory);
    }

    #[Test]
    #[TestDox('GC-E5 an HTML 502 raises the server error and keeps its body')]
    public function testGCE05AnHtml502RaisesTheServerErrorAndKeepsItsBody(): void
    {
        $this->assertStatusError(
            respond: ['status' => 502, 'headers' => ['Content-Type' => 'text/html'], 'body' => "<html>\r\n<head><title>502 Bad Gateway</title></head>\r\n<body><h1>502 Bad Gateway</h1></body>\r\n</html>\r\n"],
            method: 'GET',
            error: InternalServerException::class,
            status: 502,
            body: null,
            rawBody: "<html>\r\n<head><title>502 Bad Gateway</title></head>\r\n<body><h1>502 Bad Gateway</h1></body>\r\n</html>\r\n",
            messageExcludes: [],
        );
    }

    #[Test]
    #[TestDox('GC-E5 an empty 500 raises the server error')]
    public function testGCE05AnEmpty500RaisesTheServerError(): void
    {
        $this->assertStatusError(
            respond: ['status' => 500, 'headers' => [], 'body' => ''],
            method: 'GET',
            error: InternalServerException::class,
            status: 500,
            body: null,
            rawBody: '',
            messageExcludes: [],
        );
    }

    #[Test]
    #[TestDox('GC-E5 a plain-text 401 raises the authentication error without printing its body')]
    public function testGCE05APlainText401RaisesTheAuthenticationErrorWithoutPrintingItsBody(): void
    {
        $this->assertStatusError(
            respond: ['status' => 401, 'headers' => ['Content-Type' => 'text/plain'], 'body' => 'Unauthorized: token=SENTINEL_SECRET_DO_NOT_LOG'],
            method: 'GET',
            error: AuthenticationException::class,
            status: 401,
            body: null,
            rawBody: 'Unauthorized: token=SENTINEL_SECRET_DO_NOT_LOG',
            messageExcludes: ['SENTINEL_SECRET_DO_NOT_LOG'],
        );
    }

    #[Test]
    #[TestDox('GC-E7 a JSON 400 raises the bad request error with its parsed and raw body')]
    public function testGCE07AJson400RaisesTheBadRequestErrorWithItsParsedAndRawBody(): void
    {
        $this->assertStatusError(
            respond: ['status' => 400, 'headers' => ['Content-Type' => 'application/json'], 'body' => '{"error":"Invalid event","details":"name is required"}'],
            method: 'GET',
            error: BadRequestException::class,
            status: 400,
            body: ['error' => 'Invalid event', 'details' => 'name is required'],
            rawBody: '{"error":"Invalid event","details":"name is required"}',
            messageExcludes: [],
        );
    }

    /**
     * @param array<string, mixed> $respond
     * @param class-string<APIStatusException> $error
     * @param list<string> $messageExcludes
     */
    private function assertStatusError(
        array $respond,
        string $method,
        string $error,
        int $status,
        mixed $body,
        string $rawBody,
        array $messageExcludes,
    ): void {
        file_put_contents(self::$directory.'/respond.json', json_encode($respond, JSON_THROW_ON_ERROR));

        $options = RequestOptions::with(
            transporter: Psr18ClientDiscovery::find(),
            uriFactory: Psr17FactoryDiscovery::findUriFactory(),
            requestFactory: Psr17FactoryDiscovery::findRequestFactory(),
            streamFactory: Psr17FactoryDiscovery::findStreamFactory(),
        );
        $client = new class(headers: [], baseUrl: 'http://'.self::$address, options: $options) extends BaseClient {};

        $thrown = null;

        try {
            $client->request($method, '/conformance', options: ['maxRetries' => 0]);
        } catch (\Throwable $e) {
            $thrown = $e;
        }

        if (!$thrown instanceof APIStatusException) {
            $this->fail(null === $thrown ? 'the call returned instead of raising' : $thrown::class.': '.$thrown->getMessage());
        }
        $this->assertInstanceOf($error, $thrown);
        $this->assertSame($status, $thrown->status);
        $this->assertSame($body, $thrown->body);
        $this->assertSame($rawBody, $thrown->rawBody);
        foreach ($messageExcludes as $text) {
            $this->assertStringNotContainsString($text, $thrown->getMessage());
        }
    }
}
