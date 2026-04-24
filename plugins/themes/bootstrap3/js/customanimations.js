(function () {
    var elements = Array.prototype.slice.call(document.querySelectorAll('[data-aos]'));

    if (!elements.length) {
        return;
    }

    var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!('IntersectionObserver' in window) || prefersReducedMotion) {
        elements.forEach(function (element) {
            element.classList.add('aos-animate');
        });
        return;
    }

    var observer = new IntersectionObserver(function (entries, obs) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('aos-animate');
                obs.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.2
    });

    elements.forEach(function (element) {
        observer.observe(element);
    });
})();












