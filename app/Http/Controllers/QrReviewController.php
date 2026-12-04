<?php

namespace App\Http\Controllers;

use App\Models\QrCode;
use App\Models\QrScan;
use App\Models\Review;
use App\Models\Setting;
use App\Services\QrReviewService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class QrReviewController extends Controller
{
    protected QrReviewService $qrReviewService;

    public function __construct(QrReviewService $qrReviewService)
    {
        $this->qrReviewService = $qrReviewService;
    }

    /**
     * Mobile-first QR Review Landing Page
     */
    public function showReviewPage(Request $request, ?string $code = null)
    {
        $qrCode = null;
        $table = null;

        if ($code) {
            // First check if $code is a table qr_token or table_number
            $table = \App\Models\RestaurantTable::where('qr_token', $code)
                ->orWhere('table_number', $code)
                ->first();

            if ($table) {
                $qrCode = $table->qrCode ?: $table->ensureQrCode();
                session()->put('dining_table_id', $table->id);
                session()->put('dining_table_number', $table->table_number);
                session()->put('dining_table_token', $table->qr_token);
            } else {
                $qrCode = QrCode::where('code', $code)->where('is_active', true)->first();
                if ($qrCode && $qrCode->restaurant_table_id) {
                    $table = $qrCode->restaurantTable;
                }
            }

            if ($qrCode) {
                // Record scan
                $qrCode->increment('scan_count');
                $scan = QrScan::create([
                    'qr_code_id' => $qrCode->id,
                    'ip_address' => $request->ip(),
                    'user_agent' => substr((string) $request->userAgent(), 0, 500),
                    'scanned_at' => now(),
                ]);
                session()->put('current_qr_scan_id', $scan->id);
                session()->put('current_qr_code_id', $qrCode->id);
            }
        } elseif (session()->has('dining_table_id')) {
            $table = \App\Models\RestaurantTable::find(session('dining_table_id'));
            if ($table && $table->qrCode) {
                $qrCode = $table->qrCode;
            }
        }

        $googleReviewUrl = Setting::get('google_review_url', 'https://g.page/r/AURA-RESTAURANT/review');
        $restaurantName = Setting::get('restaurant_name', 'AURA Restaurant');

        return view('pages.review', compact('qrCode', 'table', 'googleReviewUrl', 'restaurantName'));
    }

    /**
     * AI Review Suggestion API
     */
    public function getSuggestions(Request $request)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'topics' => 'nullable|array',
            'topics.*' => 'string',
            'language' => 'nullable|string|in:en,hi,hinglish',
            'notes' => 'nullable|string|max:500',
        ]);

        $rating = (int) $validated['rating'];
        $topics = $validated['topics'] ?? ['Overall Experience'];
        $language = $validated['language'] ?? 'en';
        $notes = $validated['notes'] ?? null;

        $suggestions = $this->qrReviewService->generateReviewSuggestions($rating, $topics, $language, $notes);

        return response()->json([
            'success' => true,
            'suggestions' => $suggestions,
        ]);
    }

    /**
     * Submit Internal Review
     */
    public function submitReview(Request $request)
    {
        $validated = $request->validate([
            'qr_code_id' => 'nullable|exists:qr_codes,id',
            'customer_name' => 'nullable|string|max:100',
            'customer_phone' => 'nullable|string|max:20',
            'rating' => 'required|integer|min:1|max:5',
            'topics' => 'nullable|array',
            'suggested_review' => 'nullable|string',
            'final_review' => 'required|string|max:2000',
            'language' => 'nullable|string|max:20',
        ]);

        $qrCodeId = $validated['qr_code_id'] ?? session()->get('current_qr_code_id');

        $review = Review::create([
            'qr_code_id' => $qrCodeId,
            'customer_name' => $validated['customer_name'] ?? 'Guest Diner',
            'customer_phone' => $validated['customer_phone'] ?? null,
            'rating' => $validated['rating'],
            'topics' => $validated['topics'] ?? [],
            'suggested_review' => $validated['suggested_review'] ?? null,
            'final_review' => $validated['final_review'],
            'language' => $validated['language'] ?? 'en',
            'is_approved' => true,
            'is_featured' => ($validated['rating'] >= 5),
        ]);

        if ($qrCodeId) {
            QrCode::where('id', $qrCodeId)->increment('review_count');
        }

        $scanId = session()->get('current_qr_scan_id');
        if ($scanId) {
            QrScan::where('id', $scanId)->update(['converted_to_review' => true]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Thank you for your valuable review!',
            'review_id' => $review->id,
        ]);
    }

    /**
     * Track Google Review Button Click
     */
    public function trackGoogleClick(Request $request)
    {
        $qrCodeId = $request->input('qr_code_id') ?? session()->get('current_qr_code_id');
        if ($qrCodeId) {
            QrCode::where('id', $qrCodeId)->increment('google_clicks');
        }

        $scanId = session()->get('current_qr_scan_id');
        if ($scanId) {
            QrScan::where('id', $scanId)->update(['clicked_google_review' => true]);
        }

        $reviewId = $request->input('review_id');
        if ($reviewId) {
            Review::where('id', $reviewId)->update(['clicked_google_review' => true]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Render SVG QR Code directly
     */
    public function qrSvg(string $code)
    {
        $qrCode = QrCode::where('code', $code)->first();
        $targetUrl = $qrCode ? $qrCode->target_url : url('/review/' . $code);
        $svg = $this->qrReviewService->generateSvg($targetUrl, 300);

        return Response::make($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}

