<?php

namespace App\Core;

use App\Models\Tool;
use App\Models\ToolUsage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class ToolManager
{
    public function __construct(
        private readonly ToolRegistry $registry,
        private readonly ToolResolver $resolver
    ) {
    }

    /**
     * @param array<string, mixed> $input
     * @return array<string, mixed>
     */
    public function run(string $slug, array $input): array
    {
        $startedAt = hrtime(true);
        $tool = $this->resolver->resolve($slug);

        $result = $tool->execute($input);
        $elapsedMs = (int) ((hrtime(true) - $startedAt) / 1_000_000);

        $this->recordUsage($slug, $input['exam_preset_id'] ?? null, 'success', $elapsedMs);

        return $result + ['processing_ms' => $elapsedMs];
    }

    public function listAll(): array
    {
        return $this->registry->all();
    }

    private function recordUsage(string $slug, ?int $presetId, string $status, int $elapsedMs): void
    {
        if (!Schema::hasTable('tools') || !Schema::hasTable('tool_usages')) {
            return;
        }

        $toolModel = Tool::where('slug', $slug)->first();
        if (!$toolModel) {
            return;
        }

        ToolUsage::create([
            'tool_id' => $toolModel->id,
            'user_id' => Auth::id(),
            'exam_preset_id' => $presetId,
            'session_hash' => hash('sha256', session()->getId() ?: 'cli'),
            'status' => $status,
            'processing_ms' => $elapsedMs,
            'created_at' => now(),
        ]);
    }
}
