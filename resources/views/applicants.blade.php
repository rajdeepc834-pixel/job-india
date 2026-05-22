<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Applicants</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    background: #f4f6fb;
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
}
.sidebar a:hover {
    background: #334155;
    color: #fff;
}
.main {
    margin-left: 220px;
    padding: 20px;
}
.topbar {
    background: #fff;
    padding: 10px 20px;
    border-radius: 10px;
}
.table tr:hover {
    background: #eef2ff;
}
</style>
</head>

<body>

<div class="sidebar">
    <h4 class="text-center py-4">Recruiter</h4>
    <a href="{{ url('/recruiter/dashboard') }}">Dashboard</a>
    <a href="/post-job">Post Job</a>
    <a href="/applicant">Applicants</a>
    <a href="/logout">Logout</a>
</div>

<div class="main">

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="topbar mb-4">
    <h5>Applicants</h5>
</div>

<div class="card shadow-sm">

<div class="card-header bg-dark text-white">
    Applicants ({{ count($applications) }})
</div>

<div class="card-body p-0">

<table class="table table-hover mb-0">

<thead class="thead-light">
<tr>
    <th>#</th>
    <th>Name</th>
    <th>Phone</th>
    <th>Job</th>
    <th>Status</th>
    <th>Resume</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

@foreach($applications as $index => $app)

<tr>

<td>{{ $index+1 }}</td>

<td>{{ $app->user->name }}</td>

<td>{{ $app->user->phone ?? 'N/A' }}</td>

<td>{{ $app->job->title ?? 'N/A' }}</td>

<td>
    @if($app->status == 'pending')
        <span class="badge badge-warning">Pending</span>
    @elseif($app->status == 'accepted')
        <span class="badge badge-success">Accepted</span>
    @else
        <span class="badge badge-danger">Rejected</span>
    @endif
</td>

<td>
@if($app->user->resume)
    <a href="{{ asset('storage/'.$app->user->resume->file_path) }}" target="_blank" class="btn btn-info btn-sm">View</a>
@else
    No Resume
@endif
</td>

<td>

<!-- STEP 1: ACCEPT / REJECT -->
@if($app->status == 'pending')

<form action="/applicant/accept/{{ $app->id }}" method="POST" class="d-inline">
@csrf
<button class="btn btn-success btn-sm">Accept</button>
</form>

<form action="/applicant/reject/{{ $app->id }}" method="POST" class="d-inline">
@csrf
<button class="btn btn-danger btn-sm">Reject</button>
</form>

@endif


<!-- STEP 2: ROUND 1 -->
@if($app->status == 'accepted' && $app->round1_status == 'pending')

<div class="mt-2">
<span class="badge badge-info">📞 Telephonic Round</span><br>

<form action="/round1/pass/{{ $app->id }}" method="POST" class="d-inline">
@csrf
<button class="btn btn-success btn-sm mt-1">Pass R1</button>
</form>

<form action="/round1/fail/{{ $app->id }}" method="POST" class="d-inline">
@csrf
<button class="btn btn-danger btn-sm mt-1">Fail R1</button>
</form>
</div>

@endif


<!-- STEP 3: ROUND 2 -->
@if($app->round1_status == 'passed' && $app->round2_status == 'pending')

<div class="mt-2">

<span class="badge badge-primary">🎥 Video Round</span>

<!-- Meeting link input -->
<form action="/applicant/meeting/{{ $app->id }}" method="POST">
@csrf
<input type="text" name="meeting_link" placeholder="Paste Google Meet link"
class="form-control mt-1 mb-1" required>
<button class="btn btn-primary btn-sm">Save Link</button>
</form>

<!-- Show link if exists -->
@if($app->meeting_link)
<a href="{{ $app->meeting_link }}" target="_blank" class="btn btn-info btn-sm mt-1">
Open Meeting
</a>
@endif

<br>

<form action="/round2/pass/{{ $app->id }}" method="POST" class="d-inline">
@csrf
<button class="btn btn-success btn-sm mt-1">Pass R2</button>
</form>

<form action="/round2/fail/{{ $app->id }}" method="POST" class="d-inline">
@csrf
<button class="btn btn-danger btn-sm mt-1">Fail R2</button>
</form>

</div>

@endif


<!-- STEP 4: FINAL RESULT -->
@if($app->round2_status == 'passed')
<span class="badge badge-success mt-2">🎉 Selected</span>
@endif

@if($app->round2_status == 'failed')
<span class="badge badge-danger mt-2">Rejected Final</span>
@endif

</td>

</tr>

@endforeach

</tbody>
</table>

</div>
</div>

</div>

</body>
</html>