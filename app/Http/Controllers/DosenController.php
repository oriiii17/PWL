<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Dosen::all();
        return view('dosen.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('dosen.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|string|digits:7|unique:dosens,nik',
            'namaDosen' => 'required|string|max:35',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'nik.required' => 'NIK wajib diisi',
            'nik.digits' => 'NIK wajib 7 digit',
            'nik.unique' => 'NIK sudah terdaftar',
            'namaDosen.required' => 'Nama dosen wajib diisi',
            'foto.image' => 'File harus berupa gambar',
            'foto.mimes' => 'Format foto harus jpg, jpeg, atau png',
            'foto.max' => 'Ukuran foto maksimal 2MB',
        ]);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFile = time() . '-' . $file->getClientOriginalName();
            // Perintah untuk meyimpan file foto ke direktori/folder
            $file->move(public_path('foto_dosen'), $namaFile);
            $validated['foto'] = $namaFile;
        }

        //Dosen::create($request->a;;())
        Dosen::create([
            'nik' => $request->nik,
            'namaDosen' => $request->namaDosen,
            'foto' => $namaFile
        ]);

        return redirect()->route('dosen.index')->with('success', 'Data berhasil disimpan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Dosen $dosen)
    {
        return redirect()->route('dosen.edit', $dosen);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dosen $dosen)
    {
        return view('Dosen.edit', compact('dosen'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dosen $dosen)
    {
        $validated = $request->validate([
            'nik' => 'required|string|digits:7|unique:dosens,nik,' . $dosen->nik . ',nik',
            'namaDosen' => 'required|string|max:35',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'nik.required' => 'NIK wajib diisi',
            'nik.digits' => 'NIK wajib 7 digit',
            'nik.unique' => 'NIK sudah terdaftar',
            'namaDosen.required' => 'Nama dosen wajib diisi',
            'foto.image' => 'File harus berupa gambar',
            'foto.mimes' => 'Format foto harus jpg, jpeg, atau png',
            'foto.max' => 'Ukuran foto maksimal 2MB',
        ]);

        if ($request->hasFile('foto')) {
            if ($dosen->foto && file_exists(public_path('foto_dosen/' . $dosen->foto))) {
                unlink(public_path('foto_dosen/' . $dosen->foto));
            }
            $file = $request->file('foto');
            $namaFile = time() . '-' . $file->getClientOriginalName();
            $file->move(public_path('foto_dosen'), $namaFile);
            $validated['foto'] = $namaFile;
        }

        $dosen->update($validated);

        return redirect()->route('dosen.index')->with('success', 'Data berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dosen $dosen)
    {
        //
    }
}
