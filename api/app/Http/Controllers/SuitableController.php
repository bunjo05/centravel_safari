<?php

namespace App\Http\Controllers;

use App\Models\Suitable;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SuitableController extends Controller
{

    public function index() {
        return view('suitable.index', [
            'suitables' => Suitable::paginate(10)
        ]);
    }

    public function create() {
        return view('suitable.create');
    }

    public function store(Request $request) {
        $formFields = $request->validate([
            'suitableName' => ['required', Rule::unique('suitables', 'suitableName')]
        ]);

        $formFields['user_id'] = auth()->id();

        Suitable::create($formFields);

        return redirect('/admin/suitables')->with('message', 'Suitable Item created Successfully');
    }

    public function destroy(Suitable $suitable) {
        $suitable->delete();
        return redirect('/admin/suitable')->with('message', 'Suitable Item deleted successfully');
    }
}
