<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoomTypeStoreRequest;
use App\Http\Requests\RoomTypeUpdateRequest;
use App\Models\RoomType;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RoomTypeController extends Controller
{
    public function index(): View
    {
        $roomTypes = RoomType::latest()->get();

        return view('room-types.index', compact('roomTypes'));
    }

    public function create(): View
    {
        return view('room-types.create');
    }

    public function store(RoomTypeStoreRequest $request): RedirectResponse
    {
        RoomType::create($request->validated());

        return redirect()->route('room-types.index')->with('success', 'Room type created.');
    }

    public function show(RoomType $roomType): View
    {
        return view('room-types.show', compact('roomType'));
    }

    public function edit(RoomType $roomType): View
    {
        return view('room-types.edit', compact('roomType'));
    }

    public function update(RoomTypeUpdateRequest $request, RoomType $roomType): RedirectResponse
    {
        $roomType->update($request->validated());

        return redirect()->route('room-types.index')->with('success', 'Room type updated.');
    }

    public function destroy(RoomType $roomType): RedirectResponse
    {
        $roomType->delete();

        return redirect()->route('room-types.index')->with('success', 'Room type deleted.');
    }
}
