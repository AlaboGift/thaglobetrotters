<?php

namespace App\Http\Controllers;

use App\Mail\AdminAlert;
use App\Mail\CustomerMail;
use App\Models\ContactMessage;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactMessageController extends Controller
{
    // Public form
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\-\s]{7,30}$/'],
            'subject' => ['required', Rule::in(ContactMessage::SUBJECTS)],
            'message' => 'required|string|max:5000',
        ]);

        $message = ContactMessage::create($data);

        (new AdminAlert(
            'New contact message', $message->name, $message->email,
            ['Name' => $message->name, 'Email' => $message->email, 'Phone' => $message->phone ?: '-', 'Subject' => $message->subject],
            $message->message,
            url("admin/messages/{$message->id}"),
        ))->sendLater();
        CustomerMail::messageReceived($message->subject)->sendLimited($message->email);

        return redirect('contact')->with('message_sent', true);
    }

    public function index(Request $request)
    {
        $title = 'Messages';
        $unread = ContactMessage::whereNull('read_at')->count();
        $messages = ContactMessage::query()
            ->when($request->search, fn ($query, $search) => $query->where(
                fn ($q) => $q->where('name', 'like', "%$search%")->orWhere('email', 'like', "%$search%")->orWhere('message', 'like', "%$search%")
            ))
            ->when($request->filter === 'unread', fn ($query) => $query->whereNull('read_at'))
            ->latest()->latest('id')->paginate(20)->withQueryString();

        return view('admin.messages.index', compact('title', 'messages', 'unread'));
    }

    public function show($id)
    {
        $item = ContactMessage::findOrFail($id);
        if (! $item->read_at) {
            $item->update(['read_at' => now()]);
        }
        $title = "Message from {$item->name}";

        return view('admin.messages.show', compact('title', 'item'));
    }

    public function delete($id)
    {
        ContactMessage::findOrFail($id)->delete();
        Toastr::success('Message deleted');

        return redirect('admin/messages');
    }
}
