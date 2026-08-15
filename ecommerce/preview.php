<?php include 'includes/header.php'; ?>

<!-- TODO: session logic here to check if user is admin, else redirect -->
<!-- TODO: database logic here to fetch all products for admin preview -->

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Header -->
    <header class="mb-10 text-center md:text-left">
        <p class="text-sm font-semibold text-indigo-600 uppercase tracking-wider mb-1">Admin Dashboard</p>
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight sm:text-4xl mb-2">Product Preview</h1>
        <p class="text-lg text-gray-500">Manage all products and view them as they appear to customers.</p>
    </header>

    <!-- Search / Filter -->
    <section class="mb-8 bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-col md:flex-row gap-4 items-center justify-between">
        <div class="w-full md:max-w-md relative">
            <input type="text" id="adminSearch" placeholder="Search products by name or category..." class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>
        <a href="create_product.php" class="w-full md:w-auto inline-flex justify-center items-center px-4 py-2.5 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add New Product
        </a>
    </section>

    <!-- Products -->
    <section>
        <div class="flex justify-between items-end mb-6">
            <h2 class="text-xl font-bold text-gray-900">All Products <span class="text-sm font-normal text-gray-500 ml-2 bg-gray-100 px-2 py-1 rounded-full">12</span></h2>
            <div class="text-sm text-gray-500">Showing 1 - 12 of 12</div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="previewGrid">

            <!-- Admin Product Card 1 -->
            <article class="preview-card bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-all group flex flex-col h-full">
                <div class="relative aspect-w-1 aspect-h-1 w-full overflow-hidden bg-gray-100">
                    <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60" alt="Product Image" class="h-48 w-full object-cover object-center">

                    <div class="absolute top-2 left-2 z-10 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-md shadow-sm">
                        20% OFF
                    </div>

                    <!-- Admin Actions Overlay -->
                    <div class="absolute top-2 right-2 z-10">
                        <button type="button" class="bg-white hover:bg-red-50 text-red-600 p-2 rounded-lg shadow-sm transition-colors border border-gray-100 delete-btn" onclick="deleteProduct(1)">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                </div>

                <div class="p-4 flex flex-col flex-grow">
                    <h3 class="text-lg font-bold text-gray-900 truncate mb-1">Smart Watch Pro</h3>
                    <p class="text-sm text-gray-500 line-clamp-2 h-10 mb-3">Advanced fitness tracking with OLED display and 5-day battery life.</p>

                    <div class="flex justify-between items-center mb-3">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">Electronics</span>
                        <div class="flex items-center">
                            <span class="text-yellow-400 text-sm">★</span>
                            <span class="ml-1 text-xs text-gray-600">4.5</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-end mb-4 border-t border-gray-100 pt-3 mt-auto">
                        <div>
                            <span class="block text-xs text-gray-500 mb-0.5">Price</span>
                            <span class="text-lg font-bold text-gray-900">$199.00</span>
                        </div>
                        <div class="text-right">
                            <span class="block text-xs text-gray-500 mb-0.5">Stock</span>
                            <span class="text-sm font-medium text-gray-900">42</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 mt-auto">
                        <a href="update_product.php?id=1" class="text-center bg-white hover:bg-gray-50 text-indigo-600 text-sm font-medium py-2 px-4 rounded-lg border border-indigo-600 transition-colors">
                            Edit
                        </a>
                        <a href="product.php?id=1" class="text-center bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium py-2 px-4 rounded-lg transition-colors">
                            View
                        </a>
                    </div>
                </div>
            </article>

            <!-- Admin Product Card 2 -->
            <article class="preview-card bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-all group flex flex-col h-full">
                <div class="relative aspect-w-1 aspect-h-1 w-full overflow-hidden bg-gray-100">
                    <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60" alt="Product Image" class="h-48 w-full object-cover object-center">

                    <div class="absolute top-2 right-2 z-10">
                        <button type="button" class="bg-white hover:bg-red-50 text-red-600 p-2 rounded-lg shadow-sm transition-colors border border-gray-100 delete-btn" onclick="deleteProduct(2)">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                </div>

                <div class="p-4 flex flex-col flex-grow">
                    <h3 class="text-lg font-bold text-gray-900 truncate mb-1">Premium Headphones</h3>
                    <p class="text-sm text-gray-500 line-clamp-2 h-10 mb-3">Noise cancelling over-ear headphones.</p>

                    <div class="flex justify-between items-center mb-3">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">Electronics</span>
                        <div class="flex items-center">
                            <span class="text-yellow-400 text-sm">★</span>
                            <span class="ml-1 text-xs text-gray-600">5.0</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-end mb-4 border-t border-gray-100 pt-3 mt-auto">
                        <div>
                            <span class="block text-xs text-gray-500 mb-0.5">Price</span>
                            <span class="text-lg font-bold text-gray-900">$299.00</span>
                        </div>
                        <div class="text-right">
                            <span class="block text-xs text-gray-500 mb-0.5">Stock</span>
                            <span class="text-sm font-medium text-red-600">0</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 mt-auto">
                        <a href="update_product.php?id=2" class="text-center bg-white hover:bg-gray-50 text-indigo-600 text-sm font-medium py-2 px-4 rounded-lg border border-indigo-600 transition-colors">
                            Edit
                        </a>
                        <a href="product.php?id=2" class="text-center bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium py-2 px-4 rounded-lg transition-colors">
                            View
                        </a>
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
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" /></svg>
                        </a>
                        <a href="#" aria-current="page" class="relative z-10 inline-flex items-center bg-indigo-600 px-4 py-2 text-sm font-semibold text-white focus:z-20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">1</a>
                        <a href="#" class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                            <span class="sr-only">Next</span>
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" /></svg>
                        </a>
                    </nav>
                </div>
            </div>
        </div>

    </section>
</div>

<?php include 'includes/footer.php'; ?>