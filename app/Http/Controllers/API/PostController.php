<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\PostRequest;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function __construct(private Post $model)
    {
    }

    public function index()
    {
        $posts = $this->model->get();

        return response()->json($posts, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostRequest $request)
    {
        $data = $request->validated();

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
        $post = $this->model->findOrFail($id);

        return response()->json($post, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostRequest $request, string $id)
    {
        $data = $request->validated();

        $post = $this->model->findOrFail($id);
        $post->update($data);

        return response()->json($post, 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = $this->model->findOrFail($id);
        $post->delete();

        return response()->json([], 204);
    }
}
