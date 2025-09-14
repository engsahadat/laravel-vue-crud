<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Throwable;

class PostController extends ApiController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $paginator = Post::query()->latest()->paginate(10);
            return $this->success(
                PostResource::collection($paginator->items()),
                'Posts list',
                200,
                [
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                ]
            );
        } catch (Throwable $e) {
            return $this->error('Failed to fetch posts', 500, ['exception' => $e->getMessage()]);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        try {
            $data = $request->validated();
            if (($data['published'] ?? false) && empty($data['published_at'])) {
                $data['published_at'] = now();
            }
            $post = Post::create($data);
            return $this->success(new PostResource($post), 'Post created', 201);
        } catch (Throwable $e) {
            return $this->error('Failed to create post', 500, ['exception' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $post = Post::findOrFail($id);
            return $this->success(new PostResource($post));
        } catch (ModelNotFoundException $e) {
            return $this->error('Post not found', 404);
        } catch (Throwable $e) {
            return $this->error('Failed to fetch post', 500, ['exception' => $e->getMessage()]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, $id)
    {
        try {
            $post = Post::findOrFail($id);
            $data = $request->validated();
            if (array_key_exists('published', $data)) {
                if ($data['published'] && empty($data['published_at'])) {
                    $data['published_at'] = now();
                }
                if (!$data['published']) {
                    $data['published_at'] = null;
                }
            }
            $post->update($data);
            return $this->success(new PostResource($post), 'Post updated');
        } catch (ModelNotFoundException $e) {
            return $this->error('Post not found', 404);
        } catch (Throwable $e) {
            return $this->error('Failed to update post', 500, ['exception' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $post = Post::findOrFail($id);
            $post->delete();
            return $this->success(null, 'Post deleted');
        } catch (ModelNotFoundException $e) {
            return $this->error('Post not found', 404);
        } catch (Throwable $e) {
            return $this->error('Failed to delete post', 500, ['exception' => $e->getMessage()]);
        }
    }
}
