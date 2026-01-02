<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MedecinController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function services()
{
 $services = Service::where('medecin_id', auth()->id())->get();
 return view('medecin.services', compact('services'));
}


public function reservations()
{
 $reservations = Reservation::with(['service','user'])
 ->whereHas('service', function ($q) {
 $q->where('medecin_id', auth()->id());
 })
 ->get();
 return view('medecin.reservations', compact('reservations'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }


    public function updateStatus(Request $request, $id)
{
 $validated = $request->validate([
 'statut' => 'required|in:confirmée,annulée,effectuée',
 ]);
 $reservation = Reservation::findOrFail($id);
 if ($reservation->service->medecin_id != auth()->id()) {
 abort(403);
 }
 $reservation->update($validated);
 return back()->with('success', 'Statut mis à jour.');
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
