<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Collaborator;
use Illuminate\Support\Facades\Storage;

class CollaboratorController extends Controller
{
    public function index()
    {
        $collaborators = Collaborator::latest()->paginate(15);
        return view('admin.collaborators.index', compact('collaborators'));
    }

    public function create()
    {
        return view('admin.collaborators.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar'    => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('collaborators', 'public');
        }

        Collaborator::create($data);

        return redirect()->route('admin.collaborators.index')->with('success', 'Collaborator berhasil ditambahkan.');
    }

    public function show(Collaborator $collaborator)
    {
        return view('admin.collaborators.show', compact('collaborator'));
    }

    public function edit(Collaborator $collaborator)
    {
        return view('admin.collaborators.edit', compact('collaborator'));
    }

    public function update(Request $request, Collaborator $collaborator)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar'    => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($collaborator->gambar && Storage::disk('public')->exists($collaborator->gambar)) {
                Storage::disk('public')->delete($collaborator->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('collaborators', 'public');
        }

        $collaborator->update($data);

        return redirect()->route('admin.collaborators.index')->with('success', 'Collaborator berhasil diupdate.');
    }

    public function destroy(Collaborator $collaborator)
    {
        if ($collaborator->gambar && Storage::disk('public')->exists($collaborator->gambar)) {
            Storage::disk('public')->delete($collaborator->gambar);
        }

        $collaborator->delete();

        return redirect()->route('admin.collaborators.index')->with('success', 'Collaborator dihapus.');
    }
}
