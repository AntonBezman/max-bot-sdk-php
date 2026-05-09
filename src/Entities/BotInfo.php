<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Entities;

/**
 * Response from GET /me.
 */
final readonly class BotInfo
{
    /**
     * @param list<array{name: string, description?: string|null}>|null $commands
     */
    public function __construct(
        public User $user,
        public ?array $commands = null,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $commands = $data['commands'] ?? null;
        $list = null;
        if (is_array($commands)) {
            $list = [];
            foreach ($commands as $c) {
                if (is_array($c) && isset($c['name'])) {
                    $list[] = [
                        'name' => (string) $c['name'],
                        'description' => isset($c['description']) ? ($c['description'] !== null ? (string) $c['description'] : null) : null,
                    ];
                }
            }
        }

        return new self(User::fromArray($data), $list);
    }
}
