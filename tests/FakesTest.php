<?php

declare(strict_types=1);

namespace Novvor\IdentitySdkTesting\Tests;

use Novvor\IdentitySdkTesting\FakeBackChannelLogout;
use Novvor\IdentitySdkTesting\FakeIdentityProvider;
use Novvor\IdentitySdkTesting\FakeJwksDocument;
use Novvor\IdentitySdkTesting\FakeOAuthEndpointError;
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

    public function test_high_assurance_discovery_is_explicitly_opt_in(): void
    {
        $standard = (new FakeIdentityProvider())->discovery('https://identity.example.com');
        $highAssurance = (new FakeIdentityProvider())->discovery('https://identity.example.com', true);

        self::assertArrayNotHasKey('pushed_authorization_request_endpoint', $standard);
        self::assertSame('https://identity.example.com/oauth/par', $highAssurance['pushed_authorization_request_endpoint']);
        $authMethods = $highAssurance['token_endpoint_auth_methods_supported'] ?? null;
        $responseModes = $highAssurance['response_modes_supported'] ?? null;
        if (! is_array($authMethods) || ! is_array($responseModes)) {
            self::fail('High-assurance discovery metadata must expose list capabilities.');
        }
        self::assertContains('private_key_jwt', $authMethods);
        self::assertContains('query.jwt', $responseModes);
    }

    public function test_oauth_error_fake_never_contains_secrets(): void
    {
        $response = (new FakeOAuthEndpointError('use_dpop_nonce', 'Retry with the supplied nonce.', 'correlation-1', 'nonce-1'))->response();

        self::assertSame(400, $response['status']);
        self::assertSame('nonce-1', $response['headers']['DPoP-Nonce']);
        self::assertArrayNotHasKey('access_token', $response['json']);
    }
}
