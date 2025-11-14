<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ApplicationDraft extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'form_data',
        'current_step',
        'expires_at',
    ];

    protected $casts = [
        'form_data' => 'array',
        'expires_at' => 'datetime',
    ];

    /**
     * Check if draft has expired
     */
    public function isExpired(): bool
    {
        return $this->expires_at < now();
    }

    /**
     * Extend expiration by days
     */
    public function extend(int $days = 30): void
    {
        $this->expires_at = now()->addDays($days);
        $this->save();
    }

    /**
     * Save form data for a specific step
     */
    public function saveStep(int $step, array $data): void
    {
        $formData = $this->form_data ?? [];
        $formData["step_{$step}"] = $data;
        
        $this->form_data = $formData;
        $this->current_step = $step;
        $this->expires_at = now()->addDays(30);
        $this->save();
    }

    /**
     * Get data for a specific step
     */
    public function getStepData(int $step): ?array
    {
        return $this->form_data["step_{$step}"] ?? null;
    }

    /**
     * Get completion percentage
     */
    public function getCompletionPercentage(): int
    {
        return (int) (($this->current_step / 4) * 100);
    }

    /**
     * Scope: Active (not expired)
     */
    public function scopeActive($query)
    {
        return $query->where('expires_at', '>', now());
    }

    /**
     * Scope: Expired
     */
    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<=', now());
    }

    /**
     * Scope: By email
     */
    public function scopeByEmail($query, string $email)
    {
        return $query->where('email', $email);
    }
}
