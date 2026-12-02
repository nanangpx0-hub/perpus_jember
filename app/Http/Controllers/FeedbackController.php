<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFeedbackRequest;
use App\Models\Feedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    /**
     * Display the public feedback submission page for guests.
     */
    public function index(): View
    {
        $categories = Feedback::CATEGORIES;
        $totalFeedback = Feedback::count();
        $averageRating = $totalFeedback > 0
            ? round((float) Feedback::avg('rating'), 1)
            : 5.0;

        return view('guest.pages.feedback.index', compact(
            'categories',
            'totalFeedback',
            'averageRating'
        ));
    }

    /**
     * Store newly submitted feedback from a website visitor.
     */
    public function store(StoreFeedbackRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Feedback::create([
            'name' => trim($validated['name']),
            'email' => ! empty($validated['email']) ? trim($validated['email']) : null,
            'category' => $validated['category'],
            'rating' => (int) $validated['rating'],
            'message' => trim($validated['message']),
            'status' => Feedback::STATUS_UNREAD,
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 250, ''),
        ]);

        return redirect()
            ->route('feedback.index')
            ->with('success', 'Terima kasih! Feedback Anda telah berhasil dikirim dan sangat berarti bagi pengembangan website kami.');
    }
}
