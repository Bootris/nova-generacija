<?php

namespace App\Filament\Concerns;

use App\Models\Post;

/**
 * Create/Edit pages of texts and activity reports. Enforced on the server, so
 * an author can never publish by tampering with the form: their records stay
 * draft or "awaiting review" and always belong to them.
 */
trait AuthorWorkflow
{
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] ??= auth()->id();

        return $this->guardStatus($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return $this->guardStatus($data);
    }

    private function guardStatus(array $data): array
    {
        $user = auth()->user();

        if (! $user->canPublish()) {
            if (! in_array($data['status'] ?? null, [Post::STATUS_DRAFT, Post::STATUS_REVIEW], true)) {
                $data['status'] = Post::STATUS_DRAFT;
            }
            unset($data['editor_note'], $data['published_at'], $data['show_on_home']);
            $data['user_id'] = $this->record?->user_id ?? $user->id;
        }

        return $data;
    }
}
