  @props(['title'=>''])
  @props(['price'=>''])
  @props(['img'=>''])
               
<div class=" group rounded-lg  items-center justify-center shadow flex flex-col gap-x-4 overflow-hidden">
    <img class="mb-4  md:max-w-[280px] h-auto  w-full object-cover transform group-hover:scale-125 transition duration-300 ease-in-out" 
    src="{{ $img }}" alt="{{ $title }}" >
    <div class="p-4 bg-grey-300 text-center">
          <p class="font-semibold text-lg pt-2.5 pb-6 ml-4 flex items-center">
      <span block md:inline><strong>Vendal </strong></span>
      <span block md:inline><strong>{{ $title }}</strong></span>

    </p>
    <p class="pb-2 md:pb-8 ml-24 md:ml-0">{{ $price }}</p>
    <button class=" cursor-pointer border border-green-500 p-2 block mx-auto btn hover:bg-green-500 hover:text-white">ACHETER</button>
    </div>

</div>

