@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-700 bg-dark text-white placeholder-gray-500 focus:border-accent focus:ring-accent rounded-lg shadow-sm']) }}>
