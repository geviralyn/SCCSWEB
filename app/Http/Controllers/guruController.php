<?php

namespace App\Http\Controllers;

use App\Models\siswa;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class guruController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gurus = Siswa::all(); // Ambil semua data siswa
        return view('guru.index', compact('gurus')); // Kirim data ke view
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'pelapor' => 'required|string:max:255',
            'terlapor' => 'required|string:max:255',
            'kelas' => 'required|string:max:255',
            'laporan' => 'required|string:max:255',
            'foto' => 'required|image|mimes:png,jpg,jpeg',
        ]);

    // Menyimpan foto dan mendapatkan path yang benar
    if ($request->hasFile('foto')) {
        $foto = $request->file('foto');
        $fotoName = $foto->hashName(); // Ambil nama file
        $foto->storeAs('foto', $fotoName, 'public'); // Simpan di folder 'image'

        // Simpan data siswa ke database
        Siswa::create([
            'pelapor' => $request->pelapor,
            'terlapor' => $request->terlapor,
            'kelas' => $request->kelas,
            'laporan' => $request->laporan,
            'foto' => $fotoName, // Simpan hanya nama file
            'status' => 'sedang dalam tinjuan',
        ]);
    }



        return redirect()->route('guru.index')->with('Mantap', 'Laporan sudah diterima guru');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $gurus = Siswa::findOrFail($id);
    
        return view('guru.edit', compact('gurus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $gurus = Siswa::findOrFail($id);

        $request->validate([
            'status'=>'required',
        ]);
        
        $gurus->update([
            'status'=>$request->status,
        ]);

        return redirect('/guru')->with('Pesan', 'Berhasil');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
