<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdminSendMail;
use App\Models\SentEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class SendEmailController extends Controller
{
    public function index()
    {
        return view('admin.send_email');
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'to'         => 'required|email',
            'subject'    => 'required|string|max:255',
            'message'    => 'required|string',
            'attachment' => 'nullable|file|max:10240',
        ]);

        try {
            $admin = Auth::guard('admin')->user();

            Mail::to($validated['to'])
                ->cc($admin->email)
                ->send(new AdminSendMail(
                    $validated['subject'],
                    $validated['message'],
                    $request->file('attachment')
                ));

            SentEmail::create([
                'recipient'       => $validated['to'],
                'subject'         => $validated['subject'],
                'message'         => $validated['message'],
                'attachment_name' => $request->file('attachment')?->getClientOriginalName(),
                'admin_id'        => $admin->id,
            ]);

            return back()->with('success', 'Email sent successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to send email: ' . $e->getMessage());
        }
    }

    public function sentEmails()
    {
        $emails = SentEmail::with('admin')->latest()->paginate(20);

        return view('admin.sent_emails', compact('emails'));
    }

    public function destroy(SentEmail $email)
    {
        $email->delete();

        return back()->with('success', 'Sent email deleted successfully.');
    }

    public function clearAll()
    {
        SentEmail::query()->delete();

        return back()->with('success', 'All sent emails cleared successfully.');
    }
}
