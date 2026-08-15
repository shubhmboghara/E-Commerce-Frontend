<?php include 'includes/header.php'; ?>

<!-- TODO: session logic here to redirect if not logged in -->
<!-- TODO: database logic here to fetch user details and order history -->

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col lg:flex-row gap-8">

        <!-- Left Sidebar: User Profile -->
        <div class="w-full lg:w-1/3 xl:w-1/4 shrink-0">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden sticky top-24">
                <div class="p-6 text-center border-b border-gray-100">
                    <div class="w-32 h-32 mx-auto rounded-full overflow-hidden bg-gray-100 border-4 border-white shadow-md mb-4 relative group">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="User Profile" class="w-full h-full object-cover">
                        <!-- Hover overlay for edit -->
                        <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-1">John Doe</h2>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        Customer
                    </span>

                    <button class="w-full mt-6 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium py-2 px-4 rounded-lg transition-colors text-sm">
                        Edit Profile
                    </button>
                </div>

                <div class="bg-gray-50 p-6">
                    <ul class="space-y-4">
                        <li>
                            <a href="#" class="flex items-center text-indigo-600 font-medium text-sm">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                Personal Info
                            </a>
                        </li>
                        <li>
                            <a href="#orders" class="flex items-center text-gray-600 hover:text-indigo-600 font-medium text-sm transition-colors">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                Order History
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Right Content: Information & Orders -->
        <div class="flex-1 space-y-8">

            <!-- Personal Info Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                <h3 class="text-lg font-bold text-gray-900 mb-6 pb-2 border-b border-gray-100">Personal Information</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <span class="block text-sm font-medium text-gray-500 mb-1">Name</span>
                        <p class="text-base text-gray-900 font-medium">John Doe</p>
                    </div>
                    <div>
                        <span class="block text-sm font-medium text-gray-500 mb-1">Email</span>
                        <p class="text-base text-gray-900 font-medium">john.doe@example.com</p>
                    </div>
                    <div>
                        <span class="block text-sm font-medium text-gray-500 mb-1">Phone</span>
                        <p class="text-base text-gray-900 font-medium">+1 (555) 123-4567</p>
                    </div>
                    <div>
                        <span class="block text-sm font-medium text-gray-500 mb-1">Member Since</span>
                        <p class="text-base text-gray-900 font-medium">October 24, 2023</p>
                    </div>
                </div>
            </div>

            <!-- Order Summary Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col items-center justify-center text-center">
                    <div class="w-12 h-12 rounded-full bg-indigo-50 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-1">12</h2>
                    <p class="text-sm text-gray-500 font-medium uppercase tracking-wider">Total Orders</p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col items-center justify-center text-center">
                    <div class="w-12 h-12 rounded-full bg-green-50 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-1">34</h2>
                    <p class="text-sm text-gray-500 font-medium uppercase tracking-wider">Total Products</p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col items-center justify-center text-center">
                    <div class="w-12 h-12 rounded-full bg-yellow-50 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-1">$2,450.00</h2>
                    <p class="text-sm text-gray-500 font-medium uppercase tracking-wider">Total Spent</p>
                </div>
            </div>

            <!-- Past Orders -->
            <div id="orders" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                <h3 class="text-lg font-bold text-gray-900 mb-6 pb-2 border-b border-gray-100">Past Orders</h3>

                <div class="space-y-6">
                    <!-- Order Card 1 -->
                    <div class="border border-gray-200 rounded-xl overflow-hidden">
                        <!-- Order Header -->
                        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                            <div>
                                <span class="block text-xs text-gray-500 uppercase tracking-wider mb-1">Order ID</span>
                                <strong class="text-sm font-mono text-gray-900">#ORD-A1B2C3D4</strong>
                            </div>
                            <div class="flex gap-6">
                                <div>
                                    <span class="block text-xs text-gray-500 uppercase tracking-wider mb-1">Date</span>
                                    <span class="text-sm font-medium text-gray-900">Oct 15, 2023</span>
                                </div>
                                <div class="text-right">
                                    <span class="block text-xs text-gray-500 uppercase tracking-wider mb-1">Total</span>
                                    <strong class="text-sm font-bold text-indigo-600">$498.00</strong>
                                </div>
                            </div>
                        </div>

                        <!-- Order Items -->
                        <div class="divide-y divide-gray-100">
                            <!-- Item -->
                            <div class="p-6 flex flex-col sm:flex-row gap-6">
                                <div class="w-20 h-20 shrink-0 bg-gray-100 rounded-lg overflow-hidden">
                                    <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Product" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1 flex flex-col justify-between">
                                    <div>
                                        <h4 class="text-base font-bold text-gray-900">Smart Watch Pro</h4>
                                        <p class="text-sm text-gray-500 mt-1 line-clamp-1">Advanced fitness tracking with OLED display.</p>
                                    </div>
                                    <div class="mt-4 flex items-center gap-6 text-sm">
                                        <span class="text-gray-600">Qty: <strong>1</strong></span>
                                        <span class="text-gray-600">Price: <strong>$199.00</strong></span>
                                        <span class="text-gray-900 font-medium">Total: <strong>$199.00</strong></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Item -->
                            <div class="p-6 flex flex-col sm:flex-row gap-6">
                                <div class="w-20 h-20 shrink-0 bg-gray-100 rounded-lg overflow-hidden">
                                    <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Product" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1 flex flex-col justify-between">
                                    <div>
                                        <h4 class="text-base font-bold text-gray-900">Premium Headphones</h4>
                                        <p class="text-sm text-gray-500 mt-1 line-clamp-1">Noise cancelling over-ear headphones.</p>
                                    </div>
                                    <div class="mt-4 flex items-center gap-6 text-sm">
                                        <span class="text-gray-600">Qty: <strong>1</strong></span>
                                        <span class="text-gray-600">Price: <strong>$299.00</strong></span>
                                        <span class="text-gray-900 font-medium">Total: <strong>$299.00</strong></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Card 2 -->
                    <div class="border border-gray-200 rounded-xl overflow-hidden">
                        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                            <div>
                                <span class="block text-xs text-gray-500 uppercase tracking-wider mb-1">Order ID</span>
                                <strong class="text-sm font-mono text-gray-900">#ORD-X9Y8Z7W6</strong>
                            </div>
                            <div class="flex gap-6">
                                <div>
                                    <span class="block text-xs text-gray-500 uppercase tracking-wider mb-1">Date</span>
                                    <span class="text-sm font-medium text-gray-900">Sep 28, 2023</span>
                                </div>
                                <div class="text-right">
                                    <span class="block text-xs text-gray-500 uppercase tracking-wider mb-1">Total</span>
                                    <strong class="text-sm font-bold text-indigo-600">$129.99</strong>
                                </div>
                            </div>
                        </div>

                        <div class="divide-y divide-gray-100">
                            <div class="p-6 flex flex-col sm:flex-row gap-6">
                                <div class="w-20 h-20 shrink-0 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center text-xl font-bold text-gray-400">
                                    B
                                </div>
                                <div class="flex-1 flex flex-col justify-between">
                                    <div>
                                        <h4 class="text-base font-bold text-gray-900">Bluetooth Speaker</h4>
                                        <p class="text-sm text-gray-500 mt-1 line-clamp-1">Portable waterproof speaker.</p>
                                    </div>
                                    <div class="mt-4 flex items-center gap-6 text-sm">
                                        <span class="text-gray-600">Qty: <strong>1</strong></span>
                                        <span class="text-gray-600">Price: <strong>$129.99</strong></span>
                                        <span class="text-gray-900 font-medium">Total: <strong>$129.99</strong></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="mt-6 text-center">
                    <button class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Load More Orders</button>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>