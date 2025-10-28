@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-red-600 text-green-600']) }}>
        {{ $status }}
    </div>
@endif

{{-- @props(['status'])

@if ($status)
    <div
        x-data="{ shown: true, timeout: null }"
        x-init="
            $wire.on('saved', () => {
                clearTimeout(timeout);
                shown = true;
                timeout = setTimeout(() => { shown = false }, 2000);
            });
        "
        x-show="shown"
        x-transition
        class="mb-4 text-sm font-medium text-green-600"
    >
        {{ $status }}
    </div>
@endif --}}
