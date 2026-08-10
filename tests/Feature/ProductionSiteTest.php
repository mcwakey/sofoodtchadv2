<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use App\Mail\DistributorRequestReceived;
use App\Models\ContactMessage;
use App\Models\DistributorRequest;
use App\Models\Post;
use App\Models\Product;
use Database\Seeders\ProductionContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ProductionSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ProductionContentSeeder::class);
    }

    public function test_public_routes_render_database_content(): void
    {
        foreach (['/', '/products', '/products/grillees', '/about', '/partners', '/blog', '/contact', '/partners/become-distributor', '/export-distribution', '/privacy-policy', '/terms-of-service', '/sitemap.xml'] as $path) {
            $this->get($path)->assertOk();
        }

        $this->get('/')->assertSee('Star oil Tchad')->assertDontSee('Carrefour N&#039;Djamena', false);
        $this->get('/products/grillees')->assertSee('150 g')->assertSee('CAJ-GRI-001');
    }

    public function test_locale_switching_sets_language_direction_and_hreflang(): void
    {
        $this->get('/?lang=en')->assertOk()->assertSee('lang="en"', false)->assertSee('The taste of nature');
        $this->get('/?lang=ar')->assertOk()->assertSee('lang="ar" dir="rtl"', false)->assertSee('طعم الطبيعة');
        $this->get('/products?lang=fr')->assertSee('hreflang="en"', false)->assertSee('hreflang="ar"', false);
    }

    public function test_language_links_stay_on_the_current_page_and_home_has_no_product_cutoff(): void
    {
        $this->get('/products?type=natural&lang=fr')
            ->assertOk()
            ->assertSee('href="/products?type=natural&amp;lang=en"', false);

        Product::create([
            'name' => ['fr' => 'Quatrième produit', 'en' => 'Fourth product', 'ar' => 'المنتج الرابع'],
            'slug' => 'quatrieme-produit',
            'type' => Product::TYPE_NATURAL,
            'is_active' => true,
            'sort_order' => 4,
        ]);

        $response = $this->get('/?lang=fr')->assertOk()->assertSee('Quatrième produit');

        $this->assertSame(4, substr_count($response->getContent(), 'sf-product-card sf-product-card--'));
    }

    public function test_contact_submission_is_stored_and_notified(): void
    {
        Mail::fake();

        $response = $this->post('/contact', [
            'name' => 'Amina Test',
            'email' => 'amina@example.td',
            'phone' => '+235 66 12 34 56',
            'company_name' => 'Marché Test',
            'subject' => 'Distribution',
            'message' => 'Je souhaite connaître les formats disponibles.',
            'privacy_consent' => '1',
            'website' => '',
            'form_started_at' => Crypt::encryptString((string) now()->subSeconds(3)->timestamp),
        ]);

        $response->assertRedirect(route('contact.index'));
        $this->assertDatabaseHas(ContactMessage::class, ['email' => 'amina@example.td', 'company_name' => 'Marché Test']);
        Mail::assertSent(ContactMessageReceived::class);
    }

    public function test_contact_spam_and_invalid_data_are_rejected(): void
    {
        $this->post('/contact', [
            'name' => 'Bot',
            'email' => 'not-an-email',
            'subject' => 'Spam',
            'message' => 'too short',
            'privacy_consent' => '0',
            'website' => 'https://spam.invalid',
            'form_started_at' => Crypt::encryptString((string) now()->timestamp),
        ])->assertSessionHasErrors(['email', 'message', 'privacy_consent', 'website', 'form_started_at']);

        $this->assertDatabaseCount(ContactMessage::class, 0);
    }

    public function test_distributor_submission_is_stored_and_notified(): void
    {
        Mail::fake();

        $this->post('/partners/become-distributor', [
            'company_name' => 'Sahel Test',
            'contact_name' => 'Ali Test',
            'email' => 'ali@example.td',
            'phone' => '+235 66 99 88 77',
            'city' => 'Moundou',
            'country' => 'Tchad',
            'message' => 'Nous distribuons des produits alimentaires dans le sud du pays.',
            'website' => '',
            'form_started_at' => Crypt::encryptString((string) now()->subSeconds(3)->timestamp),
        ])->assertRedirect(route('partners.become-distributor'));

        $this->assertDatabaseHas(DistributorRequest::class, ['email' => 'ali@example.td']);
        Mail::assertSent(DistributorRequestReceived::class);
    }

    public function test_legacy_process_redirect_and_sitemap_are_canonical(): void
    {
        $this->get('/process')->assertRedirect('/about#processus')->assertStatus(301);
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')->assertSee('/products/grillees');
    }

    public function test_rich_text_is_sanitized(): void
    {
        $post = Post::firstOrFail();
        $post->setTranslation('content', 'fr', '<p>Contenu sûr</p><script>alert(1)</script><a href="javascript:alert(1)">danger</a>');
        $post->save();

        $this->get('/blog/'.$post->slug.'?lang=fr')
            ->assertSee('Contenu sûr')
            ->assertDontSee('<script>', false)
            ->assertDontSee('javascript:', false);
    }

    public function test_baseline_security_headers_are_present(): void
    {
        $this->get('/')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_requested_editorial_and_location_sections_render(): void
    {
        $this->get('/about?lang=fr')
            ->assertOk()
            ->assertSee('Donner à la noix de cajou toute la place qu’elle mérite.')
            ->assertSee('sf-timeline--horizontal', false)
            ->assertDontSee('L’histoire détaillée de l’entreprise n’a pas encore été publiée.');

        $this->get('/partners?lang=fr')
            ->assertOk()
            ->assertSee('assets/partners/star-oil.svg', false)
            ->assertSee('https://staroilgroup.com/', false);

        $this->get('/contact?lang=fr')
            ->assertOk()
            ->assertSee('www.openstreetmap.org/export/embed.html', false)
            ->assertSee('Localisation approximative — N’Djamena');
    }
}
