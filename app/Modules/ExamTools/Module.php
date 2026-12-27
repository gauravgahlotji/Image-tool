<?php

namespace App\Modules\ExamTools;

use Illuminate\Contracts\Foundation\Application;

class Module
{
    public function register(Application $app): void
    {
        // ExamTools integrates ExamCatalogService and PresetEngineService with Image/PDF processors.
    }
}
