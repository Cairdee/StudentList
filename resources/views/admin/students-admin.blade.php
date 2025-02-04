<x-layout-admin>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="container mx-auto p-6">
        <div class="flex justify-end items-center mb-6">
            <a href="{{ url('admin/students/create') }}"
                class="bg-blue-800 hover:bg-blue-900 text-white font-bold py-2 px-4 rounded-lg shadow-md transition ease-in-out duration-300">
                <i class="fas fa-plus mr-2"></i> Add Student
            </a>
        </div>

       <!-- Form Pencarian -->
<div class="mb-4">
    <form method="GET" action="{{ url('admin/students') }}" class="flex items-center">
        <input type="text" name="search" placeholder="Search by name, grade, or address" value="{{ request('search') }}" class="border rounded-l-lg p-2 w-1/3 focus:outline-none focus:ring-2 focus:ring-blue-500">
        <button class="inline-flex items-center px-4 py-2 bg-blue-800 border-2 border-blue-800 text-white text-sm font-medium rounded-lg
                        hover:bg-blue-900 hover:border-blue-900
                        focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500
                        active:bg-blue-700 active:border-blue-700
                        shadow-[0_2px_8px_rgba(37,99,235,0.25)] hover:shadow-[0_4px_12px_rgba(37,99,235,0.35)]
                        transition-all duration-200 ml-2"  
                type="submit">
            <i class="fas fa-search"></i> Cari
        </button>
    </form>
</div>


        <!-- Tabel Data Siswa -->
        <div class="overflow-hidden rounded-lg shadow-lg border border-gray-200 bg-white">
            <table class="min-w-full table-auto">
                <thead class="bg-blue-800 text-white">
                    <tr class="text-left text-xs font-semibold uppercase tracking-wider">
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">Nama</th>
                        <th class="px-6 py-3">Kelas</th>
                        <th class="px-6 py-3">Department</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3">Address</th>
                        <th class="px-6 py-3">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($students as $student)
                        <tr class="hover:bg-gray-50 transition duration-150 ease-in-out">
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $student->id }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $student->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $student->grade->student_name ?? 'N/A' }}</td> <!-- Menampilkan nama kelas -->
<td class="px-6 py-4 text-sm text-gray-700">{{ $student->grade->department->name ?? 'N/A' }}</td> <!-- Menampilkan nama departemen -->
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $student->email }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $student->address }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                <div class="flex items-center space-x-3">
                                    <a href="{{ url('admin/students/'.$student->id) }}"
                                       class="text-blue-600 hover:text-blue-800 transition duration-150 ease-in-out">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ url('admin/students/edit/'.$student->id) }}"
                                       class="text-green-600 hover:text-green-800 transition duration-150 ease-in-out">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <form action="{{ url('admin/students/delete/'.$student->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-red-600 hover:text-red-800 transition duration-150 ease-in-out"
                                                onclick="return confirm('Are you sure you want to delete this student?')">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-layout-admin>
