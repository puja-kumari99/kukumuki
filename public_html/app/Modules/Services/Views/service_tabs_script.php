<script>
    // Section tabs: stay under the sticky header and mark the section being read
    (() => {
        const tabs = document.querySelector('.svc-tabs');
        const header = document.querySelector('.site-header');
        if (!tabs || !header) return;

        const list = tabs.querySelector('.svc-tabs__list');
        const links = [...list.querySelectorAll('a')];
        // On city pages the quick-link strip is also fixed under the header, so the tabs sit below both
        const bar = document.querySelector('.service-bar--fixed');
        const update = () => {
            const top = header.offsetHeight + (bar ? bar.offsetHeight : 0);
            document.documentElement.style.setProperty('--header-h', top + 'px');
            const line = top + tabs.offsetHeight + 40;
            let current = links[0];
            links.forEach((link) => {
                const section = document.querySelector(link.hash);
                if (section.getBoundingClientRect().top <= line) current = link;
            });
            if (current.classList.contains('is-active')) return;
            links.forEach((link) => link.classList.toggle('is-active', link === current));
            // Scroll only the tab row so the active tab stays visible on phones
            list.scrollTo({ left: current.offsetLeft - list.offsetLeft - 24, behavior: 'smooth' });
        };
        window.addEventListener('scroll', update, { passive: true });
        window.addEventListener('resize', update);
        update();
    })();
</script>
