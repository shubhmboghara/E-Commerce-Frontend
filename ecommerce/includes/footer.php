    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Brand section -->
                <div class="col-span-1 md:col-span-1">
                    <h2 class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 to-purple-400 mb-4">Smart Commerce</h2>
                    <p class="text-gray-400 mb-6">Smart shopping for modern life.</p>
                    <div class="flex flex-col space-y-2">
                        <span class="flex items-center text-gray-300 text-sm">
                            <svg class="h-5 w-5 mr-2 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            Always-on support
                        </span>
                        <span class="flex items-center text-gray-300 text-sm">
                            <svg class="h-5 w-5 mr-2 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            Secure payments
                        </span>
                    </div>
                </div>

                <!-- Links section -->
                <div class="col-span-1 md:col-span-2 grid grid-cols-2 sm:grid-cols-3 gap-8">
                    <div>
                        <h3 class="text-sm font-semibold tracking-wider uppercase mb-4 text-gray-300">Shop</h3>
                        <ul class="space-y-3">
                            <li><a href="index.php" class="text-base text-gray-400 hover:text-white transition-colors">Products</a></li>
                            <li><a href="cart.php" class="text-base text-gray-400 hover:text-white transition-colors">Cart</a></li>
                            <li><a href="profile.php" class="text-base text-gray-400 hover:text-white transition-colors">Profile</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold tracking-wider uppercase mb-4 text-gray-300">Account</h3>
                        <ul class="space-y-3">
                            <li><a href="login.php" class="text-base text-gray-400 hover:text-white transition-colors">Login</a></li>
                            <li><a href="register.php" class="text-base text-gray-400 hover:text-white transition-colors">Register</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold tracking-wider uppercase mb-4 text-gray-300">Admin</h3>
                        <ul class="space-y-3">
                            <li><a href="orders.php" class="text-base text-gray-400 hover:text-white transition-colors">Dashboard</a></li>
                            <li><a href="create_product.php" class="text-base text-gray-400 hover:text-white transition-colors">Add Product</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Newsletter section -->
                <div class="col-span-1">
                    <h3 class="text-sm font-semibold tracking-wider uppercase mb-4 text-gray-300">Get updates</h3>
                    <p class="text-base text-gray-400 mb-4">Subscribe for offers and launches.</p>
                    <form class="flex">
                        <input type="email" placeholder="Email address" class="min-w-0 flex-1 appearance-none rounded-l-md border border-gray-700 bg-gray-800 py-2 px-4 text-base text-white placeholder-gray-400 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500" required>
                        <button type="button" class="flex-shrink-0 rounded-r-md border border-transparent bg-indigo-600 px-4 py-2 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-900">Join</button>
                    </form>
                </div>
            </div>

            <div class="mt-12 border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-base text-gray-400">&copy; 2026 Smart Commerce. All rights reserved.</p>
                <p class="text-base text-gray-500 mt-4 md:mt-0">Developed by : Manan Barvaliya</p>
            </div>
        </div>
    </footer>

    <!-- Include page specific JS file -->
    <?php
    $page_js = basename($_SERVER['PHP_SELF'], '.php') . '.js';
    if(file_exists('assets/js/' . $page_js)):
    ?>
    <script src="assets/js/<?php echo $page_js; ?>"></script>
    <?php endif; ?>

    <!-- Common JS (mobile menu toggle) -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mobileMenuBtn = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');

            if(mobileMenuBtn && mobileMenu) {
                mobileMenuBtn.addEventListener('click', () => {
                    mobileMenu.classList.toggle('hidden');
                });
            }
        });
    </script>
</body>
</html>