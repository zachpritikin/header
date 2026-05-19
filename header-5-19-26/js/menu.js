
document.addEventListener('DOMContentLoaded', () => {

	const body = document.body;
	const menu = document.getElementById('menu');
	const menuToggle = document.getElementById('menu-toggle');

	const navItems = document.querySelectorAll('.nav-item');

	console.log('menuToggle element:', menuToggle);

	const state = {
		menuOpen: false,
		activePanel: null
	};


	function render() {
		menu.classList.toggle('open', state.menuOpen);
		body.style.overflow = state.menuOpen ? 'hidden' : '';
		navItems.forEach(item => {
			const isActive = item === state.activePanel;
			item.classList.toggle('is-active', isActive);
		});
	}


	function toggleMenu() {
		state.menuOpen = !state.menuOpen;
		state.activePanel = null;
		render();
	}

	function openPanel(item) {
		if (state.activePanel === item) {
			state.activePanel = null;
		} else {
			state.activePanel = item;
			state.menuOpen = true;
		}
		render();
	}

	function closePanel() {
		state.activePanel = null;
		render();
	}

	function closeMenu() {
		state.menuOpen = false;
		state.activePanel = null;
		render();
	}


	menuToggle.addEventListener('click', toggleMenu);


	navItems.forEach(item => {
		const link = item.querySelector('.nav-link');
		link.addEventListener('click', (e) => {
			e.preventDefault();
			openPanel(item);
		});
	});


	// Outside click
	document.addEventListener('click', (e) => {
		if (!state.menuOpen && !state.activePanel) 
			return;

		// allow nav interaction
		if (e.target.closest('#menu-toggle'))
			return;

		// allow nav interaction
		if (e.target.closest('.nav-link'))
			return;

		// allow panel interaction
		if (e.target.closest('.panel'))
			return;

		closeMenu();
	});


	// ESC key
	document.addEventListener('keydown', (e) => {
		if (e.key === 'Escape') 
			closeMenu();
	});




});
