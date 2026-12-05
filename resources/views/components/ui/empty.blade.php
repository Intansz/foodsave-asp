@props(['title', 'message' => null])
<div class="rounded-card border border-dashed border-gray-300 bg-white px-6 py-10 text-center">
    <p class="text-base font-semibold text-ink">{{ $title }}</p>
    @if ($message)
        <p class="mt-1 text-sm text-ink-soft">{{ $message }}</p>
    @endif
    @if (trim((string) $slot) !== '')
        <div class="mt-4">{{ $slot }}</div>
    @endif
</div>
