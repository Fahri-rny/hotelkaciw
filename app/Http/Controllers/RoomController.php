<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\View\View;

class RoomController extends Controller
{
    /**
     * Menampilkan daftar kamar di halaman utama.
     */
    public function userIndex(): View
    {
        $rooms = Room::all();
        return view('landing', compact('rooms'));
    }

    /**
     * Menampilkan detail satu kamar.
     */
    public function show(Room $room): View
    {
        return view('rooms.show', compact('room'));
    }
}
