<x-app-layout>

<div class="p-6">

<h1 class="text-2xl font-bold mb-6 text-[#3D6A43]">
Buat Reservation
</h1>

<form method="POST" action="{{ route('reservations.store') }}">

@csrf

<div class="mb-4">
<label class="block">Vehicle</label>
<select name="vehicle_id" class="border p-2 w-full">
@foreach($vehicles as $vehicle)
<option value="{{ $vehicle->id }}">
{{ $vehicle->name }}
</option>
@endforeach
</select>
</div>


<div class="mb-4">
<label class="block">Driver</label>
<select name="driver_id" class="border p-2 w-full">
@foreach($drivers as $driver)
<option value="{{ $driver->id }}">
{{ $driver->name }}
</option>
@endforeach
</select>
</div>


<div class="mb-4">
<label class="block">Requester Name</label>
<input type="text"
name="requester_name"
class="border p-2 w-full">
</div>


<div class="mb-4">
<label class="block">Destination</label>
<input type="text"
name="destination"
class="border p-2 w-full">
</div>


<div class="mb-4">
<label class="block">Purpose</label>
<textarea name="purpose"
class="border p-2 w-full"></textarea>
</div>


<div class="mb-4">
<label class="block">Start Date</label>
<input type="datetime-local"
name="start_date"
class="border p-2 w-full">
</div>


<div class="mb-4">
<label class="block">End Date</label>
<input type="datetime-local"
name="end_date"
class="border p-2 w-full">
</div>


<button class="bg-[#3D6A43] text-white px-4 py-2 rounded">
Simpan Reservation
</button>

</form>

</div>

</x-app-layout>