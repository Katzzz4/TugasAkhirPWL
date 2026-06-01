<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class APIController extends Controller
{
    public function contohAPI(){
        return "helo steve";
    }

    public function login(Request $req)
    {
        $user = User::where('email', $req->email)->first();

        if (!$user || !Hash::check($req->password, $user->password)) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 401);
        }

        $token = $user->createToken('token-name')->plainTextToken;

        return response()->json([
            'message'   => 'success',
            'user'      => $user,
            'token'     => $token
            ], 200);
    }

    public function books()
    {
        try {
            $books = Book::all();
            return response()->json([
                'message'   => 'success',
                'books'      => $books,
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Request failed'
            ], 401);
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:150',
            'year' => 'required|digits:4|integer|min:1900|max:'.(date('Y')),
            'publisher' => 'required|max:100',
            'city' => 'required|max:75',
            'cover' => 'nullable|image',
            'bookshelf_id' => 'required',
        ]);

        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->storeAs(
                'public/cover_buku', 
                'cover_buku_'.time() . '.' . $request->file('cover')->extension()
            );
            $validated['cover'] = basename($path);
        }

        $book = Book::create($validated);

        return response()->json([
            'message'   => 'buku berhasil ditambahkan',
            'book'      => $book,
        ], 200);
    }


    public function update(Request $request, string $id)
    {
        $book = Book::find($id);

        if($request->method() == 'PUT') {
            $validated = $request->validate([
                'title' => 'required|max:255',
                'author' => 'required|max:150',
                'year' => 'required|digits:4|integer|min:1900|max:'.(date('Y')),
                'publisher' => 'required|max:100',
                'city' => 'required|max:75',
                'quantity' => 'required|numeric',
                'bookshelf_id' => 'required',
                'cover' => 'nullable|image',
            ]);
        } else {
            $validated = $request->validate([
                'title' => 'sometimes|required|max:255',
                'author' => 'sometimes|required|max:150',
                'year' => 'sometimes|required|digits:4|integer|min:1900|max:'.(date('Y')),
                'publisher' => 'sometimes|required|max:100',
                'city' => 'sometimes|required|max:75',
                'quantity' => 'sometimes|required|numeric',
                'bookshelf_id' => 'sometimes|required',
                'cover' => 'nullable|image',
            ]);
        }

        if ($request->hasFile('cover')) {
            if($book->cover != null){
                Storage::delete('public/cover_buku/'.$request->old_cover);
            }
            
            $path = $request->file('cover')->storeAs(
                'public/cover_buku', 
                'cover_buku_'.time() . '.' . $request->file('cover')->extension()
            );
            $validated['cover'] = basename($path);
        }

        Book::where('id', $id)
                ->update($validated);

        $res = Book::find($id);
        
        return response()->json([
            'message'   => 'buku berhasil diubah',
            'book'      => $res,
        ], 200);
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        if($book->cover != null){
            Storage::delete('public/cover_buku/'.$book->cover);
        }
        
        $book->delete();

        return response()->json([
            'message'   => 'buku berhasil dihapus',
        ], 200);
    }

}
