<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\FoundItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FoundItemController extends Controller
{
    public function index()
    {
        $foundItems = FoundItem::with(['user', 'category'])
            ->latest()
            ->get();

        return view('found-items.index', compact('foundItems'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('found-items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'item_name'      => 'required|string|max:255',
            'description'    => 'nullable|string',
            'color'          => 'nullable|string|max:100',
            'found_location' => 'required|string|max:255',
            'found_date'     => 'required|date',
            'photo'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('found-items', 'public');
        }

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'dilaporkan';

        FoundItem::create($validated);

        return redirect()
            ->route('found-items.index')
            ->with('success', 'Laporan barang ditemukan berhasil disimpan.');
    }
}