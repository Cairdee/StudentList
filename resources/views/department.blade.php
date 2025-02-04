<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <h3> Daftar Department </h3>

        <!-- Tabel Data Siswa -->
        <div class="overflow-hidden rounded-lg shadow-lg border border-gray-200 bg-white">
            <table class="min-w-full table-auto">
                <thead class="bg-blue-800 text-white">
                    <tr class="text-left text-xs font-semibold uppercase tracking-wider">
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">Name</th>
                        <th class="px-6 py-3">Description</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($departments as $department)
                        <tr class="hover:bg-gray-50 transition duration-150 ease-in-out">
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $department->id }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $department->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $department->desc }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-layout>
