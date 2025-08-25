<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    /**
     * Menampilkan form reservasi.
     */
    public function create(Room $room): View
    {
        return view('reservations.create', compact('room'));
    }

    /**
     * Menyimpan reservasi baru ke database.
     */
    public function store(Request $request, Room $room): RedirectResponse
    {
        $request->validate([
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
            'number_of_guests' => 'required|integer|min:1',
        ]);
        
        Reservation::create([
            'user_id' => Auth::id(),
            'room_id' => $room->id,
            'check_in_date' => $request->check_in_date,
            'check_out_date' => $request->check_out_date,
            'number_of_guests' => $request->number_of_guests,
        ]);

        return redirect()->route('home')->with('success', 'Reservasi Anda berhasil dibuat!');
    }
}