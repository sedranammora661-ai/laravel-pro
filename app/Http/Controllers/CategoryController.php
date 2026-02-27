<?php

namespace App\Http\Controllers;

use App\Models\category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = category::all();
        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);
        $imageName =  time() . "." . $request->file('image')->getClientOriginalExtension();
        $request->file('image')->move(public_path('images/category'), $imageName);

        category::create([
            'title'=>$request->title,
            'image'=> $imageName
        ]);

        return redirect()->route('categories.index');
    }


    public function edit(category $category)
    {
        return view('categories.edit', compact('category'));
    }


    public function update(Request $request, category $category)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $data=[
            'title' => $request->title
        ];

        if($request->hasFile('image')) {
            $imageName =  time() . "." . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('images/category/'), $imageName);
            $data['image'] = $imageName;
        }
        $category->update($data);

        return redirect()->route('categories.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(category $category)
    {
        $category->delete();
        return redirect()->route('categories.index');
    }
}
