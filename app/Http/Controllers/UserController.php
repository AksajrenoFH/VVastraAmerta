<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $cari = $request->cari;

        $query = Customer::query()->with('user');

        if ($cari) {
            $query->whereHas('user', function ($q) use ($cari) {
                $q->where('name', 'like', '%' . $cari . '%')
                    ->orWhere('email', 'like', '%' . $cari . '%');
            })
                ->orWhere('shortname', 'like', '%' . $cari . '%');
        }

        $customers = $query->orderBy('id', 'desc')->paginate(10);
        return view('user.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'shortname' => 'required|string|max:255',
            'full_phone_number' => 'required|string|max:20|unique:customers,phone_number',
            'address' => 'required|string',
        ]);

        try {
            // ini tuh buat mulai + protect si datanya
            DB::beginTransaction();

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'customer',
            ]);

            Customer::create([
                'user_id' => $user->id,
                'shortname' => $request->shortname,
                'phone_number' => $request->full_phone_number,
                'address' => $request->address,
            ]);

            // kalo ini buat nyimpen
            DB::commit();

            // klo ini? ya udh sering lah ya. OMAYGAD LAGUNYA BLUYUNGKAIANCIR!1!1!
            return redirect()->route('user.index')->with('success', 'Pelanggan berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Gagal menambahkan user:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->route('user.create')->withInput()->with('error', 'Gagal menambahkan pelanggan, periksa kembali data Anda!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $customers = Customer::with('user')->where('user_id', $id)->firstOrFail();
        return view('user.edit', compact('customers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $customer = Customer::with('user')->where('user_id', $id)->firstOrFail();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $customer->user_id,
            'password' => 'nullable|string|min:8',
            'shortname' => 'required|string|max:255',
            'full_phone_number' => 'required|string|max:20|unique:customers,phone_number,' . $customer->id,
            'address' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            $userUpdateData = [
                'name' => $request->name,
                'email' => $request->email,
            ];

            if ($request->filled('password')) {
                $userUpdateData['password'] = Hash::make($request->password);
            }

            $customer->user->update($userUpdateData);

            $customer->update([
                'shortname' => $request->shortname,
                'phone_number' => $request->full_phone_number,
                'address' => $request->address,
            ]);

            DB::commit();
            return redirect()->route('user.index')->with('success', 'Pelanggan berhasil diupdate!');
        } catch (\Exception $e) {
            DB::rollback();

            Log::error('Gagal mengupdate user:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate pelanggan, periksa kembali data Anda!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:customers,id'
        ]);

        try {
            DB::beginTransaction();

            $customers = Transaction::whereIn('customer_id', $request->ids)->get();
            foreach ($customers as $c) {
                $shortname = Customer::where('id', $c->customer_id)->value('shortname');
                if ($c->payment_status === 'unpaid') {
                    DB::rollBack();
                    return redirect()->route('user.index')->with('error', 'Transaksi yang belum dibayar oleh user "' . $shortname . '" tidak bisa dihapus!');
                }
            }

            $userIds = Customer::whereIn('id', $request->ids)->pluck('user_id');

            User::whereIn('id', $userIds)->delete();

            DB::commit();

            return redirect()->route('user.index')->with('success', 'Data ' . count($request->ids) . ' pelanggan berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollback();

            Log::error('Gagal menghapus user:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()->withInput()->with('error', 'Gagal menghapus pelanggan, periksa kembali data Anda!');
        }
    }
}
