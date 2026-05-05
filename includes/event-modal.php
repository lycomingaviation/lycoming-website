<?php
// Event Advertisement Modal
?>
<div id="eventPromoModal" class="event-modal-overlay">
    <div class="event-modal-container">
        <button type="button" class="event-modal-close" id="closeEventModal">&times;</button>
        <div class="event-modal-content">
            <div class="event-modal-image">
                <img src="assets/images/overview/overview-1.png" alt="Aviation Seminar 2026">
                <span class="event-badge">Upcoming</span>
            </div>
            <div class="event-modal-details">
                <h2 class="event-title">AVIATION SEMINAR 2026</h2>
                <div class="event-info">
                    <div class="info-item">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Coming Soon</span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Lycoming Aviation</span>
                    </div>
                </div>
                <div class="event-description">
                    <p>Join us for the premier aviation event of the year! Explore careers in piloting, cabin crew, ground staff, and more.</p>
                    <p class="event-fee"><strong>Registration Fee: ₹299 (Food Included)</strong></p>
                </div>
                <div class="event-actions">
                    <a href="event-registration" class="event-btn-primary">Register Now</a>
                    <button type="button" class="event-btn-secondary" id="dismissEventModal">Maybe Later</button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Modal Overlay */
    .event-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.75);
        z-index: 9999;
        display: none; /* Hidden by default */
        justify-content: center;
        align-items: center;
        backdrop-filter: blur(4px);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .event-modal-overlay.show {
        display: flex;
        opacity: 1;
    }

    /* Modal Container */
    .event-modal-container {
        background: #fff;
        width: 90%;
        max-width: 800px;
        border-radius: 16px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        position: relative;
        overflow: hidden;
        display: flex;
        transform: scale(0.95);
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .event-modal-overlay.show .event-modal-container {
        transform: scale(1);
    }

    /* Close Button */
    .event-modal-close {
        position: absolute;
        top: 15px;
        right: 15px;
        font-size: 28px;
        line-height: 1;
        color: #555;
        background: rgba(255, 255, 255, 0.9);
        border: none;
        border-radius: 50%;
        width: 36px;
        height: 36px;
        cursor: pointer;
        z-index: 20;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .event-modal-close:hover {
        background: #fff;
        color: #dc3545;
        transform: rotate(90deg);
    }

    /* Content Layout */
    .event-modal-content {
        display: flex;
        width: 100%;
        flex-direction: row;
    }

    /* Left Side - Image */
    .event-modal-image {
        width: 45%;
        position: relative;
        background-color: #f8f9fa;
        overflow: hidden;
    }

    .event-modal-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .event-modal-container:hover .event-modal-image img {
        transform: scale(1.05);
    }

    .event-badge {
        position: absolute;
        top: 20px;
        left: 20px;
        background: #ff5e14;
        color: white;
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 10px rgba(255, 94, 20, 0.3);
        z-index: 5;
    }

    /* Right Side - Details */
    .event-modal-details {
        width: 55%;
        padding: 40px 30px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        text-align: left;
    }

    .event-title {
        font-family: 'Playfair Display', serif;
        font-size: 26px;
        font-weight: 700;
        color: #222;
        margin-bottom: 12px;
        line-height: 1.3;
    }

    .event-info {
        display: flex;
        gap: 20px;
        margin-bottom: 20px;
        color: #666;
        font-size: 13px;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .info-item i {
        color: #ff5e14;
    }

    .event-description {
        font-family: 'Mulish', sans-serif;
        font-size: 15px;
        line-height: 1.6;
        color: #555;
        margin-bottom: 30px;
    }
    
    .event-fee {
        margin-top: 10px;
        color: #333;
        font-size: 16px; 
    }

    .event-actions {
        display: flex;
        gap: 12px;
        margin-top: auto;
    }

    .event-btn-primary, .event-btn-secondary {
        padding: 12px 24px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        text-align: center;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .event-btn-primary {
        background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
        color: white;
        border: none;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .event-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.2);
        color: white;
    }

    .event-btn-secondary {
        background: transparent;
        color: #666;
        border: 1px solid #ddd;
    }

    .event-btn-secondary:hover {
        border-color: #aaa;
        background: #f5f5f5;
        color: #333;
    }

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
        .event-modal-container {
            flex-direction: column;
            width: 90%;
            max-height: 85vh; /* Prevent overflow on small screens */
            padding-bottom: 0;
        }

        .event-modal-content {
            flex-direction: column;
            overflow-y: auto; /* Allow scrolling content */
        }

        .event-modal-image {
            width: 100%;
            height: 180px;
            flex-shrink: 0;
        }
        
        .event-modal-details {
            width: 100%;
            padding: 24px 20px;
        }

        .event-title {
            font-size: 22px;
            margin-bottom: 10px;
        }

        .event-description {
            font-size: 14px;
            margin-bottom: 20px;
        }
        
        .event-actions {
            flex-direction: column;
            gap: 10px;
        }
        
        .event-btn-primary, .event-btn-secondary {
            width: 100%;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('eventPromoModal');
        const closeBtn = document.getElementById('closeEventModal');
        const dismissBtn = document.getElementById('dismissEventModal');
        // No longer need content select for this specific logic
        
        // Check session storage to see if already shown
        const hasShownModal = sessionStorage.getItem('eventModalShown');

        // Function to open modal
        const openModal = () => {
             // Add a small delay for better UX and animation
            setTimeout(() => {
                modal.style.display = 'flex';
                // Small timeout to allow display:flex to apply before opacity transition
                setTimeout(() => {
                    modal.classList.add('show');
                }, 10);
                document.body.style.overflow = 'hidden'; // Prevent background scrolling
            }, 1000);
            
            // Mark as shown in session storage
            sessionStorage.setItem('eventModalShown', 'true');
        };

        // Function to close modal
        const closeModal = () => {
            modal.classList.remove('show');
            setTimeout(() => {
                modal.style.display = 'none';
                document.body.style.overflow = ''; // Restore scrolling
            }, 300); // Wait for transition
        };

        // Show modal if not shown in this session
        if (!hasShownModal) {
            openModal();
        } 
        // For development/demo purposes, you might want to uncomment below to test always
        // openModal();

        // Event listeners
        if(closeBtn) closeBtn.addEventListener('click', closeModal);
        if(dismissBtn) dismissBtn.addEventListener('click', closeModal);

        // Close if clicked outside the container
        window.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeModal();
            }
        });

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal.classList.contains('show')) {
                closeModal();
            }
        });
    });
</script>
