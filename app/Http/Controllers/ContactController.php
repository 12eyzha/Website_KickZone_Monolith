<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMessageReceived;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    /**
     * Display the contact form.
     */
    
    public function index()
    {
        return view('contact', [
        'active_page' => 'contact' // Tambahkan ini
    ]);
}

    /**
     * Handle the contact form submission.
     */
    public function submit(Request $request)
    {
        // Validation rules
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:50',
            'last_name' => 'nullable|string|max:50',
            'email' => 'required|email|max:100',
            'telephone' => 'required|string|max:20',
            'subject' => 'required|in:booking,venue,event,sparring,technical,other',
            'message' => 'required|string|max:500',
        ], [
            'first_name.required' => 'Nama depan wajib diisi.',
            'first_name.max' => 'Nama depan maksimal 50 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'telephone.required' => 'Nomor telepon wajib diisi.',
            'subject.required' => 'Subjek wajib dipilih.',
            'subject.in' => 'Subjek yang dipilih tidak valid.',
            'message.required' => 'Pesan wajib diisi.',
            'message.max' => 'Pesan maksimal 500 karakter.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Mohon periksa kembali data yang Anda masukkan.');
        }

        try {
            // Clean telephone number
            $telephone = preg_replace('/[^0-9]/', '', $request->telephone);
            
            // Store the message
            $contactMessage = ContactMessage::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'telephone' => $telephone,
                'subject' => $request->subject,
                'message' => $request->message,
                'ip_address' => $request->ip(),
                'user_agent' => $request->header('User-Agent'),
            ]);

            // Send email notification (optional)
            try {
                // Mail::to('info@kickzone.id')->send(new ContactMessageReceived($contactMessage));
                // Mail::to('support@kickzone.id')->send(new ContactMessageReceived($contactMessage));
            } catch (\Exception $mailException) {
                // Log mail error but don't fail the request
                Log::error('Failed to send contact email: ' . $mailException->getMessage());
            }

            // Log successful submission
            Log::info('Contact form submitted successfully', [
                'email' => $request->email,
                'subject' => $request->subject,
                'ip' => $request->ip()
            ]);

            return redirect()->back()
                ->with('success', 'Pesan Anda telah berhasil dikirim! Kami akan menghubungi Anda segera.');

        } catch (\Exception $e) {
            Log::error('Contact form submission failed: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat mengirim pesan. Silakan coba lagi nanti.');
        }
    }

    /**
     * Display a listing of contact messages (for admin).
     */
    public function adminIndex(Request $request)
    {
        $this->authorize('viewAny', ContactMessage::class);

        $query = ContactMessage::latest();

        // Search
        if ($request->has('search')) {
            $query->search($request->search);
        }

        // Filter by subject
        if ($request->has('subject')) {
            $query->bySubject($request->subject);
        }

        $messages = $query->paginate(20);

        return view('admin.contact.index', compact('messages'));
    }

    /**
     * Display the specified contact message (for admin).
     */
    public function show(ContactMessage $contactMessage)
    {
        $this->authorize('view', $contactMessage);

        return view('admin.contact.show', compact('contactMessage'));
    }

    /**
     * Mark message as read (for admin).
     */
    public function markAsRead(ContactMessage $contactMessage)
    {
        $this->authorize('update', $contactMessage);

        // You can add a 'read_at' column if you want to track read status
        // $contactMessage->update(['read_at' => now()]);

        return redirect()->route('admin.contact.show', $contactMessage)
            ->with('success', 'Pesan ditandai sebagai sudah dibaca.');
    }

    /**
     * Delete a contact message (for admin).
     */
    public function destroy(ContactMessage $contactMessage)
    {
        $this->authorize('delete', $contactMessage);

        $contactMessage->delete();

        return redirect()->route('admin.contact.index')
            ->with('success', 'Pesan berhasil dihapus.');
    }
}