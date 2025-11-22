<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(){
        $contacts = Contact::get();
        return view('Dashboard.contacts.index')->with([
            'contacts'    => $contacts,
        ]);
    }

    public function destroy($id){
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect('dashboard/contacts')->with('success', 'success');
    }
}
