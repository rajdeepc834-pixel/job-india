<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - AI Job Matcher</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    height: 100vh;
    background: linear-gradient(135deg, #4e73df, #6f42c1);
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Card */
.login-card {
    width: 100%;
    max-width: 400px;
    padding: 30px;
    border-radius: 15px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(15px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    color: white;
    animation: fadeIn 0.8s ease;
}

/* Inputs */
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

/* Button */
.btn-login {
    background: white;
    color: #4e73df;
    font-weight: 600;
    border-radius: 8px;
}

.btn-login:hover {
    background: #e0e7ff;
}

/* Animation */
@keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}
</style>

</head>

<body>

<div class="login-card">

    <h3 class="text-center mb-4">🔐 Login</h3>

    <!-- ERROR MESSAGE -->
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- FORM -->
    <form action="{{ url('/loginsubmit') }}" method="POST" autocomplete="off">
        @csrf

        <!-- EMAIL -->
        <div class="mb-3">
            <input 
                type="email" 
                name="email" 
                class="form-control" 
                placeholder="Enter Email"
                autocomplete="off"
                required>
        </div>

        <!-- PASSWORD -->
        <div class="mb-3">
            <input 
                type="password" 
                name="password" 
                class="form-control" 
                placeholder="Password"
                autocomplete="new-password"
                required>
        </div>

        <!-- REMEMBER ME -->
        <div class="form-check mb-3">
            <input type="checkbox" name="remember" class="form-check-input" id="remember">
            <label class="form-check-label text-white" for="remember">Remember Me</label>
        </div>

        <!-- BUTTON -->
        <button type="submit" class="btn btn-login w-100">Login</button>

    </form>

    <!-- LINK -->
    <div class="text-center mt-3">
        <small>
            Don't have an account? 
            <a href="/signin" class="text-white">Register</a>
        </small>
    </div>

</div>

</body>
</html>