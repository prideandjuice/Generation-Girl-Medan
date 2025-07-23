// Complete Auth System for Generation Girl
// Clean, Modern, and Database-Connected

// Global variables
let isProcessing = false;

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    initializeAuth();
    checkLoginStatus();
});

function initializeAuth() {
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    
    // Setup event listeners
    if (loginForm) {
        loginForm.addEventListener('submit', handleLogin);
        console.log('✅ Login form initialized');
    }
    
    if (registerForm) {
        registerForm.addEventListener('submit', handleRegister);
        console.log('✅ Register form initialized');
    }
    
    // Setup password toggles and other UI features
    setupPasswordToggle();
    setupSocialButtons();
}

// Check if user is already logged in
function checkLoginStatus() {
    const userData = getUserData();
    if (userData && window.location.pathname.includes('login.html')) {
        // User is already logged in, redirect to dashboard
        window.location.href = 'index.html?logged_in=true';
    }
}

// REGISTRATION - Save to Real Database
function handleRegister(e) {
    e.preventDefault();
    
    if (isProcessing) return; // Prevent double submission
    isProcessing = true;
    
    console.log('🚀 Registration started...');
    
    const formData = new FormData(e.target);
    const submitButton = e.target.querySelector('button[type="submit"]');
    
    // Get form values
    const firstName = formData.get('firstName')?.trim();
    const lastName = formData.get('lastName')?.trim();
    const email = formData.get('email')?.trim();
    const phone = formData.get('phone')?.trim() || '';
    const program = formData.get('program');
    const password = formData.get('password');
    const confirmPassword = formData.get('confirmPassword');
    const newsletter = formData.get('newsletter') === 'on';
    const terms = formData.get('terms') === 'on';
    
    console.log('📝 Form data:', { firstName, lastName, email, program, newsletter, terms });
    
    // Client-side validation
    if (!firstName || !lastName || !email || !password || !program) {
        showToast('Please fill in all required fields! 📋', 'error');
        isProcessing = false;
        return;
    }
    
    if (password !== confirmPassword) {
        showToast('Passwords do not match! 🔒', 'error');
        isProcessing = false;
        return;
    }
    
    if (password.length < 6) {
        showToast('Password must be at least 6 characters! 🔐', 'error');
        isProcessing = false;
        return;
    }
    
    if (!validateEmail(email)) {
        showToast('Please enter a valid email address! 📧', 'error');
        isProcessing = false;
        return;
    }
    
    if (!terms) {
        showToast('Please agree to Terms & Conditions! 📋', 'error');
        isProcessing = false;
        return;
    }
    
    // Show loading state
    submitButton.disabled = true;
    const originalContent = submitButton.innerHTML;
    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Account...';
    
    // Prepare data for API
    const registrationData = {
        firstName: firstName,
        lastName: lastName,
        email: email,
        phone: phone,
        program: program,
        password: password,
        newsletter: newsletter
    };
    
    console.log('📤 Sending to API:', registrationData);
    
    // Send to PHP API
    fetch('api/register.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(registrationData)
    })
    .then(response => {
        console.log('📥 API Response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('📥 API Response data:', data);
        
        if (data.success) {
            // Registration successful!
            showToast(data.message, 'success');
            
            // Clear form
            e.target.reset();
            
            // Store temporary registration info
            sessionStorage.setItem('registration_success', JSON.stringify({
                email: email,
                name: data.data.name
            }));
            
            // Redirect to login after 2 seconds
            setTimeout(() => {
                window.location.href = 'login.html?registered=true';
            }, 2000);
            
        } else {
            // Registration failed
            showToast(data.message || 'Registration failed!', 'error');
        }
    })
    .catch(error => {
        console.error('❌ Registration error:', error);
        showToast('Network error! Please check your connection and try again. 🌐', 'error');
    })
    .finally(() => {
        // Reset button and processing flag
        submitButton.disabled = false;
        submitButton.innerHTML = originalContent;
        isProcessing = false;
    });
}

// LOGIN - Connect to Database
function handleLogin(e) {
    e.preventDefault();
    
    if (isProcessing) return;
    isProcessing = true;
    
    console.log('🔐 Login started...');
    
    const formData = new FormData(e.target);
    const submitButton = e.target.querySelector('button[type="submit"]');
    
    const email = formData.get('email')?.trim();
    const password = formData.get('password');
    const rememberMe = formData.get('remember') === 'on';
    
    // Basic validation
    if (!email || !password) {
        showToast('Please enter both email and password! 📋', 'error');
        isProcessing = false;
        return;
    }
    
    if (!validateEmail(email)) {
        showToast('Please enter a valid email address! 📧', 'error');
        isProcessing = false;
        return;
    }
    
    // Show loading state
    submitButton.disabled = true;
    const originalContent = submitButton.innerHTML;
    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signing In...';
    
    // Prepare login data
    const loginData = {
        email: email,
        password: password
    };
    
    console.log('📤 Sending login request...');
    
    // Send to PHP API
    fetch('api/login.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(loginData)
    })
    .then(response => {
        console.log('📥 Login Response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('📥 Login Response data:', data);
        
        if (data.success) {
            // Login successful!
            showToast(data.message, 'success');
            
            // Store user data
            storeUserData(data.data, rememberMe);
            
            // Clear form
            e.target.reset();
            
            // Redirect after 1 second
            setTimeout(() => {
                window.location.href = 'index.html?logged_in=true';
            }, 1000);
            
        } else {
            // Login failed
            showToast(data.message || 'Login failed!', 'error');
        }
    })
    .catch(error => {
        console.error('❌ Login error:', error);
        showToast('Network error! Please check your connection and try again. 🌐', 'error');
    })
    .finally(() => {
        // Reset button and processing flag
        submitButton.disabled = false;
        submitButton.innerHTML = originalContent;
        isProcessing = false;
    });
}

// User Data Management
function storeUserData(userData, rememberMe) {
    const storage = rememberMe ? localStorage : sessionStorage;
    storage.setItem('generation_girl_user', JSON.stringify(userData));
    storage.setItem('login_time', Date.now().toString());
    console.log('✅ User data stored:', userData);
}

function getUserData() {
    const sessionData = sessionStorage.getItem('generation_girl_user');
    const localData = localStorage.getItem('generation_girl_user');
    
    if (sessionData) {
        return JSON.parse(sessionData);
    } else if (localData) {
        return JSON.parse(localData);
    }
    return null;
}

function clearUserData() {
    sessionStorage.removeItem('generation_girl_user');
    localStorage.removeItem('generation_girl_user');
    sessionStorage.removeItem('login_time');
    localStorage.removeItem('login_time');
}

// Logout function
function logout() {
    clearUserData();
    showToast('You have been logged out successfully! 👋', 'success');
    setTimeout(() => {
        window.location.href = 'index.html';
    }, 1000);
}

// Utility Functions
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function setupPasswordToggle() {
    // Password visibility toggle
    const toggleButtons = document.querySelectorAll('.password-toggle');
    toggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const input = this.parentElement.querySelector('input');
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
}

function setupSocialButtons() {
    // Social login buttons (placeholder for now)
    const socialButtons = document.querySelectorAll('.social-btn');
    socialButtons.forEach(button => {
        button.addEventListener('click', function() {
            showToast('Social login coming soon! 🚀', 'info');
        });
    });
}

// Toast Notification System
function showToast(message, type = 'info') {
    const toast = document.getElementById('toast');
    const toastIcon = toast.querySelector('.toast-icon');
    const toastMessage = toast.querySelector('.toast-message');
    
    // Set icon based on type
    const icons = {
        success: 'fas fa-check-circle',
        error: 'fas fa-exclamation-circle',
        info: 'fas fa-info-circle',
        warning: 'fas fa-exclamation-triangle'
    };
    
    toastIcon.className = `toast-icon ${icons[type] || icons.info}`;
    toastMessage.textContent = message;
    
    // Add type class for styling
    toast.className = `toast toast-${type} show`;
    
    // Auto hide after 5 seconds
    setTimeout(() => {
        toast.classList.remove('show');
    }, 5000);
}

// Check for URL parameters (registration success, etc.)
window.addEventListener('load', function() {
    const urlParams = new URLSearchParams(window.location.search);
    
    if (urlParams.get('registered') === 'true') {
        const regData = sessionStorage.getItem('registration_success');
        if (regData) {
            const data = JSON.parse(regData);
            showToast(`Welcome ${data.name}! Please login with your new account. 🎉`, 'success');
            sessionStorage.removeItem('registration_success');
        }
    }
    
    if (urlParams.get('logged_in') === 'true') {
        const userData = getUserData();
        if (userData) {
            showToast(`Welcome back, ${userData.first_name}! 🎉`, 'success');
        }
    }
});

// Export functions for global use
window.authSystem = {
    logout: logout,
    getUserData: getUserData,
    isLoggedIn: () => getUserData() !== null
};
