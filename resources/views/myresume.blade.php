<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    background: #f8f9fc;
    font-family: 'Segoe UI', sans-serif;
}

/* NAVBAR */
.navbar {
    background: linear-gradient(90deg,#4e73df,#6f42c1);
}

.nav-link:hover {
    color: #ffd700 !important;
}

/* Page spacing fix */
.main-content {
    margin-top: 30px;
}

/* ===== YOUR ANIMATIONS ===== */

.animated-page {
    animation: pageFade 0.8s ease-in-out;
}

@keyframes pageFade {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.animated-card {
    animation: cardPop 0.8s ease-in-out;
}

@keyframes cardPop {
    from { transform: scale(0.95); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

.floating-icon {
    animation: float 2s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.bounce-title {
    animation: bounceTitle 1.5s ease-in-out;
}

@keyframes bounceTitle {
    0% { transform: translateY(-10px); opacity: 0; }
    50% { transform: translateY(5px); }
    100% { transform: translateY(0); opacity: 1; }
}

.fade-text {
    animation: fadeText 2s ease-in-out;
}

@keyframes fadeText {
    from { opacity: 0; }
    to { opacity: 1; }
}

.upload-box {
    background: linear-gradient(135deg, #ffffff, #e8edff);
    border: 2px dashed #4e73df;
    border-radius: 25px;
    transition: 0.3s;
}

.upload-box:hover {
    transform: translateY(-5px) scale(1.02);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.icon-circle {
    width: 90px;
    height: 90px;
    margin: auto;
    background: linear-gradient(135deg, #4e73df, #6f42c1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.hover-lift {
    transition: 0.3s;
}

.hover-lift:hover {
    transform: translateY(-8px);
}

.btn-glow:hover {
    box-shadow: 0 0 20px rgba(40,167,69,0.6);
    transform: scale(1.05);
}
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
    <a class="navbar-brand font-weight-bold" href="#">AI Resume</a>
</nav>

<div class="container mt-5 animated-page main-content">

    <div class="card border-0 shadow-lg rounded-5 overflow-hidden animated-card">

        <div class="p-5 text-white text-center"
             style="background: linear-gradient(135deg, #ff4e50, #4e73df, #6f42c1);">

            <h1 class="fw-bold bounce-title">🚀 Upload Your Resume</h1>
            <p class="mb-0 fade-text">
                Get AI-powered job matching & career insights
            </p>

        </div>

        <div class="card-body p-5" style="background: #f8f9fc;">

            <form action="/upload-resume" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="upload-box text-center p-5 mb-4">
                    <div class="icon-circle mb-3 floating-icon">
                        <i class="fa fa-cloud-upload-alt fa-4x text-white"></i>
                    </div>

                    <h3 class="mb-2 text-dark">Upload Resume</h3>

                    <input type="file" name="resume" class="form-control form-control-lg mt-3" required>
                </div>

                <div class="text-center">
                    <button class="btn btn-lg px-5 py-3 text-white btn-glow"
                            style="background: linear-gradient(135deg, #28a745, #20c997); border-radius: 50px;">
                        Upload
                    </button>
                </div>

            </form>

            <!-- 🔥 ADDED VIEW + DELETE SECTION -->
            <hr class="my-5">

          <div class="d-flex justify-content-center">
    <div class="w-75">
        <div class="row justify-content-center">

            @foreach($resumes as $resume)

            <div class="col-md-6 col-lg-4 mb-4 d-flex justify-content-center">
                  <div class="p-4 bg-white rounded shadow-sm text-center w-100">

                        <i class="fa fa-file-pdf fa-3x text-danger mb-3"></i>

                        <a href="{{ asset('storage/'.$resume->file_path) }}" target="_blank"
                           class="btn btn-primary btn-sm mb-2">
                            View
                        </a>

                        <form action="/resume/{{ $resume->id }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Are you sure?')">
                                Delete
                            </button>
                        </form>

                    </div>
                </div>
                @endforeach
            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>