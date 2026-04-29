<?php

namespace App\Http\Controllers;

use App\Models\Citum;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\CitumRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class CitumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $cita = Citum::paginate();

        return view('citum.index', compact('cita'))
            ->with('i', ($request->input('page', 1) - 1) * $cita->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $citum = new Citum();

        return view('citum.create', compact('citum'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CitumRequest $request): RedirectResponse
    {
        Citum::create($request->validated());

        return Redirect::route('cita.index')
            ->with('success', 'Citum created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $citum = Citum::find($id);

        return view('citum.show', compact('citum'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $citum = Citum::find($id);

        return view('citum.edit', compact('citum'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CitumRequest $request, Citum $citum): RedirectResponse
    {
        $citum->update($request->validated());

        return Redirect::route('cita.index')
            ->with('success', 'Citum updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        Citum::find($id)->delete();

        return Redirect::route('cita.index')
            ->with('success', 'Citum deleted successfully');
    }
}
