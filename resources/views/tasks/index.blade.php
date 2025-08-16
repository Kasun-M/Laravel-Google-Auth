<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-700 dark:text-gray-400">
            My Google Tasks
        </h2>
    </x-slot>

    <div class="p-6">
        <div class="overflow-x-auto w-full rounded-lg shadow">
            <table class="w-full border border-gray-700 bg-gray-900 text-gray-200">
                <thead class="bg-gray-800">
                    <tr>
                        <th class="p-3 border border-gray-700 text-sm font-semibold text-gray-400 text-center">
                            Title
                        </th>
                        <th class="p-3 border border-gray-700 text-sm font-semibold text-gray-400 text-center">
                            Due
                        </th>
                        <th class="p-3 border border-gray-700 text-sm font-semibold text-gray-400 text-center">
                            Updated
                        </th>
                        <th class="p-3 border border-gray-700 text-sm font-semibold text-gray-400 text-center">
                            Notes
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tasks as $t)
                        @php
                            // Format 'due' and 'updated' if available
                            $dueFormatted = $t['due'] ? \Carbon\Carbon::parse($t['due'])->format('M d, Y — h:i A') : '—';
                            $updatedFormatted = $t['updated'] ? \Carbon\Carbon::parse($t['updated'])->format('M d, Y — h:i A') : '—';
                        @endphp
                        <tr class="hover:bg-gray-800 transition">
                            <td class="p-3 border border-gray-700 text-gray-400">
                                <div class="flex items-center justify-center h-full">{{ $t['title'] }}</div>
                            </td>
                            <td class="p-3 border border-gray-700 text-gray-400">
                                <div class="flex items-center justify-center h-full">{{ $dueFormatted }}</div>
                            </td>
                            <td class="p-3 border border-gray-700 text-gray-400">
                                <div class="flex items-center justify-center h-full">{{ $updatedFormatted }}</div>
                            </td>
                            <td class="p-3 border border-gray-700 text-gray-400">
                                <div class="flex items-center justify-center h-full">{{ $t['notes'] ?? '—' }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="p-4 border border-gray-700 text-gray-400 text-center" colspan="4">
                                No tasks found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
