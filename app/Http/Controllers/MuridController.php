<?php

namespace App\Http\Controllers;

use App\Models\Murid;
use App\Models\Rombel;
use App\Models\Rayon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Http\Requests\MuridStoreRequest;
use App\Http\Requests\MuridUpdateRequest;
use Illuminate\Http\RedirectResponse;

class MuridController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index():View
    {
        $murids = Murid::latest()->paginate();
        $rombels = Rombel::orderBy('nama_rombel')->get();
        $rayons = Rayon::orderBy('nama_rayon')->get();
        return view('murids.index', compact('murids', 'rombels', 'rayons'))->with('i', (request()->input('page', 1) - 1) * 5);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create():View
    {
        $rombels = Rombel::orderBy('nama_rombel')->get();
        $rayons = Rayon::orderBy('nama_rayon')->get();
        return view('murids.create', compact('rombels', 'rayons'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MuridStoreRequest $request)
    {
        Murid::create($request->validated());
        return redirect()->route('murids.index')
            ->with('success', 'Data Murid sudah ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(murid $murid):View
    {
        return view('murids.show', compact('murid'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(murid $murid):View
    {
        $rombels = Rombel::orderBy('nama_rombel')->get();
        $rayons = Rayon::orderBy('nama_rayon')->get();
        return view('murids.edit', compact('murid', 'rombels','rayons'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MuridUpdateRequest $request, murid $murid):RedirectResponse
    {
        $murid->update($request->validated());
        return redirect()->route('murids.index')
            ->with('success', 'Data Murid sudah diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(murid $murid):RedirectResponse
    {
        $murid->delete();
        return redirect()->route('murids.index')
        ->with('success', 'Data Murid sudah dihapus.');
    }
}