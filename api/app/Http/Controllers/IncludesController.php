<?php

namespace App\Http\Controllers;

use App\Models\Includes;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IncludesController extends Controller
{

    public function index() {
        return view('include.index', [
            'includes' => Includes::paginate(10)
        ]);
    }

    public function create() {
        return view('include.create');
    }

    public function store(Request $request) {
        $formFields = $request->validate([
            'includesName' => ['required', Rule::unique('includes', 'includesName')]
        ]);
   
        $formFields['user_id'] = auth()->id();

        Includes::create($formFields);

        return redirect('/admin/includes')->with('message', 'Include Item created Successfully');
    }

    public function edit(Includes $includes) {
        return view('include.edit', ['includes' => $includes]);
    }

    public function update (Request $request, Includes $includes) {
        $formFields = $request->validate([
            'includesName' => 'required',
        ]);
        
        $includes->update($formFields);
        
        return redirect('/admin/includes')->with('message', 'Include updated successfully');
    }

    public function destroy(Includes $includes) {
        $includes->delete();
        return redirect('/admin/includes')->with('message', 'Include deleted successfully');
    }

}
