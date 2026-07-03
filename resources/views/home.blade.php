<x-layout>
    <x-slot:title>Home</x-slot>
    <section>
        <div class="header-text-home bg-cover text-white p-4 md:p-24 flex items-center h-screen max-h-[400px] md:max-h-[600px] lg:max-h-none">
            <div class="container mx-auto">
                <div class="md:w-1/2">
                    <h1 class="mb-4 text-2xl md:text-5xl font-bold font-['Montserrat']">Valorant</h1>
                    <h2 class="mb-8 text-sm md:text-3xl font-semibold font-['Montserrat'] md:mt-6 md:mb-12">
                        <span class="block md:inline">Valorant est un jeu de tir à la première personne</span>
                        <span class="block md:inline">développé et publié par Riot Games.</span>           
                    </h2>
                    <a href="#products-header" 
                        class="p-2 md:p-4 bg-black border border-black uppercase text-xs md:text-base hover:bg-white hover:text-black transition duration-300 ease-in-out">
                        découvrir nos produits
                    </a>
                </div>
            </div>
        </div>

       <div >
            <div class="text-center mt-8 mb-14"  id="products-header">
                <h1 class="mb-4 text-2xl md:text-5xl font-bold font-['Montserrat']">Nos produits</h1>
                <p class="text-grey">une sélection avec soin pour alier esthitique, qualité et performance.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-x-20 h-126 pb-36 pl-4 pr-4"  id="products" >
                <x-card-product title="Vandale Kuronami" price="1 755.00$" img="storage/Vandal_kuronami-L.png" />
                <x-card-product title="Vandale Prime" price="1 755.00$" img="storage/Vandal_prime-E.png" />
                <x-card-product title="Vandale Ion" price="1 755.00$" img="storage/Vandal_ion-E.png" />
                <x-card-product title="Vandale Gaia" price="1 755.00$" img="storage/Vandal_gaia-E.png" />
            </div> 

            <div class=" bg-white mb:bg-beige text-center mx-auto pt-14 ">
                <h1 class="mb-4 text-2xl md:text-5xl font-bold font-['Montserrat']">ils nous font confiance</h1>
               <div class="partner-logos grid grid-cols-1 md:grid-cols-5 gap-x-20  max-w-5xl place-items-center  mx-auto py-8 px-4  ">
                    <div class="flex flex-col items-center md:items-start  ">
                        <img class="hover:scale-125 h-20 md:h-28 w-auto object-contain pt-4 pb-4 md:pt-0 md:pb-0" src="{{ asset('storage/sponsor/BattleNet-logo.png') }}" alt="Partner 1">
                    </div>
                    <div class="flex flex-col items-center md:items-start w-full border-t border-black my-4 md:border-0">
                        <img class="hover:scale-125 h-20 md:h-28 w-auto object-contain pt-4 pb-4 md:pt-0 md:pb-0" src="{{ asset('storage/sponsor/epicgame-logo.png') }}" alt="Partner 2">
                    </div>
                    <div class="flex flex-col items-center md:items-start w-full border-t border-black my-4 md:border-0 ">
                        <img class="hover:scale-125 h-20 md:h-28 w-auto object-contain pt-4 pb-4 md:pt-0 md:pb-0" src="{{ asset('storage/sponsor/kick-removebg-preview.png') }}" alt="Partner 3">
                    </div>
                    <div class="flex flex-col items-center md:items-start w-full border-t border-black my-4 md:border-0">
                        <img class="hover:scale-125 h-20 md:h-28 w-auto object-contain pt-4 pb-4 md:pt-0 md:pb-0" src="{{ asset('storage/sponsor/Twitch_logo_2019.png') }}" alt="Partner 4">
                    </div>
                    <div class="flex flex-col items-center md:items-start w-full border-t border-black my-4 md:border-0 ">
                        <img class="hover:scale-125 h-20 md:h-28 w-auto object-contain pt-4 pb-4 md:pt-0 md:pb-0 " src="{{ asset('storage/sponsor/steam-logo.png') }}" alt="Partner 5">
                    </div>
               </div>
            </div> 
         </div>


</section>
</x-layout>

