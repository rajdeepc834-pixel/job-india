<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Jobs</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    background: #f4f6fb;
    font-family: 'Segoe UI', sans-serif;
}
.navbar {
    background: linear-gradient(90deg,#0f172a,#1e293b);
}
.filter-box {
    border-radius: 15px;
    position: sticky;
    top: 20px;
}
.job-row {
    border-radius: 15px;
    transition: 0.3s;
}
.job-row:hover {
    transform: translateX(8px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}
.btn:hover {
    transform: scale(1.05);
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark px-4">
    <a class="navbar-brand fw-bold" href="#">AI Resume</a>

    <div class="collapse navbar-collapse">
        <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link" href="/dashboard">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="/my-resumes">My Resumes</a></li>
            <li class="nav-item"><a class="nav-link active" href="/jobs">Jobs</a></li>
        </ul>

        <a class="nav-link text-warning" href="/logout">Logout</a>
    </div>
</nav>

<!-- MAIN -->
<div class="container-fluid py-4">

    <!-- ✅ SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">

        <!-- FILTER -->
        <div class="col-lg-3 mb-4">
            <div class="card shadow-sm border-0 p-4 filter-box">
                <h5>Filters</h5>
                <input type="text" class="form-control mb-3" placeholder="Search job...">
                <input type="text" class="form-control mb-3" placeholder="Location">
                <button class="btn btn-primary w-100">Apply</button>
            </div>
        </div>

        <!-- JOB LIST -->
        <div class="col-lg-9">

            <div class="d-flex justify-content-between mb-3">
                <h4 class="fw-bold">Available Jobs</h4>
                <span class="text-muted">{{ count($jobs) }} jobs</span>
            </div>

            @foreach($jobs as $job)

            <div class="card job-row mb-3 border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center flex-wrap">

                    <!-- JOB INFO -->
                    <div>
                        <h5 class="fw-bold">{{ $job->title }}</h5>
                        <p class="mb-1 text-muted">
                            <i class="fa fa-building"></i> {{ $job->company }}
                        </p>
                        <p class="text-muted">
                            <i class="fa fa-map-marker-alt"></i> {{ $job->location }}
                        </p>
                    </div>

                    <!-- APPLY SECTION -->
                    <div class="text-end">

                        <small class="text-muted d-block mb-2">
                            {{ $job->created_at->diffForHumans() }}
                        </small>

                        @php
                            $applied = \App\Models\Application::where('user_id', auth()->id())
                                        ->where('job_id', $job->id)
                                        ->exists();
                        @endphp

                        @if($applied)
                            <button class="btn btn-secondary btn-sm" disabled>
                                Applied ✅
                            </button>
                        @else
                            <form action="/apply-job" method="POST">
                                @csrf
                                <input type="hidden" name="job_id" value="{{ $job->id }}">
                                <button class="btn btn-success btn-sm">
                                    <i class="fa fa-paper-plane"></i> Apply
                                </button>
                            </form>
                        @endif

                    </div>

                </div>
            </div>

            @endforeach

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>