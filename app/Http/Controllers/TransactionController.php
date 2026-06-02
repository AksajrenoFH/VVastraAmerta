<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Notification;
use App\Models\Service;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['customer.user', 'services'])
            ->orderBy('id', 'desc');

        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->payment_status) {
            if($request->payment_status == 'unpaid_partial'){
                $query->whereIn('payment_status', ['unpaid', 'partial']);
            } else{
                $query->where('payment_status', $request->payment_status);
            }
        }
        if ($request->cari) {
            $query->whereHas('customer.user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->cari . '%');
            })->orWhere('invoice_id', 'like', '%' . $request->cari . '%');
        }

        $transactions = $query->paginate(10);
        return view('transaction.index', compact('transactions'));
    }

    public function create()
    {
        $transaction = Transaction::with(['customer.user', 'services'])->get();
        $customers = Customer::with('user')->orderBy('id', 'desc')->get();
        $services = Service::orderBy('service_name')->get();
        return view('transaction.create', compact('customers', 'services', 'transaction'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'services' => 'required|array|min:1',
            'services.*.service_id' => 'required|exists:services,id',
            'services.*.weight' => 'required|integer|min:1',
            'services.*.package_type' => 'required|in:reguler,kilat',
            'payment_method' => 'required|in:cash,transfer,qris',
            'paid_amount' => 'nullable|numeric|min:0',
            'cloth_photo' => 'nullable|image|max:2048',
        ]);

        try {
            DB::beginTransaction();

            // Calculate total price and group duplicate services
            $total_price = 0;
            $servicesData = [];
            foreach ($request->services as $sData) {
                $serviceId = $sData['service_id'];
                $weight = $sData['weight'];
                $packageType = $sData['package_type'] ?? 'reguler';

                if (isset($servicesData[$serviceId])) {
                    $servicesData[$serviceId]['quantity'] += $weight;
                } else {
                    $service = Service::findOrFail($serviceId);
                    $basePrice = $service->price;
                    $finalPrice = $packageType === 'kilat' ? $basePrice * 1.5 : $basePrice;
                    
                    $servicesData[$serviceId] = [
                        'quantity' => $weight,
                        'price' => $finalPrice,
                        'package_type' => $packageType,
                    ];
                }
            }

            foreach ($servicesData as $sId => $data) {
                $total_price += $data['price'] * $data['quantity'];
            }

            $invoice_id = 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

            $clothPhotoPath = null;
            if ($request->hasFile('cloth_photo')) {
                $clothPhotoPath = $request->file('cloth_photo')->store('cloth_photos', 'public');
            }
            
            $paidAmount = $request->input('paid_amount', 0) ?: 0;
            
            if ($paidAmount <= 0) {
                $payment_status = 'unpaid';
                $paidAmount = 0;
            } elseif ($paidAmount < $total_price) {
                $payment_status = 'partial';
            } else {
                $payment_status = 'paid';
                $paidAmount = $total_price;
            }
            
            $paid_at = $payment_status === 'paid' ? now('Asia/Jakarta') : null;

            $transaction = Transaction::create([
                'invoice_id' => $invoice_id,
                'admin_id' => Auth::id(),
                'customer_id' => $request->customer_id,
                'total_price' => $total_price,
                'paid_amount' => $paidAmount,
                'payment_method' => $request->payment_method,
                'payment_status' => $payment_status,
                'status' => 'queue',
                'cloth_photo' => $clothPhotoPath,
                'paid_at' => $paid_at,
            ]);

            $transaction->services()->attach($servicesData);

            $customer = Customer::findOrFail($request->customer_id);

            Notification::create([
                'user_id' => $customer->user_id,
                'title' => 'Transaksi Baru',
                'message' => 'Transaksi baru telah dibuat! Invoice ID: ' . $invoice_id . ' Status: Mengantri',
                'invoice_id' => $invoice_id,
                'is_read' => false,
            ]);

            DB::commit();
            return redirect()->route('transaction.index')->with('success', 'Transaksi berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal membuat transaksi: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(string $id)
    {
        $transaction = Transaction::with(['customer.user', 'services', 'admin'])->findOrFail($id);
        return view('transaction.show', compact('transaction'));
    }

    public function edit(string $id)
    {
        $transaction = Transaction::with(['customer.user', 'services'])->findOrFail($id);
        $customers = Customer::with('user')->orderBy('id', 'desc')->get();
        $services = Service::orderBy('service_name')->get();
        return view('transaction.edit', compact('transaction', 'customers', 'services'));
    }

    public function update(Request $request, string $id)
    {
        $transaction = Transaction::findOrFail($id);

        $request->validate([
            'customer_id' => 'exists:customers,id',
            'services' => 'array|min:1',
            'services.*.service_id' => 'exists:services,id',
            'services.*.weight' => 'integer|min:1',
            'services.*.package_type' => 'required|in:reguler,kilat',
            'status' => 'in:queue,washed,ironed,ready,done',
            'payment_method' => 'in:cash,transfer,qris',
            'paid_amount' => 'nullable|numeric|min:0',
            'payment_proof' => 'nullable|image|max:2048',
        ]);

        try {
            DB::beginTransaction();

            $total_price = 0;
            $servicesData = [];
            foreach ($request->services as $sData) {
                $serviceId = $sData['service_id'];
                $weight = $sData['weight'];
                $packageType = $sData['package_type'] ?? 'reguler';

                if (isset($servicesData[$serviceId])) {
                    $servicesData[$serviceId]['quantity'] += $weight;
                } else {
                    $service = Service::findOrFail($serviceId);
                    $basePrice = $service->price;
                    $finalPrice = $packageType === 'kilat' ? $basePrice * 1.5 : $basePrice;

                    $servicesData[$serviceId] = [
                        'quantity' => $weight,
                        'price' => $finalPrice,
                        'package_type' => $packageType,
                    ];
                }
            }

            foreach ($servicesData as $sId => $data) {
                $total_price += $data['price'] * $data['quantity'];
            }

            $paymentProofPath = $transaction->payment_proof;
            if ($request->hasFile('payment_proof')) {
                $paymentProofPath = $request->file('payment_proof')->store('payment_proofs', 'public');
            }

            $paidAmount = $request->input('paid_amount', 0) ?: 0;
            
            if ($paidAmount <= 0) {
                $paymentStatus = 'unpaid';
                $paidAmount = 0;
            } elseif ($paidAmount < $total_price) {
                $paymentStatus = 'partial';
            } else {
                $paymentStatus = 'paid';
                $paidAmount = $total_price;
            }

            $paid_at = $transaction->paid_at;
            if ($paymentStatus === 'paid' && !$transaction->paid_at) {
                $paid_at = now('Asia/Jakarta');
            } elseif ($paymentStatus !== 'paid') {
                $paid_at = null;
            }

            $transaction->update([
                'customer_id' => $request->customer_id,
                'total_price' => $total_price,
                'paid_amount' => $paidAmount,
                'status' => $request->status,
                'payment_method' => $request->payment_method,
                'payment_status' => $paymentStatus,
                'payment_proof' => $paymentProofPath,
                'paid_at' => $paid_at,
            ]);

            $transaction->services()->sync($servicesData);

            if($transaction->wasChanged('status')){
                $customer = Customer::findOrFail($request->customer_id);

                $statusLabel = [
                    'queue' => 'Mengantri',
                    'washed' => 'Dibersihkan',
                    'ironed' => 'Disetrika',
                    'ready' => 'Siap Diambil',
                    'done' => 'Selesai',
                ];

                $currentStatus = $statusLabel[$request->status] ?? strtoupper($request->status);

                Notification::create([
                    'user_id' => $customer->user_id,
                    'title' => 'Update Transaksi Berubah! (' . $transaction->invoice_id . ')',
                    'message' => 'Pakaian Anda sekarang masuk ke tahap ' . $currentStatus,
                    'invoice_id' => $transaction->invoice_id,
                    'is_read' => false
                ]);
            }

            DB::commit();
            return redirect()->route('transaction.show', $transaction->id)->with('success', 'Transaksi berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal update transaksi: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function destroy(string $id)
    {
        Transaction::findOrFail($id)->delete();
        return redirect()->route('transaction.index')->with('success', 'Transaksi berhasil dihapus!');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:transactions,id'
        ]);

        try {
            DB::beginTransaction();

            $transactions = Transaction::whereIn('id', $request->ids)->get();

            foreach ($transactions as $t) {
                if ($t->payment_status === 'unpaid') {
                    DB::rollBack();
                    return redirect()->route('transaction.index')->with('error', 'Transaksi yang belum dibayar tidak bisa dihapus!');
                }

                $t->delete();
            }

            DB::commit();

            return redirect()->route('transaction.index')->with('success', 'Data ' . count($request->ids) . ' transaksi berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Gagal menghapus transaksi:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()->with('error', 'Gagal menghapus transaksi: ' . $e->getMessage());
        }
    }

    public function receipt($id)
    {
        $transactions = Transaction::with([
            'customer.user',
            'services',
            'admin'
        ])
            ->where('id', $id)
            ->firstOrFail();

        $pdf = Pdf::loadView('transaction.receipt', compact('transactions'));

        // ngatur (lah ngatur) ukuran kertas
        $pdf->setPaper(['0', '0', '164.41', '500'], 'portrait');

        return $pdf->stream('invoice-' . $transactions->invoice_id . '.pdf');
    }
}
