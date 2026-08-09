@php
    $email = setting('contact_email', 'contact@sofoodtchad.td');
    $phone = setting('contact_phone', '+235 66 29 32 20');
    $footerProducts = \App\Models\Product::active()->ordered()->take(3)->get();
@endphp
<footer class="sf-footer">
    <div class="sf-footer__inner">
        <div class="sf-footer__brand"><img src="{{ asset('assets/brand/sofood-logo-light.png') }}" alt="SoFood Tchad" width="174" height="40"><p>{{ __('site.brand.tagline') }} {{ __('site.brand.description') }}</p></div>
        <div class="sf-footer__links"><h4>{{ __('site.footer.products') }}</h4>@foreach($footerProducts as $product)<a href="{{ route('products.show', $product->slug) }}">{{ clean_public_title($product->name) }}</a>@endforeach</div>
        <div class="sf-footer__links"><h4>{{ __('site.footer.company') }}</h4><a href="{{ route('about') }}">{{ __('site.nav.about') }}</a><a href="{{ route('about') }}#savoir-faire">{{ __('site.nav.craft') }}</a><a href="{{ route('export.index') }}">{{ __('site.nav.export') }}</a><a href="{{ route('partners.index') }}">{{ __('site.nav.partners') }}</a><a href="{{ route('blog.index') }}">{{ __('site.nav.blog') }}</a></div>
        <div class="sf-footer__links"><h4>{{ __('site.footer.contact') }}</h4><a class="sf-footer__contact" href="mailto:{{ $email }}">{{ $email }}</a><a class="sf-footer__contact" href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a><span>{{ __('site.contact.address') }}</span></div>
    </div>
    <div class="sf-footer__bottom"><span>© {{ now()->year }} SoFood Tchad. {{ __('site.footer.legal') }} &nbsp; <a href="{{ route('legal.privacy') }}">{{ __('site.footer.privacy') }}</a> · <a href="{{ route('legal.terms') }}">{{ __('site.footer.terms') }}</a></span><span>{{ __('site.contact.address') }}</span></div>
</footer>
