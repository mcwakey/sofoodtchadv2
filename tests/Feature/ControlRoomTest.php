<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\ContactMessage;
use App\Models\ContentBlock;
use App\Models\Location;
use App\Models\Media;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Product;
use App\Models\Revision;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\ProductionContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ControlRoomTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ProductionContentSeeder::class);
    }

    public function test_control_room_requires_authentication_and_server_side_permissions(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));

        $editor = $this->userWithRole('editor');
        $this->actingAs($editor)->get(route('admin.products.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.settings.index'))->assertForbidden();

        $translator = $this->userWithRole('translator');
        $this->actingAs($translator)->get(route('admin.translations.index'))->assertOk();
        $this->actingAs($translator)->get(route('admin.products.index'))->assertForbidden();
    }

    public function test_inactive_and_unprivileged_accounts_cannot_log_in(): void
    {
        $inactive = $this->userWithRole('admin', ['is_active' => false, 'password' => 'secret-password']);
        $this->post(route('admin.login.submit'), ['email' => $inactive->email, 'password' => 'secret-password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $plain = User::factory()->create(['password' => 'secret-password']);
        $this->post(route('admin.login.submit'), ['email' => $plain->email, 'password' => 'secret-password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_last_active_administrator_cannot_lose_administrator_access(): void
    {
        $admin = $this->userWithRole('admin');
        $editorRole = Role::where('name', 'editor')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.users.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'is_active' => '1',
            'roles' => [$editorRole->id],
        ])->assertSessionHasErrors('roles');

        $this->assertTrue($admin->fresh()->hasRole('admin'));
        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_product_draft_publish_audit_revision_and_cache_invalidation(): void
    {
        $admin = $this->userWithRole('admin');
        Cache::put('sitemap.xml', 'stale');
        Cache::put('control-room.dashboard', 'stale');

        $payload = [
            'name' => ['fr' => 'Cajou Test', 'en' => 'Test Cashew', 'ar' => 'كاجو تجريبي'],
            'description' => ['fr' => 'Description'], 'short_description' => ['fr' => 'Court'],
            'slug' => 'cajou-test', 'type' => 'natural', 'status' => 'draft',
            'is_active' => '1', 'is_featured' => '0', 'sort_order' => 20,
            'meta_title' => ['fr' => 'Cajou Test'], 'meta_description' => ['fr' => 'Description SEO'],
        ];
        $this->actingAs($admin)->post(route('admin.products.store'), $payload)->assertRedirect();
        $product = Product::where('slug', 'cajou-test')->firstOrFail();
        $this->assertSame('draft', $product->status);
        $this->get('/products/cajou-test')->assertNotFound();

        $payload['status'] = 'published';
        $this->actingAs($admin)->put(route('admin.products.update', $product), $payload)->assertRedirect();
        $this->get('/products/cajou-test')->assertOk()->assertSee('Cajou Test');
        $this->assertFalse(Cache::has('sitemap.xml'));
        $this->assertFalse(Cache::has('control-room.dashboard'));
        $this->assertDatabaseHas('activity_logs', ['subject_type' => Product::class, 'subject_id' => $product->id]);
        $this->assertTrue(Revision::where('revisionable_type', Product::class)->where('revisionable_id', $product->id)->exists());
    }

    public function test_structured_homepage_translations_preview_and_publish(): void
    {
        $admin = $this->userWithRole('admin');
        $payload = ['status' => [], 'visible' => [], 'content' => []];
        foreach (config('control-room.website_pages.homepage.sections') as $section => $definition) {
            $block = ContentBlock::where('key', "homepage.{$section}")->firstOrFail();
            $payload['status'][$section] = 'published';
            $payload['visible'][$section] = '1';
            $payload['content'][$section] = $block->content;
        }
        $payload['content']['about']['title']['en'] = 'A controlled homepage story';

        $this->actingAs($admin)->put(route('admin.website.update', 'homepage'), $payload)->assertRedirect();
        $this->assertSame('A controlled homepage story', data_get(ContentBlock::where('key', 'homepage.about')->first()->content, 'title.en'));
        $this->get('/?lang=en')->assertOk()->assertSee('A controlled homepage story');

        $signed = URL::temporarySignedRoute('preview.website', now()->addMinutes(5), ['page' => 'homepage', 'lang' => 'en']);
        $this->get($signed)->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow')->assertSee('noindex,nofollow', false);
    }

    public function test_partner_article_location_and_enquiry_workflows_use_public_sources(): void
    {
        $admin = $this->userWithRole('admin');
        $partner = Partner::firstOrFail();
        $partnerPayload = [
            'name' => ['fr' => 'Partenaire Vérifié', 'en' => 'Verified Partner', 'ar' => 'شريك موثوق'],
            'description' => ['fr' => 'Description', 'en' => 'Description', 'ar' => 'وصف'],
            'website' => 'https://example.com', 'type' => $partner->type, 'status' => 'published',
            'is_active' => '1', 'is_featured' => '1', 'sort_order' => $partner->sort_order,
            'logo_source_note' => 'Official partner approval',
        ];
        $this->actingAs($admin)->put(route('admin.partners.update', $partner), $partnerPayload)->assertRedirect();
        $this->get('/partners?lang=fr')->assertSee('Partenaire Vérifié');
        $this->get('/?lang=fr')->assertSee('Partenaire Vérifié');
        $this->get('/export-distribution?lang=fr')->assertSee('Partenaire Vérifié');

        $articlePayload = [
            'title' => ['fr' => 'Article sécurisé', 'en' => 'Secure article', 'ar' => 'مقال آمن'],
            'excerpt' => ['fr' => 'Résumé'],
            'content' => ['fr' => '<h2>Bonjour</h2><script>alert(1)</script>'],
            'slug' => 'article-securise', 'type' => 'news', 'status' => 'draft',
        ];
        $this->actingAs($admin)->post(route('admin.posts.store'), $articlePayload)->assertRedirect();
        $post = Post::where('slug', 'article-securise')->firstOrFail();
        $this->assertStringNotContainsString('<script', $post->getTranslation('content', 'fr'));
        $preview = URL::temporarySignedRoute('preview.post', now()->addMinutes(5), ['post' => $post, 'lang' => 'fr']);
        $this->get($preview)->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow')->assertSee('Article sécurisé');
        $this->get(route('preview.post', $post))->assertForbidden();

        $location = Location::primary()->firstOrFail();
        $this->actingAs($admin)->put(route('admin.location.update'), [
            'name' => ['fr' => 'Usine SoFood', 'en' => 'SoFood facility', 'ar' => 'مصنع سوفود'],
            'address' => ['fr' => 'Adresse vérifiée', 'en' => 'Verified address', 'ar' => 'عنوان موثق'],
            'latitude' => 12.11, 'longitude' => 15.02, 'zoom' => 16, 'is_exact' => '1', 'is_active' => '1',
        ])->assertRedirect();
        $this->get('/contact?lang=fr')->assertSee('Usine SoFood')->assertSee('marker=12.11%2C15.02', false)->assertDontSee('Localisation approximative');

        $message = ContactMessage::create(['name' => 'Client', 'email' => 'client@example.com', 'subject' => 'Question', 'message' => 'Bonjour', 'status' => 'new']);
        $this->actingAs($admin)->put(route('admin.messages.update', $message), ['status' => 'in_progress', 'internal_note' => 'Rappeler demain', 'assigned_to' => $admin->id])->assertRedirect();
        $this->assertDatabaseHas('contact_messages', ['id' => $message->id, 'status' => 'in_progress', 'assigned_to' => $admin->id, 'internal_note' => 'Rappeler demain']);
    }

    public function test_media_upload_sanitizes_svg_and_preserves_original_record(): void
    {
        Storage::fake('public');
        $admin = $this->userWithRole('admin');
        $svg = UploadedFile::fake()->createWithContent('partner.svg', '<svg xmlns="http://www.w3.org/2000/svg" width="80" height="40"><script>alert(1)</script><rect width="80" height="40"/></svg>');
        $this->actingAs($admin)->post(route('admin.media.store'), ['files' => [$svg], 'collection' => 'partner-logos'])->assertRedirect();
        $media = Media::firstOrFail();
        Storage::disk('public')->assertExists($media->path);
        $this->assertStringNotContainsString('<script', Storage::disk('public')->get($media->path));
        $this->assertTrue((bool) data_get($media->custom_properties, 'original_preserved'));
        $this->assertSame(80, $media->width);
    }

    private function userWithRole(string $role, array $attributes = []): User
    {
        $user = User::factory()->create($attributes);
        $record = Role::firstOrCreate(['name' => $role], ['permissions' => config("control-room.role_defaults.{$role}", [])]);
        $record->update(['permissions' => config("control-room.role_defaults.{$role}", [])]);
        $user->roles()->attach($record);
        return $user;
    }
}
