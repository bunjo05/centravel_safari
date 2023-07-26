<?php

namespace App\Http\Controllers;

use App\Models\Terms;
use Illuminate\Http\Request;

class TermsController extends Controller
{
    // Show all terms
    public function index() {
        return view('terms.index');
    }

    // Show create form
    public function create() {
        return view('terms.create');
    }

    // Store Terms Data
    public function store(Request $request) {
        $formFields = $request->validate([
            'terms' => 'required'
        ]);
        Terms::create($formFields);
        return redirect('/dashboard')->with('message', 'Terms and Conditions created successfully');
    }
}
