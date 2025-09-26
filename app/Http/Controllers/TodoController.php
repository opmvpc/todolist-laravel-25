<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Auth::user()->todos()->get();

        return view("todo", [
            "todos" => $todos,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            "name" => "required|string|max:255",
        ]);

        Auth::user()->todos()->create([
            "name" => $request->name,
        ]);

        return back();
    }

    public function destroy($id)
    {
        Todo::find($id)->delete();

        return back();
    }

    public function toggleAsDone($id)
    {
        $todo = Todo::find($id);
        $todo->is_done = !$todo->is_done;
        $todo->save();

        return back();
    }
}
