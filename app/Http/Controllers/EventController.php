<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('category')->latest()->get();
        return view('events.index', compact('events'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('events.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'event_date'  => 'required|date',
            'quota'       => 'required|integer|min:1',
            'description' => 'required|string',
            'poster'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')
                ->store('posters', 'public');
        }

        Event::create($validated);
        return redirect()->route('events.index')
            ->with('success', 'Acara berhasil ditambahkan!');
    }

    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }

    public function publicShow(Event $event)
    {
        return view('events.public-show', compact('event'));
    }

    public function edit(Event $event)
    {
        $categories = Category::all();
        return view('events.edit', compact('event', 'categories'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'event_date'  => 'required|date',
            'quota'       => 'required|integer|min:1',
            'description' => 'required|string',
            'poster'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')
                ->store('posters', 'public');
        }

        $event->update($validated);
        return redirect()->route('events.index')
            ->with('success', 'Acara berhasil diperbarui!');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('events.index')
            ->with('success', 'Acara berhasil dihapus!');
    }
}