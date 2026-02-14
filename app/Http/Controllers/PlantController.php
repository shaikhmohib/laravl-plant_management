<?php

namespace App\Http\Controllers;
use App\Models\Plant;
use Illuminate\Http\Request;

class PlantController extends Controller
{
    public function index()
{
    $plants = Plant::all();
    return view('index', compact('plants'));
}

public function create()
{
    return view('create');
}
public function store(Request $request)
{  $data = $request->all();

    if ($request->hasFile('image')) {
        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('plant_images'), $imageName);
        $data['image'] = $imageName;
    }

    Plant::create($data);
    return redirect('/');
}
public function edit($id)
{
    $plant = Plant::find($id);
    return view('edit', compact('plant'));
}
public function update(Request $request, $id)
{
     $plant = Plant::find($id);
    $data = $request->all();

    if ($request->hasFile('image')) {
        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('plant_images'), $imageName);
        $data['image'] = $imageName;
    }

    $plant->update($data);
    return redirect('/');
}
public function destroy($id)
{
    Plant::find($id)->delete();
    return redirect('/');
}
}
