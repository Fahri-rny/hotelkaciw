<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
class RoomController extends Controller
{
    public function index(): View
    {
        $rooms = Room::all();
        return view('admin.rooms.index', compact('rooms'));
    }
    public function create(): View
    {
        return view('admin.rooms.create');
    }
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|string',
            'price_per_night' => 'required|numeric',
            'total_rooms' => 'required|integer',
            'images' => 'required|array|min:1|max:12',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('room_images', 'public');
                $images[] = $path;
            }
        }
        $room = new Room();
        $room->name = $request->name;
        $room->description = $request->description;
        $room->type = $request->type;
        $room->price_per_night = $request->price_per_night;
        $room->total_rooms = $request->total_rooms;
        $room->images = $images;
        $room->save();
        return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil ditambahkan!');
    }
    public function edit(Room $room): View
    {
        return view('admin.rooms.edit', compact('room'));
    }
    public function update(Request $request, Room $room): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|string',
            'price_per_night' => 'required|numeric',
            'total_rooms' => 'required|integer',
            'new_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        $room->name = $request->name;
        $room->description = $request->description;
        $room->type = $request->type;
        $room->price_per_night = $request->price_per_night;
        $room->total_rooms = $request->total_rooms;
        if ($request->hasFile('new_images')) {
            if ($room->images) {
                foreach ($room->images as $imagePath) {
                    Storage::disk('public')->delete($imagePath);
                }
            }
            $images = [];
            foreach ($request->file('new_images') as $image) {
                $path = $image->store('room_images', 'public');
                $images[] = $path;
            }
            $room->images = $images;
        }
        $room->save();
        return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil diperbarui!');
    }
    public function destroy(Room $room): RedirectResponse
    {
        if ($room->images) {
            foreach ($room->images as $imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
        }
        $room->delete();
        return redirect()->route('admin.rooms.index')->with('success', 'Kamar berhasil dihapus!');
    }
}