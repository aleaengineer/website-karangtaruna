<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-accent text-dark border border-transparent rounded-lg font-bold text-sm uppercase tracking-widest hover:bg-accent-600 focus:bg-accent-600 active:bg-accent-700 focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2 focus:ring-offset-dark transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
