<?php

namespace App\Http\Controllers;

use App\Models\Regions;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RegionController extends Controller
{
    public function index() {
        return view('region.index', [
            'regions' => Regions::paginate(10)
        ]);
    }

    public function edit(Regions $regions){
        return view('region.edit', ['region' => $regions]);
    }

    public function update(Request $request, Regions $regions){
        $formFields = $request->validate([
            'regionName' => 'required',
        ]);
        $regions->update($formFields);

        return redirect('/admin/regions')->with('message', 'Region updated Successfully');
    }

    public function create() {
        return view('region.create');
    }

    public function store(Request $request){
        $formFields = $request->validate([
            'regionName' => ['required', Rule::unique('regions', 'regionName')]
        ]);

        $formFields['user_id'] = auth()->id();

        Regions::create($formFields);

        return redirect('/admin/dashboard')->with('message', 'Region item created successfully');
    }
}
