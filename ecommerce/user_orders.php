<?php include 'includes/header.php'; ?>

<!-- TODO: session logic here to check if user is admin, else redirect -->
<!-- TODO: database logic here to fetch detailed order history for a specific user based on $_GET['userId'] -->

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Topbar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8 pb-6 border-b border-gray-200">
        <div>
            <p class="text-sm font-semibold text-indigo-600 uppercase tracking-wider mb-1">User Analytics</p>
            <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight sm:text-3xl mb-1">john.doe@example.com</h2>
            <p class="text-base text-gray-500">Detailed product orders for the selected user.</p>
        </div>
        <div>
            <a href="orders.php" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to users
            </a>
        </div>
    </div>

    <!-- Stats -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        <article class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <span class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">User Email</span>
            <strong class="text-xl font-bold text-gray-900 truncate block">john.doe@example.com</strong>
        </article>
        <article class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <span class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Total Orders</span>
            <strong class="text-3xl font-bold text-gray-900">12</strong>
        </article>
        <article class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <span class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Total Items</span>
            <strong class="text-3xl font-bold text-gray-900">34</strong>
        </article>
        <article class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <span class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Total Revenue</span>
            <strong class="text-3xl font-bold text-indigo-600">$2,450.00</strong>
        </article>
    </section>

    <!-- User Block -->
    <article class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
        <header class="bg-gray-50 px-8 py-6 border-b border-gray-200 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h3 class="text-xl font-bold text-gray-900 mb-1">John Doe</h3>
                <p class="text-sm text-gray-600">
                    <strong class="font-medium text-gray-700">Email:</strong> john.doe@example.com
                </p>
            </div>
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 sm:gap-6 text-sm">
                <span class="text-gray-600">Total Orders: <strong class="text-gray-900">12</strong></span>
                <span class="text-gray-600">Items: <strong class="text-gray-900">34</strong></span>
                <span class="text-gray-600">Total: <strong class="text-indigo-600 text-lg">$2,450.00</strong></span>
            </div>
        </header>

        <div class="p-8 space-y-8">
            <!-- Order 1 -->
            <section class="border border-gray-200 rounded-xl overflow-hidden">
                <div class="bg-white px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <p class="text-sm">
                        <strong class="text-gray-500 uppercase tracking-wider text-xs mr-2">Order ID:</strong>
                        <span class="font-mono font-medium text-gray-900">#A1B2C3D4</span>
                    </p>
                    <p class="text-sm">
                        <strong class="text-gray-500 uppercase tracking-wider text-xs mr-2">Order Total:</strong>
                        <span class="font-bold text-gray-900">$498.00</span>
                    </p>
                </div>

                <div class="divide-y divide-gray-100 bg-gray-50/50">
                    <!-- Item 1 -->
                    <article class="p-6 flex flex-col sm:flex-row gap-6">
                        <div class="w-24 h-24 shrink-0 bg-white rounded-lg overflow-hidden border border-gray-200 shadow-sm">
                            <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Product" class="w-full h-full object-cover">
                        </div>

                        <div class="flex-1 flex flex-col justify-between">
                            <div>
                                <h4 class="text-lg font-bold text-gray-900">Smart Watch Pro</h4>
                                <p class="text-sm text-gray-500 mt-1">Electronics</p>
                            </div>
                        </div>

                        <div class="flex flex-row sm:flex-col justify-between sm:justify-center items-end gap-2 text-sm mt-4 sm:mt-0 bg-white p-4 rounded-lg border border-gray-100 shadow-sm">
                            <span class="text-gray-600">Qty: <strong class="text-gray-900">1</strong></span>
                            <span class="text-gray-600">Price: <strong class="text-gray-900">$199.00</strong></span>
                            <span class="text-gray-900 mt-2 pt-2 border-t border-gray-100 w-full text-right">Total: <strong class="text-indigo-600">$199.00</strong></span>
                        </div>
                    </article>

                    <!-- Item 2 -->
                    <article class="p-6 flex flex-col sm:flex-row gap-6">
                        <div class="w-24 h-24 shrink-0 bg-white rounded-lg overflow-hidden border border-gray-200 shadow-sm">
                            <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Product" class="w-full h-full object-cover">
                        </div>

                        <div class="flex-1 flex flex-col justify-between">
                            <div>
                                <h4 class="text-lg font-bold text-gray-900">Premium Headphones</h4>
                                <p class="text-sm text-gray-500 mt-1">Electronics</p>
                            </div>
                        </div>

                        <div class="flex flex-row sm:flex-col justify-between sm:justify-center items-end gap-2 text-sm mt-4 sm:mt-0 bg-white p-4 rounded-lg border border-gray-100 shadow-sm">
                            <span class="text-gray-600">Qty: <strong class="text-gray-900">1</strong></span>
                            <span class="text-gray-600">Price: <strong class="text-gray-900">$299.00</strong></span>
                            <span class="text-gray-900 mt-2 pt-2 border-t border-gray-100 w-full text-right">Total: <strong class="text-indigo-600">$299.00</strong></span>
                        </div>
                    </article>
                </div>
            </section>
        </div>
    </article>

    <!-- Pagination -->
    <div class="mt-8 flex items-center justify-between border-t border-gray-200 pt-4">
        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-gray-700">
                    Showing <span class="font-medium">1</span> to <span class="font-medium">8</span> of <span class="font-medium">12</span> orders
                </p>
            </div>
            <div>
                <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                    <a href="#" class="relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                        <span class="sr-only">Previous</span>
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" /></svg>
                    </a>
                    <a href="#" aria-current="page" class="relative z-10 inline-flex items-center bg-indigo-600 px-4 py-2 text-sm font-semibold text-white focus:z-20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">1</a>
                    <a href="#" class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">2</a>
                    <a href="#" class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                        <span class="sr-only">Next</span>
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" /></svg>
                    </a>
                </nav>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>