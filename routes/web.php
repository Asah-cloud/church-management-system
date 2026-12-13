<?php

use App\Http\Controllers\Admin\DonationReportController;
use App\Http\Controllers\Admin\DonationRequestProofController;
use App\Http\Controllers\Admin\MemberImportController;
use App\Http\Controllers\Admin\MemberProfileController;
use App\Http\Controllers\Admin\MemberReportController;
use App\Http\Controllers\Member\AuthController;
use App\Http\Controllers\Member\DashboardController;
use App\Http\Controllers\Member\DevotionController;
use App\Http\Controllers\Member\DonationHistoryController;
use App\Http\Controllers\Member\EducationController;
use App\Http\Controllers\Member\FamilyController;
use App\Http\Controllers\Member\FeedbackController;
use App\Http\Controllers\Member\MinistryController;
use App\Http\Controllers\Member\MinistryServiceNoteController;
use App\Http\Controllers\Member\NewsFeedController;
use App\Http\Controllers\Member\PasswordResetController;
use App\Http\Controllers\Member\ProfileController;
use App\Http\Controllers\Member\SacramentalRecordController;
use App\Http\Controllers\Member\SocietyController;
use App\Http\Controllers\Member\SocietyServiceNoteController;
use App\Http\Controllers\Member\SupportTicketController;
use App\Models\ParishWebsiteSetting;
use App\Models\ParishGalleryImage;
use Illuminate\Support\Facades\Route;

// Public welcome page — anyone can see this, logged in or not
/*
|--------------------------------------------------------------------------
| Public website
|--------------------------------------------------------------------------
| The landing page is available to everyone. Its content and gallery come
| from the database, so parish staff can manage the website in Filament.
*/
Route::get('/', function () {
    $website = ParishWebsiteSetting::current();
    $galleryImages = ParishGalleryImage::query()
        ->active()
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get()
        ->unique('image_path')
        ->values();

    return view('welcome', [
        'website' => $website,
        'socialLinks' => $website->socialLinks(),
        'galleryImages' => $galleryImages,
    ]);
})->name('welcome');

// Guest-only routes: only accessible if NOT logged in as a member.
// 'guest:member' checks the 'member' guard specifically.
/*
|--------------------------------------------------------------------------
| Member authentication and password recovery
|--------------------------------------------------------------------------
| Members use the dedicated "member" guard. It is kept separate from the
| default "web" guard so a parish member can never be treated as staff.
*/
Route::middleware('guest:member')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('member.login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('member.register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/forgot-password', [PasswordResetController::class, 'showRequestForm'])->name('member.password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetCode'])->name('member.password.sms');
    Route::get('/reset-password', [PasswordResetController::class, 'showResetForm'])->name('member.password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('member.password.update');
});

// Protected routes: only accessible once logged in as a member.
// 'auth:member' checks the 'member' guard specifically (not the admin 'web' guard).
/*
|--------------------------------------------------------------------------
| Member self-service portal
|--------------------------------------------------------------------------
| The second middleware sends imported members to change their temporary SMS
| password before they can view their parish data. It does not block a normal
| self-registered member.
*/
Route::middleware(['auth:member', 'member.password.change.required'])->group(function () {
    Route::get('/change-password', [PasswordResetController::class, 'showChangePasswordForm'])->name('member.password.change');
    Route::put('/change-password', [PasswordResetController::class, 'changePassword'])->name('member.password.change.update');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('member.dashboard');
    Route::get('/devotions/{devotion}', [DevotionController::class, 'show'])->name('member.devotions.show');
    Route::post('/logout', [AuthController::class, 'logout'])->name('member.logout');
    Route::get('/announcements/{announcement}/download', [DashboardController::class, 'downloadAnnouncement'])
        ->name('member.announcements.download');
    Route::get('/societies/select/{type?}', [SocietyController::class, 'create'])
        ->where('type', 'general|youth')
        ->name('member.societies.create');
    Route::post('/societies/select/{type?}', [SocietyController::class, 'store'])
        ->where('type', 'general|youth')
        ->name('member.societies.store');
    Route::get('/society-notes', [SocietyServiceNoteController::class, 'index'])->name('member.society-notes.index');
    Route::post('/society-notes', [SocietyServiceNoteController::class, 'store'])->name('member.society-notes.store');
    Route::get('/society-notes/{societyServiceNote}/edit', [SocietyServiceNoteController::class, 'edit'])->name('member.society-notes.edit');
    Route::put('/society-notes/{societyServiceNote}', [SocietyServiceNoteController::class, 'update'])->name('member.society-notes.update');
    Route::delete('/society-notes/{societyServiceNote}', [SocietyServiceNoteController::class, 'destroy'])->name('member.society-notes.destroy');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('member.profile.edit');
    Route::get('/profile/preview', [ProfileController::class, 'preview'])->name('member.profile.preview');
    Route::put('/profile', [ProfileController::class, 'update'])->name('member.profile.update');
    Route::get('/ministries/select', [MinistryController::class, 'create'])->name('member.ministries.create');
    Route::post('/ministries/select', [MinistryController::class, 'store'])->name('member.ministries.store');
    Route::get('/ministry-notes', [MinistryServiceNoteController::class, 'index'])->name('member.ministry-notes.index');
    Route::post('/ministry-notes', [MinistryServiceNoteController::class, 'store'])->name('member.ministry-notes.store');
    Route::get('/ministry-notes/{ministryServiceNote}/edit', [MinistryServiceNoteController::class, 'edit'])->name('member.ministry-notes.edit');
    Route::put('/ministry-notes/{ministryServiceNote}', [MinistryServiceNoteController::class, 'update'])->name('member.ministry-notes.update');
    Route::delete('/ministry-notes/{ministryServiceNote}', [MinistryServiceNoteController::class, 'destroy'])->name('member.ministry-notes.destroy');

    Route::get('/education', [EducationController::class, 'index'])->name('member.education.index');
    Route::get('/education/create', [EducationController::class, 'create'])->name('member.education.create');
    Route::post('/education', [EducationController::class, 'store'])->name('member.education.store');
    Route::get('/education/{education}/edit', [EducationController::class, 'edit'])->name('member.education.edit');
    Route::put('/education/{education}', [EducationController::class, 'update'])->name('member.education.update');
    Route::delete('/education/{education}', [EducationController::class, 'destroy'])->name('member.education.destroy');

    Route::get('/sacraments', [SacramentalRecordController::class, 'index'])->name('member.sacraments.index');
    Route::get('/sacraments/create', [SacramentalRecordController::class, 'create'])->name('member.sacraments.create');
    Route::post('/sacraments', [SacramentalRecordController::class, 'store'])->name('member.sacraments.store');
    Route::get('/sacraments/{sacrament}/edit', [SacramentalRecordController::class, 'edit'])->name('member.sacraments.edit');
    Route::put('/sacraments/{sacrament}', [SacramentalRecordController::class, 'update'])->name('member.sacraments.update');
    Route::delete('/sacraments/{sacrament}', [SacramentalRecordController::class, 'destroy'])->name('member.sacraments.destroy');

    Route::get('/news-feed', [NewsFeedController::class, 'index'])->name('member.news-feed.index');

    Route::get('/feedback', [FeedbackController::class, 'index'])->name('member.feedback.index');
    Route::post('/feedback', [FeedbackController::class, 'store'])->name('member.feedback.store');

    Route::get('/contact-admin', [SupportTicketController::class, 'index'])->name('member.support.index');
    Route::post('/contact-admin', [SupportTicketController::class, 'store'])->name('member.support.store');
    Route::get('/contact-admin/{ticket}', [SupportTicketController::class, 'show'])->name('member.support.show');
    Route::post('/contact-admin/{ticket}/reply', [SupportTicketController::class, 'reply'])->name('member.support.reply');

    Route::get('/my-donations', [DonationHistoryController::class, 'index'])->name('member.donations.index');
    Route::post('/my-donations/requests', [DonationHistoryController::class, 'storeRequest'])->name('member.donations.requests.store');

    Route::get('/family', [FamilyController::class, 'index'])->name('member.family.index');
    Route::post('/family', [FamilyController::class, 'store'])->name('member.family.store');
    Route::post('/family/{familyLink}/confirm', [FamilyController::class, 'confirm'])->name('member.family.confirm');
    Route::post('/family/dependents', [FamilyController::class, 'storeDependent'])->name('member.family.dependents.store');
    Route::get('/family/dependents/{familyDependent}/edit', [FamilyController::class, 'editDependent'])->name('member.family.dependents.edit');
    Route::put('/family/dependents/{familyDependent}', [FamilyController::class, 'updateDependent'])->name('member.family.dependents.update');
    Route::delete('/family/dependents/{familyDependent}', [FamilyController::class, 'destroyDependent'])->name('member.family.dependents.destroy');
});

/*
|--------------------------------------------------------------------------
| Staff-only downloads and previews
|--------------------------------------------------------------------------
| Filament staff accounts use Laravel's default "web" guard. These routes
| expose payment proof, reports, and printable member records, so they must
| remain outside the member portal group above.
*/
Route::middleware(['auth:web'])->group(function () {
    Route::get('/admin/donation-requests/{donationRequest}/proof', DonationRequestProofController::class)
        ->name('admin.donation-requests.proof');
    Route::get('/admin/reports/members/download', [MemberReportController::class, 'download'])
        ->name('admin.reports.members.download');
    Route::get('/admin/reports/donations/download', [DonationReportController::class, 'download'])
        ->name('admin.reports.donations.download');
    Route::get('/admin/members/{member}/preview', [MemberProfileController::class, 'show'])
        ->name('admin.members.preview');
    Route::get('/admin/members/import-template', [MemberImportController::class, 'template'])
        ->name('admin.members.import.template');
});
