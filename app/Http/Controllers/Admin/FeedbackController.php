<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateFeedbackRequest;
use App\Models\Feedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    /**
     * Display a listing of visitor feedback with search and filters.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $selectedStatus = $request->query('status', 'all');
        $selectedCategory = $request->query('category', 'all');
        $selectedRating = $request->query('rating', 'all');

        $feedbacks = Feedback::query()
            ->search($search)
            ->filterStatus($selectedStatus)
            ->filterCategory($selectedCategory)
            ->filterRating($selectedRating)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $totalFeedback = Feedback::count();
        $unreadCount = Feedback::where('status', Feedback::STATUS_UNREAD)->count();
        $readCount = Feedback::where('status', Feedback::STATUS_READ)->count();
        $resolvedCount = Feedback::where('status', Feedback::STATUS_RESOLVED)->count();
        $averageRating = $totalFeedback > 0
            ? round((float) Feedback::avg('rating'), 1)
            : 0.0;

        $categories = Feedback::CATEGORIES;
        $statuses = Feedback::STATUSES;

        return view('admin.feedback.index', compact(
            'feedbacks',
            'search',
            'selectedStatus',
            'selectedCategory',
            'selectedRating',
            'totalFeedback',
            'unreadCount',
            'readCount',
            'resolvedCount',
            'averageRating',
            'categories',
            'statuses'
        ));
    }

    /**
     * Update the review status and internal admin note of a feedback entry.
     */
    public function update(UpdateFeedbackRequest $request, Feedback $feedback): RedirectResponse
    {
        $validated = $request->validated();
        $status = $validated['status'];

        $feedback->update([
            'status' => $status,
            'admin_note' => ! empty($validated['admin_note']) ? trim($validated['admin_note']) : null,
            'reviewed_at' => $status === Feedback::STATUS_UNREAD ? null : now(),
        ]);

        return redirect()
            ->route('admin.feedback.index')
            ->with('success', 'Status feedback dari "'.$feedback->name.'" berhasil diperbarui.');
    }

    /**
     * Remove the specified feedback entry from storage.
     */
    public function destroy(Feedback $feedback): RedirectResponse
    {
        $senderName = $feedback->name;
        $feedback->delete();

        return redirect()
            ->route('admin.feedback.index')
            ->with('success', 'Feedback dari "'.$senderName.'" berhasil dihapus.');
    }
}
