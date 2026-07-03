<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\ContactRequest;
use App\Models\Contact;

class ContactController extends Controller
{

    public function contact()
    {
        return view('components.modal-form');
    }

  public function store(ContactRequest $request)
  {
    $data = $request->validated();
     Contact::create([
      'firstname' => $data['firstname'],
      'secondname' => $data['secondname'],
      'email' => $data['email'],
      'comment' => $data['comment'],
    ]);

    return redirect()->back()->with('success', 'Message envoyé !');

  }


}
