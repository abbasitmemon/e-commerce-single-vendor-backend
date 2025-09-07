<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\CategoryController as ApiCategoryController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\FaqController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\RatingController;
use App\Http\Controllers\Api\RecentlyViewedProductController;
;
use App\Http\Controllers\Api\StripeController;
use App\Http\Controllers\Api\WishListController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PushNotificationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\FeedbackController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\DiscountController;
use App\Http\Controllers\Api\DiscountController as ApiDiscountController;
use App\Http\Controllers\Admin\DeliveryChargeController;
use App\Http\Controllers\Admin\PaymentLogController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FeedbackController as ApiFeedbackController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware(['auth:sanctum', 'admin'])->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('/reset/password', [AuthController::class, 'reset']);
Route::post('/verify/code', [AuthController::class, 'verifyCode']);
Route::post('/set/password', [AuthController::class, 'setPassword']);

Route::prefix('admin')->group(function () {
    Route::middleware(['admin'])->group(function () {
        //Auth Routes with admin middleware for security reasons
        Route::post('/login', [AdminAuthController::class, 'login']);
    });
    Route::middleware(['auth:sanctum', 'admin'])->group(function () {
        //Logout
        Route::post('/logout', [AuthController::class, 'logout']);
        // Admin Profile
        Route::get('profile', [AdminAuthController::class, 'profile']);
        Route::post('profile/update', [AdminAuthController::class, 'update']);
        Route::post('change-password', [AdminAuthController::class, 'updatePassword']);
        // Dashboard
        Route::get('dashboard/stats', [AdminAuthController::class, 'dashboardStats']);
        Route::get('chart/data', [AdminAuthController::class, 'chartData']);
        Route::get('chart/filter', [AdminAuthController::class, 'filterChartData']);
        // User
        Route::get('users', [UserController::class, 'index']);
        Route::post('user/{user}/status', [UserController::class, 'status']);
        Route::get('user/{user}/orders', [UserController::class, 'orders']);
        Route::get('user/{user}', [UserController::class, 'show']);
        // Category
        Route::get('category/categories', [CategoryController::class, 'index']);
        Route::get('category/all-categories', [CategoryController::class, 'all']);
        Route::post('category/store', [CategoryController::class, 'store']);
        Route::get('category/{category}', [CategoryController::class, 'show']);
        Route::post('category/{category}/update', [CategoryController::class, 'update']);
        Route::post('category/{category}/status', [CategoryController::class, 'status']);
        Route::get('category/{category}/products', [CategoryController::class, 'products']);
        Route::get('category/deleteImage/{image}', [CategoryController::class, 'deleteCategoryImage']);


        // Sub Category
        Route::get('sub-category/sub-categories', [SubCategoryController::class, 'index']);
        Route::post('sub-category/store', [SubCategoryController::class, 'store']);
        Route::get('sub-category/{subcategory}', [SubCategoryController::class, 'show']);
        Route::post('sub-category/{subcategory}/update', [SubCategoryController::class, 'update']);
        Route::post('sub-category/{id}/status', [SubCategoryController::class, 'status']);
        Route::get('sub-category/{id}/products', [SubCategoryController::class, 'products']);
        Route::get('category/{id}/all-sub-categories', [SubCategoryController::class, 'all']);
        // Product
        Route::get('product/products', [AdminProductController::class, 'index']);
        Route::post('product/store', [AdminProductController::class, 'store']);
        Route::get('product/{product}', [AdminProductController::class, 'show']);
        Route::post('product/{product}/update', [AdminProductController::class, 'update']);
        Route::post('product/{product}/status', [AdminProductController::class, 'status']);
        Route::get('product/deleteImage/{image}', [ProductController::class, 'deleteProductImage']);

        // FAQ
        Route::get('faq/faqs', [AdminFaqController::class, 'index']);
        Route::post('faq/store', [AdminFaqController::class, 'store']);
        Route::get('faq/{faq}', [AdminFaqController::class, 'show']);
        Route::post('faq/{faq}/update', [AdminFaqController::class, 'update']);
        // Discount
        Route::get('discount/discounts', [DiscountController::class, 'index']);
        Route::post('discount/store', [DiscountController::class, 'store']);
        Route::get('discount/{discount}', [DiscountController::class, 'show']);
        Route::post('discount/{discount}/update', [DiscountController::class, 'update']);
        Route::post('discount/{discount}/status', [DiscountController::class, 'status']);
        // Delivery Charge
        Route::get('deliverycharge/deliverycharges', [DeliveryChargeController::class, 'index']);
        Route::post('deliverycharge/store', [DeliveryChargeController::class, 'store']);
        Route::get('deliverycharge/{id}', [DeliveryChargeController::class, 'show']);
        Route::post('deliverycharge/{id}/update', [DeliveryChargeController::class, 'update']);
        Route::post('deliverycharge/{id}/status', [DeliveryChargeController::class, 'status']);
        // Push Notification
        Route::post('send/push-notification', [PushNotificationController::class, 'send']);
        // Feedbacks
        Route::get('feedbacks', [FeedbackController::class, 'index']);
        Route::get('feedback/{feedback}', [FeedbackController::class, 'show']);
        //Pages
        Route::get('pages', [PageController::class, 'index']);
        Route::post('page', [PageController::class, 'create']);
        Route::get('page/{page}', [PageController::class, 'show']);
        Route::post('page/{page}/update', [PageController::class, 'update']);
        //Notification
        Route::get('notification/unread/list', [NotificationController::class, 'unread']);
        Route::get('notification/read/list', [NotificationController::class, 'read']);
        Route::get('notification/all/list', [NotificationController::class, 'index']);
        Route::post('notification/all/read', [NotificationController::class, 'mark']);
        Route::post('notification/all/unread', [NotificationController::class, 'unreadMark']);
        Route::post('notification/read', [NotificationController::class, 'individual']);
        Route::post('notification/unread', [NotificationController::class, 'markAsUnread']);
        Route::get('unread/notification/count', [NotificationController::class, 'unreadNotificationCount']);
        Route::get('unread/message/count', [NotificationController::class, 'unreadMessageCount']);
        //Order
        Route::get('order/orders', [AdminOrderController::class, 'index']);
        Route::get('order/{order}', [AdminOrderController::class, 'show']);
        //Payment Log
        Route::get('payment/logs', [PaymentLogController::class, 'index']);
        Route::get('payment/log/{paymentLog}', [PaymentLogController::class, 'show']);
        // Chat Routes
        Route::get('chat/getUnread-chats', [ChatController::class, 'get_unread_chats']);
        Route::get('chat/getChatList', [ChatController::class, 'get_chat_list']);
        Route::get('chat/getChat', [ChatController::class, 'get_chat_id']);
        Route::get('chat/getChat/{id}', [ChatController::class, 'get_chat']);
        Route::post('chat/sendMessage', [ChatController::class, 'send_message']);
        Route::post('chat/create', [ChatController::class, 'createChat']);
        Route::post('chat/createGroup', [ChatController::class, 'createGroup']);
        Route::get('chat/leaveGroup/{id}', [ChatController::class, 'leaveGroup']);
    });

});
//Unauth Apis
//Payment Routes
Route::get('/checkout/success', [StripeController::class, 'success'])->name('checkout.success');
Route::get('/checkout/cancel', [StripeController::class, 'cancel'])->name('checkout.cancel');
// Feedback
Route::post('contact-us', [ApiFeedbackController::class, 'store']);
//Faq
Route::get('faq/faqs', [FaqController::class, 'index']);
//Pages
Route::get('page/{page}', [PageController::class, 'showBySlug']);
//Product
Route::get('product/{product}', [ProductController::class, 'view']);
//Home
Route::get('home', [HomeController::class, 'index']);
Route::get('sub-category/{category}', [ApiCategoryController::class, 'subCategoriesByCategoryId']);
Route::get('sub-category/products/{subCategory}', [ProductController::class, 'productBySubCategoryId']);


// Countries
Route::get('country/countries', [AddressController::class, 'countries']);
Route::get('country/{country}/states', [AddressController::class, 'states']);
Route::get('country/states/{states}/cities', [AddressController::class, 'cities']);
Route::prefix('user')->group(function () {
    Route::post('/signup', [AuthController::class, 'signup']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/deleteUser', [AuthController::class, 'deleteUser']);
    Route::middleware(['auth:sanctum', 'user'])->group(function () {
        //Logout
        Route::post('/logout', [AuthController::class, 'logout']);
        // Admin Profile
        Route::get('profile', [AuthController::class, 'profile']);
        Route::get('profile/deleteAccount', [AuthController::class, 'deleteAccount']);
        Route::get('profile/{user}', [AuthController::class, 'userProfile']);
        Route::post('profile/update', [AuthController::class, 'update']);
        Route::post('change-password', [AuthController::class, 'updatePassword']);

        //Product
        Route::post('product/create', [ProductController::class, 'store']);
        Route::get('product/deleteImage/{image}', [ProductController::class, 'deleteProductImage']);
        Route::post('product/update/{product}', [ProductController::class, 'update']);
        Route::get('product/userStoreProducts', [ProductController::class, 'userStoreProducts']);
        Route::get('product/products', [ProductController::class, 'index']);
        //Category
        Route::get('category/categories', [ApiCategoryController::class, 'index']);
        Route::post('category/products', [ApiCategoryController::class, 'products']);
        // Chat Routes
        Route::get('chat/getUnread-chats', [ChatController::class, 'get_unread_chats']);
        Route::get('chat/getChatList', [ChatController::class, 'get_chat_list']);
        Route::get('chat/getChat', [ChatController::class, 'get_chat_id']);
        Route::get('chat/getChat/{id}', [ChatController::class, 'get_chat']);
        Route::post('chat/sendMessage', [ChatController::class, 'send_message']);
        Route::post('chat/create', [ChatController::class, 'createChat']);
        Route::post('chat/createGroup', [ChatController::class, 'createGroup']);
        Route::get('chat/leaveGroup/{id}', [ChatController::class, 'leaveGroup']);
        //Store Review and Rating
        Route::post('rating/create', [RatingController::class, 'store']);
        Route::post('rating/{rating}/update', [RatingController::class, 'update']);
        Route::get('rating/deleteImage/{image}', [RatingController::class, 'deleteRatingImage']);
        Route::get('rating/ratings/user', [RatingController::class, 'userRating']);
        Route::get('rating/ratings/yet-to-review', [RatingController::class, 'yetToReview']);
        // Recently Viewed Products
        Route::post('recentlyViewedProduct/add', [RecentlyViewedProductController::class, 'store']);
        Route::get('recentlyViewedProduct/recentlyViewedProducts', [RecentlyViewedProductController::class, 'index']);
        // Cart
        Route::post('cart/add', [CartController::class, 'store']);
        Route::get('cart/count', [CartController::class, 'totalCartItems']);
        Route::get('cart/items', [CartController::class, 'show']);
        Route::delete('cart/remove/{cartItemId}', [CartController::class, 'delete']);
        Route::post('cart/change-quantity', [CartController::class, 'update']);
        Route::post('cart/apply-discount', [CartController::class, 'applyDiscount']);
        Route::get('cart/remove-discount/{id}', [CartController::class, 'removeDiscount']);
        // Discount
        Route::get('discount/discounts', [ApiDiscountController::class, 'index']);
        // WishList
        Route::post('wishlist/add', [WishListController::class, 'store']);
        Route::get('wishlist/items', [WishListController::class, 'show']);
        Route::delete('wishlist/remove/{id}', [WishListController::class, 'delete']);
        //Order
        Route::post('order/add', [OrderController::class, 'store']);
        Route::get('order/reorder/{id}', [OrderController::class, 'reorder']);
        Route::get('order/orders', [OrderController::class, 'index']);
        Route::get('order/{id}', [OrderController::class, 'show']);
        //Notification
        Route::get('notification/unread/list', [NotificationController::class, 'unread']);
        Route::get('notification/read/list', [NotificationController::class, 'read']);
        Route::get('notification/all/list', [NotificationController::class, 'index']);
        Route::post('notification/all/read', [NotificationController::class, 'mark']);
        Route::post('notification/all/unread', [NotificationController::class, 'unreadMark']);
        Route::post('notification/read', [NotificationController::class, 'individual']);
        Route::post('notification/unread', [NotificationController::class, 'markAsUnread']);
        Route::get('unread/notification/count', [NotificationController::class, 'unreadNotificationCount']);
        Route::get('unread/message/count', [NotificationController::class, 'unreadMessageCount']);
    });
});

