function updateNavbarButtons() {
    const loggedInUser = localStorage.getItem('loggedInUser');
    const signInBtn = document.getElementById('signInBtn');
    const signUpBtn = document.getElementById('signUpBtn');
    const cartBtn = document.getElementById('cartBtn');
    const profileBtn = document.getElementById('profileBtn');
    if (loggedInUser) {
        signInBtn.classList.add('d-none');
        signUpBtn.classList.add('d-none');
        cartBtn.classList.remove('d-none');
        profileBtn.classList.remove('d-none');
    } else {
        signInBtn.classList.remove('d-none');
        signUpBtn.classList.remove('d-none');
        cartBtn.classList.add('d-none');
        profileBtn.classList.add('d-none');
    }
}
document.addEventListener('DOMContentLoaded', updateNavbarButtons);

// Admin functionality
function initAdmin() {
    const loggedInUser = localStorage.getItem('loggedInUser');
    const adminBtn = document.getElementById('adminBtn');
    const addNewItemBtn = document.getElementById('addNewItemBtn');
    const adminFloatingBox = document.getElementById('adminFloatingBox');
    const closeAdminBox = document.getElementById('closeAdminBox');
    const createItemBtn = document.getElementById('createItemBtn');

    if (loggedInUser) {
        const user = JSON.parse(loggedInUser);
        if (user.email === 'admin@gmail.com' && user.password === 'admin') {
            if (adminBtn) adminBtn.classList.remove('d-none');
            if (addNewItemBtn) addNewItemBtn.classList.remove('d-none');
        }
    }

    if (addNewItemBtn) {
        addNewItemBtn.addEventListener('click', () => {
            if (adminFloatingBox) adminFloatingBox.classList.toggle('d-none');
        });
    }

    if (closeAdminBox) {
        closeAdminBox.addEventListener('click', () => {
            if (adminFloatingBox) adminFloatingBox.classList.add('d-none');
        });
    }

    if (createItemBtn) {
        createItemBtn.addEventListener('click', () => {
            const gameSelectionModal = new bootstrap.Modal(document.getElementById('gameSelectionModal'));
            gameSelectionModal.show();
        });
    }

    const gameButtons = document.querySelectorAll('.list-group-item');
    gameButtons.forEach(button => {
        button.addEventListener('click', () => {
            const selectedGame = button.getAttribute('data-game');
            window.location.href = `../Shop Item/create-product.php?jogo=${encodeURIComponent(selectedGame)}`;
        });
    });
}
document.addEventListener('DOMContentLoaded', initAdmin);
