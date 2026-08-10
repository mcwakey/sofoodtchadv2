<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $settings = [
            ['site_default_language', 'fr', 'text', 'identity', 'Default language', 'FR, EN or AR'],
            ['site_logo', '/assets/brand/sofood-logo.png', 'text', 'identity', 'Logo reference', 'Approved brand asset path'],
            ['contact_address', 'N’Djamena, Tchad', 'textarea', 'contact', 'Physical address', 'Verified public business address'],
            ['contact_opening_hours', '', 'text', 'business', 'Opening hours', 'Public opening hours'],
            ['contact_notification_emails', '', 'textarea', 'notifications', 'Contact enquiry recipients', 'Comma-separated authorized email addresses. SMTP credentials remain server-only.'],
            ['distributor_notification_emails', '', 'textarea', 'notifications', 'Distributor enquiry recipients', 'Comma-separated authorized email addresses. SMTP credentials remain server-only.'],
            ['social_facebook', '', 'url', 'social', 'Facebook URL', 'Verified URL only'],
            ['social_instagram', '', 'url', 'social', 'Instagram URL', 'Verified URL only'],
            ['social_linkedin', '', 'url', 'social', 'LinkedIn URL', 'Verified URL only'],
            ['seo_title_template', 'SoFood Tchad — {title}', 'text', 'seo', 'Title template', 'Safe default title template'],
            ['seo_default_description', '', 'textarea', 'seo', 'Default description', 'Default search description'],
            ['seo_social_image', '', 'text', 'seo', 'Default social image', 'Media path or HTTPS URL'],
            ['analytics_enabled', '0', 'boolean', 'analytics', 'Analytics enabled', 'Consent-aware public analytics switch'],
            ['analytics_measurement_id', '', 'text', 'analytics', 'Measurement ID', 'Public measurement ID only; never store secrets here'],
        ];

        foreach ($settings as $order => [$key, $value, $type, $group, $label, $description]) {
            DB::table('settings')->insertOrIgnore([
                'key' => $key, 'value' => $value, 'type' => $type, 'group' => $group,
                'label' => $label, 'description' => $description, 'sort_order' => $order,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('settings')->whereIn('key', [
            'site_default_language', 'site_logo', 'contact_address', 'contact_opening_hours',
            'contact_notification_emails', 'distributor_notification_emails', 'social_facebook',
            'social_instagram', 'social_linkedin', 'seo_title_template', 'seo_default_description',
            'seo_social_image', 'analytics_enabled', 'analytics_measurement_id',
        ])->delete();
    }
};
