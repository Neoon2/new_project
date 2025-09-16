<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class FaqController extends Controller
{
    /**
     * Display the FAQ page
     */
    public function showFaqPage(): View
    {
        $faqs = Faq::active()->ordered()->get();
        return view('faq', compact('faqs'));
    }

    /**
     * Display a listing of the FAQs for API
     */
    public function index(): JsonResponse
    {
        $faqs = Faq::active()->ordered()->get();
        return response()->json($faqs);
    }

    /**
     * Display all FAQs for admin (including inactive)
     */
    public function adminIndex(): JsonResponse
    {
        $faqs = Faq::ordered()->get();
        return response()->json($faqs);
    }

    /**
     * Store a newly created FAQ
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'question' => 'required|string|max:255',
                'answer' => 'required|string',
                'is_active' => 'boolean',
                'sort_order' => 'integer|min:0',
            ]);

            // Set default values
            $validated['is_active'] = $validated['is_active'] ?? true;
            $validated['sort_order'] = $validated['sort_order'] ?? 0;

            $faq = Faq::create($validated);

            // Log the activity
            ActivityLogger::logCreate($faq, "Created new FAQ: {$faq->question}");

            return response()->json([
                'success' => true,
                'message' => 'FAQ created successfully',
                'data' => $faq
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create FAQ'
            ], 500);
        }
    }

    /**
     * Display the specified FAQ
     */
    public function show(Faq $faq): JsonResponse
    {
        return response()->json($faq);
    }

    /**
     * Update the specified FAQ
     */
    public function update(Request $request, Faq $faq): JsonResponse
    {
        try {
            $validated = $request->validate([
                'question' => 'required|string|max:255',
                'answer' => 'required|string',
                'is_active' => 'boolean',
                'sort_order' => 'integer|min:0',
            ]);

            $oldValues = $faq->toArray();
            $faq->update($validated);

            // Log the activity
            ActivityLogger::logUpdate($faq, $oldValues, "Updated FAQ: {$faq->question}");

            return response()->json([
                'success' => true,
                'message' => 'FAQ updated successfully',
                'data' => $faq
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update FAQ'
            ], 500);
        }
    }

    /**
     * Remove the specified FAQ
     */
    public function destroy(Faq $faq): JsonResponse
    {
        try {
            // Log the activity before deletion
            ActivityLogger::logDelete($faq, "Deleted FAQ: {$faq->question}");
            
            $faq->delete();

            return response()->json([
                'success' => true,
                'message' => 'FAQ deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete FAQ'
            ], 500);
        }
    }

    /**
     * Toggle FAQ active status
     */
    public function toggleStatus(Faq $faq): JsonResponse
    {
        try {
            $oldStatus = $faq->is_active;
            $faq->update(['is_active' => !$faq->is_active]);

            // Log the activity
            if ($faq->is_active) {
                ActivityLogger::logActivate($faq, "Activated FAQ: {$faq->question}");
            } else {
                ActivityLogger::logDeactivate($faq, "Deactivated FAQ: {$faq->question}");
            }

            return response()->json([
                'success' => true,
                'message' => 'FAQ status updated successfully',
                'data' => $faq
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update FAQ status'
            ], 500);
        }
    }
}
