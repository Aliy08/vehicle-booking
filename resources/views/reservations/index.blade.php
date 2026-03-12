<x-app-layout>
<div class="p-6">
<h1 class="text-2xl font-bold mb-4 text-[#3D6A43]">Reservations</h1>

<div class="flex justify-between mb-4">

<a href="{{ route('reservations.create') }}"
class="bg-primary text-white px-4 py-2 rounded">
Tambah Reservation
</a>

<a href="{{ route('reservations.export') }}"
class="bg-green-600 text-white px-4 py-2 rounded">
Export Excel
</a>

</div>
<table class="w-full mt-6 border">
    <thead class="bg-gray-200">
        <tr>
            <th class="border p-2">Vehicle</th>
            <th class="border p-2">Driver</th>
            <th class="border p-2">Requester</th>
            <th class="border p-2">Destination</th>
            <th class="border p-2">Start</th>
            <th class="border p-2">End</th>
            <th class="border p-2">Status</th>
            <th class="border p-2">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($reservations as $reservation)
        <tr>
            <td class="border p-2">{{ $reservation->vehicle->name ?? '-' }}</td>
            <td class="border p-2">{{ $reservation->driver->name ?? '-' }}</td>
            <td class="border p-2">{{ $reservation->requester_name }}</td>
            <td class="border p-2">{{ $reservation->destination }}</td>
            <td class="border p-2">{{ $reservation->start_date }}</td>
            <td class="border p-2">{{ $reservation->end_date }}</td>
            <td class="border p-2">{{ $reservation->status }}</td>
            <td class="border p-2">
                @php $role = auth()->user()->role; @endphp

                @if($reservation->status == 'pending')
                    @if($role == 'manager' && !$reservation->approval_manager)
                        <form action="{{ route('reservations.approve', $reservation->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button class="bg-green-600 text-white px-2 py-1 rounded">Approve</button>
                        </form>
                        <form action="{{ route('reservations.reject', $reservation->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button class="bg-red-600 text-white px-2 py-1 rounded">Reject</button>
                        </form>
                    @endif

                    @if($role == 'admin' && !$reservation->approval_admin)
                        <form action="{{ route('reservations.approve', $reservation->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button class="bg-green-600 text-white px-2 py-1 rounded">Approve</button>
                        </form>
                        <form action="{{ route('reservations.reject', $reservation->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button class="bg-red-600 text-white px-2 py-1 rounded">Reject</button>
                        </form>
                    @endif
                @else
                    <span class="text-gray-500">-</span>
                @endif

            </td>
        </tr>

        
        @endforeach
    </tbody>
</table>
</div>
</x-app-layout>