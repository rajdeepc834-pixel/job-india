<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Recruiter Dashboard</title>

<meta name="csrf-token" content="{{ csrf_token() }}">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    background: #eef2f7;
    font-family: 'Segoe UI', sans-serif;
}

.sidebar {
    height: 100vh;
    width: 240px;
    position: fixed;
    background: linear-gradient(180deg,#4e73df,#6f42c1);
    color: white;
    padding-top: 20px;
}

.sidebar h4 {
    text-align: center;
    margin-bottom: 30px;
}

.sidebar a {
    display: block;
    padding: 12px 20px;
    color: #e2e8f0;
    text-decoration: none;
    transition: 0.3s;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.2);
    padding-left: 25px;
}

.main {
    margin-left: 240px;
    padding: 20px;
}

.topbar {
    background: white;
    padding: 15px 20px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.stat-card {
    border-radius: 15px;
    padding: 20px;
    color: white;
    transition: 0.4s;
}

.stat-card:hover {
    transform: translateY(-6px);
}

.bg-blue { background: linear-gradient(45deg,#4e73df,#224abe); }
.bg-green { background: linear-gradient(45deg,#1cc88a,#13855c); }

.table {
    background: white;
    border-radius: 10px;
}

.btn-accept { background: #28a745; color:white; }
.btn-reject { background: #dc3545; color:white; }

.fade-in {
    animation: fadeIn 0.7s ease-in-out;
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4>Recruiter Panel</h4>

    <a href="#"><i class="fa fa-home mr-2"></i> Dashboard</a>
    <a href="/post-job"><i class="fa fa-plus mr-2"></i> Post Job</a>
    <a href="{{ url('/applicant') }}"><i class="fa fa-users mr-2"></i> Applicants</a>
        
    <a href="/logout"><i class="fa fa-sign-out-alt mr-2"></i> Logout</a>
</div>

<!-- MAIN -->
<div class="main">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- TOPBAR -->
    <div class="topbar d-flex justify-content-between align-items-center mb-4 fade-in">
        <h5>Welcome, {{ auth()->user()->name }}</h5>
        <a href="/post-job" class="btn btn-primary">+ Post Job</a>
    </div>

    <!-- STATS -->
    <div class="row fade-in">

        <div class="col-md-6 mb-3">
            <div class="stat-card bg-blue">
                <h6>Total Jobs</h6>
                <h3>{{ $jobsCount ?? 0 }}</h3>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="stat-card bg-green">
                <h6>Total Applicants</h6>
                <h3>{{ $applicationsCount ?? 0 }}</h3>
            </div>
        </div>

    </div>

    <!-- APPLICANTS TABLE -->
    <div class="card shadow-sm fade-in">
        <div class="card-header bg-white">
            <strong>Recent Applicants</strong>
        </div>

        <div class="card-body">

            <table class="table table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>Name</th>
                        <th>Resume</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($applications ?? [] as $app)

                <tr>
                    <td>{{ $app->user->name }}</td>

                    <td>
                        @if($app->user->resume)
                        <a href="{{ asset('storage/' . $app->user->resume->file_path) }}" target="_blank">
                            View Resume
                        </a>
                        @else
                        <span class="badge badge-danger">No resume</span>
                        @endif
                    </td>

                    <td>
                        <span class="badge badge-warning">
                            {{ $app->status ?? 'Pending' }}
                        </span>
                    </td>

                    <td>
                        <form action="{{ url('/applicant/accept/'.$app->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button class="btn btn-accept btn-sm">Accept</button>
                        </form>

                        <form action="{{ url('/applicant/reject/'.$app->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button class="btn btn-reject btn-sm">Reject</button>
                        </form>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="4" class="text-center">No applicants yet</td>
                </tr>
                @endforelse

                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>