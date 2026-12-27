<?php

namespace App\Modules\CMS\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use App\Modules\CMS\Services\MenuTreeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MenuAdminController extends Controller
{
    public function __construct(private readonly MenuTreeService $treeService)
    {
    }

    public function index(): View
    {
        return view('cms.admin.menus.index', [
            'menus' => Menu::with(['items.page'])->orderBy('location')->get(),
            'locations' => MenuTreeService::LOCATIONS,
            'pages' => Page::orderBy('title')->get(['id', 'title', 'slug']),
        ]);
    }

    public function storeMenu(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'location' => ['required', 'in:' . implode(',', MenuTreeService::LOCATIONS)],
        ]);

        Menu::create([
            'slug' => Str::slug($data['name'] . '-' . Str::random(4)),
            'name' => $data['name'],
            'location' => $data['location'],
            'is_active' => true,
        ]);

        return back()->with('status', 'Navigation menu created.');
    }

    public function storeItem(Menu $menu, Request $request): RedirectResponse
    {
        $data = $request->validate([
            'parent_id' => ['nullable', 'exists:menu_items,id'],
            'label' => ['required', 'string', 'max:120'],
            'link_type' => ['required', 'in:internal_page,internal_route,external_url,exam,tool'],
            'page_id' => ['nullable', 'exists:pages,id'],
            'url' => ['nullable', 'string', 'max:500'],
            'icon_name' => ['nullable', 'string', 'max:60'],
            'open_in_new_tab' => ['nullable', 'boolean'],
            'visibility_condition' => ['required', 'in:all,guest,authenticated,pro'],
        ]);

        if (isset($data['url']) && preg_match('/^\s*(?:javascript|vbscript|data):/i', $data['url'])) {
            return back()->withErrors(['url' => 'Invalid URL scheme.']);
        }

        MenuItem::create($data + [
            'menu_id' => $menu->id,
            'open_in_new_tab' => (bool) ($data['open_in_new_tab'] ?? false),
            'is_enabled' => true,
            'sort_order' => ((int) $menu->items()->max('sort_order')) + 1,
        ]);

        return back()->with('status', 'Menu item added.');
    }

    public function updateItem(MenuItem $item, Request $request): RedirectResponse
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'url' => ['nullable', 'string', 'max:500'],
            'icon_name' => ['nullable', 'string', 'max:60'],
            'open_in_new_tab' => ['nullable', 'boolean'],
            'visibility_condition' => ['required', 'in:all,guest,authenticated,pro'],
            'is_enabled' => ['nullable', 'boolean'],
        ]);

        $item->update([
            'label' => $data['label'],
            'url' => $data['url'] ?? $item->url,
            'icon_name' => $data['icon_name'] ?? null,
            'open_in_new_tab' => (bool) ($data['open_in_new_tab'] ?? false),
            'visibility_condition' => $data['visibility_condition'],
            'is_enabled' => (bool) ($data['is_enabled'] ?? false),
        ]);

        return back()->with('status', 'Menu item updated.');
    }

    public function reorderItems(Menu $menu, Request $request): JsonResponse
    {
        $data = $request->validate(['tree' => ['required', 'array']]);
        $this->treeService->reorderAndNest($menu, $data['tree']);
        return response()->json(['reordered' => true]);
    }

    public function destroyItem(MenuItem $item): RedirectResponse
    {
        $item->delete();
        return back()->with('status', 'Menu item removed.');
    }
}
