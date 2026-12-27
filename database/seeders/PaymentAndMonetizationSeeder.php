<?php

namespace Database\Seeders;

use App\Models\AdPlacement;
use App\Models\Affiliate;
use App\Models\AffiliateCampaign;
use App\Models\AffiliatePlacement;
use App\Models\PaymentGateway;
use App\Models\Plan;
use Illuminate\Database\Seeder;

class PaymentAndMonetizationSeeder extends Seeder
{
    public function run(): void
    {
        $gateways = [
            [
                'code' => 'cashfree',
                'display_name' => 'Cashfree Payments',
                'is_enabled' => true,
                'mode' => 'sandbox',
                'display_priority' => 1,
                'supported_methods' => ['upi', 'cards', 'netbanking', 'wallet'],
                'webhook_url' => '/payment/webhook/cashfree',
            ],
            [
                'code' => 'razorpay',
                'display_name' => 'Razorpay',
                'is_enabled' => true,
                'mode' => 'sandbox',
                'display_priority' => 2,
                'supported_methods' => ['upi', 'cards', 'netbanking'],
                'webhook_url' => '/payment/webhook/razorpay',
            ],
            [
                'code' => 'payu',
                'display_name' => 'PayU India',
                'is_enabled' => true,
                'mode' => 'sandbox',
                'display_priority' => 3,
                'supported_methods' => ['upi', 'cards', 'netbanking'],
                'webhook_url' => '/payment/webhook/payu',
            ],
        ];

        foreach ($gateways as $gw) {
            PaymentGateway::updateOrCreate(['code' => $gw['code']], $gw);
        }

        $plans = [
            [
                'slug' => 'student-pass-monthly',
                'name' => 'Student Exam Pass (Monthly)',
                'billing_interval' => 'monthly',
                'price_paise' => 4900,
                'currency' => 'INR',
                'features' => ['Ad-free tool workspace', 'Saved exam checklists', 'Priority batch PDF tools'],
                'is_active' => true,
            ],
            [
                'slug' => 'aspirant-annual-pro',
                'name' => 'Aspirant Annual Pro',
                'billing_interval' => 'yearly',
                'price_paise' => 29900,
                'currency' => 'INR',
                'features' => ['Full year access', 'Multi-exam preset alerts', 'Encrypted cloud history (opt-in)'],
                'is_active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }

        $adSlots = [
            ['slot_key' => 'homepage_below_hero', 'label' => 'Homepage Below Exam Finder', 'page_zone' => 'homepage', 'format' => 'horizontal', 'is_enabled' => false],
            ['slot_key' => 'tool_editorial_mid', 'label' => 'Tool Guide Editorial Mid-Content', 'page_zone' => 'tool_page', 'format' => 'responsive', 'is_enabled' => false],
            ['slot_key' => 'blog_sidebar', 'label' => 'Blog & Guides Sidebar', 'page_zone' => 'sidebar', 'format' => 'vertical', 'is_enabled' => false],
            ['slot_key' => 'footer_banner', 'label' => 'Footer Safe Zone', 'page_zone' => 'footer', 'format' => 'horizontal', 'is_enabled' => false],
        ];

        foreach ($adSlots as $slot) {
            AdPlacement::updateOrCreate(['slot_key' => $slot['slot_key']], $slot);
        }

        $affiliate = Affiliate::updateOrCreate(
            ['product_name' => 'Indian Competitive Exam Books & Test Series'],
            [
                'network_name' => 'Amazon Associates India',
                'affiliate_url' => 'https://www.amazon.in/',
                'disclosure_label' => 'Sponsored / Affiliate Recommendation',
                'is_active' => false,
            ]
        );

        $campaign = AffiliateCampaign::updateOrCreate(
            ['affiliate_id' => $affiliate->id, 'campaign_name' => 'SSC & UPSC Preparation Books'],
            ['target_category_slug' => 'upsc', 'is_active' => false]
        );

        AffiliatePlacement::updateOrCreate(
            ['affiliate_campaign_id' => $campaign->id, 'placement_zone' => 'sidebar'],
            ['priority' => 10, 'is_active' => false]
        );
    }
}
