<?php

namespace Novvor\IdentitySdkTesting;

final readonly class FakeBackChannelLogout
{
    /** @return array<string, mixed> */
    public function claims(string $sessionId, ?string $subject = null): array
    {
        return array_filter([
            'sid' => $sessionId,
            'sub' => $subject,
            'events' => ['http://schemas.openid.net/event/backchannel-logout' => new \stdClass()],
        ], static fn (mixed $value): bool => $value !== null && $value !== '');
    }
}
