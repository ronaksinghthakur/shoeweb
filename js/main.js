// Main JavaScript file for common functionality
document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // Search bar toggle
    const searchBtn = document.getElementById('search-btn');
    const searchBar = document.getElementById('search-bar');
    
    if (searchBtn && searchBar) {
        searchBtn.addEventListener('click', function() {
            searchBar.classList.toggle('hidden');
        });
    }

    // Cart count update
    updateCartCount();

    // Load products on products page
    if (window.location.pathname.includes('products.html') || 
        window.location.pathname === '/') {
        loadProducts();
    }

    // Filter functionality
    setupFilters();

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Add to cart functionality
    setupAddToCartButtons();
});

// Product data
const products = [
    {
        id: 1,
        name: "Classic White Sneakers",
        price: 89.99,
        category: "sneakers",
        image: "https://images.unsplash.com/photo-1549298916-b41d501d3772?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2012&q=80",
        description: "Comfortable and stylish white sneakers for everyday wear.",
        sizes: [7, 8, 9, 10, 11, 12]
    },
    {
        id: 2,
        name: "Leather Dress Shoes",
        price: 129.99,
        category: "dress",
        image: "https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1998&q=80",
        description: "Elegant leather dress shoes for formal occasions.",
        sizes: [8, 9, 10, 11, 12]
    },
    {
        id: 3,
        name: "Comfortable Loafers",
        price: 79.99,
        category: "dress",
        image: "https://images.unsplash.com/photo-1560769684-55015cee73a8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80",
        description: "Casual yet sophisticated loafers for any occasion.",
        sizes: [7, 8, 9, 10, 11]
    },
    {
        id: 4,
        name: "Running Sneakers",
        price: 109.99,
        category: "sneakers",
        image: "https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2050&q=80",
        description: "High-performance running shoes with maximum comfort.",
        sizes: [8, 9, 10, 11, 12, 13]
    },
    {
        id: 5,
        name: "Leather Boots",
        price: 149.99,
        category: "boots",
        image: "https://images.unsplash.com/photo-1542280756-74b2f55e73ab?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80",
        description: "Durable leather boots for outdoor adventures.",
        sizes: [8, 9, 10, 11]
    },
    {
        id: 6,
        name: "Casual Slip-ons",
        price: 69.99,
        category: "sneakers",
        image: "https://images.unsplash.com/photo-1560343090-f0409e92791a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2064&q=80",
        description: "Easy-to-wear slip-ons for casual outings.",
        sizes: [7, 8, 9, 10, 11]
    },
    {
        id: 7,
        name: "Formal Oxfords",
        price: 159.99,
        category: "dress",
        image: "https://images.unsplash.com/photo-1595341888016-a392ef81b7de?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2079&q=80",
        description: "Classic Oxford shoes for business and formal events.",
        sizes: [8, 9, 10, 11, 12]
    },
    {
        id: 8,
        name: "Hiking Boots",
        price: 179.99,
        category: "boots",
        image: "https://images.unsplash.com/photo-1551107696-a4b0c5a0d9a2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2012&q=80",
        description: "Rugged hiking boots with excellent grip and support.",
        sizes: [8, 9, 10, 11, 12, 13]
    }
];

// Load and display products
function loadProducts(containerSelector = '.grid', limit = 8) {
    const container = document.querySelector(containerSelector);
    if (!container) return;

    const productsToShow = products.slice(0, limit);
    
    container.innerHTML = productsToShow.map(product => `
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

    // Re-attach event listeners to new buttons
    setupAddToCartButtons();
}

// Setup filter functionality
function setupFilters() {
    const priceRange = document.querySelector('.price-range');
    const priceValue = document.getElementById('price-value');
    
    if (priceRange && priceValue) {
        priceRange.addEventListener('input', function() {
            priceValue.textContent = `$${this.value}`;
        });
    }

    const applyFiltersBtn = document.getElementById('apply-filters');
    if (applyFiltersBtn) {
        applyFiltersBtn.addEventListener('click', applyFilters);
    }
}

// Apply product filters
function applyFilters() {
    const selectedCategories = Array.from(document.querySelectorAll('.category-filter:checked'))
        .map(checkbox => checkbox.value);
    
    const maxPrice = document.querySelector('.price-range').value;
    const productsGrid = document.getElementById('products-grid');
    
    if (!productsGrid) return;

    const filteredProducts = products.filter(product => {
        const categoryMatch = selectedCategories.includes(product.category);
        const priceMatch = product.price <= maxPrice;
        return categoryMatch && priceMatch;
    });

    productsGrid.innerHTML = filteredProducts.map(product => `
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

// Setup add to cart buttons
function setupAddToCartButtons() {
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            addToCart(productId);
        });
    });
}

// Add product to cart
function addToCart(productId) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const product = products.find(p => p.id == productId);
    
    if (product) {
        const existingItem = cart.find(item => item.id == productId);
        
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            cart.push({
                ...product,
                quantity: 1,
                selectedSize: product.sizes[0] // Default to first available size
            });
        }
        
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartCount();
        
        // Show success message
        showNotification('Product added to cart!');
    }
}

// Update cart count in header
function updateCartCount() {
    const cartCount = document.getElementById('cart-count');
    if (cartCount) {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        cartCount.textContent = totalItems;
    }
}

// Show notification
function showNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 fade-in';
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Utility function to get URL parameters
function getUrlParams() {
    const params = new URLSearchParams(window.location.search);
    const result = {};
    for (const [key, value] of params) {
        result[key] = value;
    }
    return result;
}