<button {{ $attributes->merge([
    'type' => 'submit',
    'class' => 'inline-flex items-center px-6 py-2 
                bg-pink-600 hover:bg-pink-700 
                text-white font-semibold rounded-md shadow 
                focus:outline-none focus:ring-2 focus:ring-pink-400 focus:ring-offset-2
                disabled:opacity-25 transition ease-in-out duration-150'
]) }}>
    {{ $slot }}
</button>


