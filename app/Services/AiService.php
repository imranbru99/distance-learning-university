<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'distance learning university denver mailed modules',
            'a' => 'Farlink Distance University offers mailed modules and tracked admissions kits across the Front Range.',
        ],
        [
            'q' => 'regional study centers aurora boulder',
            'a' => 'Regional study centers provide drop-in tutorials and scanning desks in Denver metro communities.',
        ],
        [
            'q' => 'proctored exams remote in center',
            'a' => 'Proctored exams schedule in-center and remote windows with accommodation flags on the learner record.',
        ],
        [
            'q' => 'distance advising phone video degree map',
            'a' => 'Distance advising logs phone and video sessions with shared degree maps.',
        ],
        [
            'q' => 'workforce pathway employer certificate',
            'a' => 'Workforce pathways run employer-sponsored certificates that stack toward degrees.',
        ],
        [
            'q' => 'mailed module return envelope tutor marked',
            'a' => 'Mailed modules include return envelopes; tutor marks post to the ERP transcript.',
        ],
        [
            'q' => 'lakewood aurora boulder front range',
            'a' => 'We serve Denver, Aurora, Boulder, Lakewood, and nearby Front Range communities.',
        ],
        [
            'q' => 'whatsapp request distance admissions kit',
            'a' => 'Message Farlink on WhatsApp or call (303) 555-4603 to request a distance admissions kit.',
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
            'blog' => "Write a concise SEO blog post outline and intro for an asbestos testing laboratory about: {$prompt}",
            'description' => "Write a compelling service description for asbestos testing / lab analysis: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for an asbestos testing SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this asbestos testing / lab operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Farlink Distance University. We help Front Range learners with distance admissions, mailed modules, regional centers, exams, advising, and workforce pathways. Ask about a kit — or call (303) 555-4603.';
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
                        'content' => 'You are the Farlink Distance University assistant for a Denver, CO distance-learning university. Be concise about admissions kits, mailed modules, regional centers, proctored exams, advising, and workforce pathways. Never invent guaranteed credential outcomes.',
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
                            ['text' => "You are the Farlink Distance University assistant for a Denver, CO distance-learning university. Be concise about admissions kits, mailed modules, regional centers, proctored exams, advising, and workforce pathways. Never invent guaranteed credential outcomes.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
