<?php

namespace Novvor\IdentitySdkTesting;

final class FakeIdentityProvider
{
    /** @return array<string, mixed> */
    public function discovery(string $issuer = 'https://identity.test'): array
    {
        return [
            'issuer' => $issuer,
            'authorization_endpoint' => $issuer.'/oauth/authorize',
            'token_endpoint' => $issuer.'/oauth/token',
            'jwks_uri' => $issuer.'/.well-known/jwks.json',
            'code_challenge_methods_supported' => ['S256'],
        ];
    }
}
