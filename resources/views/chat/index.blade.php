@extends('layouts.chat')

@section('content')

<div class="h-screen bg-pink-50">

    <div class="flex h-full">

        {{-- SIDEBAR --}}
        <aside class="w-[360px] bg-pink-100 border-r border-pink-200">

            @include('chat.sidebar')

        </aside>

        {{-- AREA CHAT --}}
        <main class="flex-1 flex flex-col">

            @include('chat.chat-header')

            @include('chat.chat-body')

            @include('chat.chat-input')

        </main>

    </div>

</div>

@endsection