<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-center text-gray-800 leading-tight">Edit Project</h2>
    </x-slot>
    @if ($errors->any())
        <div class="mb-6 rounded-lg bg-red-100 border border-red-400 px-4 py-3 text-red-700">
            <div class="font-semibold mb-2">Project gagal diperbarui!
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
                <form action="{{ route('projects.update',$project->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="font-medium">Project Title</label>
                        <input type="text" name="title" value="{{ $project->title }}" class="w-full border rounded p-2 text-gray-500">
                    </div>
                    <div class="mb-4">
                        <label class="font-medium">Company</label>
                        <input type="text" name="company" value="{{ $project->company }}" class="w-full border rounded p-2 text-gray-500">
                    </div>
                    <div class="mb-4">
                        <label class="font-medium">Role</label>
                        <input type="text" name="role" value="{{ $project->role }}" class="w-full border rounded p-2 text-gray-500">
                    </div>
                    <div class="mb-4">
                        <label class="font-medium">Description</label>
                        <textarea name="description" class="w-full border rounded p-2 text-gray-500" rows="4">{{ $project->description }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="font-medium">Technologies</label>
                        <input type="text" name="technologies" value="{{ $project->technologies }}" class="w-full border rounded p-2 text-gray-500">
                    </div>
                    <div class="mb-4">
                        <label class="font-medium">Features</label>
                        <input type="text" name="features" value="{{ $project->features }}" class="w-full border rounded p-2 text-gray-500">
                    </div>
                    <div class="mb-4">
                        <label class="block mb-2 font-medium">Image 1</label>
                        @if($project->image)
                            <p class="mb-2 text-sm text-gray-600">
                                Current file:
                                <span class="font-medium text-gray-800">
                                    {{ basename($project->image) }}
                                </span>
                            </p>
                        @else
                            <p class="mb-2 text-sm text-gray-400">No image uploaded</p>
                        @endif
                        <input type="file" name="image" class="w-full border rounded-lg p-3">
                    </div>
                    <div class="mb-4">
                        <label class="block mb-2 font-medium">Image 2</label>
                        @if($project->image2)
                            <p class="mb-2 text-sm text-gray-600">
                                Current file:
                                <span class="font-medium text-gray-800">
                                    {{ basename($project->image2) }}
                                </span>
                            </p>
                        @else
                            <p class="mb-2 text-sm text-gray-400">No image uploaded</p>
                        @endif
                        <input type="file" name="image2" class="w-full border rounded-lg p-3">
                    <div class="mb-4">
                        <label class="font-medium">Link Github</label>
                        <input type="url" name="github" value="{{ $project->github }}" class="w-full border rounded p-2 text-gray-500">
                    </div>
                    <div class="mb-4">
                        <label>
                            <input type="checkbox" name="featured" value="1" {{ $project->featured ? 'checked' : '' }}> Featured Project
                        </label>
                    </div>
                    <div>
                        <button class="bg-blue-600 hover:bg-blue-800 text-white py-3 rounded-lg w-full">Update Project</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>