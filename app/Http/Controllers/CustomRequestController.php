<?php

namespace App\Http\Controllers;

use App\Enums\CustomRequestStatus;
use App\Mail\AdminAlert;
use App\Mail\CustomerMail;
use App\Models\CustomRequest;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomRequestController extends Controller
{
    // Public form
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'nationality' => 'required|string|max:255',
            'whatsapp' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\-\s]{7,30}$/'],
            'travel_date' => 'required|string|max:255',
            'travelers' => 'required|integer|min:1|max:1000',
            'budget' => 'required|string|max:255',
            'comments' => 'nullable|string|max:5000',
        ]);

        $item = CustomRequest::create($data);

        (new AdminAlert(
            'New custom request', $item->name, $item->email,
            ['Name' => $item->name, 'Email' => $item->email, 'WhatsApp' => $item->whatsapp, 'Nationality' => $item->nationality, 'Travel dates' => $item->travel_date, 'Travelers' => $item->travelers, 'Budget' => $item->budget],
            $item->comments,
            url("admin/custom-requests/{$item->id}"),
        ))->sendLater();
        CustomerMail::requestReceived($item->travelers)->sendLimited($item->email);

        return redirect('package/custom')->with('request_sent', true);
    }

    public function index(Request $request)
    {
        $title = 'Custom Requests';
        $counts = CustomRequest::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $requests = CustomRequest::query()
            ->when($request->search, function ($query, $search) {
                $query->where(fn ($q) => $q->where('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('whatsapp', 'like', "%$search%"));
            })
            ->statusFilter()
            ->latest()->latest('id')
            ->paginate(20)->withQueryString();

        return view('admin.custom-requests.index', compact('title', 'requests', 'counts'));
    }

    public function show($id)
    {
        $item = CustomRequest::findOrFail($id);
        $title = "Request from {$item->name}";

        return view('admin.custom-requests.show', compact('title', 'item'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(CustomRequestStatus::getValues())],
            'admin_notes' => 'nullable|string|max:5000',
        ]);

        CustomRequest::findOrFail($id)->update($data);
        Toastr::success('Request updated');

        return back();
    }

    public function delete($id)
    {
        CustomRequest::findOrFail($id)->delete();
        Toastr::success('Request deleted');

        return redirect('admin/custom-requests');
    }
}
