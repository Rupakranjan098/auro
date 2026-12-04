<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Services\PaymentGatewayService;
use Illuminate\Http\Request;

class AdminPaymentController extends Controller
{
    protected PaymentGatewayService $paymentService;

    public function __construct(PaymentGatewayService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Payment Dashboard and Transactions List
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');
        $gateway = $request->query('gateway');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        // Query transactions
        $query = Payment::with(['order', 'user']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('transaction_id', 'like', "%{$search}%")
                  ->orWhereHas('order', function ($oq) use ($search) {
                      $oq->where('order_number', 'like', "%{$search}%")
                         ->orWhere('customer_name', 'like', "%{$search}%")
                         ->orWhere('customer_phone', 'like', "%{$search}%");
                  });
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($gateway) {
            $query->where('gateway', $gateway);
        }

        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $payments = $query->latest()->paginate(15)->withQueryString();

        // Metrics
        $totalTransactions = Payment::count();
        $successfulPayments = Payment::where('status', 'successful')->count();
        $pendingPayments = Payment::where('status', 'pending')->count();
        $failedPayments = Payment::where('status', 'failed')->count();
        $totalRevenue = Payment::where('status', 'successful')->sum('amount');
        $refundAmount = Payment::where('status', 'refunded')->sum('refund_amount');

        $activeGateways = PaymentGateway::all();

        return view('admin.payments.index', compact(
            'payments',
            'totalTransactions',
            'successfulPayments',
            'pendingPayments',
            'failedPayments',
            'totalRevenue',
            'refundAmount',
            'activeGateways',
            'search',
            'status',
            'gateway',
            'dateFrom',
            'dateTo'
        ));
    }

    /**
     * Show Transaction Details
     */
    public function show(int $id)
    {
        $payment = Payment::with(['order.items', 'user'])->findOrFail($id);
        return view('admin.payments.show', compact('payment'));
    }

    /**
     * Process Refund Action
     */
    public function refund(Request $request, int $id)
    {
        $payment = Payment::findOrFail($id);

        $validated = $request->validate([
            'amount' => 'required|numeric|min:1|max:' . $payment->amount,
            'reason' => 'required|string|max:500',
        ]);

        $result = $this->paymentService->processRefund($payment, (float) $validated['amount'], $validated['reason']);

        if ($result['success']) {
            return redirect()->back()->with('success', $result['message']);
        }

        return redirect()->back()->with('error', $result['message']);
    }
}

