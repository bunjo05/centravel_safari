<?php

namespace App\Http\Controllers;

use App\Models\Subscribe;
use Illuminate\Http\Request;

class SubscribeController extends Controller
{

    public function index() {
        return view('subscribe.index', [
            'subscribes' => Subscribe::paginate(10)
        ]);
    }

    public function store(Request $request, Subscribe $subscribe){
       $formFields = $request->validate([
            'email' => 'required'
        ]);
        Subscribe::create($formFields);
        return redirect('/')->with('message', 'Thanks for submitting your Subscription');
    }

    public function edit(Subscribe $subscribe) {
        return view('subscribe.edit', ['subscribe' => $subscribe]);
    }

    public function update(Request $request, Subscribe $subscribe){
        $formFields = $request->validate([
            'email' => 'required'
        ]);

        $subscribe->update($formFields);
        return redirect('/admin/subscribe')->with('message', 'Subscription updated successfully');
    }

    public function destroy(Subscribe $subscribe) {
        $subscribe->delete();
        return redirect('/admin/subscribe')->with('message', 'Subscription deleted successfully');
    }
}
