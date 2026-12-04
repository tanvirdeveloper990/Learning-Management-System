<?php

use App\Http\Controllers\Auth\PhoneAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\SslCommerzPaymentController;
use App\Http\Controllers\User\UserCourseController;
use App\Http\Controllers\User\UserEbookOrderController;
use App\Http\Controllers\User\UserQuizController;
use App\Http\Controllers\User\UserShopOrderController;
use App\Http\Controllers\SitemapController;
use App\Models\Module;
use App\Models\ModuleFile;

Route::get('auth/{provider}', [WebsiteController::class, 'redirect'])->name('social.redirect');
Route::get('auth/{provider}/callback', [WebsiteController::class, 'callback'])->name('social.callback');

/*
|--------------------------------------------------------------------------
| /migrate — লাইভ সার্ভারে নতুন ফিচারের টেবিল তৈরি / আপডেট
|--------------------------------------------------------------------------
| শুধু নিচের migration গুলো চলে (File Quiz, Live Class, Course Email)।
| আগে চলে থাকলে আবার চলবে না, তাই বারবার খুললেও কোনো ক্ষতি নেই।
| নিরাপত্তার জন্য শুধু অ্যাডমিন লগইন থাকলেই কাজ করবে।
*/
Route::get('/migrate', function () {
    // অ্যাডমিন লগইন না থাকলে অ্যাডমিন লগইন পেজে পাঠানো
    if (!Auth::guard('admin')->check()) {
        return redirect()->route('admin.login.form');
    }

    $migrations = [
        'database/migrations/2026_12_01_120000_add_file_based_quiz_support.php',   // File Based Quiz + Quiz Result
        'database/migrations/2026_12_01_180000_create_live_classes_table.php',     // Course-wise Live Class
        'database/migrations/2026_12_01_200000_create_email_campaigns_table.php',  // Email Students
        'database/migrations/2026_12_02_100000_create_notices_table.php',          // Notice board
    ];

    try {
        Artisan::call('migrate', ['--path' => $migrations, '--force' => true]);
        $output = Artisan::output();

        Artisan::call('optimize:clear');
        $ok = true;
    } catch (\Throwable $e) {
        $output = $e->getMessage();
        $ok = false;
    }

    $rows = collect($migrations)->map(function ($path) {
        $name = basename($path, '.php');
        $ran = \Illuminate\Support\Facades\DB::table('migrations')->where('migration', $name)->exists();
        return '<tr><td>' . e($name) . '</td><td style="color:' . ($ran ? '#15803d' : '#b91c1c') . ';font-weight:700">' . ($ran ? '✔ Done' : '✘ Not run') . '</td></tr>';
    })->implode('');

    return response(
        '<!doctype html><meta charset="utf-8"><title>Migrate</title>'
        . '<body style="font-family:Segoe UI,sans-serif;background:#f4f2ff;padding:30px">'
        . '<div style="max-width:760px;margin:auto;background:#fff;border-radius:14px;padding:24px;box-shadow:0 4px 20px rgba(0,0,0,.06)">'
        . '<h2 style="margin-top:0;color:' . ($ok ? '#15803d' : '#b91c1c') . '">' . ($ok ? 'Database update সম্পন্ন ✔' : 'Migration এ সমস্যা হয়েছে ✘') . '</h2>'
        . '<table style="width:100%;border-collapse:collapse;font-size:14px" border="1" cellpadding="8">'
        . '<tr style="background:#f3f0fc"><th align="left">Migration</th><th align="left">Status</th></tr>' . $rows . '</table>'
        . '<h4>Output</h4><pre style="background:#0f172a;color:#e2e8f0;padding:14px;border-radius:10px;white-space:pre-wrap">' . e(trim($output) ?: 'Nothing to migrate.') . '</pre>'
        . '</div></body>',
        $ok ? 200 : 500
    );
})->name('run.migrate');

Route::get('/cmd', function () {
   
    // Artisan::call('make:controller SitemapController');
    // Artisan::call('storage:link');
    // Artisan::call('optimize:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    return 'Done';
});



Route::post('/set-locale', function () {
    session(['locale' => request('locale')]);
    return back();
})->name('setLocale');





Route::get('/', [WebsiteController::class, 'index'])->name('index');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::get('/ebooks', [WebsiteController::class, 'ebook'])->name('ebook');
Route::get('/ebook-preview/{slug}', [WebsiteController::class, 'ebookPreviewStream'])->name('ebook.preview.stream');
Route::get('/shop', [WebsiteController::class, 'shopPage'])->name('shop');
Route::get('/notices', [\App\Http\Controllers\NoticeBoardController::class, 'index'])->name('notices.index');
Route::get('/class/{slug}', [WebsiteController::class, 'coursesByClass'])->name('courses.by-class');
Route::get('/preparation/{slug}', [WebsiteController::class, 'coursesByPreparation'])->name('courses.by-preparation');
Route::get('/course/{slug}', [WebsiteController::class, 'courseSingle'])->name('course.single');
Route::post('/course-order-store', [WebsiteController::class, 'courseOrderStore'])->name('course.order.store');
Route::get('/all-courses', [WebsiteController::class, 'allCourses'])->name('all.courses');
Route::get('/free-courses', [WebsiteController::class, 'freeCourses'])->name('free.courses');



Route::get('/brands', [WebsiteController::class, 'brands'])->name('brands');
Route::get('/showrooms', [WebsiteController::class, 'showrooms'])->name('showrooms');
Route::get('/showrooms/{id}', [WebsiteController::class, 'showroomDetail'])->name('showroom.detail');

Route::get('/about', [WebsiteController::class, 'about'])->name('about');
Route::get('/sellers', [WebsiteController::class, 'sellers'])->name('sellers');
Route::get('/seller/{slug}', [WebsiteController::class, 'shop'])->name('seller.show');
Route::get('/seller-register', [WebsiteController::class, 'sellerRegister'])->name('seller.register');
Route::get('/seller-login', [WebsiteController::class, 'sellerLogin'])->name('seller.login');
Route::post('/seller/register', [WebsiteController::class, 'storeSeller'])->name('seller.register.store');


Route::get('/affiliate-register', [WebsiteController::class, 'affiliateRegister'])->name('affiliate.register');
Route::get('/affiliate-login', [WebsiteController::class, 'affiliateLogin'])->name('affiliate.login');
Route::post('/affiliate/register', [WebsiteController::class, 'storeaffiliate'])->name('affiliate.register.store');


// routes/web.php
Route::post('/review/store', [WebsiteController::class, 'reviewstore'])->name('review.store');


Route::get('/products', [WebsiteController::class, 'products'])->name('products');
Route::get('/blogs/{slug}', [WebsiteController::class, 'singleBlog'])->name('blogs-single');
Route::get('blogs', [WebsiteController::class, 'blogs'])->name('all-blogs');

Route::get('/product/{slug}/ref/{referal_code}', [WebsiteController::class, 'productSingleAffiliateReferal'])->name('referal.product');
Route::get('/product/{slug}/user/{referal_code}', [WebsiteController::class, 'productSingleAffiliateReferalUser'])->name('user.referal.product');
Route::get('/product/{slug}/affiliate/{affiliate_id}', [WebsiteController::class, 'productSingleAffiliate'])->name('product.show');
Route::get('/product/{slug}', [WebsiteController::class, 'productSingle'])->name('product.single');

Route::get('/checkout', [WebsiteController::class, 'checkout'])->name('checkout');
Route::post('/order-store', [WebsiteController::class, 'orderStore'])->name('order.store');
Route::post('/ebook-order-store', [WebsiteController::class, 'ebookOrderStore'])->name('ebook.order.store');
Route::get('/ebook-download/{orderId}/{productId}', [WebsiteController::class, 'ebookDownload'])->name('ebook.download.public');

// Track Order
Route::get('/track-order', [WebsiteController::class, 'trackorder'])->name('track.order');
Route::get('/ebook-download/{order_id}/{product_id}', [WebsiteController::class, 'ebookSuccessDownload'])->name('ebook.success.download');
Route::get('/success/{order_id}', [WebsiteController::class, 'orderSuccess'])->name('order.success');

Route::get('/refresh-csrf-token', function () {
    return response()->json(['token' => csrf_token()]);
})->name('refresh.csrf');




// SSLCOMMERZ Start
Route::get('/example1', [SslCommerzPaymentController::class, 'exampleEasyCheckout']);
Route::get('/example2', [SslCommerzPaymentController::class, 'exampleHostedCheckout']);

Route::post('/pay-via-ajax', [SslCommerzPaymentController::class, 'payViaAjax']);

Route::post('/pay', [SslCommerzPaymentController::class, 'pay'])->name('pay');
Route::post('/fail', [SslCommerzPaymentController::class, 'fail'])->name('fail');
Route::post('/cancel', [SslCommerzPaymentController::class, 'cancel'])->name('cancel');
Route::post('/ipn', [SslCommerzPaymentController::class, 'ipn']);

//SSLCOMMERZ END





Route::get('categories/{slug}', [WebsiteController::class, 'categories'])->name('categories');
Route::get('/subcategory/{id}/products', [WebsiteController::class, 'subcategoryProducts'])->name('subcategory.products');
Route::get('/live-search', [WebsiteController::class, 'liveSearch'])->name('product.liveSearch');
Route::post('/coupon/validate', [WebsiteController::class, 'validateCoupon'])->name('coupon.validate');



Route::get('/reviews', [WebsiteController::class, 'reviews'])->name('reviews');
Route::get('/contacts', [WebsiteController::class, 'contacts'])->name('contacts');
Route::post('/contacts-store', [WebsiteController::class, 'contactStore'])->name('contact.store');
Route::get('/how-to-buy', [WebsiteController::class, 'howToBuy'])->name('how.to.buy');


Route::get('/delivery-policy', [WebsiteController::class, 'deliveryPolicy'])->name('delivery-policy');
Route::get('/return-policy', [WebsiteController::class, 'returnPolicy'])->name('return-policy');
Route::get('/refund-policy', [WebsiteController::class, 'refundPolicy'])->name('refund-policy');
Route::get('/terms-and-condition', [WebsiteController::class, 'warrantyPolicy'])->name('warranty-policy');
Route::get('/privacy-policy', [WebsiteController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('trade-license', [WebsiteController::class, 'tradelicense'])->name('trade-license');


Route::get('/about-us', [WebsiteController::class, 'aboutUs'])->name('about-us');
Route::get('/complaint', [WebsiteController::class, 'complaint'])->name('complaint');
Route::POST('/complaint-store', [WebsiteController::class, 'complaintStore'])->name('complaint.store');


Auth::routes(); // ✅ Removed ['verify' => true]

Route::get('/test-sms/{phone}', function ($phone) {
    $apiKey   = config('services.bulksms.api_key');
    $senderId = config('services.bulksms.sender_id');
 
    // Config ঠিকভাবে load হয়েছে কিনা প্রথমে চেক
    if (!$apiKey || !$senderId) {
        return response()->json([
            'error' => 'API key / sender id config এ পাওয়া যায়নি। .env ঠিক আছে কিনা আর php artisan config:clear করেছ কিনা চেক করো।',
            'api_key_loaded' => $apiKey ? 'yes' : 'NO — MISSING',
            'sender_id_loaded' => $senderId ? 'yes' : 'NO — MISSING',
        ]);
    }
 
    $formattedPhone = \App\Services\SmsService::formatPhone($phone);
 
    $response = \Illuminate\Support\Facades\Http::timeout(10)->get('http://bulksmsbd.net/api/smsapi', [
        'api_key'  => $apiKey,
        'type'     => 'text',
        'number'   => $formattedPhone,
        'senderid' => $senderId,
        'message'  => 'Test OTP is 123456',
    ]);
 
    return response()->json([
        'sent_to'          => $formattedPhone,
        'http_status'      => $response->status(),
        'raw_response'      => $response->body(),
        'parsed_json'       => $response->json(),
    ]);
});

Route::middleware('guest')->group(function () {
 
    // ===== Registration (Phone + OTP) =====
    Route::get('register-phone', [PhoneAuthController::class, 'showRegisterForm'])->name('phone.register');
    Route::post('register-phone/send-otp', [PhoneAuthController::class, 'sendRegisterOtp'])->name('phone.register.send-otp');
    Route::get('register-phone/verify', [PhoneAuthController::class, 'showRegisterOtpForm'])->name('phone.register.verify.form');
    Route::post('register-phone/verify', [PhoneAuthController::class, 'verifyRegisterOtp'])->name('phone.register.verify');
 
    // ===== Forgot Password (Phone + OTP) =====
    Route::get('forgot-password-phone', [PhoneAuthController::class, 'showForgotForm'])->name('phone.forgot');
    Route::post('forgot-password-phone/send-otp', [PhoneAuthController::class, 'sendForgotOtp'])->name('phone.forgot.send-otp');
    Route::get('forgot-password-phone/verify', [PhoneAuthController::class, 'showResetForm'])->name('phone.forgot.verify.form');
    Route::post('forgot-password-phone/reset', [PhoneAuthController::class, 'resetPassword'])->name('phone.forgot.reset');
 
    // ===== Resend OTP (শেয়ার্ড — registration ও reset দুইটার জন্যই) =====
    Route::post('otp/resend', [PhoneAuthController::class, 'resendOtp'])->name('phone.otp.resend');
});

// User Dashboard
Route::middleware(['auth', 'no.admin'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::post('/user/location/save', [HomeController::class, 'saveLocation'])->name('user.location.save');
    Route::get('settings', [HomeController::class, 'settings'])->name('user.settings');
    Route::get('profile', [HomeController::class, 'profile'])->name('user.profile');
    Route::get('profile/edit', [HomeController::class, 'profileEdit'])->name('user.profile.edit');
    Route::put('/profile/update', [HomeController::class, 'update'])->name('user.profile.update');
    Route::get('password/edit', [HomeController::class, 'passwordEdit'])->name('user.password.edit');
    Route::post('/password-update', [HomeController::class, 'updatePassword'])->name('user.password.update');
    Route::post('/wishlist/add', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::get('/wishlist/list', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::get('/order/list', [WishlistController::class, 'Orderindex'])->name('order.index');
    Route::get('/order/view/{id}', [WishlistController::class, 'orderView'])->name('order.view');

    Route::get('/levels', [WishlistController::class, 'level'])->name('levels');
    Route::get('/sales-products', [WishlistController::class, 'salesProducts'])->name('sales-products');

    Route::get('sales-earning', [WishlistController::class, 'salesProductsEarning'])->name('sales-earning');
    Route::get('sales-withdrawal-history', [WishlistController::class, 'salesProductsWithdrawalHistory'])->name('sales-withdrawal-history');
    Route::get('level-withdrawal', [WishlistController::class, 'levelWithdrawal'])->name('level-withdraw');
    Route::post('/withdraw-level-store', [WishlistController::class, 'storeWithdrawLevel'])->name('withdraw-level.store');

    // ================= User: Ebook Orders =================
    Route::get('/my-ebooks', [UserEbookOrderController::class, 'index'])->name('user.ebooks.index');
    Route::get('/my-ebooks/{id}', [UserEbookOrderController::class, 'show'])->name('user.ebooks.show');
    Route::get('/my-ebooks/{orderId}/download/{productId}', [UserEbookOrderController::class, 'download'])->name('user.ebooks.download');


    // ================= User: Shop Orders =================
    Route::get('/my-shop-orders', [UserShopOrderController::class, 'index'])->name('user.shop-orders.index');
    Route::get('/my-shop-orders/{id}', [UserShopOrderController::class, 'show'])->name('user.shop-orders.show');

    // ================= User: My Courses =================
    Route::get('/my-courses', [UserCourseController::class, 'index'])->name('user.courses.index');
    Route::get('/my-courses/{slug}', [UserCourseController::class, 'show'])->name('user.courses.show');

    // ================= User: Quiz Attempt =================
    Route::post('/my-courses/quiz/{quiz}/start', [UserQuizController::class, 'start'])->name('user.quiz.start');
    Route::get('/my-courses/quiz/attempt/{attempt}', [UserQuizController::class, 'attempt'])->name('user.quiz.attempt');
    Route::get('/my-courses/quiz/attempt/{attempt}/question/{index}', [UserQuizController::class, 'question'])->name('user.quiz.question');
    Route::post('/my-courses/quiz/attempt/{attempt}/answer', [UserQuizController::class, 'submitAnswer'])->name('user.quiz.answer');
    Route::post('/my-courses/quiz/attempt/{attempt}/finish', [UserQuizController::class, 'finish'])->name('user.quiz.finish');
    Route::get('/my-courses/quiz/attempt/{attempt}/result', [UserQuizController::class, 'result'])->name('user.quiz.result');

    // ================= User: File-based Quiz =================
    Route::get('/my-courses/quiz/attempt/{attempt}/question-file/{file}', [UserQuizController::class, 'questionFile'])->name('user.quiz.question-file');
    Route::post('/my-courses/quiz/attempt/{attempt}/upload', [UserQuizController::class, 'uploadAnswerFile'])->name('user.quiz.upload');
    Route::delete('/my-courses/quiz/attempt/{attempt}/answer-file/{file}', [UserQuizController::class, 'deleteAnswerFile'])->name('user.quiz.answer-file.delete');
    Route::get('/my-courses/quiz/attempt/{attempt}/answer-file/{file}', [UserQuizController::class, 'answerFile'])->name('user.quiz.answer-file');
    Route::post('/my-courses/quiz/attempt/{attempt}/submit-files', [UserQuizController::class, 'submitFiles'])->name('user.quiz.submit-files');

    // ================= User: Protected Video Stream =================
   Route::get('/my-courses/module/{module}/stream', [UserCourseController::class, 'streamModule'])->name('user.module.stream');
   Route::get('/my-courses/module-file/{file}/stream', [UserCourseController::class, 'streamFile'])->name('user.module.file.stream');



});

require __DIR__.'/admin.php';
require __DIR__.'/vendor.php';
require __DIR__.'/affiliate.php';




// php artisan migrate:refresh --path=database/migrations/2026_08_02_134940_create_quiz_attempt_answers_table.php
// php artisan migrate:refresh --path=database/migrations/2026_08_02_134948_create_quiz_attempts_table.php