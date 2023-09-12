<?php

namespace App\Http\Controllers;

use App\Models\Excludes;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExcludesController extends Controller
{
    public function index() {
        return view('exclude.index', [
            'excludes' => Excludes::paginate(10)
        ]);
    }

    public function create() {
        return view('exclude.create');
    }

    public function store(Request $request) {
        $formFields = $request->validate([
            'excludesName' => ['required', Rule::unique('excludes', 'excludesName')]
        ]);

        $formFields['user_id'] = auth()->id();

        Excludes::create($formFields);

        return redirect('/admin/dashboard')->with('message', 'Exclude Item created Successfully');
    }

    public function destroy(Excludes $exclude){
        $exclude->delete();
        return redirect('/admin/excludes')->with('message', 'Exclude Item deleted successfully');
    }
}
