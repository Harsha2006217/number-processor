/**
 * Number Processor - Main JavaScript File
 * World-class interactive functionality
 */

// Global variables
let currentNumber = null;
let isProcessing = false;

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    console.log('Number Processor initialized');
    setupEventListeners();
    setupAnimations();
});

/**
 * Setup event listeners
 */
function setupEventListeners() {
    // Quick input buttons
    document.querySelectorAll('.quick-actions button').forEach(button => {
        button.addEventListener('click', function() {
            const number = this.getAttribute('onclick').match(/\d+/)[0];
            quickInput(number);
        });
    });
    
    // Operation buttons
    document.querySelectorAll('.operation-card button').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const operation = this.closest('form').querySelector('[name="operation"]');
            operation.value = this.value;
            this.closest('form').submit();
        });
    });
    
    // Theme toggle
    const themeToggle = document.querySelector('[onclick="toggleTheme()"]');
    if (themeToggle) {
        themeToggle.addEventListener('click', toggleTheme);
    }
}

/**
 * Quick input function
 * @param {number} number
 */
function quickInput(number) {
    const input = document.getElementById('numberInput');
    if (input) {
        input.value = number;
        input.focus();
        showToast(`Number ${number} pre-filled!`, 'info');
        
        // Add animation effect
        input.classList.add('animate-pulse');
        setTimeout(() => input.classList.remove('animate-pulse'), 1000);
    }
}

/**
 * Toggle between dark and light theme
 */
function toggleTheme() {
    const html = document.documentElement;
    const currentTheme = html.getAttribute('data-bs-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    
    html.setAttribute('data-bs-theme', newTheme);
    
    // Save preference to localStorage
    localStorage.setItem('theme', newTheme);
    
    showToast(`Switched to ${newTheme} theme`, 'success');
    
    // Add transition effect
    document.body.classList.add('theme-transition');
    setTimeout(() => {
        document.body.classList.remove('theme-transition');
    }, 500);
}

/**
 * Show toast notification
 * @param {string} message
 * @param {string} type
 */
function showToast(message, type = 'info') {
    // Remove existing toasts
    const existingToasts = document.querySelectorAll('.custom-toast');
    existingToasts.forEach(toast => toast.remove());
    
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `custom-toast alert alert-${type} alert-dismissible fade show position-fixed`;
    toast.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
        animation: slideInRight 0.3s ease-out;
    `;
    
    toast.innerHTML = `
        <i class="fas fa-${getIconForType(type)} me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(toast);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (toast.parentNode) {
            toast.classList.add('fade-out');
            setTimeout(() => toast.remove(), 500);
        }
    }, 5000);
}

/**
 * Get icon for toast type
 * @param {string} type
 * @returns {string}
 */
function getIconForType(type) {
    const icons = {
        'success': 'check-circle',
        'error': 'exclamation-circle',
        'warning': 'exclamation-triangle',
        'info': 'info-circle'
    };
    return icons[type] || 'info-circle';
}

/**
 * Show instructions modal
 */
function showInstructions() {
    const instructions = `
        <h4>How to use Number Processor</h4>
        <ol>
            <li>Enter any integer number in the input field</li>
            <li>Click "Submit" or press Enter</li>
            <li>Choose an operation to perform on your number</li>
            <li>View the result and continue with the same number or enter a new one</li>
            <li>Type "exit" at any time to quit the program</li>
        </ol>
        <h5>Available Operations:</h5>
        <ul>
            <li><strong>Double:</strong> Multiply the number by 2</li>
            <li><strong>Square:</strong> Multiply the number by itself</li>
            <li><strong>Even/Odd Check:</strong> Determine if number is even or odd</li>
        </ul>
        <p class="text-muted">All operations are logged in the database for tracking.</p>
    `;
    
    showModal('Instructions', instructions);
}

/**
 * Show statistics
 */
function showStats() {
    // In a real application, you would fetch this via AJAX
    const stats = `
        <div class="row text-center">
            <div class="col-6 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h6>Total Operations</h6>
                        <h3 id="totalOps">0</h3>
                    </div>
                </div>
            </div>
            <div class="col-6 mb-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h6>Most Used</h6>
                        <h3 id="mostUsed">-</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-3">
            <button class="btn btn-primary" onclick="fetchStats()">
                <i class="fas fa-sync-alt me-2"></i>Refresh Stats
            </button>
        </div>
    `;
    
    showModal('Statistics', stats);
    fetchStats();
}

/**
 * Fetch statistics via AJAX
 */
function fetchStats() {
    // This would make an AJAX call to your PHP backend
    // For now, we'll simulate with static data
    setTimeout(() => {
        document.getElementById('totalOps').textContent = Math.floor(Math.random() * 100);
        document.getElementById('mostUsed').textContent = 'Double';
    }, 500);
}

/**
 * Show modal dialog
 * @param {string} title
 * @param {string} content
 */
function showModal(title, content) {
    // Remove existing modal
    const existingModal = document.querySelector('.custom-modal');
    if (existingModal) existingModal.remove();
    
    // Create modal
    const modal = document.createElement('div');
    modal.className = 'custom-modal modal fade show';
    modal.style.cssText = 'display: block; background: rgba(0,0,0,0.5)';
    modal.setAttribute('tabindex', '-1');
    
    modal.innerHTML = `
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">${title}</h5>
                    <button type="button" class="btn-close" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    ${content}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">
                        Close
                    </button>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    document.body.style.overflow = 'hidden';
}

/**
 * Close modal
 */
function closeModal() {
    const modal = document.querySelector('.custom-modal');
    if (modal) {
        modal.classList.add('fade');
        setTimeout(() => {
            modal.remove();
            document.body.style.overflow = 'auto';
        }, 300);
    }
}

/**
 * Clear operation history
 */
function clearHistory() {
    if (confirm('Are you sure you want to clear all operation history?')) {
        // In a real application, you would make an AJAX call here
        showToast('History cleared successfully!', 'success');
        setTimeout(() => location.reload(), 1000);
    }
}

/**
 * Refresh history
 */
function refreshHistory() {
    showToast('Refreshing history...', 'info');
    setTimeout(() => location.reload(), 500);
}

/**
 * Setup animations
 */
function setupAnimations() {
    // Add entrance animations to cards
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('animate-fade-in');
    });
    
    // Add hover effects
    const operationCards = document.querySelectorAll('.operation-card');
    operationCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
    
    // Load saved theme
    const savedTheme = localStorage.getItem('theme') || 'dark';
    document.documentElement.setAttribute('data-bs-theme', savedTheme);
}

/**
 * Validate number input
 * @param {string} input
 * @returns {boolean}
 */
function validateNumber(input) {
    if (input.toLowerCase() === 'exit') return true;
    
    const num = parseInt(input);
    return !isNaN(num) && num.toString() === input.trim();
}

/**
 * Format number with commas
 * @param {number} num
 * @returns {string}
 */
function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

/**
 * Show loading state
 * @param {boolean} show
 */
function showLoading(show) {
    if (show) {
        document.body.style.opacity = '0.7';
        document.body.style.pointerEvents = 'none';
    } else {
        document.body.style.opacity = '1';
        document.body.style.pointerEvents = 'auto';
    }
}

// Handle keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + 1 for focus input
    if ((e.ctrlKey || e.metaKey) && e.key === '1') {
        e.preventDefault();
        const input = document.getElementById('numberInput');
        if (input) input.focus();
    }
    
    // Esc to exit
    if (e.key === 'Escape') {
        if (document.querySelector('.custom-modal')) {
            closeModal();
        }
    }
    
    // Number shortcuts
    if (e.altKey && e.key >= '1' && e.key <= '3') {
        const operations = ['double', 'square', 'even_odd'];
        const index = parseInt(e.key) - 1;
        const operationInput = document.querySelector('[name="operation"]');
        if (operationInput) {
            operationInput.value = operations[index];
            showToast(`Selected ${operations[index]} operation`, 'info');
        }
    }
});

// Add theme transition class to body
document.body.classList.add('theme-transition');
setTimeout(() => {
    document.body.classList.remove('theme-transition');
}, 500);