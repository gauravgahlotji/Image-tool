<?php

namespace App\Policies;

use App\Models\ContentArticle;
use App\Models\User;

class ContentArticlePolicy
{
    public function update(User $user, ContentArticle $article): bool
    {
        return $user->hasPermission('content.edit');
    }

    public function publish(User $user, ContentArticle $article): bool
    {
        if (!$user->hasPermission('content.publish')) {
            return false;
        }

        return (float) $article->similarity_score <= (float) config('toolnest.similarity_threshold_percent', 18.0);
    }
}
