<?php

use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\AuthPageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\NoticeBoardController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\FAQController;
use App\Http\Controllers\HomePageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OTPController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Models\User;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\Mahasiswa\MahasiswaController;
use App\Http\Controllers\pertukaranmhs\KepesertaanController;
use App\Http\Controllers\pertukaranmhs\PengisianDataKuliahController;
use App\Http\Controllers\Akademik\KartuRencanaStudyController;
use App\Http\Controllers\Akademik\KartuHasilStudiController;
use App\Http\Controllers\SaaS\{
    DashboardController,
    TenantController,
    PlanController,
    BillingController,
    UserManagementController,
    FinanceController,
    ActivityLogController,
    SettingsController,
};
use App\Http\Controllers\MenuController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

require __DIR__ . '/auth.php';

Route::get('/test-timezone', function () {
    return [
        'php_timezone' => ini_get('date.timezone'),
        'laravel_timezone' => config('app.timezone'),
        'current_time' => now()->format('Y-m-d H:i:s'),
    ];
});

Route::get('/', [HomeController::class,'index'])->middleware(
    [

        'XSS',
    ]
);
Route::get('home', [HomeController::class,'index'])->name('home')->middleware(
    [

        'XSS',
    ]
);
Route::get('dashboard', [HomeController::class,'index'])->name('dashboard')->middleware(
    [

        'XSS',
    ]
);

Route::prefix('menu')->name('menu.')->group(function () {
    Route::get('/', [MenuController::class, 'index'])->name('index');
    Route::post('/', [MenuController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [MenuController::class, 'edit'])->name('edit');
    Route::put('/{id}', [MenuController::class, 'update'])->name('update');
    Route::delete('/{id}', [MenuController::class, 'destroy'])->name('destroy');

    // Trash
    Route::get('/trash', [MenuController::class, 'trash'])->name('trash');
    Route::get('/restore/{id}', [MenuController::class, 'restore'])->name('restore');
    Route::delete('/force-delete/{id}', [MenuController::class, 'forceDelete'])->name('forceDelete');
});

//-------------------------------User-------------------------------------------

Route::resource('users', UserController::class)->middleware(
    [
        'auth',
        'XSS',
    ]
);


Route::get('login/otp', [OTPController::class, 'show'])->name('otp.show')->middleware(
    [

        'XSS',
    ]
);
Route::post('login/otp', [OTPController::class, 'check'])->name('otp.check')->middleware(
    [

        'XSS',
    ]
);
Route::get('login/2fa/disable', [OTPController::class, 'disable'])->name('2fa.disable')->middleware(['XSS',]);


// ------------------------------- Mahasiswa -------------------------------------------
Route::group(
    [
        'middleware' => [
            'auth',
            'XSS',
        ],
    ],
    function () {
        Route::resource('mahasiswa', MahasiswaController::class);
    }
);

// ------------------------------- Kepesertaan -------------------------------------------

Route::group(
    [
        'middleware' => [
            'auth',
            'XSS',
        ],
    ],
    function () {
         Route::get('kepesertaan', [KepesertaanController::class, 'index'])->name('kepesertaan.index');
         Route::post('kepesertaan', [KepesertaanController::class, 'store'])->name('kepesertaan.store');
         Route::delete('kepesertaan/{id}', [KepesertaanController::class, 'destroy'])->name('kepesertaan.destroy');
        
    }
);

// ------------------------------- Pengisian Data Kuliah -------------------------------------------
Route::group(
    [
        'middleware' => [
            'auth',
            'XSS',
        ],
    ],
    function () {
     Route::get('/pengisian_data_kuliah', [PengisianDataKuliahController::class, 'index'])
    ->name('pengisian_data_kuliah.index');

Route::get('/pengisian_data_kuliah/create', [PengisianDataKuliahController::class, 'create'])
    ->name('pengisian_data_kuliah.create');

Route::post('/pengisian_data_kuliah/store', [PengisianDataKuliahController::class, 'store'])
    ->name('pengisian_data_kuliah.store');

Route::delete('/pengisian_data_kuliah/{index}', [PengisianDataKuliahController::class, 'destroy'])
    ->name('pengisian_data_kuliah.destroy');
    }
);

// ------------------------------- Akademik - KRS -------------------------------------------

Route::group(
    [
        'middleware' => [
            'auth',
            'XSS',
        ],
    ],
    function () {
        // Tampilan awal
        Route::get('/krs', [KartuRencanaStudyController::class, 'index'])->name('akademik.krs.index');

        // API JSON untuk AJAX
        Route::get('/krs/semester/{semester}', [KartuRencanaStudyController::class, 'getSemesterData'])
            ->name('akademik.krs.semester');
    }
);

// ------------------------------- Akademik - Kartu hasil study -------------------------------------------

Route::group([
    'middleware' => [
        'auth',
        'XSS',
    ],
], function () {
    // Tampilan awal KHS
  // Tampilan awal KHS
    Route::get('/khs', [KartuHasilStudiController::class, 'index'])
        ->name('akademik.khs.index');

    // Proses form KHS
    Route::post('/khs/proses', [KartuHasilStudiController::class, 'proses'])
        ->name('khs.proses');

    // Tampilan form workload untuk mata kuliah tertentu
    Route::get('/workload/{kode}', [KartuHasilStudiController::class, 'workload'])
        ->name('akademik.workload'); // nama ini harus sama dengan yang di blade

    // Simpan workload
    Route::post('/workload/store', [KartuHasilStudiController::class, 'store'])
        ->name('workload.store');

    // Shortcut view Kartu Hasil Studi (bisa optional)
    Route::get('/kartu-hasil-study', [KartuHasilStudiController::class, 'index'])
        ->name('kartu_hasil_study.index');
});


// ------------------------------- SaaS Module -------------------------------------------
Route::group(['prefix' => 'saas', 'as' => 'saas.', 'middleware' => ['auth', 'XSS']], function () {

      // B. Tenant Management
Route::prefix('tenant')->name('tenant.')->group(function () {
    Route::get('/', [TenantController::class, 'index'])->name('index');
    Route::get('/create', [TenantController::class, 'create'])->name('create');
    Route::post('/store', [TenantController::class, 'store'])->name('store');
    Route::get('/edit/{tenant}', [TenantController::class, 'edit'])->name('edit');
    Route::put('/update/{tenant}', [TenantController::class, 'update'])->name('update');
    Route::delete('/destroy/{tenant}', [TenantController::class, 'destroy'])->name('destroy');

    // Settings
    Route::get('/settings/{tenant}', [TenantController::class, 'settings'])->name('settings');
    Route::put('/settings/{tenant}', [TenantController::class, 'updateSettings'])->name('settings.update');

    // Report
    Route::get('/report/{tenant}', [TenantController::class, 'report'])->name('report');
});


    // C. Subscription Plan
    Route::prefix('subscription')->name('subscription.')->group(function () {
        Route::get('/', [SubscriptionController::class, 'index'])->name('index');
        Route::get('/create', [SubscriptionController::class, 'create'])->name('create');
    });

    Route::prefix('billings')->name('billings.')->group(function () {
        // Halaman utama billing (Integrasi Payment Gateway / dashboard billing)
        Route::get('/', [BillingController::class, 'index'])->name('index');

        // Invoice
        Route::get('/invoice', [BillingController::class, 'invoice'])->name('invoice');
        Route::post('/invoice', [BillingController::class, 'storeInvoice'])->name('invoice.store');
        Route::delete('/invoice/{id}', [BillingController::class, 'destroyInvoice'])->name('invoice.destroy');

        // Items & Payments dalam invoice
        Route::post('/invoice/{invoiceId}/items', [BillingController::class, 'addItem'])->name('items.add');
        Route::post('/invoice/{invoiceId}/payments', [BillingController::class, 'recordPayment'])->name('payments.add');

        // Status pembayaran
        Route::get('/status', [BillingController::class, 'status'])->name('status');

        // Reminder otomatis
        Route::get('/reminder', [BillingController::class, 'reminder'])->name('reminder');
    });




    // E. User & Roles
    Route::get('/user', [UserController::class, 'index'])->name('user.index');
    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');

    // F. Finance


    Route::get('/finance/report', [FinanceController::class, 'report'])->name('finance.report');
    Route::get('/finance/report/{id}', [FinanceController::class, 'show'])->name('finance.show');


// G. Logs
Route::resource('logs', ActivityLogController::class)->only([
    'index','edit','update','destroy'
]);


    // H. Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/theme', [SettingsController::class, 'theme'])->name('theme');
        Route::get('/api', [SettingsController::class, 'api'])->name('api');
        Route::get('/domain', [SettingsController::class, 'domain'])->name('domain');
    });
});


//-------------------------------Subscription-------------------------------------------

Route::group(
    [
        'middleware' => [
            'auth',
            'XSS',
        ],
    ], function (){

    Route::resource('subscriptions', SubscriptionController::class);
    Route::get('coupons/history', [CouponController::class,'history'])->name('coupons.history');
    Route::delete('coupons/history/{id}/destroy', [CouponController::class,'historyDestroy'])->name('coupons.history.destroy');
    Route::get('coupons/apply', [CouponController::class, 'apply'])->name('coupons.apply');
    Route::resource('coupons', CouponController::class);
    Route::get('subscription/transaction', [SubscriptionController::class,'transaction'])->name('subscription.transaction');
}
);

//-------------------------------Subscription Payment-------------------------------------------

Route::group(
    [
        'middleware' => [
            'auth',
            'XSS',
        ],
    ], function (){

    Route::post('subscription/{id}/stripe/payment', [SubscriptionController::class,'stripePayment'])->name('subscription.stripe.payment');
}
);
//-------------------------------Settings-------------------------------------------
Route::group(
    [
        'middleware' => [
            'auth',
            'XSS',
        ],
    ], function (){
    Route::get('settings', [SettingController::class,'index'])->name('setting.index');

    Route::post('settings/account', [SettingController::class,'accountData'])->name('setting.account');
    Route::delete('settings/account/delete', [SettingController::class,'accountDelete'])->name('setting.account.delete');
    Route::post('settings/password', [SettingController::class,'passwordData'])->name('setting.password');
    Route::post('settings/general', [SettingController::class,'generalData'])->name('setting.general');
    Route::post('settings/smtp', [SettingController::class,'smtpData'])->name('setting.smtp');
    Route::get('settings/smtp-test', [SettingController::class, 'smtpTest'])->name('setting.smtp.test');
    Route::post('settings/smtp-test', [SettingController::class, 'smtpTestMailSend'])->name('setting.smtp.testing');
    Route::post('settings/payment', [SettingController::class,'paymentData'])->name('setting.payment');
    Route::post('settings/site-seo', [SettingController::class,'siteSEOData'])->name('setting.site.seo');
    Route::post('settings/google-recaptcha', [SettingController::class,'googleRecaptchaData'])->name('setting.google.recaptcha');
    Route::post('settings/company', [SettingController::class,'companyData'])->name('setting.company');
    Route::post('settings/2fa', [SettingController::class, 'twofaEnable'])->name('setting.twofa.enable');

    Route::get('footer-setting', [SettingController::class, 'footerSetting'])->name('footerSetting');
    Route::post('settings/footer', [SettingController::class,'footerData'])->name('setting.footer');

    Route::get('language/{lang}', [SettingController::class,'lanquageChange'])->name('language.change');
    Route::post('theme/settings', [SettingController::class,'themeSettings'])->name('theme.settings');
}
);


//-------------------------------Role & Permissions-------------------------------------------
Route::resource('permission', PermissionController::class)->middleware(
    [
        'auth',
        'XSS',
    ]
);

Route::resource('role', RoleController::class)->middleware(
    [
        'auth',
        'XSS',
    ]
);

// Manage Role Permissions
Route::get('role/{role}/manage', [RoleController::class, 'manage'])->name('role.manage')->middleware(['auth','XSS']);
Route::post('role/{role}/manage', [RoleController::class, 'updatePermissions'])->name('role.manage.update')->middleware(['auth','XSS']);


//-------------------------------Note-------------------------------------------
Route::resource('note', NoticeBoardController::class)->middleware(
    [
        'auth',
        'XSS',
    ]
);

//-------------------------------Contact-------------------------------------------
Route::resource('contact', ContactController::class)->middleware(
    [
        'auth',
        'XSS',
    ]
);

//-------------------------------logged History-------------------------------------------

Route::group(
    [
        'middleware' => [
            'auth',
            'XSS',
        ],
    ], function () {

    Route::get('logged/history', [UserController::class,'loggedHistory'])->name('logged.history');
    Route::get('logged/{id}/history/show', [UserController::class,'loggedHistoryShow'])->name('logged.history.show');
    Route::delete('logged/{id}/history', [UserController::class,'loggedHistoryDestroy'])->name('logged.history.destroy');
});


//-------------------------------Plan Payment-------------------------------------------
Route::group(
    [
        'middleware' => [
            'auth',
            'XSS',
        ],
    ], function (){
    Route::post('subscription/{id}/bank-transfer', [PaymentController::class, 'subscriptionBankTransfer'])->name('subscription.bank.transfer');
    Route::get('subscription/{id}/bank-transfer/action/{status}', [PaymentController::class, 'subscriptionBankTransferAction'])->name('subscription.bank.transfer.action');
    Route::post('subscription/{id}/paypal', [PaymentController::class, 'subscriptionPaypal'])->name('subscription.paypal');
    Route::get('subscription/{id}/paypal/{status}', [PaymentController::class, 'subscriptionPaypalStatus'])->name('subscription.paypal.status');
    Route::post('subscription/{id}/{user_id}/manual-assign-package', [PaymentController::class, 'subscriptionManualAssignPackage'])->name('subscription.manual_assign_package');
}
);

//-------------------------------Notification-------------------------------------------
Route::resource('notification', NotificationController::class)->middleware(
    [
        'auth',
        'XSS',

    ]
 );

 Route::get('email-verification/{token}', [VerifyEmailController::class, 'verifyEmail'])->name('email-verification')->middleware(
    [
        'XSS',
    ]
);

//-------------------------------FAQ-------------------------------------------
Route::resource('FAQ', FAQController::class)->middleware(
    [
        'auth',
        'XSS',
    ]
);

//-------------------------------Home Page-------------------------------------------
Route::resource('homepage', HomePageController::class)->middleware(
    [
        'auth',
        'XSS',
    ]
);
//-------------------------------FAQ-------------------------------------------
Route::resource('pages', PageController::class)->middleware(
    [
        'auth',
        'XSS',
    ]
);

//-------------------------------Auth page-------------------------------------------
Route::resource('authPage', AuthPageController::class)->middleware(
    [
        'auth',
        'XSS',
    ]
);


//-------------------------------Document-------------------------------------------

Route::group(
    [
        'middleware' => [
            'auth',
            'XSS',
        ],
    ], function () {
    Route::get('document/history', [DocumentController::class,'history'])->name('document.history');
    Route::resource('document', DocumentController::class);
    Route::get('my-document', [DocumentController::class,'myDocument'])->name('document.my-document');
    Route::get('document/{id}/comment', [DocumentController::class,'comment'])->name('document.comment');
    Route::post('document/{id}/comment', [DocumentController::class,'commentData'])->name('document.comment');
    Route::get('document/{id}/reminder', [DocumentController::class,'reminder'])->name('document.reminder');
    Route::get('document/{id}/add-reminder', [DocumentController::class, 'addReminder'])->name('document.add.reminder');
    Route::get('document/{id}/version-history', [DocumentController::class,'versionHistory'])->name('document.version.history');
    Route::post('document/{id}/version-history', [DocumentController::class,'newVersion'])->name('document.new.version');
    Route::get('document/{id}/share', [DocumentController::class,'shareDocument'])->name('document.share');
    Route::post('document/{id}/share', [DocumentController::class,'shareDocumentData'])->name('document.share');
    Route::get('document/{id}/add-share', [DocumentController::class, 'addshareDocumentData'])->name('document.add.share');
    Route::delete('document/{id}/share/destroy', [DocumentController::class,'shareDocumentDelete'])->name('document.share.destroy');
    Route::get('document/{id}/send-email', [DocumentController::class,'sendEmail'])->name('document.send.email');
    Route::post('document/{id}/send-email', [DocumentController::class,'sendEmailData'])->name('document.send.email');
    Route::get('logged/history', [DocumentController::class,'loggedHistory'])->name('logged.history');
    Route::get('logged/{id}/history/show', [DocumentController::class,'loggedHistoryShow'])->name('logged.history.show');
    Route::delete('logged/{id}/history', [DocumentController::class,'loggedHistoryDestroy'])->name('logged.history.destroy');



});

//-------------------------------Reminder-------------------------------------------

Route::group(
    [
        'middleware' => [
            'auth',
            'XSS',
        ],
    ], function () {
    Route::resource('reminder', ReminderController::class);
    Route::get('my-reminder', [ReminderController::class,'myReminder'])->name('my-reminder');

});
//-------------------------------Category, Sub Category & Tag-------------------------------------------

Route::get('category/{id}/sub-category', [CategoryController::class,'getSubcategory'])->name('category.sub-category');
Route::resource('category', CategoryController::class)->middleware(
    [
        'auth',
        'XSS',
    ]
);
Route::resource('sub-category', SubCategoryController::class)->middleware(
    [
        'auth',
        'XSS',
    ]
);
Route::resource('tag', TagController::class)->middleware(
    [
        'auth',
        'XSS',
    ]
);


//-------------------------------Plan Payment-------------------------------------------

Route::group(
    [
        'middleware' => [
            'auth',
            'XSS',
        ],
    ], function (){

    Route::post('subscription/{id}/bank-transfer', [PaymentController::class, 'subscriptionBankTransfer'])->name('subscription.bank.transfer');
    Route::get('subscription/{id}/bank-transfer/action/{status}', [PaymentController::class, 'subscriptionBankTransferAction'])->name('subscription.bank.transfer.action');
    Route::post('subscription/{id}/paypal', [PaymentController::class, 'subscriptionPaypal'])->name('subscription.paypal');
    Route::get('subscription/{id}/paypal/{status}', [PaymentController::class, 'subscriptionPaypalStatus'])->name('subscription.paypal.status');
    Route::get('subscription/flutterwave/{sid}/{tx_ref}', [PaymentController::class, 'subscriptionFlutterwave'])->name('subscription.flutterwave');
}
);



Route::get('page/{slug}', [PageController::class, 'page'])->name('page');
//-------------------------------FAQ-------------------------------------------
Route::impersonate();

