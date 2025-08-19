<script>
    document.addEventListener('DOMContentLoaded', () => {
        // ─── Menu open/close ─────────────────────────
        const openMenu = document.getElementById('open-menu');
        const closeMenu = document.getElementById('close-menu');
        const navContainer = document.getElementById('nav-container');
        if (openMenu && closeMenu && navContainer) {
            openMenu.addEventListener('click', () => navContainer.classList.add('open'));
            closeMenu.addEventListener('click', () => navContainer.classList.remove('open'));
        }

        // ─── Scroll‑reveal ────────────────────────────
        const reveals = document.querySelectorAll('.reveal');
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        reveals.forEach(el => observer.observe(el));

        // ─── Header dropdown: open on 1st click, navigate on 2nd ─────────────────
        document.querySelectorAll('.dropdown > a').forEach(link => {
            link.addEventListener('click', e => {
                const parent = link.parentElement;
                // if submenu is closed, open it and prevent navigation
                if (!parent.classList.contains('open')) {
                    e.preventDefault();
                    parent.classList.add('open');
                }
                // if it's already open, do nothing here and allow the <a> to follow href
            });
        });

        // ─── Footer dropdown: toggle only on mobile ────────────────────────────

        if (window.innerWidth <= 768) {
            document.querySelectorAll('.footer-dropdown > a').forEach(link => {
                link.addEventListener('click', e => {
                    const parent = link.parentElement;
                    if (!parent.classList.contains('open')) {
                        // first tap: open submenu
                        e.preventDefault();
                        parent.classList.add('open');
                    }
                    // second tap: allow the <a> to navigate
                });
            });
        }

    });

    const nav = document.querySelector('.navbar');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            nav.classList.add('scrolled');
        } else {
            nav.classList.remove('scrolled');
        }
    });
</script>
