<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Job Matches</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    background: #f4f6fb;
    font-family: 'Segoe UI', sans-serif;
}

.sidebar {
    height: 100vh;
    width: 230px;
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
}

.sidebar a:hover {
    background: rgba(255,255,255,0.2);
}

.main {
    margin-left: 230px;
    padding: 20px;
}

.topbar {
    background: white;
    padding: 15px 20px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.table {
    background: white;
    border-radius: 10px;
}

.badge {
    border-radius: 20px;
    padding: 6px 12px;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4>User Panel</h4>

    <a href="/dashboard"><i class="fa fa-home mr-2"></i> Dashboard</a>
    <a href="/jobs"><i class="fa fa-briefcase mr-2"></i> Jobs</a>
    <a href="/matches"><i class="fa fa-chart-line mr-2"></i> Matches</a>
    <a href="/my-resumes"><i class="fa fa-file mr-2"></i> My Resumes</a>
    <a href="/logout"><i class="fa fa-sign-out-alt mr-2"></i> Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<!-- SUCCESS MESSAGE -->
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="topbar mb-4">
    <h5>🎯 Your Applications</h5>
</div>

<div class="card shadow-sm">
<div class="card-body">

<div class="table-responsive">
<table class="table table-hover">

<thead class="thead-light">
<tr>
    <th>Company</th>
    <th>Job Role</th>
    <th>Status</th>
    <th>Applied Date</th>
</tr>
</thead>

<tbody>

@forelse($applications as $app)

<tr>

<td>
    <i class="fa fa-building text-primary mr-2"></i>
    {{ $app->job->company ?? 'N/A' }}
</td>

<td>
    <strong>{{ $app->job->title ?? 'N/A' }}</strong>
</td>

<td>

@if($app->status == 'pending')
    <span class="badge badge-warning">Pending</span>

@elseif($app->status == 'rejected')
    <span class="badge badge-danger">Rejected</span>

@elseif($app->status == 'accepted')

    <span class="badge badge-success">Accepted</span>

    @if($app->round1_status == 'pending')
        <br><span class="badge badge-info mt-2">📞 Telephonic Round</span>

    @elseif($app->round1_status == 'failed')
        <br><span class="badge badge-danger mt-2">❌ Failed Round 1</span>

    @elseif($app->round1_status == 'passed')

        <br><span class="badge badge-success mt-2">✅ Passed Round 1</span>

        @if($app->round2_status == 'pending')
            <br>
            <a href="{{ $app->meeting_link }}" target="_blank"
               class="btn btn-primary btn-sm mt-2">
               🎥 Join Video Round
            </a>

        @elseif($app->round2_status == 'failed')
            <br><span class="badge badge-danger mt-2">❌ Failed Final Round</span>

        @elseif($app->round2_status == 'passed')
            <br><span class="badge badge-success mt-2">🎉 Selected</span>
        @endif

    @endif

@endif

</td>

<td>
    {{ $app->created_at ? $app->created_at->format('d M Y') : 'N/A' }}
</td>

</tr>

@empty

<tr>
    <td colspan="4" class="text-center text-muted py-4">
        🚫 No applications yet
    </td>
</tr>

@endforelse

</tbody>

</table>
</div>

</div>
</div>

</div>

</body>
</html>