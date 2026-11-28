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

        return back()->with('success', 'Thanks! Presslane will follow up within one business day.');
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
            'digital-short-run' => [
                'title' => 'Digital Short Run',
                'summary' => 'Quick color prints with soft-proof approval.',
                'body' => 'Presslane stages digital slots so small runs leave with signed proofs.',
                'image' => 'https://images.unsplash.com/photo-1562654501-a0ccc0fc3fb1?auto=format&fit=crop&w=1600&q=80',
            ],
            'offset-campaign' => [
                'title' => 'Offset Campaign',
                'summary' => 'Longer runs with plate sets and densitometer checks.',
                'body' => 'Offset jobs lock ink densities and paper lots before make-ready.',
                'image' => 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&w=1600&q=80',
            ],
            'large-format' => [
                'title' => 'Large Format',
                'summary' => 'Banners, posters, and wraps with substrate notes.',
                'body' => 'Large-format tickets log substrate lots and laminate choices.',
                'image' => 'https://images.unsplash.com/photo-1586281380349-632531db7ed4?auto=format&fit=crop&w=1600&q=80',
            ],
            'packaging-print' => [
                'title' => 'Packaging Print',
                'summary' => 'Boxes and sleeves with dieline revisions on file.',
                'body' => 'Packaging print keeps dielines and glue specs on the job ticket.',
                'image' => 'https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=1600&q=80',
            ],
            'bindery-finish' => [
                'title' => 'Bindery Finish',
                'summary' => 'Cut, fold, stitch, and score with finish recipes.',
                'body' => 'Bindery finishes document trim sizes before delivery.',
                'image' => 'https://images.unsplash.com/photo-1626785774573-4b7993143464?auto=format&fit=crop&w=1600&q=80',
            ],
            'rush-reprint' => [
                'title' => 'Rush Reprint',
                'summary' => 'Same-week reprints from archived tickets.',
                'body' => 'Rush reprints pull prior proofs so color matches the last approved run.',
                'image' => 'https://images.unsplash.com/photo-1503694978374-8a2fa686963a?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
