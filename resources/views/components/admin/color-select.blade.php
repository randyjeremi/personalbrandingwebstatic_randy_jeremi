{{-- Pilihan warna jalur (yellow, orange, ...) dalam bentuk lingkaran. --}}
@props([
    'name' => 'color',
    'value' => 'yellow',
    'colors' => ['yellow', 'orange', 'red', 'green', 'blue', 'pink'],
])

<div class="swatches" role="radiogroup">
    @foreach ($colors as $color)
        <label class="swatch" title="{{ $color }}">
            <input type="radio" name="{{ $name }}" value="{{ $color }}" @checked(old($name, $value) === $color)>
            <span class="lb lb--{{ $color }}"></span>
            <span class="sr-only">{{ $color }}</span>
        </label>
    @endforeach
</div>
