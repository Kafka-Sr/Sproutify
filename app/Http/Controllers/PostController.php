<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Firebase\Auth\Token\Exception\InvalidToken;

class PostController extends Controller
{
    public function index()
    {
        $database = App::make('firebase.database');
        $posts = $database->getReference('posts')->getValue();

        return view('dashboard', ['posts' => $posts]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required',
            'content' => 'required',
            'image'   => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Image validation
        ]);

        $database = App::make('firebase.database');
        
        // Upload the image to Firebase Storage if exists
        $imageUrl = '';
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('public/images', $imageName);

            // Upload to Firebase Storage
            $storage = App::make('firebase.storage');
            $storageRef = $storage->getBucket()->upload(fopen(storage_path('app/' . $imagePath), 'r'), [
                'name' => 'posts/images/' . $imageName
            ]);

            // Get the image URL
            $imageUrl = $storageRef->signedUrl();
        }

        // Store post data in Firebase Realtime Database
        $database->getReference('posts')->push([
            'title'      => $request->input('title'),
            'content'    => $request->input('content'),
            'author'     => Session::get('user.email'),
            'created_at' => now()->toDateTimeString(),
            'imageUrl'   => $imageUrl, // Store the image URL
        ]);

        return redirect()->route('dashboard')->with('success', 'Postingan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $database = App::make('firebase.database');
        $post = $database->getReference('posts/' . $id)->getValue();
        
        return view('posts.edit', ['post' => $post, 'id' => $id]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'   => 'required',
            'content' => 'required',
            'image'   => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $database = App::make('firebase.database');
        
        // Upload the image if a new one is provided
        $imageUrl = $request->input('existing_image'); // Default to the existing image URL
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('public/images', $imageName);

            // Upload to Firebase Storage
            $storage = App::make('firebase.storage');
            $storageRef = $storage->getBucket()->upload(fopen(storage_path('app/' . $imagePath), 'r'), [
                'name' => 'posts/images/' . $imageName
            ]);

            // Get the image URL
            $imageUrl = $storageRef->signedUrl();
        }

        // Update the post in Firebase Realtime Database
        $database->getReference('posts/' . $id)->update([
            'title'      => $request->input('title'),
            'content'    => $request->input('content'),
            'imageUrl'   => $imageUrl, // Updated image URL
            'updated_at' => now()->toDateTimeString(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Postingan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $database = App::make('firebase.database');
        $database->getReference('posts/' . $id)->remove();

        return redirect()->route('dashboard')->with('success', 'Postingan berhasil dihapus.');
    }
}
