@if (session()->has('message'))
    <div class="fixed top-4 right-4 z-50">
        <div class="bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg transform transition-all duration-300 ease-in-out translate-x-0 opacity-100">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <!-- Success icon -->
                    <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-medium">{{ session('message') }}</span>
                </div>
                <!-- Close button -->
                <button onclick="this.parentElement.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <!-- Progress bar -->
            <div class="mt-2 h-1 bg-green-600 rounded-full">
                <div class="h-full bg-green-300 rounded-full animate-toast-progress"></div>
            </div>
        </div>
    </div>
    
    <!-- Add this to your CSS or style tag for the progress animation -->
    <style>
        @keyframes toast-progress {
            from { width: 100%; }
            to { width: 0%; }
        }
        .animate-toast-progress {
            animation: toast-progress 5s linear forwards;
        }
    </style>
@endif