<?php

namespace App\Modules\DeveloperTools\Tools;

use App\Core\ToolInterface;
use Illuminate\Support\Str;

class UuidGeneratorTool implements ToolInterface
{
    public function slug(): string { return 'uuid-generator'; }
    public function name(): string { return 'UUID Generator'; }
    public function category(): string { return 'developer'; }
    public function module(): string { return 'DeveloperTools'; }
    public function description(): string { return 'Generate RFC-4122 v4 or ordered v7 UUIDs in bulk.'; }

    public function execute(array $input): array
    {
        $count = max(1, min(100, (int) ($input['count'] ?? 5)));
        $version = (string) ($input['version'] ?? 'v4');

        $uuids = [];
        for ($i = 0; $i < $count; $i++) {
            $uuids[] = $version === 'v7' ? Str::uuid7()->toString() : Str::uuid()->toString();
        }

        return [
            'valid' => true,
            'uuids' => $uuids,
            'output' => implode("\n", $uuids),
        ];
    }
}
