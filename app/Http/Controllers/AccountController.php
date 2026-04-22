<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $accounts = Account::with('parent')
            ->when($request->query('type'), fn($q, $type) => $q->where('type', $type))
            ->orderBy('code')
            ->paginate(25);

        return view('accounts.index', compact('accounts'));
    }

    public function create()
    {
        return view('coming_soon');
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        return view('coming_soon');
    }

    public function edit(string $id)
    {
        return view('coming_soon');
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}
