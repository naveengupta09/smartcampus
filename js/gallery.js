/* =================  GALLERY PAGE - FILTER & LIGHTBOX SCRIPT  ================= */

document.addEventListener('DOMContentLoaded', () => {

    const filterBtns = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');

    if (filterBtns.length > 0 && galleryItems.length > 0) {

        /* ===== FILTER SYSTEM ===== */
        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const filterValue = btn.getAttribute('data-filter');
                galleryItems.forEach(item => {
                    if (filterValue === 'all' || item.classList.contains(filterValue)) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });

        /* ===== LIGHTBOX ===== */
        const lightbox = document.getElementById('lightbox');
        const lightboxImg = document.getElementById('lightbox-img');
        const closeBtn = lightbox.querySelector('.close');
        const prevBtn = lightbox.querySelector('.prev');
        const nextBtn = lightbox.querySelector('.next');

        let currentImageIndex = 0;
        let visibleImages = [];

        // Build list of currently visible images (respects active filter)
        const updateVisibleImages = () => {
            visibleImages = Array.from(document.querySelectorAll('.gallery-item'))
                .filter(item => item.style.display !== 'none' && item.style.display !== '')
                .map(item => item.querySelector('img').src);

            // Fallback: if no filter applied yet, all images are visible
            if (visibleImages.length === 0) {
                visibleImages = Array.from(document.querySelectorAll('.gallery-item'))
                    .map(item => item.querySelector('img').src);
            }
        };

        // Open lightbox on image click
        document.querySelectorAll('.gallery-item img').forEach(img => {
            img.addEventListener('click', (e) => {
                updateVisibleImages();
                currentImageIndex = visibleImages.indexOf(e.target.src);
                if (currentImageIndex === -1) currentImageIndex = 0;
                lightboxImg.src = visibleImages[currentImageIndex];
                lightbox.style.display = 'flex';
            });
        });

        // Close button
        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                lightbox.style.display = 'none';
            });
        }

        // Close on backdrop click (not on image or nav buttons)
        if (lightbox) {
            lightbox.addEventListener('click', (e) => {
                if (e.target !== lightboxImg && e.target !== prevBtn && e.target !== nextBtn) {
                    lightbox.style.display = 'none';
                }
            });
        }

        // Previous image
        if (prevBtn) {
            prevBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                if (visibleImages.length === 0) return;
                currentImageIndex = (currentImageIndex - 1 + visibleImages.length) % visibleImages.length;
                lightboxImg.src = visibleImages[currentImageIndex];
            });
        }

        // Next image
        if (nextBtn) {
            nextBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                if (visibleImages.length === 0) return;
                currentImageIndex = (currentImageIndex + 1) % visibleImages.length;
                lightboxImg.src = visibleImages[currentImageIndex];
            });
        }
    }
});

/* =================  END GALLERY PAGE SCRIPT  ================= */