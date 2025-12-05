<?php

namespace App\Http\Controllers\Api; // <-- Ini bedanya, ada \Api

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    
    public function index(Request $request)
    {
        // 1. Validasi Input
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'paginate' => 'integer|min:1|max:10' // Syarat: Angka, min 1, max 10
        ]);

        // 2. Kalau Validasi Gagal, kirim pesan Error
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors'  => $validator->errors()
            ], 422);
        }

        // 3. Kalau Aman, Lanjut ambil data (Logic yang tadi)
        $paginate = $request->query('paginate', 10);
        $books = Book::paginate($paginate);

        return $this->formatResponse(true, 'Data retrieved successfully', $books);
    }
    /**
     * 2. search() berdasarkan title
     * Sesuai gambar image_ce2fca.png
     */
    public function search(Request $request)
    {
        $title = $request->query('title');
        $books = Book::where('title', 'like', '%' . $title . '%')->get();
        return response()->json($books);
    }

    /**
     * 3. filterByYear()
     * Sesuai gambar image_ce2fca.png
     */
    public function filterByYear(Request $request)
    {
        $year = $request->query('year');
        $books = Book::where('year', $year)->get();
        return response()->json($books);
    }

    /**
     * 4. filterByPublisherAndAuthor()
     * Sesuai gambar image_ce2fca.png
     */
    public function filterByPublisherAndAuthor(Request $request)
    {
        $publisher = $request->query('publisher');
        $author = $request->query('author');

        $books = Book::where('publisher', $publisher)
                     ->where('author', $author)
                     ->get();

        return response()->json($books);
    }

    public function filterByRange(Request $request)
    {
        // Ambil data 'start' dan 'end' dari URL
        $start = $request->query('start');
        $end = $request->query('end');

        // Gunakan whereBetween untuk mencari tahun di antara dua angka
        $books = Book::whereBetween('year', [$start, $end])->get();

        return response()->json($books);
    }

    public function sortByYear(Request $request)
    {
        // Ambil parameter 'order' dari URL, defaultnya 'asc' kalau kosong
        $order = $request->query('order', 'asc');

        // Pastikan order cuma bisa 'asc' atau 'desc' biar aman
        if (!in_array($order, ['asc', 'desc'])) {
            $order = 'asc';
        }

        // Ambil data buku diurutkan berdasarkan tahun
        $books = Book::orderBy('year', $order)->get();

        return response()->json($books);
    }

    /**
     * Helper buat bikin format response seragam
     */
    private function formatResponse($status, $message, $data)
    {
        return response()->json([
            'success' => $status,
            'message' => $message,
            'data'    => $data
        ]);
    }
}