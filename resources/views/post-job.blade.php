<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Post Job</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    background: #f9f9f9;
    font-family: 'Segoe UI', sans-serif;
}

/* NAVBAR */
.navbar {
    background: rgba(82, 130, 193, 0.94);
    backdrop-filter: blur(10px);
}

.nav-link:hover {
    color: #ffd700 !important;
}

/* CARD */
.job-card {
    border-radius: 20px;
    overflow: hidden;
}

/* BUTTON */
.btn-post {
    background: linear-gradient(135deg,#28a745,#20c997);
    border: none;
    border-radius: 50px;
    transition: 0.3s;
}

.btn-post:hover {
    transform: scale(1.05);
}
</style>

</head>

<body>

<!-- 🔥 NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm px-4">

    <a class="navbar-brand fw-bold" href="#">Recruiter Panel</a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">

        <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link" href="/recruiter/dashboard"><i class="fa fa-home me-1"></i> Dashboard</a></li>
            <li class="nav-item"><a class="nav-link active" href="/post-job"><i class="fa fa-plus me-1"></i> Post Job</a></li>
            <li class="nav-item"><a class="nav-link" href="/applicants"><i class="fa fa-users me-1"></i> Applicants</a></li>
            <li class="nav-item"><a class="nav-link" href="#"><i class="fa fa-briefcase me-1"></i>Interview pannel</a></li>
        </ul>

        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" href="#"><i class="fa fa-cog me-1"></i> Settings</a></li>
            <li class="nav-item">
                <a class="nav-link text-warning" href="/logout">
                    <i class="fa fa-sign-out-alt me-1"></i> Logout
                </a>
            </li>
        </ul>

    </div>
</nav>

<!-- 🔥 MAIN CONTENT -->
<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8 col-md-10">

            <div class="card shadow-lg job-card">

                <!-- HEADER -->
                <div class="card-header text-white text-center py-4"
                     style="background: linear-gradient(135deg,#4e73df,#6f42c1);">

                    <h3 class="mb-0">🚀 Post a New Job</h3>
                    <small>Create a job listing to find the best candidates</small>

                </div>

                <!-- BODY -->
                <div class="card-body p-4 bg-light">

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="/post-job" method="POST">
                        @csrf

                        <!-- Job Title -->
                        <div class="mb-3">
    <label class="form-label">Job Title</label>

    <select name="title" class="form-control form-control-lg" required>
        <option value="">-- Select Job Title --</option>
        <option>Laravel Developer</option>
        <option>Frontend Developer</option>
        <option>Backend Developer</option>
        <option>UI/UX Designer</option>
    </select>
</div>

                        <!-- Company + Location -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Company Name</label>
                                <input type="text" name="company" class="form-control" placeholder="Company Name" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Location</label>
                                <input type="text" name="location" class="form-control" placeholder="City / Remote" required>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label>Job Description</label>
                            <textarea name="description" class="form-control" rows="5" placeholder="Write job details..." required></textarea>
                        </div>

                        <!-- BUTTON -->
                        <button class="btn btn-post w-100 py-2 text-white">
                            🚀 Post Job
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>