<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Showtime;
use App\Models\Movie;
use App\Models\ScreeningRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShowtimeController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Showtime::with(['movie', 'room.branch'])
            ->orderBy('start_time');

        // Manager chỉ xem rạp mình quản lý
        if ($user->isManager()) {
            $query->whereHas('room', fn($q) =>
                $q->where('branch_id', $user->branch_id)
            );
        }

        $showtimes = $query->paginate(20)->withQueryString();

        return view('admin.showtimes.index', compact('showtimes'));
    }

    // Thêm/xóa suất chiếu: owner áp dụng mọi rạp, manager chỉ rạp mình
    public function create()
    {
        $user  = Auth::user();
        $movies = Movie::where('status', 'now_showing')->orderBy('title')->get();

        $roomsQuery = ScreeningRoom::with('branch');
        if ($user->isManager()) {
            $roomsQuery->where('branch_id', $user->branch_id);
        }
        $rooms = $roomsQuery->get();

        return view('admin.showtimes.create', compact('movies', 'rooms'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'movie_id'   => 'required|exists:movies,id',
            'room_id'    => 'required|exists:screening_rooms,id',
            'start_time' => 'required|date',
            'base_price' => 'required|integer|min:0',
        ]);

        // Manager chỉ được thêm suất chiếu cho rạp mình
        if ($user->isManager()) {
            $room = ScreeningRoom::findOrFail($request->room_id);
            if ($room->branch_id !== $user->branch_id) {
                abort(403, 'Bạn chỉ có thể thêm suất chiếu cho rạp của mình.');
            }
        }

        $room = ScreeningRoom::with('seats')->findOrFail($request->room_id);
        Showtime::create([
            'movie_id'        => $request->movie_id,
            'room_id'         => $request->room_id,
            'start_time'      => $request->start_time,
            'base_price'      => $request->base_price,
            'available_seats' => $room->seats->count(),
        ]);

        return redirect()->route('admin.showtimes.index')
            ->with('success', 'Thêm suất chiếu thành công.');
    }

    public function destroy(Showtime $showtime)
    {
        $user = Auth::user();

        if ($user->isManager()) {
            if ($showtime->room->branch_id !== $user->branch_id) {
                abort(403);
            }
        }

        $showtime->delete();
        return back()->with('success', 'Đã xóa suất chiếu.');
    }

    public function edit(Showtime $showtime)
    {
        $user = Auth::user();
        
        // Authorize the action
        $this->authorizeShowtimeAction($showtime, $user);
        
        $movies = Movie::where('status', 'now_showing')->orderBy('title')->get();
        
        $roomsQuery = ScreeningRoom::with('branch');
        if ($user->isManager()) {
            $roomsQuery->where('branch_id', $user->branch_id);
        }
        $rooms = $roomsQuery->get();
        
        return view('admin.showtimes.edit', compact('showtime', 'movies', 'rooms'));
    }

    public function update(Request $request, Showtime $showtime)
    {
        $user = Auth::user();
        
        // Authorize the action
        $this->authorizeShowtimeAction($showtime, $user);
        
        $request->validate([
            'movie_id'   => 'required|exists:movies,id',
            'room_id'    => 'required|exists:screening_rooms,id',
            'start_time' => 'required|date',
            'base_price' => 'required|integer|min:0',
        ]);
        
        // Manager can only edit showtimes in their branch
        if ($user->isManager()) {
            $room = ScreeningRoom::findOrFail($request->room_id);
            if ($room->branch_id !== $user->branch_id) {
                abort(403, 'Bạn chỉ có thể chỉnh sửa suất chiếu trong rạp của mình.');
            }
        }
        
        $updateData = [
            'movie_id'   => $request->movie_id,
            'start_time' => $request->start_time,
            'base_price' => $request->base_price,
        ];
        
        // If room_id changes, recalculate available_seats from new room's seats count
        if ((int)$request->room_id !== $showtime->room_id) {
            $newRoom = ScreeningRoom::with('seats')->findOrFail($request->room_id);
            $updateData['room_id'] = $request->room_id;
            $updateData['available_seats'] = $newRoom->seats->count();
        }
        
        $showtime->update($updateData);
        
        return redirect()->route('admin.showtimes.index')
            ->with('success', 'Cập nhật suất chiếu thành công.');
    }

    /**
     * Authorize showtime action (edit/update)
     * 
     * Rules:
     * - Manager can only edit showtimes where room->branch_id === auth user's branch_id
     * - Owner can edit all showtimes
     * - Staff: abort(403)
     */
    private function authorizeShowtimeAction(Showtime $showtime, $user)
    {
        // Staff cannot edit showtimes
        if ($user->isStaff()) {
            abort(403);
        }
        
        // Manager can only edit showtimes in their branch
        if ($user->isManager()) {
            if ($showtime->room->branch_id !== $user->branch_id) {
                abort(403, 'Bạn chỉ có thể chỉnh sửa suất chiếu trong rạp của mình.');
            }
        }
    }
}