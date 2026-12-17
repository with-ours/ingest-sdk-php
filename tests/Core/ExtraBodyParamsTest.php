<?php

namespace Tests\Core;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Http\Discovery\Psr17FactoryDiscovery;
use OursPrivacy\Core\BaseClient;
use OursPrivacy\RequestOptions;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @coversNothing
 */
#[CoversNothing]
class ExtraBodyParamsTest extends TestCase
{
    #[Test]
    public function testAddsFieldsToTheBodyAndOverridesTheSameName(): void
    {
        $body = $this->sentBody('POST', (object) ['event' => 'a', 'token' => 't'], ['event' => 'b', 'extra' => ['x' => 1]]);

        $this->assertSame('{"event":"b","token":"t","extra":{"x":1}}', $body);
    }

    #[Test]
    public function testFormatsDatesAsTheNamedFieldsDo(): void
    {
        $date = new \DateTimeImmutable('2026-01-01T00:00:00Z');

        $this->assertSame(
            '{"at":"2026-01-01T00:00:00+00:00","nested":{"at":"2026-01-01T00:00:00+00:00"}}',
            $this->sentBody('POST', null, ['at' => $date, 'nested' => ['at' => $date]]),
        );
    }

    #[Test]
    public function testSendsFieldsWhenTheRequestHasNoBody(): void
    {
        $this->assertSame('{"extra":1}', $this->sentBody('POST', null, ['extra' => 1]));
    }

    #[Test]
    public function testLeavesTheBodyAloneWithoutExtraFields(): void
    {
        $this->assertSame('{"event":"a"}', $this->sentBody('POST', (object) ['event' => 'a'], null));
    }

    #[Test]
    public function testLeavesGetRequestsWithoutABody(): void
    {
        $this->assertSame('', $this->sentBody('GET', null, ['extra' => 1]));
    }

    #[Test]
    public function testRejectsABodyWithoutNamedFields(): void
    {
        foreach (['text', [1, 2]] as $body) {
            try {
                $this->sentBody('POST', $body, ['extra' => 1]);
                $this->fail('Expected a rejection');
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    private function sentBody(string $method, mixed $body, mixed $extraBodyParams): string
    {
        $mock = new MockHandler([new Response(200, ['Content-Type' => 'application/json'], '{}')]);

        $options = RequestOptions::with(
            transporter: new GuzzleClient(['handler' => HandlerStack::create($mock)]),
            uriFactory: Psr17FactoryDiscovery::findUriFactory(),
            requestFactory: Psr17FactoryDiscovery::findRequestFactory(),
            streamFactory: Psr17FactoryDiscovery::findStreamFactory(),
        );

        $client = new class(headers: ['Content-Type' => 'application/json'], baseUrl: 'http://localhost', options: $options) extends BaseClient {};
        $client->request($method, 'track', body: $body, options: ['extraBodyParams' => $extraBodyParams]);

        return (string) $mock->getLastRequest()?->getBody();
    }
}
