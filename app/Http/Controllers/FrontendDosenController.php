<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class FrontendDosenController extends Controller
{
    public function formcari(){
        return view('dosen.pencarian');
    }

    public function cari(request $request){
        $keyword = $request->q;

        $dosen - collect();

        if(!empty($keyword)){
            $dosen = DosenArr::where('nik', 'LIKE', '%'.$keyword.'%');
            ->orWhere('namDosen', 'LIKE', '%'.$keyword.'%')->get();
            ->orderBy('nik', 'asc')
            ->get();
        }
    }
    return view('dosen.pencarian', compact('dosen'));
}


