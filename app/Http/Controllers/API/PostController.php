<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\PostRequest;
use App\Http\Resources\PostCollection;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function __construct(private Post $model)
    {
    }

    public function index()
    {
        $posts = $this->model->get();

        return PostResource::collection($posts);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostRequest $request)
    {
        $data = $request->validated();

        if($data['cover']) {
            $data['cover'] = $data['cover']->store('covers', 'public');
        }

        $post = $this->model->create($data);

        return response()->json(
                $post,
                201
            );
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = $this->model->findOrFail($id)->makeVisible(['slug', 'is_featured']);

        return new PostResource($post);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostRequest $request, string $id)
    {
        $data = $request->validated();
        $post = $this->model->findOrFail($id);

        if($data['cover']) {
            $disk = Storage::disk('public');

            if($post->cover && $disk->exists($post->cover)) $disk->delete($post->cover);

            $data['cover'] = $data['cover']->store('covers', 'public');
        }

        $post->update($data);

        return response()->json($post, 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = $this->model->findOrFail($id);

        $disk = Storage::disk('public');
        if($post->cover && $disk->exists($post->cover)) $disk->delete($post->cover);

        $post->delete();

        return response()->json([], 204);
    }
}
