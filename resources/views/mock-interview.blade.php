<!DOCTYPE html>
<html>
<head>
<title>AI Mock Interview</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

<style>
body { background:#f4f6fb; }

.chat-box {
    height: 400px;
    overflow-y: auto;
    background: white;
    padding: 15px;
    border-radius: 10px;
}

.user { text-align:right; margin:10px; }
.ai { text-align:left; margin:10px; }
</style>
</head>

<body>

<div class="container mt-5">

<h4>🤖 AI Mock Interview</h4>

<!-- SUCCESS MESSAGE -->
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<!-- ERROR MESSAGE -->
@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<!-- Upload Resume -->
<form action="/mock-interview/upload" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="resume" required>
    <button class="btn btn-success btn-sm">Upload Resume</button>
</form>

<br>

<!-- ✅ SHOW QUESTIONS SAFELY -->
@if(isset($questions) && is_array($questions) && count($questions) > 0)
    <div class="mt-4">
        <h5>🧠 AI Generated Questions</h5>

        @foreach($questions as $q)
            @if(trim($q) != '')
                <div class="alert alert-info">
                    {{ $q }}
                </div>
            @endif
        @endforeach
    </div>
@endif

<!-- Chat -->
<div class="chat-box mt-4" id="chat"></div>

<div class="d-flex mt-3">
    <input type="text" id="msg" class="form-control" placeholder="Type your answer...">
    <button onclick="sendMsg()" class="btn btn-primary ml-2">Send</button>
</div>

</div>

<script>

// SEND MESSAGE TO AI
function sendMsg() {

    let msg = document.getElementById('msg').value;
    if(!msg) return;

    let chat = document.getElementById('chat');

    // USER MESSAGE
    chat.innerHTML += `<div class="user">🧑 ${msg}</div>`;

    fetch('/mock-interview/chat', {
        method:'POST',
        headers:{
            'Content-Type':'application/json',
            'X-CSRF-TOKEN':'{{ csrf_token() }}'
        },
        body: JSON.stringify({message:msg})
    })
    .then(res => res.json())
    .then(data => {

        // AI RESPONSE
        chat.innerHTML += `<div class="ai">🤖 ${data.reply}</div>`;

        document.getElementById('msg').value = '';
        chat.scrollTop = chat.scrollHeight;
    });
}

</script>

</body>
</html>