<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $cari = $request->cari;

        $query = Service::query();

        if ($cari) {
            $query->where('service_name', 'like', '%' . $cari . '%');
        }

        if ($request->get('jenis') && $request->get('jenis') !== 'all') {
            $query->where('unit', $request->jenis);
        }

        if ($request->get('harga') == 'highest') {
            $query->orderBy('price', 'desc');
        } elseif ($request->get('harga') == 'lowest') {
            $query->orderBy('price', 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $services = $query->paginate(10);

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'data' => $services
            ]);
        }

        return view('service.index', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('service.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'unit' => 'required|in:kg,pcs',
            'estimated_day' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $service = Service::create([
                'service_name' => $request->service_name,
                'price' => $request->price,
                'unit' => $request->unit,
                'estimated_day' => $request->estimated_day
            ]);

            DB::commit();

            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Layanan berhasil ditambahkan!',
                    'data' => $service
                ], 201);
            }

            return redirect()->route('service.index')->with('success', 'Layanan berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Gagal menambahkan layanan:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Gagal menambahkan layanan: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->route('service.create')->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $service = Service::find($id);

        if (!$service) {
            if (request()->wantsJson() || request()->is('api/*')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Layanan dengan ID ' . $id . ' tidak ditemukan!'
                ], 404);
            }
            abort(404);
        }

        if (request()->wantsJson() || request()->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'data' => $service
            ], 200);
        }

        return view('service.show', compact('service'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $service = Service::findOrFail($id);
        return view('service.edit', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $service = Service::find($id);

        if (!$service) {
            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data layanan dengan ID ' . $id . ' tidak ditemukan!'
                ], 404);
            }
            return redirect()->route('service.index')->with('error', 'Layanan tidak ditemukan!');
        }

        $request->validate([
            'service_name' => 'string|max:255',
            'price' => 'numeric|min:0',
            'unit' => 'in:kg,pcs',
            'estimated_day' => 'integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $service->update([
                'service_name' => $request->filled('service_name') ? $request->service_name : $service->service_name,
                'price' => $request->filled('price') ? $request->price : $service->price,
                'unit' => $request->filled('unit') ? $request->unit : $service->unit,
                'estimated_day' => $request->filled('estimated_day') ? $request->estimated_day : $service->estimated_day
            ]);

            DB::commit();

            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Layanan berhasil diupdate!',
                    'data' => $service
                ], 200);
            }

            return redirect()->route('service.index')->with('success', 'Layanan berhasil diupdate!');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Gagal mengupdate layanan:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Gagal mengupdate data: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->route('service.edit', $id)->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     * Buat API doang
     */
    public function destroy(string $id)
    {
        $service = Service::find($id);

        if (!$service) {
            if (request()->wantsJson() || request()->is('api/*')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Layanan tidak ditemukan!'
                ], 404);
            }
            return redirect()->route('service.index')->with('error', 'Layanan tidak ditemukan!');
        }

        try {
            DB::beginTransaction();

            $unpaidTransactions = Transaction::where('payment_status', 'unpaid')
                ->whereHas('services', function ($q) use ($id) {
                    $q->where('services.id', $id);
                })
                ->get();

            if ($unpaidTransactions->isNotEmpty()) {
                $firstUnpaid = $unpaidTransactions->first();
                $shortname = Customer::where('id', $firstUnpaid->customer_id)->value('shortname');
                DB::rollBack();

                if (request()->wantsJson() || request()->is('api/*')) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Transaksi yang belum dibayar oleh user "' . $shortname . '" tidak bisa dihapus!'
                    ], 400);
                }
                return redirect()->route('service.index')->with('error', 'Transaksi yang belum dibayar oleh user "' . $shortname . '" tidak bisa dihapus!');
            }

            $service->delete();
            DB::commit();

            if (request()->wantsJson() || request()->is('api/*')) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Layanan berhasil dihapus!'
                ], 200);
            }

            return redirect()->route('service.index')->with('success', 'Layanan berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Gagal menghapus layanan:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            if (request()->wantsJson() || request()->is('api/*')) {
                return response()->json([
                    'status' => 'error',
                    'message' => $e->getMessage()
                ], 500);
            }

            return redirect()->route('service.index')->with('error', $e->getMessage());
        }
    }

    /**
     * Bulk delete resources from storage.
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:services,id'
        ]);

        try {
            DB::beginTransaction();

            $unpaidTransactions = Transaction::where('payment_status', 'unpaid')
                ->whereHas('services', function ($q) use ($request) {
                    $q->whereIn('services.id', $request->ids);
                })
                ->get();

            if ($unpaidTransactions->isNotEmpty()) {
                $firstUnpaid = $unpaidTransactions->first();
                $shortname = Customer::where('id', $firstUnpaid->customer_id)->value('shortname');
                DB::rollBack();

                if ($request->wantsJson() || $request->is('api/*')) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Transaksi yang belum dibayar oleh user "' . $shortname . '" tidak bisa dihapus!'
                    ], 400);
                }
                return redirect()->route('service.index')->with('error', 'Transaksi yang belum dibayar oleh user "' . $shortname . '" tidak bisa dihapus!');
            }

            $serviceIds = Service::whereIn('id', $request->ids)->pluck('id');
            Service::whereIn('id', $serviceIds)->delete();

            DB::commit();

            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Data ' . count($request->ids) . ' layanan berhasil dihapus!'
                ], 200);
            }

            return redirect()->route('service.index')->with('success', 'Data ' . count($request->ids) . ' layanan berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Gagal menghapus layanan:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            if ($request->wantsJson() || $request->is('api/*')) {
                return response()->json([
                    'status' => 'error',
                    'message' => $e->getMessage()
                ], 500);
            }

            return redirect()->route('service.index')->with('error', $e->getMessage());
        }
    }
}