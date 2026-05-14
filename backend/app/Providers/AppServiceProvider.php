<?php

namespace App\Providers;

use App\Models\AnonymousQuestion;
use App\Models\AnonymousQuestionReply;
use App\Models\CoachingPath;
use App\Models\ForumPost;
use App\Models\ForumThread;
use App\Models\HealthCenter;
use App\Models\TestimonialComment;
use App\Models\TestimonialReaction;
use App\Models\UserCoachingProgress;
use App\Models\AiConversation;
use App\Models\AiPrediction;
use App\Models\AiRecommendation;
use App\Models\Article;
use App\Models\HealthProfile;
use App\Models\LadysNotification;
use App\Models\MenstrualCycle;
use App\Models\Pregnancy;
use App\Models\Reminder;
use App\Models\SymptomHistory;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\Video;
use App\Observers\AuditObserver;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        VerifyEmail::$createUrlCallback = function ($user) {
            return URL::temporarySignedRoute(
                'api.v1.auth.verify-email',
                Carbon::now()->addMinutes(60),
                [
                    'id' => $user->getKey(),
                    'hash' => sha1($user->getEmailForVerification()),
                ],
            );
        };

        // Limite d’index InnoDB + utf8mb4 (MySQL / WAMP).
        Schema::defaultStringLength(191);

        $audited = [
            User::class,
            MenstrualCycle::class,
            Pregnancy::class,
            HealthProfile::class,
            SymptomHistory::class,
            Article::class,
            Video::class,
            Testimonial::class,
            TestimonialComment::class,
            TestimonialReaction::class,
            AnonymousQuestion::class,
            AnonymousQuestionReply::class,
            ForumThread::class,
            ForumPost::class,
            HealthCenter::class,
            CoachingPath::class,
            UserCoachingProgress::class,
            AiConversation::class,
            AiPrediction::class,
            AiRecommendation::class,
            Reminder::class,
            LadysNotification::class,
        ];

        foreach ($audited as $modelClass) {
            $modelClass::observe(AuditObserver::class);
        }
    }
}
