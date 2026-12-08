<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Mail\AbstractSubmitted;
use App\Mail\SubmissionConfirmation;
use Illuminate\Support\Facades\Validator;
use App\Models\PaperSubmission;
use Exception;

class PaperSubmissionController extends Controller
{
    public function store(Request $request)
    {
        $fields = \App\Models\SubmitPaperField::orderBy('sort_order')->get();
        $rules = [
            'abstract_file' => 'required|file|mimes:doc,docx,pdf|max:5120',
        ];

        foreach ($fields as $field) {
            $rule = [];
            if ($field->is_required) {
                $rule[] = 'required';
            } else {
                $rule[] = 'nullable';
            }
            if ($field->type === 'email') {
                $rule[] = 'email';
            }
            $rules['dynamic_' . $field->name] = implode('|', $rule);
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Store the file temporarily
            $file = $request->file('abstract_file');
            $originalName = $file->getClientOriginalName();
            $destDir = storage_path('app/public/abstracts');
            if (!is_dir($destDir)) {
                @mkdir($destDir, 0755, true);
            }
            $path = $file->storeAs('abstracts', time() . '_' . $originalName, 'public');
            $absolutePath = storage_path('app/public/' . $path);

            // Extract dynamic form data (and map standard columns for backward compatibility)
            $formData = [];
            $submitterEmail = $request->input('email') ?? $request->input('dynamic_email');
            $emailData = [];

            foreach ($fields as $field) {
                $val = $request->input('dynamic_' . $field->name, $request->input($field->name));
                $formData[$field->name] = $val;
                $emailData[$field->label] = $val;

                if ($field->name === 'email' || strtolower($field->label) === 'email') {
                    $submitterEmail = $val ?: $submitterEmail;
                }
            }

            if ($fields->isEmpty()) {
                foreach (['title', 'name', 'email', 'contact_number', 'organization', 'country', 'interested_in', 'track'] as $stdKey) {
                    if ($request->filled($stdKey)) {
                        $formData[$stdKey] = $request->input($stdKey);
                        $emailData[ucwords(str_replace('_', ' ', $stdKey))] = $request->input($stdKey);
                    }
                }
            }

            // Save to database first so submission record is guaranteed even if mail transport fails
            $submission = PaperSubmission::create([
                'title' => $formData['title'] ?? $request->input('title'),
                'name' => $formData['name'] ?? $request->input('name'),
                'email' => $submitterEmail,
                'contact_number' => $formData['contact_number'] ?? $formData['phone'] ?? $request->input('contact_number'),
                'organization' => $formData['organization'] ?? $request->input('organization'),
                'country' => $formData['country'] ?? $request->input('country'),
                'interested_in' => $formData['interested_in'] ?? $request->input('interested_in'),
                'track' => $formData['track'] ?? $request->input('track'),
                'form_data' => $formData,
                'abstract_file_path' => $path,
            ]);

            try {
                // Send email to Admin
                Mail::to('salamzubi8@gmail.com')->send(new AbstractSubmitted(
                    $emailData,
                    $absolutePath,
                    $originalName
                ));

                // Send thank-you confirmation email to the submitter
                if ($submitterEmail) {
                    Mail::to($submitterEmail)->send(new SubmissionConfirmation(
                        $emailData
                    ));
                }
            } catch (Exception $mailException) {
                \Illuminate\Support\Facades\Log::warning('Paper submission mail failed: ' . $mailException->getMessage(), [
                    'submission_id' => $submission->id ?? null,
                ]);
            }

            return response()->json([
                'success' => true,
                'id' => $submission->id,
                'message' => 'Abstract submitted successfully!'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to save abstract submission. Please check input fields.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
