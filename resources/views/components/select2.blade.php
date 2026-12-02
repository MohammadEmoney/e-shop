@props([
    'label' => null,
    'model' => null,
    'placeholder' => 'انتخاب کنید',
    'name' => null,
    'allowClear' => false,
    'required' => false,
    'live' => false,
    'multiple' => false,
])

{{-- Reusable Select2 dropdown bound to a Livewire property via Alpine $wire.entangle.
     Select2 is initialized inside Alpine x-init (runs once per element mount) which
     avoids the destroy/re-init conflict that causes the Select2 console error.

     When `live` is true the bound property syncs to the server immediately on
     change (triggers updated* hooks), e.g. to reload dependent options/attributes
     after a category is picked.

     When `multiple` is true the bound property holds an array of selected values
     and Select2 renders as a multi-select searchable dropdown. --}}
<div
    wire:ignore
    x-data="{ value: $wire.entangle('{{ $model }}'){{ $live ? '.live' : '' }} }"
    x-init="
        $nextTick(() => {
            const el = $el.querySelector('select');
            const multiple = {{ $multiple ? 'true' : 'false' }};
            const allowClear = {{ $allowClear ? 'true' : 'false' }};
            $(el).select2({
                placeholder: '{{ $placeholder }}',
                allowClear: allowClear,
                multiple: multiple,
                width: '100%',
            });
            // Reflect the Livewire value into Select2 (array when multiple).
            $(el).val(value || (multiple ? [] : null)).trigger('change');
            // Sync Select2 changes back into the Livewire property.
            $(el).on('change', () => {
                value = multiple ? ($(el).val() || []) : $(el).val();
            });
            // Keep Select2 in sync if Livewire changes the value from elsewhere.
            Livewire.hook('commit', ({ succeed }) => {
                succeed(() => {
                    if (multiple) {
                        const current = $(el).val() || [];
                        if (current.join(',') !== (value || []).join(',')) {
                            $(el).val(value || []).trigger('change');
                        }
                    } else if (String($(el).val()) !== String(value)) {
                        $(el).val(value).trigger('change');
                    }
                });
            });
        });
    "
>
    @if ($label)
        <label for="{{ $model }}" class="mb-2.5 block text-sm font-medium text-dark">{{ $label }}</label>
    @endif
    <select
        id="{{ $model }}"
        name="{{ $name ?? $model }}"
        @if ($multiple) multiple @endif
        {{ $attributes }}
        class="w-full rounded-lg border border-form-stroke bg-white px-5 py-3 text-sm text-dark outline-none focus:border-primary"
    >
        @if ($placeholder && ! $multiple)
            <option value=""></option>
        @endif
        {{ $slot }}
    </select>
</div>