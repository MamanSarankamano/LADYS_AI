<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Community;

use App\Http\Controllers\Api\V1\ApiController;
use App\Models\ForumPost;
use App\Models\ForumThread;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class ForumController extends ApiController
{
    public function indexThreads(): JsonResponse
    {
        $threads = ForumThread::query()->with('user:id,name')->withCount('posts')->orderByDesc('created_at')->limit(50)->get();

        return $this->ok($threads);
    }

    public function storeThread(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:10000'],
        ]);

        $thread = ForumThread::query()->create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'body' => $validated['body'],
        ]);

        return $this->ok($thread->load('user:id,name'), 201);
    }

    public function showThread(ForumThread $forumThread): JsonResponse
    {
        $forumThread->load(['posts.user:id,name', 'user:id,name']);

        return $this->ok($forumThread);
    }

    public function storePost(Request $request, ForumThread $forumThread): JsonResponse
    {
        if ($forumThread->is_locked) {
            return $this->error('Fil de discussion verrouillé.', 423);
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:10000'],
        ]);

        $post = ForumPost::query()->create([
            'forum_thread_id' => $forumThread->id,
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        return $this->ok($post->load('user:id,name'), 201);
    }
}
