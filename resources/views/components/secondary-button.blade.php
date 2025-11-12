<button {{ $attributes->merge(['type' => 'button', 'class' => 'monterey-btn-secondary text-xs font-semibold uppercase tracking-widest disabled:opacity-25']) }}>
    {{ $slot }}
</button>
