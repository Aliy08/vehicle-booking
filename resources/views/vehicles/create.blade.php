<x-app-layout>

<div class="p-6">

<h1 class="text-xl font-bold mb-4 text-[#3D6A43]">
Tambah Kendaraan
</h1>

<form method="POST" action="/vehicles">

@csrf

<input type="text" name="name"
placeholder="Nama Kendaraan"
class="border p-2 w-full mb-3">

<input type="text" name="plate_number"
placeholder="Plat Nomor"
class="border p-2 w-full mb-3">

<input type="text" name="type"
placeholder="Tipe Kendaraan"
class="border p-2 w-full mb-3">

<select name="ownership"
class="border p-2 w-full mb-3">

<option value="company">Company</option>
<option value="rental">Rental</option>

</select>

<button class="bg-[#3D6A43] text-white px-4 py-2 rounded">
Simpan
</button>

</form>

</div>

</x-app-layout>