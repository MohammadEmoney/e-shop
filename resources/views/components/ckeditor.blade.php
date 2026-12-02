@props([
    'label' => null,
    'model' => null,
    'name' => null,
    'height' => 300,
    'required' => false,
])

{{-- Reusable CKEditor rich-text editor bound to a Livewire property via Alpine
     $wire.entangle. Persian UI + RTL content direction by default. Initialized
     inside x-init (runs once per mount) and wrapped in wire:ignore so Livewire
     does not destroy the editor on re-render. --}}
<div
    wire:ignore
    x-data="{ value: $wire.entangle('{{ $model }}') }"
    x-init="
        $nextTick(() => {
            const el = $el.querySelector('textarea');
            const editor = CKEDITOR.replace(el, {
                language: 'fa',
                contentsLangDirection: 'rtl',
                height: {{ $height }},
                contentsCss: ['body { font-family: Tahoma, sans-serif; font-size: 14px; direction: rtl; text-align: right; }'],
                toolbar: [
                    { name: 'clipboard', items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo'] },
                    { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript', '-', 'RemoveFormat'] },
                    { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock'] },
                    { name: 'links', items: ['Link', 'Unlink'] },
                    { name: 'insert', items: ['Image', 'Table', 'HorizontalRule', 'SpecialChar'] },
                    { name: 'styles', items: ['Format', 'Font', 'FontSize'] },
                    { name: 'colors', items: ['TextColor', 'BGColor'] },
                    { name: 'tools', items: ['Maximize', 'Source'] },
                ],
            });
            editor.setData(value || '');
            editor.on('change', () => { value = editor.getData(); });
            editor.on('blur', () => { value = editor.getData(); });
        });
    "
>
    @if ($label)
        <label for="{{ $model }}" class="mb-2.5 block text-sm font-medium text-dark">{{ $label }}</label>
    @endif
    <textarea
        id="{{ $model }}"
        name="{{ $name ?? $model }}"
        {{ $required ? 'required' : '' }}
        {{ $attributes }}
    ></textarea>
</div>