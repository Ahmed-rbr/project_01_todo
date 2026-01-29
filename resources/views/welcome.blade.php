<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
            @vite(['resources/css/app.css', 'resources/js/app.js'])
       
    </head>
    <body class=" bg-black text-white flex  items-center lg:justify-center min-h-screen flex-col">
       
<header class="bg-white mb-6 min-w-full p-4">
    <nav class="flex justify-between items-center">
        <a  class="text-black font-bold text-2xl" href="{{ route("welcome") }}">Todos</a>
        <div class="flex gap-3">
                    @auth
                        <a class="bg-blue-500 px-4 py-2 rounded" href="{{ route('profile.edit') }}">Profile</a>
                        <form action="{{ route("logout") }}" method="POST">
                            @csrf
                            <button class="bg-red-500 px-4 py-2 rounded">log out</button>
                        </form>

            @endauth
              @guest
                                                   <a class="bg-blue-500 px-4 py-2 rounded" href="{{ route('login') }}">login</a>
 
            @endguest  


        </div>
    </nav>
</header>
<main class="m-auto flex items-center justify-center flex-col gap-4">
<h1 class="text-4xl font-bold">Make your life easy with the best todos Management system </h1>
@auth
    <a class="bg-blue-500 px-4 py-2 rounded" href="{{ route('todo.index') }}">My Todos</a>
@endauth
@guest
        <a class="bg-blue-500 px-4 py-2 rounded" href="{{ route('login') }}">Start now</a>

@endguest

</main>


    </body>
</html>
