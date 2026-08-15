<?php include 'includes/header.php'; ?>

<!-- TODO: session logic here to ensure user is logged in -->
<!-- TODO: database logic here to fetch user's cart items -->

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Hero Section -->
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4 border-b border-gray-200 pb-8">
        <div>
            <p class="text-sm font-semibold text-indigo-600 uppercase tracking-wider mb-1">Your Cart</p>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight sm:text-4xl mb-2">Ready to check out?</h1>
            <p class="text-lg text-gray-500">Review your items, adjust quantities, and finish your order.</p>
        </div>
        <div class="bg-gray-50 rounded-lg p-4 border border-gray-100 flex items-center justify-between md:justify-start gap-6 min-w-[200px]">
            <div class="flex flex-col">
                <span class="text-sm text-gray-500">Total items</span>
                <span class="text-xl font-bold text-gray-900">3</span>
            </div>
            <div class="flex flex-col text-right">
                <span class="text-sm text-gray-500">Subtotal</span>
                <strong class="text-2xl font-bold text-indigo-600">$597.00</strong>
            </div>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Cart Items List -->
        <div class="flex-1">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-900">Items in your bag</h2>
                <a href="index.php" class="text-sm font-medium text-indigo-600 hover:text-indigo-500 transition-colors">Continue shopping &rarr;</a>
            </div>

            <!-- Empty State (Hidden by default) -->
            <div id="emptyCart" class="hidden text-center py-16 bg-gray-50 rounded-2xl border border-gray-100 border-dashed">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-1">Your cart is empty</h3>
                <p class="text-gray-500 mb-6">Looks like you haven't added anything yet.</p>
                <a href="index.php" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none">
                    Start Shopping
                </a>
            </div>

            <!-- Items -->
            <div id="cartItems" class="space-y-6">

                <!-- Item 1 -->
                <article class="flex flex-col sm:flex-row gap-6 p-6 bg-white rounded-2xl shadow-sm border border-gray-100 cart-item" data-id="1" data-price="199.00">
                    <div class="w-full sm:w-32 h-32 shrink-0 bg-gray-100 rounded-xl overflow-hidden border border-gray-200">
                        <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80" alt="Product" class="w-full h-full object-cover object-center">
                    </div>

                    <div class="flex-1 flex flex-col justify-between">
                        <div class="flex justify-between items-start gap-4">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-1 line-clamp-1">Smart Watch Pro</h3>
                                <p class="text-sm text-gray-500 mb-2">Electronics</p>
                            </div>
                            <div class="text-right shrink-0">
                                <div class="text-lg font-bold text-gray-900 item-total">$199.00</div>
                                <div class="text-sm text-gray-400 line-through">$249.00</div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between mt-4 sm:mt-0">
                            <!-- Quantity -->
                            <div class="flex items-center border border-gray-300 rounded-lg bg-white h-10 w-28">
                                <button type="button" class="px-3 text-gray-600 hover:text-indigo-600 transition-colors h-full flex items-center justify-center border-r border-gray-200 qty-btn decrease">
                                    -
                                </button>
                                <input type="number" value="1" min="1" max="10" class="w-full text-center text-sm font-medium text-gray-900 border-none focus:ring-0 p-0 qty-input" readonly>
                                <button type="button" class="px-3 text-gray-600 hover:text-indigo-600 transition-colors h-full flex items-center justify-center border-l border-gray-200 qty-btn increase">
                                    +
                                </button>
                            </div>

                            <button type="button" class="text-sm font-medium text-red-600 hover:text-red-500 transition-colors remove-btn">
                                Remove
                            </button>
                        </div>
                    </div>
                </article>

                <!-- Item 2 -->
                <article class="flex flex-col sm:flex-row gap-6 p-6 bg-white rounded-2xl shadow-sm border border-gray-100 cart-item" data-id="2" data-price="299.00">
                    <div class="w-full sm:w-32 h-32 shrink-0 bg-gray-100 rounded-xl overflow-hidden border border-gray-200">
                        <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80" alt="Product" class="w-full h-full object-cover object-center">
                    </div>

                    <div class="flex-1 flex flex-col justify-between">
                        <div class="flex justify-between items-start gap-4">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900 mb-1 line-clamp-1">Premium Headphones</h3>
                                <p class="text-sm text-gray-500 mb-2">Electronics</p>
                            </div>
                            <div class="text-right shrink-0">
                                <div class="text-lg font-bold text-gray-900 item-total">$299.00</div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between mt-4 sm:mt-0">
                            <!-- Quantity -->
                            <div class="flex items-center border border-gray-300 rounded-lg bg-white h-10 w-28">
                                <button type="button" class="px-3 text-gray-600 hover:text-indigo-600 transition-colors h-full flex items-center justify-center border-r border-gray-200 qty-btn decrease">
                                    -
                                </button>
                                <input type="number" value="1" min="1" max="10" class="w-full text-center text-sm font-medium text-gray-900 border-none focus:ring-0 p-0 qty-input" readonly>
                                <button type="button" class="px-3 text-gray-600 hover:text-indigo-600 transition-colors h-full flex items-center justify-center border-l border-gray-200 qty-btn increase">
                                    +
                                </button>
                            </div>

                            <button type="button" class="text-sm font-medium text-red-600 hover:text-red-500 transition-colors remove-btn">
                                Remove
                            </button>
                        </div>
                    </div>
                </article>

            </div>

            <!-- Pagination (simulated) -->
            <div class="mt-8 flex items-center justify-between border-t border-gray-200 pt-4">
                <span class="text-sm text-gray-500">Showing 1-2 of 2 items</span>
            </div>

        </div>

        <!-- Order Summary & Checkout -->
        <div class="w-full lg:w-[400px] shrink-0 space-y-6">

            <!-- Summary Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Order summary</h2>

                <div class="space-y-4 mb-6">
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Subtotal</span>
                        <strong class="text-gray-900" id="subtotalValue">$498.00</strong>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Shipping</span>
                        <strong class="text-gray-900" id="shippingValue">Free</strong>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Estimated tax (8%)</span>
                        <strong class="text-gray-900" id="taxValue">$39.84</strong>
                    </div>
                    <div class="pt-4 border-t border-gray-100 flex justify-between items-center">
                        <span class="text-base font-bold text-gray-900">Total</span>
                        <strong class="text-2xl font-bold text-indigo-600" id="totalValue">$537.84</strong>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-6 space-y-4">
                    <h3 class="text-sm font-bold text-gray-900 mb-2">Checkout Details</h3>
                    <!-- TODO: database logic here to save checkout details via AJAX or form submit -->

                    <div>
                        <label for="address" class="sr-only">Shipping address</label>
                        <input type="text" id="address" placeholder="Shipping address" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2.5 border">
                    </div>
                    <div>
                        <label for="phone" class="sr-only">Contact number</label>
                        <input type="tel" id="phone" placeholder="Contact number" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2.5 border">
                    </div>
                    <div>
                        <label for="payment" class="sr-only">Payment method</label>
                        <select id="payment" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2.5 border">
                            <option value="">Select payment method</option>
                            <option value="credit">Credit Card</option>
                            <option value="debit">Debit Card</option>
                            <option value="paypal">PayPal</option>
                        </select>
                    </div>
                </div>

                <div class="mt-6">
                    <button type="button" id="checkoutBtn" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3.5 px-4 rounded-xl shadow-sm transition-colors flex justify-center items-center gap-2">
                        Proceed to checkout
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                    <p class="text-xs text-center text-gray-500 mt-3 flex items-center justify-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        Protected checkout with 256-bit SSL
                    </p>
                </div>
            </div>

            <!-- Promo Code -->
            <div class="bg-gray-50 rounded-2xl border border-gray-100 p-6">
                <h3 class="text-sm font-bold text-gray-900 mb-3">Promo code</h3>
                <div class="flex gap-2 mb-4">
                    <input type="text" placeholder="Enter code" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border bg-white">
                    <button type="button" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">Apply</button>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">You save</span>
                    <strong class="text-green-600">$50.00</strong>
                </div>
            </div>

            <!-- Delivery Info -->
            <div class="bg-indigo-50 rounded-2xl border border-indigo-100 p-6">
                <h3 class="text-sm font-bold text-indigo-900 mb-1">Delivery</h3>
                <p class="text-xs text-indigo-700 mb-4">Standard delivery by next week</p>
                <div class="space-y-3">
                    <div class="flex items-start gap-3">
                        <div class="bg-white p-1.5 rounded-md text-indigo-600 shrink-0 shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                        </div>
                        <div>
                            <span class="block text-sm font-medium text-indigo-900">Free shipping</span>
                            <span class="block text-xs text-indigo-700">Orders over $150</span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="bg-white p-1.5 rounded-md text-indigo-600 shrink-0 shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        </div>
                        <div>
                            <span class="block text-sm font-medium text-indigo-900">Easy returns</span>
                            <span class="block text-xs text-indigo-700">30-day policy</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>