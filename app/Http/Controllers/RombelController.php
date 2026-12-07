<?php

namespace App\Http\Controllers;

use App\Models\Rombel;
use App\Models\Murid;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\RombelStoreRequest;
use App\Http\Requests\RombelUpdateRequest;

class RombelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rombels = Rombel::latest()->paginate(5);
        return view('rombels.index', compact('rombels'))->with('i', (request()->input('page', 1) - 1) * 5);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('rombels.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RombelStoreRequest $request): RedirectResponse
    {
        Rombel::create($request->validated());

        return redirect()->route('rombels.index', $request->boolean('modal') ? ['modal' => 1] : [])
            ->with('success', 'Data Rombel berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Rombel $rombel)
    {
        return view('rombels.show', compact('rombel'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rombel $rombel)
    {
        return view('rombels.edit', compact('rombel'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RombelUpdateRequest $request, Rombel $rombel)
    {
        $rombel->update($request->validated());
        return redirect()->route('rombels.index', $request->boolean('modal') ? ['modal' => 1] : [])
            ->with('success', 'Data Rombel berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rombel $rombel)
    {
        if (Murid::where('rombel', $rombel->nama_rombel)->exists()) {
            return redirect()->route('rombels.index')
                ->with('error', 'Rombel tidak dapat dihapus karena masih digunakan oleh data murid.');
        }

        $rombel->delete();
        return redirect()->route('rombels.index')->with('success', 'Data Rombel berhasil dihapus.');
    }
}