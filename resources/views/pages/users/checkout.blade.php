<x-layout>
    
    <x-user-nav/>
   <div class="container mx-auto border border-gray-100 p-10 flex gap-3 items-start">
    <div class="w-1/3">
        <img src="{{ asset('storage/' . $singleProduct['product_image']) }}" class="w-full" alt="">
    <div class="flex gap-3 my-4">
        <button class="bg-yellow-600 text-white w-full py-5">
            Add To Cart
        </button>
        <button class="bg-orange-500 text-white w-full py-5">
            Buy Now
        </button>
    </div>
    </div>
    {{-- description --}}
    <div class="">
        <h1 class="text-xl">
        {{ $singleProduct['product_name'] }}
    </h1>
    <h4 class="text-green-500">
        Special Price
    </h4>
    <div class="flex gap-2">

        <h4 class="text-gray-800 text-4xl">
            Rs.{{ $singleProduct['main_price'] }}
        </h4>
        <h4 class="text-gray-500 text-sm self-end line-through">
            Rs.{{ $singleProduct['compare_price'] }}
        </h4>
    </div>
    </div>

   </div>


</x-layout>