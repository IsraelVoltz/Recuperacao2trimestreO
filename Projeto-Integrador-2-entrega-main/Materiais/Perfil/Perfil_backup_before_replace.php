<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>User Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            margin-top: 20px;
            background-color: #e2e8f0;
            color: #1a202c;
            text-align: left;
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
        }
        input#info {
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="container">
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
                <input type="text" id="info" placeholder="Additional info" readonly class="form-control mt-2" />
                <div class="mt-3">
                    <button class="btn btn-warning" id="editBtn">Edit</button>
                    <button class="btn btn-warning d-none" id="saveBtn">Save</button>
                    <button class="btn btn-danger" id="logoutBtn">Log Out</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const profilePhoto = document.getElementById('profilePhoto');
        const photoInput = document.getElementById('photoInput');
        const description = document.getElementById('description');
        const info = document.getElementById('info');
        const editBtn = document.getElementById('editBtn');
        const saveBtn = document.getElementById('saveBtn');
        const logoutBtn = document.getElementById('logoutBtn');

        // Load saved data from localStorage
        window.addEventListener('DOMContentLoaded', () => {
            const savedPhoto = localStorage.getItem('profilePhoto');
            const savedDescription = localStorage.getItem('profileDescription');
            const savedInfo = localStorage.getItem('profileInfo');
            if (savedPhoto) {
                profilePhoto.src = savedPhoto;
            }
            if (savedDescription) {
                description.value = savedDescription;
            }
            if (savedInfo) {
                info.value = savedInfo;
            }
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

        // Save photo and description to localStorage
        saveBtn.addEventListener('click', () => {
            description.readOnly = true;
            info.readOnly = true;
            localStorage.setItem('profilePhoto', profilePhoto.src);
            localStorage.setItem('profileDescription', description.value);
            localStorage.setItem('profileInfo', info.value);
            saveBtn.classList.add('d-none');
            editBtn.classList.remove('d-none');
            alert('Profile saved successfully!');
        });

        // Logout button clears localStorage and redirects to login page
        logoutBtn.addEventListener('click', () => {
            localStorage.clear();
            window.location.href = '../Login/Login.php';
        });
    </script>
</body>
</html>
