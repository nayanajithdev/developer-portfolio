document.addEventListener('DOMContentLoaded', () => {
    const initActionMenus = () => {
        const menus = Array.from(document.querySelectorAll('.admin-actions-menu'));

        if (menus.length === 0) {
            return;
        }

        let activeMenu = null;

        const positionMenu = (toggle, menu) => {
            const gap = 8;
            const viewportPadding = 8;
            const rect = toggle.getBoundingClientRect();

            menu.style.left = '0px';
            menu.style.top = '0px';

            const menuWidth = menu.offsetWidth;
            const menuHeight = menu.offsetHeight;

            let left = rect.right - menuWidth;
            let top = rect.bottom + gap;

            if (left < viewportPadding) {
                left = viewportPadding;
            }

            if (left + menuWidth > window.innerWidth - viewportPadding) {
                left = window.innerWidth - menuWidth - viewportPadding;
            }

            if (top + menuHeight > window.innerHeight - viewportPadding) {
                const aboveTop = rect.top - menuHeight - gap;
                top = aboveTop >= viewportPadding ? aboveTop : Math.max(viewportPadding, window.innerHeight - menuHeight - viewportPadding);
            }

            menu.style.left = `${left}px`;
            menu.style.top = `${top}px`;
        };

        const closeMenu = (menuWrap) => {
            if (!menuWrap) {
                return;
            }

            const toggle = menuWrap.querySelector('[data-actions-toggle]');
            const menu = menuWrap.querySelector('.admin-actions-list');

            menuWrap.classList.remove('is-open');
            toggle?.setAttribute('aria-expanded', 'false');

            if (menu) {
                menu.hidden = true;
                menu.style.left = '';
                menu.style.top = '';
            }

            if (activeMenu === menuWrap) {
                activeMenu = null;
            }
        };

        const openMenu = (menuWrap) => {
            const toggle = menuWrap.querySelector('[data-actions-toggle]');
            const menu = menuWrap.querySelector('.admin-actions-list');

            if (!toggle || !menu) {
                return;
            }

            if (activeMenu && activeMenu !== menuWrap) {
                closeMenu(activeMenu);
            }

            menu.hidden = false;
            menuWrap.classList.add('is-open');
            toggle.setAttribute('aria-expanded', 'true');
            positionMenu(toggle, menu);
            activeMenu = menuWrap;
        };

        menus.forEach((menuWrap) => {
            const toggle = menuWrap.querySelector('[data-actions-toggle]');

            if (!toggle) {
                return;
            }

            toggle.addEventListener('click', (event) => {
                event.preventDefault();

                if (menuWrap.classList.contains('is-open')) {
                    closeMenu(menuWrap);
                    return;
                }

                openMenu(menuWrap);
            });
        });

        document.addEventListener('click', (event) => {
            if (!(event.target instanceof Node)) {
                return;
            }

            if (activeMenu && !activeMenu.contains(event.target)) {
                closeMenu(activeMenu);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && activeMenu) {
                closeMenu(activeMenu);
            }
        });

        window.addEventListener('resize', () => {
            if (!activeMenu) {
                return;
            }

            const toggle = activeMenu.querySelector('[data-actions-toggle]');
            const menu = activeMenu.querySelector('.admin-actions-list');

            if (toggle && menu && !menu.hidden) {
                positionMenu(toggle, menu);
            }
        });

        window.addEventListener('scroll', () => {
            if (!activeMenu) {
                return;
            }

            const toggle = activeMenu.querySelector('[data-actions-toggle]');
            const menu = activeMenu.querySelector('.admin-actions-list');

            if (toggle && menu && !menu.hidden) {
                positionMenu(toggle, menu);
            }
        }, true);
    };

    const initRichTextEditors = () => {
        if (typeof window.Quill !== 'function') {
            return;
        }

        const editors = Array.from(document.querySelectorAll('[data-rich-text-editor]'));

        editors.forEach((editorElement) => {
            const input = editorElement.parentElement?.querySelector('[data-rich-text-input]');
            const shell = editorElement.closest('[data-rich-text-shell]');
            const form = editorElement.closest('form');

            if (!(input instanceof HTMLTextAreaElement) || !(form instanceof HTMLFormElement) || !(shell instanceof HTMLElement)) {
                return;
            }

            const quill = new window.Quill(editorElement, {
                theme: 'snow',
                modules: {
                    toolbar: [
                        [{ header: [2, 3, false] }],
                        ['bold', 'italic'],
                        [{ list: 'ordered' }, { list: 'bullet' }],
                        ['link'],
                        ['clean']
                    ]
                }
            });

            const toolbar = quill.getModule('toolbar')?.container;

            if (toolbar instanceof HTMLElement) {
                shell.insertBefore(toolbar, editorElement);
            }

            const setInitialContent = input.value.trim();

            if (setInitialContent !== '') {
                quill.root.innerHTML = setInitialContent;
            }

            form.addEventListener('submit', () => {
                const html = quill.root.innerHTML.trim();
                const text = quill.getText().trim();
                input.value = text === '' ? '' : html;
            });
        });
    };

    initActionMenus();
    initRichTextEditors();
});
