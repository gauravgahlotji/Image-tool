<?php

namespace App\Services\Exam;

use App\Models\Exam;
use App\Models\ExamBoard;
use App\Models\ExamPreset;
use Illuminate\Database\Eloquent\Collection;

class ExamCatalogService
{
    public function activeBoards(): Collection
    {
        return ExamBoard::where('is_active', true)->orderBy('sort_order')->get();
    }

    public function searchExams(string $query): Collection
    {
        return Exam::with(['board', 'category'])
            ->where('is_active', true)
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($sub) use ($query) {
                    $sub->where('name', 'like', "%{$query}%")
                        ->orWhere('short_name', 'like', "%{$query}%");
                });
            })
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->limit(30)
            ->get();
    }

    public function resolvePreset(int $sessionId, int $documentTypeId): ?ExamPreset
    {
        return ExamPreset::with([
            'exam.board',
            'session',
            'documentType',
            'currentVersion.rule',
            'currentVersion.officialSource',
        ])
            ->where('exam_session_id', $sessionId)
            ->where('document_type_id', $documentTypeId)
            ->whereIn('preset_status', ['published', 'manual_verification_required'])
            ->first();
    }
}
