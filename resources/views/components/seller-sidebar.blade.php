
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#3b82f6',
                        secondary: '#10b981',
                        accent: '#8b5cf6'
                    }
                }
            }
        }
    </script>
    <style>
        .sidebar-item {
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
        }
        .sidebar-item:hover {
            background-color: rgba(59, 130, 246, 0.1);
            border-left-color: #3b82f6;
        }
        .sidebar-item.active {
            background-color: rgba(59, 130, 246, 0.15);
            border-left-color: #3b82f6;
        }
        .sidebar-item.active i {
            color: #3b82f6;
        }
        .sidebar-item.active h4 {
            color: white;
            font-weight: 600;
        }
        .sidebar-icon {
            transition: transform 0.2s ease;
        }
        .sidebar-item:hover .sidebar-icon {
            transform: translateX(2px);
        }
        .logo-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>

<div class="bg-gray-50 top-0 min-h-screen flex">
    <!-- Sidebar -->
    <div class="min-h-screen bg-gradient-to-b from-gray-900 to-gray-800 text-white w-64 lg:w-72 xl:w-80 shadow-2xl flex flex-col">
        <!-- Logo/Header -->
        <div class="logo-container p-6 border-b border-gray-700">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center">
                    <i class="bi bi-shop text-xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold">ShopAdmin Pro</h2>
                    <p class="text-gray-300 text-sm">Dashboard</p>
                </div>
            </div>
        </div>

        <!-- User Profile -->
        <div class="p-6 border-b border-gray-700 flex items-center gap-3">
            <div class="relative">
                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-primary to-accent flex items-center justify-center">
                    <span class="font-bold text-lg">JD</span>
                </div>
                <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 rounded-full border-2 border-gray-800"></div>
            </div>
            <div class="flex-1">
                <h3 class="font-medium">John Doe</h3>
                <p class="text-gray-400 text-sm">Administrator</p>
            </div>
            <i class="bi bi-chevron-down text-gray-400"></i>
        </div>

        <!-- Navigation -->
        <ul class="flex-1 p-4 space-y-1 overflow-y-auto">
            <li>
                <a href="#" class="sidebar-item active flex gap-3 p-4 items-center rounded-lg">
                    <i class="bi bi-speedometer2 sidebar-icon text-lg text-primary"></i>
                    <h4 class="flex-1">Dashboard</h4>
                    <span class="w-2 h-2 bg-primary rounded-full animate-pulse"></span>
                </a>
            </li>
            
            <li>
                <a href="#" class="sidebar-item flex gap-3 p-4 items-center rounded-lg">
                    <i class="bi bi-box-seam sidebar-icon text-lg text-secondary"></i>
                    <h4 class="flex-1">Products</h4>
                    <span class="bg-secondary text-xs px-2 py-1 rounded-full">24</span>
                </a>
            </li>
            
            <li>
                <a href="#" class="sidebar-item flex gap-3 p-4 items-center rounded-lg">
                    <i class="bi bi-cart-check sidebar-icon text-lg text-yellow-500"></i>
                    <h4 class="flex-1">Orders</h4>
                    <span class="bg-yellow-500 text-xs px-2 py-1 rounded-full">12</span>
                </a>
            </li>
            
            <li>
                <a href="#" class="sidebar-item flex gap-3 p-4 items-center rounded-lg">
                    <i class="bi bi-percent sidebar-icon text-lg text-pink-500"></i>
                    <h4 class="flex-1">Coupons</h4>
                </a>
            </li>
            
            <li>
                <a href="#" class="sidebar-item flex gap-3 p-4 items-center rounded-lg">
                    <i class="bi bi-graph-up sidebar-icon text-lg text-green-500"></i>
                    <h4 class="flex-1">Reports</h4>
                </a>
            </li>
            
            <li>
                <a href="#" class="sidebar-item flex gap-3 p-4 items-center rounded-lg">
                    <i class="bi bi-star sidebar-icon text-lg text-amber-500"></i>
                    <h4 class="flex-1">Reviews</h4>
                    <span class="bg-amber-500 text-xs px-2 py-1 rounded-full">48</span>
                </a>
            </li>
            
            <li>
                <a href="#" class="sidebar-item flex gap-3 p-4 items-center rounded-lg">
                    <i class="bi bi-cash-coin sidebar-icon text-lg text-emerald-500"></i>
                    <h4 class="flex-1">Withdraw</h4>
                </a>
            </li>
            
            <li>
                <a href="#" class="sidebar-item flex gap-3 p-4 items-center rounded-lg">
                    <i class="bi bi-gear sidebar-icon text-lg text-gray-400"></i>
                    <h4 class="flex-1">Settings</h4>
                </a>
            </li>
        </ul>

        <!-- Collapse Sidebar -->
        <div class="p-4 border-t border-gray-700">
            <button class="sidebar-item flex gap-3 p-3 items-center justify-center rounded-lg w-full bg-gray-800/50 hover:bg-gray-700/50 transition-colors">
                <i class="bi bi-arrows-collapse sidebar-icon"></i>
                <h4>Collapse Sidebar</h4>
            </button>
        </div>

        <!-- Footer -->
        <div class="p-4 border-t border-gray-700 text-center">
            <div class="flex items-center justify-center gap-2 mb-2">
                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                <span class="text-sm text-gray-400">System Status</span>
                <span class="text-sm text-green-500 font-medium">All Good</span>
            </div>
            <p class="text-xs text-gray-500">v2.1.4 • Last updated today</p>
        </div>
    </div>

    <!-- Main Content Area (example) -->
   

    <script>
        // Add interactivity to sidebar items
        document.querySelectorAll('.sidebar-item').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remove active class from all items
                document.querySelectorAll('.sidebar-item').forEach(el => {
                    el.classList.remove('active');
                });
                
                // Add active class to clicked item
                this.classList.add('active');
            });
        });

        // Toggle sidebar collapse
        const collapseBtn = document.querySelector('button[class*="collapse"]');
        const sidebar = document.querySelector('div[class*="bg-gradient"]');
        
        collapseBtn.addEventListener('click', function() {
            sidebar.classList.toggle('w-20');
            sidebar.classList.toggle('w-64');
            sidebar.classList.toggle('lg:w-72');
            sidebar.classList.toggle('xl:w-80');
            
            // Hide text when collapsed
            const textElements = sidebar.querySelectorAll('h2, h3, h4, p, span:not(.text-xs)');
            textElements.forEach(el => {
                el.classList.toggle('hidden');
            });
            
            // Center icons when collapsed
            const navItems = sidebar.querySelectorAll('.sidebar-item');
            navItems.forEach(item => {
                item.classList.toggle('justify-center');
            });
            
            // Update button text
            const h4 = this.querySelector('h4');
            if (h4.textContent === 'Collapse Sidebar') {
                h4.textContent = 'Expand';
            } else {
                h4.textContent = 'Collapse Sidebar';
            }
        });
    </script>
</div>