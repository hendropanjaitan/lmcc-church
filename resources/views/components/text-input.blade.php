@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-white/20 bg-white/5 focus:border-[#3d9eff] focus:ring-[#3d9eff] rounded-md shadow-sm text-white placeholder-gray-500']) }}>
