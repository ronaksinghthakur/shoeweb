<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ManWalks | Premium Men's Footwear</title>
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
    <!-- <img src="./assets/Walking-shoes-hero.webp"> -->

    <!-- Hero Section -->
    <section class=" relative text-white h-[450px]">
        <div class="flex mx-auto px-20 py-20">
            <div class="max-w-2xl">
                <h1 class="text-5xl font-bold mb-6 text-blue-500">Step Into Style</h1>
                <p class="text-xl mb-8 my-5 text-gray-600">Discover our premium collection of men's footwear designed for comfort and sophistication.</p>
                <a href="products.php" class="bg-white text-gray-900 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition duration-300">
                    Shop Collection
                </a>
            </div>
            <div class="w-100 mt-0"><img src="./assets/chelsa1.png" alt=""></div>
        </div>
    </section>

    <!-- Featured Categories -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">Shop By Category</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="group relative overflow-hidden rounded-lg shadow-lg">
                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Sneakers" class="w-full h-64 object-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
                        <h3 class="text-2xl font-bold text-white">Sneakers</h3>
                    </div>
                </div>
                <div class="group relative overflow-hidden rounded-lg shadow-lg">
                    <img src="https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1998&q=80" alt="Dress Shoes" class="w-full h-64 object-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
                        <h3 class="text-2xl font-bold text-white">Dress Shoes</h3>
                    </div>
                </div>
                <div class="group relative overflow-hidden rounded-lg shadow-lg">
                    <img src="https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2050&q=80" alt="Boots" class="w-full h-64 object-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
                        <h3 class="text-2xl font-bold text-white">Boots</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">Featured Products</h2>
            <div class="container mx-auto px-4">
                        <p class="text-center text-gray-600 mb-12">Discover our premium collection</p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">

                            <!-- Product Card 1 -->
                            <div class="product-card bg-white rounded-lg shadow-md overflow-hidden">
                                <div class="image-container relative">
                                    <img src="./assets/leather.png"
                                        alt="Wireless Headphones" class="w-full h-64 object-cover">
                                    <div class="quick-view-btn">
                                        <button
                                            class="quick-view bg-gray-900 text-white w-2/5 my-3 mx-3 py-2 rounded-md font-medium hover:bg-gray-700 transition-colors">
                                            Quick Preview
                                        </button>
                                    </div>
                                </div>
                                <div class="p-4">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="font-bold text-lg text-gray-800">Premium Wireless Headphones</h3>
                                        <span class="text-green-600 font-bold">$129.99</span>
                                    </div>
                                    <div class="flex items-center mb-3">
                                        <div class="flex text-yellow-400">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star-half-alt"></i>
                                        </div>
                                        <span class="text-gray-500 text-sm ml-2">(4.5)</span>
                                    </div>
                                    <p class="text-gray-600 text-sm mb-4">Noise-cancelling wireless headphones with
                                        premium sound quality and 30-hour battery life.</p>
                                    <button
                                        class="add-to-cart w-full bg-blue-600 text-white py-2 rounded-md font-medium hover:bg-blue-700 transition-colors flex items-center justify-center">
                                        <i class="fas fa-shopping-cart mr-2"></i>
                                        Add to Cart
                                    </button>
                                </div>
                            </div>

                            <!-- Product Card 2 -->
                            <div class="product-card bg-white rounded-lg shadow-md overflow-hidden">
                                <div class="image-container relative">
                                    <img src="./assets/formal.png"
                                        alt="Smart Watch" class="w-full h-64 object-cover">
                                    <div class="quick-view-btn">
                                        <button
                                            class="quick-view bg-gray-900 text-white w-2/5 my-3 mx-3 py-2 rounded-md font-medium hover:bg-gray-700 transition-colors">
                                            Quick Preview
                                        </button>
                                    </div>
                                </div>
                                <div class="p-4">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="font-bold text-lg text-gray-800">Smart Fitness Watch</h3>
                                        <span class="text-green-600 font-bold">$199.99</span>
                                    </div>
                                    <div class="flex items-center mb-3">
                                        <div class="flex text-yellow-400">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </div>
                                        <span class="text-gray-500 text-sm ml-2">(4.0)</span>
                                    </div>
                                    <p class="text-gray-600 text-sm mb-4">Track your fitness, receive notifications, and
                                        monitor your health with this advanced smartwatch.</p>
                                    <button
                                        class="add-to-cart w-full bg-blue-600 text-white py-2 rounded-md font-medium hover:bg-blue-700 transition-colors flex items-center justify-center">
                                        <i class="fas fa-shopping-cart mr-2"></i>
                                        Add to Cart
                                    </button>
                                </div>
                            </div>

                            <!-- Product Card 3 -->
                            <div class="product-card bg-white rounded-lg shadow-md overflow-hidden">
                                <div class="image-container relative">
                                    <img src="./assets/chelsa.jpg"
                                        alt="Wireless Speaker" class="w-full h-64 object-cover">
                                    <div class="quick-view-btn">
                                        <button
                                            class="quick-view bg-gray-900 text-white w-2/5 my-3 mx-3 py-2 rounded-md font-medium hover:bg-gray-700 transition-colors">
                                            Quick Preview
                                        </button>
                                    </div>
                                </div>
                                <div class="p-4">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="font-bold text-lg text-gray-800">Portable Bluetooth Speaker</h3>
                                        <span class="text-green-600 font-bold">$79.99</span>
                                    </div>
                                    <div class="flex items-center mb-3">
                                        <div class="flex text-yellow-400">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </div>
                                        <span class="text-gray-500 text-sm ml-2">(5.0)</span>
                                    </div>
                                    <p class="text-gray-600 text-sm mb-4">Waterproof portable speaker with 360° sound
                                        and 12-hour battery life. Perfect for outdoor adventures.</p>
                                    <button
                                        class="add-to-cart w-full bg-blue-600 text-white py-2 rounded-md font-medium hover:bg-blue-700 transition-colors flex items-center justify-center">
                                        <i class="fas fa-shopping-cart mr-2"></i>
                                        Add to Cart
                                    </button>
                                </div>
                            </div>

                            <!-- Product Card 4 -->
                            <div class="product-card bg-white rounded-lg shadow-md overflow-hidden">
                                <div class="image-container relative">
                                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80"
                                        alt="Running Shoes" class="w-full h-64 object-cover">
                                    <div class="quick-view-btn">
                                        <button
                                            class="quick-view bg-gray-900 text-white w-2/5 my-3 mx-3 py-2 rounded-md font-medium hover:bg-gray-700 transition-colors">
                                            Quick Preview
                                        </button>
                                    </div>
                                </div>
                                <div class="p-4">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="font-bold text-lg text-gray-800">Performance Running Shoes</h3>
                                        <span class="text-green-600 font-bold">$89.99</span>
                                    </div>
                                    <div class="flex items-center mb-3">
                                        <div class="flex text-yellow-400">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star-half-alt"></i>
                                        </div>
                                        <span class="text-gray-500 text-sm ml-2">(4.5)</span>
                                    </div>
                                    <p class="text-gray-600 text-sm mb-4">Lightweight running shoes with advanced
                                        cushioning technology for maximum comfort and performance.</p>
                                    <button
                                        class="add-to-cart w-full bg-blue-600 text-white py-2 rounded-md font-medium hover:bg-blue-700 transition-colors flex items-center justify-center">
                                        <i class="fas fa-shopping-cart mr-2"></i>
                                        Add to Cart
                                    </button>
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
</body>
</html>