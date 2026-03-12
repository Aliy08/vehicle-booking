<x-app-layout>

<div class="p-6">

<h1 class="text-xl font-bold mb-4 text-[#3D6A43]">
Tambah Driver
</h1>

<form method="POST" action="/drivers">

@csrf

<input type="text" name="name"
placeholder="Nama Driver"
class="border p-2 w-full mb-3">

<input type="text" name="phone"
placeholder="Nomor HP"
class="border p-2 w-full mb-3">

<select name="status"
class="border p-2 w-full mb-3">

<option value="available">Available</option>
<option value="off">Off</option>

</select>

<button class="bg-[#3D6A43] text-white px-4 py-2 rounded">
Simpan
</button>

</form>

</div>

</x-app-layout>