<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = Certificate::latest()->paginate(9);

        return view('admin.certificates.index', compact('certificates'));
    }

    public function create()
    {
        return view('admin.certificates.create');
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'issuer' => 'required|string|max:255',
            'year' => 'required|integer|digits:4|between:1901,2155',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'link' => 'nullable|url|max:255',
        ]);

        if ($request->hasFile('image')) {
            $filename = time().'_'.$request->image->getClientOriginalName();
            $request->image->move(
                public_path('uploads/certificates'),
                $filename
            );
            $data['image'] = 'uploads/certificates/'.$filename;
        }
        Certificate::create($data);
        return redirect()
            ->route('certificates.index')
            ->with('success', 'Certificate berhasil ditambahkan');
    }

    public function edit(Certificate $certificate)
    {
        return view('admin.certificates.edit', compact('certificate'));
    }

    public function update(Request $request, Certificate $certificate)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'issuer' => 'required|string|max:255',
            'year' => 'required|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'link' => 'nullable|url|max:255',
        ]);
        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($certificate->image && file_exists(public_path($certificate->image))) {
                unlink(public_path($certificate->image));
            }
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(
                public_path('uploads/certificates'),
                $filename
            );
            $data['image'] = 'uploads/certificates/' . $filename;
        }
        $certificate->update($data);
        return redirect()
            ->route('certificates.index')
            ->with('success', 'Certificate berhasil diupdate');
    }
    public function destroy(Certificate $certificate)
    {
        // Hapus gambar lama
        if ($certificate->image && file_exists(public_path($certificate->image))) {
            unlink(public_path($certificate->image));
        }
        $certificate->delete();
        return redirect()
            ->route('certificates.index')
            ->with('success', 'Certificate berhasil dihapus');
    }
}