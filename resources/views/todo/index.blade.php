
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('todo list') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl  flex flex-col mx-auto sm:px-6 lg:px-8">
               <a class="bg-black mb-6 text-white py-2 self-center px-4 rounded font-medium" href="{{ route("todo.create") }}">Create Todo+</a>
          <div class="grid grid-cols-1  gap-4  tracking-wide  leading-relaxed m-auto">
@forelse ($todos as $todo )
    <div class="flex shadow-md rounded bg-gray-50 pt-16 pb-4 px-4 items-baseline gap-3 flex-col relative">
<h2 class="text-2xl">{{$todo->title}}</h2>
<p class="text-sm ">{{  Str::limit($todo->body,80)}}</p>
<span class="absolute right-0 top-0 bg-red-400  text-white rounded px-3 py-1">{{$todo->priority}}</span>
<span class="bg-indigo-400  text-white rounded px-3 py-1 absolute left-0 top-0">{{$todo->category}}</span>
  <a class="   hover:underline text-blue-400 hover:text-blue-700 rounded " href="{{ route('todo.show',$todo) }}">See More</a>

</div>
@empty
    <p>nothing yet.</p>
@endforelse
</div>
        </div>



    </div>
</x-app-layout>
