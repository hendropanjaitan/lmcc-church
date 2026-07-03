<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-gradient-to-r from-[#3d9eff] to-[#2563eb] border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-[#3d9eff] focus:ring-offset-2 focus:ring-offset-[#06101f] transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
