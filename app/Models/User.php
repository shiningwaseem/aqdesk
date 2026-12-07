<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'role_id',
        'name',
        'email',
        'password',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function profile(): HasOne
    {
        return $this->hasOne(UserProfile::class);
    }

    public function isAdmin(): bool
    {
        return $this->role?->slug === 'admin';
    }
    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    public function answerVotes()
    {
        return $this->hasMany(AnswerVote::class);
    }

    public function opportunityApplications()
    {
        return $this->hasMany(OpportunityApplication::class);
    }

    public function createdOpportunities()
    {
        return $this->hasMany(
            Opportunity::class,
            'created_by'
        );
    }

    public function ownedProjects()
    {
        return $this->hasMany(
            Project::class,
            'owner_id'
        );
    }

    public function projectMemberships()
    {
        return $this->hasMany(
            ProjectMember::class
        );
    }

    public function collaborationProjects()
    {
        return $this->belongsToMany(
            Project::class,
            'project_members'
        )
            ->withPivot([
                'status',
                'invited_at',
                'responded_at',
            ])
            ->withTimestamps();
    }

    public function projectFiles()
    {
        return $this->hasMany(
            ProjectFile::class,
            'uploaded_by'
        );
    }

    public function projectFeedback()
    {
        return $this->hasMany(
            ProjectFeedback::class
        );
    }

    public function createdEvents()
    {
        return $this->hasMany(
            Event::class,
            'created_by'
        );
    }

    public function eventRegistrations()
    {
        return $this->hasMany(
            EventRegistration::class
        );
    }

    public function registeredEvents()
    {
        return $this->belongsToMany(
            Event::class,
            'event_registrations'
        )
            ->withPivot([
                'status',
                'registered_at',
            ])
            ->withTimestamps();
    }

    public function createdPodcasts()
    {
        return $this->hasMany(
            Podcast::class,
            'created_by'
        );
    }

    public function consultations()
    {
        return $this->hasMany(
            Consultation::class
        );
    }

    public function consultationUpdates()
    {
        return $this->hasMany(
            ConsultationUpdate::class,
            'updated_by'
        );
    }

    public function newsletterSubscription()
    {
        return $this->hasOne(
            NewsletterSubscription::class
        );
    }

    public function announcements()
    {
        return $this->hasMany(
            Announcement::class,
            'created_by'
        );
    }

    public function userNotifications()
    {
        return $this->hasMany(
            UserNotification::class
        );
    }

    public function unreadNotifications()
    {
        return $this->hasMany(
            UserNotification::class
        )->whereNull('read_at');
    }
}