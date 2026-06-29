<div class="flex-1 overflow-y-auto bg-pink-50 p-6">

    @if($selectedUser)

        @forelse($messages as $message)

            <div class="mb-4 {{ $message->sender_id==auth()->id() ? 'text-right' : 'text-left' }}">

                <div class="inline-block max-w-lg rounded-3xl px-5 py-3 shadow

                    {{ $message->sender_id==auth()->id()

                        ? 'bg-pink-300'

                        : 'bg-white'

                    }}">

                    <div>

                        {{ $message->message }}

                    </div>

                    <div class="text-xs text-gray-500 mt-2">

                        {{ $message->created_at->format('H:i') }}

                    </div>

                </div>

            </div>

        @empty

            <div class="flex h-full items-center justify-center text-gray-400">

                Belum ada pesan 🌸

            </div>

        @endforelse

    @else

        <!-- <div class="flex h-full items-center justify-center text-gray-400 text-lg">

            💖 Pilih teman untuk mulai chatting

        </div> -->

    @endif

</div>