<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Cadastro - MMORPG Item Shop</title>
    <link rel="icon" type="image/x-icon" href="../assets/favicon.ico" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="../assets/css/style.css" rel="stylesheet" />
</head>
<body>
    <div class="signup-container">
        <h2>Sign Up</h2>
    <form id="signUpForm">
        <div class="mb-3">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" class="form-control" id="nome" placeholder="Enter your name" required />
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" placeholder="Enter your email" required />
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Senha</label>
            <input type="password" class="form-control" id="password" placeholder="Enter your password" required />
        </div>
        <button type="submit" class="btn btn-signup w-100">Sign Up</button>
        <a href="../Login/Login.php" class="link-signin">Already have an account? Sign In</a>
    </form>
    </div>
    <footer class="py-5 bg-dark">
        <div class="container"><p class="m-0 text-center text-white">&copy; MMORPG Item Shop 2025</p></div>
    </footer>
    <style>
        body {
            background: linear-gradient(135deg, #23272f 60%, #343a40 100%);
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            margin: 0;
        }
        .signup-container {
            background: linear-gradient(135deg, #2c2f38 60%, #3a3d47 100%);
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.12);
            padding: 40px;
            width: 100%;
            max-width: 400px;
        }
        h2 {
            margin-bottom: 30px;
            text-align: center;
            color: #fff;
            text-shadow: 0 2px 8px #0008;
        }
        label {
            color: #ddd;
        }
        .form-control {
            border-radius: 8px;
            border: 1px solid #555;
            background-color: #1e2127;
            color: #eee;
        }
        .form-control:focus {
            background-color: #2c2f38;
            border-color: #dc3545;
            color: #fff;
            box-shadow: 0 0 5px #dc3545;
        }
        .btn-signup {
            background-color: #dc3545;
            color: white;
            border-radius: 8px;
            border: none;
            width: 100%;
            padding: 10px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        .btn-signup:hover {
            background-color: #c82333;
            color: white;
        }
        .link-signin {
            display: block;
            margin-top: 15px;
            text-align: center;
            color: #ffd700;
            text-decoration: underline;
            cursor: pointer;
        }
        .link-signin:hover {
            color: #fff;
        }
    </style>
    <script>
        document.getElementById('signUpForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const nome = document.getElementById('nome').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            try {
                const response = await fetch('register.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `nome=${encodeURIComponent(nome)}&email=${encodeURIComponent(email)}&password=${encodeURIComponent(password)}`
                });
                
                const data = await response.json();
                
                if (data.success) {
                    alert('Cadastro realizado com sucesso!');
                    window.location.href = 'Login.php';
                } else {
                    alert('Erro: ' + data.error);
                }
            } catch (error) {
                console.error('Erro:', error);
                alert('Erro ao cadastrar. Tente novamente.');
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
