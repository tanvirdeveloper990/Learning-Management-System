<?php

use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\AboutUsController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AffiliatesController;
use App\Http\Controllers\Admin\AffiliateWithdrawController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\BannarController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CampingController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ColorController;
use App\Http\Controllers\Admin\CommissionLevelController;
use App\Http\Controllers\Admin\CommonSectionController;
use App\Http\Controllers\Admin\NavigationController;
use App\Http\Controllers\Admin\LegalPolicyController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\CourseCategoryController;
use App\Http\Controllers\Admin\CourseContentController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\CourseManageController;
use App\Http\Controllers\Admin\CourseOrderController;
use App\Http\Controllers\Admin\CustomerContactController;
use App\Http\Controllers\Admin\CustomerReviewController;
use App\Http\Controllers\Admin\LevelSystemController;
use App\Http\Controllers\Admin\LevelSystemWithdrawalController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductCommisionController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SellerCommissionController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SizeController;
use App\Http\Controllers\Admin\DetailController;
use App\Http\Controllers\Admin\HowToBuyController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\SubSubCategoryController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\EbookCategoryController;
use App\Http\Controllers\Admin\EbookLibraryController;
use App\Http\Controllers\Admin\EbookOrderController;
use App\Http\Controllers\Admin\EbookProductController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\InstructorController;
use App\Http\Controllers\Admin\LessonController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\PreparationCategoryController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\QuizQuestionController;
use App\Http\Controllers\Admin\QuizResultController;
use App\Http\Controllers\Admin\NoticeController;
use App\Http\Controllers\Admin\LiveClassController;
use App\Http\Controllers\Admin\CourseEmailController;
use App\Http\Controllers\Admin\ShowroomController;
use App\Http\Controllers\Admin\VendorsController;
use App\Http\Controllers\Admin\WebController;
use App\Http\Controllers\ShipingController;
use App\Models\EbookLibrary;
use Illuminate\Support\Facades\Route;
// Super Admin Auth
Route::get('/admin/login', [LoginController::class, 'showLoginForm'])->name('admin.login.form');
Route::post('/admin/login', [LoginController::class, 'login'])->name('admin.login');
Route::post('/admin/logout', [LoginController::class, 'logout'])->name('admin.logout');


Route::prefix('admin')
    // ->middleware(['auth:admin', 'admin.only', 'role:super-admin'])
    ->middleware(['auth:admin', 'admin.only', 'admin.has.role'])
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminProfileController::class, 'dashboard'])->name('dashboard');
        // Route::get('/dashboard', function () {
        //     return view('admin.dashboard');
        // })->name('dashboard');

        Route::post('/admin/upload-image', function (\Illuminate\Http\Request $request) {
            $path = $request->file('image')->store('summernote', 'public');
            return response()->json(['url' => Storage::url($path)]);
        })->middleware('auth');

        Route::get('/profile/settings', [AdminProfileController::class, 'settings'])->name('profile.settings');
        Route::put('/profile/settings', [AdminProfileController::class, 'updateSettings'])->name('profile.settings.update');

        Route::get('/change-password', [AdminProfileController::class, 'changePassword'])->name('change.password');
        Route::put('/change-password', [AdminProfileController::class, 'updatePassword'])->name('change.password.update');

        Route::post('/currency-update', [AdminProfileController::class, 'updateCurrency'])->name('currency.update');



        Route::get('/check-email', function(\Illuminate\Http\Request $request) {
            $exists = \App\Models\User::where('email', $request->email)->exists();
            return response()->json(['exists' => $exists]);
        })->name('check-email');

        Route::get('/check-phone', function(\Illuminate\Http\Request $request) {
            $exists = \App\Models\User::where('phone', $request->phone)->exists();
            return response()->json(['exists' => $exists]);
        })->name('check-phone');


        Route::resource('settings', SettingController::class);
        Route::resource('roles', RoleController::class);
        Route::resource('users', UserController::class);
        Route::resource('customers', CustomerController::class);

        Route::resource('products', ProductController::class);
        // admin prefix thakle tar moddhei rakho
        Route::delete('/products/remove-image/{id}', [ProductController::class, 'removeImage'])->name('products.removeImage');

        Route::resource('ebook-products', EbookProductController::class)->parameters(['ebook-products' => 'ebook_product']);

        Route::delete('/ebook-products/remove-image/{id}', [EbookProductController::class, 'removeImage'])->name('ebook-products.removeImage');


        Route::get('/seller/product', [ProductController::class, 'sellerProduct'])->name('seller.product');

        // AJAX routes Category Subcategory Sub Sub Category
        Route::get('ajax/subcategories/{category}', [ProductController::class, 'getSubCategories']);
        Route::get('ajax/subsubcategories/{subcategory}', [ProductController::class, 'getSubSubCategories']);


       Route::post('subcategories/update-order', [SubCategoryController::class, 'updateOrder'])->name('subcategories.updateOrder');

        // Shop Category (separate controller)
        Route::post('shop-categories/update-order', [CategoryController::class, 'updateOrder'])->name('shop-categories.updateOrder');
        Route::resource('shop-categories', CategoryController::class)->parameters(['shop-categories' => 'category']);

        // Ebook Category (separate controller)
        Route::post('ebook-categories/update-order', [EbookCategoryController::class, 'updateOrder'])->name('ebook-categories.updateOrder');
        Route::resource('ebook-categories', EbookCategoryController::class);

        Route::post('course-categories/update-order', [CourseCategoryController::class, 'updateOrder'])->name('course-categories.updateOrder');
        Route::resource('course-categories', CourseCategoryController::class)->parameters(['course-categories' => 'category']);

        Route::post('preparation-categories/update-order', [PreparationCategoryController::class, 'updateOrder'])->name('preparation-categories.updateOrder');
        Route::resource('preparation-categories', PreparationCategoryController::class)->parameters(['preparation-categories' => 'category']);

        Route::resource('subcategories', SubCategoryController::class);
        Route::resource('subsubcategories', SubSubCategoryController::class)->parameters(['subsubcategories' => 'subSubCategory']);
        // Ajax for dynamic Product Subcategory
        Route::get('ajax/subcategories/{category}', [SubSubCategoryController::class, 'getSubCategories'])->name('ajax.subcategories');
        Route::get('ajax/subsubcategories/{subcategory}', [SubSubCategoryController::class, 'getSubSubCategories']);


        Route::resource('brands', BrandController::class);
        Route::resource('colors', ColorController::class);
        Route::resource('sizes', SizeController::class);
        Route::resource('customer-review', CustomerReviewController::class);
        Route::resource('blogs', BlogController::class);


        // <<===========WEBSITE===========>>>

        // SMTP
        Route::get('smtp/{id}', [WebController::class, 'smtpindex'])->name('smtp.edit');
        Route::post('smtp/{id}', [WebController::class, 'smtp'])->name('smtp.update');
        // Pixel
        Route::get('pixel/{id}', [WebController::class, 'pixelindex'])->name('pixel.edit');
        Route::post('pixel/{id}', [WebController::class, 'pixel'])->name('pixel.update');


        // Marketing SETUP PAGE
        Route::get('marketing/setup', [WebController::class, 'marketingSetup'])->name('marketing.setup');
        Route::post('facebook/{id}', [WebController::class, 'facebook'])->name('facebook.update');
        Route::post('google/{id}', [WebController::class, 'google'])->name('google.update');
        Route::post('tag-manager/{id}', [WebController::class, 'TagManager'])->name('tag-manager.update');

        // PAYMENT SETUP PAGE
        Route::get('payment/setup', [WebController::class, 'paymentSetup'])->name('payment.setup');
        Route::post('bkash/{id}', [WebController::class, 'bkash'])->name('bkash.update');
        Route::post('nagad/{id}', [WebController::class, 'nagad'])->name('nagad.update');
        Route::post('sslcz/{id}', [WebController::class, 'sslcz'])->name('sslcz.update');
        // CURIORE
        Route::get('courier', [WebController::class, 'curiore'])->name('courier.setup');
        Route::post('stredfast/{id}', [WebController::class, 'stredfast'])->name('stredfast.update');
        Route::post('pathau/{id}', [WebController::class, 'pathau'])->name('pathau.update');
        Route::post('redx/{id}', [WebController::class, 'redx'])->name('redx.update');
        Route::post('curiores/{id}', [WebController::class, 'curiores'])->name('curiores.update');
        //Coupon
        Route::resource('coupons', CouponController::class);
        Route::resource('bannars', BannarController::class);
        Route::resource('details', DetailController::class);
        Route::resource('shiping', ShipingController::class);

        // <<<<<--Orders-->>>>>


        Route::get('orders/create',      [OrderController::class, 'create'])->name('orders-create');
        Route::post('orders',            [OrderController::class, 'store'])->name('orders.store');
        Route::get('orders/{id}/edit',   [OrderController::class, 'edit'])->name('orders.edit');
        Route::put('orders/{id}',        [OrderController::class, 'update'])->name('orders.update');


        Route::get('all-orders', [OrderController::class, 'allOrders'])->name('all-orders');
        Route::get('orders/{id}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/update-status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
         //Pending Orders
        Route::get('pending-orders', [OrderController::class, 'pendingOrders'])->name('pending-orders');
        Route::get('processing-orders', [OrderController::class, 'processingOrders'])->name('processing-orders');
        Route::get('on-the-way-orders', [OrderController::class, 'onTheWayOrders'])->name('on-the-way-orders');
        Route::get('hold-orders', [OrderController::class, 'holdOrders'])->name('hold-orders');
        Route::get('courier-orders', [OrderController::class, 'courierOrders'])->name('courier-orders');
        Route::get('complete-orders', [OrderController::class, 'completeOrders'])->name('complete-orders');
        Route::get('cancelled-orders', [OrderController::class, 'cancelledOrders'])->name('cancelled-orders');




        // Ebook Orders
        Route::get('ebook-orders', [EbookOrderController::class, 'allOrders'])->name('ebook-orders.index');
        Route::get('ebook-orders/create', [EbookOrderController::class, 'create'])->name('ebook-orders.create');
        Route::post('ebook-orders', [EbookOrderController::class, 'store'])->name('ebook-orders.store');
        Route::get('ebook-orders/{id}', [EbookOrderController::class, 'show'])->name('ebook-orders.show');
        Route::get('ebook-orders/{id}/edit', [EbookOrderController::class, 'edit'])->name('ebook-orders.edit');
        Route::put('ebook-orders/{id}', [EbookOrderController::class, 'update'])->name('ebook-orders.update');
        Route::post('ebook-orders/{order}/update-status', [EbookOrderController::class, 'updateStatus'])->name('ebook-orders.updateStatus');


        Route::get('course-orders', [CourseOrderController::class, 'index'])->name('course-orders.index');
        Route::get('course-orders/{id}', [CourseOrderController::class, 'show'])->name('course-orders.show');
        Route::post('course-orders/{order}/update-status', [CourseOrderController::class, 'updateStatus'])->name('course-orders.updateStatus');


        // routes/web.php or admin routes group
        Route::get('/orders/send-pathao/{id}', [OrderController::class, 'sendToPathao'])->name('orders.sendPathao');


        Route::get('/pathao-stores', [OrderController::class, 'getPathaoStores']);


        // Steadfast - Send Single Order
        Route::get('/orders/steadfast/send/{id}', [OrderController::class, 'sendToSteadfast'])
            ->name('orders.send.steadfast');

        // Steadfast - Check Delivery Status
        Route::get('/orders/steadfast/status/{invoice}', [OrderController::class, 'steadfastStatus'])
            ->name('orders.steadfast.status');

        // Steadfast - Check Balance
        Route::get('/orders/steadfast/balance', [OrderController::class, 'steadfastBalance'])
            ->name('orders.steadfast.balance');

        // Steadfast - Create Return Request
        Route::post('/orders/steadfast/return/{consignment_id}', [OrderController::class, 'steadfastReturn'])
            ->name('orders.steadfast.return');

            Route::get('/orders/send-redx/{id}', [OrderController::class, 'sendToRedX'])->name('orders.sendRedX');






       Route::get('stock-report', [OrderController::class,'stock_report'])->name('stock_report');
       Route::get('order-report', [OrderController::class,'order_report'])->name('order_report');



        // <<<<<--Affiliate-->>>>>
        Route::resource('all-users',AffiliatesController::class);

        // <<<<<--Vendor-->>>>>
        Route::resource('all-sellers',VendorsController::class);
        Route::get('sellers-withdrawal', [VendorsController::class, 'sellersWithdrawal'])->name('sellers-withdrawal');
        Route::post('sellers-withdrawal/{id}/status', [VendorsController::class, 'updateStatus'])->name('sellers-withdrawal.updateStatus');


        // product commision
        Route::resource('product-commission',ProductCommisionController::class);


        Route::resource('marketer-withdraw', AffiliateWithdrawController::class);
        Route::post('marketer-withdraw/{id}/status', [AffiliateWithdrawController::class, 'updateStatus'])->name('marketer-withdraw.updateStatus');

        Route::resource('campings',CampingController::class);


        Route::resource('offers',OfferController::class);
        Route::resource('about-us',AboutUsController::class);
        Route::resource('common-section',CommonSectionController::class);
        Route::resource('commission-level',CommissionLevelController::class);
        Route::resource('seller-commision',SellerCommissionController::class);
        Route::resource('teams',TeamController::class);
        Route::resource('clients',ClientController::class);
        Route::resource('customer-contact',CustomerContactController::class);
        Route::resource('contacts',ContactController::class);
        Route::resource('how-to-buy',HowToBuyController::class);
        Route::resource('legal-policy',LegalPolicyController::class);
        Route::resource('navigation',NavigationController::class);
        Route::resource('showroom',ShowroomController::class);


        Route::resource('levels',LevelSystemController::class);
        Route::get('levels-report',[LevelSystemController::class,'report'])->name('level.report');
        Route::resource('levels-withdrawal',LevelSystemWithdrawalController::class);
        Route::post('levels-withdrawal/{id}/status', [LevelSystemWithdrawalController::class, 'updateStatus'])->name('levels-withdrawal.updateStatus');




       Route::get('about', [App\Http\Controllers\Admin\AboutController::class, 'index'])->name('about.index');
        Route::put('about/{id}', [App\Http\Controllers\Admin\AboutController::class, 'update'])->name('about.update');
        Route::resource('ebook-library',EbookLibraryController::class);
        Route::post('faqs/update-order', [FaqController::class, 'updateOrder'])->name('faqs.updateOrder');
        Route::resource('faqs', FaqController::class);

        // Notice board
        Route::post('notices/{notice}/toggle-status', [NoticeController::class, 'toggleStatus'])->name('notices.toggle');
        Route::delete('notices/{notice}/files/{file}', [NoticeController::class, 'destroyFile'])->name('notices.files.destroy');
        Route::resource('notices', NoticeController::class);

        Route::resource('courses', CourseController::class);
        Route::get('courses/{course}/manage', [CourseManageController::class, 'index'])->name('courses.manage');
        // Lesson AJAX routes
        Route::post('courses/{course}/lessons', [LessonController::class, 'store'])->name('lessons.store');
        Route::put('lessons/{lesson}', [LessonController::class, 'update'])->name('lessons.update');
        Route::delete('lessons/{lesson}', [LessonController::class, 'destroy'])->name('lessons.destroy');
        Route::post('lessons/update-order', [LessonController::class, 'updateOrder'])->name('lessons.updateOrder');
        Route::post('lessons/{lesson}/toggle-status', [LessonController::class, 'toggleStatus'])->name('lessons.toggleStatus');
        Route::post('courses/{course}/lessons/bulk', [LessonController::class, 'bulkStore'])->name('lessons.bulkStore');

        // Module routes
        Route::post('lessons/{lesson}/modules/bulk', [ModuleController::class, 'bulkStore'])->name('modules.bulkStore');
        Route::put('modules/{module}', [ModuleController::class, 'update'])->name('modules.update');
        Route::delete('modules/{module}', [ModuleController::class, 'destroy'])->name('modules.destroy');
        Route::delete('module-files/{file}', [ModuleController::class, 'destroyFile'])->name('modules.destroyFile');
        Route::post('modules/update-order', [ModuleController::class, 'updateOrder'])->name('modules.updateOrder');
        Route::post('modules/{module}/toggle-status', [ModuleController::class, 'toggleStatus'])->name('modules.toggleStatus');

        // Quiz routes
        Route::post('courses/{course}/quizzes/bulk', [QuizController::class, 'bulkStore'])->name('quizzes.bulkStore');
        Route::put('quizzes/{quiz}', [QuizController::class, 'update'])->name('quizzes.update');
        Route::delete('quizzes/{quiz}', [QuizController::class, 'destroy'])->name('quizzes.destroy');
        Route::post('quizzes/update-order', [QuizController::class, 'updateOrder'])->name('quizzes.updateOrder');

        // Quiz Question routes
        Route::post('quizzes/{quiz}/questions/bulk', [QuizQuestionController::class, 'bulkStore'])->name('quiz-questions.bulkStore');
        Route::put('quiz-questions/{question}', [QuizQuestionController::class, 'update'])->name('quiz-questions.update');
        Route::delete('quiz-questions/{question}', [QuizQuestionController::class, 'destroy'])->name('quiz-questions.destroy');
        Route::post('quiz-questions/update-order', [QuizQuestionController::class, 'updateOrder'])->name('quiz-questions.updateOrder');

        // File-based quiz: প্রশ্নের ফাইল
        Route::post('quiz-questions/{question}/files', [QuizQuestionController::class, 'storeFiles'])->name('quiz-questions.storeFiles');
        Route::get('quiz-question-files/{file}', [QuizQuestionController::class, 'viewFile'])->name('quiz-question-files.view');
        Route::delete('quiz-question-files/{file}', [QuizQuestionController::class, 'destroyFile'])->name('quiz-question-files.destroy');

        // File-based quiz: Quiz Result (ছাত্রদের জমা দেওয়া উত্তর দেখা ও মার্কস দেওয়া)
        Route::get('quiz-results', [QuizResultController::class, 'index'])->name('quiz-results.index');
        Route::get('quiz-results/{attempt}', [QuizResultController::class, 'show'])->name('quiz-results.show');
        Route::post('quiz-results/{attempt}/marks', [QuizResultController::class, 'saveMarks'])->name('quiz-results.marks');
        Route::get('quiz-results/{attempt}/files/{file}', [QuizResultController::class, 'file'])->name('quiz-results.file');
        Route::get('quiz-results/{attempt}/download-all', [QuizResultController::class, 'downloadAll'])->name('quiz-results.downloadAll');
        Route::post('course-content/update-order', [CourseContentController::class, 'updateOrder'])->name('course-content.updateOrder');

        // Course-wise Live Class
        Route::post('courses/{course}/live-classes', [LiveClassController::class, 'store'])->name('live-classes.store');
        Route::put('live-classes/{liveClass}', [LiveClassController::class, 'update'])->name('live-classes.update');
        Route::patch('live-classes/{liveClass}/link', [LiveClassController::class, 'updateLink'])->name('live-classes.link');
        Route::delete('live-classes/{liveClass}', [LiveClassController::class, 'destroy'])->name('live-classes.destroy');

        // Course Email: নির্দিষ্ট তারিখে কোর্স কেনা ছাত্রদের ইমেইল
        Route::get('course-emails', [CourseEmailController::class, 'index'])->name('course-emails.index');
        Route::post('course-emails/recipients', [CourseEmailController::class, 'recipients'])->name('course-emails.recipients');
        Route::post('course-emails/test', [CourseEmailController::class, 'test'])->name('course-emails.test');
        Route::post('course-emails', [CourseEmailController::class, 'store'])->name('course-emails.store');
        Route::get('course-emails/{campaign}', [CourseEmailController::class, 'show'])->name('course-emails.show');
        Route::post('course-emails/{campaign}/process', [CourseEmailController::class, 'process'])->name('course-emails.process');
        Route::post('course-emails/{campaign}/retry', [CourseEmailController::class, 'retry'])->name('course-emails.retry');
        Route::delete('course-emails/{campaign}', [CourseEmailController::class, 'destroy'])->name('course-emails.destroy');
        Route::resource('instructors', InstructorController::class);


    });
