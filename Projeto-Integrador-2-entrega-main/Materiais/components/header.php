<!-- Navigation-->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid px-4 px-lg-5">
        <a class="navbar-brand d-flex align-items-center" href="../Shop Homepage/index.php">
            <img src="../Shop Homepage/Logo-Site.png" alt="Logo" style="height:48px; margin-right:16px;">
            <span class="fw-bold">MMORPG Item Shop</span>
        </a>
        <form class="d-flex mx-auto position-relative" style="max-width:400px; width:100%;">
            <input class="form-control me-2" type="search" id="searchInput" placeholder="Buscar itens ou jogos..." autocomplete="off">
            <ul class="list-group position-absolute w-100" id="autocompleteList" style="top:100%; z-index:10;"></ul>
        </form>
        <div id="navbar-buttons" class="d-flex">
            <style>
                .btn-signin {
                    background-color: #28a745;
                    color: white;
                    border: none;
                    padding: 0.375rem 0.75rem;
                    border-radius: 0.375rem;
                    transition: background-color 0.3s ease;
                }
                .btn-signin:hover {
                    background-color: #218838;
                    color: white;
                }
                .btn-signup {
                    background-color: #dc3545;
                    color: white;
                    border: none;
                    padding: 0.375rem 0.75rem;
                    border-radius: 0.375rem;
                    transition: background-color 0.3s ease;
                }
                .btn-signup:hover {
                    background-color: #c82333;
                    color: white;
                }
            </style>
            <a href="../Carrinho/shopping-cart/index.php" class="btn btn-outline-warning me-2 d-none" id="cartBtn">Go to Cart</a>
            <a href="../perfil/index.php" class="btn btn-outline-primary me-2 d-none" id="profileBtn">Profile</a>
            <a href="../Login/Login.php" class="btn btn-signin me-2" id="signInBtn">Sign In</a>
            <a href="../Login/SignUp.php" class="btn btn-signup" id="signUpBtn">Sign Up</a>
            <script>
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
            </script>
        </div>
    </div>
</nav>
<!-- Header-->
<header class="bg-dark py-5">
    <div class="container px-4 px-lg-5 my-5">
        <div class="text-center text-white">
            <h1 class="header-title">Game Trade Center</h1>
            <p class="header-text">Bem-vindo à sua loja online de itens para jogos MMORPG!</p>
            <p class="header-text">Aqui você encontra os melhores preços de moedas para os principais jogos do gênero, como World of Warcraft, Final Fantasy XIV, Runescape e muito mais.</p>
        </div>
    </div>
</header>
