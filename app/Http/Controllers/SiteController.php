<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks. Quietgrove will follow up within one business day to schedule a quiet grounds visit.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'ground-burial' => [
                'title' => 'Ground Burial',
                'summary' => 'Individual plot burial with section maps and care notes.',
                'body' => 'Quietgrove walks families through section maps so plot choice matches shade, access, and companion size before the day of burial.',
                'image' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1600&q=80',
            ],
            'memorial-garden' => [
                'title' => 'Memorial Garden Niche',
                'summary' => 'Garden niches for urns with seasonal plantings.',
                'body' => 'Memorial gardens offer a softer setting for cremated remains with plaque options and grounds care included.',
                'image' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1600&q=80',
            ],
            'marker-install' => [
                'title' => 'Marker Installation',
                'summary' => 'Stone or plaque markers ordered and set on schedule.',
                'body' => 'Marker orders track engraving proofs and set dates so families are not left waiting without updates.',
                'image' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1600&q=80',
            ],
            'perpetual-care' => [
                'title' => 'Perpetual Care Contract',
                'summary' => 'Long-term grounds care tied to the plot record.',
                'body' => 'Care contracts document mowing, seasonal plantings, and stone cleaning expectations in plain language.',
                'image' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1600&q=80',
            ],
            'graveside-ceremony' => [
                'title' => 'Graveside Ceremony',
                'summary' => 'Short guided ceremonies with seating and timing support.',
                'body' => 'Ceremonies stay intimate — we coordinate arrival windows so families have space without overlapping services.',
                'image' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=1600&q=80',
            ],
            'preneed-plot' => [
                'title' => 'Pre-Need Plot Reservation',
                'summary' => 'Reserve a plot ahead of need with map confirmation.',
                'body' => 'Pre-need reservations lock a mapped plot so families can plan without urgency on a difficult day.',
                'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
