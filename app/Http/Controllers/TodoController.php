<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TodoController extends Controller
{
    public function index(){
        $todos=Todo::with('user')->where('user_id','=',Auth::id())->latest()->get();
        return view('todo.index',compact('todos'));
    }

    //create
    public function create(){
        return view("todo.create");
    }
       public function store(Request $request){
$request->validate([
'title'=>['required','min:8','max:40'],
'body'=>['required','min:20'],
'priority'=>['required'],
'category'=>['required']
]);


Todo::create([
'uuid'=>Str::uuid(),
'user_id'=>Auth::id(),
'title'=>$request->title,
'body'=>$request->body,
'category'=>$request->category,
'priority'=>$request->priority,
]);

return redirect(route("todo.index",'success'));

       }

//show single todo
    public function show(Todo $todo) {

        return view('todo.show',['todo'=>$todo]);
       }

    //edit
 public function edit(Todo $todo) {
  if(Auth::id()!==$todo->user_id){
    abort(403);
}

        return view('todo.edit',compact('todo'));
       }


 //update
public function update(Request $request  ,Todo $todo) {

if(Auth::id()!==$todo->user_id){
    abort(403);
} 
$request->validate([
'title'=>['required','min:8','max:40'],
'body'=>['required','min:20'],
'priority'=>['required'],
'category'=>['required']
]);


$todo->update([

'title'=>$request->title,
'body'=>$request->body,
'category'=>$request->category,
'priority'=>$request->priority,
]);

    return redirect()->route('todo.show', $todo);

       }


//delete
public function delete(Todo $todo) {
if(Auth::id()!==$todo->user_id){
    abort(403);
}
$todo->delete();

return redirect(route('todo.index'));
       }

}
