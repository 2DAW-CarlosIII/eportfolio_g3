@props([
    'titulo'  => null,
    'titulo0' => 'incio 2',
    'titulo1' => 'pagina2',
    'titulo2' => 'pagina3',
    'titulo3' => 'pagina4',
])

<header class="px-8 py-4 bg-[#0d0e11] border-b border-gray-800">
    <div class="flex items-center justify-between w-full mx-auto text-white max-w-7xl">
        
   
        <a href="/" class="flex items-center gap-2">
            <i class="bi bi-send-fill text-xl text-[#cff245]"></i>
            <span>ePortfolio</span>
        </a>

        <x-navbar />

   
        <div class="flex items-center gap-4">
            <a href="#" class="px-4 py-1 text-sm border rounded-xl">
                Contact
            </a>

            @guest
                <a href="{{ route('login') }}" class="px-4 py-1 text-sm border rounded-xl hover:bg-gray-700">
                    Entrar
                </a>
                <a href="{{ route('register') }}" class="px-4 py-1 text-sm border rounded-xl hover:bg-gray-700">
                    Registrarse
                </a>
            @endguest

            @auth
                <span class="text-sm text-gray-300">
                    {{ Auth::user()->name }}
                </span>
                
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-1 text-sm text-red-400 hover:text-red-300">
                        Salir
                    </button>
                </form>
            @endauth
        </div>

    </div>
</header>

