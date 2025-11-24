<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Detail | ManWalks Footwear</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="./css/style.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Header (same as index.html) -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <nav class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <a href="index.html" class="text-2xl font-bold text-gray-800">ManWalks</a>
                
                <div class="hidden md:flex space-x-8">
                    <a href="index.html" class="text-gray-600 hover:text-gray-900 font-medium">Home</a>
                    <a href="products.html" class="text-gray-600 hover:text-gray-900 font-medium">Collection</a>
                    <a href="#" class="text-gray-600 hover:text-gray-900 font-medium">New Arrivals</a>
                    <a href="#" class="text-gray-600 hover:text-gray-900 font-medium">Sale</a>
                </div>

                <div class="flex items-center space-x-4">
                    <button id="search-btn" class="text-gray-600 hover:text-gray-900">
                        <i class="fas fa-search"></i>
                    </button>
                    <a href="account.html" class="text-gray-600 hover:text-gray-900">
                        <i class="fas fa-user"></i>
                    </a>
                    <a href="cart.html" class="text-gray-600 hover:text-gray-900 relative">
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
                <a href="index.html" class="block text-gray-600 hover:text-gray-900">Home</a>
                <a href="products.html" class="block text-gray-600 hover:text-gray-900">Collection</a>
                <a href="#" class="block text-gray-600 hover:text-gray-900">New Arrivals</a>
                <a href="#" class="block text-gray-600 hover:text-gray-900">Sale</a>
            </div>

            <!-- Search Bar -->
            <div id="search-bar" class="hidden mt-4">
                <input type="text" placeholder="Search for shoes..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </nav>
    </header>

    <!-- Product Detail Section -->
    <section class="py-8">
        <div class="container mx-auto px-4">
            <div id="product-detail" class="bg-white rounded-lg shadow-sm p-6">
                <!-- Product content will be loaded by JavaScript -->
            </div>
        </div>
    </section>

    <!-- Related Products -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">You Might Also Like</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8" id="related-products">
                <!-- Related products will be populated by JavaScript -->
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
                        <li><a href="products.html" class="hover:text-white">All Products</a></li>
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
    <script>
        // Product detail functionality
        document.addEventListener('DOMContentLoaded', function() {
            if (window.location.pathname.includes('product-detail.html')) {
                loadProductDetail();
            }
        });

        function loadProductDetail() {
            const params = new URLSearchParams(window.location.search);
            const productId = params.get('id');
            const product = products.find(p => p.id == productId);
            
            const productDetail = document.getElementById('product-detail');
            const relatedProducts = document.getElementById('related-products');
            
            if (product && productDetail) {
                productDetail.innerHTML = `
                    <div class="flex flex-col md:flex-row gap-8">
                        <div class="md:w-1/2">
                            <img src="${product.image}" alt="${product.name}" class="w-full rounded-lg">
                        </div>
                        <div class="md:w-1/2">
                            <h1 class="text-3xl font-bold mb-4">${product.name}</h1>
                            <p class="text-2xl font-bold text-blue-600 mb-6">$${product.price}</p>
                            <p class="text-gray-600 mb-6">${product.description}</p>
                            
                            <div class="mb-6">
                                <h3 class="font-semibold mb-3">Size</h3>
                                <div class="grid grid-cols-4 gap-2">
                                    ${product.sizes.map(size => `
                                        <button class="size-option border border-gray-300 py-2 rounded hover:bg-gray-100" data-size="${size}">${size}</button>
                                    `).join('')}
                                </div>
                            </div>
                            
                            <div class="flex items-center mb-6">
                                <button class="quantity-btn decrease-quantity w-10 h-10 bg-gray-200 rounded-lg">-</button>
                                <span class="quantity mx-4 font-semibold text-xl">1</span>
                                <button class="quantity-btn increase-quantity w-10 h-10 bg-gray-200 rounded-lg">+</button>
                            </div>
                            
                            <button class="add-to-cart w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition duration-300 mb-4" 
                                    data-product-id="${product.id}">
                                Add to Cart
                            </button>
                            
                            <div class="border-t border-gray-200 pt-6">
                                <h3 class="font-semibold mb-2">Product Details</h3>
                                <ul class="text-gray-600 space-y-2">
                                    <li>• Premium quality materials</li>
                                    <li>• Comfortable insole</li>
                                    <li>• Durable outsole</li>
                                    <li>• Available in multiple sizes</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                `;
                
                // Setup event listeners for the product detail page
                setupProductDetailEvents(product);
            }
            
            // Load related products
            if (relatedProducts) {
                const related = products.filter(p => p.id != productId).slice(0, 4);
                relatedProducts.innerHTML = related.map(product => `
                    <div class="product-card bg-white rounded-lg shadow-sm overflow-hidden">
                        <a href="product-detail.html?id=${product.id}">
                            <img src="${product.image}" alt="${product.name}" class="w-full h-64 object-cover">
                        </a>
                        <div class="p-4">
                            <h3 class="font-semibold text-lg mb-2">${product.name}</h3>
                            <p class="text-gray-600 text-sm mb-3">${product.description}</p>
                            <div class="flex justify-between items-center">
                                <span class="text-xl font-bold">$${product.price}</span>
                                <button class="add-to-cart bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-300" 
                                        data-product-id="${product.id}">
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                `).join('');
                
                setupAddToCartButtons();
            }
        }

        function setupProductDetailEvents(product) {
            let selectedSize = product.sizes[0];
            let quantity = 1;
            
            // Size selection
            document.querySelectorAll('.size-option').forEach(button => {
                button.addEventListener('click', function() {
                    document.querySelectorAll('.size-option').forEach(btn => {
                        btn.classList.remove('bg-blue-600', 'text-white');
                        btn.classList.add('border-gray-300', 'hover:bg-gray-100');
                    });
                    
                    this.classList.remove('border-gray-300', 'hover:bg-gray-100');
                    this.classList.add('bg-blue-600', 'text-white');
                    
                    selectedSize = parseInt(this.getAttribute('data-size'));
                });
                
                // Select first size by default
                if (button.getAttribute('data-size') == product.sizes[0]) {
                    button.click();
                }
            });
            
            // Quantity buttons
            document.querySelector('.increase-quantity').addEventListener('click', function() {
                quantity += 1;
                document.querySelector('.quantity').textContent = quantity;
            });
            
            document.querySelector('.decrease-quantity').addEventListener('click', function() {
                quantity = Math.max(1, quantity - 1);
                document.querySelector('.quantity').textContent = quantity;
            });
            
            // Add to cart with selected size and quantity
            document.querySelector('.add-to-cart').addEventListener('click', function() {
                let cart = JSON.parse(localStorage.getItem('cart')) || [];
                const existingItem = cart.find(item => item.id == product.id && item.selectedSize == selectedSize);
                
                if (existingItem) {
                    existingItem.quantity += quantity;
                } else {
                    cart.push({
                        ...product,
                        quantity: quantity,
                        selectedSize: selectedSize
                    });
                }
                
                localStorage.setItem('cart', JSON.stringify(cart));
                updateCartCount();
                
                // Show success message
                const notification = document.createElement('div');
                notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 fade-in';
                notification.textContent = 'Product added to cart!';
                
                document.body.appendChild(notification);
                
                setTimeout(() => {
                    notification.remove();
                }, 3000);
            });
        }
    </script>
</body>
</html>