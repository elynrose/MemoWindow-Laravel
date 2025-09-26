<?php

namespace App\Http\Controllers;

use App\Models\EmailTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class EmailTemplateController extends Controller
{
    /**
     * Display a listing of email templates.
     */
    public function index()
    {
        $templates = EmailTemplate::orderBy('category')->orderBy('name')->get();
        $categories = EmailTemplate::getCategories();
        
        return view('admin.email-templates', compact('templates', 'categories'));
    }

    /**
     * Show the form for creating a new email template.
     */
    public function create()
    {
        $categories = EmailTemplate::getCategories();
        $defaultVariables = (new EmailTemplate())->getDefaultVariables();
        
        return view('admin.email-templates.create', compact('categories', 'defaultVariables'));
    }

    /**
     * Store a newly created email template.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:email_templates,name',
            'subject' => 'required|string|max:255',
            'body_html' => 'required|string',
            'body_text' => 'nullable|string',
            'category' => 'required|string|in:' . implode(',', array_keys(EmailTemplate::getCategories())),
            'variables' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $template = EmailTemplate::create([
                'name' => $request->name,
                'subject' => $request->subject,
                'body_html' => $request->body_html,
                'body_text' => $request->body_text,
                'category' => $request->category,
                'variables' => $request->variables ?? [],
                'is_active' => $request->boolean('is_active', true),
            ]);

            Log::info('Email template created', [
                'template_id' => $template->id,
                'template_name' => $template->name,
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Email template created successfully',
                'data' => $template,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to create email template', [
                'error' => $e->getMessage(),
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create email template',
            ], 500);
        }
    }

    /**
     * Display the specified email template.
     */
    public function show(EmailTemplate $emailTemplate)
    {
        return response()->json([
            'success' => true,
            'data' => $emailTemplate,
        ]);
    }

    /**
     * Show the form for editing the specified email template.
     */
    public function edit(EmailTemplate $emailTemplate)
    {
        $categories = EmailTemplate::getCategories();
        $defaultVariables = (new EmailTemplate())->getDefaultVariables();
        
        return view('admin.email-templates.edit', compact('emailTemplate', 'categories', 'defaultVariables'));
    }

    /**
     * Update the specified email template.
     */
    public function update(Request $request, EmailTemplate $emailTemplate)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:email_templates,name,' . $emailTemplate->id,
            'subject' => 'required|string|max:255',
            'body_html' => 'required|string',
            'body_text' => 'nullable|string',
            'category' => 'required|string|in:' . implode(',', array_keys(EmailTemplate::getCategories())),
            'variables' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $emailTemplate->update([
                'name' => $request->name,
                'subject' => $request->subject,
                'body_html' => $request->body_html,
                'body_text' => $request->body_text,
                'category' => $request->category,
                'variables' => $request->variables ?? [],
                'is_active' => $request->boolean('is_active', true),
            ]);

            Log::info('Email template updated', [
                'template_id' => $emailTemplate->id,
                'template_name' => $emailTemplate->name,
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Email template updated successfully',
                'data' => $emailTemplate,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to update email template', [
                'template_id' => $emailTemplate->id,
                'error' => $e->getMessage(),
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update email template',
            ], 500);
        }
    }

    /**
     * Remove the specified email template.
     */
    public function destroy(EmailTemplate $emailTemplate)
    {
        try {
            $templateName = $emailTemplate->name;
            $emailTemplate->delete();

            Log::info('Email template deleted', [
                'template_name' => $templateName,
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Email template deleted successfully',
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to delete email template', [
                'template_id' => $emailTemplate->id,
                'error' => $e->getMessage(),
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete email template',
            ], 500);
        }
    }

    /**
     * Toggle template active status.
     */
    public function toggleActive(EmailTemplate $emailTemplate)
    {
        try {
            $emailTemplate->update(['is_active' => !$emailTemplate->is_active]);

            Log::info('Email template status toggled', [
                'template_id' => $emailTemplate->id,
                'template_name' => $emailTemplate->name,
                'new_status' => $emailTemplate->is_active,
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Template status updated successfully',
                'is_active' => $emailTemplate->is_active,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to toggle email template status', [
                'template_id' => $emailTemplate->id,
                'error' => $e->getMessage(),
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update template status',
            ], 500);
        }
    }

    /**
     * Preview template with sample data.
     */
    public function preview(EmailTemplate $emailTemplate)
    {
        $sampleVariables = [
            'user_name' => 'John Doe',
            'user_email' => 'john@example.com',
            'site_name' => config('app.name'),
            'site_url' => config('app.url'),
            'current_year' => date('Y'),
        ];

        $rendered = $emailTemplate->render($sampleVariables);

        return response()->json([
            'success' => true,
            'data' => $rendered,
        ]);
    }

    /**
     * Duplicate an existing template.
     */
    public function duplicate(EmailTemplate $emailTemplate)
    {
        try {
            $newTemplate = $emailTemplate->replicate();
            $newTemplate->name = $emailTemplate->name . ' (Copy)';
            $newTemplate->is_active = false;
            $newTemplate->save();

            Log::info('Email template duplicated', [
                'original_template_id' => $emailTemplate->id,
                'new_template_id' => $newTemplate->id,
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Email template duplicated successfully',
                'data' => $newTemplate,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to duplicate email template', [
                'template_id' => $emailTemplate->id,
                'error' => $e->getMessage(),
                'admin_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to duplicate email template',
            ], 500);
        }
    }
}