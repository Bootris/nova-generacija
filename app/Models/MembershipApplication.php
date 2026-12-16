<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** "Pridruži se" form submission — the site's main call to action. */
class MembershipApplication extends Model
{
    public const STATUSES = [
        'new' => 'Nova',
        'contacted' => 'Kontaktiran',
        'joined' => 'Uključen',
        'archived' => 'Arhivirana',
    ];

    /** Keys are stored; labels come from lang files on the site and from here in the admin. */
    public const INTERESTS = [
        'volunteering' => 'Volontiranje',
        'membership' => 'Članstvo',
        'writing' => 'Pisanje za blog',
        'photo_video' => 'Foto i video',
        'social_media' => 'Društvene mreže',
        'projects' => 'Projekti',
    ];

    protected $fillable = [
        'full_name', 'email', 'phone', 'age', 'city', 'interests', 'message', 'parental_consent',
        'locale', 'status', 'admin_note', 'read_at',
    ];

    protected function casts(): array
    {
        return [
            'interests' => 'array',
            'parental_consent' => 'boolean',
            'read_at' => 'datetime',
        ];
    }

    public function isMinor(): bool
    {
        return $this->age < 18;
    }

    public function interestLabels(): string
    {
        return collect($this->interests ?? [])
            ->map(fn (string $key) => self::INTERESTS[$key] ?? $key)
            ->implode(', ');
    }
}
