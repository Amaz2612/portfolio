<?php

namespace App\Services\GitHub;

use Illuminate\Support\Carbon;

/**
 * Eén openbare GitHub-repository, met alleen de velden die we tonen.
 */
final readonly class Repository
{
    public function __construct(
        public string $name,
        public ?string $description,
        public ?string $language,
        public int $stars,
        public string $url,
        public Carbon $updatedAt,
    ) {}

    /**
     * Maakt een Repository van een (gecachete) array uit de GitHub API.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            description: $data['description'] ?? null,
            language: $data['language'] ?? null,
            stars: (int) ($data['stargazers_count'] ?? 0),
            url: $data['html_url'],
            // pushed_at = laatste commit; valt terug op updated_at (bijv. alleen beschrijving gewijzigd)
            updatedAt: Carbon::parse($data['pushed_at'] ?? $data['updated_at']),
        );
    }
}
