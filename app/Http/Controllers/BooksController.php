<?php

namespace App\Http\Controllers;

use App\Book;
use App\Jobs\RetreiveBookContentsJob;
use App\Http\Requests\PostBookRequest;
use App\Http\Resources\BookResource;
use Illuminate\Http\Request;

class BooksController extends Controller
{
    public function __construct()
    {

    }

    public function index(Request $request)
    {
        $query = Book::with(['authors', 'bookContents', 'reviews']);


        if ($request->has('title') && !empty($request->title)) {
            $query->where('title', 'like', "%{$request->title}%");
        }

        if ($request->has('authors') && !empty($request->authors)) {
            $authorIds = explode(',', $request->authors);
            $query->whereHas('authors', function ($q) use ($authorIds) {
                $q->whereIn('authors.id', $authorIds);
            });
        }


        $sortColumn = $request->input('sortColumn', 'id');
        $sortDirection = in_array($request->input('sortDirection'), ['ASC', 'DESC']) ? $request->input('sortDirection') : 'ASC';

        if (in_array($sortColumn, ['title', 'published_year'])) {
            $query->orderBy($sortColumn, $sortDirection);
        } elseif ($sortColumn === 'avg_review') {
            $query->withAvg('reviews', 'review')->orderBy('reviews_avg_review', $sortDirection);
        }

        $books = $query->paginate(15);

        return BookResource::collection($books);
    }

    public function store(PostBookRequest $request)
    {
        $book = Book::create($request->only(['isbn', 'title', 'description', 'published_year', 'price']));
        $book->authors()->attach($request->authors);

        RetreiveBookContentsJob::dispatch($book);

        return new BookResource($book->load(['authors', 'bookContents', 'reviews']));
    }
}
