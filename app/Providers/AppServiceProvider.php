<?php

namespace App\Providers;

use App\Listeners\AuthAuditSubscriber;
use App\Models\Achievement;
use App\Models\Activity;
use App\Models\ActivityPhoto;
use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\Archive;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\ArticleImage;
use App\Models\Contact;
use App\Models\Disposition;
use App\Models\Division;
use App\Models\DivisionMember;
use App\Models\DivisionReport;
use App\Models\Finance;
use App\Models\FinanceCategory;
use App\Models\GalleryPhoto;
use App\Models\Letter;
use App\Models\LetterTemplate;
use App\Models\Management;
use App\Models\Meeting;
use App\Models\MeetingMinute;
use App\Models\Member;
use App\Models\MemberStatus;
use App\Models\MemberStatusHistory;
use App\Models\Period;
use App\Models\Position;
use App\Models\Program;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Rab;
use App\Models\RabItem;
use App\Models\Registration;
use App\Models\ReportPhoto;
use App\Models\ReportReview;
use App\Models\Setting;
use App\Models\User;
use App\Observers\AuditTrailObserver;
use App\Policies\KabidMemberPolicy;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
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
        // Super Admin bypasses all Gate/authorize() checks
        Gate::before(function ($user, $ability) {
            if ($user->hasRole('Super Admin')) {
                return true;
            }
        });

        // Policy: KABID hanya dapat melihat anggota di bidangnya sendiri
        Gate::policy(Member::class, KabidMemberPolicy::class);

        // Register Authentication & Session Audit Subscriber
        Event::subscribe(AuthAuditSubscriber::class);

        // Register Automatic Audit Trail Observer on all auditable models
        $auditableModels = [
            User::class,
            Member::class,
            MemberStatus::class,
            MemberStatusHistory::class,
            Management::class,
            Period::class,
            Position::class,
            Division::class,
            DivisionMember::class,
            Program::class,
            Achievement::class,
            Finance::class,
            FinanceCategory::class,
            Rab::class,
            RabItem::class,
            Activity::class,
            ActivityPhoto::class,
            GalleryPhoto::class,
            Letter::class,
            Disposition::class,
            LetterTemplate::class,
            Agenda::class,
            Meeting::class,
            MeetingMinute::class,
            Archive::class,
            Article::class,
            ArticleCategory::class,
            ArticleImage::class,
            Announcement::class,
            Project::class,
            ProjectImage::class,
            Registration::class,
            DivisionReport::class,
            ReportReview::class,
            ReportPhoto::class,
            Setting::class,
            Contact::class,
        ];

        foreach ($auditableModels as $modelClass) {
            $modelClass::observe(AuditTrailObserver::class);
        }
    }
}

