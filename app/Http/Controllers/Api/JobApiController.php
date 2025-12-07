<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;

class JobApiController extends Controller
{
    // LIST JOBS (with optional search & pagination)
    public function index(Request $req)
    {
        $q = Job::query();

        // optional search keyword
        if ($req->filled('keyword')) {
            $kw = $req->keyword;
            $q->where(function ($s) use ($kw) {
                $s->where('title', 'like', "%$kw%")
                  ->orWhere('company', 'like', "%$kw%")
                  ->orWhere('location', 'like', "%$kw%");
            });
        }

        $jobs = $q->orderBy('created_at', 'desc')
                  ->paginate($req->get('per_page', 10));

        return response()->json($jobs);
    }

    // SHOW SINGLE JOB
    public function show(Job $job)
    {
        return response()->json($job);
    }

    // CREATE JOB (ADMIN ONLY)
    public function store(Request $req)
    {
        if ($req->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $req->validate([
            'title' => 'required',
            'description' => 'required',
            'company' => 'required',
            'location' => 'required',
            'salary' => 'nullable',
            'type' => 'nullable|string',
        ]);

        $job = Job::create($data);

        return response()->json(['message' => 'Created', 'job' => $job], 201);
    }

    // UPDATE JOB (ADMIN ONLY)
    public function update(Request $req, Job $job)
    {
        if ($req->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $req->validate([
            'title' => 'nullable',
            'description' => 'nullable',
            'company' => 'nullable',
            'location' => 'nullable',
            'salary' => 'nullable',
            'type' => 'nullable|string',
        ]);

        $job->update($data);

        return response()->json(['message' => 'Updated', 'job' => $job]);
    }

    // DELETE JOB (ADMIN ONLY)
    public function destroy(Request $req, Job $job)
    {
        if ($req->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $job->delete();

        return response()->json(['message' => 'Deleted']);
    }
}