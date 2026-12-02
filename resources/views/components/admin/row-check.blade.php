{{-- Checkbox satu baris. Shift+klik untuk memilih rentang baris sekaligus. --}}
@props(['id', 'label' => ''])

<td class="col-check" data-label="Pilih">
    <input type="checkbox" name="ids[]" value="{{ $id }}" form="bulk-form" data-row-check aria-label="Pilih {{ $label }}">
</td>
