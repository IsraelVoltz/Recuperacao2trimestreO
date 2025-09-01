<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - MMORPG Item Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />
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
        .login-container {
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
            border-color: #28a745;
            color: #fff;
            box-shadow: 0 0 5px #28a745;
        }
        .btn-login {
            background-color: #28a745;
            color: white;
            border-radius: 8px;
            border: none;
            width: 100%;
            padding: 10px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        .btn-login:hover {
            background-color: #218838;
            color: white;
        }
        .link-signup {
            display: block;
            margin-top: 15px;
            text-align: center;
            color: #ffd700;
            text-decoration: underline;
            cursor: pointer;
        }
        .link-signup:hover {
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Sign In</h2>
    <form id="loginForm">
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" class="form-control" id="email" placeholder="Enter email" required />
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" placeholder="Password" required />
        </div>
        <button type="submit" class="btn-login">Sign In</button>
    </form>
        <a href="SignUp.php" class="link-signup">Don't have an account? Sign Up</a>
        <a href="../Shop Homepage/index.php" class="btn btn-secondary mt-3 w-100">Back to Home</a>
    </div>
    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            // Check for admin login
            if (email === 'admin@gmail.com' && password === 'admin') {
                const adminUser = { email: 'admin@gmail.com', password: 'admin', role: 'admin' };
                localStorage.setItem('loggedInUser', JSON.stringify(adminUser));
                alert('Admin login successful!');
                window.location.href = '../Shop Homepage/index.php';
                return;
            }

            if (email === 'usuario@gmail.com' && password === 'usuario') {
                const adminUser = { email: 'usuario@gmail.com', password: 'usuario', role: 'users' };
                localStorage.setItem('loggedInUser', JSON.stringify(adminUser));
                alert('Login successful!');
                window.location.href = '../Shop Homepage/index.php';
                return;
            }

            const users = JSON.parse(localStorage.getItem('users')) || [];
            const user = users.find(u => u.email === email && u.password === password);
            if (user) {
                localStorage.setItem('loggedInUser', JSON.stringify(user));
                alert('Login successful!');
                window.location.href = '../Shop Homepage/index.php';
            } else {
                alert('Invalid email or password.');
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
