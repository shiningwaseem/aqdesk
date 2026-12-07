<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Question;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $query = Question::query()
            ->where('status', 'published')
            ->with([
                'user',
                'category',
                'tags',
            ])
            ->withCount('answers')
            ->latest();

        if ($request->filled('q')) {
            $search = trim($request->q);

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('body', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('tag')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('slug', $request->tag);
            });
        }

        $questions = $query
            ->paginate(10)
            ->withQueryString();

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $tags = Tag::orderBy('name')->get();

        return view(
            'questions.index',
            compact('questions', 'categories', 'tags')
        );
    }

    public function create()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $tags = Tag::orderBy('name')->get();

        return view(
            'questions.create',
            compact('categories', 'tags')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'min:10',
                'max:255',
            ],

            'category_id' => [
                'required',
                Rule::exists('categories', 'id')
                    ->where(fn ($query) =>
                        $query->where('is_active', true)
                    ),
            ],

            'body' => [
                'required',
                'string',
                'min:20',
                'max:10000',
            ],

            'tags' => [
                'required',
                'array',
                'min:1',
                'max:5',
            ],

            'tags.*' => [
                'required',
                'integer',
                'distinct',
                'exists:tags,id',
            ],
        ]);

        $baseSlug = Str::slug($validated['title']);

        if ($baseSlug === '') {
            $baseSlug = 'question';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (Question::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $question = Question::create([
            'user_id' => $request->user()->id,
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'body' => $validated['body'],
            'status' => 'published',
            'views' => 0,
        ]);

        $question->tags()->sync($validated['tags']);

        return redirect()
            ->route('questions.show', $question)
            ->with('success', 'Your question has been published successfully.');
    }

    public function show(Question $question)
    {
        if ($question->status !== 'published') {
            $user = auth()->user();

            if (
                !$user ||
                (
                    $question->user_id !== $user->id &&
                    !$user->isAdmin()
                )
            ) {
                abort(404);
            }
        }

        // Increase question view count
        $question->increment('views');

        // Refresh first so latest view count is available
        $question->refresh();

        // Then load relationships and answer vote counts
        $question->load([
            'user',
            'category',
            'tags',

            'answers' => function ($query) {
                $query
                    ->with('user')
                    ->withCount('votes')
                    ->latest();
            },
        ]);

        $votedAnswerIds = [];

        if (auth()->check()) {
            $votedAnswerIds = auth()
                ->user()
                ->answerVotes()
                ->whereIn(
                    'answer_id',
                    $question->answers->pluck('id')
                )
                ->pluck('answer_id')
                ->toArray();
        }

        return view(
            'questions.show',
            compact('question', 'votedAnswerIds')
        );
    }

    public function mine(Request $request)
    {
        $questions = $request
            ->user()
            ->questions()
            ->with(['category', 'tags'])
            ->withCount('answers')
            ->latest()
            ->paginate(10);

        return view(
            'questions.mine',
            compact('questions')
        );
    }
}