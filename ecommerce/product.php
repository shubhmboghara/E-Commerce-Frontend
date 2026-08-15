<?php include 'includes/header.php'; ?>

<!-- TODO: database logic here to fetch product details based on $_GET['id'] -->

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumbs -->
    <nav class="flex mb-8" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="index.php" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-indigo-600">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                    </svg>
                    Home
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <a href="#" class="ml-1 text-sm font-medium text-gray-700 hover:text-indigo-600 md:ml-2">Electronics</a>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Smart Watch Pro</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Product Layout -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-8">

            <!-- Image Gallery -->
            <div class="flex flex-col gap-4">
                <div class="aspect-w-1 aspect-h-1 w-full rounded-xl overflow-hidden bg-gray-100 border border-gray-200">
                    <img id="mainImage" src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Product Image" class="w-full h-full object-center object-cover">
                    <div class="absolute top-4 left-4">
                        <span class="bg-red-500 text-white text-xs font-bold px-3 py-1.5 rounded-md shadow-sm uppercase tracking-wide">
                            In Stock: 42
                        </span>
                    </div>
                </div>

                <!-- Thumbnails (Simulated) -->
                <div class="grid grid-cols-4 gap-4">
                    <button class="thumbnail-btn border-2 border-indigo-600 rounded-lg overflow-hidden aspect-w-1 aspect-h-1" onclick="changeImage('https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80', this)">
                        <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Thumbnail 1" class="w-full h-full object-center object-cover">
                    </button>
                    <button class="thumbnail-btn border-2 border-transparent hover:border-indigo-300 rounded-lg overflow-hidden aspect-w-1 aspect-h-1" onclick="changeImage('https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80', this)">
                        <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Thumbnail 2" class="w-full h-full object-center object-cover">
                    </button>
                    <button class="thumbnail-btn border-2 border-transparent hover:border-indigo-300 rounded-lg overflow-hidden aspect-w-1 aspect-h-1" onclick="changeImage('https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80', this)">
                        <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Thumbnail 3" class="w-full h-full object-center object-cover">
                    </button>
                </div>
            </div>

            <!-- Product Info -->
            <div class="flex flex-col">
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight sm:text-4xl mb-4">Smart Watch Pro</h1>

                <div class="flex items-center mb-6">
                    <div class="flex items-center bg-yellow-50 px-2 py-1 rounded-md border border-yellow-200">
                        <span class="text-yellow-500 text-lg">★★★★☆</span>
                        <span class="ml-2 text-sm font-medium text-yellow-700">4.5</span>
                    </div>
                    <span class="ml-4 text-sm text-gray-500">Verified product</span>
                </div>

                <div class="mb-6 flex items-end gap-3 border-b border-gray-100 pb-6">
                    <span class="text-4xl font-bold text-gray-900">$199.00</span>
                    <span class="text-xl text-gray-400 line-through mb-1">$249.00</span>
                    <span class="text-sm font-medium text-green-600 mb-2 ml-2 bg-green-50 px-2 py-1 rounded-md">Save $50.00 (20%)</span>
                </div>

                <p class="text-base text-gray-700 mb-8 leading-relaxed">
                    Advanced fitness tracking with OLED display and 5-day battery life. This premium smartwatch helps you stay connected and active. Features include heart rate monitoring, sleep tracking, GPS, and water resistance up to 50 meters. Perfect for both casual wear and intense workouts.
                </p>

                <div class="grid grid-cols-2 gap-4 mb-8 bg-gray-50 p-4 rounded-xl border border-gray-100">
                    <div>
                        <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Product ID</span>
                        <strong class="text-sm font-mono text-gray-900">PRD-890123</strong>
                    </div>
                    <div>
                        <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Category</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                            Electronics
                        </span>
                    </div>
                </div>

                <!-- Quantity and Actions -->
                <div class="mt-auto">
                    <!-- TODO: session logic here to hide add to cart/buy now if user is admin -->

                    <div class="flex flex-col sm:flex-row gap-4">
                        <div class="flex items-center border border-gray-300 rounded-lg bg-white h-12 w-full sm:w-32">
                            <button type="button" id="decreaseQty" class="px-4 text-gray-600 hover:text-indigo-600 transition-colors h-full flex items-center justify-center border-r border-gray-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                            </button>
                            <input type="number" id="qtyInput" value="1" min="1" max="42" class="w-full text-center font-medium text-gray-900 border-none focus:ring-0 p-0" readonly>
                            <button type="button" id="increaseQty" class="px-4 text-gray-600 hover:text-indigo-600 transition-colors h-full flex items-center justify-center border-l border-gray-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </button>
                        </div>

                        <button type="button" id="addToCartBtn" class="flex-1 bg-white hover:bg-gray-50 text-indigo-600 border-2 border-indigo-600 font-bold py-3 px-8 rounded-lg transition-colors flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            Add to Cart
                        </button>

                        <button type="button" id="buyNowBtn" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-lg shadow-sm transition-colors flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            Buy Now
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>