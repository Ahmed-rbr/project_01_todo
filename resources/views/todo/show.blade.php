
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $todo->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl  flex flex-col mx-auto sm:px-6 lg:px-8">
    <div class="flex shadow-md rounded bg-gray-50 pt-16 pb-4 px-4 items-baseline gap-3 flex-col relative">
<h2 class="text-2xl">{{$todo->title}}</h2>
<p class="text-sm tracking-wide  leading-relaxed ">{{  $todo->body,80}}</p>
<span class="bg-red-400  text-white rounded px-3 py-1 absolute left-0 top-0">{{$todo->category}}</span>
<span class="  text-black rounded px-3 py-1 absolute right-0 top-0">{{$todo->updated_at->diffForHumans()}}</span>
@if (Auth::id()===$todo->user_id)
<div class="flex gap-4 self-end">
  <form action="{{route("todo.delete",$todo)}}" method="POST">
    @csrf
    @method('DELETE')
      <button onclick="return confirm('are you sure you want to delete this todo?')"  type="submit"
  class="middle none center mr-4 rounded-lg bg-red-500 py-3 px-6 font-sans text-xs font-bold uppercase text-white shadow-md shadow-blue-500/20 transition-all hover:shadow-lg hover:shadow-blue-500/40 focus:opacity-[0.85] focus:shadow-none active:opacity-[0.85] active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none"
  data-ripple-light="true"
>
  Delete
</button>
  </form>
 
<a href="{{ route("todo.edit",$todo) }}" 
  class="middle none center mr-4 rounded-lg bg-blue-500 py-3 px-6 font-sans text-xs font-bold uppercase text-white shadow-md shadow-blue-500/20 transition-all hover:shadow-lg hover:shadow-blue-500/40 focus:opacity-[0.85] focus:shadow-none active:opacity-[0.85] active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none"
  data-ripple-light="true"
>
Edit</a>
 


</div>
@endif

</div>

</div>
        </div>



</x-app-layout>
