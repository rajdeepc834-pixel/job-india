<?php

namespace App\Http\Controllers;

use Smalot\PdfParser\Parser;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\User;
use App\Models\Resume;
use App\Models\Job;
use App\Models\Application;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function signin():view
    {
        return view('signin');
    }
     public function register(Request $request)
    {
        $user = User::create([

            'name' => $request->name,
            'email' => $request->email,

            'password' => Hash::make($request->password),

            'role' => $request->role,
            'phone' => $request->phone,
        ]);

        // login automatically
        Auth::login($user);

        // redirect based on role
        if($user->role == 'recruiter')
        {
            return redirect('/recruiter/dashboard');
        }
        else
        {
            return redirect('/dashboard');
        }
    }

    public function recruiterdashboard():view
    {
        return view('recruiterdashboard');
    }
    // LOGIN
public function login(Request $request)
{
    // ✅ VALIDATION
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:4'
    ]);

    // ✅ GET CREDENTIALS
    $credentials = $request->only('email', 'password');

    // ✅ REMEMBER ME
    $remember = $request->has('remember');

    // ✅ ATTEMPT LOGIN
    if (Auth::attempt($credentials, $remember)) {

        // regenerate session (security)
        $request->session()->regenerate();

        $user = Auth::user();

        // ✅ ROLE BASED REDIRECT
        if ($user->role === 'recruiter') {
            return redirect()->intended('/recruiter/dashboard');
        }

        return redirect()->intended('/dashboard');
    }

    // ❌ LOGIN FAILED
    return back()->with('error', 'Invalid Email or Password')->withInput();
}

public function logout()
{
    Auth::logout();

    return redirect('/login');
}
public function myResumes()
{
    $resumes = Resume::where('user_id',Auth::id())->get();
    return view ('myresume',compact('resumes'));
}
public function uploadResume(Request $request)
{
    $request->validate([
        'resume' => 'required|mimes:pdf,doc,docx|max:2048'
    ]);

    // store file
    $path = $request->file('resume')->store('resumes', 'public');

    // save to DB
    Resume::create([
        'user_id' => Auth::id(),
        'file_path' => $path
    ]);

    return back()->with('success', 'Resume Uploaded!');
}
public function deleteResume($id)
{
    $resume = Resume::findOrFail($id);

    // security check (VERY IMPORTANT)
    if ($resume->user_id != Auth::id()) {
        return back()->with('error', 'Unauthorized action');
    }

    // delete file from storage
    if (Storage::disk('public')->exists($resume->file_path)) {
        Storage::disk('public')->delete($resume->file_path);
    }

    // delete from database
    $resume->delete();

    return back()->with('success', 'Resume deleted successfully');
}
public function showJobForm()
{
    return view('post-job');
}
public function storeJob(Request $request)
{
    $request->validate([
        'title' => 'required',
        'company' => 'required',
        'location' => 'required',
        'description' => 'required'
    ]);

    Job::create([
        'user_id' => Auth::id(),
        'title' => $request->title,
        'company' => $request->company,
        'location' => $request->location,
        'description' => $request->description
    ]);

    return back()->with('success', 'Job Posted Successfully!');
}

public function jobs()
{
    $jobs = job::all();
    return view ('jobs',compact('jobs'));
}



public function applyJob(Request $request)
{
    $exists = Application::where('user_id', Auth::id())
                ->where('job_id', $request->job_id)
                ->exists();

    if($exists){
        return back()->with('success', 'Already Applied ✅');
    }
    Application::create([
        'user_id' => Auth::id(),
        'job_id' => $request->job_id
    ]);

    return back()->with('success', 'Applied Successfully!');
}
public function showApplicants()
{
    $applications = Application::with(['user.resume', 'job'])->get();

    return view('applicants', compact('applications'));
}
public function acceptApplicant($id)
{
    $app = \App\Models\Application::findOrFail($id);

    $app->status = 'accepted';
    $app->round1_status = 'pending'; // 
    $app->round2_status = 'pending'; // 
    $app->save();

    return back()->with('success', 'Applicant Accepted');
}

public function rejectApplicant($id)
{
    $app = Application::findOrFail($id);

    $app->status = 'rejected';

    $app->save();

    return back()->with('success','Candidate rejected');
}

public function matches()
{
    $applications = \App\Models\Application::with('job')
        ->where('user_id', auth()->id())
        ->get();

    return view('matches', compact('applications'));
}

    public function passRound1($id)
{
    $app = Application::findOrFail($id);

    $app->round1_status = 'passed';
    $app->round2_status = 'pending'; // move to video round

    $app->save();

    return back()->with('success','Moved to Round 2');
}

public function failRound1($id)
{
    $app = Application::findOrFail($id);

    $app->round1_status = 'failed';

    $app->save();

    return back()->with('success','Candidate failed Round 1');
}
public function addMeeting($id, Request $request)
{
    $app = Application::findOrFail($id);

    $app->meeting_link = $request->link;

    $app->save();

    return back()->with('success','Meeting link added');
}
public function passRound2($id)
{
    $app = Application::findOrFail($id);

    $app->round2_status = 'passed';

    $app->save();

    return back()->with('success','Candidate Selected 🎉');
}

public function failRound2($id)
{
    $app = Application::findOrFail($id);

    $app->round2_status = 'failed';

    $app->save();

    return back()->with('success','Candidate rejected in final round');
}
public function addMeetingLink(Request $request, $id)
{
    $app = Application::findOrFail($id);

    $app->meeting_link = $request->meeting_link;
    $app->save();

    return back()->with('success', 'Meeting link added!');
}

public function dashboard()
{
    $userId = Auth::id();

    // total applications (job matches)
    $totalMatches = Application::where('user_id', $userId)->count();

    // interviews (accepted users)
    $interviews = Application::where('user_id', $userId)
                    ->where('status', 'accepted')
                    ->count();

    // rejected users
    $rejections = Application::where('user_id', $userId)
                    ->where('status', 'rejected')
                    ->count();

    // recent applications (for table)
    $applications = Application::with('job')
                        ->where('user_id', $userId)
                        ->latest()
                        ->take(5)
                        ->get();

    return view('dashboard', compact(
        'totalMatches',
        'interviews',
        'rejections',
        'applications'
    ));
}

public function mockInterview()
{
    return view('mock-interview');
}
// public function uploadInterviewResume(Request $request)
// {
//     $request->validate([
//         'resume' => 'required|mimes:jpg,jpeg,png,pdf|max:2048'
//     ]);

//     $path = $request->file('resume')->store('interview', 'public');

//     return back()->with('success', 'Resume uploaded!');
// }
public function chatAI(Request $request)
{
    $msg = $request->message;

    $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
    ])->post('https://api.openai.com/v1/chat/completions', [
        'model' => 'gpt-4o-mini',
        'messages' => [
            [
                'role' => 'system',
                'content' => 'You are a friendly technical interviewer. Ask simple beginner coding questions (HTML, PHP, JS). One question at a time.'
            ],
            [
                'role' => 'user',
                'content' => $msg
            ]
        ],
    ]);

    return response()->json([
        'reply' => $response['choices'][0]['message']['content']
    ]);
}


public function processMockInterview(Request $request)
{
    $request->validate([
        'resume' => 'required|mimes:pdf|max:2048'
    ]);

    try {

        // store file
        $path = $request->file('resume')->store('mock', 'public');
        $fullPath = storage_path('app/public/' . $path);

        // extract PDF text
        $parser = new \Smalot\PdfParser\Parser();
        $pdf = $parser->parseFile($fullPath);
        $resumeText = $pdf->getText();

        if(empty($resumeText)){
            return back()->with('error', 'Could not read PDF content');
        }

        // AI CALL
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
        ])->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-4o-mini',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'Generate 5 interview questions based on this resume. Each question on new line.'
                ],
                [
                    'role' => 'user',
                    'content' => $resumeText
                ]
            ],
        ]);

        // 🔥 SHOW REAL ERROR HERE
        if(!$response->successful()){
            return back()->with('error', $response->body());
        }

        $text = $response['choices'][0]['message']['content'] ?? '';

        if(empty($text)){
            return back()->with('error', 'AI returned empty response');
        }

        $questions = explode("\n", $text);
        $questions = array_filter($questions);

        return view('mock-interview', compact('questions'));

    } catch (\Exception $e) {
        return back()->with('error', $e->getMessage());
    }
}

}