<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Add Experience</h2>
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
            {{-- Validation Error --}}
            @if ($errors->any())
                <div
                    id="error-alert"
                    class="mb-6 flex items-start justify-between rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-red-800 shadow-sm"
                >
                    <div class="flex items-start gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-red-100">
                            <span class="text-red-600 font-bold">!</span>
                        </div>
                        <div>
                            <p class="font-semibold">
                                Experience gagal ditambahkan!
                            </p>
                            <ul class="mt-1 list-disc list-inside text-sm text-red-700">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <button
                        type="button"
                        onclick="document.getElementById('error-alert').remove()"
                        class="ml-4 text-red-500 hover:text-red-700"
                    >
                        ✕
                    </button>
                </div>
            @endif


            <div class="bg-white rounded-xl shadow p-8">

                <form
                    action="{{ route('experiences.store') }}"
                    method="POST"
                >

                    @csrf

                    {{-- Position --}}
                    <div class="mb-4">

                        <label class="block mb-2 font-medium">
                            Position
                        </label>

                        <input
                            type="text"
                            name="position"
                            value="{{ old('position') }}"
                            class="w-full border rounded-lg p-3"
                            placeholder="Frontend Developer"
                            required
                        >

                        @error('position')
                            <p class="mt-1 text-sm text-red-500">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Company --}}
                    <div class="mb-4">

                        <label class="block mb-2 font-medium">
                            Company
                        </label>

                        <input
                            type="text"
                            name="company"
                            value="{{ old('company') }}"
                            class="w-full border rounded-lg p-3"
                            placeholder="PT Example Indonesia"
                            required
                        >

                        @error('company')
                            <p class="mt-1 text-sm text-red-500">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- Start Date --}}
                    <div class="mb-4">

                        <label class="block mb-2 font-medium">
                            Start Date
                        </label>

                        <input
                            type="date"
                            name="start_date"
                            value="{{ old('start_date') }}"
                            class="w-full border rounded-lg p-3"
                            required
                        >

                        @error('start_date')
                            <p class="mt-1 text-sm text-red-500">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- End Date --}}
                    <div class="mb-4">

                        <label class="block mb-2 font-medium">
                            End Date
                        </label>

                        <input
                            type="date"
                            name="end_date"
                            id="end_date"
                            value="{{ old('end_date') }}"
                            class="w-full border rounded-lg p-3"
                        >

                        @error('end_date')
                            <p class="mt-1 text-sm text-red-500">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Currently Working --}}
                    <div class="mb-5">

                        <label class="inline-flex items-center gap-2 cursor-pointer">

                            <input
                                type="checkbox"
                                name="is_current"
                                value="1"
                                id="is_current"
                                {{ old('is_current') ? 'checked' : '' }}
                                class="rounded border-gray-300"
                            >

                            <span class="font-medium">
                                I currently work here
                            </span>

                        </label>

                    </div>


                    {{-- Description --}}
                    <div class="mb-5">

                        <label class="block mb-2 font-medium">
                            Description
                        </label>

                        <textarea
                            name="description"
                            rows="6"
                            class="w-full border rounded-lg p-3"
                            placeholder="Describe your responsibilities, projects, achievements, etc."
                        >{{ old('description') }}</textarea>

                        @error('description')
                            <p class="mt-1 text-sm text-red-500">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Submit --}}
                    <div>

                        <button
                            type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white rounded-lg w-full py-3"
                        >
                            Save Experience
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>


    {{-- Disable End Date if currently working --}}
    <script>

        const currentCheckbox = document.getElementById('is_current');
        const endDate = document.getElementById('end_date');

        function toggleEndDate() {

            if (currentCheckbox.checked) {

                endDate.value = '';
                endDate.disabled = true;

                endDate.classList.add(
                    'bg-gray-100',
                    'cursor-not-allowed'
                );

            } else {

                endDate.disabled = false;

                endDate.classList.remove(
                    'bg-gray-100',
                    'cursor-not-allowed'
                );

            }

        }

        currentCheckbox.addEventListener('change', toggleEndDate);

        toggleEndDate();

    </script>

</x-app-layout>