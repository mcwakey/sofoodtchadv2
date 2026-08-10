<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->json('permissions')->nullable()->after('name');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('password');
            $table->timestamp('last_login_at')->nullable()->after('remember_token');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('status')->default('published')->after('is_active')->index();
            $table->json('meta_title')->nullable();
            $table->json('meta_description')->nullable();
            $table->string('og_image')->nullable();
            $table->decimal('focal_x', 5, 2)->default(50);
            $table->decimal('focal_y', 5, 2)->default(50);
            $table->softDeletes();
        });

        Schema::table('partners', function (Blueprint $table) {
            $table->string('status')->default('published')->after('is_active')->index();
            $table->text('logo_source_note')->nullable();
            $table->softDeletes();
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false)->after('status');
            $table->json('og_title')->nullable();
            $table->json('og_description')->nullable();
            $table->string('og_image')->nullable();
            $table->decimal('focal_x', 5, 2)->default(50);
            $table->decimal('focal_y', 5, 2)->default(50);
            $table->softDeletes();
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->json('meta_title')->nullable();
            $table->json('og_title')->nullable();
            $table->json('og_description')->nullable();
            $table->string('og_image')->nullable();
            $table->boolean('noindex')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->softDeletes();
        });

        Schema::table('process_steps', function (Blueprint $table) {
            $table->string('image')->nullable();
            $table->softDeletes();
        });

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->string('status')->default('new')->index();
            $table->text('internal_note')->nullable();
            $table->string('locale', 5)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->unsignedBigInteger('assigned_to')->nullable();
            $table->timestamp('archived_at')->nullable();
        });

        Schema::table('distributor_requests', function (Blueprint $table) {
            $table->string('locale', 5)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->unsignedBigInteger('assigned_to')->nullable();
            $table->timestamp('archived_at')->nullable();
        });

        Schema::table('media', function (Blueprint $table) {
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->decimal('focal_x', 5, 2)->default(50);
            $table->decimal('focal_y', 5, 2)->default(50);
            $table->json('alt_translations')->nullable();
            $table->softDeletes();
        });

        Schema::create('content_blocks', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('page')->index();
            $table->string('section');
            $table->json('content');
            $table->json('media')->nullable();
            $table->string('status')->default('published')->index();
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['page', 'section']);
        });

        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->json('address')->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->unsignedTinyInteger('zoom')->default(13);
            $table->boolean('is_exact')->default(false);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_primary')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('redirects', function (Blueprint $table) {
            $table->id();
            $table->string('from_path')->unique();
            $table->string('to_path');
            $table->unsignedSmallInteger('status_code')->default(301);
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('action')->index();
            $table->nullableMorphs('subject');
            $table->string('description');
            $table->json('context')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });

        Schema::create('revisions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->morphs('revisionable');
            $table->string('action');
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->unsignedBigInteger('restored_from_id')->nullable();
            $table->timestamps();
        });

        DB::table('products')->where('is_active', false)->update(['status' => 'draft']);
        DB::table('partners')->where('is_active', false)->update(['status' => 'draft']);
        DB::table('pages')->where('status', 'published')->update(['published_at' => now()]);

        DB::table('locations')->insert([
            'name' => json_encode(['fr' => 'Localisation approximative — N’Djamena', 'en' => 'Approximate location — N’Djamena', 'ar' => 'الموقع التقريبي — نجامينا'], JSON_UNESCAPED_UNICODE),
            'address' => json_encode(['fr' => 'N’Djamena, Tchad', 'en' => 'N’Djamena, Chad', 'ar' => 'نجامينا، تشاد'], JSON_UNESCAPED_UNICODE),
            'latitude' => 12.1348000,
            'longitude' => 15.0557000,
            'zoom' => 13,
            'is_exact' => false,
            'is_active' => true,
            'is_primary' => true,
            'sort_order' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Seed the structured CMS from the approved translations so the first
        // deployment renders exactly the same content as the current frontend.
        foreach (config('control-room.website_pages', []) as $page => $pageDefinition) {
            foreach ($pageDefinition['sections'] as $section => $sectionDefinition) {
                $content = [];
                foreach ($sectionDefinition['fields'] as $field => $fieldDefinition) {
                    foreach (array_keys(config('control-room.locales', [])) as $locale) {
                        $content[$field][$locale] = isset($fieldDefinition['translation'])
                            ? Lang::get($fieldDefinition['translation'], [], $locale)
                            : data_get($fieldDefinition, "default.{$locale}", '');
                    }
                }

                DB::table('content_blocks')->insert([
                    'key' => "{$page}.{$section}",
                    'page' => $page,
                    'section' => $section,
                    'content' => json_encode($content, JSON_UNESCAPED_UNICODE),
                    'status' => 'published',
                    'is_visible' => true,
                    'sort_order' => 0,
                    'published_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        foreach (config('control-room.role_defaults', []) as $roleName => $permissions) {
            DB::table('roles')->updateOrInsert(
                ['name' => $roleName],
                ['permissions' => json_encode($permissions), 'updated_at' => now(), 'created_at' => now()]
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('revisions');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('redirects');
        Schema::dropIfExists('locations');
        Schema::dropIfExists('content_blocks');

        Schema::table('media', fn (Blueprint $table) => $table->dropColumn(['width', 'height', 'focal_x', 'focal_y', 'alt_translations', 'deleted_at']));
        Schema::table('distributor_requests', fn (Blueprint $table) => $table->dropColumn(['locale', 'ip_address', 'user_agent', 'assigned_to', 'archived_at']));
        Schema::table('contact_messages', fn (Blueprint $table) => $table->dropColumn(['status', 'internal_note', 'locale', 'ip_address', 'user_agent', 'assigned_to', 'archived_at']));
        Schema::table('process_steps', fn (Blueprint $table) => $table->dropColumn(['image', 'deleted_at']));
        Schema::table('pages', fn (Blueprint $table) => $table->dropColumn(['meta_title', 'og_title', 'og_description', 'og_image', 'noindex', 'published_at', 'deleted_at']));
        Schema::table('posts', fn (Blueprint $table) => $table->dropColumn(['is_featured', 'og_title', 'og_description', 'og_image', 'focal_x', 'focal_y', 'deleted_at']));
        Schema::table('partners', fn (Blueprint $table) => $table->dropColumn(['status', 'logo_source_note', 'deleted_at']));
        Schema::table('products', fn (Blueprint $table) => $table->dropColumn(['status', 'meta_title', 'meta_description', 'og_image', 'focal_x', 'focal_y', 'deleted_at']));
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn(['is_active', 'last_login_at']));
        Schema::table('roles', fn (Blueprint $table) => $table->dropColumn('permissions'));
    }
};
