<?php

namespace App\Http\Controllers;

use App\Models\Excludes;
use App\Models\Includes;
use App\Models\Regions;
use App\Models\Sites;
use App\Models\Specie;
use App\Models\Suitable;
use App\Models\Trip;
use App\Models\TripType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class TripController extends Controller
{
      // Show all listings
      public function index() {        
        return view('trips.index', [
             'trips' => Trip::paginate(10)->filter(request(['region']))
         ]);
     }

    //  Show All trip in API
     public function TripShow() {
            return Trip::all();     
     }

     public function TripTrending (string $trending) {
        return Trip::find($trending);
     }
     
     //Show single listing
     public function show(Trip $trip) {
         return view('trips.show', [
             'trip' => $trip
         ]);
     }

    //  View Single Items in API
    public function apiShowTrip(string $id) {
        return Trip::find($id);
    }

 
     // Show Create Form
     public function create() {
        $suitables = Suitable::all();
        $tripTypes = TripType::all();
        $includes = Includes::all();
        $excludes = Excludes::all();
        $regions = Regions::all();
        $sites = Sites::all();
        $species = Specie::all();
         return view('trips.create', compact('suitables', 'species' ,'regions', 'tripTypes', 'includes', 'excludes', 'sites'));
     }
 
     // Store Listing Data
     public function store(Request $request) {

         $formFields = $request->validate([
            'tripName' => ['required', Rule::unique('trips', 'tripName')],
            'location' => 'required', 
            'region' => 'required',
            'site' => 'required', 
            'type' => 'required',
            'minAge' => 'required', 
            'maxAge' => 'required', 
            'minPrice' => 'required',
            'couplePrice' => 'required',
            'soloPrice' => 'required', 
            'tripAdvise' => 'required',  
            'minDays' => 'required',
            'itinerary' => 'required', 
            'tripOverview' => 'required', 
            'description' => 'required',
            'tripImage' => 'required', 
            'tripImage2' => 'required', 
            'tripImage3' => 'required', 
            'shortDescription' => 'required',
            'trending' => 'required',
         ]);

        $formFields ['suitable'] = implode(',', $request->suitable);
        $formFields ['tripIncludes'] = implode(',', $request->tripIncludes);
        $formFields ['tripExcludes'] = implode(',', $request->tripExcludes);
        $formFields ['species'] = implode(',', $request->species);
       
         if($request->hasFile('tripImage')) {
            $formFields['tripImage'] = $request->file('tripImage')->store('tripImages','public');
          }

          if($request->hasFile('tripImage2')) {
            $formFields['tripImage2'] = $request->file('tripImage2')->store('tripImages','public');
          }
 
          if($request->hasFile('tripImage3')) {
            $formFields['tripImage3'] = $request->file('tripImage3')->store('tripImages','public');
          }
 
         $formFields['user_id'] = auth()->id();
       
 
         Trip::create($formFields);
 
         return redirect('/admin/trips')->with('message', 'Trip created successfully!');
     }
 
     // Show Edit Form
     public function edit(Trip $trip) {
         return view('trips.edit', ['trip' => $trip]);
     }
 
     // Update Listing Data
     public function update(Request $request, Trip $trip) {
                  
         $formFields = $request->validate([
            'tripName' => ['required'],
            'location' => 'required', 
            'rating'  => 'required', 
            'site' => 'required', 
            'suitable' => 'required',
            'type' => 'required',
            'minAge' => 'required', 
            'maxAge' => 'required', 
            'minPrice' => 'required',
            'couplePrice' => 'required',
            'soloPrice' => 'required', 
            'species' => 'required', 
            'tripAdvise' => 'required', 
            'tripIncludes' => 'required', 
            'tripExcludes' => 'required', 
            'itinerary' => 'required', 
            'tripOverview' => 'required', 
            'description' => 'required',
            'tripImage' => 'required', 
            'shortDescription' => 'required',
            'trending' => 'required',
         ]);
 
         if($request->hasFile('tripImage')){
            $formFields['tripImage'] = $request->file('tripImage')->store('tripImages','public');
          }
 
         $trip->update($formFields);
 
         return back()->with('message', 'Trip updated successfully!');
     }
 
     // Delete Listing
     public function destroy(Trip $trip) {
                 
         if($trip->tripImage && Storage::disk('public')->exists($trip->tripImage)) {
             Storage::disk('public')->delete($trip->tripImage);
         }
         $trip->delete();
         return redirect('/admin/trips')->with('message', 'Trip deleted successfully');
     } 
 }
 