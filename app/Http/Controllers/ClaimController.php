<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\LostItem;
use App\Models\FoundItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClaimController extends Controller
{
    public function create($lostId, $foundId)
    {
        $lostItem = LostItem::findOrFail($lostId);
        $foundItem = FoundItem::findOrFail($foundId);

        return view('claims.create', compact(
            'lostItem',
            'foundItem'
        ));
    }

    public function store(Request $request, $lostId, $foundId)
    {
        $request->validate([
            'proof_description' => 'required|string|min:10|max:2000',
        ], [
            'proof_description.required' =>
                'Alasan atau bukti kepemilikan wajib diisi.',
            'proof_description.min' =>
                'Jelaskan bukti kepemilikan minimal 10 karakter.',
        ]);

        $lostItem = LostItem::findOrFail($lostId);
        $foundItem = FoundItem::findOrFail($foundId);

        // Hindari klaim terhadap laporan milik sendiri.
        if (
            (int) $lostItem->user_id === (int) Auth::id()
            || (int) $foundItem->user_id === (int) Auth::id()
        ) {
            return back()->withErrors([
                'claim' => 'Kamu tidak dapat mengajukan klaim pada laporan milik sendiri.',
            ])->withInput();
        }

        // Cegah klaim berulang untuk barang yang sama.
        $existingClaim = Claim::where('lost_item_id', $lostId)
            ->where('found_item_id', $foundId)
            ->where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'approved', 'completed'])
            ->exists();

        if ($existingClaim) {
            return back()->withErrors([
                'claim' => 'Kamu sudah memiliki klaim untuk pasangan barang ini.',
            ])->withInput();
        }

        Claim::create([
            'lost_item_id' => $lostItem->id,
            'found_item_id' => $foundItem->id,
            'user_id' => Auth::id(),
            'proof_description' => $request->proof_description,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('lost-items.matches', $lostItem->id)
            ->with('success', 'Pengajuan klaim berhasil dikirim dan menunggu verifikasi.');
    }
}
