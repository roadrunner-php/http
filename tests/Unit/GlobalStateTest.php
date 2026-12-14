<?php

declare(strict_types=1);

namespace Spiral\RoadRunner\Tests\Http\Unit;

use Spiral\RoadRunner\Http\GlobalState;
use Spiral\RoadRunner\Http\Request;
use Testo\Assert;
use Testo\Data\DataProvider;
use Testo\Test;

#[Test]
final class GlobalStateTest
{
    /**
     * @return iterable<array{0: Request, 1: array<array-key, mixed>}>
     */
    public static function enrichServerVarsDataProvider(): iterable
    {
        yield [
            new Request(),
            [
                'REQUEST_URI'        => 'http://localhost',
                'REMOTE_ADDR'        => '127.0.0.1',
                'REQUEST_METHOD'     => 'GET',
                'HTTP_USER_AGENT'    => '',
                'HTTP_HOST'          => 'localhost',
            ],
        ];

        yield [
            new Request(uri: 'https://roadrunner.dev'),
            [
                'REQUEST_URI'        => 'https://roadrunner.dev',
                'REMOTE_ADDR'        => '127.0.0.1',
                'REQUEST_METHOD'     => 'GET',
                'HTTP_USER_AGENT'    => '',
                'HTTP_HOST'          => 'roadrunner.dev',
            ],
        ];

        yield [
            new Request(uri: 'https://roadrunner.dev:8080'),
            [
                'REQUEST_URI'        => 'https://roadrunner.dev:8080',
                'REMOTE_ADDR'        => '127.0.0.1',
                'REQUEST_METHOD'     => 'GET',
                'HTTP_USER_AGENT'    => '',
                'HTTP_HOST'          => 'roadrunner.dev:8080',
            ],
        ];

        yield [
            new Request(headers: [111 => ['numeric-header-name']]),
            [
                'REQUEST_URI'        => 'http://localhost',
                'REMOTE_ADDR'        => '127.0.0.1',
                'REQUEST_METHOD'     => 'GET',
                'HTTP_USER_AGENT'    => '',
                'HTTP_111'           => 'numeric-header-name',
                'HTTP_HOST'          => 'localhost',
            ],
        ];

        $numeric = [
            'REQUEST_URI'        => 'http://localhost',
            'REMOTE_ADDR'        => '127.0.0.1',
            'REQUEST_METHOD'     => 'GET',
            'HTTP_USER_AGENT'    => '',
            'HTTP_HOST'          => 'localhost',
        ];

        yield 'zero header name' => [
            new Request(headers: [0 => ['zero']]),
            $numeric + ['HTTP_0' => 'zero'],
        ];

        // PHP turns the "-1" key into int -1.
        yield 'negative numeric header name' => [
            new Request(headers: ['-1' => ['negative']]),
            $numeric + ['HTTP__1' => 'negative'],
        ];

        yield 'numeric header name with a leading zero' => [
            new Request(headers: ['01' => ['leading-zero']]),
            $numeric + ['HTTP_01' => 'leading-zero'],
        ];

        yield 'numeric header name next to a text one' => [
            new Request(headers: [111 => ['numeric'], 'X-Custom' => ['text']]),
            $numeric + ['HTTP_111' => 'numeric', 'HTTP_X_CUSTOM' => 'text'],
        ];

        yield 'numeric underscore header next to its hyphenated twin' => [
            new Request(headers: ['1-2' => ['proxy'], '1_2' => ['client']]),
            $numeric + ['HTTP_1_2' => 'proxy'],
        ];

        $expected = [
            'REQUEST_URI'        => 'http://localhost',
            'REMOTE_ADDR'        => '127.0.0.1',
            'REQUEST_METHOD'     => 'GET',
            'HTTP_USER_AGENT'    => '',
            'HTTP_REMOTE_USER'   => 'alice',
            'HTTP_HOST'          => 'localhost',
        ];

        yield 'underscore header after its hyphenated twin' => [
            new Request(headers: ['Remote-User' => ['alice'], 'Remote_user' => ['admin']]),
            $expected,
        ];

        yield 'underscore header before its hyphenated twin' => [
            new Request(headers: ['Remote_user' => ['admin'], 'Remote-User' => ['alice']]),
            $expected,
        ];

        yield 'dotted header after its hyphenated twin' => [
            new Request(headers: ['Remote-User' => ['alice'], 'Remote.user' => ['admin']]),
            $expected,
        ];
    }

    /**
     * @param array<array-key, mixed> $expected
     */
    #[DataProvider('enrichServerVarsDataProvider')]
    public function testEnrichServerVars(Request $request, array $expected): void
    {
        $_SERVER = [];

        $server = GlobalState::enrichServerVars($request);

        Assert::array($server)->hasKeys('REQUEST_TIME', 'REQUEST_TIME_FLOAT');

        unset($server['REQUEST_TIME']);
        unset($server['REQUEST_TIME_FLOAT']);

        Assert::equals($server, $expected);
    }
}
