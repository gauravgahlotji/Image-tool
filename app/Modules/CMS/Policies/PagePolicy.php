<?php

namespace App\Modules\CMS\Policies;

use App\Models\Page;
use App\Models\User;

class PagePolicy
{
    public function manage(User $user): bool
    {
        return $user->hasPermission('content.edit') || $user->hasRole('super_admin', 'admin', 'content_editor');
    }

    public function publish(User $user, Page $page): bool
    {
        return $user->hasPermission('content.publish') || $user->hasRole('super_admin', 'admin');
    }

    public function authorCustomHtml(User $user): bool
    {
        return $user->hasRole('super_admin');
    }
}
