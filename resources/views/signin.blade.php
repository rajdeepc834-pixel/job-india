<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - AI Job Matcher</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    height: 100vh;
    background: linear-gradient(135deg, #2563eb, #7c3aed);
    display: flex;
    justify-content: center;
    align-items: center;
}

.register-card {
    width: 400px;
    padding: 30px;
    border-radius: 15px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(15px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    color: white;
}

.form-control {
    background: rgba(255,255,255,0.2);
    border: none;
    color: white;
}

.form-control::placeholder {
    color: #ddd;
}

.form-control:focus {
    background: rgba(255,255,255,0.3);
    box-shadow: none;
    color: white;
}

.btn-register {
    background: white;
    color: #2563eb;
    font-weight: 600;
    border-radius: 8px;
}

.btn-register:hover {
    background: #e0e7ff;
}

.role-select button {
    flex: 1;
    transition: 0.3s;
}
</style>

</head>

<body>

<div class="register-card">

    <h3 class="text-center mb-4">📝 Create Account</h3>

    <!-- Role Selection -->
    <div class="d-flex gap-2 mb-3 role-select">
        <button type="button" id="btnUser" class="btn btn-light">User</button>
        <button type="button" id="btnRecruiter" class="btn btn-outline-light">Recruiter</button>
    </div>

    <!-- Form -->
    <form action="{{ url('/register') }}" method="POST">
        @csrf

        <!-- Hidden Role -->
        <input type="hidden" name="role" id="role" value="user">

        <div class="mb-3">
            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
        </div>

        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>

        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
         <div class="mb-3">
            <input type="text" name="phone" class="form-control" placeholder="Enter Phone Number" required>
        </div>
      
        <button type="submit" class="btn btn-register w-100">Register</button>
    </form>

    <div class="text-center mt-3">
        <small>Already have an account? <a href="/login" class="text-white">Login</a></small>
    </div>

</div>

<script>
const roleInput = document.getElementById('role');
const btnUser = document.getElementById('btnUser');
const btnRecruiter = document.getElementById('btnRecruiter');

// default = user
btnUser.classList.add('btn-light');
btnRecruiter.classList.add('btn-outline-light');

// user click
btnUser.onclick = function () {
    roleInput.value = 'user';

    btnUser.classList.add('btn-light');
    btnUser.classList.remove('btn-outline-light');

    btnRecruiter.classList.remove('btn-light');
    btnRecruiter.classList.add('btn-outline-light');
};

// recruiter click
btnRecruiter.onclick = function () {
    roleInput.value = 'recruiter';

    btnRecruiter.classList.add('btn-light');
    btnRecruiter.classList.remove('btn-outline-light');

    btnUser.classList.remove('btn-light');
    btnUser.classList.add('btn-outline-light');
};
</script>

</body>
</html>