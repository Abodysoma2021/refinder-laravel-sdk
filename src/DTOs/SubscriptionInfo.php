<?php

namespace Refinder\LaravelSdk\DTOs;

class SubscriptionInfo
{
    public function __construct(
        public readonly SubscriptionPlan $plan,
        public readonly string $status,
        public readonly string $startsAt,
        public readonly ?string $endsAt,
        public readonly ?string $trialEndsAt,
    ) {}

    public static function fromApiResponse(array $data): self
    {
        return new self(
            plan: SubscriptionPlan::fromArray($data['plan']),
            status: $data['status'],
            startsAt: $data['starts_at'],
            endsAt: $data['ends_at'] ?? null,
            trialEndsAt: $data['trial_ends_at'] ?? null,
        );
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isOnTrial(): bool
    {
        return $this->status === 'trial';
    }
}
