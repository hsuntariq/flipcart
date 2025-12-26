<x-layout>
    <style>
        .product-scroll::-webkit-scrollbar{
            height: 0;
        }
    </style>
    <x-user-nav/>
    <div class="container  mx-auto my-10">
        <img src="https://rukminim2.flixcart.com/fk-p-flap/3240/540/image/66faf3950cda0b7a.png?q=60" width="100%" alt="">


        @if (count($products) > 0)
             <div class="grid my-10 grid-cols-12">
            <div class="col-span-10 p-2 shadow-xl relative">
                <h3 class="text-xl">Top Deals</h3>
                <div class="h-10 right-arrow flex justify-center items-center w-10 absolute right-0  bg-gray-100 z-10 top-1/2 -translate-y-1/2 shadow-xl rounded-full">
                    <i class="bi  bi-chevron-right"></i>
                </div>
                <div class="h-10 left-arrow flex justify-center items-center w-10 absolute left-0  bg-gray-100 z-10 top-1/2 -translate-y-1/2 shadow-xl rounded-full">
                    <i class="bi  bi-chevron-left"></i>
                </div>
               
            
                    <div class="flex  product-scroll relative gap-3 overflow-x-scroll w-full">
                    @foreach ($products as $item)
                    <a href="/category/{{ $item['category'] }}" class="p-3 shadow text-center h-[200px] shrink-0 w-[16.6%]">
                        <img src="{{ asset('storage/' . $item['product_image']) }}"  class="object-cover h-[140px] w-full" alt="">
                        <h5>{{$item['product_name']}}</h5>
                        <h4 class="font-semibold">
                            From Rs.{{ $item['main_price'] }}
                        </h4>
                    </a>
                    @endforeach
                </div>
                
            </div>
            <div class="col-span-2"></div>
        </div>
        @else
            <h4 class="text-xl my-10 text-center text-orange-500">
                No Active Deals
            </h4>
        @endif

       
    </div>

    <script>
        let right = document.querySelector('.right-arrow')
        let left = document.querySelector('.left-arrow')
        let prod_scroll = document.querySelector('.product-scroll')

        right.addEventListener('click',()=>{
            prod_scroll.scrollBy({
                left:100,
                behavior:'smooth'
            })
        })
        left.addEventListener('click',()=>{
            prod_scroll.scrollBy({
                left:-100,
                behavior:'smooth'
            })
        })



    </script>


</x-layout>