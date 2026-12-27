<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['slug' => 'super_admin', 'name' => 'Super Admin', 'description' => 'Unrestricted platform governance, security, and gateway key control.'],
            ['slug' => 'admin', 'name' => 'Admin', 'description' => 'Full operational management across exams, tools, users, and billing.'],
            ['slug' => 'content_editor', 'name' => 'Content Editor', 'description' => 'Authors and reviews editorial guides, blogs, and SEO metadata.'],
            ['slug' => 'exam_verifier', 'name' => 'Exam Verifier', 'description' => 'Audits official notifications and approves exam presets for publication.'],
            ['slug' => 'moderator', 'name' => 'Moderator', 'description' => 'Handles support tickets, user reports, and quality checks.'],
            ['slug' => 'candidate', 'name' => 'Candidate', 'description' => 'Standard student and exam applicant account.'],
        ];

        $roleMap = [];
        foreach ($roles as $data) {
            $roleMap[$data['slug']] = Role::updateOrCreate(['slug' => $data['slug']], $data + ['is_system' => true]);
        }

        $permissions = [
            ['slug' => 'admin.dashboard.view', 'name' => 'View Admin Dashboard', 'group_name' => 'admin'],
            ['slug' => 'exams.manage', 'name' => 'Manage Exam Boards & Sessions', 'group_name' => 'exams'],
            ['slug' => 'presets.edit', 'name' => 'Create & Edit Exam Presets', 'group_name' => 'presets'],
            ['slug' => 'presets.verify', 'name' => 'Verify & Publish Official Exam Presets', 'group_name' => 'presets'],
            ['slug' => 'tools.manage', 'name' => 'Manage Tools & Limits', 'group_name' => 'tools'],
            ['slug' => 'content.edit', 'name' => 'Create & Edit CMS Articles', 'group_name' => 'content'],
            ['slug' => 'content.publish', 'name' => 'Approve & Publish CMS Articles', 'group_name' => 'content'],
            ['slug' => 'seo.manage', 'name' => 'Manage SEO Metadata & Sitemaps', 'group_name' => 'seo'],
            ['slug' => 'users.manage', 'name' => 'Manage Users & Roles', 'group_name' => 'users'],
            ['slug' => 'payments.manage', 'name' => 'Configure Payment Gateways & Refunds', 'group_name' => 'payments'],
            ['slug' => 'monetization.manage', 'name' => 'Manage Affiliates & AdSense Placements', 'group_name' => 'monetization'],
            ['slug' => 'tickets.manage', 'name' => 'Manage Support Tickets', 'group_name' => 'support'],
            ['slug' => 'security.logs.view', 'name' => 'Inspect Security & Activity Logs', 'group_name' => 'security'],
        ];

        $permIds = [];
        foreach ($permissions as $perm) {
            $model = Permission::updateOrCreate(['slug' => $perm['slug']], $perm);
            $permIds[$perm['slug']] = $model->id;
        }

        $roleMap['super_admin']->permissions()->sync(array_values($permIds));
        $roleMap['admin']->permissions()->sync([
            $permIds['admin.dashboard.view'], $permIds['exams.manage'], $permIds['presets.edit'],
            $permIds['tools.manage'], $permIds['content.edit'], $permIds['content.publish'],
            $permIds['seo.manage'], $permIds['users.manage'], $permIds['payments.manage'],
            $permIds['monetization.manage'], $permIds['tickets.manage'], $permIds['security.logs.view'],
        ]);
        $roleMap['exam_verifier']->permissions()->sync([
            $permIds['admin.dashboard.view'], $permIds['exams.manage'], $permIds['presets.edit'], $permIds['presets.verify'],
        ]);
        $roleMap['content_editor']->permissions()->sync([
            $permIds['admin.dashboard.view'], $permIds['content.edit'], $permIds['seo.manage'],
        ]);
        $roleMap['moderator']->permissions()->sync([
            $permIds['admin.dashboard.view'], $permIds['tickets.manage'],
        ]);

        // Seed default non-production demonstration accounts (change password immediately on install)
        User::updateOrCreate(
            ['email' => 'admin@toolnest.in'],
            [
                'role_id' => $roleMap['super_admin']->id,
                'name' => 'ToolNest Super Admin',
                'password' => Hash::make('ChangeMeImmediately!2026'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'verifier@toolnest.in'],
            [
                'role_id' => $roleMap['exam_verifier']->id,
                'name' => 'Official Exam Verifier',
                'password' => Hash::make('VerifierPass!2026'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
    }
}
