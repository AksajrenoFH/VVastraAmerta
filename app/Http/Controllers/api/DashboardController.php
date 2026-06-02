<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $customer = $user->customer;

        if(!$customer){
            return response()->json([
                'message' => 'Customer Not Found',
                'readyToTake' => 0,
                'procesServices' => 0,
                'totalServices' => 0,
                'username' => $user->name,
            ], 200);
        }

        $customerId = $customer->id;

        $readyToTake = Transaction::where('customer_id', $customerId)->where('status', 'ready')->count();
        $procesServices = Transaction::where('customer_id', $customerId)->whereIn('status', ['washed', 'ironed'])->count();
        $totalServices = Transaction::where('customer_id', $customerId)->count();

        return response()->json([
            'message' => 'success',
            'username' => $customer->shortname,
            'readyToTake' => $readyToTake,
            'procesServices' => $procesServices,
            'totalServices' => $totalServices,
        ], 200);
    }
}
