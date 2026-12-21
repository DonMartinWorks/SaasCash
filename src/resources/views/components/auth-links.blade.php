<div class="mt-12">
    <div class="bg-neutral-50 px-4 py-2.5 rounded-md border border-neutral-200 shadow-lg">
        <div class="flex justify-between">
            @if (Route::has('login'))
            <a href="{{ route('login') }}"
                class="text-gray-600 capitalize hover:underline hover:underline-offset-4 hover:decoration-amber-500 text-sm font-medium">
                Iniciar Sesión
            </a>
            @endif

            @if (Route::has('register'))
            <a href="{{ route('register') }}"
                class="text-gray-600 capitalize hover:underline hover:underline-offset-4 hover:decoration-amber-500 text-sm font-medium">
                Registrarse
            </a>
            @endif
        </div>
    </div>
</div>
