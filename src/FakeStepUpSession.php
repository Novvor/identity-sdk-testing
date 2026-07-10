<?php

namespace Novvor\IdentitySdkTesting;

final readonly class FakeStepUpSession
{
    /** @param array<int, string> $amr */
    public function __construct(
        public string $subject,
        public array $amr = ['pwd', 'mfa'],
        public string $acr = 'urn:novvor:acr:app-ops',
        public int $authTime = 0,
    ) {
    }

    /** @return array<string, mixed> */
    public function claims(): array
    {
        return ['sub' => $this->subject, 'amr' => $this->amr, 'acr' => $this->acr, 'auth_time' => $this->authTime ?: time()];
    }
}
