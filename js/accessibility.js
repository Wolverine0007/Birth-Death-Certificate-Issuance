/**
 * Accessibility utilities for Government Portal
 * Font size toggle, high contrast mode, with localStorage persistence
 */
(function() {
    'use strict';

    function changeFontSize(size) {
        var html = document.documentElement;
        html.classList.remove('font-small', 'font-normal', 'font-large');
        html.classList.add('font-' + size);
        try { localStorage.setItem('gov_font_size', size); } catch(e) {}
        updateFontButtons(size);
    }

    function toggleHighContrast() {
        var html = document.documentElement;
        var isHC = html.classList.toggle('high-contrast');
        try { localStorage.setItem('gov_high_contrast', isHC ? '1' : '0'); } catch(e) {}
        var btn = document.getElementById('hcToggle');
        if (btn) btn.classList.toggle('active', isHC);
    }

    function updateFontButtons(size) {
        document.querySelectorAll('.a11y-font-btn').forEach(function(btn) {
            btn.classList.toggle('active', btn.dataset.size === size);
        });
    }

    function init() {
        try {
            var savedSize = localStorage.getItem('gov_font_size');
            if (savedSize) {
                document.documentElement.classList.add('font-' + savedSize);
                updateFontButtons(savedSize);
            }
            var savedHC = localStorage.getItem('gov_high_contrast');
            if (savedHC === '1') {
                document.documentElement.classList.add('high-contrast');
                var btn = document.getElementById('hcToggle');
                if (btn) btn.classList.add('active');
            }
        } catch(e) {}
    }

    // Expose globally
    window.changeFontSize = changeFontSize;
    window.toggleHighContrast = toggleHighContrast;

    // Init on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
