<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>User Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Montserrat" rel="stylesheet" />
    <style>
        body {
            margin-top: 0;
            padding-top: 60px;
            background: linear-gradient(135deg, #23272f 60%, #343a40 100%);
            font-family: 'Montserrat', sans-serif;
            color: white;
            text-align: left;
        }
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1030;
        }
        .main-section-theme {
            background: linear-gradient(135deg, #23272f 60%, #343a40 100%);
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.12);
            color: #fff;
            padding: 20px;
        }
        .main-section-theme h1, .main-section-theme h2, .main-section-theme h5, .main-section-theme p, .main-section-theme .lead {
            color: #fff !important;
            text-shadow: 0 2px 8px #0008;
        }

        .breadcrumb {
            background: rgba(255,255,255,0.1);
        }
        .breadcrumb-item a {
            color: #ffc107;
        }
        .breadcrumb-item.active {
            color: #fff;
        }
        .container {
            padding: 15px;
        }
        .profile-photo {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
        }
        .photo-upload {
            margin-left: 15px;
        }
        textarea#description {
            width: 100%;
            min-height: 100px;
            resize: vertical;
            background: #2c2f33;
            color: white;
            border: 1px solid #555;
        }
        textarea#description:read-only {
            background: #1a1d20;
            opacity: 0.7;
        }
        input#info {
            width: 100%;
        }
    </style>
</head>
<body>
    <!-- Header -->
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
    <div class="container main-section-theme">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../Shop Homepage/index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">User Profile</li>
            </ol>
        </nav>
        <div class="row">
            <div class="col-md-4 text-center">
                <img src="https://bootdey.com/img/Content/avatar/avatar7.png" alt="Profile Photo" class="profile-photo" id="profilePhoto" />
                <div class="photo-upload mt-3">
                    <label for="photoInput" class="form-label">Import Profile Photo</label>
                    <input type="file" id="photoInput" accept="image/*" class="form-control-file" />
                </div>
            </div>
            <div class="col-md-8">
                <label for="description" class="form-label">Profile Information & Description</label>
                <textarea id="description" placeholder="Write something about yourself..." readonly class="form-control"></textarea>
                <div class="mt-3">
                    <button class="btn btn-warning" id="editBtn">Edit</button>
                    <button class="btn btn-warning d-none" id="saveBtn">Save</button>
                    <button class="btn btn-danger" id="logoutBtn">Log Out</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer -->
    <footer class="py-5 bg-dark" style="margin-top: 500px;">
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
    <script>
        // Add the search functionality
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
            
            // Update navbar buttons based on login status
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
        });
    </script>
    <script>
        const profilePhoto = document.getElementById('profilePhoto');
        const photoInput = document.getElementById('photoInput');
        const description = document.getElementById('description');
        const editBtn = document.getElementById('editBtn');
        const saveBtn = document.getElementById('saveBtn');
        const logoutBtn = document.getElementById('logoutBtn');

        // File input change listener for photo preview
        photoInput.addEventListener('change', (event) => {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => {
                    profilePhoto.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });

        // Enable editing
        editBtn.addEventListener('click', () => {
            description.readOnly = false;
            editBtn.classList.add('d-none');
            saveBtn.classList.remove('d-none');
        });

        // Preview selected photo
        photoInput.addEventListener('change', () => {
            const file = photoInput.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => {
                    profilePhoto.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });

        // Enable editing
        editBtn.addEventListener('click', () => {
            description.readOnly = false;
            info.readOnly = false;
            editBtn.classList.add('d-none');
            saveBtn.classList.remove('d-none');
        });

        // Load profile on page load
        async function loadProfile() {
            try {
                const response = await fetch('../save_profile.php', {
                    method: 'GET',
                    credentials: 'same-origin'
                });
                const data = await response.json();
                
                if (data.success && data.has_photo) {
                    profilePhoto.src = data.photo;
                }
                if (data.description) {
                    description.value = data.description;
                }
            } catch (error) {
                console.error('Erro ao carregar perfil:', error);
            }
        }

        // Save photo and description
        saveBtn.addEventListener('click', async () => {
            const formData = new FormData();
            formData.append('description', description.value);
            
            const photoInput = document.getElementById('photoInput');
            const hasNewPhoto = photoInput.files.length > 0;
            
            if (hasNewPhoto) {
                formData.append('photo', photoInput.files[0]);
                formData.append('use_existing', 'false');
            } else {
                formData.append('use_existing', 'true');
            }
            
            try {
                const response = await fetch('../save_profile.php', {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin'
                });
                
                const data = await response.json();
                
                if (data.success) {
                    description.readOnly = true;
                    info.readOnly = true;
                    saveBtn.classList.add('d-none');
                    editBtn.classList.remove('d-none');
                    
                    // Reload profile photo if new one was uploaded
                    if (hasNewPhoto) {
                        await loadProfile();
                    }
                    
                    alert('Perfil salvo com sucesso!');
                } else {
                    alert('Erro ao salvar: ' + (data.error || 'Erro desconhecido'));
                }
            } catch (error) {
                console.error('Erro ao salvar:', error);
                alert('Erro ao salvar perfil');
            }
        });

        // Logout button clears localStorage and redirects to login page
        logoutBtn.addEventListener('click', () => {
            localStorage.clear();
            window.location.href = '../Login/Login.php';
        });

        // Load profile on page load
        window.addEventListener('DOMContentLoaded', loadProfile);
    </script>
</body>
</html>
