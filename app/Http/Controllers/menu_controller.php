<?php

namespace App\Http\Controllers;

use App\Models\menu;
use Illuminate\Http\Request;

class menu_controller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $menus = Menu::latest()
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                             ->orWhere('description', 'like', "%{$search}%")
                             ->orWhere('category', 'like', "%{$search}%");
            })
            ->get();

        return view('admin.menuadmin', compact('menus'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.createmenu');
    }


    /**
     * Store a newly created resource in storage.
     */
        public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required',
            'category' => 'required',
            'image' => 'required',
        ]);
        $imagePath = $request->file('image')->store('uploads', 'public'); // Menyimpan di storage/app/public/uploads

        
        Menu::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category' => $request->category,
            'image' => $imagePath, // Simpan path gambar
        ]);

        // Set flash message untuk notifikasi
        session()->flash('success', 'Menu created successfully');
        return redirect()->route('admin.menuadmin')->with('success', 'Menu created successfully');
    }


    /**
     * Display the specified resource.
     */
    public function show(menu $menu)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
        public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        return view('admin.editmenu', compact('menu'));
    }


    /**
     * Update the specified resource in storage.
     */
        public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required',
            'category' => 'required',
            'image' => 'required',
        ]);

        $imagePath = $request->file('image')->store('uploads', 'public'); // Menyimpan di storage/app/public/uploads
        Menu::findOrFail($id)->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category' => $request->category,
            'image' => $imagePath, // Simpan path gambar
        ]);
   

        // Set flash message untuk notifikasi
        session()->flash('success', 'Menu updated successfully');
        return redirect()->route('admin.menuadmin')->with('success', 'Menu updated successfully');
    }


    /**
     * Remove the specified resource from storage.
     */
        public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->delete();

        // Set flash message untuk notifikasi
        session()->flash('success', 'Menu deleted successfully');
        return redirect()->route('admin.menuadmin')->with('success', 'Menu deleted successfully');
    }

}
