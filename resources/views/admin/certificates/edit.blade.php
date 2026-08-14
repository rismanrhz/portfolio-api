<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-center text-gray-800 leading-tight">Edit Certificate</h2>
    </x-slot>
    @if ($errors->any())
        <div class="mb-6 rounded-lg bg-red-100 border border-red-400 px-4 py-3 text-red-700">
            <div class="font-semibold mb-2">Certificate gagal diperbarui!
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
    <div class="p-8">
        <div class="max-w-3sxl mx-auto">
            <div class="bg-white rounded-xl shadow p-8">
                <form action="{{ route('certificates.update',$certificate->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="font-medium">Title</label>
                        <input type="text" name="title" value="{{ $certificate->title }}" class="w-full border rounded p-2">
                    </div>
                    <div class="mb-4">
                        <label class="font-medium">Issuer</label>
                        <input type="text" name="issuer" value="{{ $certificate->issuer }}" class="w-full border rounded p-2">
                    </div>
                    <div class="mb-4">
                        <label class="font-medium">Year</label>
                        <input type="number" name="year" value="{{ $certificate->year }}" class="w-full border rounded p-2">
                    </div>
                    <div class="mb-4">
                        <label class="block mb-2 font-medium">Certificate Image</label>
                        @if($certificate->image)
                            <p class="mb-2 text-sm text-gray-600">
                                Current file:
                                <span class="font-medium text-gray-800">
                                    {{ basename($certificate->image) }}
                                </span>
                            </p>
                        @else
                            <p class="mb-2 text-sm text-gray-400">No image uploaded</p>
                        @endif
                        <input type="file" name="image" class="w-full border rounded-lg p-3">
                    </div>
                    <div class="mb-4">
                        <label class="font-medium">Link Certificate</label>
                        <input type="url" name="link" value="{{ $certificate->link }}" class="w-full border rounded p-2">
                    </div>
                    <button class="bg-blue-600 text-white px-5 py-2 rounded"> Update Certificate</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>