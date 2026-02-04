<x-guest-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            New Public Page
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- Show logged user's data --}}
                    @auth
                        <p>I'm logged</p>
                        <p>Name: {{ Auth::user()->name }}</p>
                        <p>E-mail: {{ Auth::user()->email }}</p>
                        <p><a href="{{ route('main_logout') }}">Logout</a></p>
                    @else
                        <p>No user logged!</p>
                        <p>Click <a href="{{ route('login') }}">here</a> to log in</p>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
