<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    /**
     * Menampilkan semua experience
     */
    public function index()
    {
        $experiences = Experience::latest('start_date')->paginate(9);

        return view('admin.experiences.index', compact('experiences'));
    }

    /**
     * Menampilkan form tambah experience
     */
    public function create()
    {
        return view('admin.experiences.create');
    }

    /**
     * Menyimpan experience baru
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'position' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'description' => 'nullable|string',
            'is_current' => 'nullable|boolean',
        ]);

        // Checkbox
        $data['is_current'] = $request->has('is_current') ? 1 : 0;

        // Kalau masih bekerja, end date dikosongkan
        if ($data['is_current']) {
            $data['end_date'] = null;
        }

        Experience::create($data);

        return redirect()
            ->route('experiences.index')
            ->with('success', 'Experience berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit
     */
    public function edit(Experience $experience)
    {
        return view('admin.experiences.edit', compact('experience'));
    }

    /**
     * Update experience
     */
    public function update(Request $request, Experience $experience)
    {
        $data = $request->validate([
            'position' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'description' => 'nullable|string',
            'is_current' => 'nullable|boolean',
        ]);

        // Checkbox
        $data['is_current'] = $request->has('is_current') ? 1 : 0;

        // Kalau masih bekerja, end date = null
        if ($data['is_current']) {
            $data['end_date'] = null;
        }

        $experience->update($data);

        return redirect()
            ->route('experiences.index')
            ->with('success', 'Experience berhasil diupdate.');
    }

    /**
     * Hapus experience
     */
    public function destroy(Experience $experience)
    {
        $experience->delete();

        return redirect()
            ->route('experiences.index')
            ->with('success', 'Experience berhasil dihapus.');
    }
}