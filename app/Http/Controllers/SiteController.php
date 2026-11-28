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

        return back()->with('success', 'Thanks! Aperture Home Inspect will follow up within one business day.');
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
            'pre-purchase' => [
                'title' => 'Pre-Purchase Home Inspection',
                'summary' => 'Full-system inspections with photo reports for buyers navigating Seattle closings.',
                'body' => 'Aperture walks roof, structure, envelope, electrical, plumbing, HVAC, and safety devices, then delivers a prioritized report agents and buyers can act on before contingency deadlines.',
                'image' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1600&q=80',
            ],
            'new-construction' => [
                'title' => 'New Construction Phases',
                'summary' => 'Pre-drywall, pre-stucco, and final walkthroughs for custom and speculative builds.',
                'body' => 'Catch framing, insulation, and mechanical issues before finishes hide them. Ideal for Eastside custom homes and Tacoma infill projects that need third-party eyes at each milestone.',
                'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80',
            ],
            'thermal-imaging' => [
                'title' => 'Thermal Imaging Scan',
                'summary' => 'Infrared scans for moisture clues, insulation gaps, and electrical hot spots.',
                'body' => 'We pair calibrated thermal cameras with moisture meters to flag anomalies that visual inspections alone can miss — especially useful in rainy Puget Sound winters.',
                'image' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1600&q=80',
            ],
            'sewer-scope' => [
                'title' => 'Sewer Scope Inspection',
                'summary' => 'Camera inspection of lateral lines with video delivery for buyers and sellers.',
                'body' => 'Older Seattle laterals and root-prone clay lines deserve a camera before closing. We deliver video, footage timestamps, and clear notes on defects or cleanouts.',
                'image' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=1600&q=80',
            ],
            'radon-screening' => [
                'title' => 'Radon Screening Coordination',
                'summary' => 'Short-term radon device placement and lab coordination for buyer contingencies.',
                'body' => 'We place and retrieve short-term radon monitors, coordinate lab analysis, and explain results so buyers know whether mitigation conversations should start.',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80',
            ],
            'commercial-pca' => [
                'title' => 'Commercial Property Condition',
                'summary' => 'Light-commercial PCA-style walkthroughs for investors and lenders.',
                'body' => 'Document major systems, remaining useful life notes, and capital planning flags for small offices, retail bays, and multi-family shells across the Sound.',
                'image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
