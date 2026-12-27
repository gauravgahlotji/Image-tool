<?php

namespace App\Modules\CalculatorTools\Tools;

use App\Core\ToolInterface;

class PercentageCalculatorTool implements ToolInterface
{
    public function slug(): string { return 'percentage-calculator'; }
    public function name(): string { return 'Percentage Calculator'; }
    public function category(): string { return 'calculator'; }
    public function module(): string { return 'CalculatorTools'; }
    public function description(): string { return 'Calculate exact exam marks percentage and CGPA-to-Percentage conversions.'; }

    public function execute(array $input): array
    {
        $mode = (string) ($input['mode'] ?? 'marks');

        if ($mode === 'cgpa') {
            $cgpa = (float) ($input['cgpa'] ?? 0);
            $factor = (float) ($input['multiplier'] ?? 9.5);
            return [
                'valid' => true,
                'percentage' => round($cgpa * $factor, 2),
                'formula' => "{$cgpa} × {$factor}",
            ];
        }

        $obtained = (float) ($input['obtained'] ?? 0);
        $total = (float) ($input['total'] ?? 100);
        if ($total <= 0) {
            return ['valid' => false, 'error' => 'Total marks must be greater than zero.'];
        }

        return [
            'valid' => true,
            'percentage' => round(($obtained / $total) * 100, 2),
        ];
    }
}
