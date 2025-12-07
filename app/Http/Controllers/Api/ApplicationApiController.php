<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplicationApiController extends Controller
{
    // GET /api/applications
    public function index(Request $req)
    {
        if ($req->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $apps = Application::with(['user', 'job'])
            ->latest()
            ->paginate($req->get('per_page', 10));

        return response()->json($apps);
    }

    // POST /api/jobs/{job}/apply
    public function store(Request $req, Job $job)
    {
        // Job Seeker apply, upload CV (required)
        $req->validate([
            'cv' => 'required|file|mimes:pdf|max:2048',
        ]);

        // Upload CV ke storage/app/public/cvs
        $cvPath = $req->file('cv')->store('cvs', 'public');

        // Create application
        $app = Application::create([
            'user_id' => $req->user()->id,
            'job_id' => $job->id,
            'cv' => $cvPath,
        ]);

        return response()->json([
            'message' => 'Application submitted successfully',
            'data' => $app
        ], 201);
    }
}