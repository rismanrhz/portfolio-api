<x-app-layout>

    <x-slot name="header">

        <h2 class="font-semibold text-xl text-gray-800">
            Edit Experience
        </h2>

    </x-slot>


    <div class="p-8">

        <div class="max-w-3xl mx-auto">


            {{-- Validation Error --}}
            @if ($errors->any())

                <div
                    id="error-alert"
                    class="mb-6 flex items-start justify-between rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-red-800 shadow-sm"
                >

                    <div>

                        <p class="font-semibold">
                            Experience gagal diupdate!
                        </p>

                        <ul class="mt-1 list-disc list-inside text-sm text-red-700">

                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach

                        </ul>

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
                    action="{{ route('experiences.update', $experience->id) }}"
                    method="POST"
                >

                    @csrf
                    @method('PUT')


                    {{-- Position --}}
                    <div class="mb-4">

                        <label class="block mb-2 font-medium">
                            Position
                        </label>

                        <input
                            type="text"
                            name="position"
                            value="{{ old('position', $experience->position) }}"
                            class="w-full border rounded-lg p-3"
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
                            value="{{ old('company', $experience->company) }}"
                            class="w-full border rounded-lg p-3"
                            required
                        >

                        @error('company')
                            <p class="mt-1 text-sm text-red-500">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Location --}}
                    <div class="mb-4">

                        <label class="block mb-2 font-medium">
                            Location
                        </label>

                        <input
                            type="text"
                            name="location"
                            value="{{ old('location', $experience->location) }}"
                            class="w-full border rounded-lg p-3"
                        >

                    </div>


                    {{-- Start Date --}}
                    <div class="mb-4">

                        <label class="block mb-2 font-medium">
                            Start Date
                        </label>

                        <input
                            type="date"
                            name="start_date"
                            value="{{ old('start_date', $experience->start_date->format('Y-m-d')) }}"
                            class="w-full border rounded-lg p-3"
                            required
                        >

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
                            value="{{ old('end_date', $experience->end_date?->format('Y-m-d')) }}"
                            class="w-full border rounded-lg p-3"
                        >

                    </div>


                    {{-- Current --}}
                    <div class="mb-5">

                        <label class="inline-flex items-center gap-2 cursor-pointer">

                            <input
                                type="checkbox"
                                name="is_current"
                                value="1"
                                id="is_current"
                                {{ old('is_current', $experience->is_current) ? 'checked' : '' }}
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
                        >{{ old('description', $experience->description) }}</textarea>

                    </div>


                    {{-- Button --}}
                    <button
                        type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg w-full"
                    >
                        Update Experience
                    </button>

                </form>

            </div>

        </div>

    </div>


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