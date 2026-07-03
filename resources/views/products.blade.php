<x-layout>
    <x-slot:title>products</x-slot>

    <section>
        <x-banner liens="{{ asset('storage/glt.png') }}" title="Produits" descUn="acheter vos produits préféré" descDeux=""/>

 <div x-data="{ 
    selected: null,
    page: 1,
    perPage: 4,
    products: [
        { title: 'Shema', price: '875.00$', img: 'storage/Vandal_schema-R.png', type: 'rare' },
        { title: 'Prism', price: '875.00$', img: 'storage/Vandal_prism-R.png', type: 'rare' },
        { title: 'Endeavour', price: '875.00$', img: 'storage/Vandal_endeavour-R.png', type: 'rare' },
        { title: 'Monstrocity', price: '875.00$', img: 'storage/Vandal_monstrocity-R.png', type: 'rare' },
        { title: 'Hivemind', price: '1 275.00$', img: 'storage/Vandal_hivemind-SR.png', type: 'super_rare' },
        { title: 'Ktac', price: '1 275.00$', img: 'storage/Vandal_Ktac-SR.png', type: 'super_rare' },
        { title: 'Luna', price: '1 275.00$', img: 'storage/Vandal_luna-SR.png', type: 'super_rare' },
        { title: 'Holomoku', price: '1 275.00$', img: 'storage/Vandal_holomoku-SR.png', type: 'super_rare' },
        { title: 'Origin', price: '1 775.00$', img: 'storage/Vandal_origin-E.png', type: 'epique' },
        { title: 'Prime', price: '1 775.00$', img: 'storage/Vandal_prime-E.png', type: 'epique' },
        { title: 'Ion', price: '1 775.00$', img: 'storage/Vandal_ion-E.png', type: 'epique' },
        { title: 'Gaia', price: '1 775.00$', img: 'storage/Vandal_gaia-E.png', type: 'epique' },
        { title: 'Kuronami', price: '2 175.00$', img: 'storage/Vandal_kuronami-L.png', type: 'legendaire' },
        { title: 'Imperium', price: '2 175.00$', img: 'storage/Vandal_imperium-L.png', type: 'legendaire' },
        { title: 'RGX', price: '2 175.00$', img: 'storage/Vandal_rgx-L.png', type: 'legendaire' },
        { title: 'Araxys', price: '2 175.00$', img: 'storage/Vandal_araxys-L.png', type: 'legendaire' },
    ],
    get filtered() {
        if (!this.selected) return this.products;
        return this.products.filter(p => p.type === this.selected);
    },
    get paginated() {
        if (this.selected) return this.filtered;
        return this.filtered.slice((this.page - 1) * this.perPage, this.page * this.perPage);
    },
    get totalPages() {
        return Math.ceil(this.products.length / this.perPage);
    },
    setSelected(val) {
        this.selected = (this.selected === val) ? null : val;
        this.page = 1;
    }
}" class="container px-4 mx-auto flex flex-col md:flex-row">

    {{-- Menu filtre --}}
    <div class="bg-beige mt-8 mx-4 flex flex-col self-start sticky top-8">
        <button class="bg-darkbeige p-3 pr-12" @click="setSelected(null)">toutes les armes</button>
        <button class="p-3 pr-12 hover:bg-blue-300" @click="setSelected('rare')" :class="{'bg-blue-300': selected === 'rare'}">Rare</button>
        <button class="p-3 pr-12 hover:bg-green-300" @click="setSelected('super_rare')" :class="{'bg-green-300': selected === 'super_rare'}">Super Rare</button>
        <button class="p-3 pr-12 hover:bg-purple-300" @click="setSelected('epique')" :class="{'bg-purple-300': selected === 'epique'}">Épique</button>
        <button class="p-3 pr-12 hover:bg-yellow-300" @click="setSelected('legendaire')" :class="{'bg-yellow-300': selected === 'legendaire'}">Légendaire</button>
    </div>

    {{-- Produits --}}
    <div class="mt-8 mb-10 w-full md:w-3/4 px-4 lg:px-12 pt-4">
        <div class="grid grid-cols-2 gap-4 gap-y-12 px-4 pb-8 pt-4">
            <template x-for="product in paginated" :key="product.title">
                <div class="product-card rounded-lg shadow p-4 flex flex-col items-center">
                    <img :src="product.img" :alt="product.title" class="w-full h-[120px] object-contain rounded">
                    <p class="font-semibold text-lg mt-2"><strong x-text="'Vandal' + product.title"></strong></p>
                    <p class="text-sm mt-1" x-text="product.price"></p>
                    <button class="border border-green-500 cursor-pointer p-2 text-sm mt-2 hover:bg-green-500 hover:text-white">ACHETER</button>
                </div>
            </template>
        </div>

        {{-- Pagination (visible uniquement sur toutes les armes) --}}
        <nav x-show="!selected" class="text-center mt-4">
            <ul class="flex shrink-0 items-center gap-2 text-sm font-medium justify-center">
                <li>
                    <button @click="page > 1 && page--" :disabled="page === 1" class="flex items-center p-1 hover:text-primary disabled:opacity-30">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-6">
                            <path fill-rule="evenodd" d="M11.78 5.22a.75.75 0 0 1 0 1.06L8.06 10l3.72 3.72a.75.75 0 1 1-1.06 1.06l-4.25-4.25a.75.75 0 0 1 0-1.06l4.25-4.25a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" />
                        </svg>
                        Previous
                    </button>
                </li>
                <template x-for="p in totalPages" :key="p">
                    <li>
                        <button @click="page = p" :class="page === p ? 'bg-black text-white' : 'hover:text-primary'" class="flex size-6 items-center justify-center rounded p-1" x-text="p"></button>
                    </li>
                </template>
                <li>
                    <button @click="page < totalPages && page++" :disabled="page === totalPages" class="flex items-center p-1 hover:text-primary disabled:opacity-30">
                        Next
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-6">
                            <path fill-rule="evenodd" d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </li>
            </ul>
        </nav>
    </div>
</div>
    
</section>
</x-layout>