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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Restaurant Budget',
                'category' => 'Restaurant',
                'blurb' => 'Budget name, Period, Planned, Budget note, Table, Sequence',
                'body' => 'Cedardesk records Restaurant Budget for Restaurant Budget in Buenos Aires.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Restaurant Budget',
                'category' => 'Restaurant',
                'blurb' => 'Guest, Favourite dish, Usual covers, Guest note, Phone, Channel',
                'body' => 'Cedardesk records Accounts · Restaurant Budget for Restaurant Budget in Buenos Aires.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Cedardesk',
                'category' => 'Restaurant',
                'blurb' => 'Money record, Due, Tax, Receipt sent, Approved, Money note',
                'body' => 'Cedardesk records Money · Cedardesk for Restaurant Budget in Buenos Aires.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Buenos Aires',
                'category' => 'Restaurant',
                'blurb' => 'Person, Hourly rate, Active, Review, Badge, Language',
                'body' => 'Cedardesk records Crew · Buenos Aires for Restaurant Budget in Buenos Aires.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Restaurant Budget',
                'category' => 'Restaurant',
                'blurb' => 'Supplier, Last cost, Lead days, Preferred, Minimum order, Tax number',
                'body' => 'Cedardesk records Suppliers · Restaurant Budget for Restaurant Budget in Buenos Aires.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Cedardesk',
                'category' => 'Restaurant',
                'blurb' => 'Entry, Location, Closed, Witness, Cost impact, Visible to the team',
                'body' => 'Cedardesk records Diary · Cedardesk for Restaurant Budget in Buenos Aires.',
                'image' => '',
            ],
        ];
    }
}
