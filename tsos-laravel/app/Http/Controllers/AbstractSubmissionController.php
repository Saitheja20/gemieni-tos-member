<?php

namespace App\Http\Controllers;

use App\Models\AbstractSubmission;
use App\Services\AbstractSubmissionService;
use Illuminate\Http\Request;

class AbstractSubmissionController extends Controller
{
    protected AbstractSubmissionService $submissionService;

    public function __construct(AbstractSubmissionService $submissionService)
    {
        $this->submissionService = $submissionService;
    }

    /**
     * Display the submission form
     */
    public function create()
    {
        return view('abstracts.create');
    }

    /**
     * Store submitted abstract
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'Chief_Author'  => 'required|string|max:255',
            'abstracttitle' => 'required|string|max:500',
            'email'         => 'required|email|max:255',
            'phone'         => 'required|string|max:20',
            'description'   => 'required|string',
        ]);

        $submission = $this->submissionService->createSubmission($request->all());

        return redirect()->route('abstracts.show', $submission->id)
            ->with('success', "Abstract submitted successfully! Reference ID: {$submission->printno}");
    }

    /**
     * View submitted abstract receipt
     */
    public function show(AbstractSubmission $abstract)
    {
        return view('abstracts.show', compact('abstract'));
    }
}
