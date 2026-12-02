{{--
    Satu baris form: label + input (slot) + petunjuk + pesan error validasi.
    Contoh: <x-admin.field name="title" label="Judul" required><input ...></x-admin.field>
--}}
@props([
    'name',
    'label',
    'hint' => null,
    'required' => false,
])

@php $errorKey = str_replace(['[', ']'], ['.', ''], $name); @endphp

<div {{ $attributes->merge(['class' => 'field'.($errors->has($errorKey) || $errors->has($errorKey.'.*') ? ' has-error' : '')]) }}>
    <label class="field__label" for="{{ $name }}">{{ $label }} @if ($required)<span class="req" aria-hidden="true">*</span>@endif</label>
    {{ $slot }}
    @if ($hint)
        <p class="field__hint">{{ $hint }}</p>
    @endif
    @foreach (array_unique(array_merge($errors->get($errorKey), \Illuminate\Support\Arr::flatten($errors->get($errorKey.'.*')))) as $message)
        <p class="field__error">{{ $message }}</p>
    @endforeach
</div>
