<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Partner;
use App\Models\Post;
use App\Models\ProcessStep;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductSize;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProductionContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSettings();

        $category = Category::updateOrCreate(['slug' => 'noix-de-cajou'], [
            'name' => ['fr' => 'Noix de cajou', 'en' => 'Cashew nuts', 'ar' => 'الكاجو'],
            'description' => ['fr' => 'La gamme SoFood Tchad.', 'en' => 'The SoFood Tchad range.', 'ar' => 'تشكيلة سوفود تشاد.'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $products = [
            ['grillees', 'grilled', 'CAJ-GRI-001', 3500, ['fr' => 'Noix de cajou grillées', 'en' => 'Grilled cashew nuts', 'ar' => 'كاجو مشوي'], ['fr' => 'Grillées avec soin pour une texture croquante et savoureuse.', 'en' => 'Carefully grilled for a crisp, savoury texture.', 'ar' => 'مشوية بعناية لقوام مقرمش ولذيذ.'], ['product-01.jpg', 'product-02.jpg']],
            ['torrefiees', 'roasted', 'CAJ-TOR-001', 3500, ['fr' => 'Noix de cajou torréfiées', 'en' => 'Roasted cashew nuts', 'ar' => 'كاجو محمص'], ['fr' => 'Torréfiées lentement pour révéler leur arôme et leur texture dorée.', 'en' => 'Slow-roasted to reveal their aroma and golden texture.', 'ar' => 'محمصة ببطء لإبراز نكهتها وقوامها الذهبي.'], ['product-03.jpg', 'product-04.jpg']],
            ['naturelles', 'natural', 'CAJ-NAT-001', 3000, ['fr' => 'Noix de cajou naturelles', 'en' => 'Natural cashew nuts', 'ar' => 'كاجو طبيعي'], ['fr' => 'La noix de cajou dans sa version la plus simple et délicate.', 'en' => 'Cashew nuts in their simplest, most delicate form.', 'ar' => 'الكاجو في أبسط وألطف صوره.'], ['product-05.jpg', 'product-06.jpg']],
        ];

        foreach ($products as $index => [$slug, $type, $sku, $price, $name, $description, $images]) {
            $product = Product::updateOrCreate(['slug' => $slug], [
                'category_id' => $category->id,
                'name' => $name,
                'short_description' => $description,
                'description' => $description,
                'type' => $type,
                'sku' => $sku,
                'price' => $price,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);

            foreach ($images as $imageIndex => $image) {
                ProductImage::updateOrCreate(['product_id' => $product->id, 'image_path' => 'assets/photography/'.$image], [
                    'alt_text' => $name['fr'],
                    'is_primary' => $imageIndex === 0,
                    'sort_order' => $imageIndex + 1,
                ]);
            }

            foreach ([150, 300, 500] as $sizeIndex => $grams) {
                ProductSize::updateOrCreate(['product_id' => $product->id, 'value' => (string) $grams], [
                    'name' => $grams.' g',
                    'is_default' => $sizeIndex === 0,
                    'sort_order' => $sizeIndex + 1,
                ]);
            }
        }

        $steps = [
            ['leaf', ['fr' => 'Sélection', 'en' => 'Selection', 'ar' => 'الاختيار'], ['fr' => 'Chaque lot est sélectionné avec attention.', 'en' => 'Each batch is selected with care.', 'ar' => 'يتم اختيار كل دفعة بعناية.']],
            ['cog', ['fr' => 'Transformation', 'en' => 'Processing', 'ar' => 'التصنيع'], ['fr' => 'Les noix sont préparées dans notre atelier de N’Djamena.', 'en' => 'The nuts are prepared in our N’Djamena facility.', 'ar' => 'يتم تحضير الكاجو في منشأتنا بنجامينا.']],
            ['shield-check', ['fr' => 'Contrôle qualité', 'en' => 'Quality control', 'ar' => 'مراقبة الجودة'], ['fr' => 'Un contrôle accompagne les étapes de transformation.', 'en' => 'Checks accompany the processing stages.', 'ar' => 'ترافق الفحوص مراحل التصنيع.']],
            ['truck', ['fr' => 'Emballage', 'en' => 'Packaging', 'ar' => 'التعبئة'], ['fr' => 'Les produits sont conditionnés pour préserver leur qualité.', 'en' => 'Products are packed to preserve their quality.', 'ar' => 'تعبأ المنتجات للحفاظ على جودتها.']],
        ];
        foreach ($steps as $index => [$icon, $title, $description]) {
            ProcessStep::updateOrCreate(['sort_order' => $index + 1], compact('icon', 'title', 'description') + ['is_active' => true]);
        }

        foreach (['Star oil Tchad', 'Express one', 'Makka market', 'Station ECRB', 'Alimentation de Gassi', 'Timber Nassara'] as $index => $name) {
            Partner::updateOrCreate(['sort_order' => $index + 1], [
                'name' => ['fr' => $name, 'en' => $name, 'ar' => $name],
                'type' => 'distributor',
                'is_featured' => $index < 4,
                'is_active' => true,
            ]);
        }

        $author = User::firstOrCreate(['email' => 'content@sofoodtchad.td'], [
            'name' => 'Mahamat Nour',
            'password' => Hash::make(Str::random(64)),
            'email_verified_at' => now(),
        ]);
        $posts = [
            ['noix-de-cajou-naturelles-la-purete-a-letat-brut', ['fr' => 'Noix de cajou naturelles : la pureté à l’état brut', 'en' => 'Natural cashew nuts: purity in its simplest form', 'ar' => 'الكاجو الطبيعي: النقاء في أبسط صوره'], ['fr' => 'La version la plus simple de notre noix de cajou.', 'en' => 'Discover the simplest version of our cashew nuts.', 'ar' => 'اكتشف أبسط صور الكاجو لدينا.'], 'hero-08.jpg'],
            ['noix-de-cajou-torrefiees-le-juste-equilibre', ['fr' => 'Noix de cajou torréfiées : le juste équilibre', 'en' => 'Roasted cashew nuts: the right balance', 'ar' => 'الكاجو المحمص: التوازن المناسب'], ['fr' => 'Une torréfaction attentive pour un arôme subtil.', 'en' => 'Careful roasting for a subtle aroma.', 'ar' => 'تحميص دقيق لنكهة رقيقة.'], 'hero-01.jpg'],
            ['noix-de-cajou-grillees-une-explosion-de-saveurs', ['fr' => 'Noix de cajou grillées : une explosion de saveurs', 'en' => 'Grilled cashew nuts: full of flavour', 'ar' => 'الكاجو المشوي: نكهة غنية'], ['fr' => 'Une texture croquante et une saveur affirmée.', 'en' => 'A crisp texture and distinctive flavour.', 'ar' => 'قوام مقرمش ونكهة مميزة.'], 'hero-03.jpg'],
        ];
        foreach ($posts as $index => [$slug, $title, $excerpt, $image]) {
            Post::updateOrCreate(['slug' => $slug], [
                'user_id' => $author->id,
                'title' => $title,
                'excerpt' => $excerpt,
                'content' => [
                    'fr' => "## {$title['fr']}\n\n{$excerpt['fr']}",
                    'en' => "## {$title['en']}\n\n{$excerpt['en']}",
                    'ar' => "## {$title['ar']}\n\n{$excerpt['ar']}",
                ],
                'featured_image' => 'assets/photography/'.$image,
                'type' => 'blog',
                'status' => 'published',
                'published_at' => now()->subDays(30 - $index),
            ]);
        }
    }

    private function seedSettings(): void
    {
        $privacy = [
            'title' => ['fr' => 'Politique de confidentialité', 'en' => 'Privacy policy', 'ar' => 'سياسة الخصوصية'],
            'content' => ['fr' => 'SoFood Tchad collecte les informations que vous envoyez dans ses formulaires afin de répondre à votre demande. Elles ne sont utilisées qu’à cette fin et conservées pendant la durée nécessaire à son traitement. Pour toute question concernant vos données, écrivez à contact@sofoodtchad.td.', 'en' => 'SoFood Tchad collects the information you submit through its forms to answer your enquiry. It is used only for that purpose and kept for as long as necessary to handle it. For questions about your data, email contact@sofoodtchad.td.', 'ar' => 'تجمع سوفود تشاد المعلومات التي ترسلها عبر النماذج للرد على طلبك. تستخدم لهذا الغرض فقط وتحفظ للمدة اللازمة لمعالجته. لأي سؤال عن بياناتك، راسل contact@sofoodtchad.td.'],
            'status' => 'published',
        ];
        $terms = [
            'title' => ['fr' => 'Conditions d’utilisation', 'en' => 'Terms of use', 'ar' => 'شروط الاستخدام'],
            'content' => ['fr' => 'Les informations présentées sur ce site décrivent les produits et activités de SoFood Tchad. Les disponibilités, formats, prix et conditions commerciales peuvent évoluer. Contactez notre équipe pour obtenir une proposition adaptée à votre demande.', 'en' => 'The information on this website describes SoFood Tchad products and activities. Availability, sizes, prices and commercial terms may change. Contact our team for a proposal suited to your enquiry.', 'ar' => 'تصف المعلومات على هذا الموقع منتجات وأنشطة سوفود تشاد. قد تتغير التوفرات والأحجام والأسعار والشروط التجارية. تواصل مع فريقنا للحصول على عرض يناسب طلبك.'],
            'status' => 'published',
        ];
        $settings = [
            ['contact_email', 'contact@sofoodtchad.td', 'email', 'contact'],
            ['contact_phone', '+235 66 29 32 20', 'text', 'contact'],
            ['contact_whatsapp', '+235 66 29 32 20', 'text', 'contact'],
            ['site_name', 'SoFood Tchad', 'text', 'general'],
            ['privacy_policy', json_encode($privacy, JSON_UNESCAPED_UNICODE), 'json', 'legal'],
            ['terms_of_service', json_encode($terms, JSON_UNESCAPED_UNICODE), 'json', 'legal'],
        ];
        foreach ($settings as [$key, $value, $type, $group]) {
            Setting::updateOrCreate(['key' => $key], compact('value', 'type', 'group'));
        }
    }
}
