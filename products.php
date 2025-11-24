<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | ManWalks Footwear</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="./css/style.css" rel="stylesheet">
</head>

<body class="bg-gray-50">
    <!-- Header (same as index.html) -->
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
                        <span id="cart-count"
                            class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">0</span>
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
                <input type="text" placeholder="Search for shoes..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </nav>
    </header>

    <!-- Products Section -->
    <section class="py-8">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row gap-8">
                <!-- Filters Sidebar -->
                <div class="md:w-1/4 bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="text-lg font-semibold mb-4">Filters</h3>

                    <!-- Category Filter -->
                    <div class="mb-6">
                        <h4 class="font-medium mb-3">Category</h4>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" class="category-filter" value="sneakers" checked>
                                <span class="ml-2">Sneakers</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="category-filter" value="dress" checked>
                                <span class="ml-2">Dress Shoes</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="category-filter" value="boots" checked>
                                <span class="ml-2">Boots</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="category-filter" value="sandals" checked>
                                <span class="ml-2">Sandals</span>
                            </label>
                        </div>
                    </div>

                    <!-- Price Filter -->
                    <div class="mb-6">
                        <h4 class="font-medium mb-3">Price Range</h4>
                        <input type="range" min="0" max="500" value="500" class="w-full price-range">
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>$0</span>
                            <span id="price-value">$500</span>
                        </div>
                    </div>

                    <!-- Size Filter -->
                    <div class="mb-6">
                        <h4 class="font-medium mb-3">Size</h4>
                        <div class="grid grid-cols-4 gap-2">
                            <button class="size-btn border border-gray-300 py-2 rounded hover:bg-gray-100">7</button>
                            <button class="size-btn border border-gray-300 py-2 rounded hover:bg-gray-100">8</button>
                            <button class="size-btn border border-gray-300 py-2 rounded hover:bg-gray-100">9</button>
                            <button class="size-btn border border-gray-300 py-2 rounded hover:bg-gray-100">10</button>
                            <button class="size-btn border border-gray-300 py-2 rounded hover:bg-gray-100">11</button>
                            <button class="size-btn border border-gray-300 py-2 rounded hover:bg-gray-100">12</button>
                        </div>
                    </div>

                    <button id="apply-filters" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                        Apply Filters
                    </button>
                </div>

                <!-- Products Grid -->
                <div class="md:w-3/4">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">All Products</h2>
                        <select class="border border-gray-300 rounded-lg px-4 py-2">
                            <option>Sort by: Featured</option>
                            <option>Price: Low to High</option>
                            <option>Price: High to Low</option>
                            <option>Newest First</option>
                        </select>
                    </div>

                    <div class="container mx-auto px-4">
                        <h1 class="text-3xl font-bold text-center text-gray-800 mb-2">Featured Products</h1>
                        <p class="text-center text-gray-600 mb-12">Discover our premium collection</p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">

                            <!-- Product Card 1 -->
                            <div class="product-card bg-white rounded-lg shadow-md overflow-hidden">
                                <div class="image-container relative">
                                    <img src="./assets/leather.png"
                                        alt="Wireless Headphones" class="w-full h-64 object-cover">
                                    <div class="quick-view-btn">
                                        <button
                                            class="quick-view bg-gray-900 text-white w-4/5 mx-auto py-2 rounded-md font-medium hover:bg-gray-700 transition-colors">
                                            Quick Preview
                                        </button>
                                    </div>
                                </div>
                                <div class="p-4">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="font-bold text-lg text-gray-800">Premium Leather Shoes</h3>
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
                                            class="quick-view bg-gray-900 text-white w-4/5 mx-auto py-2 rounded-md font-medium hover:bg-gray-700 transition-colors">
                                            Quick Preview
                                        </button>
                                    </div>
                                </div>
                                <div class="p-4">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="font-bold text-lg text-gray-800">Smart Casual Shoes</h3>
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
                                            class="quick-view bg-gray-900 text-white w-4/5 mx-auto py-2 rounded-md font-medium hover:bg-gray-700 transition-colors">
                                            Quick Preview
                                        </button>
                                    </div>
                                </div>
                                <div class="p-4">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="font-bold text-lg text-gray-800">Chelsa Boots</h3>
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
                                            class="quick-view bg-gray-900 text-white w-4/5 mx-auto py-2 rounded-md font-medium hover:bg-gray-700 transition-colors">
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

                    <!-- Preview Modal -->
                    <div id="previewModal"
                        class="preview-modal fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50 hidden">
                        <div class="bg-white rounded-lg max-w-4xl w-11/12 mx-auto overflow-hidden">
                            <div class="flex justify-between items-center p-4 border-b">
                                <h3 class="text-xl font-bold text-gray-800">Product Preview</h3>
                                <button id="closePreview" class="text-gray-500 hover:text-gray-700">
                                    <i class="fas fa-times text-2xl"></i>
                                </button>
                            </div>
                            <div class="p-6">
                                <div class="flex flex-col md:flex-row gap-6">
                                    <div class="md:w-1/2">
                                        <img id="previewImage" src="" alt="Product Preview" class="w-full rounded-lg">
                                    </div>
                                    <div class="md:w-1/2">
                                        <h2 id="previewTitle" class="text-2xl font-bold text-gray-800 mb-2"></h2>
                                        <div class="flex items-center mb-4">
                                            <div id="previewRating" class="flex text-yellow-400 mr-2"></div>
                                            <span id="previewRatingText" class="text-gray-500"></span>
                                        </div>
                                        <p id="previewPrice" class="text-2xl font-bold text-green-600 mb-4"></p>
                                        <p id="previewDescription" class="text-gray-600 mb-6"></p>
                                        <div class="flex space-x-4">
                                            <button
                                                class="add-to-cart-modal bg-blue-600 text-white py-3 px-6 rounded-md font-medium hover:bg-blue-700 transition-colors flex items-center">
                                                <i class="fas fa-shopping-cart mr-2"></i>
                                                Add to Cart
                                            </button>
                                            <button
                                                class="bg-gray-200 text-gray-800 py-3 px-6 rounded-md font-medium hover:bg-gray-300 transition-colors">
                                                <i class="far fa-heart mr-2"></i>
                                                Wishlist
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div class="flex justify-center mt-12">
                        <nav class="flex space-x-2">
                            <button class="px-3 py-2 rounded-lg bg-gray-200 text-gray-600">&laquo;</button>
                            <button class="px-3 py-2 rounded-lg bg-blue-600 text-white">1</button>
                            <button class="px-3 py-2 rounded-lg bg-gray-200 text-gray-600 hover:bg-gray-300">2</button>
                            <button class="px-3 py-2 rounded-lg bg-gray-200 text-gray-600 hover:bg-gray-300">3</button>
                            <button class="px-3 py-2 rounded-lg bg-gray-200 text-gray-600">&raquo;</button>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer (same as index.html) -->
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
                        <input type="email" placeholder="Your email"
                            class="px-4 py-2 rounded-l-lg text-gray-900 w-full">
                        <button class="bg-blue-600 px-4 py-2 rounded-r-lg hover:bg-blue-700">Subscribe</button>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2025 ManWalks Footwear. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="./js/main.js">
        // Quick preview functionality
        document.querySelectorAll('.quick-view').forEach(button => {
            button.addEventListener('click', function() {
                const card = this.closest('.product-card');
                const imageSrc = card.querySelector('img').src;
                const title = card.querySelector('h3').textContent;
                const price = card.querySelector('span.text-green-600').textContent;
                const rating = card.querySelector('.flex.text-yellow-400').innerHTML;
                const ratingText = card.querySelector('.text-gray-500.text-sm.ml-2').textContent;
                const description = card.querySelector('p.text-gray-600.text-sm').textContent;
                
                document.getElementById('previewImage').src = imageSrc;
                document.getElementById('previewTitle').textContent = title;
                document.getElementById('previewPrice').textContent = price;
                document.getElementById('previewRating').innerHTML = rating;
                document.getElementById('previewRatingText').textContent = ratingText;
                document.getElementById('previewDescription').textContent = description;
                
                document.getElementById('previewModal').classList.remove('hidden');
            });
        });
        
        // Close preview modal
        document.getElementById('closePreview').addEventListener('click', function() {
            document.getElementById('previewModal').classList.add('hidden');
        });
        
        // Add to cart functionality
        document.querySelectorAll('.add-to-cart, .add-to-cart-modal').forEach(button => {
            button.addEventListener('click', function() {
                const card = this.closest('.product-card') || document.getElementById('previewModal');
                const title = card.querySelector('h3').textContent;
                
                // Create a temporary notification
                const notification = document.createElement('div');
                notification.className = 'fixed top-4 right-4 bg-green-500 text-white py-3 px-6 rounded-lg shadow-lg z-50';
                notification.textContent = `Added ${title} to cart!`;
                document.body.appendChild(notification);
                
                // Remove notification after 3 seconds
                setTimeout(() => {
                    notification.remove();
                }, 3000);
                
                // Close modal if adding from modal
                if (this.classList.contains('add-to-cart-modal')) {
                    document.getElementById('previewModal').classList.add('hidden');
                }
            });
        });
    </script>
</body>

</html>