<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-700 dark:text-gray-400">
            My Google Calendar (Upcoming)
        </h2>
    </x-slot>

    <div class="p-6">
        <div class="overflow-x-auto w-full rounded-lg shadow">
            <table class="w-full border border-gray-700 bg-gray-900 text-gray-200">
                <thead class="bg-gray-800">
                    <tr>
                        <th class="p-3 border border-gray-700 text-sm font-semibold text-gray-400 text-center">
                            Event
                        </th>
                        <th class="p-3 border border-gray-700 text-sm font-semibold text-gray-400 text-center">
                            Start
                        </th>
                        <th class="p-3 border border-gray-700 text-sm font-semibold text-gray-400 text-center">
                            End
                        </th>
                        <th class="p-3 border border-gray-700 text-sm font-semibold text-gray-400 text-center">
                            Location
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $e)
                        @php
                            $start = $e->start->dateTime ?? $e->start->date;
                            $end   = $e->end->dateTime ?? $e->end->date;

                            // Format dates nicely
                            $startFormatted = \Carbon\Carbon::parse($start)->format('M d, Y — h:i A');
                            $endFormatted   = \Carbon\Carbon::parse($end)->format('M d, Y — h:i A');
                        @endphp
                        <tr class="hover:bg-gray-800 transition">
                            <td class="p-3 border border-gray-700 text-gray-400">
                                <div class="flex items-center justify-center h-full">{{ $e->getSummary() }}</div>
                            </td>
                            <td class="p-3 border border-gray-700 text-gray-400">
                                <div class="flex items-center justify-center h-full">{{ $startFormatted }}</div>
                            </td>
                            <td class="p-3 border border-gray-700 text-gray-400">
                                <div class="flex items-center justify-center h-full">{{ $endFormatted }}</div>
                            </td>
                            <td class="p-3 border border-gray-700 text-gray-400">
                                <div class="flex items-center justify-center h-full">{{ $e->getLocation() ?? '—' }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="p-4 border border-gray-700 text-gray-400 text-center" colspan="4">
                                No upcoming events.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
