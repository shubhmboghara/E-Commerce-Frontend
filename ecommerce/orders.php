<?php include 'includes/header.php'; ?>

<!-- TODO: session logic here to check if user is admin, else redirect -->
<!-- TODO: database logic here to fetch aggregate analytics, user totals, and paginated orders -->

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Header -->
    <header class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <p class="text-sm font-semibold text-indigo-600 uppercase tracking-wider mb-1">Admin Dashboard</p>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight sm:text-4xl mb-2">Product Orders</h1>
            <p class="text-lg text-gray-500">Track all placed orders and aggregate statistics.</p>
        </div>
        <div>
            <button class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Export Data
            </button>
        </div>
    </header>

    <!-- Global Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        <!-- Total Orders -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col relative overflow-hidden group hover:border-indigo-500 transition-colors">
            <div class="absolute right-0 top-0 mt-4 mr-4 bg-indigo-50 p-2 rounded-lg text-indigo-600 group-hover:bg-indigo-100 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </div>
            <span class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-2">Total Orders</span>
            <strong class="text-3xl font-bold text-gray-900">1,284</strong>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-green-600 font-medium flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                    12%
                </span>
                <span class="text-gray-400 ml-2">vs last month</span>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col relative overflow-hidden group hover:border-green-500 transition-colors">
            <div class="absolute right-0 top-0 mt-4 mr-4 bg-green-50 p-2 rounded-lg text-green-600 group-hover:bg-green-100 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <span class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-2">Total Revenue</span>
            <strong class="text-3xl font-bold text-gray-900">$142,390</strong>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-green-600 font-medium flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                    8.5%
                </span>
                <span class="text-gray-400 ml-2">vs last month</span>
            </div>
        </div>

        <!-- Total Items Sold -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col relative overflow-hidden group hover:border-blue-500 transition-colors">
            <div class="absolute right-0 top-0 mt-4 mr-4 bg-blue-50 p-2 rounded-lg text-blue-600 group-hover:bg-blue-100 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            </div>
            <span class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-2">Items Sold</span>
            <strong class="text-3xl font-bold text-gray-900">4,912</strong>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-green-600 font-medium flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                    24%
                </span>
                <span class="text-gray-400 ml-2">vs last month</span>
            </div>
        </div>

        <!-- Buying Users -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col relative overflow-hidden group hover:border-purple-500 transition-colors">
            <div class="absolute right-0 top-0 mt-4 mr-4 bg-purple-50 p-2 rounded-lg text-purple-600 group-hover:bg-purple-100 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
            <span class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-2">Total Customers</span>
            <strong class="text-3xl font-bold text-gray-900">892</strong>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-green-600 font-medium flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                    4.2%
                </span>
                <span class="text-gray-400 ml-2">vs last month</span>
            </div>
        </div>
    </div>

    <!-- User Totals Section -->
    <div class="mb-12">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900">User Totals</h2>
            <!-- Search for user -->
            <div class="relative w-64">
                <input type="text" id="userSearch" placeholder="Search user..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="userGrid">

            <!-- User Card 1 -->
            <button type="button" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md hover:border-indigo-300 transition-all text-left flex flex-col w-full group user-card" onclick="alert('TODO: Load user specific orders')">
                <div class="flex justify-between items-start mb-6 w-full">
                    <div>
                        <span class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">User Email</span>
                        <h3 class="text-lg font-bold text-gray-900 truncate max-w-[200px]">john.doe@example.com</h3>
                    </div>
                    <span class="text-xs font-medium text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full group-hover:bg-indigo-100 transition-colors">View details &rarr;</span>
                </div>

                <div class="grid grid-cols-3 gap-4 w-full border-t border-gray-100 pt-4">
                    <div>
                        <span class="block text-xs text-gray-500 mb-1">Orders</span>
                        <strong class="text-base text-gray-900">12</strong>
                    </div>
                    <div>
                        <span class="block text-xs text-gray-500 mb-1">Revenue</span>
                        <strong class="text-base text-gray-900">$2,450</strong>
                    </div>
                    <div>
                        <span class="block text-xs text-gray-500 mb-1">Items</span>
                        <strong class="text-base text-gray-900">34</strong>
                    </div>
                </div>
            </button>

            <!-- User Card 2 -->
            <button type="button" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md hover:border-indigo-300 transition-all text-left flex flex-col w-full group user-card" onclick="alert('TODO: Load user specific orders')">
                <div class="flex justify-between items-start mb-6 w-full">
                    <div>
                        <span class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">User Email</span>
                        <h3 class="text-lg font-bold text-gray-900 truncate max-w-[200px]">jane.smith@example.com</h3>
                    </div>
                    <span class="text-xs font-medium text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full group-hover:bg-indigo-100 transition-colors">View details &rarr;</span>
                </div>

                <div class="grid grid-cols-3 gap-4 w-full border-t border-gray-100 pt-4">
                    <div>
                        <span class="block text-xs text-gray-500 mb-1">Orders</span>
                        <strong class="text-base text-gray-900">5</strong>
                    </div>
                    <div>
                        <span class="block text-xs text-gray-500 mb-1">Revenue</span>
                        <strong class="text-base text-gray-900">$840</strong>
                    </div>
                    <div>
                        <span class="block text-xs text-gray-500 mb-1">Items</span>
                        <strong class="text-base text-gray-900">8</strong>
                    </div>
                </div>
            </button>

            <!-- User Card 3 -->
            <button type="button" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md hover:border-indigo-300 transition-all text-left flex flex-col w-full group user-card" onclick="alert('TODO: Load user specific orders')">
                <div class="flex justify-between items-start mb-6 w-full">
                    <div>
                        <span class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">User Email</span>
                        <h3 class="text-lg font-bold text-gray-900 truncate max-w-[200px]">robert.johnson@example.com</h3>
                    </div>
                    <span class="text-xs font-medium text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full group-hover:bg-indigo-100 transition-colors">View details &rarr;</span>
                </div>

                <div class="grid grid-cols-3 gap-4 w-full border-t border-gray-100 pt-4">
                    <div>
                        <span class="block text-xs text-gray-500 mb-1">Orders</span>
                        <strong class="text-base text-gray-900">2</strong>
                    </div>
                    <div>
                        <span class="block text-xs text-gray-500 mb-1">Revenue</span>
                        <strong class="text-base text-gray-900">$199</strong>
                    </div>
                    <div>
                        <span class="block text-xs text-gray-500 mb-1">Items</span>
                        <strong class="text-base text-gray-900">2</strong>
                    </div>
                </div>
            </button>

        </div>

        <!-- Pagination -->
        <div class="mt-8 flex items-center justify-between border-t border-gray-200 pt-4">
            <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm text-gray-700">
                        Showing <span class="font-medium">1</span> to <span class="font-medium">8</span> of <span class="font-medium">892</span> users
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
                        <a href="#" class="relative hidden items-center px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0 md:inline-flex">3</a>
                        <span class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-700 ring-1 ring-inset ring-gray-300 focus:outline-offset-0">...</span>
                        <a href="#" class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                            <span class="sr-only">Next</span>
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" /></svg>
                        </a>
                    </nav>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>