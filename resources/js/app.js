import './bootstrap';
import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import {
    ArrowLeft,
    ArrowRight,
    Award,
    BookOpen,
    Check,
    ChevronDown,
    ChevronLeft,
    ChevronRight,
    CircleAlert,
    Cog,
    Copy,
    ExternalLink,
    Globe2,
    Headphones,
    HeartHandshake,
    Leaf,
    Link,
    Mail,
    Map,
    MapPin,
    Megaphone,
    Menu,
    MessageCircle,
    Newspaper,
    Package,
    PackageSearch,
    Phone,
    Search,
    ShieldCheck,
    Sparkles,
    Sun,
    Moon,
    TrendingUp,
    Truck,
    X,
    createIcons,
} from 'lucide';

Alpine.plugin(focus);

Alpine.data('siteHeader', () => ({
    drawerOpen: false,
    aboutOpen: false,
    openDrawer() {
        this.drawerOpen = true;
        document.documentElement.classList.add('sf-no-scroll');
    },
    closeDrawer() {
        this.drawerOpen = false;
        document.documentElement.classList.remove('sf-no-scroll');
        this.$nextTick(() => this.$refs.menuButton?.focus());
    },
    closeAbout() {
        this.aboutOpen = false;
    },
}));

Alpine.data('themeSwitcher', () => ({
    theme: document.documentElement.dataset.theme === 'dark' ? 'dark' : 'light',
    setTheme(theme) {
        this.theme = theme;
        document.documentElement.dataset.theme = theme;
        document.documentElement.style.colorScheme = theme;
        localStorage.setItem('sf-theme', theme);

        const themeColor = document.querySelector('meta[name="theme-color"]');
        if (themeColor) themeColor.content = theme === 'dark' ? '#152a18' : '#294e2d';
    },
}));

Alpine.data('homeCarousel', (count) => ({
    active: 0,
    timer: null,
    reducedMotion: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
    init() {
        if (!this.reducedMotion) this.play();
    },
    destroy() {
        this.pause();
    },
    play() {
        if (this.reducedMotion || this.timer || count < 2) return;
        this.timer = window.setInterval(() => this.advance(1, false), 6500);
    },
    pause() {
        if (!this.timer) return;
        window.clearInterval(this.timer);
        this.timer = null;
    },
    advance(direction, restart = true) {
        this.active = (this.active + direction + count) % count;
        if (restart) {
            this.pause();
            this.play();
        }
    },
    next() {
        this.advance(1);
    },
    previous() {
        this.advance(-1);
    },
    goTo(index) {
        this.active = index;
        this.pause();
        this.play();
    },
    statusText(template) {
        return template.replace('__CURRENT__', String(this.active + 1));
    },
}));

Alpine.data('productGallery', (images, initialImage) => ({
    images,
    active: initialImage || images[0] || '',
}));

Alpine.data('submissionForm', () => ({
    submitting: false,
    submit() {
        this.submitting = true;
    },
}));

Alpine.data('cookieConsent', () => ({
    accept() {
        document.cookie = 'sf_analytics_consent=accepted; Max-Age=31536000; Path=/; SameSite=Lax; Secure';
        window.location.reload();
    },
    reject() {
        document.cookie = 'sf_analytics_consent=rejected; Max-Age=31536000; Path=/; SameSite=Lax; Secure';
        this.$root.remove();
    },
}));

// Make Alpine available globally
window.Alpine = Alpine;
Alpine.start();

const iconSet = {
    ArrowLeft,
    ArrowRight,
    Award,
    BookOpen,
    Check,
    ChevronDown,
    ChevronLeft,
    ChevronRight,
    CircleAlert,
    Cog,
    Copy,
    ExternalLink,
    Globe2,
    Headphones,
    HeartHandshake,
    Leaf,
    Link,
    Mail,
    Map,
    MapPin,
    Megaphone,
    Menu,
    MessageCircle,
    Newspaper,
    Package,
    PackageSearch,
    Phone,
    Search,
    ShieldCheck,
    Sparkles,
    Sun,
    Moon,
    TrendingUp,
    Truck,
    X,
};

const renderIcons = () => createIcons({ icons: iconSet, attrs: { 'aria-hidden': 'true' } });

document.addEventListener('DOMContentLoaded', renderIcons, { once: true });
document.addEventListener('alpine:initialized', renderIcons);

document.addEventListener('click', async (event) => {
    const copyButton = event.target.closest('[data-copy-url]');
    if (!copyButton) return;

    try {
        await navigator.clipboard.writeText(copyButton.dataset.copyUrl || window.location.href);
        copyButton.dataset.copied = 'true';
        window.setTimeout(() => delete copyButton.dataset.copied, 1800);
    } catch {
        // The visible URL remains available if clipboard permission is denied.
    }
});

const analyticsId = document.querySelector('meta[name="ga-measurement-id"]')?.content;
if (analyticsId && document.cookie.includes('sf_analytics_consent=accepted')) {
    window.dataLayer = window.dataLayer || [];
    window.gtag = function gtag() { window.dataLayer.push(arguments); };
    window.gtag('js', new Date());
    window.gtag('config', analyticsId, { anonymize_ip: true });
    const script = document.createElement('script');
    script.async = true;
    script.src = `https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(analyticsId)}`;
    document.head.appendChild(script);
}
