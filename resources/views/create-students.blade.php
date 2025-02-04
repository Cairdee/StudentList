<x-layout-admin>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="container mx-auto p-6">
        <div class="max-w-lg mx-auto bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-semibold mb-6">Add New Student</h2>

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('admin/students/store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="name">
                        Name
                    </label>
                    <input type="text" name="name" id="name"
                           value="{{ old('name') }}"
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="email">
                        Email
                    </label>
                    <input type="email" name="email" id="email"
                           value="{{ old('email') }}"
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="grade_id">
                        Grade
                    </label>
                    <select name="grade_id" id="grade_id" onchange="updateDepartments()"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        <option value="">Select Grade</option>
                        @foreach($grades as $grade)
                            <option value="{{ $grade->id }}" {{ old('grade_id') == $grade->id ? 'selected' : '' }}>
                                {{ $grade->grade_value }} <!-- Pastikan ini sesuai dengan kolom yang ada -->
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="department_id">
                        Department
                    </label>
                    <select name="department_id" id="department_id"
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        <option value="">Select Department</option>
                        <!-- Department options will be populated here -->
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="address">
                        Address
                    </label>
                    <textarea name="address" id="address"
                              class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                              rows="4">{{ old('address') }}</textarea>
                </div>

                <div class="flex items-center justify-between">
                    <a href="{{ url('admin/students') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Cancel
                    </a>
                    <button type="submit"
                            class="bg-blue-800 hover:bg-blue-900 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Add Student
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const departments = @json($departments); // Mengambil data departments dari controller

        function updateDepartments() {
            const gradeSelect = document.getElementById('grade_id');
            const departmentSelect = document.getElementById('department_id');
            const selectedGradeId = gradeSelect.value;

            // Kosongkan dropdown department
            departmentSelect.innerHTML = '<option value="">Select Department</option>';

            // Filter departments berdasarkan grade yang dipilih
            const filteredDepartments = departments.filter(department => department.grade_id == selectedGradeId);

            // Tambahkan department yang sesuai ke dropdown
            filteredDepartments.forEach(department => {
                const option = document.createElement('option');
                option.value = department.id;
                option.textContent = department.name; // Pastikan ini sesuai dengan kolom yang benar
                departmentSelect.appendChild(option);
            });
        }
    </script>
</x-layout-admin>
