<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FrontendDosenController extends Controller
{
    public function formcari(): View
    {
        $dosen = collect();
        $keyword = '';

        return view('Dosen.pencari', compact('dosen', 'keyword'));
    }

    public function cari(Request $request): View
    {
        $keyword = $request->query('q', '');

        $dosen = Dosen::query()
            ->when($keyword, function ($query, $keyword) {
                $query->where('nik', 'like', "%{$keyword}%")
                    ->orWhere('namaDosen', 'like', "%{$keyword}%");
            })
            ->orderBy('nik', 'asc')
            ->get();

        return view('dosen.pencarian', compact('dosen', 'keyword'));
    }
}


