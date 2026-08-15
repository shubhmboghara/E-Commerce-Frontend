<?php include 'includes/header.php'; ?>

<!-- TODO: session logic here to check if user is logged in -->
<!-- TODO: database logic here to fetch user's saved collection items -->

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Header -->
    <header class="flex flex-col md:flex-row md:items-end justify-between mb-8 pb-6 border-b border-gray-200 gap-4">
        <div>
            <p class="text-sm font-semibold text-indigo-600 uppercase tracking-wider mb-1">Saved Items</p>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight sm:text-4xl mb-2">Your Collection</h1>
            <p class="text-lg text-gray-500">Products you saved with the heart button appear here.</p>
        </div>
        <div class="flex items-center gap-4">
            <span class="text-sm font-medium text-gray-700 bg-gray-100 px-3 py-1.5 rounded-full" id="collectionCount">2 items</span>
            <button type="button" id="clearCollectionBtn" class="text-sm font-medium text-red-600 hover:text-red-700 bg-red-50 hover:bg-red-100 px-4 py-2 rounded-lg transition-colors focus:outline-none">
                Clear all
            </button>
        </div>
    </header>

    <!-- Empty State (Hidden by default) -->
    <section id="emptyState" class="hidden text-center py-20 bg-gray-50 rounded-2xl border border-gray-100 border-dashed">
        <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
        </svg>
        <h2 class="text-xl font-bold text-gray-900 mb-2">No saved products yet</h2>
        <p class="text-gray-500 mb-6">Tap the heart icon on any card to add it to your collection.</p>
        <a href="index.php" class="inline-flex items-center px-6 py-3 border border-transparent rounded-lg shadow-sm text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none transition-colors">
            Browse products
        </a>
    </section>

    <!-- Collection Grid -->
    <section id="collectionGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

        <!-- Product Card 1 -->
        <article class="collection-item bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow group relative cursor-pointer" onclick="window.location.href='product.php?id=1'">
            <!-- Discount Badge -->
            <div class="absolute top-2 left-2 z-10 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-md shadow-sm">
                20% OFF
            </div>

            <!-- Wishlist Button (Remove) -->
            <button class="remove-btn absolute top-2 right-2 z-10 p-2 rounded-full bg-white/80 hover:bg-white text-red-500 transition-colors shadow-sm" onclick="event.stopPropagation(); removeCollectionItem(this)">
                <svg class="w-5 h-5" fill="currentColor" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                </svg>
            </button>

            <!-- Image area -->
            <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden bg-gray-200 xl:aspect-w-7 xl:aspect-h-8">
                <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60" alt="Product Image" class="h-48 w-full object-cover object-center group-hover:scale-105 transition-transform duration-300">
            </div>

            <div class="p-4">
                <h3 class="text-lg font-medium text-gray-900 truncate">Smart Watch Pro</h3>
                <p class="mt-1 text-sm text-gray-500 line-clamp-2 h-10">Advanced fitness tracking with OLED display and 5-day battery life.</p>

                <div class="mt-2 flex items-center justify-between">
                    <div class="flex items-center">
                        <span class="text-yellow-400 text-sm">★★★★☆</span>
                        <span class="ml-1 text-xs text-gray-500">(4.5)</span>
                    </div>
                    <span class="text-xs font-medium text-gray-500">Electronics</span>
                </div>

                <div class="mt-4 flex items-end gap-2">
                    <span class="text-xl font-bold text-gray-900">$199.00</span>
                    <span class="text-sm text-gray-500 line-through mb-1">$249.00</span>
                </div>

                <div class="mt-5 grid grid-cols-2 gap-2">
                    <button class="w-full bg-gray-100 hover:bg-gray-200 text-gray-800 text-sm font-medium py-2 px-4 rounded-lg transition-colors" onclick="event.stopPropagation(); window.location.href='product.php?id=1'">
                        View Details
                    </button>
                    <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium py-2 px-4 rounded-lg transition-colors shadow-sm" onclick="event.stopPropagation(); window.location.href='checkout.php?buy_now=1'">
                        Buy Now
                    </button>
                </div>
            </div>
        </article>

        <!-- Product Card 2 -->
        <article class="collection-item bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow group relative cursor-pointer" onclick="window.location.href='product.php?id=2'">

            <button class="remove-btn absolute top-2 right-2 z-10 p-2 rounded-full bg-white/80 hover:bg-white text-red-500 transition-colors shadow-sm" onclick="event.stopPropagation(); removeCollectionItem(this)">
                <svg class="w-5 h-5" fill="currentColor" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                </svg>
            </button>

            <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden bg-gray-200 xl:aspect-w-7 xl:aspect-h-8">
                <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60" alt="Product Image" class="h-48 w-full object-cover object-center group-hover:scale-105 transition-transform duration-300">
            </div>

            <div class="p-4">
                <h3 class="text-lg font-medium text-gray-900 truncate">Premium Headphones</h3>
                <p class="mt-1 text-sm text-gray-500 line-clamp-2 h-10">Noise cancelling over-ear headphones with superior sound quality.</p>

                <div class="mt-2 flex items-center justify-between">
                    <div class="flex items-center">
                        <span class="text-yellow-400 text-sm">★★★★★</span>
                        <span class="ml-1 text-xs text-gray-500">(5.0)</span>
                    </div>
                    <span class="text-xs font-medium text-gray-500">Electronics</span>
                </div>

                <div class="mt-4 flex items-end gap-2">
                    <span class="text-xl font-bold text-gray-900">$299.00</span>
                </div>

                <div class="mt-5 grid grid-cols-2 gap-2">
                    <button class="w-full bg-gray-100 hover:bg-gray-200 text-gray-800 text-sm font-medium py-2 px-4 rounded-lg transition-colors" onclick="event.stopPropagation(); window.location.href='product.php?id=2'">
                        View Details
                    </button>
                    <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium py-2 px-4 rounded-lg transition-colors shadow-sm" onclick="event.stopPropagation(); window.location.href='checkout.php?buy_now=2'">
                        Buy Now
                    </button>
                </div>
            </div>
        </article>
    </section>
</div>

<?php include 'includes/footer.php'; ?>