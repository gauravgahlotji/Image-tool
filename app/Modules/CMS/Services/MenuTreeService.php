<?php

namespace App\Modules\CMS\Services;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class MenuTreeService
{
    public const LOCATIONS = ['header', 'footer', 'sidebar', 'mobile', 'homepage', 'dashboard'];

    public function getLocationTree(string $location, ?User $user = null): Collection
    {
        $menu = Menu::with(['items' => function ($q) {
            $q->where('is_enabled', true)->with('page')->orderBy('sort_order');
        }])
            ->where('location', $location)
            ->where('is_active', true)
            ->first();

        if (!$menu) {
            return collect();
        }

        $visible = $menu->items->filter(fn (MenuItem $item) => $this->passesVisibility($item, $user));
        return $this->buildNestedTree($visible);
    }

    public function reorderAndNest(Menu $menu, array $nodes): void
    {
        DB::transaction(function () use ($menu, $nodes) {
            $this->persistNodes($menu->id, $nodes, null);
        });
    }

    private function persistNodes(int $menuId, array $nodes, ?int $parentId): void
    {
        foreach (array_values($nodes) as $index => $node) {
            $itemId = (int) ($node['id'] ?? 0);
            if ($itemId <= 0) {
                continue;
            }
            if ($parentId === $itemId) {
                throw new InvalidArgumentException('Menu item cannot be its own parent.');
            }

            MenuItem::where('menu_id', $menuId)
                ->where('id', $itemId)
                ->update([
                    'parent_id' => $parentId,
                    'sort_order' => $index + 1,
                ]);

            if (!empty($node['children']) && is_array($node['children'])) {
                $this->persistNodes($menuId, $node['children'], $itemId);
            }
        }
    }

    private function buildNestedTree(Collection $items, ?int $parentId = null): Collection
    {
        return $items
            ->filter(fn (MenuItem $item) => $item->parent_id === $parentId)
            ->map(function (MenuItem $item) use ($items) {
                $item->setRelation('children', $this->buildNestedTree($items, $item->id));
                return $item;
            })
            ->values();
    }

    private function passesVisibility(MenuItem $item, ?User $user): bool
    {
        return match ($item->visibility_condition) {
            'guest' => $user === null,
            'authenticated' => $user !== null,
            'pro' => $user !== null && $user->subscriptions()->where('status', 'active')->exists(),
            default => true,
        };
    }
}
