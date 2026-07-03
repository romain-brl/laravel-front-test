<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Default Title' }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('modal', { open: false })
        })
    </script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body x-data>


    <header class="container mx-auto px-4">
       <div class="header-content">
            <nav class="navbar flex justify-between items-center" x-data="{ current: window.location.pathname }">
                <div class="logo">
                    <img class="h-24 w-auto" src="{{ asset('storage/valorant-logo.png') }}" alt="Valorant Logo">
                </div>
                <div class="flex flex-col justify-between md:hidden w-12 h-10">
                    <span class="block h-1 bg-black"></span><span class="block h-1 bg-black"></span><span class="block h-1 bg-black"></span>
                </div>
                <ul class="hidden md:flex gap-4 lg:gap-12 text-lg">
                    <li><a href="/" class="hover:border-b border-gray-300 " :class="current  === '/' ? 'text-black' : 'text-gray-500'">Accueil</a></li>
                    <li><a href="/products"  class="hover:border-b border-gray-300" :class="current  === '/products' ? 'text-black' : 'text-gray-500'">Produits</a></li>
                    <li><a href="/about" class="hover:border-b border-gray-300 ":class="current  === '/about' ? 'text-black' : 'text-gray-500'">A propos</a></li>
                    <li><a href="/faq"class="hover:border-b border-gray-300"  :class="current  === '/faq' ? 'text-black' : 'text-gray-500'">FAQ</a></li>
                    <li><a href="#Cmodal" @click.prevent="$store.modal.open = true" class="hover:border-b border-gray-300 text-gray-500">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>
  
            {{ $slot }}

        <x-layout-footer />
        <x-modal-form/>

</body>
</html>