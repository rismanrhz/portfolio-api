<x-app-layout>
    <div class="max-w-7xl mx-auto py-8">
        <h1 class="mb-8 text-4xl font-bold text-gray-800">Dashboard</h1>
        <p class="mb-8 text-gray-500">Selamat datang di <strong>Portfolio CMS</strong>. Berikut ringkasan data website Anda.</p>
        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            <!-- Projects -->
            <div class="rounded-2xl bg-gradient-to-r from-blue-500 to-blue-600 p-6 text-white shadow-lg transition hover:scale-105">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm uppercase tracking-widest opacity-80">Projects</p>
                        <h2 class="mt-3 text-5xl font-bold">{{ $totalProjects }}</h2>
                        <p class="mt-2 text-sm opacity-80">Total Project</p>
                    </div>
                    <div class="text-6xl opacity-30">📁</div>
                </div>
            </div>
            <!-- Skills -->
            <div class="rounded-2xl bg-gradient-to-r from-emerald-500 to-green-600 p-6 text-white shadow-lg transition hover:scale-105">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm uppercase tracking-widest opacity-80">Skills</p>
                        <h2 class="mt-3 text-5xl font-bold">{{ $totalSkills }}</h2>
                        <p class="mt-2 text-sm opacity-80">Total Skills</p>
                    </div>
                    <div class="text-6xl opacity-30">🛠</div>
                </div>
            </div>
            <!-- Certificates -->
            <div class="rounded-2xl bg-gradient-to-r from-amber-500 to-orange-500 p-6 text-white shadow-lg transition hover:scale-105">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm uppercase tracking-widest opacity-80">Certificates</p>
                        <h2 class="mt-3 text-5xl font-bold">{{ $totalCertificates }}</h2>
                        <p class="mt-2 text-sm opacity-80">Total Certificates</p>
                    </div>
                    <div class="text-6xl opacity-30">🏆</div>
                </div>
            </div>
        </div>
        <!-- Latest Data -->
        <div class="mt-10 grid gap-6 lg:grid-cols-3">
            <!-- Latest Projects -->
            <div class="rounded-2xl bg-white p-6 shadow">
                <h3 class="mb-4 border-b pb-2 text-xl font-semibold text-gray-700">📁 Latest Projects</h3>
                <ul class="space-y-3">
                    @forelse($latestProjects as $project)
                        <li class="rounded-lg bg-gray-50 p-3">
                            <p class="font-semibold">{{ $project->title }}</p>
                            <p class="text-sm text-gray-500">{{ $project->company }}</p>
                        </li>
                    @empty
                        <li class="text-gray-400">Belum ada data.</li>
                    @endforelse
                </ul>
            </div>
            <!-- Latest Skills -->
            <div class="rounded-2xl bg-white p-6 shadow">
                <h3 class="mb-4 border-b pb-2 text-xl font-semibold text-gray-700">🛠 Latest Skills</h3>
                <ul class="space-y-3">
                    @forelse($latestSkills as $skill)
                        <li class="rounded-lg bg-gray-50 p-3">
                            <p class="font-semibold">{{ $skill->name }}</p>
                            <p class="text-sm text-gray-500">{{ $skill->category }}</p>
                        </li>
                    @empty
                        <li class="text-gray-400">Belum ada data.</li>
                    @endforelse
                </ul>
            </div>
            <!-- Latest Certificates -->
            <div class="rounded-2xl bg-white p-6 shadow">
                <h3 class="mb-4 border-b pb-2 text-xl font-semibold text-gray-700">🏆 Latest Certificates</h3>
                <ul class="space-y-3">
                    @forelse($latestCertificates as $certificate)
                        <li class="rounded-lg bg-gray-50 p-3">
                            <p class="font-semibold">{{ $certificate->title }}</p>
                            <p class="text-sm text-gray-500">{{ $certificate->issuer }} • {{ $certificate->year }}</p>
                        </li>
                    @empty
                        <li class="text-gray-400">Belum ada data.</li>
                    @endforelse
                </ul>
            </div>
        </div>
        <div class="mt-10 rounded-2xl bg-white p-6 shadow">
            <h2 class="mb-5 text-xl font-bold text-gray-700">Quick Actions</h2>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('projects.create') }}" class="rounded-lg bg-blue-600 px-5 py-3 text-white hover:bg-blue-700">+ Tambah Project</a>
                <a href="{{ route('skills.create') }}" class="rounded-lg bg-green-600 px-5 py-3 text-white hover:bg-green-700">+ Tambah Skill</a>
                <a href="{{ route('certificates.create') }}" class="rounded-lg bg-yellow-500 px-5 py-3 text-white hover:bg-yellow-600">+ Tambah Certificate</a>
            </div>
        </div>
    </div>
</x-app-layout>