<?php

declare(strict_types=1);

namespace App\Domains\ArtificialIntelligence\Services;

use App\Models\AiConversation;
use App\Models\Article;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

final class AiAssistantGateway
{
    /**
     * @return array{reply: string, risk_level: string, detected_symptoms: array<string, mixed>, conversation_id: int, source: string}
     */
    public function chat(User $user, string $message, ?string $locale = null): array
    {
        $locale ??= $user->preferred_locale ?? 'fr';
        $analysis = $this->analyzeSymptoms($message);

        $conversation = AiConversation::query()->create([
            'user_id' => $user->id,
            'risk_level' => $analysis['risk_level'],
            'detected_symptoms' => $analysis['symptoms'],
        ]);

        $key = config('services.openai.key');
        if (is_string($key) && $key !== '') {
            $reply = $this->callOpenAi($message, $locale, $analysis, $key);
            $source = 'openai';
        } else {
            $reply = $this->fallbackReply($message, $locale, $analysis);
            $source = 'local_rules';
        }

        return [
            'reply' => $reply,
            'risk_level' => $analysis['risk_level'],
            'detected_symptoms' => $analysis['symptoms'],
            'conversation_id' => $conversation->id,
            'source' => $source,
        ];
    }

    /**
     * @return array{risk_level: string, symptoms: array<string, mixed>}
     */
    private function analyzeSymptoms(string $message): array
    {
        $lower = Str::lower($message);
        $symptoms = [];
        $risk = 'low';

        $urgent = ['hémorragie', 'hemorragie', 'perte de conscience', 'fièvre très élevée', 'douleur insupportable', 'pas de mouvements bébé'];
        foreach ($urgent as $needle) {
            if (str_contains($lower, $needle)) {
                $symptoms['urgent_keyword'] = $needle;
                $risk = 'critical';
                break;
            }
        }

        if ($risk !== 'critical') {
            $medium = ['odeur', 'fièvre', 'douleur forte', 'grossesse', 'ist', 'infection'];
            foreach ($medium as $needle) {
                if (str_contains($lower, $needle)) {
                    $symptoms['context'][] = $needle;
                    $risk = 'medium';
                }
            }
        }

        return ['risk_level' => $risk, 'symptoms' => $symptoms];
    }

    /**
     * @param  array{risk_level: string, symptoms: array<string, mixed>}  $analysis
     */
    private function callOpenAi(string $message, string $locale, array $analysis, string $apiKey): string
    {
        $model = config('ladys.ai.openai_model', 'gpt-4o-mini');
        $system = (string) config('ladys.ai.system_prompt');

        $system .= "\nNiveau de risque heuristique détecté : {$analysis['risk_level']}.";

        $response = Http::withToken($apiKey)
            ->timeout(45)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => $system],
                    ['role' => 'user', 'content' => "Langue préférée : {$locale}\n\n".$message],
                ],
            ]);

        if (! $response->successful()) {
            return $this->fallbackReply($message, $locale, $analysis);
        }

        $text = data_get($response->json(), 'choices.0.message.content');

        return is_string($text) && $text !== '' ? $text : $this->fallbackReply($message, $locale, $analysis);
    }

    /**
     * @param  array{risk_level: string, symptoms: array<string, mixed>}  $analysis
     */
    private function fallbackReply(string $message, string $locale, array $analysis): string
    {
        $disclaimer = ' Ceci ne remplace pas un avis médical ; consultez un professionnel de santé en cas de doute.';

        if ($analysis['risk_level'] === 'critical') {
            return ($locale === 'fr'
                ? 'Les symptômes évoqués peuvent correspondre à une urgence. Rendez-vous immédiatement aux urgences ou appelez les numéros d’urgence locaux.'
                : 'Please seek emergency care now.').$disclaimer;
        }

        $slug = Article::query()->where('is_valid', true)->inRandomOrder()->value('slug');

        $base = $locale === 'fr'
            ? 'Merci pour votre message. Voici des pistes éducatives générales : hydratez-vous, reposez-vous, et notez vos symptômes pour en parler à une sage-femme ou un médecin.'
            : 'Thank you for your message. Please rest, stay hydrated, and discuss your symptoms with a qualified clinician.';

        if ($slug !== null) {
            $base .= $locale === 'fr'
                ? " Vous pouvez aussi consulter un article validé (slug : {$slug}) dans la bibliothèque."
                : " You may also read a validated article in the library (slug: {$slug}).";
        }

        return $base.$disclaimer;
    }
}
