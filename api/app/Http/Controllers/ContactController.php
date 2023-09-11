<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{

    public function show() {
        return view('frontend.contact');
    }

        public function store(Request $request) {
        $request->validate([
            'names' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'message' => 'required',
            'subject' => 'required',
            'status' => 'required'
            ]);
        return Contact::create($request->all());
    }

    // Show Contact Page
    public function index() {
        return view('contacts.index', [
            'contacts' => Contact::paginate(10)
        ]);
    }

    public function update(Request $request, Contact $contact) {
        $formFields = $request->validate([
            'status' => 'required'
        ]);
        $contact->update($formFields);
        return redirect('/contacts')->with('message', 'Status Updated Successfully');
    }

    // Show Single Contact
    // public function show(Contact $contact) {
    //     return view('contacts.show', [
    //         'contact' => $contact
    //     ]);
    // }

    // Delete Contact
    public function destroy(Contact $contact) {
        $contact->delete();
        return redirect('/contacts')->with('message', 'Message deleted successfully');        
    }
}
