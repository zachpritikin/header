const nav = document.getElementById('header__nav');
const util = document.getElementById('header__util');
const searchBtn = document.querySelector('.header__util-search');
const searchInput = document.querySelector('.header__util-search-box input');
const cancelBtn = document.querySelector('.header__util-search-cancel');
let searchLocked = false;
let searchOpenScrollY = null;


function openSearch() {
if (searchLocked) 
    return; 

nav.classList.add('active');
util.classList.add('active');
searchInput.focus();
searchLocked = true;
setTimeout(() => searchLocked = false, 200);
searchOpenScrollY = window.scrollY;
}


function closeSearch() {
if (searchLocked) 
    return; 
nav.classList.remove('active');
util.classList.remove('active');
searchInput.value = '';
searchInput.blur(); // remove focus
searchLocked = true;
setTimeout(() => searchLocked = false, 200);
searchOpenScrollY = null;
}


// Open on icon click
searchBtn.addEventListener('click', (e) => {
e.preventDefault();
e.stopPropagation();
openSearch();
});

// Close on cancel button click
cancelBtn.addEventListener('click', (e) => {
e.stopPropagation();
closeSearch();
});

// Close on escape key press
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeSearch();
    }
});



// Close on outside click
/*     document.addEventListener('click', (e) => {
if (!util.contains(e.target)) {
    closeSearch();
}
}); */

// Close on scroll
window.addEventListener('scroll', () => {
if (searchOpenScrollY !== null) {
    if (Math.abs(window.scrollY - searchOpenScrollY) >= 1000) {
    closeSearch();
    }
}
});