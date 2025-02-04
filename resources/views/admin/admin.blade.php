<x-layout-admin>
    <div class="container px-6 mx-auto grid">
        <h2 class="my-6 text-2xl font-semibold text-gray-700">
            Dashboard
        </h2>

        <!-- Cards -->
        <div class="grid gap-6 mb-8 md:grid-cols-3">
            <!-- Student card -->
            <div class="flex items-center p-4 bg-white rounded-lg shadow-xs">
                <div class="p-3 mr-4 text-orange-500 bg-orange-100 rounded-full">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                    </svg>
                </div>
                <div>
                    <p class="mb-2 text-sm font-medium text-gray-600">
                        Total Siswa
                    </p>
                    <p class="text-lg font-semibold text-gray-700">
                        100 Siswa
                    </p>
                </div>
            </div>

            <!-- Grade card -->
            <div class="flex items-center p-4 bg-white rounded-lg shadow-xs">
                <div class="p-3 mr-4 text-green-500 bg-green-100 rounded-full">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"></path>
                    </svg>
                </div>
                <div>
                    <p class="mb-2 text-sm font-medium text-gray-600">
                        Total Kelas
                    </p>
                    <p class="text-lg font-semibold text-gray-700">
                        35 Kelas
                    </p>
                </div>
            </div>

            <!-- Department card -->
            <div class="flex items-center p-4 bg-white rounded-lg shadow-xs">
                <div class="p-3 mr-4 text-blue-500 bg-blue-100 rounded-full">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                    </svg>
                </div>
                <div>
                    <p class="mb-2 text-sm font-medium text-gray-600">
                        Total Jurusan
                    </p>
                    <p class="text-lg font-semibold text-gray-700">
                        5 Jurusan
                    </p>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="grid gap-6 mb-8 md:grid-cols-2">
            <div class="min-w-0 p-4 bg-white rounded-lg shadow-xs">
                <h4 class="mb-4 font-semibold text-gray-800">
                    Distribusi Siswa per Jurusan
                </h4>
                <div class="flex justify-between">
                    <div>
                        <p class="text-gray-600">PPLG</p>
                        <p class="text-gray-600">DKV</p>
                        <p class="text-gray-600">ANIMASI</p>
                        <p class="text-gray-600">TJKT</p>
                        <p class="text-gray-600">BROADCASTING</p>
                    </div>
                    <div>
                        <p class="font-bold">30 Siswa</p>
                        <p class="font-bold">25 Siswa</p>
                        <p class="font-bold">15 Siswa</p>
                        <p class="font-bold">20 Siswa</p>
                        <p class="font-bold">10 Siswa</p>
                    </div>
                </div>
            </div>

            <div class="min-w-0 p-4 bg-white rounded-lg shadow-xs">
                <h4 class="mb-4 font-semibold text-gray-800">
                    Statistik Kelas
                </h4>
                <div class="flex justify-between">
                    <div>
                        <p class="text-gray-600">Kelas X</p>
                        <p class="text-gray-600">Kelas XI</p>
                        <p class="text-gray-600">Kelas XII</p>
                    </div>
                    <div>
                        <p class="font-bold">12 Kelas</p>
                        <p class="font-bold">12 Kelas</p>
                        <p class="font-bold">11 Kelas</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout-admin>
