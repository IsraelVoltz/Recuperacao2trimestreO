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
            <a href="../Carrinho/shopping-cart/index.php" class="btn btn-outline-warning me-2 d-none" id="cartBtn">Go to Cart</a>
            <a href="../perfil/index.php" class="btn btn-outline-primary me-2 d-none" id="profileBtn">Profile</a>
            <a href="../Login/Login.php" class="btn btn-signin me-2" id="signInBtn">Sign In</a>
            <a href="../Login/SignUp.php" class="btn btn-signup" id="signUpBtn">Sign Up</a>
        </div>
    </div>
</nav>
<!-- Common CSS and JS -->
<link href="../assets/css/common.css" rel="stylesheet" />
<script src="../assets/js/common.js"></script>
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
