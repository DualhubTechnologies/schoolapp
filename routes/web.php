<?php

use App\Http\Controllers\DesktopSetupController;
use App\Http\Controllers\LicenceActivationController;
use App\Http\Controllers\MomoCallbackController;
use App\Http\Controllers\NssfScheduleController;
use App\Http\Controllers\ParentPageController;
use App\Http\Controllers\PayslipController;
use App\Http\Controllers\SchoolPayWebhookController;
use App\Http\Controllers\SyncController;
use App\Http\Controllers\SyncStatusController;
use App\Http\Controllers\VerifyDocumentController;
use App\Http\Middleware\ServerEditionOnly;
use App\Support\DesktopUpdates;
use App\Support\PublicSite;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/payslip/{entry}/download', [PayslipController::class, 'download'])
    ->name('payslip.download')
    ->middleware('auth');

Route::get('/nssf-schedule/{period}/pdf', [NssfScheduleController::class, 'downloadPdf'])
    ->name('nssf-schedule.pdf')
    ->middleware('auth');

Route::get('/nssf-schedule/{period}/excel', [NssfScheduleController::class, 'downloadExcel'])
    ->name('nssf-schedule.excel')
    ->middleware('auth');

Route::get('/payslips/{period}/all', [PayslipController::class, 'downloadAll'])
    ->name('payslips.all')
    ->middleware('auth');

// The Windows app's first run: the school and its administrator.
Route::get('/setup', [DesktopSetupController::class, 'show'])->name('desktop.setup');
Route::post('/setup', [DesktopSetupController::class, 'store'])->middleware('throttle:10,1')->name('desktop.setup.store');
Route::get('/setup/online', [DesktopSetupController::class, 'showConnect'])->name('desktop.setup.connect');
Route::get('/setup/online/check', [DesktopSetupController::class, 'checkOnline'])->middleware('throttle:60,1')->name('desktop.setup.connect.check');
Route::post('/setup/online', [DesktopSetupController::class, 'connect'])->middleware('throttle:10,1')->name('desktop.setup.connect.store');

// The Windows app installer under SchoolHub's own address: forwards to the
// newest release on GitHub, which serves the file (contact.windows_download).
Route::get('/download/windows', fn () => redirect()->away((string) config('contact.windows_download')))
    ->middleware(ServerEditionOnly::class)
    ->name('download.windows');

// The Windows app's top bar: install a downloaded new version (DesktopUpdates).
Route::post('/update/install', function () {
    abort_unless(DesktopUpdates::ready() !== null, 404);
    DesktopUpdates::install();

    return back();
})->middleware('auth')->name('desktop.update.install');

// The Windows app's top bar: how syncing with online is going.
Route::get('/sync-status', SyncStatusController::class)->middleware('auth')->name('desktop.sync.status');

// The Windows app swaps a short licence code for its signed licence here,
// once (LicenceActivationController). Not a browser form: no CSRF token
// (bootstrap/app.php); rate limited instead.
Route::post('/licence/activate', LicenceActivationController::class)
    ->middleware(['throttle:10,1', ServerEditionOnly::class])
    ->name('licence.activate');

// A linked Windows app syncs with the school's online account here
// (SyncController). Not a browser form: no CSRF token (bootstrap/app.php).
Route::middleware(['throttle:600,1', ServerEditionOnly::class])->prefix('sync')->group(function () {
    Route::post('/link', [SyncController::class, 'link'])->middleware('throttle:10,1')->name('sync.link');
    Route::post('/connect', [SyncController::class, 'connect'])->middleware('throttle:10,1')->name('sync.connect');
    Route::post('/pull', [SyncController::class, 'pull'])->name('sync.pull');
    Route::post('/push', [SyncController::class, 'push'])->name('sync.push');
});

// SchoolPay posts each payment to a school's learners here (the school
// sets this address in its SchoolPay portal). Signed per school; no CSRF
// token (bootstrap/app.php).
Route::post('/webhooks/schoolpay/{token}', SchoolPayWebhookController::class)
    ->where('token', '[A-Za-z0-9]{40,64}')
    ->middleware(['throttle:120,1', ServerEditionOnly::class])
    ->name('schoolpay.webhook');

// MTN calls here when a school has answered a "Pay now" prompt for its
// SchoolHub subscription. It only makes SchoolHub ask MTN for the
// payment's status; no CSRF token (bootstrap/app.php).
Route::match(['put', 'post'], '/webhooks/momo/{reference}', MomoCallbackController::class)
    ->whereUuid('reference')
    ->middleware(['throttle:60,1', ServerEditionOnly::class])
    ->name('momo.callback');

// "AI Insights" is now "Insights": old links and bookmarks still arrive.
Route::redirect('/ai-insights', '/insights', 301);

// For search engines: the public pages to list.
Route::get('/sitemap.xml', function () {
    $site = rtrim((string) config('app.url'), '/');
    $pages = [
        ['/', 'weekly', '1.0'],
        ...array_map(fn (string $slug): array => ['/'.$slug, 'monthly', '0.8'], array_keys(PublicSite::PAGES)),
        ['/terms-and-conditions', 'monthly', '0.5'],
        ['/privacy-policy', 'monthly', '0.5'],
    ];

    $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

    foreach ($pages as [$path, $changes, $priority]) {
        $xml .= "  <url><loc>{$site}{$path}</loc><changefreq>{$changes}</changefreq><priority>{$priority}</priority></url>\n";
    }

    return response($xml.'</urlset>'."\n", 200, ['Content-Type' => 'application/xml']);
})->middleware(ServerEditionOnly::class)->name('sitemap');

// Built here rather than kept as public/robots.txt so it names the same
// address as the sitemap and the pages' canonical links (APP_URL).
Route::get('/robots.txt', fn () => response(
    "User-agent: *\nDisallow:\n\nSitemap: ".rtrim((string) config('app.url'), '/')."/sitemap.xml\n",
    200,
    ['Content-Type' => 'text/plain'],
))->middleware(ServerEditionOnly::class)->name('robots');

// The parent page: a learner's fees and report cards from the short link
// in an SMS, no login (see ParentPageController).
Route::middleware(['throttle:30,1', ServerEditionOnly::class])->prefix('p/{token}')->group(function () {
    Route::get('/', [ParentPageController::class, 'show'])->name('parent.page');
    Route::get('/receipt/{payment}', [ParentPageController::class, 'receipt'])->whereNumber('payment')->name('parent.receipt');
    Route::get('/report/{term}', [ParentPageController::class, 'reportCard'])->whereNumber('term')->name('parent.report');
});

// The page a printed report card's QR code opens, to check it is genuine
// (VerifyDocumentController). Public; rate limited so codes cannot be
// guessed in bulk.
Route::middleware(['throttle:30,1', ServerEditionOnly::class])->group(function () {
    Route::get('/verify', [VerifyDocumentController::class, 'form'])->name('verify.form');
    Route::get('/verify/{code}', [VerifyDocumentController::class, 'show'])->where('code', '[A-Za-z0-9-]{4,30}')->name('verify.show');
});

// Some hosts (e.g. InfinityFree) disable PHP's symlink(), so `storage:link`
// can't create public/storage. This serves the same files dynamically instead.
Route::get('/storage/{path}', function (string $path) {
    $disk = Storage::disk('public');
    $base = realpath($disk->path(''));
    $full = realpath($disk->path($path));

    // The trailing separator stops a sibling folder such as
    // app/public-old from passing the check.
    abort_unless($base && $full && str_starts_with($full, $base.DIRECTORY_SEPARATOR), 404);

    return response()->file($full);
})->where('path', '.*')->name('storage.local');
