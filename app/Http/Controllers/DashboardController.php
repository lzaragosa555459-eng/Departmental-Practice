<?php

namespace App\Http\Controllers;

use App\Models\BloodDonation;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        $totalDonation = BloodDonation::count();
        $totalAvailable = BloodDonation::where('status', 'available')->count();
        $totalUsed = BloodDonation::where('status', 'used')->count();
        $totalExpired = BloodDonation::where('status', 'expired')->count();
        return view('dashboard', compact('totalDonation', 'totalAvailable', 'totalUsed', 'totalExpired'));
    }
}
