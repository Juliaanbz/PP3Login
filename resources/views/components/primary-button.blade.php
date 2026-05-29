<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-transparent border-2 border-[#975BB3] rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#975BB3]/10 active:bg-[#975BB3]/20 focus:outline-none focus:ring-2 focus:ring-[#975BB3] focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition-all ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
