<x-app-layout>

    <div class="p-8">

        <div class="max-w-7xl mx-auto">

            {{-- Header --}}
            <div class="flex justify-between mb-6">

                <h1 class="text-xl font-medium">
                    EXPERIENCES
                </h1>

                <a
                    href="{{ route('experiences.create') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg"
                >
                    + Add Experience
                </a>

            </div>


            {{-- Success Alert --}}
            @if(session('success'))

                <div
                    id="success-alert"
                    class="mb-6 flex items-center justify-between rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-green-800 shadow-sm"
                >

                    <div class="flex items-center gap-3">

                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-green-100">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5 text-green-600"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M5 13l4 4L19 7"
                                />
                            </svg>

                        </div>

                        <div>

                            <p class="font-semibold">
                                Berhasil!
                            </p>

                            <p class="text-sm text-green-700">
                                {{ session('success') }}
                            </p>

                        </div>

                    </div>

                    <button
                        type="button"
                        onclick="document.getElementById('success-alert').remove()"
                        class="ml-4 text-green-500 hover:text-green-700"
                    >
                        ✕
                    </button>

                </div>

            @endif


            {{-- Table --}}
            <div class="bg-white rounded-xl shadow overflow-x-auto">

                <table class="min-w-full">

                    <thead class="bg-blue-100">

                        <tr>

                            <th class="px-6 py-3 text-left whitespace-nowrap">
                                Position
                            </th>

                            <th class="px-6 py-3 text-left whitespace-nowrap">
                                Company
                            </th>

                            <th class="px-6 py-3 text-left whitespace-nowrap">
                                Location
                            </th>

                            <th class="px-6 py-3 text-left whitespace-nowrap">
                                Start Date
                            </th>

                            <th class="px-6 py-3 text-left whitespace-nowrap">
                                End Date
                            </th>

                            <th class="px-6 py-3 text-left whitespace-nowrap">
                                Status
                            </th>

                            <th class="px-6 py-3 text-left whitespace-nowrap">
                                Description
                            </th>

                            <th class="px-6 py-3 text-center whitespace-nowrap">
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($experiences as $experience)

                            <tr class="border-b hover:bg-gray-50">

                                <td class="px-6 py-3">
                                    {{ $experience->position }}
                                </td>

                                <td class="px-6 py-3">
                                    {{ $experience->company }}
                                </td>

                                <td class="px-6 py-3">
                                    {{ $experience->location ?? 'N/A' }}
                                </td>

                                <td class="px-6 py-3 whitespace-nowrap">
                                    {{ $experience->start_date->format('M Y') }}
                                </td>

                                <td class="px-6 py-3 whitespace-nowrap">

                                    @if($experience->is_current)

                                        Present

                                    @elseif($experience->end_date)

                                        {{ $experience->end_date->format('M Y') }}

                                    @else

                                        N/A

                                    @endif

                                </td>

                                <td class="px-6 py-3">

                                    @if($experience->is_current)

                                        <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                            Current
                                        </span>

                                    @else

                                        <span class="px-3 py-1 text-xs rounded-full bg-gray-100 text-gray-700">
                                            Completed
                                        </span>

                                    @endif

                                </td>

                                <td class="px-6 py-3 max-w-md">
                                    {{ $experience->description ?? 'N/A' }}
                                </td>


                                {{-- Action --}}
                                <td class="px-6 py-3 text-center">

                                    <div class="relative inline-block">

                                        <button
                                            type="button"
                                            onclick="toggleActionMenu(event, {{ $experience->id }})"
                                            class="inline-flex items-center justify-center w-10 h-10 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg"
                                        >
                                            ▼
                                        </button>


                                        <div
                                            id="action-menu-{{ $experience->id }}"
                                            class="action-menu hidden fixed w-32 bg-white rounded-lg shadow-lg border border-gray-200 z-[9999]"
                                        >

                                            <a
                                                href="{{ route('experiences.edit', $experience->id) }}"
                                                class="block w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-100"
                                            >
                                                Edit
                                            </a>


                                            <form
                                                action="{{ route('experiences.destroy', $experience->id) }}"
                                                method="POST"
                                            >

                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="block w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50"
                                                    onclick="return confirm('Yakin ingin menghapus experience ini?')"
                                                >
                                                    Delete
                                                </button>

                                            </form>

                                        </div>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="8"
                                    class="px-6 py-8 text-center text-gray-500"
                                >
                                    Belum ada experience.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- Pagination --}}
            <div class="mt-6">

                {{ $experiences->links() }}

            </div>

        </div>

    </div>


    {{-- Dropdown JavaScript --}}
    <script>

        function toggleActionMenu(event, id) {

            event.stopPropagation();

            const menu = document.getElementById('action-menu-' + id);
            const button = event.currentTarget;

            document.querySelectorAll('.action-menu').forEach(item => {

                if (item !== menu) {
                    item.classList.add('hidden');
                }

            });

            if (!menu.classList.contains('hidden')) {

                menu.classList.add('hidden');
                return;

            }

            menu.classList.remove('hidden');

            const buttonRect = button.getBoundingClientRect();

            const menuWidth = menu.offsetWidth;
            const menuHeight = menu.offsetHeight;

            const spaceBelow = window.innerHeight - buttonRect.bottom;
            const spaceAbove = buttonRect.top;

            let left = buttonRect.right - menuWidth;

            if (left < 10) {
                left = 10;
            }

            if (left + menuWidth > window.innerWidth - 10) {
                left = window.innerWidth - menuWidth - 10;
            }

            if (spaceBelow >= menuHeight + 10) {

                menu.style.top = (buttonRect.bottom + 8) + 'px';

            } else {

                menu.style.top = (buttonRect.top - menuHeight - 8) + 'px';

            }

            menu.style.left = left + 'px';

        }


        document.addEventListener('click', function(event) {

            if (
                !event.target.closest('.action-menu') &&
                !event.target.closest('button')
            ) {

                document.querySelectorAll('.action-menu').forEach(menu => {
                    menu.classList.add('hidden');
                });

            }

        });


        window.addEventListener('scroll', function() {

            document.querySelectorAll('.action-menu').forEach(menu => {
                menu.classList.add('hidden');
            });

        }, true);


        setTimeout(() => {

            const alert = document.getElementById('success-alert');

            if (alert) {
                alert.remove();
            }

        }, 3000);

    </script>

</x-app-layout>