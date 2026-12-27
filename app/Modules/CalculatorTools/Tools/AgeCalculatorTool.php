<?php

namespace App\Modules\CalculatorTools\Tools;

use App\Core\ToolInterface;
use Carbon\CarbonImmutable;

class AgeCalculatorTool implements ToolInterface
{
    public function slug(): string { return 'age-calculator'; }
    public function name(): string { return 'Age Calculator'; }
    public function category(): string { return 'calculator'; }
    public function module(): string { return 'CalculatorTools'; }
    public function description(): string { return 'Calculate exact age in years, months, and days as of an Indian exam cut-off date.'; }

    public function execute(array $input): array
    {
        $dob = CarbonImmutable::parse((string) ($input['date_of_birth'] ?? '2000-01-01'));
        $asOf = CarbonImmutable::parse((string) ($input['as_of_date'] ?? now()->toDateString()));

        if ($dob->greaterThan($asOf)) {
            return ['valid' => false, 'error' => 'Date of birth cannot be after the cut-off date.'];
        }

        $diff = $dob->diff($asOf);

        return [
            'valid' => true,
            'years' => $diff->y,
            'months' => $diff->m,
            'days' => $diff->d,
            'total_days' => $dob->diffInDays($asOf),
            'formatted' => "{$diff->y} Years, {$diff->m} Months, {$diff->d} Days",
        ];
    }
}
