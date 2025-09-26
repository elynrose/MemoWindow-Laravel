<style>
/* Lazy loading base styles */
.lazy {
    opacity: 0;
    transition: opacity 0.3s ease-in-out;
}

.lazy.loaded {
    opacity: 1;
}

/* Lazy background images */
.lazy-bg {
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    transition: opacity 0.3s ease-in-out;
}

.lazy-bg.loaded {
    opacity: 1;
}

/* Lazy iframes */
.lazy-iframe {
    border: none;
    transition: opacity 0.3s ease-in-out;
}

.lazy-iframe.loaded {
    opacity: 1;
}

/* Lazy content */
.lazy-content {
    transition: opacity 0.3s ease-in-out;
}

.lazy-content.loaded {
    opacity: 1;
}

/* Lazy videos */
.lazy-video {
    transition: opacity 0.3s ease-in-out;
}

.lazy-video.loaded {
    opacity: 1;
}

/* Lazy audio */
.lazy-audio {
    transition: opacity 0.3s ease-in-out;
}

.lazy-audio.loaded {
    opacity: 1;
}

/* Waveform specific styles */
.waveform {
    width: 100%;
    height: auto;
    border-radius: 4px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

/* Avatar specific styles */
.avatar {
    border-radius: 50%;
    object-fit: cover;
}

/* Responsive images */
img[data-srcset] {
    width: 100%;
    height: auto;
}

/* Skeleton loading animation */
.skeleton {
    background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
    background-size: 200% 100%;
    animation: loading 1.5s infinite;
}

@keyframes loading {
    0% {
        background-position: 200% 0;
    }
    100% {
        background-position: -200% 0;
    }
}

/* Blur effect for loading */
.lazy.blur {
    filter: blur(5px);
    transition: filter 0.3s ease-in-out;
}

.lazy.blur.loaded {
    filter: blur(0);
}

/* Fade in animation */
.fade-in {
    animation: fadeIn 0.5s ease-in-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Slide in animation */
.slide-in {
    animation: slideIn 0.5s ease-in-out;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Scale in animation */
.scale-in {
    animation: scaleIn 0.3s ease-in-out;
}

@keyframes scaleIn {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

/* Performance optimizations */
.lazy {
    will-change: opacity;
    backface-visibility: hidden;
    transform: translateZ(0);
}

/* Mobile optimizations */
@media (max-width: 768px) {
    .lazy {
        transition-duration: 0.2s;
    }
    
    .waveform {
        height: 60px;
    }
    
    .avatar {
        width: 32px;
        height: 32px;
    }
}

/* High DPI displays */
@media (-webkit-min-device-pixel-ratio: 2), (min-resolution: 192dpi) {
    .lazy {
        image-rendering: -webkit-optimize-contrast;
        image-rendering: crisp-edges;
    }
}

/* Reduced motion preferences */
@media (prefers-reduced-motion: reduce) {
    .lazy,
    .lazy-bg,
    .lazy-iframe,
    .lazy-content,
    .lazy-video,
    .lazy-audio {
        transition: none;
    }
    
    .fade-in,
    .slide-in,
    .scale-in {
        animation: none;
    }
}

/* Dark mode support */
@media (prefers-color-scheme: dark) {
    .skeleton {
        background: linear-gradient(90deg, #2a2a2a 25%, #3a3a3a 50%, #2a2a2a 75%);
    }
}

/* Print styles */
@media print {
    .lazy,
    .lazy-bg,
    .lazy-iframe,
    .lazy-content,
    .lazy-video,
    .lazy-audio {
        opacity: 1 !important;
        transition: none !important;
    }
}
</style>


