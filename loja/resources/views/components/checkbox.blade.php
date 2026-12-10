@props(['name', 'label', 'checked' => false])
<label class="inline-flex cursor-pointer items-center gap-2 text-sm text-gray-700">
    <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $checked))
        class="size-4 rounded border-gray-300 accent-[var(--brand)]">
    {{ $label }}
</label>
