<?php include 'includes/header.php'; ?>

<!-- TODO: database logic here to fetch categories and products based on search/pagination/category -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Hero / Header -->
    <header class="mb-12 text-center md:text-left md:flex md:items-center md:justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight sm:text-4xl mb-2">Explore our collection</h1>
            <p class="text-lg text-gray-500">Discover hand-picked items for your lifestyle.</p>
        </div>

        <!-- Search bar -->
        <div class="mt-4 md:mt-0 max-w-md w-full relative">
            <div class="flex rounded-md shadow-sm">
                <input type="text" id="searchInput" placeholder="Search products..." class="flex-1 min-w-0 block w-full px-4 py-2 rounded-l-md border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border">
                <button type="button" id="searchBtn" class="inline-flex items-center px-4 py-2 border border-transparent rounded-r-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Categories -->
    <section class="mb-12">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Categories</h2>
        <div class="flex overflow-x-auto pb-4 gap-3 hide-scrollbar" id="categoryList">
            <!-- All Categories button -->
            <button class="category-btn active whitespace-nowrap px-4 py-2 rounded-full text-sm font-medium border border-indigo-600 bg-indigo-600 text-white transition-colors">
                All
            </button>

            <!-- Category buttons (simulated) -->
            <button class="category-btn whitespace-nowrap px-4 py-2 rounded-full text-sm font-medium border border-gray-300 bg-white text-gray-700 hover:border-indigo-500 hover:text-indigo-600 transition-colors">
                Electronics
            </button>
            <button class="category-btn whitespace-nowrap px-4 py-2 rounded-full text-sm font-medium border border-gray-300 bg-white text-gray-700 hover:border-indigo-500 hover:text-indigo-600 transition-colors">
                Clothing
            </button>
            <button class="category-btn whitespace-nowrap px-4 py-2 rounded-full text-sm font-medium border border-gray-300 bg-white text-gray-700 hover:border-indigo-500 hover:text-indigo-600 transition-colors">
                Home & Kitchen
            </button>
            <button class="category-btn whitespace-nowrap px-4 py-2 rounded-full text-sm font-medium border border-gray-300 bg-white text-gray-700 hover:border-indigo-500 hover:text-indigo-600 transition-colors">
                Books
            </button>
        </div>
    </section>

    <!-- Products Grid -->
    <section>
        <div class="flex justify-between items-end mb-6">
            <h2 class="text-2xl font-bold text-gray-900" id="sectionTitle">Featured products <span class="text-sm font-normal text-gray-500 ml-2">(12)</span></h2>
            <div class="text-sm text-gray-500">Showing 1 - 12 of 12</div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

            <!-- Product Card Template (repeated for structure) -->
            <article class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow group relative cursor-pointer" onclick="window.location.href='product.php?id=1'">
                <!-- Discount Badge -->
                <div class="absolute top-2 left-2 z-10 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-md shadow-sm">
                    20% OFF
                </div>

                <!-- Wishlist Button -->
                <button class="absolute top-2 right-2 z-10 p-2 rounded-full bg-white/80 hover:bg-white text-gray-400 hover:text-red-500 transition-colors shadow-sm wishlist-btn" onclick="event.stopPropagation(); toggleWishlist(this)">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

                    <div class="mt-2 flex items-center">
                        <span class="text-yellow-400 text-sm">★★★★☆</span>
                        <span class="ml-1 text-xs text-gray-500">(4.5)</span>
                    </div>

                    <div class="mt-4 flex items-end gap-2">
                        <span class="text-xl font-bold text-gray-900">$199.00</span>
                        <span class="text-sm text-gray-500 line-through mb-1">$249.00</span>
                    </div>

                    <div class="mt-5 grid grid-cols-2 gap-2">
                        <button class="w-full bg-gray-100 hover:bg-gray-200 text-gray-800 text-sm font-medium py-2 px-4 rounded-lg transition-colors" onclick="event.stopPropagation(); addToCart(1)">
                            Add to Cart
                        </button>
                        <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium py-2 px-4 rounded-lg transition-colors shadow-sm" onclick="event.stopPropagation(); window.location.href='checkout.php?buy_now=1'">
                            Buy Now
                        </button>
                    </div>
                </div>
            </article>

            <!-- Product Card 2 -->
            <article class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow group relative cursor-pointer" onclick="window.location.href='product.php?id=2'">
                <button class="absolute top-2 right-2 z-10 p-2 rounded-full bg-white/80 hover:bg-white text-red-500 transition-colors shadow-sm wishlist-btn" onclick="event.stopPropagation(); toggleWishlist(this)">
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

                    <div class="mt-2 flex items-center">
                        <span class="text-yellow-400 text-sm">★★★★★</span>
                        <span class="ml-1 text-xs text-gray-500">(5.0)</span>
                    </div>

                    <div class="mt-4 flex items-end gap-2">
                        <span class="text-xl font-bold text-gray-900">$299.00</span>
                    </div>

                    <div class="mt-5 grid grid-cols-2 gap-2">
                        <button class="w-full bg-gray-100 hover:bg-gray-200 text-gray-800 text-sm font-medium py-2 px-4 rounded-lg transition-colors" onclick="event.stopPropagation(); addToCart(2)">
                            Add to Cart
                        </button>
                        <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium py-2 px-4 rounded-lg transition-colors shadow-sm" onclick="event.stopPropagation(); window.location.href='checkout.php?buy_now=2'">
                            Buy Now
                        </button>
                    </div>
                </div>
            </article>

        </div>

        <!-- Pagination -->
        <div class="mt-10 flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 sm:px-6 rounded-lg shadow-sm">
            <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm text-gray-700">
                        Showing <span class="font-medium">1</span> to <span class="font-medium">12</span> of <span class="font-medium">12</span> results
                    </p>
                </div>
                <div>
                    <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                        <a href="#" class="relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                            <span class="sr-only">Previous</span>
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" />
                            </svg>
                        </a>
                        <a href="#" aria-current="page" class="relative z-10 inline-flex items-center bg-indigo-600 px-4 py-2 text-sm font-semibold text-white focus:z-20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">1</a>
                        <a href="#" class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                            <span class="sr-only">Next</span>
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    </nav>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>