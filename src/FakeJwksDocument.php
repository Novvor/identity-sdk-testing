<?php

namespace Novvor\IdentitySdkTesting;

final readonly class FakeJwksDocument
{
    /** @param array<int, array<string, mixed>> $keys */
    public function __construct(public array $keys)
    {
    }

    /** @return array{keys: array<int, array<string, mixed>>} */
    public function toArray(): array
    {
        return ['keys' => $this->keys];
    }
}
