
document.addEventListener('DOMContentLoaded', () => {

	const body = document.body;
	const menu = document.getElementById('header-menu');
	const menuToggle = document.getElementById('header-menu-toggle');

	const navItems = [...document.querySelectorAll('.header__nav-item')].map(navItem => {
		return {
			navItem,
			button: navItem.querySelector('.header__nav-button')
		};
	});


	const state = {
		menuOpen: false,
		activeIndex: null
	};


	function render() {
		menu.classList.toggle('open', state.menuOpen);

		body.style.overflow = state.menuOpen ? 'hidden' : '';

		navItems.forEach(({ navItem, button }, index) => {
			const isActive = index === state.activeIndex;

			navItem.classList.toggle('is-active', isActive);

			if (button) {
				button.setAttribute('aria-expanded', isActive);
			}
		});
	}



	function toggleMenu() {
		state.menuOpen = !state.menuOpen;
		state.activeIndex = null;
		render();
	}

	function togglePanel(item) {
		if (state.activeIndex === item) {
			state.activeIndex = null;
		} else {
			state.activeIndex = item;
			state.menuOpen = true;
		}
		render();
	}

	function closePanel() {
		state.activeIndex = null;
		render();
	}

	function closeMenu() {
		state.menuOpen = false;
		state.activeIndex = null;
		render();
	}


	menuToggle.addEventListener('click', toggleMenu);

	navItems.forEach(({ navItem, button }, index) => {
		if (!button) return;
		button.addEventListener('click', (e) => {
			e.preventDefault();
			e.stopPropagation();
			togglePanel(index);
		});
	});



	// Outside click
	document.addEventListener('click', (e) => {
		if (!state.menuOpen && !state.activeIndex) 
			return;

		// allow nav interaction
		if (e.target.closest('#header-menu-toggle'))
			return;

		// allow nav interaction
		if (e.target.closest('.header__nav-button'))
			return;

		// allow panel interaction
		if (e.target.closest('.header__panel'))
			return;

		closeMenu();
	});


	// ESC key
	document.addEventListener('keydown', (e) => {
		if (e.key === 'Escape') 
			closeMenu();
	});




});
