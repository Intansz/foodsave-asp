<textarea
    {{ $attributes->merge(['rows' => 3, 'class' => 'block w-full rounded-lg border-gray-300 bg-white text-ink shadow-sm focus:border-brand focus:ring-brand']) }}>{{ $slot }}</textarea>
