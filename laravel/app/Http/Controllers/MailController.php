<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\mail;
use App\Http\Requests\StoreMailRequest;

class MailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mails = mail::where('type', 'mail')
            ->where('receiver', auth()->user()->email)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('mails.index', compact('mails'));
    }

    public function sent()
    {
        $mails = mail::where('type', 'mail')
            ->where('sender', auth()->user()->email)
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('mails.sent', compact('mails'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mails.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMailRequest $request)
    {
        $validated = $request->validated();

        mail::create([
            'type' => 'mail',
            'subject'  => $validated['subject'],
            'sender'   => auth()->user()->email,
            'receiver' => $validated['receiver'],
            'body'     => $validated['body'],
            'status'   => 'belum'
        ]);

        return redirect()->route('mail.index')
            ->with('success', "Surat dengan subjek \"{$validated['subject']}\" dikirim");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $mail = mail::findOrFail($id);

        $updater = [
            'status' => 'dibaca'
        ];

        $mail->update($updater);

        return view('mails.show', compact('mail'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $mail = mail::findOrFail($id);

        return view('mails.edit', compact('mail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $mail = mail::findOrFail($id);

        $validated = $request->validate([
            'subject' => 'required|string|max:200',
            'body' => 'nullable|string|max:15000',
            'receiver' => 'required|string|max:30',
            'sender' => 'required|string|max:30|different:receiver',
        ]);

        $mail->update($validated);
        return redirect()->route('mail.index')
            ->with('success', "Surat diedit");

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $mail = mail::findOrFail($id);
        $mail->delete();

        return redirect()->route('mail.index')
            ->with('success', 'Surat berhasil dihapus');
    }
}
