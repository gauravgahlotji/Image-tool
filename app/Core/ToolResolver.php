<?php

namespace App\Core;

use App\Models\Tool;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class ToolResolver
{
    public function __construct(private readonly ToolRegistry $registry)
    {
    }

    public function resolve(string $slug): ToolInterface
    {
        if (Schema::hasTable('tools')) {
            $record = Tool::where('slug', $slug)->first();
            if ($record && !$record->is_active) {
                throw new RuntimeException("Tool [{$slug}] is currently disabled by administrator.");
            }
        }

        return $this->registry->get($slug);
    }
}
