<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\PostTagPivot;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Post::query()->with(['category', 'tags']);

        if ($term = $request->query('term')) {
            $like = '%'.addcslashes($term, '%_\\').'%';

            $query->where(function ($q) use ($like) {
                $q->where('title', 'like', $like)
                    ->orWhere('content', 'like', $like)
                    ->orWhereHas('category', fn ($catQuery) => $catQuery->where('title', 'like', $like))
                    ->orWhereHas('tags', fn ($tagQuery) => $tagQuery->where('title', 'like', $like));
            });
        }

        return PostResource::collection(
            $query->latest()->paginate($this->perPageFor($request))
        );
    }

    private function perPageFor(Request $request): int
    {
        return min(max($request->integer('per_page', 15), 1), 100);
    }

    public function store(PostRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $post = DB::transaction(function () use ($validated) {
            $attributes = $this->preparePostAttributes($validated);
            $post = Post::create($attributes);

            if (array_key_exists('tags', $validated)) {
                $this->syncTags($post, $validated['tags'] ?? []);
            }

            return $post;
        });

        $post->load(['category', 'tags']);

        return (new PostResource($post))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED); // 201
    }

    public function show(Post $post): PostResource
    {
        $post->load(['category', 'tags']);

        return new PostResource($post);
    }

    public function update(PostRequest $request, Post $post): PostResource
    {
        $validated = $request->validated();

        DB::transaction(function () use ($post, $validated) {
            $attributes = $this->preparePostAttributes($validated);
            $post->update($attributes);

            if (array_key_exists('tags', $validated)) {
                $this->syncTags($post, $validated['tags'] ?? []);
            }
        });

        return new PostResource($post->fresh(['category', 'tags']));
    }

    public function destroy(Post $post): Response
    {
        DB::transaction(function () use ($post) {
            PostTagPivot::where('post_id', $post->id)->delete();

            $post->delete();
        });

        return response()->noContent(); // 204
    }

    private function preparePostAttributes(array $validated): array
    {
        $attributes = collect($validated)
            ->except(['category', 'tags'])
            ->all();

        if (isset($validated['category'])) {
            $categoryName = trim($validated['category']);

            // Creates the category if it doesn't exist yet; use firstWhere() if categories must pre-exist
            $category = PostCategory::firstOrCreate(['title' => $categoryName]);
            $attributes['category_id'] = $category->id;
        }

        return $attributes;
    }

    private function syncTags(Post $post, array $tagNames): void
    {
        $tagIds = collect($tagNames)
            ->map(fn (string $title) => trim($title))
            ->filter()
            ->unique()
            ->map(fn (string $title) => Tag::firstOrCreate(['title' => $title])->id)
            ->all();

        $post->tags()->sync($tagIds);
    }
}
