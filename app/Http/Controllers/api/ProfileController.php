<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user()->load('customer');
        return response()->json([
            'success' => true,
            'user' => $user
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $customer = $user->customer;

        $request->validate([
            'name' => 'required|string|max:255',
            'shortname' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20|unique:customers,phone_number,' . ($customer->id ?? 0),
            'address' => 'required|string',
            'password' => 'nullable|string|min:8',
        ]);

        try{
            DB::beginTransaction();
            
            $userUpdateData = [
                'name' => $request->name,
            ];

            if ($request->filled('password')) {
                $userUpdateData['password'] = Hash::make($request->password);
            }
            $user->update($userUpdateData);

            $user->customer()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'shortname' => $request->shortname,
                    'phone_number' => $request->phone_number,
                    'address' => $request->address,
                ]
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Profile berhasil diperbarui',
                'user' => $user->fresh('customer')
            ]);
        } catch (\Exception $e){
            DB::rollBack();
            Log::error('Gagal memperbarui profile:', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui profile, silahkan coba lagi nanti',
            ], 500);
        }
    }
}
