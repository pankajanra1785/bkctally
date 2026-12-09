/**
 * WhatsApp & Call Floating Button Plugin JavaScript
 * Author: Avirash
 * Website: https://avirash.com/
 */

(function($) {
    'use strict';

    // Wait for DOM to be ready
    $(document).ready(function() {
        
        // Initialize the floating buttons
        initFloatingButtons();
        
        // Handle responsive visibility
        handleResponsiveVisibility();
        
        // Add click tracking (optional - for analytics)
        trackButtonClicks();
        
        // Handle smooth animations
        handleAnimations();
    });

    function initFloatingButtons() {
        const $buttons = $('#wcfb-floating-buttons');
        
        if ($buttons.length === 0) {
            return;
        }

        // Get settings from localized data
        const settings = window.wcfb_data || {};
        
        // Apply device-specific visibility
        applyDeviceVisibility($buttons, settings);
        
        // Add hover effects
        addHoverEffects($buttons);
        
        // Handle button interactions
        handleButtonInteractions($buttons);
    }

    function applyDeviceVisibility($container, settings) {
        const isMobile = window.innerWidth <= 768;
        
        if (isMobile && settings.show_on_mobile !== '1') {
            $container.addClass('wcfb-hide-mobile');
        }
        
        if (!isMobile && settings.show_on_desktop !== '1') {
            $container.addClass('wcfb-hide-desktop');
        }
    }

    function handleResponsiveVisibility() {
        let resizeTimer;
        
        $(window).on('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                const $container = $('#wcfb-floating-buttons');
                const settings = window.wcfb_data || {};
                
                // Remove existing visibility classes
                $container.removeClass('wcfb-hide-mobile wcfb-hide-desktop');
                
                // Apply new visibility based on current screen size
                applyDeviceVisibility($container, settings);
            }, 250);
        });
    }

    function addHoverEffects($container) {
        $container.find('.wcfb-button').each(function() {
            const $button = $(this);
            
            // Add ripple effect on click
            $button.on('click', function(e) {
                createRippleEffect($button, e);
            });
            
            // Add pulse animation for attention
            if ($button.hasClass('wcfb-whatsapp')) {
                addPulseAnimation($button);
            }
        });
    }

    function createRippleEffect($button, event) {
        const $ripple = $('<span class="wcfb-ripple"></span>');
        const rect = $button[0].getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = event.clientX - rect.left - size / 2;
        const y = event.clientY - rect.top - size / 2;
        
        $ripple.css({
            width: size + 'px',
            height: size + 'px',
            left: x + 'px',
            top: y + 'px'
        });
        
        $button.append($ripple);
        
        setTimeout(function() {
            $ripple.remove();
        }, 600);
    }

    function addPulseAnimation($button) {
        // Add a subtle pulse animation to WhatsApp button
        setInterval(function() {
            if ($button.is(':hover')) {
                return;
            }
            
            $button.addClass('wcfb-pulse');
            setTimeout(function() {
                $button.removeClass('wcfb-pulse');
            }, 1000);
        }, 5000); // Pulse every 5 seconds
    }

    function handleButtonInteractions($container) {
        $container.find('.wcfb-button').on('click', function(e) {
            const $button = $(this);
            const href = $button.attr('href');
            
            // Add loading state
            $button.addClass('wcfb-loading');
            
            // Remove loading state after a short delay
            setTimeout(function() {
                $button.removeClass('wcfb-loading');
            }, 1000);
            
            // Track the click
            trackButtonClick($button);
            
            // For WhatsApp, ensure proper URL encoding
            if ($button.hasClass('wcfb-whatsapp') && href) {
                // The URL is already properly encoded in PHP, but we can add additional validation here
                console.log('WhatsApp button clicked:', href);
            }
            
            // For call button, handle mobile detection
            if ($button.hasClass('wcfb-call') && href) {
                console.log('Call button clicked:', href);
                
                // On desktop, show a message or open a dialog
                if (window.innerWidth > 768) {
                    e.preventDefault();
                    showCallDialog(href);
                }
            }
        });
    }

    function showCallDialog(phoneNumber) {
        const cleanNumber = phoneNumber.replace('tel:', '');
        const message = `Call ${cleanNumber}?`;
        
        if (confirm(message)) {
            window.location.href = phoneNumber;
        }
    }

    function trackButtonClicks() {
        // This function can be extended to integrate with analytics platforms
        // like Google Analytics, Facebook Pixel, etc.
    }

    function trackButtonClick($button) {
        const buttonType = $button.hasClass('wcfb-whatsapp') ? 'whatsapp' : 'call';
        
        // Log for debugging
        console.log(`Floating button clicked: ${buttonType}`);
        
        // You can add analytics tracking here
        // Example: gtag('event', 'click', { 'event_category': 'floating_button', 'event_label': buttonType });
    }

    function handleAnimations() {
        // Add entrance animation when page loads
        const $container = $('#wcfb-floating-buttons');
        
        if ($container.length) {
            // Stagger the button animations
            $container.find('.wcfb-button').each(function(index) {
                $(this).css('animation-delay', (index * 0.1) + 's');
            });
        }
    }

    // Add CSS for additional effects
    const additionalCSS = `
        <style>
        .wcfb-ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: scale(0);
            animation: wcfb-ripple-animation 0.6s linear;
            pointer-events: none;
        }
        
        @keyframes wcfb-ripple-animation {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
        
        .wcfb-pulse {
            animation: wcfb-pulse-animation 1s ease-in-out;
        }
        
        @keyframes wcfb-pulse-animation {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .wcfb-loading {
            opacity: 0.7;
            pointer-events: none;
        }
        
        .wcfb-loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            margin: -10px 0 0 -10px;
            border: 2px solid transparent;
            border-top: 2px solid currentColor;
            border-radius: 50%;
            animation: wcfb-spin 1s linear infinite;
        }
        
        @keyframes wcfb-spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        </style>
    `;
    
    $('head').append(additionalCSS);

})(jQuery);
