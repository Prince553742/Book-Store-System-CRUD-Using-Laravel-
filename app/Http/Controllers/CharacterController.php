<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\charac;

class CharacterController extends Controller
{
    public function create() {
        return view('create');
    }

    public function store(Request $request) {
        charac::create([
            'name'=>$request->name,
            'power'=>$request->power,
            'universe'=>$request->universe,
        ]);
        return redirect('/');
    }

    public function index() {
        $characs = charac::all();
        return view('welcome', compact('characs'));
    }

    public function edit($id) {
        $charac = charac::findOrFail($id); 
        return view('edit', compact('charac'));
    }

    public function update(Request $request, $id) {
        $charac = charac::findOrFail($id);
        $charac->update([
            'name' => $request->name,
            'power' => $request->power,
            'universe' => $request->universe,
        ]);
        return redirect('/');
    }

    public function destroy($id) {
        $charac = charac::findOrFail($id); 
        $charac->delete();
        return redirect('/');
    }
}
