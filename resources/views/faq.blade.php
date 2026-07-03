<x-layout>
    <x-slot:title>faq</x-slot>

    <section>
        <x-banner liens="{{ asset('storage/img.png') }}" title="FAQ" descUn="trouver rapidement des réponses" descDeux="aux questions les plus fréquente"/>
    <div class="flex items-center  " >
        <div class=" bg-beige  mt-8 mb-10 ml-10 w-1/4" >
            <p class="bg-darkbeige p-3 pr-8">toutes les questions</p>
            <p class="p-3 pr-12">les armes</p>
            <p class="p-3 pr-12">les maps</p>
            <p class="p-3 pr-12">les agents</p>
            <p class="p-3 pr-12">Les Rangs</p>
            <p class="p-3 pr-12">Les Achats / Boutique</p>
            <p class="p-3 pr-12">Autre</p>
        </div>
        <div class="mt-8 mb-10 w-3/4 px-4 lg:px-12">

            <div x-data="{ showSpoiler: false }">
                <div class="flex items-center justify-between p-4" @click="showSpoiler = !showSpoiler">
                    <p class="text-black mr-4 text-sm sm:text-base">Quelle différence entre Vandal et Phantom ?</p>
                    <button>></button>
                </div>
                <div class="p-4" x-show="showSpoiler">
                    <p class="text-grey mt-2">Le Vandal fait plus de dégâts à distance, le Phantom est plus silencieux</p>
                </div>
            </div>
            <hr>

            <div x-data="{ showSpoiler: false }">
                <div class="flex items-center justify-between p-4" @click="showSpoiler = !showSpoiler">
                    <p class="text-black mr-4 text-sm sm:text-base">Le jeu est-il gratuit ?</p>
                    <button>></button>
                </div>
                <div class="p-4" x-show="showSpoiler">
                    <p class="text-grey mt-2">Oui, free-to-play</p>
                </div>
            </div>
            <hr>

            <div x-data="{ showSpoiler: false }">
                <div class="flex items-center justify-between p-4" @click="showSpoiler = !showSpoiler">
                    <p class="text-black mr-4 text-sm sm:text-base">Les maps changent-elles selon les saisons ?</p>
                    <button>></button>
                </div>
                <div class="p-4" x-show="showSpoiler">
                    <p class="text-grey mt-2">Oui, certaines sont retirées temporairement</p>
                </div>
            </div>
            <hr>

            <div x-data="{ showSpoiler: false }">
                <div class="flex items-center justify-between p-4" @click="showSpoiler = !showSpoiler">
                    <p class="text-black mr-4 text-sm sm:text-base">Quels sont les different agents ?</p>
                    <button>></button>
                </div>
                <div class="p-4" x-show="showSpoiler">
                    <p class="text-grey mt-2">duelliste, initiateur, contrôleur et sentinelle</p>
                </div>
            </div>
            <hr>

            <div x-data="{ showSpoiler: false }">
                <div class="flex items-center justify-between p-4" @click="showSpoiler = !showSpoiler">
                    <p class="text-black mr-4 text-sm sm:text-base">À partir de quel niveau peut-on jouer en classé ?</p>
                    <button>></button>
                </div>
                <div class="p-4" x-show="showSpoiler">
                    <p class="text-grey mt-2">Niveau 20</p>
                </div>
            </div>
            <hr>

            <div x-data="{ showSpoiler: false }">
                <div class="flex items-center justify-between p-4" @click="showSpoiler = !showSpoiler">
                    <p class="text-black mr-4 text-sm sm:text-base">quel est le rang le plus haut que j'ai fait</p>
                    <button>></button>
                </div>
                <div class="p-4" x-show="showSpoiler">
                    <p class="text-grey mt-2">bronze 3 </p>
                </div>
            </div>
            <hr>

    </section>

</x-layout>