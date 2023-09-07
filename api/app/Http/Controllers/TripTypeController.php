<?php

namespace App\Http\Controllers;

use App\Models\TripType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TripTypeController extends Controller
{

    public function index() {
        return view('tripType.index', [
            'triptypes' => TripType::paginate(10)
        ]);
    }

    // Show Create Form
    public function create() {
      return view('tripType.create');  
    }

    public function store(Request $request) {
        $formFields = $request->validate([
            'typeName' => ['required', Rule::unique('trip_types', 'typeName')]
        ]);

        $formFields['user_id'] = auth()->id();

        TripType::create($formFields);
        
        return redirect('/admin/dashboard')->with('message', 'Trip Type created Successfully');
    }
    
}
