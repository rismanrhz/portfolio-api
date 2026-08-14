<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
   public function index()
    {
        $projects = Project::latest()->paginate(9);

        return view('admin.projects.index', compact('projects'));
    }
    public function create()
    {
        return view('admin.projects.create');
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'role' => 'nullable|string|max:255',
            'description' => 'required|string',
            'technologies' => 'required|string',
            'features' => 'nullable|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image2' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'github' => 'nullable|url',
            'featured' => 'nullable|boolean',
        ]);
        // Checkbox
        $data['featured'] = $request->has('featured') ? 1 : 0;

        if ($request->hasFile('image')) {
            $filename = time().'_'.$request->image->getClientOriginalName();
            $request->image->move(
                public_path('uploads/projects'),
                $filename
            );
            $data['image'] = 'uploads/projects/'.$filename;
        }
        if ($request->hasFile('image2')) {
            $filename = time().'_'.$request->image2->getClientOriginalName();
            $request->image2->move(
                public_path('uploads/projects'),
                $filename
            );
            $data['image2'] = 'uploads/projects/'.$filename;
        }
        Project::create($data);
        return redirect()
            ->route('projects.index')
            ->with('success', 'Project berhasil ditambahkan');
    }


    public function show(string $id)
    {
        //
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'role' => 'nullable|string|max:255',
            'description' => 'required|string',
            'technologies' => 'required|string',
            'features' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image2' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'github' => 'nullable|url',
            'featured' => 'nullable|boolean',
        ]);

        // Checkbox
        $data['featured'] = $request->has('featured') ? 1 : 0;
        // image 1
        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($project->image && file_exists(public_path($project->image))) {
                unlink(public_path($project->image));
            }
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(
                public_path('uploads/projects'),
                $filename
            );
            $data['image'] = 'uploads/projects/' . $filename;
        }
        // image 2
        if ($request->hasFile('image2')) {
            // Hapus gambar lama
            if ($project->image2 && file_exists(public_path($project->image2))) {
                unlink(public_path($project->image2));
            }
            $file = $request->file('image2');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(
                public_path('uploads/projects'),
                $filename
            );
            $data['image2'] = 'uploads/projects/' . $filename;
        }
        // Update database
        $project->update($data);
        return redirect()
            ->route('projects.index')
            ->with('success', 'Project berhasil diupdate');
    }

    public function destroy(Project $project)
    {
        // Hapus gambar 
        if ($project->image && file_exists(public_path($project->image))) {
            unlink(public_path($project->image));
        }
        if ($project->image2 && file_exists(public_path($project->image2))) {
            unlink(public_path($project->image2));
        }
        $project->delete();
        return redirect()
        ->route('projects.index')
        ->with('success', 'Project berhasil dihapus');
    }
}
