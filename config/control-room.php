<?php

use App\Models\ContentBlock;
use App\Models\Location;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Post;
use App\Models\ProcessStep;
use App\Models\Product;
use App\Models\Redirect;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;

return [
    'locales' => ['fr' => 'Français', 'en' => 'English', 'ar' => 'العربية'],

    'permissions' => [
        'dashboard.view' => 'View dashboard',
        'homepage.manage' => 'Manage homepage',
        'about.manage' => 'Manage About page',
        'export.manage' => 'Manage Export & Distribution',
        'products.manage' => 'Manage products',
        'articles.manage' => 'Manage news and articles',
        'partners.manage' => 'Manage partners',
        'process.manage' => 'Manage production process',
        'media.manage' => 'Manage media library',
        'enquiries.manage' => 'Manage enquiries',
        'translations.manage' => 'Manage translations',
        'content.publish' => 'Publish content',
        'settings.manage' => 'Manage settings and locations',
        'seo.manage' => 'Manage SEO and redirects',
        'users.manage' => 'Manage users and roles',
        'activity.view' => 'View activity and revisions',
    ],

    'role_defaults' => [
        'admin' => ['*'],
        'content_manager' => ['dashboard.view', 'homepage.manage', 'about.manage', 'export.manage', 'products.manage', 'articles.manage', 'partners.manage', 'process.manage', 'media.manage', 'enquiries.manage', 'translations.manage', 'content.publish', 'seo.manage', 'activity.view'],
        'editor' => ['dashboard.view', 'homepage.manage', 'about.manage', 'export.manage', 'products.manage', 'articles.manage', 'partners.manage', 'process.manage', 'media.manage', 'enquiries.manage', 'translations.manage'],
        'translator' => ['dashboard.view', 'translations.manage'],
    ],

    'revision_models' => [
        Product::class, Partner::class, Post::class, Page::class, ProcessStep::class,
        ContentBlock::class, Location::class, Setting::class, Redirect::class, User::class, Role::class,
    ],

    'website_pages' => [
        'homepage' => [
            'label' => 'Homepage',
            'permission' => 'homepage.manage',
            'sections' => [
                'hero_copy' => ['label' => '1. Hero copy', 'fields' => [
                    'eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'default' => ['fr' => 'SoFood SoGood', 'en' => 'SoFood SoGood', 'ar' => 'SoFood SoGood'], 'max' => 60],
                    'title' => ['label' => 'Heading', 'type' => 'text', 'translation' => 'site.home.title', 'max' => 90],
                    'intro' => ['label' => 'Supporting text', 'type' => 'textarea', 'translation' => 'site.home.intro', 'max' => 240],
                ]],
                'about' => ['label' => '2. About teaser', 'fields' => [
                    'eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'translation' => 'fidelity.home.about_eyebrow', 'max' => 80],
                    'title' => ['label' => 'Heading', 'type' => 'text', 'translation' => 'fidelity.home.about_title', 'max' => 100],
                    'intro' => ['label' => 'Body', 'type' => 'textarea', 'translation' => 'fidelity.home.about_intro', 'max' => 420],
                ]],
                'products' => ['label' => '3. Products', 'fields' => [
                    'eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'translation' => 'fidelity.home.products_eyebrow', 'max' => 80],
                    'title' => ['label' => 'Heading', 'type' => 'text', 'translation' => 'fidelity.home.products_title', 'max' => 100],
                    'intro' => ['label' => 'Body', 'type' => 'textarea', 'translation' => 'fidelity.home.products_intro', 'max' => 300],
                ]],
                'production' => ['label' => '4. Quality / production', 'fields' => [
                    'eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'translation' => 'fidelity.home.production_eyebrow', 'max' => 80],
                    'title' => ['label' => 'Heading', 'type' => 'text', 'translation' => 'fidelity.home.production_title', 'max' => 100],
                    'intro' => ['label' => 'Body', 'type' => 'textarea', 'translation' => 'fidelity.home.production_intro', 'max' => 300],
                ]],
                'partners' => ['label' => '5. Partners', 'fields' => [
                    'eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'translation' => 'fidelity.partner_signature.eyebrow', 'max' => 80],
                    'title' => ['label' => 'Heading', 'type' => 'text', 'translation' => 'fidelity.partner_signature.title', 'max' => 100],
                    'intro' => ['label' => 'Body', 'type' => 'textarea', 'translation' => 'fidelity.partner_signature.intro', 'max' => 300],
                ]],
                'news' => ['label' => '6. News', 'fields' => [
                    'eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'translation' => 'fidelity.home.news_eyebrow', 'max' => 80],
                    'title' => ['label' => 'Heading', 'type' => 'text', 'translation' => 'fidelity.home.news_title', 'max' => 100],
                ]],
                'cta' => ['label' => '7. Final CTA', 'fields' => [
                    'eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'translation' => 'fidelity.home.cta_eyebrow', 'max' => 80],
                    'title' => ['label' => 'Heading', 'type' => 'text', 'translation' => 'fidelity.home.cta_title', 'max' => 100],
                    'text' => ['label' => 'Body', 'type' => 'textarea', 'translation' => 'fidelity.home.cta_text', 'max' => 300],
                ]],
            ],
        ],
        'about' => [
            'label' => 'À propos',
            'permission' => 'about.manage',
            'sections' => [
                'history' => ['label' => 'Notre histoire', 'image' => true, 'fields' => [
                    'eyebrow' => ['label' => 'Eyebrow', 'type' => 'text', 'translation' => 'fidelity.about.history_eyebrow', 'max' => 80],
                    'heading' => ['label' => 'Section heading', 'type' => 'text', 'translation' => 'fidelity.about.history', 'max' => 100],
                    'intro' => ['label' => 'Introduction', 'type' => 'textarea', 'translation' => 'fidelity.about.history_intro', 'max' => 320],
                    'title' => ['label' => 'Story title', 'type' => 'text', 'translation' => 'fidelity.about.history_title', 'max' => 120],
                    'paragraph_1' => ['label' => 'Story paragraph 1', 'type' => 'textarea', 'translation' => 'fidelity.about.history_paragraphs.0', 'max' => 900],
                    'paragraph_2' => ['label' => 'Story paragraph 2', 'type' => 'textarea', 'translation' => 'fidelity.about.history_paragraphs.1', 'max' => 900],
                    'paragraph_3' => ['label' => 'Story paragraph 3', 'type' => 'textarea', 'translation' => 'fidelity.about.history_paragraphs.2', 'max' => 900],
                    'caption' => ['label' => 'Image caption', 'type' => 'text', 'translation' => 'fidelity.about.history_location', 'max' => 120],
                    'pillar_1_title' => ['label' => 'Pillar 1 title', 'type' => 'text', 'translation' => 'fidelity.about.history_chapters.0.0', 'max' => 80],
                    'pillar_1_text' => ['label' => 'Pillar 1 description', 'type' => 'textarea', 'translation' => 'fidelity.about.history_chapters.0.1', 'max' => 280],
                    'pillar_2_title' => ['label' => 'Pillar 2 title', 'type' => 'text', 'translation' => 'fidelity.about.history_chapters.1.0', 'max' => 80],
                    'pillar_2_text' => ['label' => 'Pillar 2 description', 'type' => 'textarea', 'translation' => 'fidelity.about.history_chapters.1.1', 'max' => 280],
                    'pillar_3_title' => ['label' => 'Pillar 3 title', 'type' => 'text', 'translation' => 'fidelity.about.history_chapters.2.0', 'max' => 80],
                    'pillar_3_text' => ['label' => 'Pillar 3 description', 'type' => 'textarea', 'translation' => 'fidelity.about.history_chapters.2.1', 'max' => 280],
                ]],
                'craft' => ['label' => 'Notre savoir-faire', 'fields' => [
                    'text' => ['label' => 'Body', 'type' => 'textarea', 'translation' => 'fidelity.about.craft_text', 'max' => 500],
                    'quote' => ['label' => 'Quote', 'type' => 'textarea', 'translation' => 'fidelity.about.quote', 'max' => 260],
                ]],
                'quality' => ['label' => 'Qualité & conditionnement', 'fields' => [
                    'title' => ['label' => 'Heading', 'type' => 'text', 'translation' => 'fidelity.about.quality_title', 'max' => 100],
                ]],
                'cta' => ['label' => 'Final CTA', 'fields' => [
                    'text' => ['label' => 'Body', 'type' => 'textarea', 'translation' => 'fidelity.about.cta_text', 'max' => 300],
                ]],
            ],
        ],
        'export' => [
            'label' => 'Export & Distribution',
            'permission' => 'export.manage',
            'sections' => [
                'hero' => ['label' => 'Hero', 'fields' => [
                    'title' => ['label' => 'Heading', 'type' => 'text', 'translation' => 'fidelity.export.title', 'max' => 120],
                    'intro' => ['label' => 'Introduction', 'type' => 'textarea', 'translation' => 'fidelity.export.intro', 'max' => 360],
                ]],
                'products' => ['label' => 'Featured products', 'fields' => [
                    'title' => ['label' => 'Heading', 'type' => 'text', 'translation' => 'fidelity.export.products_title', 'max' => 100],
                    'intro' => ['label' => 'Introduction', 'type' => 'textarea', 'translation' => 'fidelity.export.products_intro', 'max' => 300],
                ]],
                'process' => ['label' => 'B2B process', 'fields' => [
                    'why_title' => ['label' => 'Why us heading', 'type' => 'text', 'translation' => 'fidelity.export.why_title', 'max' => 100],
                    'craft_title' => ['label' => 'Process heading', 'type' => 'text', 'translation' => 'fidelity.export.craft_title', 'max' => 100],
                    'craft_text' => ['label' => 'Process copy', 'type' => 'textarea', 'translation' => 'fidelity.export.craft_text', 'max' => 420],
                ]],
                'cta' => ['label' => 'CTA', 'fields' => [
                    'title' => ['label' => 'Heading', 'type' => 'text', 'translation' => 'fidelity.export.cta_title', 'max' => 100],
                    'text' => ['label' => 'Body', 'type' => 'textarea', 'translation' => 'fidelity.export.cta_text', 'max' => 360],
                ]],
            ],
        ],
    ],
];
