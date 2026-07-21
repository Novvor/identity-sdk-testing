<?php

declare(strict_types=1);

namespace Novvor\IdentitySdkTesting\Tests;

use Novvor\IdentitySdkTesting\FakeBackChannelLogout;
use Novvor\IdentitySdkTesting\FakeIdentityProvider;
use Novvor\IdentitySdkTesting\FakeJwksDocument;
use Novvor\IdentitySdkTesting\FakeStepUpSession;
use PHPUnit\Framework\TestCase;

final class FakesTest extends TestCase
{
    public function test_discovery_document_is_internally_consistent(): void
    {
        $document = (new FakeIdentityProvider())->discovery('https://identity.example.com');
        self::assertSame('https://identity.example.com', $document['issuer']);
        self::assertSame(['S256'], $document['code_challenge_methods_supported']);
    }

    public function test_step_up_and_logout_claims_match_public_contract(): void
    {
        $stepUp = (new FakeStepUpSession('user-1', authTime: 123))->claims();
        $logout = (new FakeBackChannelLogout())->claims('session-1', 'user-1');

        self::assertSame(['pwd', 'mfa'], $stepUp['amr']);
        self::assertSame('session-1', $logout['sid']);
        self::assertIsArray($logout['events']);
        self::assertArrayHasKey('http://schemas.openid.net/event/backchannel-logout', $logout['events']);
    }

    public function test_jwks_document_wraps_keys(): void
    {
        self::assertSame(['keys' => [['kid' => 'one']]], (new FakeJwksDocument([['kid' => 'one']]))->toArray());
    }
}
