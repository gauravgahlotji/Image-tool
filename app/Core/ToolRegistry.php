<?php

namespace App\Core;

use InvalidArgumentException;

class ToolRegistry
{
    /** @var array<string, ToolInterface> */
    private array $tools = [];

    public function register(ToolInterface $tool): void
    {
        $this->tools[$tool->slug()] = $tool;
    }

    public function has(string $slug): bool
    {
        return isset($this->tools[$slug]);
    }

    public function get(string $slug): ToolInterface
    {
        if (!$this->has($slug)) {
            throw new InvalidArgumentException("Tool [{$slug}] is not registered.");
        }

        return $this->tools[$slug];
    }

    /**
     * @return array<string, ToolInterface>
     */
    public function all(): array
    {
        return $this->tools;
    }

    /**
     * @return array<string, ToolInterface>
     */
    public function byCategory(string $category): array
    {
        return array_filter(
            $this->tools,
            static fn (ToolInterface $tool): bool => $tool->category() === $category
        );
    }
}
