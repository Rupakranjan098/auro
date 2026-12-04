<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QrCode;
use App\Models\QrScan;
use App\Models\Review;
use App\Models\AdminAuditLog;
use App\Services\QrReviewService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminQrReviewController extends Controller
{
    protected QrReviewService $qrService;

    public function __construct(QrReviewService $qrService)
    {
        $this->qrService = $qrService;
    }

    /**
     * QR Code Generator & Analytics Dashboard
     */
    public function index()
    {
        $qrCodes = QrCode::withCount(['scans', 'reviews'])->get();

        // Analytics
        $totalScans = QrCode::sum('scan_count');
        $totalReviews = Review::count();
        $googleClicks = QrCode::sum('google_clicks');
        $averageRating = Review::avg('rating') ?: 5.0;
        $conversionRate = $totalScans > 0 ? round(($totalReviews / $totalScans) * 100, 1) : 0;

        $reviews = Review::latest()->paginate(15);

        return view('admin.qr-reviews.index', compact(
            'qrCodes',
            'totalScans',
            'totalReviews',
            'googleClicks',
            'averageRating',
            'conversionRate',
            'reviews'
        ));
    }

    /**
     * Generate New QR Code (Table, Bill, Restaurant)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'type' => 'required|in:general,table,bill',
            'table_number' => 'nullable|string|max:20',
        ]);

        $code = Str::upper(Str::random(8));
        $targetUrl = url('/review/' . $code);

        $qrCode = QrCode::create([
            'code' => $code,
            'title' => $validated['title'],
            'type' => $validated['type'],
            'table_number' => $validated['table_number'] ?? null,
            'target_url' => $targetUrl,
            'is_active' => true,
        ]);

        AdminAuditLog::record('created_qr_code', 'qr_reviews', ['code' => $code, 'title' => $qrCode->title]);

        return redirect()->back()->with('success', "QR Code '{$qrCode->title}' generated successfully.");
    }

    /**
     * Batch Generate Table QRs (e.g. Tables 1 to 20)
     */
    public function batchGenerateTables(Request $request)
    {
        $validated = $request->validate([
            'start_table' => 'required|integer|min:1',
            'end_table' => 'required|integer|gte:start_table|max:100',
        ]);

        $createdCount = 0;
        for ($i = (int)$validated['start_table']; $i <= (int)$validated['end_table']; $i++) {
            $tableName = 'Table ' . $i;
            $existing = QrCode::where('type', 'table')->where('table_number', (string)$i)->first();
            if (!$existing) {
                $code = 'AURA-T' . str_pad($i, 2, '0', STR_PAD_LEFT) . '-' . Str::upper(Str::random(4));
                QrCode::create([
                    'code' => $code,
                    'title' => $tableName . ' Tent Card',
                    'type' => 'table',
                    'table_number' => (string)$i,
                    'target_url' => url('/review/' . $code),
                    'is_active' => true,
                ]);
                $createdCount++;
            }
        }

        AdminAuditLog::record('batch_generated_table_qrs', 'qr_reviews', ['count' => $createdCount]);

        return redirect()->back()->with('success', "Generated {$createdCount} table QR codes.");
    }

    /**
     * Printable Table Tent Card / Standee Preview
     */
    public function printStandee(int $id)
    {
        $qrCode = QrCode::findOrFail($id);
        $svgQr = $this->qrService->generateSvg($qrCode->target_url, 260);

        return view('admin.qr-reviews.print-standee', compact('qrCode', 'svgQr'));
    }

    /**
     * Delete QR Code
     */
    public function destroy(int $id)
    {
        $qrCode = QrCode::findOrFail($id);
        $title = $qrCode->title;
        $qrCode->delete();

        AdminAuditLog::record('deleted_qr_code', 'qr_reviews', ['title' => $title]);

        return redirect()->back()->with('success', "QR code '{$title}' removed.");
    }
}

