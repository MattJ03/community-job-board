<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Policies\ListingPolicy;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Jobs\SendListingPostedEmail;


class ListingController extends Controller
{
 use DispatchesJobs;
    public function availableListings(Request $request) {

        $query = Listing::where('status', 'open');

        if($request->filled('location')) {
            $query->where('location', $request->location);
        }
        if($request->filled('industry')) {
            $query->where('industry', $request->industry);
        }
        if($request->filled('work_from')) {
            $query->where('work_from', $request->work_from);
        }
        if($request->filled('min_salary')) {
            $query->where('salary', '>=', $request->min_salary);
        }
        if($request->filled('min_hourly')) {
            $query->where('hourly', '>=', $request->min_hourly);
        }

        if($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($query) use ($search) {
                $query->where('title', 'LIKE', '%' . $search . '%')
                    ->orWhere('description', 'LIKE', '%' . $search . '%')
                    ->orWhere('location', 'LIKE', '%' . $search . '%');
            });
        }

        $listings = $query->orderBy('created_at', 'desc')->with('company');
        if($listings->count() <= 0) {
            return response()->json([
                'listings' => $listings,
                'message' => 'no listings found',
            ]);
        }

        $listings = $listings->paginate(12);

        return response()->json([
            'listings' => $listings,
            'message' => 'listing listings',
        ]);

    }

    public function showListing(Listing $listing) {

        $listing->increment('views');

        $listing->load('company');

        return response()->json([
            'listing' => $listing,
            'message' => 'listing listing',
        ]);

    }

    public function storeListing(Request $request) {
        $validatedData = $request->validate([
            'title' => 'required|max:255',
            'location' => 'required|max:255',
            'years_of_experience' => 'nullable',
            'requirements' => 'required|max:5000',
            'description' => 'required|max:5000',
            'minimum_qualification' => 'nullable',
            'work_from' => 'required',
            'industry' => 'required|max:255',
            'salary' => 'nullable',
            'hourly' => 'nullable',
            ]);

        $listing = Listing::create([
            'company_id' => $request->user()->id,
            'title' => $validatedData['title'],
            'location' => $validatedData['location'],
            'years_of_experience' => $validatedData['years_of_experience'],
            'requirements' => $validatedData['requirements'],
            'description' => $validatedData['description'],
            'minimum_qualification' => $validatedData['minimum_qualification'],
            'work_from' => $validatedData['work_from'],
            'industry' => $validatedData['industry'],
            'salary' => $validatedData['salary'] ?? null,
            'hourly' => $validatedData['hourly'] ?? null,
            'views' => 0,
        ]);
        Log::info($request->user()->title . ' created listing ' . $listing->id);

        $company = $listing->company;

       SendListingPostedEmail::dispatch($listing, $company);

        return response()->json([
            'listing' => $listing,
            'message' => 'listing listing created',
        ], 201);
    }

    public function updateListing(Request $request, Listing $listing) {

        $validatedData = $request->validate([
            'title' => 'required|max:255',
            'location' => 'required|max:255',
            'years_of_experience' => 'nullable',
            'requirements' => 'nullable|max:255',
            'description' => 'required|max:255',
            'minimum_qualification' => 'nullable',
            'work_from' => 'required',
            'industry' => 'required|max:255',
            'salary' => 'nullable',
            'hourly' => 'nullable',
        ]);

        $listing->update([
            'title' => $validatedData['title'],
            'location' => $validatedData['location'],
            'years_of_experience' => $validatedData['years_of_experience'],
            'requirements' => $validatedData['requirements'],
            'description' => $validatedData['description'],
            'minimum_qualification' => $validatedData['minimum_qualification'],
            'work_from' => $validatedData['work_from'],
            'industry' => $validatedData['industry'],
            'salary' => $validatedData['salary'] ?? null,
            'hourly' => $validatedData['hourly'] ?? null,
        ]);

        return response()->json([
            'listing' => $listing,
            'message' => 'listing listing updated',
        ]);
    }

    public function deleteListing(Listing $listing) {
        $this->authorize('delete', $listing);
        $listing->delete();

        return response()->json([
            'message' => 'listing listing deleted',
        ]);
    }

    public function listingsForCompany(Request $request) {
        $user = auth('sanctum')->user();

        $listings = Listing::where('company_id', $request->companyId)
                                  ->where('status', 'online');

        if($request->filled('location')) {
            $listings->where('location', $request->location);
        }
        if($request->filled('industry')) {
            $listings->where('industry', $request->industry);
        }
        if($request->filled('work_from')) {
            $listings->where('work_from', $request->work_from);
        }
        if($request->filled('min_salary')) {
            $listings->where('salary', '>=', $request->min_salary);
        }
        if($request->filled('min_hourly')) {
            $listings->where('hourly', '>=', $request->min_hourly);
        }
        if($request->filled('search')) {
            $search = $request->query('search');
            $listings->where(function ($listings) use ($search) {
                $listings->where('title', 'LIKE', '%' . $search . '%')
                    ->orWhere('description', 'LIKE', '%' . $search . '%')
                    ->orWhere('location', 'LIKE', '%' . $search . '%');
            });
        }

        if($listings->count() < 0) {
            return response()->json([
                'listings' => $listings,
                'message' => 'no listings found',
            ]);
        }

        $companyListings = $listings->with('company');
        $companyListings->orderBy('created_at', 'desc')->paginate(25);

        return response()->json([
            'listings' => $companyListings,
            'message' => 'listings returned',
        ]);
    }

}
