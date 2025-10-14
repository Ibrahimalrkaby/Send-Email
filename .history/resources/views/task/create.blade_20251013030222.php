{{-- resources/views/application/create.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Submit Application') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form id="applicationForm" enctype="multipart/form-data">
                        @csrf

                        <!-- Contact Email -->
                        <div class="mb-4">
                            <label for="contact_email" class="block text-sm font-medium text-gray-700">
                                Contact Email *
                            </label>
                            <input type="email" name="contact_email" id="contact_email"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                   required>
                            <div id="contact_email_error" class="text-red-500 text-sm mt-1 hidden"></div>
                        </div>

                        <!-- Contact Phone -->
                        <div class="mb-4">
                            <label for="contact_phone" class="block text-sm font-medium text-gray-700">
                                Contact Phone (International Format) *
                            </label>
                            <input type="tel" name="contact_phone" id="contact_phone"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                   placeholder="+1234567890"
                                   required>
                            <div id="contact_phone_error" class="text-red-500 text-sm mt-1 hidden"></div>
                        </div>

                        <!-- Date of Birth -->
                        <div class="mb-4">
                            <label for="date_of_birth" class="block text-sm font-medium text-gray-700">
                                Date of Birth *
                            </label>
                            <input type="date" name="date_of_birth" id="date_of_birth"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                   required>
                            <div id="date_of_birth_error" class="text-red-500 text-sm mt-1 hidden"></div>
                        </div>

                        <!-- Gender -->
                        <div class="mb-4">
                            <label for="gender" class="block text-sm font-medium text-gray-700">
                                Gender *
                            </label>
                            <select name="gender" id="gender"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                    required>
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                            <div id="gender_error" class="text-red-500 text-sm mt-1 hidden"></div>
                        </div>

                        <!-- Country -->
                        <div class="mb-4">
                            <label for="country" class="block text-sm font-medium text-gray-700">
                                Country *
                            </label>
                            <input type="text" name="country" id="country"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                   required>
                            <div id="country_error" class="text-red-500 text-sm mt-1 hidden"></div>
                        </div>

                        <!-- Files -->
                        <div class="mb-4">
                            <label for="files" class="block text-sm font-medium text-gray-700">
                                Files (Images & PDF only, max 2MB each)
                            </label>
                            <input type="file" name="files[]" id="files"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                   multiple
                                   accept=".jpg,.jpeg,.png,.pdf">
                            <div id="files_error" class="text-red-500 text-sm mt-1 hidden"></div>
                            <p class="text-sm text-gray-500 mt-1">You can select multiple files</p>
                        </div>

                        <!-- Comments -->
                        <div class="mb-4">
                            <label for="comments" class="block text-sm font-medium text-gray-700">
                                Comments
                            </label>
                            <textarea name="comments" id="comments" rows="4"
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"></textarea>
                            <div id="comments_error" class="text-red-500 text-sm mt-1 hidden"></div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center justify-end">
                            <button type="submit"
                                    class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-colors"
                                    id="submitBtn">
                                Submit Application
                            </button>
                        </div>
                    </form>

                    <!-- Success/Error Messages -->
                    <div id="message" class="mt-4 hidden"></div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.getElementById('applicationForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const submitBtn = document.getElementById('submitBtn');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Submitting...';
            submitBtn.disabled = true;

            // Clear previous errors
            document.querySelectorAll('[id$="_error"]').forEach(el => {
                el.classList.add('hidden');
            });
            document.getElementById('message').classList.add('hidden');

            const formData = new FormData(this);

            fetch('{{ route("application.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('message').textContent = data.message;
                    document.getElementById('message').classList.remove('hidden', 'text-red-500');
                    document.getElementById('message').classList.add('text-green-500');
                    document.getElementById('applicationForm').reset();
                } else {
                    throw new Error(data.message);
                }
            })
            .catch(error => {
                document.getElementById('message').textContent = error.message;
                document.getElementById('message').classList.remove('hidden', 'text-green-500');
                document.getElementById('message').classList.add('text-red-500');
            })
            .finally(() => {
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            });
        });
    </script>
    @endpush
</x-app-layout>
