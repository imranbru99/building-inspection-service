<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        0 => [
            'q' => 'pre purchase home inspection buyer closing contingency',
            'a' => 'A pre-purchase inspection reviews major systems and documents defects with photos before your contingency deadline. Aperture typically delivers written reports within 24–48 hours for Seattle-area homes. Call (206) 555-0142 to schedule.',
        ],
        1 => [
            'q' => 'new construction pre drywall phase framing insulation',
            'a' => 'New construction phase inspections catch framing, moisture, and mechanical issues before finishes hide them. Book pre-drywall and final walks early with your builder so access is coordinated.',
        ],
        2 => [
            'q' => 'thermal imaging infrared moisture insulation electrical',
            'a' => 'Thermal imaging helps spot insulation gaps, moisture clues, and electrical hot spots. We use it as an add-on when visual cues or weather patterns suggest hidden issues.',
        ],
        3 => [
            'q' => 'sewer scope camera lateral pipe root clay',
            'a' => 'A sewer scope cameras the lateral line and delivers video with notes on roots, offsets, or collapses. Especially valuable on older Seattle and Tacoma properties.',
        ],
        4 => [
            'q' => 'radon screening test device lab mitigation',
            'a' => 'We place short-term radon monitors, retrieve them, and coordinate lab results so buyers know if mitigation talks should begin before closing.',
        ],
        5 => [
            'q' => 'commercial property condition pca investor lender',
            'a' => 'Commercial property condition assessments document major systems and capital planning flags for light-commercial and multi-family investors.',
        ],
        6 => [
            'q' => 'schedule quote seattle bellevue tacoma everett cost price',
            'a' => 'Call or text (206) 555-0142, use the contact form, or WhatsApp us. Inspections across Seattle, Bellevue, Tacoma, and Everett are usually available within a few business days. Pricing depends on square footage and add-ons.',
        ],
        7 => [
            'q' => 'report turnaround how long delivery photos',
            'a' => 'Most residential reports deliver within 24–48 hours with photos and prioritized findings. Rush windows are available during busy listing seasons — ask when you book.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise SEO blog post outline and intro for a building inspection company about: {$prompt}",
            'description' => "Write a compelling service description for building inspection services: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a building inspection SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this building inspection operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Aperture Home Inspect. We provide pre-purchase, new construction, thermal imaging, sewer scope, and commercial inspections across Seattle and the Puget Sound. Ask about scheduling, report turnaround, or call (206) 555-0142 for a quote.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Aperture Home Inspect assistant for a Seattle, WA building inspection company. Be concise and practical about pre-purchase inspections, new construction phases, thermal imaging, sewer scopes, radon screening coordination, commercial PCA, and scheduling. Never invent illegal claims or give engineering stamps.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are Aperture Home Inspect assistant (Seattle building inspections). Answer briefly:\n{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
