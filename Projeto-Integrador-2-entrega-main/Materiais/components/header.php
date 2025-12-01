<!-- Navigation-->
<?php
// Calcular o caminho correto da logo
$currentFile = __FILE__; // /components/header.php
$materiaisPath = dirname(dirname($currentFile)); // /Materiais
$logoRelativePath = '/Projeto-Integrador-2-entrega-main-20250831T112205Z-1-001/Recuperacao2trimestreO/Projeto-Integrador-2-entrega-main/Materiais/Shop Homepage/Logo-Site.png';
$homepageUrl = '/Projeto-Integrador-2-entrega-main-20250831T112205Z-1-001/Recuperacao2trimestreO/Projeto-Integrador-2-entrega-main/Materiais/Shop Homepage/index.php';
$carrinhoUrl = '/Projeto-Integrador-2-entrega-main-20250831T112205Z-1-001/Recuperacao2trimestreO/Projeto-Integrador-2-entrega-main/Materiais/Carrinho/shopping-cart/index.php';
$perfilUrl = '/Projeto-Integrador-2-entrega-main-20250831T112205Z-1-001/Recuperacao2trimestreO/Projeto-Integrador-2-entrega-main/Materiais/Perfil/index.php';
$loginUrl = '/Projeto-Integrador-2-entrega-main-20250831T112205Z-1-001/Recuperacao2trimestreO/Projeto-Integrador-2-entrega-main/Materiais/Login/Login.php';
$signupUrl = '/Projeto-Integrador-2-entrega-main-20250831T112205Z-1-001/Recuperacao2trimestreO/Projeto-Integrador-2-entrega-main/Materiais/Login/SignUp.php';
?>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid px-4 px-lg-5">
        <a class="navbar-brand d-flex align-items-center" href="<?php echo $homepageUrl; ?>">
            <img src="<?php echo $logoRelativePath; ?>" alt="Logo" style="height:48px; margin-right:16px;">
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
            <?php if (isset($_SESSION['user'])): ?>
                <a href="<?php echo $carrinhoUrl; ?>" class="btn btn-outline-warning me-2" id="cartBtn">Go to Cart</a>
                <a href="<?php echo $perfilUrl; ?>" class="btn btn-outline-primary me-2" id="profileBtn">Profile</a>
            <?php else: ?>
                <a href="<?php echo $loginUrl; ?>" class="btn btn-signin me-2" id="signInBtn">Sign In</a>
                <a href="<?php echo $signupUrl; ?>" class="btn btn-signup" id="signUpBtn">Sign Up</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
