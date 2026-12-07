<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;

use App\Http\Controllers\QuestionController;
use App\Http\Controllers\AnswerController;
use App\Http\Controllers\AnswerVoteController;

use App\Http\Controllers\OpportunityController;
use App\Http\Controllers\OpportunityApplicationController;

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectInvitationController;
use App\Http\Controllers\ProjectFileController;
use App\Http\Controllers\ProjectFeedbackController;

use App\Http\Controllers\EventController;
use App\Http\Controllers\EventRegistrationController;

use App\Http\Controllers\PodcastController;

use App\Http\Controllers\ConsultationController;

use App\Http\Controllers\NewsletterController;

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\NotificationController;

use App\Http\Controllers\SitemapController;


/*
|--------------------------------------------------------------------------
| Admin Controllers
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Admin\OpportunityController as AdminOpportunityController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\OpportunityApplicationController as AdminOpportunityApplicationController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\PodcastController as AdminPodcastController;
use App\Http\Controllers\Admin\ConsultationController as AdminConsultationController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\SmtpSettingController as AdminSmtpSettingController;
use App\Http\Controllers\Admin\BrandingSettingController as AdminBrandingSettingController;
use App\Http\Controllers\Admin\SeoSettingController as AdminSeoSettingController;

use Illuminate\Support\Facades\Route;



/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Homepage
|--------------------------------------------------------------------------
*/

Route::get(
    '/',
    [HomeController::class, 'index']
)->name('home');



/*
|--------------------------------------------------------------------------
| Public Information Pages
|--------------------------------------------------------------------------
*/

// About AQDesk

Route::get(
    '/about',
    [PageController::class, 'about']
)->name('about');



// How AQDesk Works

Route::get(
    '/how-it-works',
    [PageController::class, 'howItWorks']
)->name('how-it-works');



// Frequently Asked Questions

Route::get(
    '/faqs',
    [PageController::class, 'faqs']
)->name('faqs');



// AQDesk Privacy Policy

Route::get(
    '/privacy-policy',
    [PageController::class, 'privacy']
)->name('privacy');



// AQDesk Terms & Conditions

Route::get(
    '/terms-and-conditions',
    [PageController::class, 'terms']
)->name('terms');



/*
|--------------------------------------------------------------------------
| XML Sitemap
|--------------------------------------------------------------------------
*/

Route::get(
    '/sitemap.xml',
    [SitemapController::class, 'index']
)->name('sitemap');



/*
|--------------------------------------------------------------------------
| Contact Us
|--------------------------------------------------------------------------
*/

// Show Contact Page

Route::get(
    '/contact',
    [ContactController::class, 'create']
)->name('contact');



// Submit Contact Message

Route::post(
    '/contact',
    [ContactController::class, 'store']
)
    ->middleware('throttle:5,1')
    ->name('contact.store');



/*
|--------------------------------------------------------------------------
| Community Questions Listing
|--------------------------------------------------------------------------
*/

Route::get(
    '/questions',
    [QuestionController::class, 'index']
)->name('questions.index');



/*
|--------------------------------------------------------------------------
| Jobs / Opportunities
|--------------------------------------------------------------------------
*/

// Jobs / Opportunities Listing

Route::get(
    '/opportunities',
    [OpportunityController::class, 'index']
)->name('opportunities.index');



// Job / Opportunity Details

Route::get(
    '/opportunities/{opportunity}',
    [OpportunityController::class, 'show']
)->name('opportunities.show');



/*
|--------------------------------------------------------------------------
| Events / Webinars
|--------------------------------------------------------------------------
*/

// Public Events / Webinars Listing

Route::get(
    '/events',
    [EventController::class, 'index']
)->name('events.index');



// Public Event / Webinar Details

Route::get(
    '/events/{event}',
    [EventController::class, 'show']
)->name('events.show');



/*
|--------------------------------------------------------------------------
| Podcasts
|--------------------------------------------------------------------------
*/

// Public Podcast Listing

Route::get(
    '/podcasts',
    [PodcastController::class, 'index']
)->name('podcasts.index');



// Stream Uploaded Podcast Audio
// IMPORTANT: Keep before /podcasts/{podcast}

Route::get(
    '/podcasts/{podcast}/media',
    [PodcastController::class, 'media']
)->name('podcasts.media');



// Public Podcast Details

Route::get(
    '/podcasts/{podcast}',
    [PodcastController::class, 'show']
)->name('podcasts.show');



/*
|--------------------------------------------------------------------------
| Public Announcements
|--------------------------------------------------------------------------
*/

// Published Announcements Listing

Route::get(
    '/announcements',
    [AnnouncementController::class, 'index']
)->name('announcements.index');



// Published Announcement Detail
// Announcement model uses slug route binding.

Route::get(
    '/announcements/{announcement}',
    [AnnouncementController::class, 'show']
)->name('announcements.show');



/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Registration
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/register',
        [RegisterController::class, 'show']
    )->name('register');


    Route::post(
        '/register',
        [RegisterController::class, 'register']
    )->name('register.store');


    /*
    |--------------------------------------------------------------------------
    | Login
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/login',
        [LoginController::class, 'show']
    )->name('login');


    Route::post(
        '/login',
        [LoginController::class, 'login']
    )->name('login.store');


    /*
    |--------------------------------------------------------------------------
    | Forgot Password
    |--------------------------------------------------------------------------
    */

    // Show Forgot Password Form

    Route::get(
        '/forgot-password',
        [ForgotPasswordController::class, 'create']
    )->name('password.request');


    // Send Password Reset Link

    Route::post(
        '/forgot-password',
        [ForgotPasswordController::class, 'store']
    )->name('password.email');


    /*
    |--------------------------------------------------------------------------
    | Reset Password
    |--------------------------------------------------------------------------
    */

    // Show Reset Password Form

    Route::get(
        '/reset-password/{token}',
        [ResetPasswordController::class, 'create']
    )->name('password.reset');


    // Update Password

    Route::post(
        '/reset-password',
        [ResetPasswordController::class, 'store']
    )->name('password.update');
});



/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'active',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/dashboard',
        [DashboardController::class, 'index']
    )->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | User Profile
    |--------------------------------------------------------------------------
    */

    // View Profile

    Route::get(
        '/profile',
        [ProfileController::class, 'show']
    )->name('profile.show');


    // Edit Profile

    Route::get(
        '/profile/edit',
        [ProfileController::class, 'edit']
    )->name('profile.edit');


    // Update Profile Information + Profile Picture

    Route::put(
        '/profile',
        [ProfileController::class, 'update']
    )->name('profile.update');


    // Remove Profile Picture

    Route::delete(
        '/profile/avatar',
        [ProfileController::class, 'removeAvatar']
    )->name('profile.avatar.destroy');


    // Change Password

    Route::put(
        '/profile/password',
        [ProfileController::class, 'updatePassword']
    )->name('profile.password.update');


    /*
    |--------------------------------------------------------------------------
    | Community Q&A
    |--------------------------------------------------------------------------
    */

    // Ask Question Page

    Route::get(
        '/questions/ask',
        [QuestionController::class, 'create']
    )->name('questions.create');


    // Store New Question

    Route::post(
        '/questions',
        [QuestionController::class, 'store']
    )->name('questions.store');


    // Logged-in User's Questions

    Route::get(
        '/my-questions',
        [QuestionController::class, 'mine']
    )->name('questions.mine');


    // Post Answer

    Route::post(
        '/questions/{question}/answers',
        [AnswerController::class, 'store']
    )->name('answers.store');


    // Add / Remove Answer Upvote

    Route::post(
        '/answers/{answer}/vote',
        [AnswerVoteController::class, 'toggle']
    )->name('answers.vote');


    /*
    |--------------------------------------------------------------------------
    | Jobs / Opportunities Applications
    |--------------------------------------------------------------------------
    */

    // Apply for Job / Internship Page

    Route::get(
        '/opportunities/{opportunity}/apply',
        [OpportunityApplicationController::class, 'create']
    )->name('applications.create');


    // Save Draft / Submit Application

    Route::post(
        '/opportunities/{opportunity}/apply',
        [OpportunityApplicationController::class, 'save']
    )->name('applications.save');


    // Logged-in User's Applications

    Route::get(
        '/my-applications',
        [OpportunityApplicationController::class, 'mine']
    )->name('applications.mine');


    /*
    |--------------------------------------------------------------------------
    | Events / Webinars Registration
    |--------------------------------------------------------------------------
    */

    // Logged-in User's Event Registrations

    Route::get(
        '/my-events',
        [EventRegistrationController::class, 'index']
    )->name('events.my');


    // Register for Event / Webinar

    Route::post(
        '/events/{event}/register',
        [EventRegistrationController::class, 'store']
    )->name('events.register');


    // Cancel Event / Webinar Registration

    Route::patch(
        '/events/{event}/cancel-registration',
        [EventRegistrationController::class, 'cancel']
    )->name('events.cancel');


    /*
    |--------------------------------------------------------------------------
    | Consulting Services
    |--------------------------------------------------------------------------
    */

    // Logged-in User's Consultations

    Route::get(
        '/consultations',
        [ConsultationController::class, 'index']
    )->name('consultations.index');


    // Book Consultation Page
    // IMPORTANT: Keep before /consultations/{consultation}

    Route::get(
        '/consultations/create',
        [ConsultationController::class, 'create']
    )->name('consultations.create');


    // Submit Consultation Request

    Route::post(
        '/consultations',
        [ConsultationController::class, 'store']
    )->name('consultations.store');


    /*
    |--------------------------------------------------------------------------
    | Consultation Proposal Decision
    |--------------------------------------------------------------------------
    */

    // Accept Consultation Proposal

    Route::patch(
        '/consultations/{consultation}/accept-proposal',
        [ConsultationController::class, 'acceptProposal']
    )->name('consultations.proposal.accept');


    // Reject Consultation Proposal

    Route::patch(
        '/consultations/{consultation}/reject-proposal',
        [ConsultationController::class, 'rejectProposal']
    )->name('consultations.proposal.reject');


    // Consultation Detail
    // Uses consultation reference through model route binding

    Route::get(
        '/consultations/{consultation}',
        [ConsultationController::class, 'show']
    )->name('consultations.show');


    /*
    |--------------------------------------------------------------------------
    | Newsletter Subscription
    |--------------------------------------------------------------------------
    */

    // Newsletter Subscription Management Page

    Route::get(
        '/newsletter',
        [NewsletterController::class, 'index']
    )->name('newsletter.index');


    // Subscribe to Newsletter

    Route::post(
        '/newsletter/subscribe',
        [NewsletterController::class, 'subscribe']
    )->name('newsletter.subscribe');


    // Unsubscribe from Newsletter

    Route::patch(
        '/newsletter/unsubscribe',
        [NewsletterController::class, 'unsubscribe']
    )->name('newsletter.unsubscribe');


    /*
    |--------------------------------------------------------------------------
    | Notifications
    |--------------------------------------------------------------------------
    */

    // Logged-in User's Notification Inbox

    Route::get(
        '/notifications',
        [NotificationController::class, 'index']
    )->name('notifications.index');


    // IMPORTANT:
    // Keep read-all BEFORE /notifications/{notification}/read

    Route::patch(
        '/notifications/read-all',
        [NotificationController::class, 'markAllRead']
    )->name('notifications.read-all');


    // Open Notification and Mark it as Read

    Route::post(
        '/notifications/{notification}/open',
        [NotificationController::class, 'open']
    )->name('notifications.open');


    // Mark Individual Notification as Read

    Route::patch(
        '/notifications/{notification}/read',
        [NotificationController::class, 'markRead']
    )->name('notifications.read');


    /*
    |--------------------------------------------------------------------------
    | Collaboration Projects
    |--------------------------------------------------------------------------
    */

    // My Projects

    Route::get(
        '/projects',
        [ProjectController::class, 'index']
    )->name('projects.index');


    // Create Project Page
    // IMPORTANT: Must remain before /projects/{project}

    Route::get(
        '/projects/create',
        [ProjectController::class, 'create']
    )->name('projects.create');


    // Store New Project

    Route::post(
        '/projects',
        [ProjectController::class, 'store']
    )->name('projects.store');


    /*
    |--------------------------------------------------------------------------
    | Project Invitations
    |--------------------------------------------------------------------------
    */

    // Logged-in User's Pending Project Invitations

    Route::get(
        '/project-invitations',
        [ProjectInvitationController::class, 'index']
    )->name('projects.invitations');


    // Owner Invites Collaborator

    Route::post(
        '/projects/{project}/invite',
        [ProjectInvitationController::class, 'store']
    )->name('projects.invite');


    // Accept Project Invitation

    Route::patch(
        '/project-invitations/{invitation}/accept',
        [ProjectInvitationController::class, 'accept']
    )->name('projects.invitations.accept');


    // Reject Project Invitation

    Route::patch(
        '/project-invitations/{invitation}/reject',
        [ProjectInvitationController::class, 'reject']
    )->name('projects.invitations.reject');


    /*
    |--------------------------------------------------------------------------
    | Project File Sharing
    |--------------------------------------------------------------------------
    */

    // Upload Project File

    Route::post(
        '/projects/{project}/files',
        [ProjectFileController::class, 'store']
    )->name('projects.files.store');


    // Download Project File

    Route::get(
        '/project-files/{projectFile}/download',
        [ProjectFileController::class, 'download']
    )->name('projects.files.download');


    // Delete Project File

    Route::delete(
        '/project-files/{projectFile}',
        [ProjectFileController::class, 'destroy']
    )->name('projects.files.destroy');


    /*
    |--------------------------------------------------------------------------
    | Project Feedback / Comments
    |--------------------------------------------------------------------------
    */

    // Post Project Feedback

    Route::post(
        '/projects/{project}/feedback',
        [ProjectFeedbackController::class, 'store']
    )->name('projects.feedback.store');


    // Delete Project Feedback

    Route::delete(
        '/project-feedback/{feedback}',
        [ProjectFeedbackController::class, 'destroy']
    )->name('projects.feedback.destroy');


    /*
    |--------------------------------------------------------------------------
    | Project Management
    |--------------------------------------------------------------------------
    */

    // Edit Project Page

    Route::get(
        '/projects/{project}/edit',
        [ProjectController::class, 'edit']
    )->name('projects.edit');


    // Update Project

    Route::put(
        '/projects/{project}',
        [ProjectController::class, 'update']
    )->name('projects.update');


    // Project Detail
    // IMPORTANT: Keep after /projects/create

    Route::get(
        '/projects/{project}',
        [ProjectController::class, 'show']
    )->name('projects.show');


    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/logout',
        [LoginController::class, 'logout']
    )->name('logout');
});



/*
|--------------------------------------------------------------------------
| Administrator Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'active',
    'role:admin',
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {


        /*
        |--------------------------------------------------------------------------
        | SMTP Settings
        |--------------------------------------------------------------------------
        */

        // SMTP Settings Page

        Route::get(
            '/settings/smtp',
            [AdminSmtpSettingController::class, 'edit']
        )->name('settings.smtp.edit');


        // Save SMTP Settings

        Route::put(
            '/settings/smtp',
            [AdminSmtpSettingController::class, 'update']
        )->name('settings.smtp.update');


        // Send SMTP Test Email

        Route::post(
            '/settings/smtp/test',
            [AdminSmtpSettingController::class, 'test']
        )->name('settings.smtp.test');


        /*
        |--------------------------------------------------------------------------
        | Branding Settings
        |--------------------------------------------------------------------------
        */

        // Branding Settings Page

        Route::get(
            '/settings/branding',
            [AdminBrandingSettingController::class, 'edit']
        )->name('settings.branding.edit');


        // Save Logo / Favicon

        Route::put(
            '/settings/branding',
            [AdminBrandingSettingController::class, 'update']
        )->name('settings.branding.update');


        // Remove Custom Logo

        Route::delete(
            '/settings/branding/logo',
            [AdminBrandingSettingController::class, 'removeLogo']
        )->name('settings.branding.logo.remove');


        // Remove Custom Favicon

        Route::delete(
            '/settings/branding/favicon',
            [AdminBrandingSettingController::class, 'removeFavicon']
        )->name('settings.branding.favicon.remove');


        /*
        |--------------------------------------------------------------------------
        | SEO Settings
        |--------------------------------------------------------------------------
        */

        // SEO Settings Page

        Route::get(
            '/settings/seo',
            [AdminSeoSettingController::class, 'edit']
        )->name('settings.seo.edit');


        // Save SEO Settings

        Route::put(
            '/settings/seo',
            [AdminSeoSettingController::class, 'update']
        )->name('settings.seo.update');


        // Remove Open Graph Image

        Route::delete(
            '/settings/seo/og-image',
            [AdminSeoSettingController::class, 'removeOgImage']
        )->name('settings.seo.og-image.remove');


        /*
        |--------------------------------------------------------------------------
        | Admin User Management
        |--------------------------------------------------------------------------
        */

        // All Users

        Route::get(
            '/users',
            [AdminUserController::class, 'index']
        )->name('users.index');


        // Edit User Page

        Route::get(
            '/users/{user}/edit',
            [AdminUserController::class, 'edit']
        )->name('users.edit');


        // Update User

        Route::put(
            '/users/{user}',
            [AdminUserController::class, 'update']
        )->name('users.update');


        // Activate / Deactivate User

        Route::patch(
            '/users/{user}/status',
            [AdminUserController::class, 'toggleStatus']
        )->name('users.status');


        /*
        |--------------------------------------------------------------------------
        | Contact Messages Management
        |--------------------------------------------------------------------------
        */

        // All Contact Messages

        Route::get(
            '/contact-messages',
            [AdminContactMessageController::class, 'index']
        )->name('contact-messages.index');


        // View Contact Message

        Route::get(
            '/contact-messages/{contactMessage}',
            [AdminContactMessageController::class, 'show']
        )->name('contact-messages.show');


        // Mark Contact Message as Read / Resolved

        Route::patch(
            '/contact-messages/{contactMessage}/status',
            [AdminContactMessageController::class, 'updateStatus']
        )->name('contact-messages.status');


        /*
        |--------------------------------------------------------------------------
        | Events / Webinars Management
        |--------------------------------------------------------------------------
        */

        // All Events / Webinars

        Route::get(
            '/events',
            [AdminEventController::class, 'index']
        )->name('events.index');


        // Create Event / Webinar Page

        Route::get(
            '/events/create',
            [AdminEventController::class, 'create']
        )->name('events.create');


        // Store New Event / Webinar

        Route::post(
            '/events',
            [AdminEventController::class, 'store']
        )->name('events.store');


        // Edit Event / Webinar Page

        Route::get(
            '/events/{event}/edit',
            [AdminEventController::class, 'edit']
        )->name('events.edit');


        // Update Event / Webinar

        Route::put(
            '/events/{event}',
            [AdminEventController::class, 'update']
        )->name('events.update');


        /*
        |--------------------------------------------------------------------------
        | Podcasts Management
        |--------------------------------------------------------------------------
        */

        // All Podcasts

        Route::get(
            '/podcasts',
            [AdminPodcastController::class, 'index']
        )->name('podcasts.index');


        // Create Podcast Page

        Route::get(
            '/podcasts/create',
            [AdminPodcastController::class, 'create']
        )->name('podcasts.create');


        // Store New Podcast

        Route::post(
            '/podcasts',
            [AdminPodcastController::class, 'store']
        )->name('podcasts.store');


        // Edit Podcast Page

        Route::get(
            '/podcasts/{podcast}/edit',
            [AdminPodcastController::class, 'edit']
        )->name('podcasts.edit');


        // Update Podcast

        Route::put(
            '/podcasts/{podcast}',
            [AdminPodcastController::class, 'update']
        )->name('podcasts.update');


        /*
        |--------------------------------------------------------------------------
        | Consultation Management
        |--------------------------------------------------------------------------
        */

        // All Consultation Requests

        Route::get(
            '/consultations',
            [AdminConsultationController::class, 'index']
        )->name('consultations.index');


        // View Individual Consultation

        Route::get(
            '/consultations/{consultation}',
            [AdminConsultationController::class, 'show']
        )->name('consultations.show');


        // Send / Update Consultation Proposal

        Route::post(
            '/consultations/{consultation}/proposal',
            [AdminConsultationController::class, 'sendProposal']
        )->name('consultations.proposal');


        /*
        |--------------------------------------------------------------------------
        | Consultation Scheduling
        |--------------------------------------------------------------------------
        */

        // Schedule / Reschedule Accepted Consultation

        Route::patch(
            '/consultations/{consultation}/schedule',
            [AdminConsultationController::class, 'schedule']
        )->name('consultations.schedule');


        /*
        |--------------------------------------------------------------------------
        | Consultation Progress Tracking
        |--------------------------------------------------------------------------
        */

        // Add Progress Note / Change Consultation Status

        Route::post(
            '/consultations/{consultation}/progress',
            [AdminConsultationController::class, 'progress']
        )->name('consultations.progress');


        /*
        |--------------------------------------------------------------------------
        | Announcements Management
        |--------------------------------------------------------------------------
        */

        // All Announcements

        Route::get(
            '/announcements',
            [AdminAnnouncementController::class, 'index']
        )->name('announcements.index');


        // Create Announcement Page
        // IMPORTANT: Keep before /announcements/{announcement}/edit

        Route::get(
            '/announcements/create',
            [AdminAnnouncementController::class, 'create']
        )->name('announcements.create');


        // Store New Announcement

        Route::post(
            '/announcements',
            [AdminAnnouncementController::class, 'store']
        )->name('announcements.store');


        // Edit Announcement Page

        Route::get(
            '/announcements/{announcement}/edit',
            [AdminAnnouncementController::class, 'edit']
        )->name('announcements.edit');


        // Update Announcement

        Route::put(
            '/announcements/{announcement}',
            [AdminAnnouncementController::class, 'update']
        )->name('announcements.update');


        /*
        |--------------------------------------------------------------------------
        | Jobs / Opportunities Management
        |--------------------------------------------------------------------------
        */

        // All Opportunities

        Route::get(
            '/opportunities',
            [AdminOpportunityController::class, 'index']
        )->name('opportunities.index');


        // Create Opportunity Page

        Route::get(
            '/opportunities/create',
            [AdminOpportunityController::class, 'create']
        )->name('opportunities.create');


        // Store New Opportunity

        Route::post(
            '/opportunities',
            [AdminOpportunityController::class, 'store']
        )->name('opportunities.store');


        // Edit Opportunity Page

        Route::get(
            '/opportunities/{opportunity}/edit',
            [AdminOpportunityController::class, 'edit']
        )->name('opportunities.edit');


        // Update Opportunity

        Route::put(
            '/opportunities/{opportunity}',
            [AdminOpportunityController::class, 'update']
        )->name('opportunities.update');


        /*
        |--------------------------------------------------------------------------
        | Job / Internship Application Review
        |--------------------------------------------------------------------------
        */

        // View Applicants for a Specific Opportunity

        Route::get(
            '/opportunities/{opportunity}/applications',
            [AdminOpportunityApplicationController::class, 'index']
        )->name('opportunities.applications.index');


        // View Individual Application

        Route::get(
            '/applications/{application}',
            [AdminOpportunityApplicationController::class, 'show']
        )->name('applications.show');


        // Update Application Status

        Route::patch(
            '/applications/{application}/status',
            [AdminOpportunityApplicationController::class, 'updateStatus']
        )->name('applications.status');


        // Download Applicant Resume / CV

        Route::get(
            '/applications/{application}/resume',
            [AdminOpportunityApplicationController::class, 'downloadResume']
        )->name('applications.resume');
    });



/*
|--------------------------------------------------------------------------
| Question Detail Route
|--------------------------------------------------------------------------
|
| IMPORTANT:
| This route is intentionally placed AFTER /questions/ask.
| Otherwise Laravel could treat "ask" as a question slug.
|
*/

Route::get(
    '/questions/{question}',
    [QuestionController::class, 'show']
)->name('questions.show');