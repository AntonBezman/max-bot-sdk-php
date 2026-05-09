<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Entities;

/**
 * Chat participant / bot user.
 *
 * @phpstan-type UserArray array{
 *   user_id: int,
 *   name: string,
 *   username: string|null,
 *   is_bot: bool,
 *   last_activity_time: int,
 *   description?: string|null,
 *   avatar_url?: string,
 *   full_avatar_url?: string
 * }
 */
final readonly class User
{
    /**
     * @param UserArray $extra
     */
    public function __construct(
        public int $userId,
        public string $name,
        public ?string $username,
        public bool $isBot,
        public int $lastActivityTime,
        public ?string $description = null,
        public ?string $avatarUrl = null,
        public ?string $fullAvatarUrl = null,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            (int) $data['user_id'],
            (string) $data['name'],
            isset($data['username']) ? (string) $data['username'] : null,
            (bool) $data['is_bot'],
            (int) $data['last_activity_time'],
            isset($data['description']) ? (string) $data['description'] : null,
            isset($data['avatar_url']) ? (string) $data['avatar_url'] : null,
            isset($data['full_avatar_url']) ? (string) $data['full_avatar_url'] : null,
        );
    }

    /**
     * @return UserArray
     */
    public function toArray(): array
    {
        return array_filter([
            'user_id' => $this->userId,
            'name' => $this->name,
            'username' => $this->username,
            'is_bot' => $this->isBot,
            'last_activity_time' => $this->lastActivityTime,
            'description' => $this->description,
            'avatar_url' => $this->avatarUrl,
            'full_avatar_url' => $this->fullAvatarUrl,
        ], static fn ($v) => $v !== null);
    }
}
