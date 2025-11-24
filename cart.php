<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart | ManWalks Footwear</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="./css/style.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <nav class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <a href="index.html" class="text-2xl font-bold text-gray-800">ManWalks</a>
                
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

    <!-- Cart Section -->
    <section class="py-8">
        <div class="container mx-auto px-4">
            <h1 class="text-3xl font-bold mb-8">Shopping Cart</h1>
            
            <!-- Empty Cart Message -->
            <div id="empty-cart" class="hidden text-center py-12">
                <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
                <h2 class="text-2xl font-semibold mb-4">Your cart is empty</h2>
                <p class="text-gray-600 mb-6">Browse our collection and add some items to your cart.</p>
                <a href="products.html" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-300">
                    Start Shopping
                </a>
            </div>

            <!-- Cart Content -->
            <div id="cart-content" class="hidden">
                <div class="flex flex-col lg:flex-row gap-8">
                    <!-- Cart Items -->
                    <div class="lg:w-2/3">
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <div id="cart-items">
                                <!-- Cart items will be populated by JavaScript -->
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="lg:w-1/3">
                        <div class="bg-white rounded-lg shadow-sm p-6 sticky top-24">
                            <h3 class="text-xl font-semibold mb-4">Order Summary</h3>
                            
                            <div class="space-y-3 mb-6">
                                <div class="flex justify-between">
                                    <span>Subtotal</span>
                                    <span id="cart-subtotal">$0.00</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Shipping</span>
                                    <span id="cart-shipping">$0.00</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Tax</span>
                                    <span id="cart-tax">$0.00</span>
                                </div>
                                <div class="border-t pt-3 flex justify-between text-lg font-semibold">
                                    <span>Total</span>
                                    <span id="cart-total">$0.00</span>
                                </div>
                            </div>

                            <button id="checkout-btn" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition duration-300 mb-4">
                                Proceed to Checkout
                            </button>
                            
                            <a href="products.html" id="continue-shopping" class="w-full bg-gray-200 text-gray-800 py-3 rounded-lg hover:bg-gray-300 transition duration-300 text-center block">
                                Continue Shopping
                            </a>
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
    <script src="./js/cart.js"></script>
</body>
</html>