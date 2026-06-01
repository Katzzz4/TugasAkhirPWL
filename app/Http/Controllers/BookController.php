<?php

namespace App\Http\Controllers;

use App\Exports\BookExport;
use App\Imports\BookImport;
use App\Models\Book;
use App\Models\Bookshelf;
use Barryvdh\DomPDF\Facade\Pdf;
// use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;
// use Barryvdh\DomPDF\PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');

        $books = Book::when($search, function ($query) use ($search) {
            return $query->where('title', 'like', "%{$search}%")
                ->orWhere('author', 'like', "%{$search}%");
        })->get();

        $data['books'] = $books;

        return view('books.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['bookshelves'] = Bookshelf::pluck('name', 'id');
        return view('books.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'year' => 'required|integer|digits:4|min:1900|max:' . (date('Y')),
            'publisher' => 'required|max:255',
            'city' => 'required|max:255',
            'cover' => 'required|image',
            'bookshelf_id' => 'required',
        ]);

        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->storeAs(
                'cover_buku/',
                'cover_buku_' . time() . '.' . $request->file('cover')->extension(),
                'public'
            );
            $validated['cover'] = basename($path);
        }

        Book::create($validated);

        $notification = array(
            'message' => 'Data Berhasil diSimpan',
            'alert-type' => 'success'
        );

        if ($request->save) {
            return redirect()->route('book.index')->with($notification);
        }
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
        $data['book'] = Book::findOrFail($id);
        $data['bookshelves'] = Bookshelf::pluck('name', 'id');
        return view('books.update', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'year' => 'required|integer|digits:4|min:1900|max:' . (date('Y')),
            'publisher' => 'required|max:255',
            'city' => 'required|max:255',
            'cover' => 'required|image',
            'bookshelf_id' => 'required',
        ]);

        $book = Book::find($id);
        if ($request->hasFile('cover')) {
            if ($book->cover != null) {
                Storage::delete('storage/cover_buku/' . $book->cover);
            }
            $path = $request->file('cover')->storeAs(
                'cover_buku/',
                'cover_buku_' . time() . '.' . $request->file('cover')->extension(),
                'public'
            );
            $validated['cover'] = basename($path);
        }

        Book::where('id', $id)->update($validated);

        $notification = array(
            'message' => 'Data Berhasil diSimpan',
            'alert-type' => 'success'
        );

        if ($request->save) {
            return redirect()->route('book.index')->with($notification);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function print()
    {
        $data['books'] = Book::all();

        $pdf = Pdf::loadView('books.print', $data);

        return $pdf->download('daftar_buku.pdf');
    }

    public function export()
    {
        return Excel::download(new BookExport, 'Data_Buku.xlsx');
    }

    public function import(Request $excel)
    {
        $excel->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new BookImport, $excel->file('file'));

        $notification = array(
            'message' => 'Import data berhasil dilakukan',
            'alert-type' => 'succes'
        );

        return redirect()->route('book.index')->with($notification);
    }
}
