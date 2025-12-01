// Common JavaScript utilities

function updateNavbarButtons() {
    const signInBtn = document.getElementById('signInBtn');
    const signUpBtn = document.getElementById('signUpBtn');
    const cartBtn = document.getElementById('cartBtn');
    const profileBtn = document.getElementById('profileBtn');
    
    const loggedInUser = localStorage.getItem('loggedInUser');
    
    if (loggedInUser) {
        if (signInBtn) signInBtn.classList.add('d-none');
        if (signUpBtn) signUpBtn.classList.add('d-none');
        if (cartBtn) cartBtn.classList.remove('d-none');
        if (profileBtn) profileBtn.classList.remove('d-none');
    } else {
        if (signInBtn) signInBtn.classList.remove('d-none');
        if (signUpBtn) signUpBtn.classList.remove('d-none');
        if (cartBtn) cartBtn.classList.add('d-none');
        if (profileBtn) profileBtn.classList.add('d-none');
    }
}

// Call on page load
document.addEventListener('DOMContentLoaded', () => {
    updateNavbarButtons();
});

// Update on page focus (in case user logged in from another tab)
window.addEventListener('focus', () => {
    updateNavbarButtons();
});
