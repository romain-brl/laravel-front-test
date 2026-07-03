 @props(['title'=>''])
 @props(['descUn'=>''])
 @props(['descDeux'=>''])
 @props(['liens'=>''])

 <div class="header-text bg-cover text-white p-4 md:p-24 flex items-center  max-h-[400px] md:max-h-[600] lg:max-h-none" style="background-image: url('{{ $liens }}');">
        <div class="container mx-auto">
            <div class="md:w-1/2">
                <h1 class="mb-4 text-2xl md:text-7xl font-bold font-['Montserrat']">{{ $title }}</h1>
                <h2 class="mb-8 text-sm md:text-2xl font-semibold font-['Montserrat'] md:mt-6 md:mb-12">
                    <span class="block md:inline">{{ $descUn }}</span>
                    <span class="block md:inline">{{ $descDeux }}</span>           
                </h2>
            </div>
        </div>
    </div>
</div>