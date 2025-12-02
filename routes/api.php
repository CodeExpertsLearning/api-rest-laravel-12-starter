<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Recurso , Endpoints & Verbos

/**
 * Verbos HTTP:
 * GET: requisita um ou uma lista de recursos...
 * POST: criar um recurso...
 * PUT: atualizar um recurso completo
 * PATCH: atualizar partes de um recurso
 * DELETE: deletar um recurso
 * OPTIONS: espera os VERBOS suportado por aquele endpoint
 *
 * Recurso: Postagem(Blog)
 *
 * GET /posts
 * POST /posts
 *
 * OPTIONS /posts
 *
 * GET /posts/{id}
 * PUT /posts/{id}
 * PATCH /posts/{id}
 * DELETE /posts/{id}
 *
 */

Route::apiResource('/posts', \App\Http\Controllers\API\PostController::class);
