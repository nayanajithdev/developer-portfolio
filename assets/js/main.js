document.addEventListener('DOMContentLoaded', function () {
    var header = document.querySelector('.site-header');
    var mobileNavToggle = document.querySelector('[data-mobile-nav-toggle]');
    var mobileNavPanel = document.querySelector('[data-mobile-nav-panel]');
    var lastScrollY = window.scrollY;

    function initLenis() {
        if (typeof window.Lenis !== 'function') {
            return null;
        }

        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return null;
        }

        var lenis = new window.Lenis({
            autoRaf: true,
            smoothWheel: true,
            anchors: true
        });

        window.lenis = lenis;

        return lenis;
    }

    function initMobileNav() {
        if (!header || !mobileNavToggle || !mobileNavPanel) {
            return;
        }

        var closeButtons = mobileNavPanel.querySelectorAll('[data-mobile-nav-close]');
        var navLinks = mobileNavPanel.querySelectorAll('[data-mobile-nav-link]');
        var closeTimer = null;

        function syncMobileHeaderHeight() {
            document.documentElement.style.setProperty('--mobile-header-height', header.offsetHeight + 'px');
        }

        function openNav() {
            if (closeTimer !== null) {
                window.clearTimeout(closeTimer);
                closeTimer = null;
            }

            syncMobileHeaderHeight();
            mobileNavPanel.hidden = false;
            mobileNavToggle.setAttribute('aria-expanded', 'true');
            header.classList.remove('is-hidden');
            document.body.style.overflow = 'hidden';

            window.requestAnimationFrame(function () {
                window.requestAnimationFrame(function () {
                    header.classList.add('mobile-nav-open');
                });
            });
        }

        function closeNav() {
            header.classList.remove('mobile-nav-open');
            mobileNavToggle.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';

            if (closeTimer !== null) {
                window.clearTimeout(closeTimer);
            }

            closeTimer = window.setTimeout(function () {
                mobileNavPanel.hidden = true;
                closeTimer = null;
            }, 340);
        }

        mobileNavToggle.addEventListener('click', function () {
            if (header.classList.contains('mobile-nav-open')) {
                closeNav();
                return;
            }

            openNav();
        });

        closeButtons.forEach(function (button) {
            button.addEventListener('click', closeNav);
        });

        navLinks.forEach(function (link) {
            link.addEventListener('click', closeNav);
        });

        window.addEventListener('resize', function () {
            syncMobileHeaderHeight();

            if (window.innerWidth > 1080) {
                closeNav();
            }
        });

        window.addEventListener('scroll', syncMobileHeaderHeight, { passive: true });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeNav();
            }
        });

        document.addEventListener('click', function (event) {
            if (!header.classList.contains('mobile-nav-open')) {
                return;
            }

            if (!(event.target instanceof Node)) {
                return;
            }

            if (!header.contains(event.target) && !mobileNavPanel.contains(event.target)) {
                closeNav();
            }
        });

        syncMobileHeaderHeight();
    }

    function syncHeaderState() {
        if (!header) {
            return;
        }

        if (window.scrollY > 20) {
            header.classList.add('is-scrolled');
        } else {
            header.classList.remove('is-scrolled');
        }
    }

    function syncHeaderVisibility() {
        if (!header) {
            return;
        }

        var currentScrollY = window.scrollY;
        var scrollDelta = currentScrollY - lastScrollY;

        if (header.classList.contains('mobile-nav-open')) {
            header.classList.remove('is-hidden');
            lastScrollY = currentScrollY;
            return;
        }

        if (currentScrollY <= 20) {
            header.classList.remove('is-hidden');
            lastScrollY = currentScrollY;
            return;
        }

        if (scrollDelta > 6) {
            header.classList.add('is-hidden');
        } else if (scrollDelta < -6) {
            header.classList.remove('is-hidden');
        }

        lastScrollY = currentScrollY;
    }

    function initPortfolioSlider() {
        var slider = document.querySelector('[data-portfolio-slider]');
        var section;

        if (!slider) {
            return;
        }

        var track = slider.querySelector('[data-portfolio-track]');
        var frame = slider.querySelector('.portfolio-slider-frame');
        var slides = slider.querySelectorAll('[data-portfolio-slide]');
        var pagination = slider.querySelector('[data-portfolio-pagination]');
        section = slider.closest('.portfolio-section') || slider.parentElement;
        var prevButton = section ? section.querySelector('[data-portfolio-prev]') : null;
        var nextButton = section ? section.querySelector('[data-portfolio-next]') : null;

        if (!track || slides.length === 0 || !prevButton || !nextButton) {
            return;
        }

        var index = 0;
        var dots = [];
        var touchStartX = 0;
        var touchDeltaX = 0;

        function syncDots() {
            dots.forEach(function (dot, dotIndex) {
                var isActive = dotIndex === index;
                dot.classList.toggle('is-active', isActive);
                dot.setAttribute('aria-current', isActive ? 'true' : 'false');
            });
        }

        function syncSlider() {
            track.style.transform = 'translateX(-' + (index * 100) + '%)';
            prevButton.disabled = index === 0;
            nextButton.disabled = index === slides.length - 1;
            syncDots();
        }

        if (pagination) {
            slides.forEach(function (_, slideIndex) {
                var dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'portfolio-dot';
                dot.setAttribute('aria-label', 'Go to project ' + (slideIndex + 1));
                dot.setAttribute('aria-current', 'false');
                dot.addEventListener('click', function () {
                    index = slideIndex;
                    syncSlider();
                });
                pagination.appendChild(dot);
                dots.push(dot);
            });
        }

        prevButton.addEventListener('click', function () {
            if (index > 0) {
                index -= 1;
                syncSlider();
            }
        });

        nextButton.addEventListener('click', function () {
            if (index < slides.length - 1) {
                index += 1;
                syncSlider();
            }
        });

        if (frame) {
            frame.addEventListener('touchstart', function (event) {
                if (!event.touches || event.touches.length !== 1) {
                    return;
                }

                touchStartX = event.touches[0].clientX;
                touchDeltaX = 0;
            }, { passive: true });

            frame.addEventListener('touchmove', function (event) {
                if (!event.touches || event.touches.length !== 1) {
                    return;
                }

                touchDeltaX = event.touches[0].clientX - touchStartX;
            }, { passive: true });

            frame.addEventListener('touchend', function () {
                if (Math.abs(touchDeltaX) < 40) {
                    touchDeltaX = 0;
                    return;
                }

                if (touchDeltaX < 0 && index < slides.length - 1) {
                    index += 1;
                } else if (touchDeltaX > 0 && index > 0) {
                    index -= 1;
                }

                touchDeltaX = 0;
                syncSlider();
            });
        }

        syncSlider();
    }

    function initTestimonialsSlider() {
        var slider = document.querySelector('[data-testimonials-slider]');
        var reducedMotion;
        var frame;
        var track;
        var originalSlides;
        var desktopAnimationFrame = null;
        var desktopLastTime = 0;
        var desktopOffset = 0;
        var desktopLoopWidth = 0;
        var desktopPausedUntil = 0;
        var desktopSpeed = 26;
        var isDesktopDragging = false;
        var desktopDragStartX = 0;
        var desktopDragStartOffset = 0;
        var desktopDragMoved = false;
        var suppressClick = false;
        var mobileTimer = null;
        var mobileResumeTimer = null;
        var mobileSnapTimer = null;
        var mobileIndex = 0;
        var currentMode = '';

        if (!slider) {
            return;
        }

        track = slider.querySelector('[data-testimonials-track]');
        frame = slider.querySelector('.testimonials-slider-frame');
        var slides = slider.querySelectorAll('[data-testimonial-slide]');

        if (!track || !frame || slides.length === 0) {
            return;
        }

        reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        originalSlides = Array.prototype.slice.call(slides);

        function isMobileMode() {
            return window.innerWidth <= 720;
        }

        function getGap() {
            var trackStyles = window.getComputedStyle(track);
            return parseFloat(trackStyles.columnGap || trackStyles.gap || '0') || 0;
        }

        function getVisibleCount() {
            if (window.innerWidth <= 720) {
                return 1;
            }

            return 2;
        }

        function syncSlideWidths() {
            var slideWidth;

            slideWidth = frame.clientWidth;

            if (slideWidth <= 0) {
                return;
            }

            if (!isMobileMode()) {
                slideWidth = (frame.clientWidth - (getGap() * (getVisibleCount() - 1))) / getVisibleCount();
            }

            track.style.setProperty('--testimonial-slide-width', slideWidth + 'px');
        }

        function clearClones() {
            track.querySelectorAll('.testimonial-slide-clone').forEach(function (clone) {
                clone.remove();
            });
        }

        function ensureClones() {
            if (track.querySelector('.testimonial-slide-clone')) {
                return;
            }

            originalSlides.forEach(function (slide) {
                var clone = slide.cloneNode(true);
                clone.classList.add('testimonial-slide-clone');
                clone.setAttribute('aria-hidden', 'true');
                track.appendChild(clone);
            });
        }

        function getStep() {
            var firstSlide = originalSlides[0];

            if (!firstSlide) {
                return 0;
            }

            return firstSlide.getBoundingClientRect().width + getGap();
        }

        function applyDesktopTransform() {
            track.style.transform = 'translate3d(-' + desktopOffset + 'px, 0, 0)';
        }

        function measureDesktopLoopWidth() {
            var firstSlide = originalSlides[0];
            var lastSlide = originalSlides[originalSlides.length - 1];

            if (!firstSlide || !lastSlide) {
                desktopLoopWidth = 0;
                return;
            }

            desktopLoopWidth = (lastSlide.offsetLeft + lastSlide.offsetWidth) - firstSlide.offsetLeft;
        }

        function normalizeDesktopOffset() {
            if (desktopLoopWidth <= 0) {
                desktopOffset = 0;
                return;
            }

            while (desktopOffset >= desktopLoopWidth) {
                desktopOffset -= desktopLoopWidth;
            }

            while (desktopOffset < 0) {
                desktopOffset += desktopLoopWidth;
            }
        }

        function pauseDesktopFor(duration) {
            desktopPausedUntil = window.performance.now() + duration;
        }

        function desktopTick(timestamp) {
            var delta;

            if (desktopLastTime === 0) {
                desktopLastTime = timestamp;
            }

            delta = (timestamp - desktopLastTime) / 1000;
            desktopLastTime = timestamp;

            if (!isDesktopDragging && timestamp >= desktopPausedUntil) {
                desktopOffset += desktopSpeed * delta;
                normalizeDesktopOffset();
                applyDesktopTransform();
            }

            desktopAnimationFrame = window.requestAnimationFrame(desktopTick);
        }

        function stopDesktopLoop() {
            if (desktopAnimationFrame !== null) {
                window.cancelAnimationFrame(desktopAnimationFrame);
                desktopAnimationFrame = null;
            }

            desktopLastTime = 0;
        }

        function startDesktopLoop() {
            if (reducedMotion || originalSlides.length < 2) {
                return;
            }

            ensureClones();
            syncSlideWidths();
            measureDesktopLoopWidth();
            normalizeDesktopOffset();
            applyDesktopTransform();

            if (desktopAnimationFrame === null) {
                desktopAnimationFrame = window.requestAnimationFrame(desktopTick);
            }
        }

        function stopMobileAutoAdvance() {
            if (mobileTimer !== null) {
                window.clearTimeout(mobileTimer);
                mobileTimer = null;
            }

            if (mobileResumeTimer !== null) {
                window.clearTimeout(mobileResumeTimer);
                mobileResumeTimer = null;
            }
        }

        function clearMobileSnapTimer() {
            if (mobileSnapTimer !== null) {
                window.clearTimeout(mobileSnapTimer);
                mobileSnapTimer = null;
            }
        }

        function getMobileDelay(index) {
            var slide = originalSlides[index] || originalSlides[0] || null;
            var reviewText = slide ? (slide.getAttribute('data-review-text') || '') : '';
            var trimmedText = reviewText.trim();
            var wordCount = trimmedText === '' ? 0 : trimmedText.split(/\s+/).length;
            var delay = 2200 + (wordCount * 200);

            return Math.max(2500, Math.min(delay, 7000));
        }

        function goToMobileIndex(nextIndex, behavior) {
            var step = getStep();
            var maxIndex = Math.max(0, originalSlides.length - 1);

            if (step <= 0) {
                return;
            }

            if (nextIndex < 0) {
                nextIndex = 0;
            } else if (nextIndex > maxIndex) {
                nextIndex = 0;
            }

            mobileIndex = nextIndex;
            track.scrollTo({
                left: step * mobileIndex,
                behavior: behavior || 'smooth'
            });
        }

        function startMobileAutoAdvance() {
            if (reducedMotion || originalSlides.length < 2 || mobileTimer !== null) {
                return;
            }

            mobileTimer = window.setTimeout(function () {
                mobileTimer = null;
                goToMobileIndex(mobileIndex + 1, 'smooth');
                startMobileAutoAdvance();
            }, getMobileDelay(mobileIndex));
        }

        function pauseMobileAutoAdvance(duration) {
            stopMobileAutoAdvance();
            mobileResumeTimer = window.setTimeout(startMobileAutoAdvance, duration);
        }

        function snapToNearestMobileSlide() {
            var step = getStep();
            var maxIndex = Math.max(0, originalSlides.length - 1);
            var nextIndex;
            var targetLeft;

            if (currentMode !== 'mobile' || step <= 0) {
                return;
            }

            nextIndex = Math.max(0, Math.min(maxIndex, Math.round(track.scrollLeft / step)));
            targetLeft = step * nextIndex;
            mobileIndex = nextIndex;

            if (Math.abs(track.scrollLeft - targetLeft) <= 2) {
                return;
            }

            track.scrollTo({
                left: targetLeft,
                behavior: 'smooth'
            });
        }

        function scheduleMobileSnap() {
            if (currentMode !== 'mobile') {
                return;
            }

            clearMobileSnapTimer();
            mobileSnapTimer = window.setTimeout(snapToNearestMobileSlide, 140);
        }

        function activateDesktopMode() {
            currentMode = 'desktop';
            stopMobileAutoAdvance();
            clearMobileSnapTimer();
            frame.classList.remove('is-mobile-slider');
            track.scrollLeft = 0;
            startDesktopLoop();
        }

        function activateMobileMode() {
            currentMode = 'mobile';
            stopDesktopLoop();
            clearClones();
            desktopOffset = 0;
            track.style.transform = '';
            frame.classList.add('is-mobile-slider');
            syncSlideWidths();
            mobileIndex = 0;
            goToMobileIndex(0, 'auto');
            startMobileAutoAdvance();
        }

        function applyMode(force) {
            var nextMode = isMobileMode() ? 'mobile' : 'desktop';

            syncSlideWidths();

            if (!force && nextMode === currentMode) {
                if (nextMode === 'desktop') {
                    measureDesktopLoopWidth();
                    normalizeDesktopOffset();
                    applyDesktopTransform();
                } else {
                    goToMobileIndex(mobileIndex, 'auto');
                }

                return;
            }

            if (nextMode === 'mobile') {
                activateMobileMode();
            } else {
                activateDesktopMode();
            }
        }

        frame.addEventListener('mousedown', function (event) {
            if (event.button !== 0 || currentMode !== 'desktop') {
                return;
            }

            isDesktopDragging = true;
            desktopDragMoved = false;
            desktopDragStartX = event.clientX;
            desktopDragStartOffset = desktopOffset;
            frame.classList.add('is-dragging');
        });

        window.addEventListener('mousemove', function (event) {
            var deltaX;

            if (!isDesktopDragging || currentMode !== 'desktop') {
                return;
            }

            deltaX = event.clientX - desktopDragStartX;

            if (Math.abs(deltaX) > 4) {
                desktopDragMoved = true;
            }

            desktopOffset = desktopDragStartOffset - deltaX;
            normalizeDesktopOffset();
            applyDesktopTransform();
        });

        window.addEventListener('mouseup', function () {
            if (!isDesktopDragging || currentMode !== 'desktop') {
                return;
            }

            isDesktopDragging = false;
            frame.classList.remove('is-dragging');

            if (desktopDragMoved) {
                suppressClick = true;
                pauseDesktopFor(800);
            }
        });

        frame.addEventListener('click', function (event) {
            if (!suppressClick) {
                return;
            }

            event.preventDefault();
            event.stopPropagation();
            suppressClick = false;
        }, true);

        track.addEventListener('focusin', function () {
            if (currentMode === 'desktop') {
                pauseDesktopFor(1500);
            } else {
                pauseMobileAutoAdvance(4000);
            }
        });

        track.addEventListener('touchstart', function () {
            if (currentMode === 'desktop') {
                pauseDesktopFor(4000);
            } else {
                clearMobileSnapTimer();
                pauseMobileAutoAdvance(4000);
            }
        }, { passive: true });

        track.addEventListener('scroll', function () {
            var step;

            if (currentMode !== 'mobile') {
                return;
            }

            step = getStep();

            if (step <= 0) {
                return;
            }

            mobileIndex = Math.round(track.scrollLeft / step);
            scheduleMobileSnap();
        }, { passive: true });

        window.addEventListener('resize', function () {
            applyMode(false);
        });

        applyMode(true);
    }

    function initTestimonialReviewModal() {
        var modal = document.querySelector('[data-review-modal]');
        var slides = document.querySelectorAll('[data-testimonial-slide]');

        if (!modal || !slides.length) {
            return;
        }

        var modalText = modal.querySelector('[data-review-modal-text]');
        var modalName = modal.querySelector('[data-review-modal-name]');
        var modalLocation = modal.querySelector('[data-review-modal-location]');
        var modalSource = modal.querySelector('[data-review-modal-source]');
        var modalSourceLabel = modal.querySelector('[data-review-modal-source-label]');
        var modalStars = modal.querySelector('[data-review-modal-stars]');
        var modalAvatar = modal.querySelector('[data-review-modal-avatar]');
        var modalAvatarLetter = modal.querySelector('[data-review-modal-avatar-letter]');
        var closeButtons = modal.querySelectorAll('[data-review-close]');
        var wordLimit = 30;

        function buildStarsMarkup(rating) {
            var fills = [];
            var markup = '';
            var star;

            for (star = 0; star < 5; star += 1) {
                fills.push(Math.round(Math.max(0, Math.min(1, rating - star)) * 100));
            }

            fills.forEach(function (fill) {
                markup += '<span class="testimonial-star" aria-hidden="true">' +
                    '<svg class="testimonial-star-base" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' +
                        '<path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"></path>' +
                    '</svg>' +
                    '<span class="testimonial-star-fill" style="width: ' + fill + '%;">' +
                        '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' +
                            '<path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"></path>' +
                        '</svg>' +
                    '</span>' +
                '</span>';
            });

            return markup;
        }

        function openModal(slide) {
            var reviewText = slide.getAttribute('data-review-text') || '';
            var clientName = slide.getAttribute('data-review-name') || 'Client';
            var clientLocation = slide.getAttribute('data-review-location') || '';
            var sourceText = slide.getAttribute('data-review-source-text') || '';
            var sourceLink = slide.getAttribute('data-review-source-link') || '';
            var avatarLetter = slide.getAttribute('data-review-avatar-letter') || 'C';
            var avatarImage = slide.getAttribute('data-review-avatar-image') || '';
            var stars = parseFloat(slide.getAttribute('data-review-stars') || '5');

            if (modalText) {
                modalText.textContent = reviewText;
            }

            if (modalName) {
                modalName.textContent = clientName;
            }

            if (modalLocation) {
                modalLocation.textContent = clientLocation;
            }

            if (modalSource) {
                if (sourceLink !== '') {
                    modalSource.hidden = false;
                    modalSource.setAttribute('href', sourceLink);
                } else {
                    modalSource.hidden = true;
                    modalSource.setAttribute('href', '#');
                }
            }

            if (modalSourceLabel) {
                modalSourceLabel.textContent = sourceText !== '' ? sourceText : 'Source';
            }

            if (modalStars) {
                modalStars.innerHTML = buildStarsMarkup(stars);
                modalStars.setAttribute('aria-label', (slide.getAttribute('data-review-stars') || '5') + ' out of 5 stars');
            }

            if (modalAvatar) {
                if (avatarImage !== '') {
                    modalAvatar.innerHTML = '<img src="' + avatarImage.replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;') + '" alt="' + clientName.replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;') + '">';
                } else if (modalAvatarLetter) {
                    modalAvatar.innerHTML = '<span aria-hidden="true">' + avatarLetter.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;') + '</span>';
                }
            }

            modal.hidden = false;
            document.body.classList.add('has-review-modal');
        }

        function closeModal() {
            modal.hidden = true;
            document.body.classList.remove('has-review-modal');
        }

        slides.forEach(function (slide) {
            var quote = slide.querySelector('.testimonial-quote');
            var fullText = slide.getAttribute('data-review-text') || '';
            var words;
            var previewText;
            var moreButton;

            if (!quote) {
                return;
            }

            words = fullText.trim().match(/\S+/g) || [];

            if (words.length <= wordLimit) {
                return;
            }

            previewText = words.slice(0, wordLimit).join(' ');
            quote.textContent = previewText;

            moreButton = document.createElement('button');
            moreButton.className = 'testimonial-more';
            moreButton.type = 'button';
            moreButton.textContent = '...See more';
            moreButton.addEventListener('click', function (event) {
                event.preventDefault();
                openModal(slide);
            });

            quote.appendChild(moreButton);
        });

        closeButtons.forEach(function (button) {
            button.addEventListener('click', closeModal);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !modal.hidden) {
                closeModal();
            }
        });
    }

    function initSingleCheckboxGroups() {
        var checkboxes = document.querySelectorAll('[data-single-checkbox]');

        if (!checkboxes.length) {
            return;
        }

        checkboxes.forEach(function (checkbox) {
            checkbox.addEventListener('change', function () {
                if (!checkbox.checked) {
                    return;
                }

                checkboxes.forEach(function (otherCheckbox) {
                    if (otherCheckbox !== checkbox && otherCheckbox.name === checkbox.name) {
                        otherCheckbox.checked = false;
                    }
                });
            });
        });
    }

    function initContactSelects() {
        var selects = document.querySelectorAll('[data-contact-select]');

        if (!selects.length) {
            return;
        }

        function closeSelect(select) {
            var trigger = select.querySelector('[data-contact-select-trigger]');
            var menu = select.querySelector('[data-contact-select-menu]');

            select.classList.remove('is-open');
            if (trigger) {
                trigger.setAttribute('aria-expanded', 'false');
            }
            if (menu) {
                menu.hidden = true;
            }
        }

        function closeAll(except) {
            selects.forEach(function (select) {
                if (select !== except) {
                    closeSelect(select);
                }
            });
        }

        selects.forEach(function (select) {
            var hiddenInput = select.querySelector('input[type="hidden"]');
            var trigger = select.querySelector('[data-contact-select-trigger]');
            var valueLabel = select.querySelector('[data-contact-select-value]');
            var menu = select.querySelector('[data-contact-select-menu]');
            var options = select.querySelectorAll('.contact-select-option');
            var defaultLabel = valueLabel ? (valueLabel.getAttribute('data-default-label') || valueLabel.textContent || '') : '';

            if (!hiddenInput || !trigger || !valueLabel || !menu || !options.length) {
                return;
            }

            options.forEach(function (option) {
                var optionValue = option.getAttribute('data-value') || '';
                option.classList.toggle('is-selected', optionValue === hiddenInput.value && optionValue !== '');
            });

            trigger.addEventListener('click', function () {
                var isOpen = select.classList.contains('is-open');

                closeAll(select);

                if (isOpen) {
                    closeSelect(select);
                    return;
                }

                select.classList.add('is-open');
                trigger.setAttribute('aria-expanded', 'true');
                menu.hidden = false;
            });

            options.forEach(function (option) {
                option.addEventListener('click', function () {
                    var label = option.textContent || '';
                    var value = option.getAttribute('data-value') || '';

                    hiddenInput.value = value;
                    valueLabel.textContent = value !== '' ? label : defaultLabel;
                    select.classList.toggle('has-value', value !== '');

                    options.forEach(function (otherOption) {
                        otherOption.classList.toggle('is-selected', otherOption === option);
                    });

                    closeSelect(select);
                });
            });
        });

        document.addEventListener('click', function (event) {
            if (!(event.target instanceof Node)) {
                return;
            }

            selects.forEach(function (select) {
                if (!select.contains(event.target)) {
                    closeSelect(select);
                }
            });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key !== 'Escape') {
                return;
            }

            selects.forEach(closeSelect);
        });
    }

    function initContactForm() {
        var form = document.querySelector('[data-contact-form]');

        if (!form || !window.fetch) {
            return;
        }

        var feedback = form.querySelector('[data-contact-form-feedback]');
        var submitButton = form.querySelector('button[type="submit"]');
        var csrfInput = form.querySelector('input[name="_csrf"]');

        function renderFeedback(type, message) {
            if (!feedback) {
                return;
            }

            if (!message) {
                feedback.hidden = true;
                feedback.innerHTML = '';
                return;
            }

            feedback.hidden = false;
            feedback.innerHTML = '<div class="contact-form-message ' +
                (type === 'success' ? 'contact-form-message-success' : 'contact-form-message-error') +
                '">' + message.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;') + '</div>';
        }

        function resetCustomSelects() {
            var selects = form.querySelectorAll('[data-contact-select]');

            selects.forEach(function (select) {
                var hiddenInput = select.querySelector('input[type="hidden"]');
                var valueLabel = select.querySelector('[data-contact-select-value]');
                var options = select.querySelectorAll('.contact-select-option');
                var defaultLabel = valueLabel ? (valueLabel.getAttribute('data-default-label') || '') : '';

                if (hiddenInput) {
                    hiddenInput.value = '';
                }

                if (valueLabel) {
                    valueLabel.textContent = defaultLabel;
                }

                select.classList.remove('has-value', 'is-open');

                options.forEach(function (option) {
                    option.classList.remove('is-selected');
                });

                var trigger = select.querySelector('[data-contact-select-trigger]');
                var menu = select.querySelector('[data-contact-select-menu]');

                if (trigger) {
                    trigger.setAttribute('aria-expanded', 'false');
                }

                if (menu) {
                    menu.hidden = true;
                }
            });
        }

        function resetSingleCheckboxes() {
            var checkboxes = form.querySelectorAll('[data-single-checkbox]');

            checkboxes.forEach(function (checkbox) {
                checkbox.checked = false;
            });
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            var formData = new FormData(form);
            var requestUrl = form.getAttribute('action') || window.location.pathname + '#contact';
            var endpoint = requestUrl.split('#')[0] || window.location.pathname;

            if (submitButton) {
                submitButton.disabled = true;
                submitButton.classList.add('is-loading');
            }

            renderFeedback('', '');

            fetch(endpoint, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .then(function (response) {
                    return response.json()
                        .catch(function () {
                            throw new Error('Invalid server response');
                        })
                        .then(function (payload) {
                            return {
                                ok: response.ok,
                                payload: payload
                            };
                        });
                })
                .then(function (result) {
                    if (csrfInput && result.payload && typeof result.payload.csrf === 'string') {
                        csrfInput.value = result.payload.csrf;
                    }

                    if (!result.ok || !result.payload || result.payload.success !== true) {
                        renderFeedback('error', result.payload && result.payload.message ? result.payload.message : 'Could not send your inquiry right now.');
                        return;
                    }

                    form.reset();
                    resetCustomSelects();
                    resetSingleCheckboxes();
                    renderFeedback('success', result.payload.message || 'Your inquiry was sent successfully.');
                })
                .catch(function () {
                    renderFeedback('error', 'Could not send your inquiry right now. Please try again or contact me directly.');
                })
                .finally(function () {
                    if (submitButton) {
                        submitButton.disabled = false;
                        submitButton.classList.remove('is-loading');
                    }
                });
        });
    }

    function initScrollRevealText() {
        var heading = document.querySelector('[data-scroll-reveal-text]');

        if (!heading) {
            return;
        }

        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        var sourceText = heading.textContent || '';
        var words = sourceText.trim().split(/\s+/).filter(Boolean);

        if (!words.length) {
            return;
        }

        heading.classList.add('scroll-reveal-text');
        heading.textContent = '';

        var wordNodes = words.map(function (word, index) {
            var wordSpan = document.createElement('span');
            wordSpan.className = 'scroll-reveal-word';
            wordSpan.textContent = word;
            heading.appendChild(wordSpan);

            if (index < words.length - 1) {
                heading.appendChild(document.createTextNode(' '));
            }

            return wordSpan;
        });

        function updateReveal() {
            var rect = heading.getBoundingClientRect();
            var viewportHeight = window.innerHeight || document.documentElement.clientHeight || 0;
            var start = viewportHeight * 0.88;
            var end = viewportHeight * 0.24;
            var progress = (start - rect.top) / (start - end);

            progress = Math.max(0, Math.min(1, progress));

            var revealedCount = Math.round(progress * wordNodes.length);

            wordNodes.forEach(function (node, index) {
                node.classList.toggle('is-revealed', index < revealedCount);
            });
        }

        updateReveal();
        window.addEventListener('scroll', updateReveal, { passive: true });
        window.addEventListener('resize', updateReveal);
    }

    initLenis();
    initMobileNav();
    syncHeaderState();
    syncHeaderVisibility();
    window.addEventListener('scroll', function () {
        syncHeaderState();
        syncHeaderVisibility();
    }, { passive: true });
    initPortfolioSlider();
    initTestimonialsSlider();
    initTestimonialReviewModal();
    initScrollRevealText();
    initSingleCheckboxGroups();
    initContactSelects();
    initContactForm();
});
