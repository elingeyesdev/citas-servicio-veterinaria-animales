<?php

namespace App\Http\Controllers;

use App\Models\Mascotum;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\MascotumRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class MascotumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $mascota = Mascotum::paginate();

        return view('mascotum.index', compact('mascota'))
            ->with('i', ($request->input('page', 1) - 1) * $mascota->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $mascotum = new Mascotum();

        return view('mascotum.create', compact('mascotum'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MascotumRequest $request): RedirectResponse
    {
        Mascotum::create($request->validated());

        return Redirect::route('mascota.index')
            ->with('success', 'Mascotum created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $mascotum = Mascotum::find($id);

        return view('mascotum.show', compact('mascotum'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $mascotum = Mascotum::find($id);

        return view('mascotum.edit', compact('mascotum'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MascotumRequest $request, Mascotum $mascotum): RedirectResponse
    {
        $mascotum->update($request->validated());

        return Redirect::route('mascota.index')
            ->with('success', 'Mascotum updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        Mascotum::find($id)->delete();

        return Redirect::route('mascota.index')
            ->with('success', 'Mascotum deleted successfully');
    }
}
