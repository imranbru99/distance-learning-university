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

        return back()->with('success', 'Thanks! Farlink will follow up within one business day.');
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
            'distance-admissions' => [
                'title' => 'Distance Admissions',
                'summary' => 'Application intake with starter kit dispatch queue.',
                'body' => 'Farlink admissions desks log identity checks and kit SKUs on one ERP application record.',
                'image' => 'https://images.unsplash.com/photo-1523050854058-704cddac0c0e?auto=format&fit=crop&w=1600&q=80',
            ],
            'mailed-study-modules' => [
                'title' => 'Mailed Study Modules',
                'summary' => 'Printed units with return envelopes and tutor marking.',
                'body' => 'Module shipments store tracking numbers and return scan dates advisers use before credit awards.',
                'image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80',
            ],
            'regional-study-centers' => [
                'title' => 'Regional Study Centers',
                'summary' => 'Front Range drop-in tutorials and scanning desks.',
                'body' => 'Center jobs track room bookings, tutor rosters, and learner check-ins sponsors expect.',
                'image' => 'https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80',
            ],
            'proctored-exams' => [
                'title' => 'Proctored Exams',
                'summary' => 'In-center and remote proctor windows with accommodations.',
                'body' => 'Exam cases attach to the same profile advising and registrars reference.',
                'image' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80',
            ],
            'distance-advising' => [
                'title' => 'Distance Advising',
                'summary' => 'Phone and video advising with degree maps.',
                'body' => 'Advising workflows gate graduation holds so learners see one consolidated status page.',
                'image' => 'https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80',
            ],
            'workforce-pathways' => [
                'title' => 'Workforce Pathways',
                'summary' => 'Employer-sponsored certificates and apprenticeship bridges.',
                'body' => 'Workforce enrollments stack toward degrees when learners complete pathway modules.',
                'image' => 'https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
