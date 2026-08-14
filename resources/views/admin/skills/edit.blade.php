<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-center text-gray-800 leading-tight">Edit Skill</h2>
    </x-slot>
    @if ($errors->any())
        <div class="mb-6 rounded-lg bg-red-100 border border-red-400 px-4 py-3 text-red-700">
            <div class="font-semibold mb-2">Skill gagal diperbarui!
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
                <form action="{{ route('skills.update',$skill->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="font-medium">Name</label>
                        <input type="text" name="name" value="{{ $skill->name }}" class="w-full border rounded p-2">
                    </div>
                    <div class="mb-4">
                        <label class="font-medium">Category</label>
                        <select name="category" class="w-full border rounded-lg p-3">
                            <option value="Frontend" {{ $skill->category === 'Frontend' ? 'selected' : '' }}>Frontend</option>
                            <option value="Backend" {{ $skill->category === 'Backend' ? 'selected' : '' }}>Backend</option>
                            <option value="Database" {{ $skill->category === 'Database' ? 'selected' : '' }}>Database</option>
                            <option value="Tools" {{ $skill->category === 'Tools' ? 'selected' : '' }}>Tools</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block mb-2 font-medium">Icon Skill</label>
                        @if($skill->icon)
                            <p class="mb-2 text-sm text-gray-600">
                                Current file:
                                <span class="font-medium text-gray-800">
                                    {{ basename($skill->icon) }}
                                </span>
                            </p>
                        @else
                            <p class="mb-2 text-sm text-gray-400">No image uploaded</p>
                        @endif
                        <input type="file" name="icon" class="w-full border rounded-lg p-3">
                    </div>
                    <div>
                        <button class="bg-blue-600 text-white rounded-lg w-full py-3 hover:bg-blue-800">Update</button>
                    </div>
                </form>
            </div>
        </div> 
    </div>
</x-app-layout>