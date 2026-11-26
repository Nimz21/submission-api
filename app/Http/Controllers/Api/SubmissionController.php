<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\QueryException;
use App\Models\OutboxEvent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubmissionController extends Controller
{
    public function index($form_id)
    {
    // Get submissions for the given form_id
    $submissions = Submission::where('form_id', $form_id)
        ->orderBy('id', 'desc')
        ->paginate(10);

    return response()->json([
        'success' => true,
        'message' => 'Submissions retrieved successfully',

        'data' => $submissions->items(),

        'pagination' => [
            'current_page' => $submissions->currentPage(),
            'per_page' => $submissions->perPage(),
            'total' => $submissions->total(),
            'last_page' => $submissions->lastPage(),
            'next_page_url' => $submissions->nextPageUrl(),
            'prev_page_url' => $submissions->previousPageUrl()
        ]
    ], 200);
    }
    public function store(Request $request)
    {
        try {

    $submission = DB::transaction(function () use ($request) {

        $submission = Submission::create([
            'form_id' => $request->form_id,
            'idempotency_key' => $request->idempotency_key,
            'email' => $request->email,
            'data' => $request->data,
        ]);

        // Create event in the same database transaction
        OutboxEvent::create([
            'event_id' => (string) Str::uuid(),

            'event_type' => 'submission.created',

            'payload' => [
                'submission_id' => $submission->id,
                'form_id' => $submission->form_id,
                'email' => $submission->email,
                'created_at' => $submission->created_at->toISOString(),
            ],
        ]);

        return $submission;
    });

    return response()->json([
        'success' => true,
        'message' => 'Submission created successfully',
        'data' => $submission
    ], 201);

} catch (\Illuminate\Database\QueryException $e) {

    $existing = Submission::where(
        'idempotency_key',
        $request->idempotency_key
    )->first();

    if ($existing) {
        return response()->json([
            'success' => true,
            'message' => 'Submission already exists',
            'data' => $existing
        ], 200);
    }

    throw $e;
    }
 }
}