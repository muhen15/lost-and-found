<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\LostItem;
use Illuminate\Http\Request;

class LostItemController extends Controller
{
    public function index()
    {
        $lostItems = LostItem::with(['user', 'category'])
            ->latest()
            ->get();

        return view('lost-items.index', compact('lostItems'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('lost-items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'item_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'nullable|string|max:100',
            'lost_location' => 'required|string|max:255',
            'lost_date' => 'required|date',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $photoPath = null;

        // Simpan foto ke storage/app/public/lost-items
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')
                ->store('lost-items', 'public');
        }

        LostItem::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'item_name' => $request->item_name,
            'description' => $request->description,
            'color' => $request->color,
            'lost_location' => $request->lost_location,
            'lost_date' => $request->lost_date,
            'photo' => $photoPath,
            'status' => 'dilaporkan',
        ]);

        return redirect()
            ->route('lost-items.index')
            ->with('success', 'Laporan barang hilang berhasil ditambahkan.');
    }
}