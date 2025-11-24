// Authentication functionality
document.addEventListener('DOMContentLoaded', function() {
    if (window.location.pathname.includes('account.html')) {
        setupAuthForms();
        checkAuthStatus();
    }
});

// Setup authentication forms
function setupAuthForms() {
    const loginForm = document.getElementById('login-form');
    const signupForm = document.getElementById('signup-form');
    const showSignup = document.getElementById('show-signup');
    const showLogin = document.getElementById('show-login');
    
    if (showSignup && showLogin) {
        showSignup.addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('login-section').classList.add('hidden');
            document.getElementById('signup-section').classList.remove('hidden');
        });
        
        showLogin.addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('signup-section').classList.add('hidden');
            document.getElementById('login-section').classList.remove('hidden');
        });
    }
    
    if (loginForm) {
        loginForm.addEventListener('submit', handleLogin);
    }
    
    if (signupForm) {
        signupForm.addEventListener('submit', handleSignup);
    }
}

// Handle login
function handleLogin(e) {
    e.preventDefault();
    const email = document.getElementById('login-email').value;
    const password = document.getElementById('login-password').value;
    
    // Simple validation
    if (!email || !password) {
        showAuthError('Please fill in all fields');
        return;
    }
    
    // Simulate API call
    simulateAuthRequest('login', { email, password })
        .then(user => {
            localStorage.setItem('currentUser', JSON.stringify(user));
            showAuthSuccess('Login successful!');
            setTimeout(() => {
                window.location.href = 'index.html';
            }, 1500);
        })
        .catch(error => {
            showAuthError(error.message);
        });
}

// Handle signup
function handleSignup(e) {
    e.preventDefault();
    const name = document.getElementById('signup-name').value;
    const email = document.getElementById('signup-email').value;
    const password = document.getElementById('signup-password').value;
    const confirmPassword = document.getElementById('signup-confirm-password').value;
    
    // Validation
    if (!name || !email || !password || !confirmPassword) {
        showAuthError('Please fill in all fields');
        return;
    }
    
    if (password !== confirmPassword) {
        showAuthError('Passwords do not match');
        return;
    }
    
    if (password.length < 6) {
        showAuthError('Password must be at least 6 characters long');
        return;
    }
    
    // Simulate API call
    simulateAuthRequest('signup', { name, email, password })
        .then(user => {
            localStorage.setItem('currentUser', JSON.stringify(user));
            showAuthSuccess('Account created successfully!');
            setTimeout(() => {
                window.location.href = 'index.html';
            }, 1500);
        })
        .catch(error => {
            showAuthError(error.message);
        });
}

// Simulate authentication request
function simulateAuthRequest(action, data) {
    return new Promise((resolve, reject) => {
        setTimeout(() => {
            // Mock responses
            if (action === 'login') {
                if (data.email === 'demo@stride.com' && data.password === 'password') {
                    resolve({
                        id: 1,
                        name: 'Demo User',
                        email: data.email
                    });
                } else {
                    reject(new Error('Invalid email or password'));
                }
            } else if (action === 'signup') {
                // Check if user already exists (mock)
                const users = JSON.parse(localStorage.getItem('users')) || [];
                const existingUser = users.find(user => user.email === data.email);
                
                if (existingUser) {
                    reject(new Error('User already exists with this email'));
                } else {
                    const newUser = {
                        id: Date.now(),
                        name: data.name,
                        email: data.email
                    };
                    users.push(newUser);
                    localStorage.setItem('users', JSON.stringify(users));
                    resolve(newUser);
                }
            }
        }, 1000);
    });
}

// Check authentication status
function checkAuthStatus() {
    const currentUser = JSON.parse(localStorage.getItem('currentUser'));
    const authSection = document.getElementById('auth-section');
    const userSection = document.getElementById('user-section');
    const userName = document.getElementById('user-name');
    const userEmail = document.getElementById('user-email');
    const logoutBtn = document.getElementById('logout-btn');
    
    if (currentUser && authSection && userSection) {
        authSection.classList.add('hidden');
        userSection.classList.remove('hidden');
        
        if (userName) userName.textContent = currentUser.name;
        if (userEmail) userEmail.textContent = currentUser.email;
        
        if (logoutBtn) {
            logoutBtn.addEventListener('click', handleLogout);
        }
    }
}

// Handle logout
function handleLogout() {
    localStorage.removeItem('currentUser');
    showAuthSuccess('Logged out successfully!');
    setTimeout(() => {
        window.location.reload();
    }, 1500);
}

// Show authentication error
function showAuthError(message) {
    const errorDiv = document.createElement('div');
    errorDiv.className = 'bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4';
    errorDiv.textContent = message;
    
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.insertBefore(errorDiv.cloneNode(true), form.firstChild);
    });
    
    // Remove error after 5 seconds
    setTimeout(() => {
        document.querySelectorAll('.bg-red-100').forEach(el => el.remove());
    }, 5000);
}

// Show authentication success
function showAuthSuccess(message) {
    const successDiv = document.createElement('div');
    successDiv.className = 'bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4';
    successDiv.textContent = message;
    
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.insertBefore(successDiv.cloneNode(true), form.firstChild);
    });
    
    // Remove success after 3 seconds
    setTimeout(() => {
        document.querySelectorAll('.bg-green-100').forEach(el => el.remove());
    }, 3000);
}