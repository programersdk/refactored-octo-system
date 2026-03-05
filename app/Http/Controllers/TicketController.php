<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function dashboard()
    {
        $tickets = Ticket::where('user_id', Auth::id())->latest()->get();

        return view('dasboard', compact('tickets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required',
            'description'=>'required',
            'category'=>'nullable',
            'priority'=>'required'
        ]);

        Ticket::create([
            'user_id'=>Auth::id(),
            'title'=>$request->title,
            'description'=>$request->description,
            'category'=>$request->category,
            'priority'=>$request->priority,
            'status'=>'open'
        ]);

        return redirect()->route('dashboard');
    }

    public function update(Request $request,$id)
    {
        $ticket = Ticket::where('user_id',Auth::id())->findOrFail($id);

        $ticket->update([
            'title'=>$request->title,
            'description'=>$request->description,
            'priority'=>$request->priority,
            'status'=>$request->status
        ]);

        return redirect()->route('dashboard');
    }

    public function destroy($id)
    {
        $ticket = Ticket::where('user_id',Auth::id())->findOrFail($id);

        $ticket->delete();

        return redirect()->route('dashboard');
    }
}