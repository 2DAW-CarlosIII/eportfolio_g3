@props([
    'titulo' => null,
    'titulo0' => 'incio 2',
    'titulo1' => 'pagina2',
    'titulo2' => 'pagina3',
    'titulo3' => 'pagina4',
])
<header class="px-8 py-4 bg-[#0d0e11] border-b border-gray-800">
    <div class="flex items-center text-white justify-between mx-auto w-full max-w-7xl">
        <a href="/" class="flex items-center gap-2">
            <i class="bi bi-send-fill text-xl text-[#cff245]"></i> <span>ePortfolio</span>
        </a>

        <x-navbar />

        <a href="" class="text-sm py-1 px-4 border rounded-xl">
            Contact
        </a>
          @auth
            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-m font-medium capitalize ring-1 ring-inset bg-[#cff245] text-black">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-500 px-4 py-2 text-sm border border-gray-700 text-white hover:bg-[#cff245] hover:text-black">Salir</button>
            </form>
        @endauth
        @guest
        <div>
            <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 rounded-xl font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-500 px-4 py-2 text-sm border border-gray-700 text-white hover:bg-[#cff245] hover:text-black">Entrar</a>
            <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 rounded-xl font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-500 px-4 py-2 text-sm border border-gray-700 text-white hover:bg-[#cff245] hover:text-black">Registrarse</a>
        </div>
        @endguest
    
    </div>
</header>
