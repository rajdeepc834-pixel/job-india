<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AI Resume Dashboard</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    background: #f8f9fc;
    font-family: 'Segoe UI', sans-serif;
}

.sidebar {
    height: 100vh;
    background: #1e293b;
    color: #fff;
    position: fixed;
    width: 220px;
}

.sidebar a {
    display: block;
    padding: 12px 20px;
    color: #cbd5e1;
    text-decoration: none;
    transition: 0.3s;
}

.sidebar a:hover {
    background: #334155;
    color: #fff;
    padding-left: 25px;
}

.main {
    margin-left: 220px;
    padding: 20px;
}

.topbar {
    background: #fff;
    padding: 10px 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.card-box {
    border-radius: 12px;
    padding: 20px;
    color: #fff;
    transition: 0.3s;
}

.card-box:hover {
    transform: translateY(-5px);
}

.bg-green { background: linear-gradient(45deg,#1cc88a,#13855c); }
.bg-orange { background: linear-gradient(45deg,#f6c23e,#dda20a); }
.bg-red { background: linear-gradient(45deg,#e74a3b,#be2617); }

.table {
    background: #fff;
}

.search-box {
    width: 250px;
}
</style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4 class="text-center py-4">Dashboard</h4>
    <a href="/dashboard"><i class="fa fa-home mr-2"></i> Dashboard</a>
    <a href="/myresumes"><i class="fa fa-file mr-2"></i> My Resumes</a>
    <a href="/jobs"><i class="fa fa-briefcase mr-2"></i> Jobs</a>
    <a href="/matches"><i class="fa fa-chart-line mr-2"></i> Matches</a>
    <a href="/mock-interview"><i class="fa fa-comments mr-2"></i> Mock Interview</a>
    <a href="/logout"><i class="fa fa-sign-out-alt mr-2"></i> Logout</a>
</div>

<!-- Main -->
<div class="main">

<!-- Topbar -->
<div class="topbar d-flex justify-content-between align-items-center mb-4">
    <h5>Dashboard</h5>

    <div class="d-flex align-items-center">
        <input type="text" class="form-control search-box mr-3" placeholder="Search jobs...">
        <a href="/my-resumes">
            <button class="btn btn-primary mr-3">Upload Resume</button>
        </a>

        <div>
            <i class="fa fa-user-circle fa-2x text-secondary"></i>
            <span class="ml-2">{{ auth()->user()->name }}</span>
        </div>
    </div>
</div>

<!-- Cards -->
<div class="row">

    <div class="col-md-4 mb-3">
        <div class="card-box bg-green">
            <h6>Job Matches</h6>
            <h3>{{ $totalMatches }}</h3>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card-box bg-orange">
            <h6>Interviews</h6>
            <h3>{{ $interviews }}</h3>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card-box bg-red">
            <h6>Rejections</h6>
            <h3>{{ $rejections }}</h3>
        </div>
    </div>

</div>

<!-- Table -->
<div class="card mt-3 shadow-sm">
    <div class="card-header bg-white">
        <strong>Recent Job Matches</strong>
    </div>

    <div class="card-body">
        <table class="table table-hover">

            <thead class="thead-light">
                <tr>
                    <th>Company</th>
                    <th>Role</th>
                    <th>Match</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

            @forelse($applications as $app)

            <tr>
                <td>{{ $app->job->company ?? 'N/A' }}</td>

                <td>
                    <strong>{{ $app->job->title ?? 'N/A' }}</strong>
                </td>

                <td>
                    <strong>{{ rand(70,95) }}%</strong>
                </td>

                <td>
                    @if($app->status == 'accepted')
                        <span class="badge badge-success">Interview</span>
                    @elseif($app->status == 'rejected')
                        <span class="badge badge-danger">Rejected</span>
                    @else
                        <span class="badge badge-warning">Pending</span>
                    @endif
                </td>
            </tr>

            @empty

            <tr>
                <td colspan="4" class="text-center text-muted">
                    🚫 No applications yet
                </td>
            </tr>

            @endforelse

            </tbody>

        </table>
    </div>
</div>

</div>

</body>
</html>