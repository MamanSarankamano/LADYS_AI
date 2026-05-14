<?php

namespace App\Models;

use App\Enums\RoleSlug;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'first_name', 'last_name', 'phone', 'status', 'discrete_mode', 'preferred_locale', 'notification_settings'])]
#[Hidden(['password', 'remember_token', 'phone'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'phone' => 'encrypted',
            'discrete_mode' => 'boolean',
            'notification_settings' => 'array',
        ];
    }

    /**
     * @return BelongsToMany<Role, $this>
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class)->withTimestamps();
    }

    public function hasRole(RoleSlug|string $slug): bool
    {
        $value = $slug instanceof RoleSlug ? $slug->value : $slug;

        return $this->roles()->where('slug', $value)->exists();
    }

    public function assignRole(RoleSlug|string $slug): void
    {
        $value = $slug instanceof RoleSlug ? $slug->value : $slug;
        $role = Role::query()->where('slug', $value)->firstOrFail();
        $this->roles()->syncWithoutDetaching([$role->id]);
    }

    public function setEmailAttribute(string $value): void
    {
        $this->attributes['email'] = strtolower(trim($value));
    }

    /**
     * @return HasOne<HealthProfile, $this>
     */
    public function healthProfile(): HasOne
    {
        return $this->hasOne(HealthProfile::class);
    }

    /**
     * @return HasMany<MenstrualCycle, $this>
     */
    public function menstrualCycles(): HasMany
    {
        return $this->hasMany(MenstrualCycle::class);
    }

    /**
     * @return HasMany<Pregnancy, $this>
     */
    public function pregnancies(): HasMany
    {
        return $this->hasMany(Pregnancy::class);
    }

    /**
     * @return HasMany<SymptomHistory, $this>
     */
    public function symptomHistories(): HasMany
    {
        return $this->hasMany(SymptomHistory::class);
    }

    /**
     * @return HasMany<AiConversation, $this>
     */
    public function aiConversations(): HasMany
    {
        return $this->hasMany(AiConversation::class);
    }

    /**
     * @return HasMany<LadysNotification, $this>
     */
    public function ladysNotifications(): HasMany
    {
        return $this->hasMany(LadysNotification::class);
    }

    /**
     * @return HasMany<PushSubscription, $this>
     */
    public function pushSubscriptions(): HasMany
    {
        return $this->hasMany(PushSubscription::class);
    }

    /**
     * @return HasMany<FcmDeviceToken, $this>
     */
    public function fcmDeviceTokens(): HasMany
    {
        return $this->hasMany(FcmDeviceToken::class);
    }

    /**
     * @return HasMany<AnonymousQuestion, $this>
     */
    public function anonymousQuestions(): HasMany
    {
        return $this->hasMany(AnonymousQuestion::class);
    }

    /**
     * @return HasMany<UserCoachingProgress, $this>
     */
    public function coachingProgress(): HasMany
    {
        return $this->hasMany(UserCoachingProgress::class);
    }

    /**
     * @return HasMany<ForumThread, $this>
     */
    public function forumThreads(): HasMany
    {
        return $this->hasMany(ForumThread::class);
    }

    /**
     * @param  array<string, bool>|null  $defaults
     * @return array<string, bool>
     */
    public function notificationPreferences(?array $defaults = null): array
    {
        $defaults ??= [
            'remind_period' => true,
            'remind_pregnancy' => true,
            'remind_vaccination' => true,
            'personalized_tips' => true,
            'health_alerts' => true,
        ];

        return array_merge($defaults, $this->notification_settings ?? []);
    }
}
