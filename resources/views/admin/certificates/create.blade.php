<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-center text-gray-800 leading-tight">Add Certificate</h2>
    </x-slot>
    @if ($errors->any())
        <div class="mb-6 rounded-lg bg-red-100 border border-red-400 px-4 py-3 text-red-700">
            <div class="font-semibold mb-2">Certificate gagal ditambahkan!
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
    <div class="p-8">
        <div class="max-w-3xl mx-auto">
            <div class="bg-white rounded-xl shadow p-8">
                <form action="{{ route('certificates.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <input type="text" name="title" class="w-full border rounded-lg p-3" placeholder="Certificate Title" required>
                    </div>
                    <div class="mb-4">
                        <input type="text" name="issuer" class="w-full border rounded-lg p-3" placeholder="Issuer" required>
                    </div>
                    <div class="mb-4">
                        <input type="number" name="year" class="w-full border rounded-lg p-3" placeholder="Year" required>
                    </div>
                    <div class="mb-4">
                        <input type="url" name="link" value="{{ old('link') }}" class="w-full border rounded-lg p-3" placeholder="Certificate Link">
                        @error('link')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block mb-2 font-medium">Certificate Image</label>
                        <input type="file" name="image" class="w-full border rounded-lg p-3" required>
                    </div>
                    <div>
                        <button class="bg-blue-600 text-white rounded-lg w-full py-3 hover:bg-blue-800">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>