<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Name;

class NameController extends Controller
{
    public function index()
    {
        $names = Name::orderBy('created_at', 'desc')->get();
        
        return view('CRUDPage', compact('names'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        
        Name::create([
            'name' => $request->name
        ]);
        
        return redirect()->route('names.index')->with('success', 'Name added successfully!');
    }
    
    public function destroy($id)
    {
        $name = Name::findOrFail($id);
        $name->delete();
        
        return redirect()->route('names.index')->with('success', 'Name deleted successfully!');
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        
        $name = Name::findOrFail($id);
        $name->update([
            'name' => $request->name
        ]);
        
        return redirect()->route('names.index')->with('success', 'Name updated successfully!');
    }
}
