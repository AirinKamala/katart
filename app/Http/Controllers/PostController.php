<?php

namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
     $produk = Post::all();
     return view('admin.dashboard', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.dashboard');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:80',
            'content' => 'required',
            'foto' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg|max:2048',
        ],
        [

            'title.required' => 'Judul wajib diisi',
            'title.max' => 'Judul maksimal 80 karakter',
            'content.required' => 'Deskripsi lukisan wajib diisi',
            'foto.image'=> 'File harus berbentuk file image',
            'foto.mimes' => 'File ekstensi hanya bisa jpg, png, jpeg,gif, svg'
        ]);

        if(!empty($request->foto)) {
            $filename = 'foto-'.uniqid().'.'.request()->foto->extension();
            $request->foto->move(public_path('images'), $filename);
        } else {
            $filename = 'nophoto.jpg';
        }

        Post::create([
            'title'=> $request->title,
            'content'=> $request->content,
            'foto'=> $request->foto,
        ]);
        return redirect()->route('admin.dashboard');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
