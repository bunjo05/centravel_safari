<?php

namespace App\Http\Controllers;

use App\Models\Subscribe;
use Illuminate\Http\Request;

class SubscribeController extends Controller
{
    public function store(Request $request, Subscribe $subscribe){
       $formFields = $request->validate([
            'email' => 'required'
        ]);
        Subscribe::create($formFields);
        return redirect('/')->with('message', 'Thanks for submitting your Subscription');
      
    }
}
