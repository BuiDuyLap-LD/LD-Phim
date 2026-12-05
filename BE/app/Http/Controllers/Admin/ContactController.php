<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $contacts = Contact::latest('created_at')->paginate(15);
        return view('admin.contacts.index', compact('contacts'));
    }

    public function markRead(Contact $contact): RedirectResponse
    {
        $contact->update(['is_read' => true]);
        return back()->with('success', 'Đã đánh dấu liên hệ từ "' . $contact->name . '" là đã đọc.');
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        $contact->delete();
        return back()->with('success', 'Đã xóa liên hệ.');
    }
}
