<?php

namespace App\Http\Controllers;

use App\Models\blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Blog_controller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = blog::query(); // Start with a query builder instance

        // Apply filter if search parameter is present
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Paginate the query result
        $blogs = $query->latest()->paginate(4); 

        return view('blog', compact('blogs')); 
    }

    //index blog admin
    public function indexadmin(Request $request)
    {
        $search = $request->input('search');
        $blogs = blog::latest()
            ->when($search, function ($query, $search) {
                return $query->where('title', 'like', "%{$search}%")
                             ->orWhere('slug', 'like', "%{$search}%");
            })
            ->get();

         $userRole = Auth::user()->role;

    if ($userRole === 'admin') {
        return view('admin.blogadmin', compact('blogs'));
    } elseif ($userRole === 'content_creator') {
        return view('content.blogcontent', compact('blogs'));
    }

    return redirect('/login')->withErrors(['access_denied' => 'Akses ditolak.']);

        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.createblog');
    }

    /**
     * Store a newly created resource in storage.
     */
     public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'slug' => 'required',
            'body' => 'required',
            'image' => 'required',
        ]);
        $imagePath = $request->file('image')->store('imgblog', 'public'); // Menyimpan di storage/app/public/uploads

        
        blog::create([
            'title' => $request->title,
            'slug' => $request->slug,            
            'body' => $request->body,
            'image' => $imagePath, // Simpan path gambar
        ]);

        // Set flash message untuk notifikasi
        session()->flash('success', 'blog created successfully');
        return redirect()->route('admin.blogadmin')->with('success', 'blog created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(blog $blog, $id)
    {
    // Ambil 5 blog terbaru
    $lates = blog::latest()->take(5)->get();

    // Ambil data blog berdasarkan id
    $data = blog::findOrFail($id);

    // Kirim data ke view
    return view('single', compact('data', 'lates'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $blog = blog::findOrFail($id);
        return view('admin.editblog', compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        
        $request->validate([
            'title' => 'required',
            'slug' => 'required',
            'body' => 'required',
            'image' => 'required',
        ]);
        
        $imagePath = $request->file('image')->store('imgblog', 'public'); // Menyimpan di storage/app/public/uploads

        
        blog::findOrFail($id)->update([
            'title' => $request->title,
            'slug' => $request->slug,            
            'body' => $request->body,
            'image' => $imagePath, // Simpan path gambar
        ]);

        // Set flash message untuk notifikasi
        session()->flash('success', 'blog created successfully');
        return redirect()->route('admin.blogadmin')->with('success', 'blog created successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
     public function destroy($id)
    {
        $menu = blog::findOrFail($id);
        $menu->delete();

        // Set flash message untuk notifikasi
        session()->flash('success', 'blog deleted successfully');
        return redirect()->route('admin.blogadmin')->with('success', 'blog deleted successfully');
    }

}
