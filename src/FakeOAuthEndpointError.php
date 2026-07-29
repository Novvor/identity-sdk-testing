<?php

namespace Novvor\IdentitySdkTesting;

final readonly class FakeOAuthEndpointError
{
    public function __construct(
        public string $error,
        public string $description,
        public ?string $correlationId = null,
        public ?string $dpopNonce = null,
    ) {}

    /** @return array{status: int, headers: array<string, string>, json: array{error: string, error_description: string}} */
    public function response(int $status = 400): array
    {
        return [
            'status' => $status,
            'headers' => array_filter([
                'X-Correlation-ID' => $this->correlationId,
                'DPoP-Nonce' => $this->dpopNonce,
            ], static fn (?string $value): bool => $value !== null && $value !== ''),
            'json' => ['error' => $this->error, 'error_description' => $this->description],
        ];
    }
}
