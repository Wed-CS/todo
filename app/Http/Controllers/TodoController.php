<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TodoController extends Controller
{
    public function index(){

        $todo = Todo::all();
        return view('index')->with('todos', $todo);

    }

    public function create(){
        
        return view('create');
    }

    public function details(Todo $todo){

        return view('details')->with('todos', $todo);

    }

    public function edit(Todo $todo){

        return view('edit')->with('todos', $todo);

    }
    
    public function update(Request $request, Todo $todo){

        $validated = $request->validate([
            'name' => ['required'],
            'description' => ['required'],
        ]);

        $data = $validated;

       
        $todo->name = $data['name'];
        $todo->description = $data['description'];
        $todo->save();

        session()->flash('success', 'Todo updated successfully');

        return redirect('/');

    }

    
    public function delete(Todo $todo){

        $todo->delete();

        return redirect('/');

    }

    public function store(Request $request){

        $data = $request->validate([
            'name' => 'required|string',
            'description' => ['required', 'string']
        ]);


        $todo = Todo::create([
            'name' => $data['name'],
            'description' => $data['description']
        ]);


        return redirect('/');

    }
}
