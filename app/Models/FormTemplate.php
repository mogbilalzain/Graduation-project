<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class FormTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'is_active',
        'config',
        'description',
        'instructions',
        'start_date',
        'end_date',
        'max_submissions',
    ];

    protected $casts = [
        'config' => 'array',
        'is_active' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Relationship: Form template has many applicants
     */
    public function applicants()
    {
        return $this->hasMany(Applicant::class);
    }

    /**
     * Check if the form is currently available for submissions
     */
    public function isAvailable(): bool
    {
        // Must be active
        if (!$this->is_active) {
            return false;
        }

        $now = now();

        // Check start date
        if ($this->start_date && $now->lt($this->start_date)) {
            return false;
        }

        // Check end date
        if ($this->end_date && $now->gt($this->end_date->endOfDay())) {
            return false;
        }

        // Check max submissions
        if ($this->max_submissions && $this->applicants()->count() >= $this->max_submissions) {
            return false;
        }

        return true;
    }

    /**
     * Get the status of the form
     */
    public function getStatusAttribute(): string
    {
        if (!$this->is_active) {
            return 'inactive';
        }

        $now = now();

        if ($this->start_date && $now->lt($this->start_date)) {
            return 'upcoming';
        }

        if ($this->end_date && $now->gt($this->end_date->endOfDay())) {
            return 'closed';
        }

        if ($this->max_submissions && $this->applicants()->count() >= $this->max_submissions) {
            return 'full';
        }

        return 'open';
    }

    /**
     * Get the status label in Arabic
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'inactive' => 'غير مفعل',
            'upcoming' => 'قريباً',
            'closed' => 'مغلق',
            'full' => 'مكتمل',
            'open' => 'مفتوح',
            default => 'غير محدد',
        };
    }

    /**
     * Get the status color for UI
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'inactive' => 'gray',
            'upcoming' => 'blue',
            'closed' => 'red',
            'full' => 'orange',
            'open' => 'green',
            default => 'gray',
        };
    }

    /**
     * Auto-generate slug from title if not provided
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($formTemplate) {
            if (empty($formTemplate->slug)) {
                $formTemplate->slug = Str::slug($formTemplate->title);
            }
        });
    }

    /**
     * Scope: Only active forms
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Available forms (active + within date range)
     */
    public function scopeAvailable($query)
    {
        $now = now();
        
        return $query->where('is_active', true)
            ->where(function ($q) use ($now) {
                $q->whereNull('start_date')
                  ->orWhere('start_date', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('end_date')
                  ->orWhere('end_date', '>=', $now);
            });
    }
}
