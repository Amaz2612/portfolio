/**
 * Scroll-animaties met IntersectionObserver: zodra een [data-reveal]-element
 * in beeld komt, krijgt het de class .is-visible (zie components/reveal.css).
 */
export function initReveal() {
    const elements = document.querySelectorAll('[data-reveal]');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Geen animaties gewenst of niet ondersteund: alles direct tonen.
    if (reduceMotion || !('IntersectionObserver' in window)) {
        elements.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    // Kaarten in hetzelfde grid komen kort na elkaar binnen (stagger-effect).
    elements.forEach((el) => {
        const siblings = [...el.parentElement.children].filter((child) => child.hasAttribute('data-reveal'));
        const index = siblings.indexOf(el);
        if (index > 0) el.style.setProperty('--reveal-delay', `${Math.min(index, 5) * 80}ms`);
    });

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target); // één keer animeren is genoeg
            });
        },
        { rootMargin: '0px 0px -10% 0px', threshold: 0.1 },
    );

    elements.forEach((el) => observer.observe(el));
}
