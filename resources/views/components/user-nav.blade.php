<div class="flex gap-4   items-center justify-center p-6">
    <i class="bi bi-list block sm:hidden"></i>
    <img src="/logo.svg" alt="">
    <div class="sm:flex hidden  gap-3 w-1/2 p-2 rounded-md items-center px-5 bg-gray-100">
        <i class="bi bi-search"></i> 
        <input type="text" placeholder="Search for Products,Brands and More" class="outline-0">
    </div>
    <div class="flex items-center p-2 rounded-md group hover:bg-blue-500 hover:text-white  relative gap-2 text-gray-800">
        <i class="bi bi-person-circle"></i>
        @auth
            <h3 class="">
              {{ auth()->user()->name }}
            </h3>
            <form action="/logout" method="POST">
              @csrf
              <button class="text-red-500 font-semibold">
              Logout
            </button>
            </form>
        @endauth

        @guest
          <h3 class="">Login</h3>
        @endguest


        <i class="bi bi-chevron-down text-sm"></i>   

        <div class="absolute group-hover:block hidden w-[250px] rounded-xl top-9  bg-white shadow-xl">
            <div class="flex justify-between p-4 items-center">
                <h3 class="text-gray-900 font-semibold">New Customer?</h3>
                <a href="" class="text-blue-500 font-semibold">
                    Sign Up
                </a>
            </div>
            <hr class="my-1 border-gray-300">
            <ul class=" bg-white  rounded-lg shadow-md text-sm divide-y divide-gray-300">
  <!-- My Profile -->
  <li class="flex items-center gap-3  px-4 py-3 hover:bg-gray-100 cursor-pointer">
    <span>👤</span>
    <span class="text-gray-800 font-medium">My Profile</span>
  </li>

  <!-- Flipkart Plus Zone -->
  <li class="flex items-center gap-3 px-4 py-3 hover:bg-gray-100 cursor-pointer">
    <span>⭐</span>
    <span class="text-gray-800 font-medium">Flipkart Plus Zone</span>
  </li>

  <!-- Orders -->
  <li class="flex items-center gap-3 px-4 py-3 hover:bg-gray-100 cursor-pointer">
    <span>📦</span>
    <span class="text-gray-800 font-medium">Orders</span>
  </li>

  <!-- Wishlist -->
  <li class="flex items-center gap-3 px-4 py-3 hover:bg-gray-100 cursor-pointer">
    <span>❤️</span>
    <span class="text-gray-800 font-medium">Wishlist</span>
  </li>

  <!-- Rewards -->
  <li class="flex items-center gap-3 px-4 py-3 hover:bg-gray-100 cursor-pointer">
    <span>🎁</span>
    <span class="text-gray-800 font-medium">Rewards</span>
  </li>

  <!-- Gift Cards -->
  <li class="flex items-center gap-3 px-4 py-3 hover:bg-gray-100 cursor-pointer">
    <span>💳</span>
    <span class="text-gray-800 font-medium">Gift Cards</span>
  </li>
</ul>

        </div>



    </div>
    <div class="flex items-center p-2 rounded-md gap-2 text-gray-800">
        <i class="bi bi-cart"></i>
        <h3 class="hidden xl:block">Cart</h3>
    </div>
    <div class="flex items-center p-2 rounded-md gap-2 text-gray-800">
        <i class="bi bi-shop"></i>
        <h3 class="hidden xl:block">Become a seller</h3>
    </div>
    <i class="bi bi-three-dots-vertical"></i>
    
</div>