<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{

    public function history(Request $request) 
    {
        try {
            $user = auth()->user();
            $customer = $user->customer;

            if (!$customer) {
                return response()->json([
                    'message' => 'customer not found',
                    'transactions' => []
                ], 200);
            } 

            $query = Transaction::where('customer_id', $customer->id)
                ->with('services')
                ->orderBy('created_at', 'desc');

            if ($request->has('status') && $request->status != '') {
                $query->where('status', $request->status);
            }

            if ($request->has('payment') && $request->payment != '') {
                if ($request->payment == 'unpaid_partial') {
                    $query->whereIn('payment_status', ['unpaid', 'partial']);
                } else {
                    $query->where('payment_status', $request->payment);
                }
            }

            if ($request->has('cari') && $request->cari != '') {
                $query->where('invoice_id', 'like', '%' . $request->cari . '%');
            }

            $transactions = $query->get();

            $transactionData = $transactions->map(function ($transaction) {
                $statusBg = '#E5E7EB';
                $statusColor = '#1F2937';
                
                switch ($transaction->status) {
                    case 'queue':
                    case 'washed':
                    case 'ironed':
                        $statusBg    = '#F3F4F6';
                        $statusColor = '#92400E';
                        break;
                    case 'ready':
                        $statusBg    = '#D1FAE5';
                        $statusColor = '#065F46';
                        break;
                    case 'done':
                        $statusBg    = '#BAD4F5';
                        $statusColor = '#062e5f';
                        break;
                }
                
                $totalService = $transaction->services ? $transaction->services->count() : 0;
                
                return [
                    'id' => $transaction->id,
                    'status' => $transaction->status,
                    'statusBg' => $statusBg,
                    'statusColor' => $statusColor,
                    'invoice' => $transaction->invoice_id,
                    'date' => $transaction->created_at ? $transaction->created_at->format('d M Y') : '-',
                    'totalService' => $totalService . ' Layanan',
                    'totalPrice' => 'Rp '.number_format($transaction->total_price, 0, ',', '.'),
                ];
            })->values()->all(); // <--- Mengamankan format JSON Array murni

            return response()->json([
                'message' => 'success',
                'transactions' => $transactionData,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'error',
                'error_msg' => $e->getMessage()
            ], 500);
        }
    }

    public function show(string $id)
    {
        try {
            $transaction = Transaction::with('services', 'admin')->find($id);

            if (!$transaction) {
                return response()->json([
                    'message' => 'transaction not found',
                    'data' => []
                ], 200);
            }
            
            $statusBg = '#E5E7EB';
            $statusColor = '#1F2937';
            switch ($transaction->status) {
                case 'queue':
                    $statusBg    = '#FDE4CF';
                    $statusColor = '#92400E';
                    break;
                case 'washed':
                    $statusBg    = '#DBEAFE';
                    $statusColor = '#1E40AF';
                    break;
                case 'ironed':
                    $statusBg    = '#F3F4F6';
                    $statusColor = '#4B5563';
                    break;
                case 'ready':
                    $statusBg    = '#D1FAE5';
                    $statusColor = '#065F46';
                    break;
                case 'done':
                    $statusBg    = '#BAD4F5';
                    $statusColor = '#062e5f';
                    break;
            }

            $statusPaymentBg = '#E5E7EB';
            $statusPaymentColor = '#1F2937';
            switch ($transaction->payment_status) {
                case 'unpaid':
                    $statusPaymentBg    = '#f3cac5';
                    $statusPaymentColor = '#921b0e';
                    break;
                case 'paid':
                    $statusPaymentBg    = '#D1FAE5';
                    $statusPaymentColor = '#065F46';
                    break;
            }

            $detailData = [
                'id' => $transaction->id,
                'invoice' => $transaction->invoice_id,
                'status' => $transaction->status,
                'statusBg' => $statusBg,
                'statusColor' => $statusColor,
                'paymentStatus' => $transaction->payment_status,
                'paymentStatusBg' => $statusPaymentBg,
                'paymentStatusColor' => $statusPaymentColor,
                'service' => $transaction->services->map(function ($service) {
                    return [
                        'id' => $service->id,
                        'name' => $service->service_name,
                        'price' => 'Rp '.number_format($service->pivot->price ?? 0, 0, ',', '.'),
                        'unit' => $service->unit,
                        'estimatedDay' => ($service->estimated_day ?? $service->pivot->estimated_day ?? 0) . ' Hari',
                        'quantity' => $service->pivot->quantity ?? 0,
                    ];
                }),
                'totalPrice' => 'Rp '.number_format($transaction->total_price, 0, ',', '.'),
                'totalEstimatedDay' => '±' . collect($transaction->services)->sum(function ($service) {
                    return $service->estimated_day ?: ($service->pivot->estimated_day ?? 0);
                }) . ' Hari',
                'createdAt' => $transaction->created_at ? $transaction->created_at->format('d M Y') : '-',
                'admin' => $transaction->admin->name ?? '-',
                'paymentMethod' => $transaction->payment_method,
                // Pengecekan bertahap jika paid_at berupa string atau instance Carbon
                'paidAt' => $transaction->paid_at ? (\Illuminate\Support\Carbon::parse($transaction->paid_at)->format('d M Y')) : 'Belum Lunas',
                'transferProof' => $transaction->payment_proof ? asset('storage/' .$transaction->payment_proof ) : null,
                'clothesPhoto' => $transaction->cloth_photo ? asset('storage/' .$transaction->cloth_photo) : null,
            ];

            return response()->json([
                'message' => 'success',
                'transaction' => $detailData
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'error',
                'error_msg' => $e->getMessage()
            ], 500);
        }
    }
}