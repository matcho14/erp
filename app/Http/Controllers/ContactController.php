<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $contacts = Contact::query()
            ->when($request->search, function ($q, $search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%");
            })
            ->when($request->type, function ($q, $type) {
                $q->where('type', $type);
            })
            ->latest()
            ->paginate(15);

        return view('contacts.index', compact('contacts'));
    }

    public function customers(Request $request)
    {
        $request->merge(['type' => 'customer']);
        return collect($this->index($request)->getData())->toArray()['contacts'] 
                ? $this->index($request)->with('page_title', 'العملاء')
                : $this->index($request); // Just passing type
    }
    
    public function suppliers(Request $request)
    {
        $request->merge(['type' => 'supplier']);
        return $this->index($request)->with('page_title', 'الموردين');
    }

    public function create()
    {
        return view('contacts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:customer,supplier',
            'name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'tax_number' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $validated['is_active'] = $request->has('is_active');
        // Account will be created automatically in boot method or observer if set up, 
        // if not we will let the model handle linking.

        Contact::create($validated);

        return redirect()->route('contacts.index')->with('success', 'تم حفظ جهة الاتصال بنجاح.');
    }

    public function show(Contact $contact)
    {
        return view('coming_soon');
    }

    public function edit(Contact $contact)
    {
        return view('contacts.edit', compact('contact'));
    }

    public function update(Request $request, Contact $contact)
    {
        $validated = $request->validate([
            'type' => 'required|in:customer,supplier',
            'name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'tax_number' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $contact->update($validated);

        return redirect()->route('contacts.index')->with('success', 'تم تعديل جهة الاتصال بنجاح.');
    }

    public function destroy(Contact $contact)
    {
        try {
            $contact->delete();
            return redirect()->route('contacts.index')->with('success', 'تم الحذف بنجاح.');
        } catch (\Exception $e) {
            return redirect()->route('contacts.index')->with('error', 'لا يمكن حذف جهة الاتصال لارتباطها بحركات أخرى.');
        }
    }
}
