<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BranchController extends Controller
{
    /**
     * Get all available branches for dropdowns
     */
    public function getBranches()
    {
        $branches = [
            ['value' => 'pampanga', 'label' => 'Pampanga'],
            ['value' => 'sanrafael-baliuag', 'label' => 'San Rafael Baliuag'],
            ['value' => 'baguio', 'label' => 'Baguio'],
            ['value' => 'tagaytay', 'label' => 'Tagaytay'],
            ['value' => 'bataan', 'label' => 'Bataan'],
            ['value' => 'tarlac', 'label' => 'Tarlac'],
            ['value' => 'launion', 'label' => 'La Union'],
            ['value' => 'vigan', 'label' => 'Vigan'],
            ['value' => 'dagupan', 'label' => 'Dagupan'],
            ['value' => 'makati-mandaluyong', 'label' => 'Makati Mandaluyong'],
            ['value' => 'batangas', 'label' => 'Batangas'],
            ['value' => 'laoag', 'label' => 'Laoag'],
            ['value' => 'olongapo', 'label' => 'Olongapo'],
            ['value' => 'malolos', 'label' => 'Malolos'],
        ];

        return response()->json([
            'success' => true,
            'branches' => $branches
        ]);
    }
}
