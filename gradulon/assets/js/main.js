(() => {
	const toggle = document.querySelector('[data-menu-toggle]');
	const panel = document.querySelector('[data-mobile-nav]');
	if (!toggle || !panel) return;

	const setOpen = (open) => {
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		panel.hidden = !open;
		document.body.classList.toggle('nav-open', open);
	};

	toggle.addEventListener('click', () => {
		const open = toggle.getAttribute('aria-expanded') !== 'true';
		setOpen(open);
	});

	panel.querySelectorAll('a').forEach((link) => {
		link.addEventListener('click', () => setOpen(false));
	});
})();
