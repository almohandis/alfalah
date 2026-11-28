@props(['label', 'name' => null, 'for' => null, 'hint' => null])

<div {{ $attributes }}>
    <label class="label" @if ($for ?? $name) for="{{ $for ?? $name }}" @endif>{{ $label }}</label>
    {{ $slot }}
    @if ($hint)
        <p class="hint">{{ $hint }}</p>
    @endif
    @if ($name)
        @error($name)
            <p class="mt-1.5 text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    @endif
</div>
