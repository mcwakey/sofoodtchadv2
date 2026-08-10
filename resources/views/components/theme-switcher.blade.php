<div class="sf-langswitch sf-themeswitch" x-data="themeSwitcher" role="group" aria-label="{{ __('ui.theme.label') }}">
    <button class="sf-langswitch__btn sf-themeswitch__btn" type="button" @click="setTheme('light')" :aria-pressed="(theme === 'light').toString()" title="{{ __('ui.theme.light') }}">
        <i data-lucide="sun"></i>
        <span class="sf-visually-hidden">{{ __('ui.theme.light') }}</span>
    </button>
    <button class="sf-langswitch__btn sf-themeswitch__btn" type="button" @click="setTheme('dark')" :aria-pressed="(theme === 'dark').toString()" title="{{ __('ui.theme.dark') }}">
        <i data-lucide="moon"></i>
        <span class="sf-visually-hidden">{{ __('ui.theme.dark') }}</span>
    </button>
</div>
