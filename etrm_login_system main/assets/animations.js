(() => {
    const start = () => {
        const toggle = document.getElementById('toggle');
        if (toggle) {
            toggle.addEventListener('click', () => {
                const password = document.getElementById('password');
                password.type = password.type === 'password' ? 'text' : 'password';
                toggle.textContent = password.type === 'password' ? 'Show' : 'Hide';
            });
        }

        document.querySelectorAll('form').forEach((form) => {
            form.addEventListener('submit', (event) => {
                const button = event.submitter || form.querySelector('button[type="submit"], input[type="submit"]');
                if (!button || button.disabled) return;

                button.disabled = true;
                button.setAttribute('aria-busy', 'true');
                button.classList.add('is-loading');

                const spinner = document.createElement('span');
                spinner.className = 'loading-spinner';
                spinner.setAttribute('aria-hidden', 'true');
                button.textContent = '';
                button.append(spinner, document.createTextNode(button.dataset.loadingText || 'Processing...'));
            });
        });

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        const animateIn = (selector, options = {}) => {
            document.querySelectorAll(selector).forEach((element, index) => {
                if (options.limit && index >= options.limit) return;
                element.animate(
                    [
                        { opacity: 0, transform: options.from || 'translateY(18px)' },
                        { opacity: 1, transform: 'translateY(0)' }
                    ],
                    {
                        duration: options.duration || 650,
                        delay: (options.delay || 0) + index * (options.stagger || 100),
                        easing: 'cubic-bezier(.2,.7,.2,1)',
                        fill: 'both'
                    }
                );
            });
        };

        animateIn('.brand, .mobile-brand', { duration: 500, from: 'translateY(-12px)' });
        animateIn('.hero', { delay: 120, duration: 700 });
        animateIn('.preview', { delay: 280, duration: 700 });
        animateIn('.card', { delay: 120, duration: 700, from: 'translateY(22px) scale(.98)' });

        animateIn('.topbar', { duration: 450, from: 'translateY(-12px)' });
        animateIn('.sidebar .nav-link, .sidebar a', { delay: 120, duration: 450, stagger: 45, from: 'translateX(-12px)' });
        animateIn('.welcome', { delay: 100, duration: 600 });
        animateIn('.stat-card', { delay: 220, duration: 550, stagger: 90 });
        animateIn('.content-grid .panel', { delay: 450, duration: 600, stagger: 120 });
        animateIn('.main > .panel', { delay: 280, duration: 550, stagger: 130 });
        animateIn('.main > .success, .main > .error', { delay: 180, duration: 450 });
        animateIn('.table-wrap tbody tr', { delay: 420, duration: 400, stagger: 35, from: 'translateY(8px)', limit: 8 });

        document.querySelectorAll('.stat-card h2, .count').forEach((counter) => {
            const match = counter.textContent.trim().match(/^(.*?)(\d+)$/);
            if (!match) return;
            const target = Number(match[2]);
            if (!Number.isSafeInteger(target) || target < 0) return;

            const duration = 800;
            const startedAt = performance.now();
            const update = (now) => {
                const progress = Math.min((now - startedAt) / duration, 1);
                counter.textContent = match[1] + Math.round(target * progress);
                if (progress < 1) requestAnimationFrame(update);
            };
            requestAnimationFrame(update);
        });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start, { once: true });
    } else {
        start();
    }
})();
