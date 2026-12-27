<?php

namespace App\Modules\CMS\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DesignSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DesignBuilderController extends Controller
{
    public function index(): View
    {
        return view('cms.admin.design.index', [
            'sections' => DesignSection::orderBy('zone')->get(),
        ]);
    }

    public function update(DesignSection $section, Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'desktop_settings' => ['required', 'json'],
            'mobile_settings' => ['required', 'json'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $section->update([
            'name' => $data['name'],
            'desktop_settings' => json_decode($data['desktop_settings'], true, 512, JSON_THROW_ON_ERROR),
            'mobile_settings' => json_decode($data['mobile_settings'], true, 512, JSON_THROW_ON_ERROR),
            'is_active' => (bool) ($data['is_active'] ?? true),
        ]);

        return back()->with('status', "Design section [{$section->name}] saved for Desktop and Mobile.");
    }
}
