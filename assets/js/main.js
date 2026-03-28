document.addEventListener('DOMContentLoaded', function () {
    var header = document.querySelector('.site-header');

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
            var defaultLabel = valueLabel ? valueLabel.textContent : '';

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

    syncHeaderState();
    window.addEventListener('scroll', syncHeaderState, { passive: true });
    initPortfolioSlider();
    initSingleCheckboxGroups();
    initContactSelects();
});
