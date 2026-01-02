<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReservationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $reservations = Reservation::with('service')
        ->where('user_id', auth()->id())
        ->get();
        return view('reservations.patient_index', compact('reservations'));
    }

   


    /**
     * Show the form for creating a new resource.
     */
    public function create($service_id)
    {
        $service = Service::findOrFail($service_id);
        return view('reservations.create', compact('service'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
        'service_id' => 'required|exists:services,id',
        'date_reservation' => 'required|date|after_or_equal:today',
        'heure_reservation' => 'required',
        'commentaire' => 'nullable|string',
        ]);
        $validated['user_id'] = auth()->id();
        $validated['statut'] = 'en_attente';
        Reservation::create($validated);
        return redirect('/mes-reservations')
        ->with('success', 'Réservation enregistrée.');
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
        $reservation = Reservation::findOrFail($id);
        if ($reservation->user_id != auth()->id()) {
        abort(403);
        }
        if ($reservation->statut !== 'en_attente') {
        return back()->with('error', 'Impossible d’annuler cette réservation.');
        }
        $reservation->update(['statut' => 'annulee']);
        return back()->with('success', 'Réservation annulée.');

    }
}
