<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\FixedAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FixedAssetController extends Controller
{
    public function index(Request $request)
    {
        $assets = FixedAsset::with(['assetAccount', 'depreciationAccount'])
            ->when($request->search, function ($q, $search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('asset_code', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15);

        return view('fixed-assets.index', compact('assets'));
    }

    public function create()
    {
        $accounts = Account::where('level', 'detail')->get();
        return view('fixed-assets.create', compact('accounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'asset_code' => 'required|string|max:100|unique:fixed_assets',
            'asset_account_id' => 'required|exists:accounts,id',
            'depreciation_account_id' => 'required|exists:accounts,id',
            'purchase_date' => 'required|date',
            'purchase_price' => 'required|numeric|min:0',
            'useful_life_years' => 'required|integer|min:1',
            'salvage_value' => 'required|numeric|min:0',
            'depreciation_method' => 'required|string',
        ]);

        try {
            FixedAsset::create($request->all());
            return redirect()->route('fixed-assets.index')->with('success', 'تم حفظ الأصل الثابت بنجاح.');
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ: ' . $e->getMessage())->withInput();
        }
    }

    public function calculateDepreciation(FixedAsset $asset)
    {
        return back()->with('success', 'تم تسجيل إهلاك الأصل لشهر الحالي بنجاح (Simulation).');
    }
}
