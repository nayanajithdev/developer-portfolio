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
            }, 220);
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

            if (!header.contains(event.target)) {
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

        if (!slider) {
            return;
        }

        var track = slider.querySelector('[data-portfolio-track]');
        var slides = slider.querySelectorAll('[data-portfolio-slide]');
        var prevButton = slider.querySelector('[data-portfolio-prev]');
        var nextButton = slider.querySelector('[data-portfolio-next]');

        if (!track || slides.length === 0 || !prevButton || !nextButton) {
            return;
        }

        var index = 0;

        function syncSlider() {
            track.style.transform = 'translateX(-' + (index * 100) + '%)';
            prevButton.disabled = index === 0;
            nextButton.disabled = index === slides.length - 1;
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

        syncSlider();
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

    initLenis();
    initMobileNav();
    syncHeaderState();
    syncHeaderVisibility();
    window.addEventListener('scroll', function () {
        syncHeaderState();
        syncHeaderVisibility();
    }, { passive: true });
    initPortfolioSlider();
    initSingleCheckboxGroups();
    initContactSelects();
    initContactForm();
});
