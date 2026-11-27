<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class FrontendDosenController extends Controller
{
    public function cari(Request $request) 
    {
        $keyword = $request->input('q');
            
        $dosen = Dosen::query()
        ->where('nim','like', '%'.keyword.'%')
        ->orWhere('namaDosen', 'like', '%'.keyword.'%')->get();
            
            
        return view('dosen.cari', compact('keyword', 'dosen'));
    }
    public function aksicari($nik){
        $dosen = Dosen::where('nik', $nik) ->get();

        return view('dosen.aksicari', compact(dosen));
    }
}


