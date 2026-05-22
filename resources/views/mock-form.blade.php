<form method="POST" action="/mock-interview">
    @csrf

    <h3>Paste Your Resume</h3>

    <textarea name="resume_text" rows="10" class="form-control"></textarea>

    <br>
    <button class="btn btn-primary">Start Mock Interview</button>
</form>