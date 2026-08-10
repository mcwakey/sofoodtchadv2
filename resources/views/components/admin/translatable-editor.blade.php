@props([
    'name',
    'label',
    'model' => null,
    'required' => false,
    'rows' => 10,
    'placeholder' => '',
])

@php
    $locales = ['fr', 'en', 'ar'];
    $isRtl = fn($locale) => $locale === 'ar';
    $editorId = 'editor_' . $name . '_' . uniqid();
@endphp

<div {{ $attributes->merge(['class' => 'space-y-3']) }}>
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
        {{ $label }}
        @if($required)
            <span class="text-red-500">*</span>
        @endif
    </label>

    @foreach($locales as $locale)
        <div
            x-show="activeTab === '{{ $locale }}'"
            x-cloak
            class="relative"
            data-controlled-editor
        >
            <div class="flex items-center justify-between mb-2">
                <span class="text-gray-400 dark:text-gray-500 text-xs uppercase font-medium">{{ strtoupper($locale) }}</span>
                @if($locale === 'ar')
                    <span class="text-xs text-gray-400 dark:text-gray-500">RTL</span>
                @endif
            </div>
            <div class="mb-2 flex flex-wrap gap-1 rounded-t-lg border border-b-0 border-gray-300 bg-gray-50 p-2" role="toolbar" aria-label="{{ $label }} formatting">
                @foreach([
                    ['p', 'Paragraph'], ['h2', 'H2'], ['h3', 'H3'], ['h4', 'H4'],
                    ['strong', 'Bold'], ['em', 'Italic'], ['blockquote', 'Quote'],
                ] as [$command, $commandLabel])
                    <button type="button" data-rich-command="{{ $command }}" class="rounded-md border border-gray-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-gray-700 hover:border-green-600 hover:text-green-800">{{ $commandLabel }}</button>
                @endforeach
                <button type="button" data-rich-command="ul" class="rounded-md border border-gray-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-gray-700 hover:border-green-600 hover:text-green-800">Bullets</button>
                <button type="button" data-rich-command="ol" class="rounded-md border border-gray-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-gray-700 hover:border-green-600 hover:text-green-800">Numbered</button>
                <button type="button" data-rich-command="link" class="rounded-md border border-gray-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-gray-700 hover:border-green-600 hover:text-green-800">Link</button>
            </div>
            <textarea
                name="{{ $name }}[{{ $locale }}]"
                id="{{ $name }}_{{ $locale }}"
                rows="{{ $rows }}"
                placeholder="{{ $placeholder }}"
                @if($required && $locale === 'fr') required @endif
                class="wysiwyg-editor {{ $isRtl($locale) ? 'text-right' : '' }} block w-full rounded-b-lg border-gray-300 font-mono text-[13px] leading-6 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500"
                dir="{{ $isRtl($locale) ? 'rtl' : 'ltr' }}"
                data-locale="{{ $locale }}"
            >{{ old("{$name}.{$locale}", $model?->getTranslation($name, $locale, false) ?? '') }}</textarea>
            @error("{$name}.{$locale}")
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
    @endforeach
</div>

@once
    @push('scripts')
        <script>
            document.addEventListener('click', (event) => {
                const button = event.target.closest('[data-rich-command]');
                if (!button) return;
                const editor = button.closest('[data-controlled-editor]')?.querySelector('textarea');
                if (!editor) return;

                const command = button.dataset.richCommand;
                const start = editor.selectionStart;
                const end = editor.selectionEnd;
                const selected = editor.value.slice(start, end) || (command === 'link' ? 'link text' : 'Text');
                let replacement;

                if (command === 'link') {
                    const url = window.prompt('Enter an https:// or mailto: destination');
                    if (!url || !/^(https?:\/\/|mailto:)/i.test(url)) return;
                    replacement = `<a href="${url.replace(/["<>]/g, '')}">${selected}</a>`;
                } else if (command === 'ul' || command === 'ol') {
                    const items = selected.split(/\r?\n/).filter(Boolean).map((line) => `<li>${line}</li>`).join('\n');
                    replacement = `<${command}>\n${items}\n</${command}>`;
                } else {
                    replacement = `<${command}>${selected}</${command}>`;
                }

                editor.setRangeText(replacement, start, end, 'select');
                editor.dispatchEvent(new Event('input', { bubbles: true }));
                editor.focus();
            });
        </script>
    @endpush
@endonce
