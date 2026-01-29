<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('edit todo ') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
  <form class="max-w-4xl flex flex-col gap-3 bg-indigo-200 p-4 rounded m-auto" action="{{ route('todo.update',$todo) }}" method="POST">
             @csrf
    @method('PATCH')
            <label for="title">
  <span class="text-sm font-medium text-gray-700"> Title </span>

  <input type="text" name="title" id="title" value="{{ $todo->title }}" class="mt-0.5 w-full rounded border-gray-300 shadow-sm sm:text-sm">
</label>
@error('title')
  <p class="text-red-600 text-sm">{{$message}}</p>

@enderror
        <label for="body">
  <span class="text-sm font-medium text-gray-700"> Notes </span>

  <textarea id="body" name="body" class="mt-0.5 w-full resize-none rounded border-gray-300 shadow-sm sm:text-sm" rows="4">
        {{ $todo->body}}

  </textarea>
</label>
@error('body')
  <p class="text-red-600 text-sm">{{$message}}</p>

@enderror
<label for="category">
  <span class="text-sm font-medium text-gray-700"> Category </span>

  <select name="category" id="category" class="mt-0.5 w-full rounded border-gray-300 shadow-sm sm:text-sm">
    <option value="">Please select</option>
    <option  value="daily life">daily life</option>
    <option value="school">school</option>
    <option value="tech">tech</option>
   
  </select>
</label>
@error('category')
  <p class="text-red-600 text-sm">{{$message}}</p>

@enderror
<label for="priority">
  <span class="text-sm font-medium text-gray-700"> Priority </span>

  <select name="priority" id="priority" class="mt-0.5  w-full rounded border-gray-300 shadow-sm sm:text-sm">
    <option value="">Please select</option>
 <option value="low" {{ $todo->priority == 'low' ? 'selected' : '' }}>Low</option>
        <option value="medium" {{ $todo->priority == 'medium' ? 'selected' : '' }}>Medium</option>
        <option value="high" {{ $todo->priority == 'high' ? 'selected' : '' }}>High</option>
    
  </select>
</label>
@error('priority')
  <p class="text-red-600 text-sm">{{$message}}</p>

@enderror

 <div class="flex gap-4 self-end">
   <a href="{{ route('todo.index') }}"
  class="middle none center mr-4 rounded-lg bg-red-500 py-3 px-6 font-sans text-xs font-bold uppercase text-white shadow-md shadow-blue-500/20 transition-all hover:shadow-lg hover:shadow-blue-500/40 focus:opacity-[0.85] focus:shadow-none active:opacity-[0.85] active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none"
  data-ripple-light="true"
>
  Cancel
</a>
<button type="submit"
  class="middle none center mr-4 rounded-lg bg-blue-500 py-3 px-6 font-sans text-xs font-bold uppercase text-white shadow-md shadow-blue-500/20 transition-all hover:shadow-lg hover:shadow-blue-500/40 focus:opacity-[0.85] focus:shadow-none active:opacity-[0.85] active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none"
  data-ripple-light="true"
>
Save</button>
 


</div> 


           </form>
        </div>
    </div>
</x-app-layout>
