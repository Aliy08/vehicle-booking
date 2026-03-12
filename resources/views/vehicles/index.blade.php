<x-app-layout>

<div class="p-6">

<h1 class="text-2xl font-bold mb-4 text-[#3D6A43]">
Daftar Kendaraan
</h1>

<a href="/vehicles/create"
class="bg-[#3D6A43] text-black px-4 py-2 rounded">
Tambah Kendaraan
</a>

<table class="w-full mt-6 border">

<thead class="bg-[#FFFDD6]">
<tr>
<th class="p-2 border">Nama</th>
<th class="p-2 border">Plat</th>
<th class="p-2 border">Tipe</th>
<th class="p-2 border">Status</th>
</tr>
</thead>

<tbody>

@foreach($vehicles as $vehicle)

<tr>
<td class="border p-2">{{ $vehicle->name }}</td>
<td class="border p-2">{{ $vehicle->plate_number }}</td>
<td class="border p-2">{{ $vehicle->type }}</td>
<td class="border p-2">{{ $vehicle->status }}</td>
</tr>

@endforeach

</tbody>

</table>

</div>

</x-app-layout>