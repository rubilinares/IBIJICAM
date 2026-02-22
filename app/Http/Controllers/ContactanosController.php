<?php

namespace App\Http\Controllers;

use App\Mail\ContactanosMailable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactanosController extends Controller
{
    public function index(){
        return view('Contactanos/contactanos');
    }
    public function store(Request $request){
        $request->validate([
            'name'=> 'required',
            'email'=> 'required|email',
            'message'=> 'required'
        ]);
        Mail::to('acanul353@gmail.com')->send(new ContactanosMailable($request->all()));

        return redirect('menu');
    }
}
