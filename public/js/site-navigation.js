(() => {
    const header = document.querySelector('.site-header');
    const menuButton = header.querySelector('.site-menu-toggle');
    const navigation = header.querySelector('#site-navigation');
    const desktop = window.matchMedia('(min-width: 992px)');
    const dropdowns = Array.from(header.querySelectorAll('.site-dropdown'), element => ({
        element,
        button: element.querySelector('button[aria-controls]'),
        submenu: element.querySelector('.site-submenu'),
        openedBy: null,
    }));

    const setDropdown = (dropdown, openedBy = null) => {
        dropdown.openedBy = openedBy;
        const open = openedBy !== null;
        dropdown.element.classList.toggle('is-submenu-open', open);
        dropdown.button.setAttribute('aria-expanded', String(open));
    };

    const setNavigation = open => {
        navigation.classList.toggle('is-open', open);
        menuButton.setAttribute('aria-expanded', String(open));
        menuButton.setAttribute('aria-label', open ? menuButton.dataset.closeLabel : menuButton.dataset.openLabel);
    };

    const closeDropdowns = except => {
        dropdowns.forEach(dropdown => {
            if (dropdown !== except) setDropdown(dropdown);
        });
    };

    dropdowns.forEach(dropdown => {
        dropdown.button.addEventListener('click', () => {
            const openedBy = dropdown.openedBy === 'button' ? null : 'button';
            if (!navigation.contains(dropdown.element)) setNavigation(false);
            closeDropdowns(dropdown);
            setDropdown(dropdown, openedBy);
        });

        dropdown.element.addEventListener('pointerenter', event => {
            if (!desktop.matches || event.pointerType !== 'mouse' || dropdown.openedBy) return;
            if (dropdowns.some(item => item.submenu.contains(document.activeElement))) return;

            closeDropdowns(dropdown);
            setDropdown(dropdown, 'hover');
        });

        dropdown.element.addEventListener('pointerleave', event => {
            if (event.pointerType === 'mouse' && dropdown.openedBy === 'hover' && !dropdown.submenu.contains(document.activeElement)) {
                setDropdown(dropdown);
            }
        });

        dropdown.element.addEventListener('focusout', event => {
            if (!dropdown.element.contains(event.relatedTarget)) setDropdown(dropdown);
        });
    });

    menuButton.addEventListener('click', () => {
        closeDropdowns();
        setNavigation(menuButton.getAttribute('aria-expanded') !== 'true');
    });

    document.addEventListener('click', event => {
        if (!header.contains(event.target)) {
            closeDropdowns();
            setNavigation(false);
        } else if (!event.target.closest('.site-dropdown')) {
            closeDropdowns();
            if (!event.target.closest('.site-menu-toggle') && !navigation.contains(event.target)) setNavigation(false);
        }
    });

    document.addEventListener('keydown', event => {
        if (event.key !== 'Escape' || event.defaultPrevented) return;

        const activeDropdown = dropdowns.find(dropdown => dropdown.openedBy);
        if (activeDropdown) {
            const returnFocus = activeDropdown.element.contains(document.activeElement);
            setDropdown(activeDropdown);
            if (returnFocus) activeDropdown.button.focus();
        } else if (menuButton.getAttribute('aria-expanded') === 'true') {
            const returnFocus = navigation.contains(document.activeElement);
            setNavigation(false);
            if (returnFocus) menuButton.focus();
        }
    });

    const resetMenu = () => {
        closeDropdowns();
        setNavigation(false);
    };

    if (desktop.addEventListener) desktop.addEventListener('change', resetMenu);
    else desktop.addListener(resetMenu);
})();

