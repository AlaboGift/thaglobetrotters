<?php

namespace App\Http\Controllers;

use App\Enums\Status;
use App\Mail\AdminAlert;
use App\Models\Booking;
use App\Models\General\Review;
use App\Models\Package;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ReviewController extends Controller
{
    // Public form on a package page. Reviews wait for an admin before they show.
    public function store(Request $request, $slug)
    {
        $package = Package::where('slug', $slug)->where('status', Status::ACTIVE)->firstOrFail();
        $back = $package->url().'#reviews';

        // Bots fill in the hidden "website" field. Act as if it worked.
        if (filled($request->input('website'))) {
            return redirect($back)->with('review_sent', true);
        }

        $validator = validator($request->all(), [
            'review_name' => 'required|string|max:80',
            'review_email' => 'required|email|max:255',
            'review_location' => 'nullable|string|max:80',
            'rating' => 'required|integer|between:1,5',
            'review' => 'required|string|min:10|max:2000',
        ], [
            'rating.required' => 'Please choose a star rating.',
            'review.min' => 'Please write at least a sentence about the trip.',
        ], [
            'review_name' => 'name', 'review_email' => 'email', 'review_location' => 'city or country', 'review' => 'review',
        ]);
        if ($validator->fails()) {
            return redirect($back)->withErrors($validator, 'review')->withInput();
        }
        $data = $validator->validated();
        $email = strtolower(trim($data['review_email']));

        // Someone who paid for this trip with the same email gets a "Travelled with us" badge.
        $verified = Booking::where('package_id', $package->id)->where('status', Booking::PAID)
            ->whereRaw('LOWER(email) = ?', [$email])->exists();

        // One review per person per trip. Writing again replaces the old one and it is checked again.
        $review = Review::updateOrCreate(
            ['package_id' => $package->id, 'email' => $email],
            [
                'name' => trim($data['review_name']),
                'location' => filled($data['review_location'] ?? null) ? trim($data['review_location']) : null,
                'rating' => (int) $data['rating'],
                'review' => trim($data['review']),
                'verified' => $verified,
                'status' => Review::PENDING,
            ],
        );

        (new AdminAlert(
            'New review', $review->name, $email,
            [
                'Trip' => $package->name,
                'Rating' => str_repeat('★', $review->rating).str_repeat('☆', 5 - $review->rating)." ({$review->rating} of 5)",
                'Name' => $review->name,
                'Email' => $email,
                'Travelled with us' => $verified ? 'Yes, they paid for this trip' : 'No booking found with this email',
            ],
            $review->review,
            url("admin/reviews/edit/{$review->id}"),
        ))->sendLater();

        return redirect($back)->with('review_sent', true);
    }

    public function index(Request $request)
    {
        $title = 'Reviews';
        $status = array_key_exists($request->status, Review::STATUSES) ? $request->status : null;
        $counts = Review::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $reviews = Review::with('package:id,name,slug')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($request->search, fn ($query, $search) => $query->where(
                fn ($q) => $q->where('name', 'like', "%$search%")->orWhere('email', 'like', "%$search%")->orWhere('review', 'like', "%$search%")
                    ->orWhereHas('package', fn ($p) => $p->where('name', 'like', "%$search%"))
            ))
            ->orderByRaw('status = ? desc', [Review::PENDING])->latest()->latest('id')
            ->paginate(20)->withQueryString();

        return view('admin.reviews.index', compact('title', 'reviews', 'counts', 'status'));
    }

    public function create()
    {
        $title = 'Add a review';

        return view('admin.reviews.form', ['title' => $title, 'item' => new Review(['status' => Review::APPROVED]), 'packages' => $this->packages()]);
    }

    public function save(Request $request)
    {
        $review = Review::create($this->validated($request));
        Toastr::success('Review added');

        return redirect('admin/reviews?status='.$review->status);
    }

    public function edit($id)
    {
        $item = Review::with('package')->findOrFail($id);
        $title = "Review by {$item->name}";

        return view('admin.reviews.form', ['title' => $title, 'item' => $item, 'packages' => $this->packages()]);
    }

    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);
        $review->update($this->validated($request, $review));
        Toastr::success('Review saved');

        return redirect('admin/reviews');
    }

    // Quick Approve / Hide buttons on the list.
    public function status(Request $request, $id)
    {
        $data = $request->validate(['status' => ['required', Rule::in([Review::APPROVED, Review::HIDDEN])]]);
        Review::findOrFail($id)->update($data);
        Toastr::success($data['status'] === Review::APPROVED ? 'Review approved. It now shows on the website.' : 'Review hidden');

        return back();
    }

    public function delete($id)
    {
        Review::findOrFail($id)->delete();
        Toastr::success('Review deleted');

        return redirect('admin/reviews');
    }

    private function validated(Request $request, ?Review $review = null): array
    {
        $data = $request->validate([
            'package_id' => 'nullable|integer|exists:packages,id',
            'name' => 'required|string|max:80',
            'email' => 'nullable|email|max:255',
            'location' => 'nullable|string|max:80',
            'rating' => 'required|integer|between:1,5',
            'review' => 'required|string|max:2000',
            'status' => ['required', Rule::in(array_keys(Review::STATUSES))],
        ], ['rating.required' => 'Please choose a star rating.']);
        $data['email'] = filled($data['email'] ?? null) ? strtolower(trim($data['email'])) : null;
        $data['verified'] = $request->boolean('verified');

        // Each person can only have one review per trip.
        if ($data['email'] && $data['package_id']) {
            $taken = Review::where('package_id', $data['package_id'])->where('email', $data['email'])
                ->when($review, fn ($q) => $q->where('id', '!=', $review->id))->exists();
            if ($taken) {
                throw ValidationException::withMessages(['email' => 'This person has already reviewed this trip. Edit that review instead.']);
            }
        }

        return $data;
    }

    private function packages()
    {
        return Package::orderBy('name')->get(['id', 'name', 'status']);
    }
}
