<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Index as Index;
use App\Livewire as LiveWire;

// use App\Http\Controllers\BookingController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ScriptController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\RuBookingController;
use App\Http\Controllers\RuLiveNotificationWebhookController;
use App\Http\Controllers\BookingQuotationController;
use App\Http\Controllers\PayuController;
use App\Http\Controllers\RazorpayController;
use App\Http\Controllers\FrontLoginController;
use App\Http\Controllers\GoogleLoginController;
use App\Http\Controllers\RuBookingManuals;

// Route::get('/', IndexController::class)->name('index');
Route::get('/', [IndexController::class, 'index'])->name('index');
Route::get('/index', [IndexController::class, 'indexNew'])->name('indexNew');
Route::get('property-detail/{slug}', [IndexController::class, 'propertyDetail'])->name('property-detail');
Route::post('/search-cities', [IndexController::class, 'searchCities'])->name('search.cities');
Route::get('property-detail/get/ajax/property/price', [IndexController::class, 'PropertyPriceFilter']);
Route::get('/see-all/{location_id}', [IndexController::class, 'seeAllProperty'])->name('see-all');



Route::get('all-property', [IndexController::class, 'AllPropertyData'])->name('all-property');

Route::get('location-property', [IndexController::class, 'locationProperty'])->name('location-property');
Route::get('property-list/{city_slug_name?}', [IndexController::class, 'PropertyList'])->name('property-list');

Route::get('see-all-property', [IndexController::class, 'seeAllPropertyData'])->name('see-all-property');
Route::get('location-all-property', [IndexController::class, 'locationAllProperty'])->name('location-all-property');

Route::get('tag-property-list/{tag_name}', [IndexController::class, 'TagPropertyList'])->name('tag-property-list');

Route::get('booking-confirmation/{slug?}', [IndexController::class, 'BookingConfirmation'])->name('booking-confirmation');
Route::post('property/booking', [BookingQuotationController::class, 'savePropertyBookingWebsite'])->name('property-booking');
Route::post('save/booking-in-session', [BookingController::class, 'saveBookingDetail'])->name('save-booking-in-session');
Route::get('razorpay/process', [BookingQuotationController::class, 'razorpayProcess'])->name('razorpay.process');
Route::get('/razorpay-payment-success', [BookingQuotationController::class, 'handlePayment'])->name('property-booking-update');
Route::get('thankyou', [BookingQuotationController::class, 'thankYouPage'])->name('payment.thankYou');
Route::get('payment-failure/{orderId?}', [BookingQuotationController::class, 'PaymentFaild'])->name('payment-failure');

Route::get('booking/faliure/{id}', [BookingQuotationController::class, 'bookingFaliure'])->name('booking.faliure');

Route::get('ru/availability', function () {
    Artisan::call("propertyAvailabilityJob");
    dd('Avaliability pulled successfully.');
});



Route::get('ru/pushBooking', [ScriptController::class, 'pushBooking']);


Route::get('ru', [ScriptController::class, 'ru']);
Route::get('payu', [PayuController::class, 'payu'])->name('payu');
Route::get('rum', [ScriptController::class, 'ruMenualBooking'])->name('rum');

Route::get('email', [ScriptController::class, 'email']);
Route::get('syncminstay', [ScriptController::class, 'syncMinStay']);


Route::get('ru/set/booking/webhook', [RuBookingController::class, 'setBookingHandlerAPi']);
Route::get('ru/set/live/notification/webhook', [RuLiveNotificationWebhookController::class, 'setLiveNotificationWebhook']);

Route::get('rua', [ScriptController::class, 'ruAvaliability']);
Route::get('pdf', [ScriptController::class, 'pdf']);
// Route::get('join-our-network/{id}', LiveWire\JoinOurNetworkController::class)->name('join.our.network');
Route::get('/mb', [RuBookingManuals::class, 'getBookingFromRu']);
// Route::get('/blogs', LiveWire\Blog::class)->name('blogs');
// Route::get('/blog_detail/{id}', LiveWire\Blog::class)->name('blog_detail');
Route::get('/config/clear', function () {
    Artisan::call("config:clear");
    Artisan::call("cache:clear");
    Artisan::call("route:clear");
    dd('Config cleared successfully.');
});

Route::get('/CheckBookingPaymentStatus', function () {
    Artisan::call("CheckBookingPaymentStatus");
    dd('CheckBookingPaymentStatus executed successfully.');
});

Route::get('/update/extrnal/bookings', function () {
    Artisan::call("UpdateExtrnalBookings");
    dd('UpdateExtrnalBookings executed successfully.');
});

Route::get('/get/ru/new/bookings/cron', function () {
    Artisan::call("job:getRuBookings");
    dd('UpdateExtrnalBookings executed successfully.');
});

Route::get('/update/ru/price', function () {
    Artisan::call("urpp:job");
    dd('Config cleared successfully.');
});

Route::get('/update/property/availability', function () {
    Artisan::call("propertyAvailabilityJob");
    dd('propertyAvailabilityJob executed successfully.');
});

Route::get('/cancel/pending/bookings', function () {
    Artisan::call("CancelPendingBookingsFromWebsiteCommandJob");
    dd('CancelPendingBookingsFromWebsiteCommand executed successfully.');
});


Route::get('/notify/pending/bookings/from/bookingdotcom', function () {
    Artisan::call("NotifyPendingBookingFromBookingDotComJob");
    dd('NotifyPendingBookingFromBookingDotComJob executed successfully.');
});


Route::get('/update/price/before/today', function () {
    Artisan::call("UpdatePropertyPriceBeforeTodayJob");
    dd('UpdatePropertyPriceBeforeTodayJob executed successfully.');
});

Route::get('/db/migrate', function () {
    Artisan::call("migrate");
    dd('Migration Completed successfully.');
});

Route::get('/RelaseBookingDatesCommand', function () {
    Artisan::call("RelaseBookingDatesCommand");
    dd('Cancel bookings from booking.com successfully.');
});


Route::get('/minstay', function () {
    Artisan::call("SyncMinStayCommandJob");
    dd('success.');
});


Route::get('/properties/{slug}', [IndexController::class, 'properties'])->name('properties');
Route::post('/booking', [BookingController::class, 'index'])->name('booking');
Route::post('/filter-booking', [BookingController::class, 'filterbooking'])->name('filter-booking');
Route::get('filter_booking_data/{value}', [BookingController::class,'filterbooking'])->name('filter_booking_data');
Route::get('/join-our-network', [IndexController::class, 'joinnetwork'])->name('join-our-network');
Route::get('/about-us', [IndexController::class, 'aboutus'])->name('about_us');
Route::get('/contact-us', [IndexController::class, 'contactus'])->name('contact_us');
// Route::get('/contact_us', [IndexController::class, 'contactus'])->name('contact_us');
Route::get('/terms-conditions',[IndexController::class,'termsuse'])->name('termsuse');
Route::get('/privacy-policy', [IndexController::class, 'policy'])->name('policy');
Route::get('/booking_page', [IndexController::class, 'booking_page'])->name('booking_page');
Route::get('/cancellation-policy', [IndexController::class, 'cancellation_refund'])->name('cancellation_refund');
Route::get('/cookie-policy', [IndexController::class, 'cookiepolicy'])->name('cookiepolicy');
Route::get('/team', [IndexController::class, 'team'])->name('team');
Route::get('/faqs', [IndexController::class, 'faqs'])->name('faqs');
Route::get('/host-with-nook', [IndexController::class, 'hostwithnook'])->name('hostwithnook');

// new routes
Route::get('/login', [FrontLoginController::class, 'index'])->name('customer.login');
Route::get('/signup', [FrontLoginController::class, 'signup'])->name('customer.signup');
Route::post('/registerform', [FrontLoginController::class, 'register']);
Route::post('/userlogin', [FrontLoginController::class, 'userlogin'])->name('userlogin');
Route::get('/change-password', [FrontLoginController::class, 'changepassword'])->name('changepassword');
Route::post('/submitpassword', [FrontLoginController::class, 'submitpassword'])->name('submitpassword');
Route::get('/forgot-password', [FrontLoginController::class, 'forgotpassword'])->name('forgotpassword');
Route::post('/submitforgotpassword', [FrontLoginController::class, 'submitforgotpassword'])->name('submitforgotpassword');
Route::post('/logout', [FrontLoginController::class, 'logout'])->name('logout');
Route::get('/usermobileform', [FrontLoginController::class, 'usermobileform'])->name('usermobileform');
Route::post('/usermobilesubmit', [FrontLoginController::class, 'usermobilesubmit'])->name('usermobilesubmit');
Route::get('/my-account', [FrontLoginController::class, 'myaccount'])->name('myaccount');
Route::post('/profilesubmit', [FrontLoginController::class, 'profilesubmit'])->name('profilesubmit');
Route::get('/my-bookings', [FrontLoginController::class, 'mybooking'])->name('mybooking');

Route::get('auth/redirect/google', [GoogleLoginController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('auth/callback/google', [GoogleLoginController::class, 'handleGoogleCallback'])->name('google.callback');

Route::post('/subscribe-store', [IndexController::class, 'SubscribeStore'])->name('subscribe-store');


// Route::get('/customer_support', function () {
//   return View('websitefrontend.customersupport.customersupport');
// })->name('customersupport');



Route::get('/customer-support', [IndexController::class, 'customersupport'])->name('customer-support');
Route::get('/corporate-booking',[IndexController::class,'corporatebooking'])->name('corporatebooking');



Route::get('/our_diffrence', [IndexController::class, 'ourdiffrence'])->name('our_diffrence');
// Route::get('filter_booking_data/{value}', [BookingController::class, 'filter_booking_data'])->name('filter_booking_data');

//----------------------------Blog ---------------------------------//
Route::get('/blogs', [BlogController::class, 'blogs'])->name('blogs');
Route::get('/blogs/{slug}', [BlogController::class, 'blogdetails'])->name('blog.detail');
Route::post('/blogs/search', [BlogController::class, 'searchBlog'])->name('blog.search');
Route::post('/blogs/loadmore', [BlogController::class, 'loadMore'])->name('blog.loadmore');
//-----------------------End of Blog -------------------------------//

//----------------------------Booking-----------------------------//
Route::get('/property-details/{slug}', [BookingController::class, 'property_details'])->name('property-details');
Route::post('/get/property/price', [BookingController::class, 'getPropertyPrice'])->name('property-property-price');
Route::any('/customer/property/book', [BookingController::class, 'customerPropertyBook'])->name('customer.property.book');
Route::post('/customer/property/book/form/post', [BookingController::class, 'customerPropertyBookFormPost'])->name('customer.property.book.form.post');
Route::post('customer/enquiry', [BookingController::class, 'customerEnquiry'])->name('customer.enquiry');
Route::any('/book/property', [BookingController::class, 'bookProperty'])->name('website.customer.property.book');

Route::get('terms-and-conditions', [BookingController::class, 'termsAndConditions'])->name('terms.and.conditions');
Route::get('refund-and-cancellation-policy', [BookingController::class, 'refundAndCancellationPolicy'])->name('refund.and.cancellation.policy');
//----------------------------End of Booking-----------------------------//


// Route::get('/quotation/detail/{id}', [BookingQuotationController::class, 'bookingQuotationDetail'])->name('booking.quotation.detail');
// Route::get('/booking/quotation/property/detail/{id}', [BookingQuotationController::class, 'bookingQuotationPropertyDetail'])->name('booking.quotation.property.detail');

Route::get('/quotation/detail/{id}', [BookingQuotationController::class, 'bookingQuotationDetail'])->name('booking.quotation.detail');
Route::get('/booking/quotation/property/detail/{id}', [BookingQuotationController::class, 'bookingQuotationPropertyDetail'])->name('booking.quotation.property.detail');
Route::get('booking-quotation/{id}', [BookingQuotationController::class, 'BookingQuotationBook'])->name('booking-quotation');
Route::post('quotation/property/booking', [BookingQuotationController::class, 'savePropertyBookingQuotation'])->name('quotation-property-booking');
Route::get('/quotation-razorpay-payment-success', [BookingQuotationController::class, 'handlePaymentQuotation'])->name('property-quotation-booking-update');

// Route::get('/booking/thankyou/{id}', [BookingController::class, 'bookingThankYou'])->name('booking.thankyou');
Route::get('/booking/thankyou', [BookingQuotationController::class, 'bookingThankYou'])->name('booking.thankyou');
Route::get('/corporate-bookings', [IndexController::class, 'corporateBookings'])->name('corporate-bookings');
//----------------------------Razorpay API-----------------------------//
Route::any('/razorpay/webhook/callback', [RazorpayController::class, 'handleWebhookCallBack'])->name('handle.razorpay.callback');
Route::get('/payment/received/thankyou/{id}', [RazorpayController::class, 'paymentThankyou'])->name('payment.received.thankyou');
//----------------------------End of Razorpay API-----------------------------//
Route::post('/property-detail/booking/apply/coupon/code', [IndexController::class, 'applyBookingCouponCode'])->name('booking.apply.coupon.code');

Route::get('/get-city/{id}', [FrontLoginController::class, 'GetCity']);



//----------------------------Careers Page-----------------------------//


Route::get('/careers',[IndexController::class,'careers'])->name('careers');
//----------------------------Careers Page-----------------------------//

//----------------------------newsroom ---------------------------------//
Route::get('/newsroom',[IndexController::class,'newsroom'])->name('newsroom');
//----------------------------newsroom ---------------------------------//


//----------------------------investors ---------------------------------//
Route::get('/investors',[IndexController::class,'investors'])->name('investors');
//----------------------------investors ---------------------------------//

//----------------------------Impressum ---------------------------------//
Route::get('/impressums',[IndexController::class,'impressums'])->name('impressums');
//----------------------------Impressum ---------------------------------//

Route::get('/2daysbefore', function () {
    Artisan::call("TwoDayPriorToArrivalEmailJob");
    dd('success.');
});


Route::get('/clear', function () {
    Artisan::call("route:clear");
    dd('success.');
});

Route::get('/createInvoice', function () {
    Artisan::call("CreateInvoiceEmailCommandJob");
    dd('success.');
});


Route::get('/push/booking/in/ru', function () {
    Artisan::call("PushConfirmedBookingInRu");
    dd('success.');
});



Route::get('/{any}', function () {
    return view('welcome');
})->where("any",".*");



// ========================================= Routes =======================================================//




