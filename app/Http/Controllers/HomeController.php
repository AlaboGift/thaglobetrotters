<?php

namespace App\Http\Controllers;

use App\Enums\CategoryType;
use App\Enums\Status;
use App\Models\General\Category;
use App\Models\General\Review;
use App\Models\Package;
use App\Models\PastTrip;
use Illuminate\Http\Request;


class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $upcoming = fn () => Package::with('images')->withRating()->published()->where('start_date', '>=', today()->toDateString())->orderBy('start_date')->orderBy('id');
        $worldPackages = $upcoming()->where('category_type', CategoryType::INTERNATIONAL)->limit(4)->get();
        $nigerianPackages = $upcoming()->where('category_type', CategoryType::NIGERIAN)->limit(4)->get();
        $curatedPackages = $upcoming()->where('category_type', CategoryType::CURATED)->limit(4)->get();
        $topDestinations = Category::whereNotNull('parent_id')->where('status', Status::ACTIVE)->where('top_destination', true)->latest('updated_at')->limit(4)->get();
        foreach ($topDestinations as $destination) {
            $first = Package::with('images')->published()->where('sub_category_id', $destination->id)->has('images')->latest('id')->first();
            $destination->cover = $destination->getRawOriginal('image_url') || ! $first ? $destination->image_url : $first->getImageUrl();
        }
        // Good reviews for the home page. Each person shows once.
        $reviews = Review::approved()->with('package:id,name,slug,status')->where('rating', '>=', 4)
            ->whereRaw('CHAR_LENGTH(review) >= 40')->latest()->latest('id')->limit(12)->get()
            ->unique(fn ($review) => strtolower($review->email ?: $review->name))->take(3)->values();
        $pastTrips = PastTrip::published()->with('cover', 'photos')->withCount('photos')->orderByDesc('trip_date')->latest('id')->limit(3)->get();

        return view('landing.index', compact('worldPackages', 'nigerianPackages', 'topDestinations', 'curatedPackages', 'pastTrips', 'reviews'));
    }

    public function about()
    {
        $title = 'About Us';
        return view('landing.about', compact('title'));
    }

    public function contact()
    {
        $title = 'Contact Us';
        return view('landing.contact', compact('title'));
    }

    public function faqs()
    {
        $title = 'Frequently Asked Questions';
        return view('landing.faqs', compact('title'));
    }

    public function privacy()
    {
        $title = 'Privacy Policy';
        return view('landing.privacy', compact('title'));
    }

    public function terms()
    {
        $title = 'Terms & Conditions';
        return view('landing.terms', compact('title'));
    }

    public function packages(Request $request)
    {
        $title = "Packages";
        $packages = Package::with('images')->withRating()->published();

        if($request->search){
            $title = "Searched Packages";
            $seachQuery = "%$request->search%";
            $packages->where(fn ($q) => $q->where('name', 'like', $seachQuery)
                    ->orWhere('description', 'like', $seachQuery));
        }

        if($request->category){
            $category = Category::where('slug', $request->category)->where('status', Status::ACTIVE)->firstOrFail();
            $packages->where(fn ($q) => $q->where('sub_category_id', $category->id)->orWhere('category_id', $category->id));
            $title = ucwords("$category->name Packages");
        }

        if($request->type){
            $type = strtoupper($request->type);
            $packages->where('category_type', $type);
            $title = ucwords(strtolower("$type Packages"));
        }

        if (is_numeric($request->max_price)) {
            $packages->where('price', '<=', $request->max_price);
        }

        // Trips that can still be joined come first.
        $packages->orderByRaw('start_date >= ? desc', [today()->toDateString()]);
        match ($request->sort) {
            'price_low' => $packages->orderBy('price'),
            'price_high' => $packages->orderByDesc('price'),
            default => $packages->orderBy('start_date'),
        };

        $packages = $packages->orderBy('id')->paginate(12)->withQueryString();
        $destinations = Category::whereNotNull('parent_id')->where('status', Status::ACTIVE)->orderBy('name')->get();

        return view('landing.packages', compact('title', 'packages', 'destinations'));
    }

    public function package($slug)
    {

        if($slug == "custom"){
            $title = "Custom Package";
            return view('landing.custom-package', compact('title'));
        }

        $package = Package::with(['images', 'itineraries', 'approvedReviews' => fn ($q) => $q->latest()->latest('id')])->where('slug', $slug)->first();

        // Visitors only see published packages. Admins can preview the rest.
        abort_if(!$package || ($package->status !== Status::ACTIVE && !auth()->user()?->isAdmin()), 404);

        $title = ucwords($package->name);
        $packages = Package::published()->with('images')->withRating()->where(function ($query) use ($package) {
                        $query->where('category_id', $package->category_id)
                            ->when($package->sub_category_id, fn ($q, $sub) => $q->orWhere('sub_category_id', $sub))
                            ->orWhere('category_type', $package->category_type);
                    })->where('id', '!=', $package->id)->latest()->take(4)->get();

        return view('landing.package', compact('package', 'title', 'packages'));
    }
}
