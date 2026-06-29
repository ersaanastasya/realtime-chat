<div class="h-20 bg-pink-100 border-b border-pink-200 flex items-center px-6">

    @if($selectedUser)

        <div class="w-12 h-12 rounded-full bg-pink-300 flex items-center justify-center text-2xl shadow">

            🌸

        </div>

        <div class="ml-4">

            <h2 class="font-bold text-lg">

                {{ $selectedUser->name }}

            </h2>

            <p class="text-sm text-pink-500">

                Offline

            </p>

        </div>

    @else

        <div>

            <h2 class="font-bold text-lg">

                🌸 R-Chat

            </h2>

            <p class="text-sm text-pink-500">

                Pilih teman untuk mulai mengobrol

            </p>

        </div>

    @endif

</div>