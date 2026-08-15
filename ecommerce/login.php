<?php include 'includes/header.php'; ?>

<!-- TODO: session logic here to redirect if already logged in -->

<div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
            Welcome Back
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">
            Login to your account to continue shopping.
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-4 shadow-sm border border-gray-100 sm:rounded-lg sm:px-10">

            <!-- Toggle -->
            <div class="flex p-1 space-x-1 bg-gray-100 rounded-xl mb-6">
                <button type="button" id="toggleEmail" class="w-full rounded-lg py-2.5 text-sm font-medium leading-5 bg-white text-gray-900 shadow transition-all focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Login with Email
                </button>
                <button type="button" id="toggleUsername" class="w-full rounded-lg py-2.5 text-sm font-medium leading-5 text-gray-700 hover:text-gray-900 transition-all focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Login with Username
                </button>
            </div>

            <form id="loginForm" class="space-y-6">

                <!-- TODO: session logic here to handle authentication -->

                <div id="emailField">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email address</label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" autocomplete="email" class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    </div>
                </div>

                <div id="usernameField" class="hidden">
                    <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                    <div class="mt-1">
                        <input id="username" name="username" type="text" autocomplete="username" class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <div class="mt-1">
                        <input id="password" name="password" type="password" autocomplete="current-password" required class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    </div>
                </div>

                <!-- OTP Feature Removed per requirements -->

                <div id="errorMessage" class="text-sm text-red-600 hidden text-center"></div>

                <div>
                    <button type="submit" id="submitBtn" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                        Login
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center text-sm">
                <span class="text-gray-500">New user?</span>
                <a href="register.php" class="font-medium text-indigo-600 hover:text-indigo-500 ml-1">Create account</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>