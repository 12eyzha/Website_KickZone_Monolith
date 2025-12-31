<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    /**
     * ============================
     * LIST EVENT
     * ============================
     */
    public function index()
{
    $events = Event::where('is_active', true)
        ->orderBy('event_date', 'asc')
        ->paginate(6);

    // 🔥 PASTIKAN SELALU ADA
    $featuredEvents = Event::where('is_featured', true)
        ->where('is_active', true)
        ->take(3)
        ->get();

    return view('events', compact('events', 'featuredEvents'));
}

    /**
     * ============================
     * DETAIL EVENT
     * ============================
     */
    public function show($id)
    {
        $event = Event::findOrFail($id);
        return view('event-detail', compact('event'));
    }

    /**
     * ============================
     * REGISTER EVENT
     * ============================
     */
    public function register(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect()
                ->route('login')
                ->with('message', 'Silakan login untuk mendaftar event');
        }

        $event = Event::findOrFail($id);
        $user  = Auth::user();

        // ❌ Sudah daftar
        if ($event->users()->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'Anda sudah terdaftar di event ini.');
        }

        // ❌ Event penuh
        if ($event->participant_count >= $event->max_participants) {
            return back()->with('error', 'Event sudah penuh.');
        }

        // ✅ Daftar
        $event->users()->attach($user->id);
        $event->increment('participant_count');

        // 👉 Langsung ke halaman payment
        return redirect()->route('event.payment', $event->id);
    }

    /**
     * ============================
     * SHOW PAYMENT PAGE (STEP 4)
     * ============================
     */
    public function payment($id)
    {
        $event = Event::findOrFail($id);

        return view('payment', compact('event'));
    }

    /**
     * ============================
     * PAY (KLIK "SAYA SUDAH MEMBAYAR")
     * ============================
     */
    public function pay(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        /**
         * NOTE:
         * Di step ini BELUM simpan ke database
         * hanya simulasi konfirmasi manual
         */

        return redirect()
            ->route('event.payment', $event->id)
            ->with('success', 'Pembayaran berhasil dikirim. Menunggu verifikasi admin.');
    }
}
