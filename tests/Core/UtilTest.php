<?php

namespace Tests\Core;

use Http\Discovery\Psr17FactoryDiscovery;
use OursPrivacy\Core\Util;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @coversNothing
 */
#[CoversNothing]
class UtilTest extends TestCase
{
    #[Test]
    public function testMapRecursive(): void
    {
        $cases = [
            [
                [],
                [],
                static fn ($v) => $v,
            ],
            [
                ['a' => null, 'b' => [null, null], 'c' => ['d' => null, 'e' => 0], 'f' => ['g' => null]],
                ['b' => [null, null], 'c' => ['e' => 0], 'f' => []],
                static fn ($vs) => is_array($vs) && !array_is_list($vs) ? array_filter($vs, callback: static fn ($v) => !is_null($v)) : $vs,
            ],
            [
                ['a' => null, 'b' => 2, 'c' => true, 'd' => [1, 2]],
                ['a' => null, 'b' => '2', 'c' => true, 'd' => ['1', '2']],
                static fn ($v) => is_bool($v) || is_numeric($v) ? Util::strVal($v) : $v,
            ],
        ];

        foreach ($cases as [$input, $expected, $xform]) {
            $actual = Util::mapRecursive($xform, value: $input);
            $this->assertEquals($expected, $actual);
        }
    }

    #[Test]
    public function testRemoveOmitted(): void
    {
        $input = [
            'omitted' => null,
            'map' => ['a' => null, 'b' => ['c' => null, 'd' => 0]],
            'list' => [null, 1],
            'empty' => [],
            'false' => false,
            'explicit' => null,
        ];

        $this->assertSame(
            [
                'map' => ['a' => null, 'b' => ['c' => null, 'd' => 0]],
                'list' => [null, 1],
                'empty' => [],
                'false' => false,
            ],
            Util::removeOmitted($input),
        );
        $this->assertSame(
            [
                'map' => ['a' => null, 'b' => ['c' => null, 'd' => 0]],
                'list' => [null, 1],
                'empty' => [],
                'false' => false,
                'explicit' => null,
            ],
            Util::removeOmitted($input, explicitNulls: ['explicit']),
        );
    }

    #[Test]
    public function testJoinUri(): void
    {
        $factory = Psr17FactoryDiscovery::findUriFactory();
        $base = $factory->createUri('http://localhost');
        $cases = [
            [
                '',
                [],
                'http://localhost',
            ],
            [
                'dog',
                [],
                'http://localhost/dog',
            ],
            [
                '',
                ['dog' => 'dog'],
                'http://localhost?dog=dog',
            ],
            [
                '',
                ['dog' => ['dog']],
                'http://localhost?dog[0]=dog',
            ],
            [
                '',
                ['dog' => [true, false]],
                'http://localhost?dog[0]=true&dog[1]=false',
            ],
            [
                '',
                ['dog' => ['dog' => ['dog']]],
                'http://localhost?dog[dog][0]=dog',
            ],
        ];

        foreach ($cases as [$path, $query, $output]) {
            $expected = $factory->createUri($output);
            $actual = Util::joinUri($base, path: $path, query: $query);
            $this->assertEquals($expected, $actual);
        }
    }

    #[Test]
    public function testJoinUriIgnoresATrailingSlashOnTheBase(): void
    {
        $factory = Psr17FactoryDiscovery::findUriFactory();
        $cases = [
            ['http://localhost/', 'track', 'http://localhost/track'],
            ['http://localhost/api/v1', 'track', 'http://localhost/api/v1/track'],
            ['http://localhost/api/v1/', 'track', 'http://localhost/api/v1/track'],
            ['http://localhost/api/v1/', '/track', 'http://localhost/track'],
            ['http://localhost/api/v1/', 'https://example.com/api/v1/track', 'https://example.com/api/v1/track'],
        ];

        foreach ($cases as [$base, $path, $expected]) {
            $this->assertSame($expected, (string) Util::joinUri($factory->createUri($base), path: $path));
        }
    }

    #[Test]
    public function testParsePathEncodesParamsAsOneSegment(): void
    {
        $cases = [
            ['../../track?x=1', 'a/..%2F..%2Ftrack%3Fx%3D1'],
            ['a b', 'a/a%20b'],
            ['a/b', 'a/a%2Fb'],
            ['...', 'a/...'],
            ['%2E%2E', 'a/%252E%252E'],
        ];

        foreach ($cases as [$param, $expected]) {
            $this->assertSame($expected, Util::parsePath(['a/%1$s', $param]));
        }
    }

    #[Test]
    public function testParsePathRejectsDotSegments(): void
    {
        foreach (['.', '..'] as $param) {
            try {
                Util::parsePath(['a/%1$s', $param]);
                $this->fail("Expected a rejection for {$param}");
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }
}
