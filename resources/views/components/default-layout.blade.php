@props(['title', 'section_title' => 'Menu'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/fill/style.css" />
    <title>{{ $title }}</title>
</head>
<body class="bg-zinc-100">
    <main x-data="{ open: false }">
        <header class="flex items-center justify-between sm:justify-start gap-8 bg-white border-b border-zinc-300 sticky top-0 px-3 sm:px-8 py-4 z-50">
            <h2 class="text-lg sm:text-xl font-bold text-zinc-800">Sistem Produk & Kategori
</h2>
            
            <nav>
                <ul class="hidden sm:flex gap-2">
                    <li>
                        <a href="{{ route('dashboard') }}" 
                           class="{{ request()->is('dashboard') ? 'text-black bg-zinc-100' : 'text-zinc-500' }} 
                           block px-3 py-1.5 rounded-md font-semibold hover:text-black hover:bg-zinc-50 text-sm transition-all">
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('products.index') }}" 
                           class="{{ request()->is('products*') ? 'text-black bg-zinc-100' : 'text-zinc-500' }} 
                           block px-3 py-1.5 rounded-md font-semibold hover:text-black hover:bg-zinc-50 text-sm transition-all">
                            products
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('category.index') }}" 
                           class="{{ request()->is('categories*') ? 'text-black bg-zinc-100' : 'text-zinc-500' }} 
                           block px-3 py-1.5 rounded-md font-semibold hover:text-black hover:bg-zinc-50 text-sm transition-all">
                            Categories    
                        </a>
                    </li>
                    <li>
                        <a href="#" 
                           class="{{ request()->is('profile') ? 'text-black bg-zinc-100' : 'text-zinc-500' }} 
                           block px-3 py-1.5 rounded-md font-semibold hover:text-black hover:bg-zinc-50 text-sm transition-all">
                            Profile
                        </a>
                    </li>
                </ul>
            </nav>

            <button x-on:click="open = !open" class="block sm:hidden bg-zinc-50 border border-zinc-300 p-2 rounded">
                <i class="ph ph-list block text-zinc-600 text-xl"></i>
            </button>

            <div x-show="open" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="bg-white border border-zinc-300 shadow-xl rounded-lg sm:hidden absolute top-16 right-3 w-48 py-2 overflow-hidden">
                <ul class="flex flex-col">
                    <li x-on:click="open = false">
                        <a href="{{ route('dashboard') }}" class="block px-4 py-2.5 text-zinc-600 text-sm hover:bg-zinc-100 {{ request()->is('dashboard') ? 'font-bold text-black bg-zinc-50' : '' }}">Dashboard</a>
                    </li>
                    <li x-on:click="open = false">
                        <a href="{{ route('products.index') }}" class="block px-4 py-2.5 text-zinc-600 text-sm hover:bg-zinc-100 {{ request()->is('students*') ? 'font-bold text-black bg-zinc-50' : '' }}">Students</a>
                    </li>
                    <li x-on:click="open = false">
                        <a href="{{ route('category.index') }}" class="block px-4 py-2.5 text-zinc-600 text-sm hover:bg-zinc-100 {{ request()->is('majors*') ? 'font-bold text-black bg-zinc-50' : '' }}">Majors</a>
                    </li>
                    <li x-on:click="open = false">
                        <a href="#" class="block px-4 py-2.5 text-zinc-600 text-sm hover:bg-zinc-100">Profile</a>
                    </li>
                </ul>
            </div>
        </header>

        <section class="px-3 sm:px-8 py-6 flex flex-col gap-6">

            @if (session('success'))
                <div class="bg-green-50 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative shadow-sm flex items-center gap-3">
                    <i class="ph ph-check-circle text-xl"></i>
                    <span class="block sm:inline text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            <h1 class="text-3xl font-bold text-zinc-800">{{ $section_title }}</h1>
            
            <div class="min-h-[50vh]">
                {{ $slot }}
            </div>
        </section>
        
        <footer class="px-3 sm:px-8 py-8 mt-auto border-t border-zinc-200">
            <p class="text-center text-zinc-400 text-xs">
                &copy; {{ date('Y') }} products Management System. Built with Laravel & Tailwind.
            </p>
        </footer>
    </main>
</body>
</html>