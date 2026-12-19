<?php

namespace App\Http\Controllers;

use App\Enums\CustomRequestStatus;
use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\CustomRequest;
use App\Models\General\Review;
use App\Models\Package;
use App\Models\User;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class DashboardController extends Controller
{
    public function index()
    {
        $title = 'Dashboard';
        $currency = config('services.paystack.currency');
        $paid = Booking::where('status', Booking::PAID);
        $stats = [
            ['Paid bookings', number_format((clone $paid)->count()), 'bx-calendar-check', 'admin/bookings?status=PAID'],
            ['Total paid', money((clone $paid)->where('currency', $currency)->sum('amount')), 'bx-wallet', 'admin/bookings?status=PAID'],
            ['New requests', CustomRequest::where('status', CustomRequestStatus::NEW)->count(), 'bx-envelope', 'admin/custom-requests?status=NEW'],
            ['Unread messages', ContactMessage::whereNull('read_at')->count(), 'bx-message-detail', 'admin/messages?filter=unread'],
            ['Live packages', Package::published()->count(), 'bx-map-alt', 'admin/packages?status=ACTIVE'],
            ['Customers', User::customers()->count(), 'bx-user', 'admin/customers'],
        ];
        $pendingReviews = Review::where('status', Review::PENDING)->count();
        $requests = CustomRequest::latest()->latest('id')->limit(6)->get();
        $bookings = Booking::latest()->latest('id')->limit(6)->get();
        $messages = ContactMessage::latest()->latest('id')->limit(6)->get();
        $packages = Package::with('images', 'category')->latest()->limit(5)->get();

        return view('admin.index', compact('title', 'stats', 'requests', 'bookings', 'messages', 'packages', 'pendingReviews'));
    }

    public function customers(Request $request)
    {
        $title = 'Customers';
        $customers = User::customers()
            ->when($request->search, fn ($query, $search) => $query->where(
                fn ($q) => $q->where('name', 'like', "%$search%")->orWhere('email', 'like', "%$search%")
            ))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.customers', compact('title', 'customers'));
    }

    public function account()
    {
        return view('admin.account', ['title' => 'My Account', 'user' => auth()->user()]);
    }

    public function updateAccount(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'current_password' => 'required|current_password',
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();
        Toastr::success('Account updated');

        return back();
    }
}
