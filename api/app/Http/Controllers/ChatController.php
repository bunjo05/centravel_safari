<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'country' => 'required',
            'message' => 'required'
        ]);
        return Chat::create($request->all());
    }
    // Show Contact Page
    public function index() {
        return view('chats.index', [
            'chats' => Chat::paginate(6)
        ]);
    }

    public function update(Request $request, Chat $chat) {
        $formFields = $request->validate([
            'status' => 'required'
        ]);
        $chat->update($formFields);
        return redirect('/chats')->with('message', 'Status updated successfully');
    }

    // Show Single Chat
    public function show(Chat $chat) {
        return view('chats.show', [
            'chat' => $chat
        ]);
    }

    public function destroy(Chat $chat) {
        $chat->delete();
        return redirect('/chats')->with('message', 'Message deleted successfully');
    }
}
