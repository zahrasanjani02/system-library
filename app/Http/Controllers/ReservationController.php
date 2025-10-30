<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\BookItem;
use App\Models\Book;
use App\Models\Member;
use App\Http\Requests\StoreReservationRequest;
use App\Http\Requests\UpdateReservationRequest;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReservationController extends Controller
{
    // Konfigurasi kedaluwarsa (jam)
    private int $expireHours = 48;

    public function index(Request $req)
    {
        $q = Reservation::with(['member', 'bookItem'])
            ->when($req->status, fn($qq) => $qq->where('status', $req->status))
            ->when($req->member, fn($qq) => $qq->whereHas('member', fn($m) => $m->where('name', 'like', "%{$req->member}%")))
            ->when($req->item, fn($qq) => $qq->whereHas('bookItem.book', fn($b) => $b->where('title', 'like', "%{$req->item}%")))
            ->orderByDesc('id');

        $reservations = $q->paginate(12)->withQueryString();

        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        $members = Member::where('status', 'Active')->get();
        $bookItems = BookItem::with('book')
            ->where('status', 'available') // ✅ hanya tampilkan item yang tersedia
            ->get();

        return view('reservations.create', compact('members', 'bookItems'));
    }

    public function store(StoreReservationRequest $request)
    {
        $member = Member::findOrFail($request->member_id);
        $bookItem = BookItem::findOrFail($request->book_item_id);

        // Cek apakah buku masih dalam reservasi aktif
        $alreadyReserved = Reservation::where('book_item_id', $bookItem->id)
            ->whereIn('status', ['Pending', 'Approved', 'Collected'])
            ->exists();

        if ($alreadyReserved) {
            return back()->withErrors(['book_item_id' => 'Buku ini sedang dalam reservasi aktif. Silakan pilih buku lain.']);
        }

        // Ambil durasi pinjam
        $borrowDays = $member->membershipType->borrow_duration ?? 3;

        // Cegah Guest membuat reservasi
        if ($member->membershipType->name === 'Guest') {
            return back()->withErrors(['member_id' => 'Guest tidak dapat melakukan reservasi.']);
        }

        $reservedAt = now();
        $expiresAt = $reservedAt->copy()->addDays($borrowDays);

        Reservation::create([
            'member_id' => $request->member_id,
            'book_item_id' => $request->book_item_id,
            'reserved_at' => $reservedAt,
            'expires_at' => $expiresAt,
            'status' => 'Pending',
            'notes' => $request->notes,
        ]);

        // Tandai buku menjadi tidak tersedia
        $bookItem->update(['status' => 'Reserved']);

        return redirect()->route('reservations.index')
            ->with('success', "Reservasi berhasil dibuat. Berlaku hingga " . $expiresAt->format('d M Y'));
    }


    public function show(Reservation $reservation)
    {
        $reservation->load(['member', 'bookItem']);
        return view('reservations.show', compact('reservation'));
    }

    public function edit(Reservation $reservation)
    {
        return view('reservations.edit', compact('reservation'));
    }

    public function update(UpdateReservationRequest $request, Reservation $reservation)
    {
        $reservation->update($request->only('notes'));
        return redirect()->route('reservations.show', $reservation)->with('success', 'Catatan diperbarui.');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();
        return redirect()->route('reservations.index')->with('success', 'Reservasi dihapus.');
    }

    // Konfirmasi reservasi
    public function confirm(Reservation $reservation)
    {
        if ($reservation->status !== 'Pending') {
            return back()->withErrors(['status' => 'Reservasi tidak bisa dikonfirmasi.']);
        }

        $reservation->update([
            'status' => 'Approved', // ✅ sesuai schema
        ]);

        return back()->with('success', 'Reservasi dikonfirmasi.');
    }

    // Batalkan reservasi
    public function cancel(Reservation $reservation)
    {
        if (in_array($reservation->status, ['Cancelled', 'Returned', 'Collected'])) {
            return back()->withErrors(['status' => 'Reservasi sudah tidak dapat dibatalkan.']);
        }

        $reservation->update(['status' => 'Cancelled']);

        return back()->with('success', 'Reservasi dibatalkan.');
    }

    // Saat buku benar-benar diambil (dipinjam)
    public function fulfill(Reservation $reservation)
    {
        if ($reservation->status !== 'Approved') {
            return back()->withErrors(['status' => 'Hanya reservasi terkonfirmasi yang bisa dipenuhi.']);
        }

        $reservation->update([
            'status' => 'Collected',
            'collected_at' => now(),
        ]);

        return back()->with('success', 'Reservasi dipenuhi (buku diambil).');
    }
}
