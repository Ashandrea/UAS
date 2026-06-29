<?php

namespace App\Http\Controllers;

use App\Models\Story;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class StoryController extends Controller
{
    public function index()
    {
        $stories = Story::latest()->paginate(12);

        return view('stories.index', compact('stories'));
    }

    public function create()
    {
        return view('stories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1000', 'max:' . date('Y')],
            'synopsis' => ['required', 'string', 'max:10000'],
        ]);

        $data['user_id'] = auth()->id();

        Story::create($data);

        return redirect()->route('stories.index')->with('success', 'Cerita berhasil ditambahkan.');
    }

    public function edit(Story $story)
    {
        return view('stories.edit', compact('story'));
    }

    public function update(Request $request, Story $story)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1000', 'max:' . date('Y')],
            'synopsis' => ['required', 'string', 'max:10000'],
        ]);

        $story->update($data);

        return redirect()->route('stories.index')->with('success', 'Cerita berhasil diperbarui.');
    }

    public function destroy(Story $story)
    {
        $story->delete();

        return redirect()->route('stories.index')->with('success', 'Cerita berhasil dihapus.');
    }

    public function exportPdf()
    {
        $stories = Story::latest()->get();

        $pdf = Pdf::loadView('pdf.stories', compact('stories'));

        return $pdf->download('arsip-cerita.pdf');
    }
}
