<?php include 'includes/header.php'; ?>

<!-- TODO: session logic here to ensure user is logged in -->
<!-- TODO: database logic here to fetch product details if coming from 'Buy Now' -->

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="bg-indigo-50 border-b border-indigo-100 px-8 py-6">
            <h1 class="text-2xl font-extrabold text-indigo-900 tracking-tight">Confirm Your Order</h1>
            <p class="text-sm text-indigo-700 mt-1">Please review your item and provide shipping details.</p>
        </div>

        <form id="checkoutForm" class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 border-b border-gray-100 pb-8">

                <!-- Product Details (Read Only) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Product</label>
                    <input type="text" value="Smart Watch Pro" class="w-full bg-gray-50 border border-gray-200 text-gray-600 rounded-md py-2 px-3 focus:outline-none cursor-not-allowed sm:text-sm" readonly>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Unit Price</label>
                    <input type="text" id="unitPrice" data-price="249.00" value="$249.00" class="w-full bg-gray-50 border border-gray-200 text-gray-600 rounded-md py-2 px-3 focus:outline-none cursor-not-allowed sm:text-sm" readonly>
                </div>

                <div>
                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                    <input type="number" id="quantity" min="1" value="1" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm py-2 px-3 border">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Discount (20%)</label>
                    <input type="text" id="discount" data-discount-percent="20" value="$49.80" class="w-full bg-green-50 border border-green-200 text-green-700 rounded-md py-2 px-3 focus:outline-none cursor-not-allowed sm:text-sm font-medium" readonly>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Total Price</label>
                    <input type="text" id="totalPrice" value="$199.20" class="w-full bg-indigo-50 border border-indigo-200 text-indigo-700 rounded-md py-2 px-3 focus:outline-none cursor-not-allowed sm:text-sm font-bold" readonly>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Product Rating</label>
                    <input type="text" value="4.5★" class="w-full bg-gray-50 border border-gray-200 text-gray-600 rounded-md py-2 px-3 focus:outline-none cursor-not-allowed sm:text-sm" readonly>
                </div>
            </div>

            <!-- Shipping & Payment -->
            <div class="space-y-6">
                <div class="md:col-span-2">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Shipping Address <span class="text-red-500">*</span></label>
                    <input type="text" id="address" placeholder="Enter your full address..." class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm py-2.5 px-3 border" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Contact Number <span class="text-red-500">*</span></label>
                        <input type="tel" id="phone" placeholder="e.g. 1234567890" pattern="[0-9]{10}" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm py-2.5 px-3 border" required>
                    </div>

                    <div>
                        <label for="payment" class="block text-sm font-medium text-gray-700 mb-1">Payment Method <span class="text-red-500">*</span></label>
                        <select id="payment" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm py-2.5 px-3 border" required>
                            <option value="">Select a payment method</option>
                            <option value="credit">Credit Card</option>
                            <option value="debit">Debit Card</option>
                            <option value="paypal">PayPal</option>
                            <option value="bank">Bank Transfer</option>
                            <option value="qr">QR Code</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mt-8">
                <!-- TODO: database logic here to save order on submit -->
                <button type="submit" id="submitBtn" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                    Confirm Purchase
                </button>
                <div id="formMessage" class="mt-4 text-sm text-center hidden"></div>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>