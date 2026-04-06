<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MotorController extends Controller
{
    public function index(): View
    {
        $motors = Motor::latest()->paginate(12);

        return view('motors.index', compact('motors'));
    }

    public function create(): View
    {
        return view('motors.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:motors,code'],
            'brand' => ['required', 'string', 'max:100'],
            'model_name' => ['required', 'string', 'max:100'],
            'plate_number' => ['required', 'string', 'max:30', 'unique:motors,plate_number'],
            'color' => ['nullable', 'string', 'max:50'],
            'year' => ['nullable', 'integer', 'between:1990,2100'],
            'transmission' => ['required', 'in:matic,manual'],
            'engine_cc' => ['nullable', 'integer', 'min:50', 'max:2000'],
            'daily_rate' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:available,booked,service'],
            'description' => ['nullable', 'string'],
        ]);

        Motor::create($validated);

        return redirect()->route('motors.index')->with('success', 'Motor berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Motor $motor): View
    {
        return view('motors.show', compact('motor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Motor $motor): View
    {
        return view('motors.edit', compact('motor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Motor $motor): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:motors,code,' . $motor->id],
            'brand' => ['required', 'string', 'max:100'],
            'model_name' => ['required', 'string', 'max:100'],
            'plate_number' => ['required', 'string', 'max:30', 'unique:motors,plate_number,' . $motor->id],
            'color' => ['nullable', 'string', 'max:50'],
            'year' => ['nullable', 'integer', 'between:1990,2100'],
            'transmission' => ['required', 'in:matic,manual'],
            'engine_cc' => ['nullable', 'integer', 'min:50', 'max:2000'],
            'daily_rate' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:available,booked,service'],
            'description' => ['nullable', 'string'],
        ]);

        $motor->update($validated);

        return redirect()->route('motors.index')->with('success', 'Motor berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Motor $motor): RedirectResponse
    {
        $motor->delete();

        return redirect()->route('motors.index')->with('success', 'Motor berhasil dihapus.');
    }
}
