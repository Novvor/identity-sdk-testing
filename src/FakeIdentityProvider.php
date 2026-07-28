<?php

namespace Novvor\IdentitySdkTesting;

final class FakeIdentityProvider
{
    /** @return array<string, mixed> */
    public function discovery(string $issuer = 'https://identity.test', bool $highAssurance = false): array
    {
        $document = [
            'issuer' => $issuer,
            'authorization_endpoint' => $issuer.'/oauth/authorize',
            'token_endpoint' => $issuer.'/oauth/token',
            'userinfo_endpoint' => $issuer.'/oauth/userinfo',
            'introspection_endpoint' => $issuer.'/oauth/introspect',
            'revocation_endpoint' => $issuer.'/oauth/revoke',
            'jwks_uri' => $issuer.'/.well-known/jwks.json',
            'response_types_supported' => ['code'],
            'response_modes_supported' => ['query'],
            'grant_types_supported' => ['authorization_code', 'refresh_token', 'client_credentials'],
            'token_endpoint_auth_methods_supported' => ['none', 'client_secret_post'],
            'code_challenge_methods_supported' => ['S256'],
            'authorization_response_iss_parameter_supported' => true,
        ];
        if ($highAssurance) {
            $document['pushed_authorization_request_endpoint'] = $issuer.'/oauth/par';
            $document['response_modes_supported'][] = 'query.jwt';
            $document['token_endpoint_auth_methods_supported'][] = 'private_key_jwt';
            $document['dpop_signing_alg_values_supported'] = ['RS256', 'ES256'];
            $document['authorization_signing_alg_values_supported'] = ['RS256'];
        }

        return $document;
    }
}
