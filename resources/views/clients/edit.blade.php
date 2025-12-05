<x-layout>
    <div class="max-w-2xl mx-auto">
        <h2 class="text-2xl font-bold mb-6">Edit Client</h2>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('clients.update', $client) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Client Name -->
            <div>
                <label for="name" class="block text-sm font-medium">Client Name:</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    value="{{ old('name', $client->name) }}" 
                    class="w-full px-3 py-2 border border-gray-300 rounded"
                    required
                >
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium">Email:</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="{{ old('email', $client->email) }}" 
                    class="w-full px-3 py-2 border border-gray-300 rounded"
                >
            </div>

            <!-- Phone -->
            <div>
                <label for="phone" class="block text-sm font-medium">Phone:</label>
                <input
                    type="text"
                    id="phone"
                    name="phone"
                    value="{{ old('phone', $client->phone) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded"
                    required
                >
            </div>

            <!-- Rating -->
            <div>
                <label for="rating" class="block text-sm font-medium">Rating (1-10):</label>
                <input 
                    type="number" 
                    id="rating" 
                    name="rating" 
                    value="{{ old('rating', $client->rating) }}"
                    min="1"
                    max="10"
                    class="w-full px-3 py-2 border border-gray-300 rounded"
                    required
                >
            </div>

            <!-- Project -->
            <div>
                <label for="project_id" class="block text-sm font-medium">Project:</label>
                <select id="project_id" name="project_id" class="w-full px-3 py-2 border border-gray-300 rounded" required>
                    <option value="" disabled>Select a project</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" @selected(old('project_id', $client->project_id) == $project->id)>
                            {{ $project->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Address -->
            <div>
                <label for="address" class="block text-sm font-medium">Address:</label>
                <textarea
                    id="address"
                    name="address"
                    rows="3"
                    class="w-full px-3 py-2 border border-gray-300 rounded"
                >{{ old('address', $client->address) }}</textarea>
            </div>

            <!-- Buttons -->
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">
                    Update Client
                </button>
                <a href="{{ route('clients.show', $client) }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layout>