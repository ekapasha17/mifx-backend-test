<?php

namespace App\Http\Controllers;

use App\BookReview;
use App\Http\Requests\PostBookReviewRequest;
use App\Http\Resources\BookReviewResource;
use Illuminate\Http\Request;

class BooksReviewController extends Controller
{
    public function __construct()
    {

    }

    public function store(int $bookId, PostBookReviewRequest $request)
    {
        $book = \App\Book::findOrFail($bookId);
        
        $bookReview = $book->reviews()->create([
            'user_id' => auth()->user()->id,
            'review' => $request->review,
            'comment' => $request->comment,
        ]);

        return new BookReviewResource($bookReview->load('user'));
    }

    public function destroy(int $bookId, int $reviewId, Request $request)
    {
        $book = \App\Book::findOrFail($bookId);
        $review = $book->reviews()->findOrFail($reviewId);
        $review->delete();
        
        return response()->json([], 204);
    }
}
