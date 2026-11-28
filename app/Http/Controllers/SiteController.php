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

        return back()->with('success', 'Thanks! Clearverse will follow up within one business day.');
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
            'certified-documents' => [
                'title' => 'Certified Documents',
                'summary' => 'Birth, academic, and legal packets with certification notes.',
                'body' => 'Jobs track source files, certified copies, and pickup or courier details.',
                'image' => 'https://images.unsplash.com/photo-1456513080880-7d93aaa172bb?auto=format&fit=crop&w=1600&q=80',
            ],
            'website-localization' => [
                'title' => 'Website Localization',
                'summary' => 'UI strings and content with glossary enforcement.',
                'body' => 'Localization jobs store string lists, screenshots, and linguistic QA flags.',
                'image' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1600&q=80',
            ],
            'interpreting-desk' => [
                'title' => 'Interpreting Desk',
                'summary' => 'On-site and remote interpreting with booking windows.',
                'body' => 'Interpreting appointments include language pair, venue, and duration.',
                'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80',
            ],
            'technical-manuals' => [
                'title' => 'Technical Manuals',
                'summary' => 'Manuals and SOPs with termbase consistency.',
                'body' => 'Technical jobs keep revision numbers so field teams get the right version.',
                'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1600&q=80',
            ],
            'marketing-copy' => [
                'title' => 'Marketing Copy',
                'summary' => 'Campaign and product copy with tone briefs.',
                'body' => 'Marketing translations include brand voice notes and review rounds.',
                'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1600&q=80',
            ],
            'rush-turnaround' => [
                'title' => 'Rush Turnaround',
                'summary' => 'Priority deliveries with clear surcharge notes.',
                'body' => 'Rush flags reserve linguist capacity and update client ETAs immediately.',
                'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
