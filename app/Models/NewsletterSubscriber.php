<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Stored locally until a mailing service (MailerLite / Brevo) is chosen —
 * the admin exports the active list as CSV for import there.
 */
class NewsletterSubscriber extends Model
{
    protected $fillable = ['email', 'locale', 'token', 'unsubscribed_at'];

    protected function casts(): array
    {
        return [
            'unsubscribed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (NewsletterSubscriber $subscriber) {
            $subscriber->token = $subscriber->token ?: Str::random(48);
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('unsubscribed_at');
    }
}
