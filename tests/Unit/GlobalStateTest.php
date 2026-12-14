<?php

declare(strict_types=1);

namespace Spiral\RoadRunner\Tests\Http\Unit;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Spiral\RoadRunner\Http\GlobalState;
use Spiral\RoadRunner\Http\Request;

#[CoversClass(GlobalState::class)]
final class GlobalStateTest extends TestCase
{
    public static function invalidHeaderNamesProvider(): iterable
    {
        yield 'underscore after a valid name' => [['Remote-User' => ['alice'], 'Remote_user' => ['admin']]];
        yield 'underscore before a valid name' => [['Remote_user' => ['admin'], 'Remote-User' => ['alice']]];
        yield 'dot' => [['Remote-User' => ['alice'], 'Remote.user' => ['admin']]];
    }

    /**
     * @param array<string, array<string>> $headers
     */
    #[DataProvider('invalidHeaderNamesProvider')]
    public function testInvalidHeaderNamesAreSkipped(array $headers): void
    {
        $server = GlobalState::enrichServerVars(new Request(headers: $headers));

        $this->assertSame('alice', $server['HTTP_REMOTE_USER']);
    }
}
