<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookmarkRequest;
use App\Http\Requests\UpdateBookmarkRequest;
use App\Http\Resources\BookmarkResource;
use App\Models\Bookmark;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class BookmarkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResource
    {
        $bookmarks = Auth::user()->bookmarks()->latest()->paginate();

        return BookmarkResource::collection($bookmarks);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookmarkRequest $request): JsonResponse
    {
        $bookmark = Auth::user()->bookmarks()->create($request->validated());

        return new BookmarkResource($bookmark)->response()->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Bookmark $bookmark): JsonResource
    {
        Gate::authorize('view', $bookmark);

        return new BookmarkResource($bookmark);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBookmarkRequest $request, Bookmark $bookmark): JsonResource
    {
        Gate::authorize('update', $bookmark);

        $bookmark->update($request->validated());

        return new BookmarkResource($bookmark);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bookmark $bookmark): JsonResponse
    {
        Gate::authorize('delete', $bookmark);

        $bookmark->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
