<x-app-layout>

<div class="p-6">

<h1 class="text-2xl font-bold mb-4 text-[#3D6A43]">
Drivers
</h1>

<a href="/drivers/create"
class="bg-[#3D6A43] text-white px-4 py-2 rounded">
Tambah Driver
</a>

<table class="w-full mt-6 border">

<thead class="bg-[#FFFDD6]">
<tr>
<th class="border p-2">Nama</th>
<th class="border p-2">Phone</th>
<th class="border p-2">Status</th>
</tr>
</thead>

<tbody>

@foreach($drivers as $driver)

<tr>
<td class="border p-2">{{ $driver->name }}</td>
<td class="border p-2">{{ $driver->phone }}</td>
<td class="border p-2">{{ $driver->status }}</td>
</tr>

@endforeach

</tbody>

</table>

</div>

</x-app-layout>