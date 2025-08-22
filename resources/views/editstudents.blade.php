<x-layout-admin>
    <x-slot:title>Edit Student</x-slot:title>
    <div class="container mx-auto p-6">
        <div class="max-w-lg mx-auto bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-semibold mb-6">Edit Student</h2>

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.students.update', $students->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="name">Nama</label>
                    <input type="text" name="name" id="name"
                           value="{{ old('name', $students->name) }}"
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="email">Email</label>
                    <input type="email" name="email" id="email"
                           value="{{ old('email', $students->email) }}"
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="grade_id">Grade</label>
                    <select name="grade_id" id="grade_id" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        @foreach($grades as $grade)
                            <option value="{{ $grade->id }}" data-department="{{ $grade->department_id }}"
                                {{ old('grade_id', $students->grade_id) == $grade->id ? 'selected' : '' }}>
                                {{ $grade->student_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="department_id">Department</label>
                    <select name="department_id" id="department_id" required
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ old('department_id', $students->department_id) == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="address">Alamat</label>
                    <textarea name="address" id="address" rows="3"
                              class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('address', $students->address) }}</textarea>
                </div>

                <div class="flex items-center justify-between">
                    <a href="{{ route('admin.students.index') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Batal
                    </a>
                    <button type="submit"
                            class="bg-blue-800 hover:bg-blue-900 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layout-admin>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const gradeSelect = document.getElementById("grade_id");
        const departmentSelect = document.getElementById("department_id");

        function updateDepartment() {
            const selectedGrade = gradeSelect.options[gradeSelect.selectedIndex];
            const departmentId = selectedGrade.getAttribute("data-department");
            departmentSelect.value = departmentId;
        }

        gradeSelect.addEventListener("change", updateDepartment);
        updateDepartment();
    });
</script>
