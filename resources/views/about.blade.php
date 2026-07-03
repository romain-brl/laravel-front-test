<x-layout>
    <x-slot:title>products</x-slot>

    <section>
        <x-banner liens="{{ asset('storage/bgAscent.jpg') }}" title="About" descUn="Information à propos de ValoShop" descDeux=""/>

            <div>
                <div class="flex flex-col items-center p-4 m-12 pb-20 bg-beige rounded-2xl gap-12">
                    <h1 class="w-1/4 text-center mt-12 mb-4 text-2xl md:text-5xl font-bold font-['Montserrat']">Notre concept</h1>
                    <p class="w-3/4 text-center justify-center ">
                        Chez ValoShop, notre objectif est de rassembler les passionnés de Valorant autour d'une boutique fictive dédiée à l'univers du jeu. Nous proposons une vente d'armes les plus emblématiques, avec une expérience de boutiques en ligne, dans un style moderne et accessible à tous les fans.
                    </p>
                </div>
            </div>
                <div class="grid grid-cols-1 md:grid-cols-2 m-8 p-4 gap-8">       
                    <div class="flex flex-col">
                        <img class="rounded-2xl" src="{{ asset('storage/omenValo.jpg') }}" alt="image Valo">
                    </div>
                    <div class="flex flex-col items-center p-4 pb-20 bg-beige rounded-2xl gap-8">
                        <h1 class="text-center mt-12 mb-4 text-2xl md:text-5xl font-bold font-['Montserrat']">
                            Notre entreprise  
                        </h1>
                        <p class="w-3/4 text-center">
                            Créée par des passionnés de jeux vidéo et de design, ValoShop est une entreprise fictive imaginée pour offrir une expérience originale autour de l'univers de Valorant. Notre mission est de mettre en valeur les collections de skins et les équipements emblématiques du jeu à travers une interface élégante, intuitive et immersive, pensée pour les amateurs comme pour les collectionneurs virtuels.
                        </p>
                    </div>
                </div>
            <div class="mb-4">
                <x-carousel/>
            </div>
            

    </section>
</x-layout>