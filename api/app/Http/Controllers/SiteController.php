<?php

namespace App\Http\Controllers;

use App\Models\Sites;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SiteController extends Controller
{
    public function index() {
        return view('site.index', [
            'sites' => Sites::paginate(10)
        ]);
    }

    public function create() {
        return view('site.create');
    }

    public function store(Request $request){
        $formFields = $request->validate([
            'siteName' => ['required', Rule::unique('sites', 'siteName')]
        ]);

        $formFields['user_id'] = auth()->id();

        Sites::create($formFields);

        return redirect('/admin/dashboard')->with('message', 'Site item created successfully');
    }
}
