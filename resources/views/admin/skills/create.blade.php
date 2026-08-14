<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-center text-gray-800 leading-tight">Add Skill</h2>
    </x-slot>
    @if ($errors->any())
        <div class="mb-6 rounded-lg bg-red-100 border border-red-400 px-4 py-3 text-red-700">
            <div class="font-semibold mb-2">Skill gagal ditambahkan!</div>
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
        </div>
    @endif
    <div class="p-8">
        <div class="max-w-3xl mx-auto">
            <div class="bg-white rounded-xl shadow p-8">
                <form action="{{ route('skills.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <input type="text" name="name" class="w-full border rounded-lg p-3" placeholder="Skill Name" required>
                    </div>
                    <div class="mb-5">
                        <label class="block mb-2 font-medium">Category</label>
                        <select name="category" class="w-full border rounded-lg p-3" required>
                            <option value="Frontend">Frontend</option>
                            <option value="Backend">Backend</option>
                            <option value="Database">Database</option>
                            <option value="Tools">Tools</option>
                        </select>
                    </div>
                    <div class="mb-5">
                        <label class="block mb-2 font-medium">Icon</label>
                        <input type="file" name="icon" class="w-full border rounded-lg p-3" required>
                    </div>
                    <div>
                        <button class="bg-blue-600 text-white rounded-lg w-full py-3 hover:bg-blue-800">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>