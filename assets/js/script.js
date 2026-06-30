(() => {
    'use strict';

    const header = document.getElementById('site-header');
    const menuButton = document.querySelector('.menu-toggle');
    const navigation = document.getElementById('primary-navigation');
    const dropdown = document.querySelector('.nav-dropdown');
    const dropdownButton = document.querySelector('.dropdown-toggle');

    const closeMenu = () => {
        if (!menuButton || !navigation) return;
        menuButton.setAttribute('aria-expanded', 'false');
        menuButton.setAttribute('aria-label', 'Open navigation menu');
        navigation.classList.remove('open');
        document.body.classList.remove('menu-open');
    };

    menuButton?.addEventListener('click', () => {
        const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
        menuButton.setAttribute('aria-expanded', String(!isOpen));
        menuButton.setAttribute('aria-label', isOpen ? 'Open navigation menu' : 'Close navigation menu');
        navigation?.classList.toggle('open', !isOpen);
        document.body.classList.toggle('menu-open', !isOpen);
    });

    dropdownButton?.addEventListener('click', (event) => {
        event.stopPropagation();
        const isOpen = dropdown?.classList.toggle('open') ?? false;
        dropdownButton.setAttribute('aria-expanded', String(isOpen));
    });

    document.addEventListener('click', (event) => {
        if (dropdown && !dropdown.contains(event.target)) {
            dropdown.classList.remove('open');
            dropdownButton?.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        dropdown?.classList.remove('open');
        dropdownButton?.setAttribute('aria-expanded', 'false');
        closeMenu();
        menuButton?.focus();
    });

    navigation?.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeMenu));
    const desktopNavigation = window.matchMedia('(min-width: 901px)');
    const handleNavigationBreakpoint = (event) => {
        if (event.matches) closeMenu();
    };
    desktopNavigation.addEventListener?.('change', handleNavigationBreakpoint);

    const updateHeader = () => header?.classList.toggle('scrolled', window.scrollY > 12);
    updateHeader();
    let headerFrame = 0;
    window.addEventListener('scroll', () => {
        if (headerFrame) return;
        headerFrame = window.requestAnimationFrame(() => {
            updateHeader();
            headerFrame = 0;
        });
    }, { passive: true });

    document.querySelectorAll('[data-current-year]').forEach((element) => {
        element.textContent = String(new Date().getFullYear());
    });

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const compactViewport = window.matchMedia('(max-width: 768px)').matches;
    const observer = !reduceMotion && !compactViewport && 'IntersectionObserver' in window
        ? new IntersectionObserver((entries, revealObserver) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('visible');
                revealObserver.unobserve(entry.target);
            });
        }, { threshold: 0.12 })
        : null;

    document.querySelectorAll('.reveal').forEach((element) => {
        if (observer) observer.observe(element);
        else element.classList.add('visible');
    });

    const filterButtons = document.querySelectorAll('[data-knowledge-filter]');
    const knowledgeCards = document.querySelectorAll('[data-platform]');
    filterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const filter = button.dataset.knowledgeFilter;
            filterButtons.forEach((item) => item.classList.toggle('active', item === button));
            knowledgeCards.forEach((card) => {
                card.hidden = filter !== 'All' && card.dataset.platform !== filter;
            });
        });
    });

    const setProductDisclosureHeight = (card) => {
        const content = card.querySelector('[data-product-disclosure-content]');
        if (!content) return;
        content.style.setProperty('--expanded-height', `${content.scrollHeight}px`);
    };

    document.querySelectorAll('[data-product-disclosure]').forEach(setProductDisclosureHeight);
    window.addEventListener('resize', () => {
        document.querySelectorAll('[data-product-disclosure]').forEach(setProductDisclosureHeight);
    }, { passive: true });

    document.addEventListener('click', (event) => {
        const toggle = event.target.closest('[data-product-disclosure-toggle]');
        if (!toggle) return;

        const card = toggle.closest('[data-product-disclosure]');
        if (!card) return;

        const isAlreadyExpanded = card.classList.contains('is-expanded');
        document.querySelectorAll('[data-product-disclosure].is-expanded').forEach((openCard) => {
            if (openCard === card) return;
            openCard.classList.remove('is-expanded');
            const openToggle = openCard.querySelector('[data-product-disclosure-toggle]');
            openToggle?.setAttribute('aria-expanded', 'false');
            if (openToggle) openToggle.textContent = 'View More';
        });

        setProductDisclosureHeight(card);
        const expanded = isAlreadyExpanded ? false : card.classList.toggle('is-expanded');
        if (isAlreadyExpanded) card.classList.remove('is-expanded');
        toggle.textContent = expanded ? 'View Less' : 'View More';
        toggle.setAttribute('aria-expanded', String(expanded));
    });

    const subscriptionModal = document.querySelector('[data-subscription-modal]');
    const subscriptionDialog = subscriptionModal?.querySelector('.subscription-modal__dialog');
    const subscriptionFirstField = subscriptionModal?.querySelector('input, select, textarea, button');
    let subscriptionTrigger = null;

    const closeSubscriptionModal = () => {
        if (!subscriptionModal) return;
        subscriptionModal.hidden = true;
        document.body.classList.remove('menu-open');
        subscriptionTrigger?.focus({ preventScroll: true });
    };

    document.querySelectorAll('[data-subscription-modal-open]').forEach((button) => {
        button.addEventListener('click', () => {
            if (!subscriptionModal) return;
            subscriptionTrigger = button;
            subscriptionModal.hidden = false;
            document.body.classList.add('menu-open');
            window.setTimeout(() => {
                subscriptionDialog?.focus({ preventScroll: true });
                subscriptionFirstField?.focus({ preventScroll: true });
            }, 0);
        });
    });

    subscriptionModal?.querySelectorAll('[data-subscription-modal-close]').forEach((button) => {
        button.addEventListener('click', closeSubscriptionModal);
    });

    document.querySelectorAll('[data-terms-checkbox]').forEach((checkbox) => {
        const message = 'Please accept the Terms & Conditions before submitting.';
        checkbox.addEventListener('invalid', () => {
            checkbox.setCustomValidity(message);
        });
        checkbox.addEventListener('change', () => {
            checkbox.setCustomValidity(checkbox.checked ? '' : message);
        });
        checkbox.addEventListener('input', () => {
            checkbox.setCustomValidity(checkbox.checked ? '' : message);
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && subscriptionModal && !subscriptionModal.hidden) {
            closeSubscriptionModal();
        }
    });

    document.querySelectorAll('[data-demo-form]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            if (!form.reportValidity()) return;
            const notice = form.querySelector('.form-notice');
            notice?.classList.add('show');
            notice?.setAttribute('role', 'status');
            form.reset();
            window.setTimeout(() => notice?.classList.remove('show'), 6500);
        });
    });
})();
