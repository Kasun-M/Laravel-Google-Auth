<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-700 dark:text-gray-400">
            Latest Gmail (INBOX)
        </h2>
    </x-slot>

    <div class="p-6">
        <div class="overflow-x-auto w-full rounded-lg shadow">
            <table class="w-full border border-gray-700 bg-gray-900 text-gray-200">
                <thead class="bg-gray-800">
                    <tr>
                        <th class="p-3 border border-gray-700 text-sm font-semibold text-gray-400 text-center">
                            Subject
                        </th>
                        <th class="p-3 border border-gray-700 text-sm font-semibold text-gray-400 text-center">
                            From
                        </th>
                        <th class="p-3 border border-gray-700 text-sm font-semibold text-gray-400 text-center">
                            Date
                        </th>
                        <th class="p-3 border border-gray-700 text-sm font-semibold text-gray-400 text-center">
                            Snippet
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($messages as $m)
                        <tr class="hover:bg-gray-800 transition">
                            <td class="p-3 border border-gray-700 text-gray-400">
                                <div class="flex items-center justify-center h-full">{{ $m['subject'] }}</div>
                            </td>
                            <td class="p-3 border border-gray-700 text-gray-400">
                                <div class="flex items-center justify-center h-full">{{ $m['from'] }}</div>
                            </td>
                            <td class="p-3 border border-gray-700 text-gray-400">
                                <div class="flex items-center justify-center h-full">{{ $m['date'] }}</div>
                            </td>
                            <td class="p-3 border border-gray-700 text-gray-400">
                                <div class="flex items-center justify-center h-full">{{ $m['snippet'] }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="p-4 border border-gray-700 text-gray-400 text-center" colspan="4">
                                No messages found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
