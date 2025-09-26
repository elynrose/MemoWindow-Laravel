<script>
document.addEventListener('DOMContentLoaded', function() {
    // Lazy loading configuration
    const config = {
        rootMargin: '50px',
        threshold: 0.1,
        fadeIn: true,
        blurEffect: true
    };

    // Create intersection observer
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                loadElement(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, config);

    // Load element function
    function loadElement(element) {
        if (element.classList.contains('lazy')) {
            // Handle lazy images
            const src = element.dataset.src;
            const srcset = element.dataset.srcset;
            
            if (src) {
                element.src = src;
                if (srcset) {
                    element.srcset = srcset;
                }
                
                // Add fade-in effect
                if (config.fadeIn) {
                    element.style.opacity = '0';
                    element.style.transition = 'opacity 0.3s ease-in-out';
                    
                    element.onload = function() {
                        element.style.opacity = '1';
                    };
                }
            }
        }
        
        if (element.classList.contains('lazy-bg')) {
            // Handle lazy background images
            const bg = element.dataset.bg;
            if (bg) {
                element.style.backgroundImage = `url(${bg})`;
                element.style.backgroundSize = 'cover';
                element.style.backgroundPosition = 'center';
                
                if (config.fadeIn) {
                    element.style.opacity = '0';
                    element.style.transition = 'opacity 0.3s ease-in-out';
                    
                    setTimeout(() => {
                        element.style.opacity = '1';
                    }, 100);
                }
            }
        }
        
        if (element.classList.contains('lazy-iframe')) {
            // Handle lazy iframes
            const src = element.dataset.src;
            if (src) {
                element.src = src;
            }
        }
        
        if (element.classList.contains('lazy-content')) {
            // Handle lazy content
            const content = element.dataset.content;
            if (content) {
                element.innerHTML = atob(content);
                
                if (config.fadeIn) {
                    element.style.opacity = '0';
                    element.style.transition = 'opacity 0.3s ease-in-out';
                    
                    setTimeout(() => {
                        element.style.opacity = '1';
                    }, 100);
                }
            }
        }
        
        if (element.classList.contains('lazy-video')) {
            // Handle lazy videos
            const src = element.dataset.src;
            if (src) {
                element.src = src;
                element.load();
            }
        }
        
        if (element.classList.contains('lazy-audio')) {
            // Handle lazy audio
            const src = element.dataset.src;
            if (src) {
                element.src = src;
                element.load();
            }
        }
    }

    // Observe all lazy elements
    const lazyElements = document.querySelectorAll('.lazy, .lazy-bg, .lazy-iframe, .lazy-content, .lazy-video, .lazy-audio');
    lazyElements.forEach(element => {
        observer.observe(element);
    });

    // Performance tracking
    let imagesLoaded = 0;
    let imagesLazyLoaded = 0;
    let startTime = performance.now();

    // Track image loads
    document.addEventListener('load', function(e) {
        if (e.target.tagName === 'IMG') {
            imagesLoaded++;
            if (e.target.classList.contains('lazy')) {
                imagesLazyLoaded++;
            }
        }
    }, true);

    // Performance metrics
    window.addEventListener('beforeunload', function() {
        const endTime = performance.now();
        const loadTime = endTime - startTime;
        
        // Store metrics in localStorage for analytics
        const metrics = {
            imagesLoaded: imagesLoaded,
            imagesLazyLoaded: imagesLazyLoaded,
            loadTime: loadTime,
            timestamp: Date.now()
        };
        
        localStorage.setItem('lazyLoadingMetrics', JSON.stringify(metrics));
    });

    // Preload critical images
    function preloadCriticalImages() {
        const criticalImages = document.querySelectorAll('img[data-preload="true"]');
        criticalImages.forEach(img => {
            const link = document.createElement('link');
            link.rel = 'preload';
            link.as = 'image';
            link.href = img.dataset.src || img.src;
            document.head.appendChild(link);
        });
    }

    // Initialize preloading
    preloadCriticalImages();

    // Handle network changes
    if ('connection' in navigator) {
        navigator.connection.addEventListener('change', function() {
            if (navigator.connection.effectiveType === 'slow-2g' || navigator.connection.effectiveType === '2g') {
                // Reduce quality for slow connections
                const images = document.querySelectorAll('.lazy');
                images.forEach(img => {
                    if (img.dataset.src) {
                        const url = new URL(img.dataset.src);
                        url.searchParams.set('quality', 'low');
                        img.dataset.src = url.toString();
                    }
                });
            }
        });
    }
});
</script>


