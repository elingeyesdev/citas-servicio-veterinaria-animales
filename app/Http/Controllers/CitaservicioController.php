<?php

namespace App\Http\Controllers;

use App\Models\Citaservicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\CitaservicioRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class CitaservicioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $citaservicios = Citaservicio::paginate();

        return view('citaservicio.index', compact('citaservicios'))
            ->with('i', ($request->input('page', 1) - 1) * $citaservicios->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $citaservicio = new Citaservicio();

        return view('citaservicio.create', compact('citaservicio'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CitaservicioRequest $request): RedirectResponse
    {
        Citaservicio::create($request->validated());

        return Redirect::route('citaservicios.index')
            ->with('success', 'Citaservicio created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $citaservicio = Citaservicio::find($id);

        return view('citaservicio.show', compact('citaservicio'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $citaservicio = Citaservicio::find($id);

        return view('citaservicio.edit', compact('citaservicio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CitaservicioRequest $request, Citaservicio $citaservicio): RedirectResponse
    {
        $citaservicio->update($request->validated());

        return Redirect::route('citaservicios.index')
            ->with('success', 'Citaservicio updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        Citaservicio::find($id)->delete();

        return Redirect::route('citaservicios.index')
            ->with('success', 'Citaservicio deleted successfully');
    }
}
