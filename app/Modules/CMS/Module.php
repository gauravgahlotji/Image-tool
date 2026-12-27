<?php

namespace App\Modules\CMS;

use App\Models\DesignSection;
use App\Modules\CMS\Policies\PagePolicy;
use App\Modules\CMS\Services\MenuTreeService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

class Module
{
    public function register(Application $app): void
    {
        Gate::policy(\App\Models\Page::class, PagePolicy::class);
    }

    public function boot(Application $app): void
    {
        Route::middleware('web')->group(__DIR__ . '/Routes/web.php');

        View::composer('*', function ($view) {
            $request = request();
            $shared = $request->attributes->get('_cms_shared_nav');
            if ($shared === null) {
                $shared = [
                    'headerMenu' => collect(),
                    'footerMenu' => collect(),
                    'sidebarMenu' => collect(),
                    'mobileMenu' => collect(),
                    'designSections' => collect(),
                ];

                if (Schema::hasTable('menus') && Schema::hasTable('menu_items')) {
                    /** @var MenuTreeService $menuService */
                    $menuService = app(MenuTreeService::class);
                    $user = Auth::user();
                    $shared['headerMenu'] = $menuService->getLocationTree('header', $user);
                    $shared['footerMenu'] = $menuService->getLocationTree('footer', $user);
                    $shared['sidebarMenu'] = $menuService->getLocationTree('sidebar', $user);
                    $shared['mobileMenu'] = $menuService->getLocationTree('mobile', $user);
                }

                if (Schema::hasTable('design_sections')) {
                    $shared['designSections'] = DesignSection::where('is_active', true)->get()->keyBy('section_key');
                }

                $request->attributes->set('_cms_shared_nav', $shared);
            }

            $view->with($shared);
        });
    }
}
