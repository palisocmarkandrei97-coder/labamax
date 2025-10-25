<?php
namespace App\Http\Controllers;

use App\Models\Promo;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::with('branch')->orderBy('created_at', 'desc')->get();
        return view('promos.index', compact('promos'));
    }

    public function create()
    {
        $branches = Branch::all();
        return view('promos.create', compact('branches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:promos,code',
            'description' => 'nullable|string|max:255',
            'is_free' => 'boolean',
            'active' => 'boolean',
            'branch_id' => 'nullable|exists:branches,id',
        ]);
        Promo::create($validated);
        return redirect()->route('promos.index')->with('success', 'Promo created successfully!');
    }

    public function edit($id)
    {
        $promo = Promo::findOrFail($id);
        $branches = Branch::all();
        return view('promos.edit', compact('promo', 'branches'));
    }

    public function update(Request $request, $id)
    {
        $promo = Promo::findOrFail($id);
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:promos,code,' . $promo->id,
            'description' => 'nullable|string|max:255',
            'is_free' => 'boolean',
            'active' => 'boolean',
            'branch_id' => 'nullable|exists:branches,id',
        ]);
        $promo->update($validated);
        return redirect()->route('promos.index')->with('success', 'Promo updated successfully!');
    }

    public function destroy($id)
    {
        $promo = Promo::findOrFail($id);
        $promo->delete();
        return redirect()->route('promos.index')->with('success', 'Promo deleted successfully!');
    }
}
