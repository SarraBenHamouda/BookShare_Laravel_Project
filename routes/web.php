<?php
use App\Http\Controllers\Backend\ChartController;
use App\Http\Controllers\Backend\BorrowRequestController;
use App\Http\Controllers\Backend\TransactionController;
use App\Http\Controllers\Backend\WishlistController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\ExchangeController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Frontend\BorrowRequestControlFrontend;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\Frontend\ReviewController;
use App\Http\Controllers\Frontend\BookController;
use App\Livewire\Privacy;
use App\Livewire\Terms;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/

// home route
Route::get('home', [FrontendController::class, 'index'])->name('home');

// Language Switch
Route::get('language/{language}', [LanguageController::class, 'switch'])->name('language.switch');

Route::get('dashboard', [FrontendController::class, 'index'])->name('dashboard');

// pages
Route::get('terms', Terms::class)->name('terms');
Route::get('privacy', Privacy::class)->name('privacy');

Route::group(['namespace' => 'App\Http\Controllers\Frontend', 'as' => 'frontend.'], function () {
    Route::get('/', 'FrontendController@index')->name('index');

    // ADDING FRONTOFFICE ROUTE IN HERE
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/communities', 'FrontendController@communities')->name('communities.index');
    Route::get('/reviews', 'FrontendController@reviews')->name('reviews.index');
    Route::get('/about', 'FrontendController@about')->name('about');
    Route::get('/contact', 'FrontendController@contact')->name('contact');
    Route::get('/faq', 'FrontendController@faq')->name('faq');

    // Public Meetup Routes
    Route::get('/meetups', 'MeetupController@index')->name('meetups.index');
    Route::get('/meetups/{id}', 'MeetupController@show')->name('meetups.show');
    Route::get('/meetups/create', 'MeetupController@create')->name('meetups.create');
    Route::post('/meetups', 'MeetupController@store')->name('meetups.store');

    // Location Routes
    Route::post('/location/set', 'LocationController@setLocation')->name('location.set')->middleware('auth');
    Route::get('/location/get', 'LocationController@getUserLocation')->name('location.get')->middleware('auth');

    // Borrow routes - Frontend
    Route::prefix('borrow')->name('borrow.')->middleware(['auth'])->group(function () {
        Route::get('/', [BorrowRequestControlFrontend::class, 'index'])->name('index');
        Route::get('/my-requests', [BorrowRequestControlFrontend::class, 'myRequests'])->name('my-requests');
        Route::get('/{book}/create', [BorrowRequestControlFrontend::class, 'create'])->name('create');
        Route::post('/{book}', [BorrowRequestControlFrontend::class, 'store'])->name('store');
        Route::get('/requests/{borrowRequest}', [BorrowRequestControlFrontend::class, 'show'])->name('show');
        Route::delete('/requests/{borrowRequest}', [BorrowRequestControlFrontend::class, 'cancel'])->name('cancel');
    });

    // Authenticated users routes
    Route::group(['middleware' => ['auth']], function () {
        $module_name = 'users';
        $controller_name = 'UserController';
        Route::get('profile/edit', ['as' => "{$module_name}.profileEdit", 'uses' => "{$controller_name}@profileEdit"]);
        Route::patch('profile/edit', ['as' => "{$module_name}.profileUpdate", 'uses' => "{$controller_name}@profileUpdate"]);
        Route::get('profile/changePassword', ['as' => "{$module_name}.changePassword", 'uses' => "{$controller_name}@changePassword"]);
        Route::patch('profile/changePassword', ['as' => "{$module_name}.changePasswordUpdate", 'uses' => "{$controller_name}@changePasswordUpdate"]);
        Route::get('profile/{username?}', ['as' => "{$module_name}.profile", 'uses' => "{$controller_name}@profile"]);
        Route::get("{$module_name}/emailConfirmationResend", ['as' => "{$module_name}.emailConfirmationResend", 'uses' => "{$controller_name}@emailConfirmationResend"]);
        Route::delete("{$module_name}/userProviderDestroy", ['as' => "{$module_name}.userProviderDestroy", 'uses' => "{$controller_name}@userProviderDestroy"]);

        // Protected Meetup Routes
        Route::get('/my-meetups', 'MeetupController@myMeetups')->name('meetups.my-meetups');
    });
});

/*
|--------------------------------------------------------------------------
| Backend Routes
|--------------------------------------------------------------------------
*/
Route::group([
    'namespace' => 'App\Http\Controllers\Backend',
    'prefix' => 'admin',
    'as' => 'backend.',
    'middleware' => ['auth', 'can:view_backend']
], function () {
    // Backend Dashboard
    Route::get('/', 'BackendController@index')->name('home');
    Route::get('dashboard', 'BackendController@index')->name('dashboard');

     /*
    |--------------------------------------------------------------------------
    | Chart Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/chart', [ChartController::class, 'index'])->name('chart.index');
    Route::get('/chart/export-pdf', [ChartController::class, 'exportPDF'])->name('chart.exportPDF');
    Route::get('/chart/export-excel', [ChartController::class, 'exportExcel'])->name('chart.exportExcel');

    /*
    |--------------------------------------------------------------------------
    | Books Routes - BackOffice
    |--------------------------------------------------------------------------
    */
    Route::prefix('books')->name('books.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Backend\BackendBookController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Backend\BackendBookController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\Backend\BackendBookController::class, 'store'])->name('store');
        Route::get('/{book}', [\App\Http\Controllers\Backend\BackendBookController::class, 'show'])->name('show');
        Route::get('/{book}/edit', [\App\Http\Controllers\Backend\BackendBookController::class, 'edit'])->name('edit');
        Route::put('/{book}', [\App\Http\Controllers\Backend\BackendBookController::class, 'update'])->name('update');
        Route::delete('/{book}', [\App\Http\Controllers\Backend\BackendBookController::class, 'destroy'])->name('destroy');
        Route::patch('/{book}/toggle-availability', [\App\Http\Controllers\Backend\BackendBookController::class, 'toggleAvailability'])->name('toggle-availability');
        Route::get('/export', [\App\Http\Controllers\Backend\BackendBookController::class, 'export'])->name('export');
        Route::post('/bulk-action', [\App\Http\Controllers\Backend\BackendBookController::class, 'bulkAction'])->name('bulk-action');
    });

    /*
    |--------------------------------------------------------------------------
    | Categories Routes - BackOffice ✅
    |--------------------------------------------------------------------------
    */
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('/create', [CategoryController::class, 'create'])->name('create');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::get('/{category}', [CategoryController::class, 'show'])->name('show');
        Route::get('/{category}/edit', [CategoryController::class, 'edit'])->name('edit');
        Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | Borrow Requests Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('borrow-requests')->name('borrow-requests.')->group(function () {
        Route::get('/', [BorrowRequestController::class, 'index'])->name('index');
        Route::get('/create', [BorrowRequestController::class, 'create'])->name('create');
        Route::post('/', [BorrowRequestController::class, 'store'])->name('store');
        Route::get('/{borrowRequest}', [BorrowRequestController::class, 'show'])->name('show');
        Route::get('/{borrowRequest}/edit', [BorrowRequestController::class, 'edit'])->name('edit');
        Route::patch('/{borrowRequest}', [BorrowRequestController::class, 'update'])->name('update');
        Route::post('/{borrowRequest}/approve', [BorrowRequestController::class, 'approve'])->name('approve');
        Route::post('/{borrowRequest}/reject', [BorrowRequestController::class, 'reject'])->name('reject');
        Route::delete('/{borrowRequest}', [BorrowRequestController::class, 'destroy'])->name('destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | Debug Storage (for development)
    |--------------------------------------------------------------------------
    */
    Route::get('/debug-storage', function () {
        echo "<h1>Storage Debug</h1>";
        echo "Default Disk: " . config('filesystems.default') . "<br>";
        echo "Public Disk Root: " . storage_path('app/public') . "<br>";

        $linkPath = public_path('storage');
        echo "Storage Link Exists: " . (is_link($linkPath) ? 'YES' : 'NO') . "<br>";

        echo "<h2>Files in book-covers:</h2>";
        $coverFiles = Storage::disk('public')->files('book-covers');
        foreach ($coverFiles as $file) {
            echo "- " . $file . " (URL: " . Storage::url($file) . ")<br>";
        }

        echo "<h2>Files in book-pdfs:</h2>";
        $pdfFiles = Storage::disk('public')->files('book-pdfs');
        foreach ($pdfFiles as $file) {
            echo "- " . $file . " (URL: " . Storage::url($file) . ")<br>";
        }

        return "Debug complete";
    });

    /*
    |--------------------------------------------------------------------------
    | Settings, Notifications, Roles, Users, etc.
    |--------------------------------------------------------------------------
    */
    Route::group(['middleware' => ['can:edit_settings']], function () {
        $module_name = 'settings';
        $controller_name = 'SettingController';
        Route::get("{$module_name}", "{$controller_name}@index")->name("{$module_name}.index");
        Route::post("{$module_name}", "{$controller_name}@store")->name("{$module_name}.store");
    });

    $module_name = 'notifications';
    $controller_name = 'NotificationsController';
    Route::get("{$module_name}", ['as' => "{$module_name}.index", 'uses' => "{$controller_name}@index"]);
    Route::get("{$module_name}/markAllAsRead", ['as' => "{$module_name}.markAllAsRead", 'uses' => "{$controller_name}@markAllAsRead"]);
    Route::delete("{$module_name}/deleteAll", ['as' => "{$module_name}.deleteAll", 'uses' => "{$controller_name}@deleteAll"]);
    Route::get("{$module_name}/{id}", ['as' => "{$module_name}.show", 'uses' => "{$controller_name}@show"]);

    $module_name = 'backups';
    $controller_name = 'BackupController';
    Route::get("{$module_name}", ['as' => "{$module_name}.index", 'uses' => "{$controller_name}@index"]);
    Route::get("{$module_name}/create", ['as' => "{$module_name}.create", 'uses' => "{$controller_name}@create"]);
    Route::get("{$module_name}/download/{file_name}", ['as' => "{$module_name}.download", 'uses' => "{$controller_name}@download"]);
    Route::get("{$module_name}/delete/{file_name}", ['as' => "{$module_name}.delete", 'uses' => "{$controller_name}@delete"]);

    $module_name = 'roles';
    $controller_name = 'RolesController';
    Route::resource("{$module_name}", "{$controller_name}");

    $module_name = 'users';
    $controller_name = 'UserController';
    Route::get("{$module_name}/{id}/resend-email-confirmation", ['as' => "{$module_name}.emailConfirmationResend", 'uses' => "{$controller_name}@emailConfirmationResend"]);
    Route::delete("{$module_name}/user-provider-destroy", ['as' => "{$module_name}.userProviderDestroy", 'uses' => "{$controller_name}@userProviderDestroy"]);
    Route::get("{$module_name}/{id}/change-password", ['as' => "{$module_name}.changePassword", 'uses' => "{$controller_name}@changePassword"]);
    Route::patch("{$module_name}/{id}/change-password", ['as' => "{$module_name}.changePasswordUpdate", 'uses' => "{$controller_name}@changePasswordUpdate"]);
    Route::get("{$module_name}/trashed", ['as' => "{$module_name}.trashed", 'uses' => "{$controller_name}@trashed"]);
    Route::patch("{$module_name}/{id}/trashed", ['as' => "{$module_name}.restore", 'uses' => "{$controller_name}@restore"]);
    Route::resource("{$module_name}", "{$controller_name}");

    $module_name = 'meetups';
    $controller_name = 'MeetupController';
    Route::resource("{$module_name}", "{$controller_name}");

    $module_name = 'locations';
    $controller_name = 'LocationController';
    Route::resource("{$module_name}", "{$controller_name}");

    $module_name = 'wishlist';
    $controller_name = 'App\Http\Controllers\Backend\WishlistController';
    Route::resource($module_name, $controller_name);

    $module_name = 'exchanges';
    $controller_name = 'ExchangeController';
    Route::resource("{$module_name}", "{$controller_name}");
});

/*
|--------------------------------------------------------------------------
| File Manager Routes
|--------------------------------------------------------------------------
*/
Route::group(['prefix' => 'laravel-filemanager', 'middleware' => ['web', 'auth', 'can:view_backend']], function () {
    \UniSharp\LaravelFilemanager\Lfm::routes();
});

/*
|--------------------------------------------------------------------------
| Book Review Routes
|--------------------------------------------------------------------------
*/
Route::get('/books/{book}/reviews', [ReviewController::class, 'index'])->name('reviews.index');
Route::get('/books/{book}/reviews/create', [ReviewController::class, 'create'])->name('reviews.create');
Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy')->middleware('auth');
Route::get('/books/reviews-preview', [ReviewController::class, 'reviewsPreview'])->name('reviews.preview');
Route::get('/my-reviews', [ReviewController::class, 'myReviews'])->name('reviews.my');
