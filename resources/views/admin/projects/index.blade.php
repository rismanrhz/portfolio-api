<x-app-layout>
    <div class="p-8">
        <div class="max-w-8xl mx-auto">
            <div class="flex justify-between mb-3">
                <h1 class="text-xl font-medium">PROJECTS</h1>
                <a href="{{ route('projects.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">+ Add Project</a>
            </div>
            @if(session('success'))
                <div id="success-alert" class="mb-6 flex items-center justify-between rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-green-800 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-green-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold">Berhasil!</p>
                            <p class="text-sm text-green-700">{{ session('success') }}</p>
                        </div>
                    </div>
                    <button type="button" onclick="document.getElementById('success-alert').remove()" class="ml-4 text-green-500 hover:text-green-700">✕</button>
                </div>
            @endif
            <div class="bg-white rounded-xl shadow overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-blue-100">
                        <tr>
                            <th class="px-6 py-3 text-left whitespace-nowrap">Title</th>
                            <th class="px-6 py-3 text-left whitespace-nowrap">Company</th>
                            <th class="px-6 py-3 text-left whitespace-nowrap">Role</th>
                            <th class="px-6 py-3 text-left whitespace-nowrap">Description</th>
                            <th class="px-6 py-3 text-left whitespace-nowrap">Technologies</th>
                            <th class="px-6 py-3 text-left whitespace-nowrap">Features</th>
                            <th class="px-6 py-3 text-left whitespace-nowrap">Image 1</th>
                            <th class="px-6 py-3 text-left whitespace-nowrap">Image 2</th>
                            <th class="px-6 py-3 text-left whitespace-nowrap">Link Github</th>
                            <th class="px-6 py-3 text-left whitespace-nowrap">Featured</th>
                            <th class="px-6 py-3 text-left whitespace-nowrap">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($projects as $project)
                            <tr class="border-b">
                                <td class="px-6 py-2 text-left">{{ $project->title }}</td>
                                <td class="px-6 py-2 text-left">{{ $project->company }}</td>
                                <td class="px-6 py-2 text-left">{{ $project->role }}</td>
                                <td class="px-6 py-2 text-left">{{ $project->technologies }}</td>
                                <td class="px-6 py-2 text-left">{{ $project->description }}</td>
                                <td class="px-6 py-2 text-left">{{ $project->features }}</td>
                                <td class="px-6 py-2 text-left">
                                    @if($project->image)
                                        <button type="button" onclick="previewImage('{{ asset($project->image) }}')" class="bg-green-500 text-white px-3 py-1 rounded">Preview</button>
                                    @else
                                        <span>N/A</span>
                                    @endif
                                </td>
                                <td class="px-6 py-2 text-left">
                                    @if($project->image2)
                                        <button type="button" onclick="previewImage('{{ asset($project->image2) }}')" class="bg-green-500 text-white px-3 py-1 rounded">Preview</button>
                                    @else
                                        <span>N/A</span>
                                    @endif
                                </td>
                                <td class="px-6 py-2">
                                    @if($project->github)
                                        <a href="{{ $project->github }}" target="_blank" class="text-blue-600 hover:underline">View on Github</a>
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td class="px-6 py-2 text-left">
                                    @if($project->featured)
                                        <span class="text-green-600 font-semibold">Yes</span>
                                    @endif
                                </td>
                                <td class="px-6 py-2 text-left">
                                    <button
                                        type="button"
                                        onclick="toggleActionMenu(event, {{ $project->id }})"
                                        class="inline-flex items-center justify-center w-8 h-8
                                            bg-gray-100 hover:bg-gray-200
                                            text-gray-700 rounded-lg"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-caret-down">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M6 10l6 6l6 -6h-12" />
                                        </svg>
                                    </button>
                                    <!-- Dropdown -->
                                    <div
                                        id="action-menu-{{ $project->id }}"
                                        class="action-menu hidden fixed w-32 bg-white rounded-lg
                                            shadow-lg border border-gray-200 z-[9999]"
                                    >
                                        <!-- Edit -->
                                        <a
                                            href="{{ route('projects.edit', $project->id) }}"
                                            class="block w-full px-4 py-2 text-left text-sm
                                                text-gray-700 hover:bg-gray-100"
                                        >
                                            Edit
                                        </a>
                                        <!-- Delete -->
                                        <form
                                            action="{{ route('projects.destroy', $project->id) }}"
                                            method="POST"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="block w-full px-4 py-2 text-left text-sm
                                                    text-red-600 hover:bg-red-50"
                                                onclick="return confirm('Yakin ingin menghapus project ini?')"
                                            >
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{-- Pagination --}}
            <div class="mt-6">
                {{ $projects->links() }}
            </div>
        </div>
    </div>
    <!-- Image Preview Modal -->
    <div id="imageModal" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-50" onclick="closeImagePreview()">
        <div class="relative max-w-4xl max-h-[90vh] p-4" onclick="event.stopPropagation()">
            <button type="button" onclick="closeImagePreview()" class="absolute -top-2 -right-2 bg-white text-gray-700 w-8 h-8 rounded-full shadow text-xl">
                &times;
            </button>
            <img id="previewImage" src="" alt="Preview" class="max-w-full max-h-[80vh] object-contain rounded-lg shadow-lg">
        </div>
    </div>
    <script>
        function toggleActionMenu(event, id) {
            event.stopPropagation();
            const menu = document.getElementById('action-menu-' + id);
            const button = event.currentTarget;

            // Tutup semua dropdown lain
            document.querySelectorAll('.action-menu').forEach(item => {
                if (item !== menu) {
                    item.classList.add('hidden');
                }
            });

            // Kalau sedang terbuka, tutup
            if (!menu.classList.contains('hidden')) {
                menu.classList.add('hidden');
                return;
            }

            // Tampilkan dulu agar bisa dihitung ukurannya
            menu.classList.remove('hidden');
            const buttonRect = button.getBoundingClientRect();
            const menuWidth = menu.offsetWidth;
            const menuHeight = menu.offsetHeight;
            const spaceBelow = window.innerHeight - buttonRect.bottom;
            const spaceAbove = buttonRect.top;

            // Posisi horizontal
            let left = buttonRect.right - menuWidth;

            // Jangan sampai dropdown keluar layar kiri
            if (left < 10) {
                left = 10;
            }

            // Jangan sampai dropdown keluar layar kanan
            if (left + menuWidth > window.innerWidth - 10) {
                left = window.innerWidth - menuWidth - 10;
            }

            // TENTUKAN ARAH DROPDOWN
            if (spaceBelow >= menuHeight + 10) {

                // Ada ruang di bawah
                menu.style.top = (buttonRect.bottom + 8) + 'px';

            } else if (spaceAbove >= menuHeight + 10) {

                // Tidak cukup di bawah
                // → tampilkan ke atas
                menu.style.top = (buttonRect.top - menuHeight - 8) + 'px';

            } else {

                // Kalau dua-duanya tidak cukup,
                // pilih sisi yang lebih luas
                if (spaceBelow >= spaceAbove) {
                    menu.style.top = (buttonRect.bottom + 8) + 'px';
                } else {
                    menu.style.top = (buttonRect.top - menuHeight - 8) + 'px';
                }
            }
            menu.style.left = left + 'px';
        }

        // Klik di luar dropdown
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

        // Tutup dropdown ketika scroll
        window.addEventListener('scroll', function() {
            document.querySelectorAll('.action-menu').forEach(menu => {
                menu.classList.add('hidden');
            });
        }, true);

        // Success Alert
        setTimeout(() => {
            const alert = document.getElementById('success-alert');
                if (alert) {
                    alert.remove();
                }
        }, 3000);
        
        // modal preview image
        function previewImage(imageUrl) {
            const modal = document.getElementById('imageModal');
            const image = document.getElementById('previewImage');
            image.src = imageUrl;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeImagePreview() {
            const modal = document.getElementById('imageModal');
            const image = document.getElementById('previewImage');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            image.src = '';
        }
    </script>
</x-app-layout>