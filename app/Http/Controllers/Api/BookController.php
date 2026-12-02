<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\IndexBookRequest;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class BookController extends Controller
{
    public function index(IndexBookRequest $request): AnonymousResourceCollection
    {
        $perPage = (int) ($request->validated('per_page') ?? 5);

        $books = Book::available()
            ->with('user', 'shelf')
            ->when($request->validated('shelf'), fn (Builder $query, string $slug) => $query->whereRelation('shelf', 'slug', $slug))
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        return BookResource::collection($books);
    }

    public function store(StoreBookRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $validated['is_available'] = $request->has('is_available') ? $request->boolean('is_available') : true;

        $book = $request->user()->books()->create($validated);

        return (new BookResource($book->load('user', 'shelf')))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Book $book): BookResource
    {
        Gate::authorize('view', $book);

        return new BookResource($book->load('user', 'shelf'));
    }

    public function update(UpdateBookRequest $request, Book $book): BookResource
    {
        $validated = $request->validated();
        if ($request->has('is_available')) {
            $validated['is_available'] = $request->boolean('is_available');
        }

        $book->update($validated);

        return new BookResource($book->load('user', 'shelf'));
    }

    public function destroy(Book $book): Response
    {
        Gate::authorize('delete', $book);

        $book->delete();

        return response()->noContent();
    }
}
