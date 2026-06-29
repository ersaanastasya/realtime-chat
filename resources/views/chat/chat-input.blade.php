@if($selectedUser)

<form

action="{{ route('chat.send',$selectedUser->id) }}"

method="POST"

class="bg-pink-100 border-t border-pink-200 p-4 flex gap-3">

@csrf

<input

type="text"

name="message"

placeholder="💌 Ketik pesan..."

autocomplete="off"

class="flex-1 rounded-full border border-pink-200 px-5 py-3 focus:ring-2 focus:ring-pink-300 outline-none">

<button

class="rounded-full bg-pink-400 hover:bg-pink-500 text-white px-8 font-semibold transition">

Kirim

</button>

</form>

@else

<div class="bg-pink-100 border-t border-pink-200 p-5 text-center text-pink-500">

🌸 Pilih pengguna terlebih dahulu

</div>

@endif