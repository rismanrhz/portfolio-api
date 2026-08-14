<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-center text-gray-800 leading-tight">Add Project</h2>
    </x-slot>
    @if ($errors->any())
        <div class="mb-6 rounded-lg bg-red-100 border border-red-400 px-4 py-3 text-red-700">
            <div class="font-semibold mb-2">Project gagal ditambahkan!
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
                <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <input type="text" name="title" class="w-full border rounded-lg p-3" placeholder="Project Title" required>
                    </div>
                    <div class="mb-4">
                        <input type="text"name="company" class="w-full border rounded-lg p-3" placeholder="Company" required>
                    </div>
                    <div class="mb-4">
                        <input type="text" name="role" class="w-full border rounded-lg p-3" placeholder="Role" required>
                    </div>
                    <div class="mb-4">
                        <textarea name="description" rows="4" class="w-full border rounded-lg p-3" placeholder="Description" required></textarea>
                    </div>
                    <div class="mb-4">
                        <input type="text" name="technologies" placeholder="Technologies" class="w-full border rounded-lg p-3" required>
                    </div>
                    <div class="mb-4">
                        <input type="text" name="features" placeholder="Features" class="w-full border rounded-lg p-3" required>
                    </div>
                    <div class="mb-4">
                        <label class="block mb-2 font-medium">Image 1</label>
                        <input type="file" name="image" class="w-full border rounded-lg p-3" required>
                    </div>
                    <div class="mb-4">
                        <label class="block mb-2 font-medium">Image 2</label>
                        <input type="file" name="image2" class="w-full border rounded-lg p-3">
                    </div>
                    <div class="mb-4">
                        <input type="url" name="github" class="w-full border rounded-lg p-3" placeholder="Github Link">
                    </div>
                    <div class="mb-4">
                        <label>
                            <input type="checkbox" name="featured" value="1"> Featured Project
                        </label>
                    </div>
                    <div>
                        <button class="bg-blue-600 text-white rounded-lg w-full py-3 hover:bg-blue-800">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>