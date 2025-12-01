<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Shop Homepage - Start Bootstrap Template</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Bootstrap icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />
        <style>
        .admin-floating-box {
            position: fixed;
            bottom: 80px;
            right: 20px;
            width: 250px;
            background: #2c2f38;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 1000;
            padding: 20px;
        }
        
        .admin-box-content h5 {
            color: #ffc107;
            text-align: center;
            margin-bottom: 15px;
        }
        
        .admin-floating-box.d-none {
            display: none;
        }
        
        .w-100 {
            width: 100%;
        }
        
        .mb-2 {
            margin-bottom: 0.5rem;
        }
        
        .mt-3 {
            margin-top: 1rem;
        }
        </style>
    </head>
    <body>
        <!-- Navigation-->
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid px-4 px-lg-5">
                <a class="navbar-brand d-flex align-items-center" href="#">
                    <img src="Logo-Site.png" alt="Logo" style="height:48px; margin-right:16px;">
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
<button id="addNewItemBtn" class="btn btn-primary me-2 d-none">Adicionar Novo</button>
<a href="../Login/Login.php" class="btn btn-signin me-2" id="signInBtn">Sign In</a>
<a href="../Login/SignUp.php" class="btn btn-signup" id="signUpBtn">Sign Up</a>
<script>
    function updateNavbarButtons() {
        const loggedInUser = localStorage.getItem('loggedInUser');
        const signInBtn = document.getElementById('signInBtn');
        const signUpBtn = document.getElementById('signUpBtn');
        const cartBtn = document.getElementById('cartBtn');
        const profileBtn = document.getElementById('profileBtn');
        const addNewItemBtn = document.getElementById('addNewItemBtn');
        
        if (loggedInUser) {
            signInBtn.classList.add('d-none');
            signUpBtn.classList.add('d-none');
            cartBtn.classList.remove('d-none');
            profileBtn.classList.remove('d-none');
            
            // Show admin button if user is admin
            try {
                const user = JSON.parse(loggedInUser);
                if (user.email === 'admin@gmail.com') {
                    addNewItemBtn.classList.remove('d-none');
                } else {
                    addNewItemBtn.classList.add('d-none');
                }
            } catch (e) {
                addNewItemBtn.classList.add('d-none');
            }
        } else {
            signInBtn.classList.remove('d-none');
            signUpBtn.classList.remove('d-none');
            cartBtn.classList.add('d-none');
            profileBtn.classList.add('d-none');
            addNewItemBtn.classList.add('d-none');
        }
    }
    document.addEventListener('DOMContentLoaded', updateNavbarButtons);
    window.addEventListener('storage', updateNavbarButtons);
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
        <!-- Slider de Imagens dos Jogos -->
        <div class="slider-container carousel-style py-4">
            <div id="jogosCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
<a href="../Shop Item/store.php?jogo=AlbionOnline">
                            <div style="width:240px; height:240px; display:flex; align-items:center; justify-content:center; margin:auto; background:#fff; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.08);">
                                <img src="AlbionOnline_logo.jpg" alt="Albion Online" style="max-width:200px; max-height:200px; object-fit:contain; transform:scale(1.0);">
                            </div>
                        </a>
                    </div>
                    <div class="carousel-item">
<a href="../Shop Item/store.php?jogo=FFXIV">
                            <div style="width:240px; height:240px; display:flex; align-items:center; justify-content:center; margin:auto; background:#fff; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.08);">
                                <img src="FFXIV-Logo.jpeg" alt="Final Fantasy XIV" style="max-width:200px; max-height:200px; object-fit:contain; transform:scale(1.15);">
                            </div>
                        </a>
                    </div>
                    <div class="carousel-item">
<a href="../Shop Item/store.php?jogo=RunescapeOS">
                            <div style="width:240px; height:240px; display:flex; align-items:center; justify-content:center; margin:auto; background:#fff; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.08);">
                                <img src="RunescapeOS_logo.jfif" alt="Runescape OS" style="max-width:200px; max-height:200px; object-fit:contain; transform:scale(1.2);">
                            </div>
                        </a>
                    </div>
                    <div class="carousel-item">
<a href="../Shop Item/store.php?jogo=WoW">
                            <div style="width:240px; height:240px; display:flex; align-items:center; justify-content:center; margin:auto; background:#fff; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.08);">
                                <img src="WoW-Logo.jpeg" alt="World of Warcraft" style="max-width:200px; max-height:200px; object-fit:contain; transform:scale(1.1);">
                            </div>
                        </a>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#jogosCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Anterior</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#jogosCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Próximo</span>
                </button>
            </div>
        </div>
        </div>
        <!-- Cards de jogos -->
        <!-- Cards de jogos -->
        <section class="py-5" style="background: linear-gradient(135deg, #23272f 60%, #343a40 100%); border-radius:18px; box-shadow:0 4px 24px rgba(0,0,0,0.12); margin-bottom:32px;">
            <div class="container">
                <h2 class="fw-bolder mb-4 text-center text-white" style="text-shadow:0 2px 8px #0008;">Mais opções de jogos</h2>
                <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-4 justify-content-center">
                    <!-- Card: Albion Online -->
                    <div class="col">
                        <div class="card h-100">
                            <img src="AlbionOnline_logo.jpg" class="card-img-top" alt="Albion Online">
                            <div class="card-body text-center">
                                <h5 class="fw-bolder">Albion Online</h5>
<a href="../Shop Item/store.php?jogo=AlbionOnline" class="btn btn-outline-dark mt-auto">Ver itens</a>
                            </div>
                        </div>
                    </div>
                    <!-- Card: Final Fantasy XIV -->
                    <div class="col">
                        <div class="card h-100">
                            <img src="FFXIV-Logo.jpeg" class="card-img-top" alt="Final Fantasy XIV">
                            <div class="card-body text-center">
                                <h5 class="fw-bolder">Final Fantasy XIV</h5>
<a href="../Shop Item/store.php?jogo=FFXIV" class="btn btn-outline-dark mt-auto">Ver itens</a>
                            </div>
                        </div>
                    </div>
                    <!-- Card: Runescape OS -->
                    <div class="col">
                        <div class="card h-100">
                            <img src="RunescapeOS_logo.jfif" class="card-img-top" alt="Runescape OS">
                            <div class="card-body text-center">
                                <h5 class="fw-bolder">Runescape OS</h5>
<a href="../Shop Item/store.php?jogo=RunescapeOS" class="btn btn-outline-dark mt-auto">Ver itens</a>
                            </div>
                        </div>
                    </div>
                    <!-- Card: World of Warcraft -->
                    <div class="col">
                        <div class="card h-100">
                            <img src="WoW-Logo.jpeg" class="card-img-top" alt="World of Warcraft">
                            <div class="card-body text-center">
                                <h5 class="fw-bolder">World of Warcraft</h5>
<a href="../Shop Item/store.php?jogo=WoW" class="btn btn-outline-dark mt-auto">Ver itens</a>
                            </div>
                        </div>
                    </div>
                    <!-- Card: Raven Quest -->
                    <div class="col">
                        <div class="card h-100">
                            <img src="RavenQuest_logo.jpeg" class="card-img-top" alt="Raven Quest">
                            <div class="card-body text-center">
                                <h5 class="fw-bolder">Raven Quest</h5>
<a href="../Shop Item/store.php?jogo=RavenQuest" class="btn btn-outline-dark mt-auto">Ver itens</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Sobre -->
        <section class="py-5" style="background: linear-gradient(135deg, #23272f 60%, #343a40 100%); border-radius:18px; box-shadow:0 4px 24px rgba(0,0,0,0.12); margin-bottom:32px;">
            <div class="container">
                <h2 class="fw-bolder mb-4 text-white" style="text-shadow:0 2px 8px #0008;">Sobre o Site</h2>
                <p class="lead text-white">A game Trade Center(GTC) foi criada por aventureiros apaixonados por jogos online, com o objetivo de facilitar a compra e venda de moedas para os principais MMORPGs do mercado!</p>
            </div>
        </section>
        <!-- Game Selection Modal -->
        <div id="gameSelectionModal" class="modal fade" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Selecionar Jogo</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Por favor, selecione um jogo para criar um novo item:</p>
                        <div class="list-group">
                            <button type="button" class="list-group-item list-group-item-action" data-game="AlbionOnline">Albion Online</button>
                            <button type="button" class="list-group-item list-group-item-action" data-game="FFXIV">Final Fantasy XIV</button>
                            <button type="button" class="list-group-item list-group-item-action" data-game="RunescapeOS">Runescape OS</button>
                            <button type="button" class="list-group-item list-group-item-action" data-game="WoW">World of Warcraft</button>
                            <button type="button" class="list-group-item list-group-item-action" data-game="RavenQuest">Raven Quest</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Floating Box for Admin Options -->
        <div id="adminFloatingBox" class="admin-floating-box d-none">
            <div class="admin-box-content">
                <h5>Adicionar Novo</h5>
                <button id="createItemBtn" class="btn btn-primary w-100 mb-2">Criar Novo Item</button>
                <button id="closeAdminBox" class="btn btn-secondary w-100 mt-3">Fechar</button>
            </div>
        </div>

        <footer class="py-5 bg-dark">
            <div class="container text-white">
                <div class="row">
                    <div class="col-md-8">
                        <p class="m-0">Contato: GTC@gmail.com</p>
                    </div>
                    <div class="col-md-4 text-end">
                    </div>
                </div>
                <p class="m-0 text-center">&copy; GTC 2025</p>
            </div>
        </footer>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const games = [
                    { name: 'AlbionOnline', display: 'Albion Online' },
                    { name: 'FFXIV', display: 'Final Fantasy XIV' },
                    { name: 'RunescapeOS', display: 'Runescape OS' },
                    { name: 'WoW', display: 'World of Warcraft' },
                    { name: 'RavenQuest', display: 'Raven Quest' }
                ];

                const searchInput = document.getElementById('searchInput');
                const autocompleteList = document.getElementById('autocompleteList');

                searchInput.addEventListener('input', () => {
                    const query = searchInput.value.toLowerCase();
                    autocompleteList.innerHTML = '';
                    if (!query) {
                        return;
                    }
                    const filteredGames = games.filter(game => game.display.toLowerCase().includes(query));
                    filteredGames.forEach(game => {
                        const li = document.createElement('li');
                        li.classList.add('list-group-item', 'list-group-item-action');
                        li.textContent = game.display;
                        li.style.cursor = 'pointer';
                        li.addEventListener('click', () => {
                            searchInput.value = game.display;
                            autocompleteList.innerHTML = '';
                            window.location.href = `../Shop Item/store.php?jogo=${encodeURIComponent(game.name)}`;
                        });
                        autocompleteList.appendChild(li);
                    });
                });

                // Close autocomplete when clicking outside
                document.addEventListener('click', (e) => {
                    if (e.target !== searchInput) {
                        autocompleteList.innerHTML = '';
                    }
                });
                
                // Admin functionality - Moved to header.php
                // The admin buttons are now in the navbar header component
                const adminFloatingBox = document.getElementById('adminFloatingBox');
                const closeAdminBox = document.getElementById('closeAdminBox');
                const createItemBtn = document.getElementById('createItemBtn');
                const addNewItemBtn = document.getElementById('addNewItemBtn');
                
                if (addNewItemBtn) {
                    // Show floating box when "Adicionar Novo" is clicked
                    addNewItemBtn.addEventListener('click', () => {
                        adminFloatingBox.classList.toggle('d-none');
                    });
                }
                
                // Close floating box
                closeAdminBox.addEventListener('click', () => {
                    adminFloatingBox.classList.add('d-none');
                });
                
                // Create new item button
                createItemBtn.addEventListener('click', () => {
                    // Show the game selection modal
                    const gameSelectionModal = new bootstrap.Modal(document.getElementById('gameSelectionModal'));
                    gameSelectionModal.show();
                });

                // Handle game selection - differentiate between admin and client
                const gameButtons = document.querySelectorAll('.list-group-item');
                gameButtons.forEach(button => {
                    button.addEventListener('click', () => {
                        const selectedGame = button.getAttribute('data-game');
                        
                        // Check if click is from admin modal
                        if (button.closest('#gameSelectionModal')) {
                            // Admin: create product
                            window.location.href = `../Shop Item/create-product.php?jogo=${encodeURIComponent(selectedGame)}`;
                        } else {
                            // Client: view products
                            window.location.href = `../Shop Item/store.php?jogo=${encodeURIComponent(selectedGame)}`;
                        }
                    });
                });
                

            });
        </script>
    </body>
</html>
