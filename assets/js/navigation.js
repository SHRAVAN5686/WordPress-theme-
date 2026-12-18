
/**
 * VeerPath Master Theme Navigation
 */

(function () {
    'use strict';

    const toggle = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('.primary-navigation');

    if (!toggle || !navigation) {
        return;
    }

    toggle.addEventListener('click', function () {
        const isOpen = navigation.classList.toggle('is-open');

        toggle.setAttribute(
            'aria-expanded',
            isOpen ? 'true' : 'false'
        );
    });

    navigation.addEventListener('click', function (event) {
        if (event.target.closest('a')) {
            navigation.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            navigation.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
        }
    });

})();
