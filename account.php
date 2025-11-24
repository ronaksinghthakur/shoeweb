<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account | Stride Footwear</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="./css/style.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <nav class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <a href="home.php" class="text-2xl font-bold text-gray-800">ManWalks</a>
                
                <div class="hidden md:flex space-x-8">
                    <a href="home.php" class="text-gray-600 hover:text-gray-900 font-medium">Home</a>
                    <a href="products.php" class="text-gray-600 hover:text-gray-900 font-medium">Collection</a>
                    <a href="#" class="text-gray-600 hover:text-gray-900 font-medium">New Arrivals</a>
                    <a href="#" class="text-gray-600 hover:text-gray-900 font-medium">Sale</a>
                </div>

                <div class="flex items-center space-x-4">
                    <button id="search-btn" class="text-gray-600 hover:text-gray-900">
                        <i class="fas fa-search"></i>
                    </button>
                    <a href="account.php" class="text-gray-600 hover:text-gray-900">
                        <i class="fas fa-user"></i>
                    </a>
                    <a href="cart.php" class="text-gray-600 hover:text-gray-900 relative">
                        <i class="fas fa-shopping-bag"></i>
                        <span id="cart-count" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">0</span>
                    </a>
                    <button id="mobile-menu-btn" class="md:hidden text-gray-600">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="md:hidden hidden mt-4 space-y-4">
                <a href="home.php" class="block text-gray-600 hover:text-gray-900">Home</a>
                <a href="products.php" class="block text-gray-600 hover:text-gray-900">Collection</a>
                <a href="#" class="block text-gray-600 hover:text-gray-900">New Arrivals</a>
                <a href="#" class="block text-gray-600 hover:text-gray-900">Sale</a>
            </div>

            <!-- Search Bar -->
            <div id="search-bar" class="hidden mt-4">
                <input type="text" placeholder="Search for shoes..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </nav>
    </header>

    <!-- Account Section -->
    <section class="py-8">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <h1 class="text-3xl font-bold mb-8">My Account</h1>
                
                <!-- Authentication Section -->
                <div id="auth-section">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Login Form -->
                        <div id="login-section" class="bg-white rounded-lg shadow-sm p-6">
                            <h2 class="text-2xl font-semibold mb-6">Login</h2>
                            <form id="login-form">
                                <div class="mb-4">
                                    <label for="login-email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                    <input type="email" id="login-email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                </div>
                                <div class="mb-6">
                                    <label for="login-password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                                    <input type="password" id="login-password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                </div>
                                <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition duration-300">
                                    Login
                                </button>
                            </form>
                            <p class="text-center mt-4 text-gray-600">
                                Don't have an account? 
                                <a href="sign.php" id="show-signup" class="text-blue-600 hover:text-blue-700">Sign up</a>
                            </p>
                        </div>

                        <!-- Signup Form -->
                        <div id="signup-section" class="bg-white rounded-lg shadow-sm p-6 hidden">
                            <h2 class="text-2xl font-semibold mb-6">Create Account</h2>
                            <form id="signup-form">
                                <div class="mb-4">
                                    <label for="signup-name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                                    <input type="text" id="signup-name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                </div>
                                <div class="mb-4">
                                    <label for="signup-email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                    <input type="email" id="signup-email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                </div>
                                <div class="mb-4">
                                    <label for="signup-password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                                    <input type="password" id="signup-password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                </div>
                                <div class="mb-6">
                                    <label for="signup-confirm-password" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                                    <input type="password" id="signup-confirm-password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                </div>
                                <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition duration-300">
                                    Create Account
                                </button>
                            </form>
                            <p class="text-center mt-4 text-gray-600">
                                Already have an account? 
                                <a href="#" id="show-login" class="text-blue-600 hover:text-blue-700">Login</a>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- User Dashboard (shown when logged in) -->
                <div id="user-section" class="hidden">
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <div class="flex justify-between items-center mb-6">
                            <div>
                                <h2 class="text-2xl font-semibold">Welcome, <span id="user-name">User</span>!</h2>
                                <p class="text-gray-600" id="user-email">user@example.com</p>
                            </div>
                            <button id="logout-btn" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition duration-300">
                                Logout
                            </button>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                            <div class="bg-blue-50 p-4 rounded-lg text-center">
                                <i class="fas fa-shopping-bag text-2xl text-blue-600 mb-2"></i>
                                <h3 class="font-semibold">Orders</h3>
                                <p class="text-2xl font-bold">0</p>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg text-center">
                                <i class="fas fa-heart text-2xl text-green-600 mb-2"></i>
                                <h3 class="font-semibold">Wishlist</h3>
                                <p class="text-2xl font-bold">0</p>
                            </div>
                            <div class="bg-purple-50 p-4 rounded-lg text-center">
                                <i class="fas fa-tag text-2xl text-purple-600 mb-2"></i>
                                <h3 class="font-semibold">Coupons</h3>
                                <p class="text-2xl font-bold">0</p>
                            </div>
                        </div>

                        <!-- Recent Orders -->
                        <div class="mb-8">
                            <h3 class="text-xl font-semibold mb-4">Recent Orders</h3>
                            <div class="bg-gray-50 p-6 rounded-lg text-center">
                                <i class="fas fa-shopping-cart text-4xl text-gray-300 mb-4"></i>
                                <p class="text-gray-600">No orders yet</p>
                                <a href="products.php" class="inline-block mt-4 bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition duration-300">
                                    Start Shopping
                                </a>
                            </div>
                        </div>

                        <!-- Account Details -->
                        <div>
                            <h3 class="text-xl font-semibold mb-4">Account Details</h3>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                                    <span>Personal Information</span>
                                    <button class="text-blue-600 hover:text-blue-700">Edit</button>
                                </div>
                                <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                                    <span>Shipping Address</span>
                                    <button class="text-blue-600 hover:text-blue-700">Manage</button>
                                </div>
                                <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                                    <span>Payment Methods</span>
                                    <button class="text-blue-600 hover:text-blue-700">Add</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-2xl font-bold mb-4">ManWalks</h3>
                    <p class="text-gray-400">Premium men's footwear for every occasion.</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Shop</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="products.php" class="hover:text-white">All Products</a></li>
                        <li><a href="#" class="hover:text-white">New Arrivals</a></li>
                        <li><a href="#" class="hover:text-white">Best Sellers</a></li>
                        <li><a href="#" class="hover:text-white">Sale</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Support</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white">Contact Us</a></li>
                        <li><a href="#" class="hover:text-white">Shipping Info</a></li>
                        <li><a href="#" class="hover:text-white">Returns</a></li>
                        <li><a href="#" class="hover:text-white">Size Guide</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Newsletter</h4>
                    <p class="text-gray-400 mb-4">Subscribe for updates and exclusive offers.</p>
                    <div class="flex">
                        <input type="email" placeholder="Your email" class="px-4 py-2 rounded-l-lg text-gray-900 w-full">
                        <button class="bg-blue-600 px-4 py-2 rounded-r-lg hover:bg-blue-700">Subscribe</button>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2025 ManWalks Footwear. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="./js/main.js"></script>
    <script src="./js/auth.js"></script>
</body>
</html>