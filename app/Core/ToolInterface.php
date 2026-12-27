<?php

namespace App\Core;

interface ToolInterface
{
    public function slug(): string;

    public function name(): string;

    public function category(): string;

    public function module(): string;

    public function description(): string;

    /**
     * Execute the tool operation with validated payload and optional uploaded files.
     *
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function execute(array $input): array;
}
