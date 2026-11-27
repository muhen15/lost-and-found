<?php

namespace App\Http\Controllers;

use App\Models\LostItem;
use App\Models\FoundItem;

class MatchController extends Controller
{
    public function show($id)
    {
        // Ambil barang yang hilang
        $lostItem = LostItem::with('category')->findOrFail($id);

        // Ambil semua barang ditemukan
        $foundItems = FoundItem::with('category')
            ->latest()
            ->get();

        $matches = [];

        foreach ($foundItems as $foundItem) {

            $score = 0;

            // 1. Cocokkan kategori
            if (
                $lostItem->category_id &&
                $foundItem->category_id &&
                $lostItem->category_id == $foundItem->category_id
            ) {
                $score += 40;
            }

            // 2. Cocokkan warna
            if (
                !empty($lostItem->color) &&
                !empty($foundItem->color) &&
                strtolower(trim($lostItem->color)) ==
                strtolower(trim($foundItem->color))
            ) {
                $score += 30;
            }

            // 3. Cocokkan nama barang
            if (
                !empty($lostItem->item_name) &&
                !empty($foundItem->item_name)
            ) {

                $lostName = strtolower($lostItem->item_name);
                $foundName = strtolower($foundItem->item_name);

                if (
                    str_contains($foundName, $lostName) ||
                    str_contains($lostName, $foundName)
                ) {
                    $score += 30;
                }
            }

            // Masukkan hanya yang mempunyai nilai kecocokan
            if ($score > 0) {
                $matches[] = [
                    'item' => $foundItem,
                    'score' => $score,
                ];
            }
        }

        // Urutkan dari skor tertinggi
        usort($matches, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        return view('matches.show', compact(
            'lostItem',
            'matches'
        ));
    }
}