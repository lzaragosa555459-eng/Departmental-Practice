<?php

namespace App\Http\Controllers;

use App\Models\BloodDonation;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
class BloodDonationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bloodDonation = BloodDonation::latest()->get();
        return view('manage_blood', compact('bloodDonation'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        BloodDonation::create([
            'donor_name' => $request->name,
            'blood_type' => $request->blood_type,
            'quantity' => $request->quantity,
            'status' => $request->status,
            'donation_date' => $request->date,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Blood donation record added!');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(BloodDonation $bloodDonation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BloodDonation $bloodDonation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $blood = BloodDonation::findOrFail($id);

        $blood->update([
            'donor_name' => $request->name,
            'blood_type' => $request->blood_type,
            'quantity' => $request->quantity,
            'status' => $request->status,
            'donation_date' => $request->date,
        ]);

        return back()->with('success', 'Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        BloodDonation::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'delete record success');
    }
  

    public function exportPDF()
    {
        $blood = BloodDonation::all();

        $pdf = Pdf::loadView('reports.blood-pdf', compact('blood'));

        return $pdf->download('blood-report.pdf');
    }
}
