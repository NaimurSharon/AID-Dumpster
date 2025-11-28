

<style>
/* Enhanced Toast Notification Styles */
    .toast-container {
        position: fixed;
        bottom: 20px;
        left: 20px;
        z-index: 9999;
    }
    
    .toast {
        min-width: 300px;
        background-color: #333;
        color: white;
        border-radius: 8px;
        padding: 16px 20px;
        margin-bottom: 15px;
        box-shadow: 0 6px 16px rgba(0,0,0,0.15);
        display: flex;
        align-items: center;
        justify-content: space-between;
        opacity: 0;
        transform: translateY(20px) scale(0.95);
        transition: all 0.4s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        max-height: 0;
        overflow: hidden;
    }
    
    .toast.show {
        opacity: 1;
        transform: translateY(0) scale(1);
        max-height: 200px;
    }
    
    .toast.hide {
        opacity: 0;
        transform: translateY(20px) scale(0.95);
        max-height: 0;
        padding-top: 0;
        padding-bottom: 0;
        margin-bottom: 0;
    }
    
    .toast-success {
        background-color: #28a745;
        border-left: 4px solid #1e7e34;
    }
    
    .toast-error {
        background-color: #dc3545;
        border-left: 4px solid #bd2130;
    }
    
    .toast-warning {
        background-color: #ffc107;
        color: #212529;
        border-left: 4px solid #d39e00;
    }
    
    .toast-info {
        background-color: #17a2b8;
        border-left: 4px solid #117a8b;
    }
    
    .toast .btn-close {
        filter: invert(1);
        opacity: 0.7;
        margin-left: 15px;
        transition: opacity 0.2s ease;
    }
    
    .toast .btn-close:hover {
        opacity: 1;
    }
    
    .toast-message {
        flex-grow: 1;
        padding-right: 10px;
    }
    
    /* Progress bar animation */
    .toast-progress {
        position: absolute;
        bottom: 0;
        left: 0;
        height: 4px;
        width: 100%;
        background-color: rgba(255,255,255,0.3);
        border-radius: 0 0 8px 8px;
        overflow: hidden;
    }
    
    .toast-progress-bar {
        height: 100%;
        width: 100%;
        background-color: rgba(255,255,255,0.7);
        animation: progress 5s linear forwards;
        transform-origin: left;
    }
    
            /* Toast Notification Styles */
        @keyframes progress {
            0% { transform: scaleX(1); }
            100% { transform: scaleX(0); }
        }
        
        /* Icon animation */
        .toast-icon {
            margin-right: 12px;
            font-size: 1.4rem;
            animation: bounceIn 0.5s;
        }
        
        @keyframes bounceIn {
            0% { transform: scale(0.5); opacity: 0; }
            70% { transform: scale(1.1); }
            100% { transform: scale(1); opacity: 1; }
        }
             
</style>
 <!-- Custom Scripts Section -->
    <script>
        // Enhanced Toast notification system
        window.showToast = function(message, type = 'info') {
            // Create container if it doesn't exist
            let toastContainer = document.querySelector('.toast-container');
            if (!toastContainer) {
                toastContainer = document.createElement('div');
                toastContainer.className = 'toast-container';
                document.body.appendChild(toastContainer);
            }
            
            // Get icon based on type
            const icons = {
                success: 'fa-circle-check',
                error: 'fa-circle-xmark',
                warning: 'fa-triangle-exclamation',
                info: 'fa-circle-info'
            };
            
            // Create toast element
            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;
            toast.innerHTML = `
                <i class="fas ${icons[type]} toast-icon"></i>
                <span class="toast-message">${message}</span>
                <button type="button" class="btn-close" aria-label="Close"></button>
                <div class="toast-progress"><div class="toast-progress-bar"></div></div>
            `;
            
            // Add to container
            toastContainer.appendChild(toast);
            
            // Trigger animation
            setTimeout(() => {
                toast.classList.add('show');
            }, 10);
            
            // Auto-remove after delay
            const removeToast = () => {
                toast.classList.remove('show');
                toast.classList.add('hide');
                setTimeout(() => toast.remove(), 400);
            };
            
            const autoRemove = setTimeout(removeToast, 5000);
            
            // Manual close
            toast.querySelector('.btn-close').addEventListener('click', () => {
                clearTimeout(autoRemove);
                removeToast();
            });
            
            // Pause on hover
            toast.addEventListener('mouseenter', () => {
                toast.querySelector('.toast-progress-bar').style.animationPlayState = 'paused';
                clearTimeout(autoRemove);
            });
            
            toast.addEventListener('mouseleave', () => {
                toast.querySelector('.toast-progress-bar').style.animationPlayState = 'running';
            });
        };

        // Check for session messages on page load
        document.addEventListener('DOMContentLoaded', function() {
            @if (session('success'))
                showToast('{{ session('success') }}', 'success');
            @endif
            @if (session('error'))
                showToast('{{ session('error') }}', 'error');
            @endif
            @if (session('warning'))
                showToast('{{ session('warning') }}', 'warning');
            @endif
            @if (session('info'))
                showToast('{{ session('info') }}', 'info');
            @endif
        });
    </script>