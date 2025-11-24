<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation | ManWalks Footwear</title>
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
            </div>
        </nav>
    </header>

    <!-- Order Confirmation Section -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-2xl mx-auto text-center">
                <div class="bg-white rounded-lg shadow-sm p-8">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-check text-green-600 text-2xl"></i>
                    </div>
                    
                    <h1 class="text-3xl font-bold mb-4">Order Confirmed!</h1>
                    <p class="text-gray-600 mb-6">Thank you for your purchase. Your order has been successfully placed.</p>
                    
                    <div class="bg-gray-50 rounded-lg p-6 mb-6">
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-gray-600">Order Number</span>
                            <span class="font-semibold" id="order-number">#000000</span>
                        </div>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-gray-600">Order Date</span>
                            <span class="font-semibold" id="order-date">Loading...</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Total Amount</span>
                            <span class="font-semibold text-lg" id="order-total">$0.00</span>
                        </div>
                    </div>
                    
                    <p class="text-gray-600 mb-8">
                        A confirmation email has been sent to your email address. 
                        You will receive tracking information once your order ships.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="products.php" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-300">
                            Continue Shopping
                        </a>
                        <a href="home.php" class="bg-gray-200 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-300 transition duration-300">
                            Back to Home
                        </a>
                    </div>
                </div>
                
                <!-- Order Details -->
                <div id="order-details" class="bg-white rounded-lg shadow-sm p-6 mt-8 text-left hidden">
                    <h3 class="text-xl font-semibold mb-4">Order Details</h3>
                    <div id="order-items">
                        <!-- Order items will be populated by JavaScript -->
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
    <script>
        // Order confirmation functionality
        document.addEventListener('DOMContentLoaded', function() {
            if (window.location.pathname.includes('order-confirmation.html')) {
                loadOrderConfirmation();
            }
        });

        function loadOrderConfirmation() {
            const order = JSON.parse(localStorage.getItem('currentOrder'));
            const orderDetails = document.getElementById('order-details');
            
            if (order) {
                // Update order summary
                document.getElementById('order-number').textContent = `#${order.id}`;
                document.getElementById('order-date').textContent = new Date(order.date).toLocaleDateString();
                document.getElementById('order-total').textContent = order.total;
                
                // Show order details
                if (orderDetails) {
                    orderDetails.classList.remove('hidden');
                    const orderItems = document.getElementById('order-items');
                    
                    orderItems.innerHTML = order.items.map(item => `
                        <div class="flex items-center justify-between py-4 border-b border-gray-200">
                            <div class="flex items-center">
                                <img src="${item.image}" alt="${item.name}" class="w-16 h-16 object-cover rounded">
                                <div class="ml-4">
                                    <h4 class="font-semibold">${item.name}</h4>
                                    <p class="text-gray-600 text-sm">Size: ${item.selectedSize} | Qty: ${item.quantity}</p>
                                </div>
                            </div>
                            <span class="font-semibold">$${(item.price * item.quantity).toFixed(2)}</span>
                        </div>
                    `).join('');
                }
            } else {
                // No order found, redirect to home
                window.location.href = 'home.php';
            }
        }
    </script>
</body>
</html>