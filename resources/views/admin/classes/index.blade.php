<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Classes') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Create Class Form -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Add New Class</h3>
                    <form method="POST" action="{{ route('admin.classes.store') }}" class="flex gap-4 items-end">
                        @csrf
                        <div>
                            <label for="name" class="block font-medium text-sm text-gray-700">Class Name</label>
                            <input id="name" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" type="text" name="name" placeholder="e.g. 10-A" required />
                        </div>
                        <div>
                            <label for="grade" class="block font-medium text-sm text-gray-700">Grade</label>
                            <input id="grade" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" type="text" name="grade" placeholder="e.g. 10" />
                        </div>
                        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-md hover:bg-green-600">
                            Add Class
                        </button>
                    </form>
                </div>
            </div>

            <!-- List Classes -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grade</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Students</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created At</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($classes as $class)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap font-bold">{{ $class->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $class->grade }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $class->students_count }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $class->created_at->format('Y-m-d') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $classes->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
