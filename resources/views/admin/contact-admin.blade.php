<x-layout-admin>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="container mx-auto p-6">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="p-8">
                    <h2 class="text-3xl font-bold text-gray-800 mb-8">Contact Information</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Personal Information -->
                        <div class="space-y-6">
                            <div class="bg-gray-50 p-6 rounded-lg">
                                <h3 class="text-xl font-semibold text-blue-800 mb-4">Personal Details</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Name</label>
                                        <p class="mt-1 text-lg text-gray-800">Jovanco Nicholas Rise</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Address</label>
                                        <p class="mt-1 text-lg text-gray-800">Jln, Gebog, Kudus, JawaTengah</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Professional Links -->
                        <div class="space-y-6">
                            <div class="bg-gray-50 p-6 rounded-lg">
                                <h3 class="text-xl font-semibold text-blue-800 mb-4">Professional Links</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">LinkedIn Profile</label>
                                        <a href="https://www.linkedin.com/in/jovanco-nicholas-782921298"
                                           target="_blank"
                                           class="mt-1 block text-blue-600 hover:text-blue-800 transition duration-150 ease-in-out">
                                            <div class="flex items-center space-x-2">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                                                    <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                                                </svg>
                                                <span>View LinkedIn Profile</span>
                                            </div>
                                        </a>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">GitHub Repository</label>
                                        <a href="https://github.com/oceanthesea1/calculator_provider.git"
                                           target="_blank"
                                           class="mt-1 block text-blue-600 hover:text-blue-800 transition duration-150 ease-in-out">
                                            <div class="flex items-center space-x-2">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 2a8 8 0 100 16 8 8 0 000-16zM6.354 14.354a5 5 0 117.071-7.071 5 5 0 01-7.071 7.071z" clip-rule="evenodd"/>
                                                </svg>
                                                <span>View GitHub Repository</span>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div class="mt-8 bg-gray-50 p-6 rounded-lg">
                        <h3 class="text-xl font-semibold text-blue-800 mb-4">Additional Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h4 class="text-lg font-medium text-gray-700 mb-2">Contact Hours</h4>
                                <p class="text-gray-600">Monday - Friday: 9:00 AM - 5:00 PM</p>
                                <p class="text-gray-600">Weekend: By Appointment</p>
                            </div>
                            <div>
                                <h4 class="text-lg font-medium text-gray-700 mb-2">Preferred Contact Method</h4>
                                <p class="text-gray-600">Email or LinkedIn Message</p>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media Links -->
                    <div class="mt-8 flex justify-center space-x-6">
                        <a href="https://www.linkedin.com/in/jovanco-nicholas-782921298"
                           target="_blank"
                           class="text-gray-400 hover:text-blue-500 transition duration-150 ease-in-out">
                            <span class="sr-only">LinkedIn</span>
                            <svg class="h-8 w-8" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                            </svg>
                        </a>
                        <a href="https://github.com/oceanthesea1"
                           target="_blank"
                           class="text-gray-400 hover:text-gray-700 transition duration-150 ease-in-out">
                            <span class="sr-only">GitHub</span>
                            <svg class="h-8 w-8" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout-admin>
