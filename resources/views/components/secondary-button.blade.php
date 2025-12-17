<button {{ $attributes->merge([
    'type' => 'button',
    'class' => 'inline-flex items-center px-6 py-2 
                bg-pink-100 hover:bg-pink-200 
                text-pink-700 font-semibold rounded-md shadow 
                focus:outline-none focus:ring-2 focus:ring-pink-400 focus:ring-offset-2
                disabled:opacity-25 transition ease-in-out duration-150'
]) }}>
    {{ $slot }}
</button>

