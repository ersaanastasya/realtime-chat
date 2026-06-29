@php
    use Illuminate\Support\Str;

    $avatars = ['🌸','🎀','🩷','🌷','🐱','🐻','🐰','💖'];
@endphp

<div class="flex flex-col h-full">

    {{-- Header --}}
    <div class="bg-pink-400 text-white px-5 py-4 shadow">

        <div class="flex justify-between items-center">

            <div>

                <h1 class="text-2xl font-bold">
                    🌸 R-Chat
                </h1>

                <!-- <p class="text-sm text-pink-100">
                    Stay Connected, Stay Cute ✨
                </p> -->

            </div>

            <div class="text-right">

                <div class="font-semibold">
                    {{ auth()->user()->name }}
                </div>

                <div class="text-xs text-pink-100">
                    Online
                </div>

            </div>

        </div>

    </div>

    {{-- Search --}}
    <div class="p-4 bg-pink-100 border-b border-pink-200">

        <input
            type="text"
            placeholder="🔍 Cari teman..."
            class="w-full rounded-full bg-white border border-pink-200 px-4 py-2 outline-none focus:ring-2 focus:ring-pink-300">

    </div>

    {{-- User List --}}
    <div class="flex-1 overflow-y-auto bg-pink-50">

        @foreach($users as $index => $user)

            @php
                $avatar = $avatars[$index % count($avatars)];
                $lastMessage = $user->lastMessage();
                $unread = $user->unreadMessages();
            @endphp

            <a
                href="{{ route('chat.show',$user->id) }}"
                class="block">

                <div
                    class="flex items-center gap-4 px-4 py-4 border-b border-pink-100 transition duration-200 hover:bg-pink-100
                    {{ isset($selectedUser) && $selectedUser && $selectedUser->id == $user->id ? 'bg-pink-100' : '' }}">

                    {{-- Avatar --}}
                    <div
                        class="w-14 h-14 rounded-full bg-pink-300 flex items-center justify-center text-2xl shadow">

                        {{ $avatar }}

                    </div>

                    {{-- Info --}}
                    <div class="flex-1 min-w-0">

                        <div class="flex justify-between items-center">

                            <div class="font-semibold text-gray-800 truncate">

                                {{ $user->name }}

                            </div>

                            @if($lastMessage)

                                <div class="text-xs text-pink-400">

                                    {{ $lastMessage->created_at->format('H:i') }}

                                </div>

                            @endif

                        </div>

                        <div class="flex justify-between items-center mt-1">

                            <div class="text-sm text-gray-500 truncate">

                                @if($lastMessage)

                                    {{ Str::limit($lastMessage->message, 28) }}

                                @else

                                    Belum ada percakapan

                                @endif

                            </div>

                            @if($unread)

                                <div
                                    class="ml-2 bg-pink-400 text-white rounded-full text-xs px-2 py-1">

                                    {{ $unread }}

                                </div>

                            @endif

                        </div>

                    </div>

                </div>

            </a>

        @endforeach

    </div>

</div>