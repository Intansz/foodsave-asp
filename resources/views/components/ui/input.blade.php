@props(['disabled' => false])
<input @disabled($disabled)
    {{ $attributes->merge(['class' => 'block w-full rounded-lg border-gray-300 bg-white text-ink shadow-sm focus:border-brand focus:ring-brand disabled:bg-gray-100']) }}>
