<?php

namespace App\Http\Controllers;

use App\Models\Specie;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SpeciesController extends Controller
{
    // Show all Species
    public function index() {
        return view('species.index', [
            'species' => Specie::paginate(6)
        ]);
    }

    // Show Create Form
    public function create() {
        return view('species.create');
    }

    public function SpecieShow() {
        return Specie::all();
    }

    public function store(Request $request) {
        $formFields = $request->validate([
            'animalName' => ['required', Rule::unique('species', 'animalName')],
            'animalCategory'=> 'required',
            'animalSubCategory'=> '',
            'description'=> 'required',
        ]);

        if($request->hasFile('animalImage')) {
            $formFields['animalImage'] = $request->file('animalImage')->store('species', 'public');
        }

        $formFields['user_id'] = auth()->id();

        Specie::create($formFields);
        return redirect('/admin/species')->with('message', 'Specie created successfully');
    }
}
