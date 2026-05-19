<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('contact');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120'],
            'message' => ['required', 'string', 'min:20', 'max:1000'],
        ]);

        Mail::raw($data['message'], function ($mail) use ($data) {
            $mail->to(config('mail.from.address'))
                ->subject('Farmer support request from '.$data['name'])
                ->replyTo($data['email']);
        });

        return back()->with('success', 'Support request recorded and email workflow triggered.');
    }
}
