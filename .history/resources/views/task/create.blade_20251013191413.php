{{-- resources/views/task/create.blade.php --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Submit task') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <form id="taskForm" action="{{ route('task.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Your form fields here (same as before) -->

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

                        <!-- Submit Button - This is the submit button -->
                        <div class="flex items-center justify-end">
                            <button type="submit"
                                    class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-colors"
                                    id="submitBtn">
                                Submit task
                            </button>
                        </div>
                    </form>

                    <!-- Success/Error Messages -->
                    <div id="message" class="mt-4 hidden"></div>

                    <!-- Debug Info -->
                    <div class="mt-4 p-4 bg-gray-100 rounded-md">
                        <h3 class="font-semibold">Debug Information:</h3>
                        <p>Form ID: <span id="formId">taskForm</span></p>
                        <p>Submit Button ID: <span id="buttonId">submitBtn</span></p>
                        <p>Route: <span id="routeInfo">{{ route('task.store') ?? 'Route not defined' }}</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        console.log('Script loaded');

        const form = document.getElementById('taskForm');
        const submitBtn = document.getElementById('submitBtn');

        if (!form) {
            console.error('Form not found!');
        } else {
            console.log('Form found:', form);
        }

        if (!submitBtn) {
            console.error('Submit button not found!');
        } else {
            console.log('Submit button found:', submitBtn);
        }

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('Form submitted!');

            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Submitting...';
            submitBtn.disabled = true;

            // Clear previous errors
            document.querySelectorAll('[id$="_error"]').forEach(el => {
                el.classList.add('hidden');
            });
            document.getElementById('message').classList.add('hidden');

            const formData = new FormData(this);

            // Log form data for debugging
            for (let [key, value] of formData.entries()) {
                console.log(key + ': ' + value);
            }

            fetch('{{ route("task.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    document.getElementById('message').textContent = data.message;
                    document.getElementById('message').classList.remove('hidden', 'text-red-500');
                    document.getElementById('message').classList.add('text-green-500');
                    document.getElementById('taskForm').reset();
                } else {
                    throw new Error(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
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
