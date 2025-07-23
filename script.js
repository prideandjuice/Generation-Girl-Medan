// Generation Girl Indonesia - Enhanced JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Mobile Menu Toggle
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    const body = document.body;

    if (hamburger && navMenu) {
        hamburger.addEventListener('click', function() {
            hamburger.classList.toggle('active');
            navMenu.classList.toggle('active');
            body.classList.toggle('menu-open');
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!hamburger.contains(e.target) && !navMenu.contains(e.target)) {
                hamburger.classList.remove('active');
                navMenu.classList.remove('active');
                body.classList.remove('menu-open');
            }
        });
    }

    // Header scroll effect
    const header = document.querySelector('.header');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 100) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });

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

    // Counter Animation for Stats
    const stats = document.querySelectorAll('.stat-item h3');
    const animateStats = () => {
        stats.forEach(stat => {
            const finalValue = parseInt(stat.textContent.replace(/\D/g, ''));
            const suffix = stat.textContent.replace(/\d/g, '');
            let currentValue = 0;
            const increment = finalValue / 100;
            
            const timer = setInterval(() => {
                currentValue += increment;
                if (currentValue >= finalValue) {
                    stat.textContent = finalValue + suffix;
                    clearInterval(timer);
                } else {
                    stat.textContent = Math.floor(currentValue) + suffix;
                }
            }, 20);
        });
    };

    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
                
                // Trigger stats animation
                if (entry.target.classList.contains('hero-stats')) {
                    animateStats();
                }
            }
        });
    }, observerOptions);

    // Observe elements for animation
    document.querySelectorAll('.hero-stats, .program-card, .story-card, .advantage-card, .event-card').forEach(el => {
        observer.observe(el);
    });

    // Form validation and submission
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            validateForm(this);
        });
    });

    function validateForm(form) {
        const inputs = form.querySelectorAll('input[required], textarea[required]');
        let isValid = true;

        inputs.forEach(input => {
            if (!input.value.trim()) {
                showError(input, 'Field ini wajib diisi');
                isValid = false;
            } else if (input.type === 'email' && !isValidEmail(input.value)) {
                showError(input, 'Format email tidak valid');
                isValid = false;
            } else {
                clearError(input);
            }
        });

        if (isValid) {
            submitForm(form);
        }
    }

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function showError(input, message) {
        clearError(input);
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.textContent = message;
        input.parentNode.appendChild(errorDiv);
        input.classList.add('error');
    }

    function clearError(input) {
        const errorMsg = input.parentNode.querySelector('.error-message');
        if (errorMsg) {
            errorMsg.remove();
        }
        input.classList.remove('error');
    }

    function submitForm(form) {
        // Show loading state
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Mengirim...';
        submitBtn.disabled = true;

        // Simulate form submission
        setTimeout(() => {
            alert('Terima kasih! Pesan Anda telah terkirim.');
            form.reset();
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        }, 2000);
    }

    // Dynamic year in footer
    const currentYear = new Date().getFullYear();
    const yearElements = document.querySelectorAll('.current-year');
    yearElements.forEach(el => {
        el.textContent = currentYear;
    });

    // Lazy loading for images
    const images = document.querySelectorAll('img[data-src]');
    const imageObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                imageObserver.unobserve(img);
            }
        });
    });

    images.forEach(img => imageObserver.observe(img));

    // Back to top button
    const backToTop = document.createElement('button');
    backToTop.innerHTML = '<i class="fas fa-arrow-up"></i>';
    backToTop.className = 'back-to-top';
    backToTop.setAttribute('aria-label', 'Kembali ke atas');
    document.body.appendChild(backToTop);

    backToTop.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    window.addEventListener('scroll', () => {
        if (window.scrollY > 500) {
            backToTop.classList.add('show');
        } else {
            backToTop.classList.remove('show');
        }
    });
});

// Login System
class LoginSystem {
    constructor() {
        this.currentUser = JSON.parse(localStorage.getItem('currentUser')) || null;
        this.users = JSON.parse(localStorage.getItem('users')) || [];
        this.init();
    }

    init() {
        this.updateUI();
        this.bindEvents();
    }

    bindEvents() {
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');
        const logoutBtn = document.getElementById('logoutBtn');

        if (loginForm) {
            loginForm.addEventListener('submit', (e) => this.handleLogin(e));
        }

        if (registerForm) {
            registerForm.addEventListener('submit', (e) => this.handleRegister(e));
        }

        if (logoutBtn) {
            logoutBtn.addEventListener('click', () => this.logout());
        }
    }

    handleLogin(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        const email = formData.get('email');
        const password = formData.get('password');

        const user = this.users.find(u => u.email === email && u.password === password);
        
        if (user) {
            this.currentUser = user;
            localStorage.setItem('currentUser', JSON.stringify(user));
            this.showMessage('Login berhasil!', 'success');
            setTimeout(() => {
                window.location.href = 'dashboard.html';
            }, 1000);
        } else {
            this.showMessage('Email atau password salah!', 'error');
        }
    }

    handleRegister(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        const email = formData.get('email');
        const password = formData.get('password');
        const name = formData.get('name');

        if (this.users.find(u => u.email === email)) {
            this.showMessage('Email sudah terdaftar!', 'error');
            return;
        }

        const newUser = {
            id: Date.now(),
            name,
            email,
            password,
            role: 'user',
            createdAt: new Date().toISOString()
        };

        this.users.push(newUser);
        localStorage.setItem('users', JSON.stringify(this.users));
        this.showMessage('Registrasi berhasil! Silakan login.', 'success');
        
        setTimeout(() => {
            window.location.href = 'login.html';
        }, 1000);
    }

    logout() {
        this.currentUser = null;
        localStorage.removeItem('currentUser');
        this.showMessage('Logout berhasil!', 'success');
        setTimeout(() => {
            window.location.href = 'index.html';
        }, 1000);
    }

    updateUI() {
        const loginBtn = document.querySelector('.login-btn');
        if (this.currentUser && loginBtn) {
            loginBtn.innerHTML = `<i class="fas fa-user-circle"></i> ${this.currentUser.name}`;
            loginBtn.href = 'dashboard.html';
        }
    }

    showMessage(message, type) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${type}`;
        messageDiv.textContent = message;
        
        document.body.appendChild(messageDiv);
        
        setTimeout(() => {
            messageDiv.remove();
        }, 3000);
    }

    isLoggedIn() {
        return this.currentUser !== null;
    }

    hasRole(role) {
        return this.currentUser && this.currentUser.role === role;
    }
}

// Initialize login system
const loginSystem = new LoginSystem();

// File Upload System
class FileUploadSystem {
    constructor() {
        this.uploadedFiles = JSON.parse(localStorage.getItem('uploadedFiles')) || [];
        this.init();
    }

    init() {
        this.bindEvents();
        this.renderFiles();
    }

    bindEvents() {
        const uploadForm = document.getElementById('uploadForm');
        if (uploadForm) {
            uploadForm.addEventListener('submit', (e) => this.handleUpload(e));
        }

        const fileInput = document.getElementById('fileInput');
        if (fileInput) {
            fileInput.addEventListener('change', (e) => this.previewFile(e));
        }
    }

    handleUpload(e) {
        e.preventDefault();
        
        if (!loginSystem.isLoggedIn()) {
            alert('Silakan login terlebih dahulu!');
            return;
        }

        const formData = new FormData(e.target);
        const file = formData.get('file');
        const title = formData.get('title');
        const category = formData.get('category');
        const description = formData.get('description');

        if (!file || !title || !category) {
            alert('Semua field wajib diisi!');
            return;
        }

        // Simulate file upload
        const fileData = {
            id: Date.now(),
            title,
            category,
            description,
            fileName: file.name,
            fileSize: file.size,
            uploadedBy: loginSystem.currentUser.id,
            uploadedAt: new Date().toISOString()
        };

        this.uploadedFiles.push(fileData);
        localStorage.setItem('uploadedFiles', JSON.stringify(this.uploadedFiles));
        
        alert('File berhasil diupload!');
        e.target.reset();
        this.renderFiles();
    }

    previewFile(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('filePreview');
        
        if (preview && file) {
            const fileInfo = `
                <div class="file-info">
                    <p><strong>Nama File:</strong> ${file.name}</p>
                    <p><strong>Ukuran:</strong> ${this.formatFileSize(file.size)}</p>
                    <p><strong>Tipe:</strong> ${file.type}</p>
                </div>
            `;
            preview.innerHTML = fileInfo;
        }
    }

    renderFiles() {
        const filesList = document.getElementById('filesList');
        if (!filesList) return;

        if (this.uploadedFiles.length === 0) {
            filesList.innerHTML = '<p class="no-files">Belum ada file yang diupload.</p>';
            return;
        }

        const filesHTML = this.uploadedFiles.map(file => `
            <div class="file-item">
                <div class="file-icon">
                    <i class="fas fa-file"></i>
                </div>
                <div class="file-details">
                    <h4>${file.title}</h4>
                    <p class="file-meta">
                        <span class="category">${file.category}</span> •
                        <span class="size">${this.formatFileSize(file.fileSize)}</span> •
                        <span class="date">${new Date(file.uploadedAt).toLocaleDateString('id-ID')}</span>
                    </p>
                    <p class="description">${file.description}</p>
                </div>
                <div class="file-actions">
                    <button onclick="fileUploadSystem.downloadFile(${file.id})" class="btn-download">
                        <i class="fas fa-download"></i>
                    </button>
                    ${loginSystem.currentUser && loginSystem.currentUser.id === file.uploadedBy ? 
                        `<button onclick="fileUploadSystem.deleteFile(${file.id})" class="btn-delete">
                            <i class="fas fa-trash"></i>
                        </button>` : ''
                    }
                </div>
            </div>
        `).join('');

        filesList.innerHTML = filesHTML;
    }

    downloadFile(fileId) {
        const file = this.uploadedFiles.find(f => f.id === fileId);
        if (file) {
            alert(`Downloading: ${file.fileName}`);
            // In real implementation, this would trigger actual download
        }
    }

    deleteFile(fileId) {
        if (confirm('Yakin ingin menghapus file ini?')) {
            this.uploadedFiles = this.uploadedFiles.filter(f => f.id !== fileId);
            localStorage.setItem('uploadedFiles', JSON.stringify(this.uploadedFiles));
            this.renderFiles();
            alert('File berhasil dihapus!');
        }
    }

    formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
}

// Initialize file upload system
const fileUploadSystem = new FileUploadSystem();

// Tambahkan di bagian akhir file script.js yang sudah ada

// Auth Navigation Handler
document.addEventListener('DOMContentLoaded', function() {
    // Handle auth button clicks
    const authButtons = document.querySelectorAll('.auth-btn, .menu-links a[href="login.html"]');
    
    authButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            // Tambahkan loading state saat navigasi
            this.style.opacity = '0.7';
            this.style.pointerEvents = 'none';
            
            // Restore setelah 100ms (cukup untuk visual feedback)
            setTimeout(() => {
                this.style.opacity = '1';
                this.style.pointerEvents = 'auto';
            }, 100);
        });
    });
    
    // Highlight active auth buttons on hover
    const signInBtn = document.querySelector('.auth-btn.sign-in');
    const signUpBtn = document.querySelector('.auth-btn.sign-up');
    
    if (signInBtn) {
        signInBtn.addEventListener('mouseenter', function() {
            this.innerHTML = '<i class="fas fa-arrow-right"></i> Go to Login';
        });
        
        signInBtn.addEventListener('mouseleave', function() {
            this.innerHTML = '<i class="fas fa-sign-in-alt"></i> Sign in';
        });
    }
    
    if (signUpBtn) {
        signUpBtn.addEventListener('mouseenter', function() {
            this.innerHTML = '<i class="fas fa-arrow-right"></i> Create Account';
        });
        
        signUpBtn.addEventListener('mouseleave', function() {
            this.innerHTML = '<i class="fas fa-user-plus"></i> Sign up';
        });
    }
});

// Check if user is logged in (localStorage simulation)
function checkAuthStatus() {
    const isLoggedIn = localStorage.getItem('userLoggedIn');
    const loginSection = document.querySelector('.login-section');
    
    if (isLoggedIn === 'true' && loginSection) {
        // Hide login section and show user info
        loginSection.innerHTML = `
            <div class="user-info">
                <h4><i class="fas fa-user-check"></i> Welcome Back!</h4>
                <div class="user-actions">
                    <button class="auth-btn sign-out" onclick="handleLogout()">
                        <i class="fas fa-sign-out-alt"></i> Sign Out
                    </button>
                </div>
            </div>
        `;
    }
}

// Handle logout
function handleLogout() {
    localStorage.removeItem('userLoggedIn');
    localStorage.removeItem('userData');
    
    // Show success message
    showNotification('Logout berhasil!', 'success');
    
    // Reload page after 1 second
    setTimeout(() => {
        window.location.reload();
    }, 1000);
}

// Simple notification function
function showNotification(message, type = 'success') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
            <span>${message}</span>
        </div>
    `;
    
    // Add to body
    document.body.appendChild(notification);
    
    // Show notification
    setTimeout(() => notification.classList.add('show'), 100);
    
    // Hide after 3 seconds
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Check auth status on page load
checkAuthStatus();