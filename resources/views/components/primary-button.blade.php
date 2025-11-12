<button {{ $attributes->merge(['type' => 'submit', 'class' => 'monterey-btn-primary text-xs font-semibold uppercase tracking-widest']) }}>
    {{ $slot }}
</button>
