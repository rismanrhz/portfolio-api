<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index()
    {
        $skills = Skill::latest()->paginate(9);

        return view('admin.skills.index', compact('skills'));
    }

   public function create()
    {
        return view('admin.skills.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'icon' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        if ($request->hasFile('icon')) {
            $filename = time().'_'.$request->icon->getClientOriginalName();
            $request->icon->move(
                public_path('uploads/skills'),
                $filename
            );
            $data['icon'] = 'uploads/skills/'.$filename;
        }
        Skill::create($data);
        return redirect()
            ->route('skills.index')
            ->with('success', 'Skill berhasil ditambahkan');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Skill $skill)
    {
        return view('admin.skills.edit', compact('skill'));
    }

    public function update(Request $request, Skill $skill)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'icon' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        if ($request->hasFile('icon')) {
            // Hapus gambar lama
            if ($skill->icon && file_exists(public_path($skill->icon))) {
                unlink(public_path($skill->icon));
            }
            $file = $request->file('icon');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(
                public_path('uploads/skills'),
                $filename
            );
            $data['icon'] = 'uploads/skills/'.$filename;
        }
        // Update database skill
        $skill->update($data);
        return redirect()
            ->route('skills.index')
            ->with('success', 'Skill berhasil diperbarui');
    }

    public function destroy(Skill $skill)
    {
        // Hapus gambar
        if ($skill->icon && file_exists(public_path($skill->icon))) {
            unlink(public_path($skill->icon));
        }
        $skill->delete();
        return redirect()
            ->route('skills.index')
            ->with('success', 'Skill berhasil dihapus');
    }
}
