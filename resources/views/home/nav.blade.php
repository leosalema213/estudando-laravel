<nav class="bg-gray-800 text-white shadow-md mb-6">
    <div class="container mx-auto flex items-center justify-between px-6 py-4">
        <!-- Logo -->
        <h1 class="text-2xl font-bold tracking-wider">
            <a href="{{route('home')}}" class="hover:text-blue-400 transition duration-300">Casa</a>
        </h1>

        <!-- Menu Principal -->
        <div class="relative">
            <ul class="flex items-center space-x-8">
                <!-- Item 1: Home -->
                <li class="group relative">
                    <a href="{{route('home')}}" class="hover:text-blue-400 py-2 transition duration-300 cursor-pointer flex items-center">
                        Home
                        <svg class="w-4 h-4 ml-1 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </a>
                    <!-- Submenu -->
                    <div class="absolute left-0 top-full pt-2 w-48 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 transform group-hover:translate-y-0 translate-y-2">
                        <div class="bg-white text-gray-800 rounded-md shadow-xl border border-gray-100 overflow-hidden">
                            <ul class="py-1">
                                <li><a href="#" class="block px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 transition-colors">Teste</a></li>
                            </ul>
                        </div>
                    </div>
                </li>

                <!-- Item 2: Cadastrar Alimento -->
                <li class="group relative">
                    <a href="#" class="hover:text-blue-400 py-2 transition duration-300 cursor-pointer flex items-center">
                        Cadastrar alimento
                        <svg class="w-4 h-4 ml-1 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </a>
                    <!-- Submenu -->
                    <div class="absolute left-0 top-full pt-2 w-48 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 transform group-hover:translate-y-0 translate-y-2">
                        <div class="bg-white text-gray-800 rounded-md shadow-xl border border-gray-100 overflow-hidden">
                            <ul class="py-1">
                                <li><a href="#" class="block px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 transition-colors">Teste</a></li>
                            </ul>
                        </div>
                    </div>
                </li>

                <!-- Item 3: Listar Alimento -->
                <li class="group relative">
                    <a href="#" class="hover:text-blue-400 py-2 transition duration-300 cursor-pointer flex items-center">
                        Alimentos
                        <svg class="w-4 h-4 ml-1 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </a>
                    <!-- Submenu -->
                    <div class="absolute right-0 top-full pt-2 w-48 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 transform group-hover:translate-y-0 translate-y-2">
                        <div class="bg-white text-gray-800 rounded-md shadow-xl border border-gray-100 overflow-hidden">
                            <ul class="py-1">
                                <li><a href="{{route('listar_alimentos')}}" class="block px-4 py-2 text-sm hover:bg-blue-50 hover:text-blue-600 transition-colors"> Listar alimento</a></li>
                            </ul>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>