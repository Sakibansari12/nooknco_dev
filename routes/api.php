<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PmsApi;
use App\Http\Controllers\RuBookingController;
use App\Http\Controllers\RuLiveNotificationWebhookController;
//use App\Http\Controllers\PmsApi\Location;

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
Route::any('ru/webhook/get/live/notification/{hash?}', [RuLiveNotificationWebhookController::class, 'getLiveNotificationWebhook']);
Route::any('ru/webhook/get/bookings/{hash?}', [RuBookingController::class, 'getBookingFromRu']);
Route::post('upload', [PmsApi\UploadController::class, 'upload']);
Route::middleware('auth:sanctum')->group(function() {
    ////////////////////////////////////
    
    Route::post('linechart', [PmsApi\DashboardController::class, 'dashboardLineChart']);
    Route::post('dashboard', [PmsApi\DashboardController::class, 'dashboardAnalytics']);
    Route::post('weeklyreport', [PmsApi\DashboardController::class, 'dashboardWeeklyReport']);
    Route::post('channelrevenue', [PmsApi\DashboardController::class, 'dashboardChannelRevenue']);
    Route::get('dashboard/property', [PmsApi\DashboardController::class, 'property']);
    Route::get('dashboard/location', [PmsApi\DashboardController::class, 'location']);
    Route::get('dashboard/channel', [PmsApi\DashboardController::class, 'channel']);
    Route::post('net-revenue', [PmsApi\DashboardController::class, 'netRevenueDetails']);
    Route::post('average-price-per-night', [PmsApi\DashboardController::class, 'averagePricePerNightDetails']);
    Route::post('bookings-created', [PmsApi\DashboardController::class, 'bookingsCreatedDetails']);
    
    
    Route::post("/pms-logout",[PmsApi\PmsAuthController::class,'logout']);
    Route::post("/pms-changepassword",[PmsApi\PmsAuthController::class,'changepassword']);
    // Service based contrllers and routes
    Route::get('states', [PmsApi\StatesController::class, 'getStates']);
    Route::resource('location', PmsApi\LocationController::class);
    Route::get('location/get/all', [PmsApi\LocationController::class, 'allLocation']);
    Route::post('location/{id}', [PmsApi\LocationController::class, 'update']);
    Route::post('location-update-status/{id}', [PmsApi\LocationController::class, 'updateStatus']);
    Route::post('location-delete-multiple', [PmsApi\LocationController::class, 'deleteMultipleRecord']);
    Route::get('location-by-state/{state_id}', [PmsApi\LocationController::class, 'getLocations']);
    
    Route::get('location-image-delete/{id}', [PmsApi\LocationController::class, 'deleteImageLocation']);
    Route::post('show-on-home-location/{id}', [PmsApi\LocationController::class, 'updateShowOnLocation']);
    
    
    //----------------------Area api -----------------------------------//
    Route::resource('area', PmsApi\AreaController::class);
    Route::post('area/{id}', [PmsApi\AreaController::class, 'update']);
    Route::post('area-update-status/{id}', [PmsApi\AreaController::class, 'updateStatus']);
    Route::post('area-delete-multiple', [PmsApi\AreaController::class, 'deleteMultipleRecord']);
    Route::get('area-by-state/{state_id}', [PmsApi\AreaController::class, 'getLocations']);
    Route::get('area-image-delete/{id}', [PmsApi\AreaController::class, 'deleteImageLocation']);
    Route::post('show-on-home-area/{id}', [PmsApi\AreaController::class, 'updateShowOnLocation']);
    Route::get('location-by-area/{location_id}', [PmsApi\AreaController::class, 'getAreas']);
    
    
   //----------------------Company api -----------------------------------//
    Route::resource('company', PmsApi\CompanyController::class);
    Route::post('company/{id}', [PmsApi\CompanyController::class, 'update']);
    Route::post('company-update-status/{id}', [PmsApi\CompanyController::class, 'updateStatus']);
    Route::post('company-delete-multiple', [PmsApi\CompanyController::class, 'deleteMultipleRecord']);
     //----------------------End of Company api -----------------------------------//
    //----------------------Home Type api -----------------------------------//
    Route::resource('hometype', PmsApi\HomeTypeController::class);
    Route::post('hometype/{id}', [PmsApi\HomeTypeController::class, 'update']);
    Route::post('hometype-update-status/{id}', [PmsApi\HomeTypeController::class, 'updateStatus']);
    Route::post('hometype-delete-multiple', [PmsApi\HomeTypeController::class, 'deleteMultipleRecord']);
    Route::get('home-types', [PmsApi\HomeTypeController::class, 'getHomeType']);
    //----------------------End of Home Type api -----------------------------------//

    Route::get('get-home-tags/{id}', [PmsApi\HomeController::class, 'showAllTags']);
    Route::resource('gst-slabs', PmsApi\GstController::class);
    //----------------------End of GST api -----------------------------------//
     //----------------------Website Markup api -----------------------------------//
    Route::post('set-website-markup', [PmsApi\SitesettingController::class, 'setWebsiteMarkup']);
    Route::resource('setting', PmsApi\SitesettingController::class);
    Route::post('update-gst-allow-setting', [PmsApi\SitesettingController::class, 'changeGstAllowSetting']);
    Route::post('set-emails', [PmsApi\SitesettingController::class, 'setEmails']);

    Route::post('set-website-markup', [PmsApi\SitesettingController::class, 'setWebsiteMarkup']);
    Route::resource('website-markup', PmsApi\SitesettingController::class);
    //----------------------End of Website Markup api -----------------------------------//
     //----------------------Amenities api -----------------------------------//
    Route::resource('amenities', PmsApi\AmenitiesController::class);
    Route::post('amenities/{id}', [PmsApi\AmenitiesController::class, 'update']);
    Route::post('amenities-update-status/{id}', [PmsApi\AmenitiesController::class, 'updateStatus']);
    Route::post('amenities-delete-multiple', [PmsApi\AmenitiesController::class, 'deleteMultipleRecord']);
    Route::get('amenities-image-delete/{id}', [PmsApi\AmenitiesController::class, 'deleteImage']);
    Route::get('get-tags', [PmsApi\HomeController::class, 'getTags']);
    //----------------------End of Amenities api -----------------------------------//
    
    //----------------------Icons api -----------------------------------//
     Route::resource('icons', PmsApi\IconsController::class);
     Route::post('icons/{id}', [PmsApi\IconsController::class, 'update']);
     Route::post('icons-update-status/{id}', [PmsApi\IconsController::class, 'updateStatus']);
     Route::post('icons-delete-multiple', [PmsApi\IconsController::class, 'deleteMultipleRecord']);
     Route::get('icons-image-delete/{id}', [PmsApi\IconsController::class, 'deleteImage']);
     Route::get('icons-list', [PmsApi\IconsController::class, 'iconsListData']);
     //----------------------End of Icons api -----------------------------------//
    
    
     //----------------------Home api -----------------------------------//
    Route::resource('home', PmsApi\HomeController::class);
    Route::post('home/{id}', [PmsApi\HomeController::class, 'update']);
    Route::post('home-update-status/{id}', [PmsApi\HomeController::class, 'updateStatus']);
    Route::post('show-on-home-update/{id}', [PmsApi\HomeController::class, 'updateShowOnHome']);
    Route::post('home-delete-multiple', [PmsApi\HomeController::class, 'deleteMultipleRecord']);
    Route::get('home-image-delete/{id}', [PmsApi\HomeController::class, 'deleteImage']);
    Route::post('home-gallery', [PmsApi\HomeController::class, 'saveGallery']);
    Route::post('home-video', [PmsApi\HomeController::class, 'saveVideo']);
    Route::post('home-video-position', [PmsApi\HomeController::class, 'saveVideoPosition']);
    Route::post('home-features', [PmsApi\HomeController::class, 'saveFeatures']);
    Route::post('delete-features', [PmsApi\HomeController::class, 'deleteFeatures']);
    Route::get('delete-image-video/{id}', [PmsApi\HomeController::class, 'deleteImageVideo']);
    Route::get('get-home-amenities/{id}', [PmsApi\HomeController::class, 'showAllAmenities']);
    Route::post('save-home-amenities', [PmsApi\HomeController::class, 'saveAmenities']);
    Route::post('save-home-tags', [PmsApi\HomeController::class, 'saveTags']);
    
    
    //----------------------Tags api -----------------------------------//
     Route::resource('tags', PmsApi\TagsController::class);
     Route::post('tags/{id}', [PmsApi\TagsController::class, 'update']);
     Route::post('tags-update-status/{id}', [PmsApi\TagsController::class, 'updateStatus']);
     Route::post('tags-delete-multiple', [PmsApi\TagsController::class, 'deleteMultipleRecord']);
     Route::get('tags-image-delete/{id}', [PmsApi\TagsController::class, 'deleteImage']);
     Route::post('show-on-home-tag/{id}', [PmsApi\TagsController::class, 'updateShowOnTag']);
     
     
     
     //----------------------End of Tags api -----------------------------------//
     //----------------------Icons api -----------------------------------//
    
    
    
    Route::post('save-home-review', [PmsApi\HomeController::class, 'saveReviews']);
    Route::get('get-home-review', [PmsApi\HomeController::class, 'getHomeReviews']);
    Route::get('show-home-review/{id}', [PmsApi\HomeController::class, 'showHomeReviews']);
    Route::delete('delete-home-reviews/{id}', [PmsApi\HomeController::class, 'deleteReviews']);
    Route::delete('delete-home-reviews-img/{id}', [PmsApi\HomeController::class, 'deleteReviewsImg']);
    Route::post('delete-multiple-home-reviews', [PmsApi\HomeController::class, 'deleteMultipleReviews']);

    Route::get('only-homes', [PmsApi\HomeController::class, 'getHomeName']);
    Route::post('save-additional-charges', [PmsApi\HomeController::class, 'saveHomeAdditionalCharge']);
    Route::delete('delete-additional-charge/{id}', [PmsApi\HomeController::class, 'deleteHomeAdditionalCharge']);
    Route::post('save-owner-detail', [PmsApi\HomeController::class, 'saveHomeOwnerDetail']);
    //----------------------End of Home api -----------------------------------//
    
    /* Important Information */
    Route::post('save-important-information', [PmsApi\HomeController::class, 'saveHomeImportantInformation']);
    Route::delete('delete-important-information/{id}', [PmsApi\HomeController::class, 'deleteHomeImportantInformation']);

    
    
    //----------------------FAQs api -----------------------------------//
    Route::resource('faqs', PmsApi\FaqsController::class);
    Route::post('faqs/{id}', [PmsApi\FaqsController::class, 'update']);
    Route::post('faqs-delete-multiple', [PmsApi\FaqsController::class, 'deleteMultipleRecord']);
    Route::post('faqs-update-status/{id}', [PmsApi\FaqsController::class, 'updateStatus']);
    Route::post('faqs-save-position', [PmsApi\FaqsController::class, 'savePosition']);
    //----------------------End of FAQs api -----------------------------------//
    //-------------------------------- Teams api ----------------------------------------------//
    Route::resource('teams', PmsApi\TeamsController::class);
    Route::post('teams', [PmsApi\TeamsController::class, 'store']);
    Route::post('show', [PmsApi\TeamsController::class, 'store']);
    Route::post('teams/{id}', [PmsApi\TeamsController::class, 'update']);
    Route::post('teams-delete-multiple', [PmsApi\TeamsController::class, 'deleteMultipleRecord']);
    Route::post('teams-update-status/{id}', [PmsApi\TeamsController::class, 'updateStatus']);
    Route::post('teams-save-position', [PmsApi\TeamsController::class, 'savePosition']);
    Route::get('/teams-delete-image/{id}', [PmsApi\TeamsController::class,'deleteImage'])->name('teams-delete-image');
    // -------------------------------- About Us --------------------------------------------- //
    Route::resource('about-us', PmsApi\AboutUsController::class);
    Route::post('about-us', [PmsApi\AboutUsController::class, 'store']);
    Route::post('about-us/{id}', [PmsApi\AboutUsController::class, 'update']);
    Route::get('/about-us-delete-image/{id}', [PmsApi\AboutUsController::class,'deleteImage']);
    // -------------------------------- About Information --------------------------------------------- //
    Route::resource('about-information', PmsApi\AboutInformationController::class);
    Route::post('about-information', [PmsApi\AboutInformationController::class, 'store']);
    Route::post('about-information/{id}', [PmsApi\AboutInformationController::class, 'update']);
    Route::get('/about-information-delete-image/{id}', [PmsApi\AboutInformationController::class,'deleteImage']);
    Route::get('single-delete-record/{id}', [PmsApi\AboutInformationController::class, 'singleDelete']);
    // ----------------------------------- Home Banner -------------------------------------------------//
    Route::resource('home-banner', PmsApi\HomeBannerController::class);
    Route::post('home-banner-save-position', [PmsApi\HomeBannerController::class, 'savePosition']);
    Route::get('/home-banner-delete-image/{id}', [PmsApi\HomeBannerController::class,'deleteImage'])->name('home-banner-delete-image');
    Route::post('home-banner-update-status/{id}', [PmsApi\HomeBannerController::class, 'updateStatus']);


    Route::resource('footer-banner-content', PmsApi\HomeFooterBannerController::class);
    Route::post('home-footer-banner', [PmsApi\HomeFooterBannerController::class, 'saveFooterContent']);
    Route::post('home-footer-banner/{id}', [PmsApi\HomeFooterBannerController::class, 'updateFooterContent']);

    // ------------------------------------- Our Diffrence --------------------------------------------//
    Route::resource('our-difference', PmsApi\OurDifferenceController::class);
    Route::post('our-difference', [PmsApi\OurDifferenceController::class, 'store']);
    // Route::post('our-difference/{id}', [PmsApi\OurDifferenceController::class, 'update']);
    Route::get('/our-difference-delete-image/{id}', [PmsApi\OurDifferenceController::class,'deleteImage']);
    Route::get('our-difference-delete-record/{id}', [PmsApi\OurDifferenceController::class, 'deleteRecord']);
    // --------------------------------------- Special Invitations -----------------------------------//
    Route::resource('special-invitation', PmsApi\SpecialInvitationController::class);
    Route::post('special-invitation/{id}', [PmsApi\SpecialInvitationController::class, 'update']);
    Route::get('special-invitation-delete-record/{id}', [PmsApi\SpecialInvitationController::class, 'destroy']);
    Route::post('special-invitation-delete-multiple-record', [PmsApi\SpecialInvitationController::class, 'deleteMultipleRecord']);
    Route::post('special-invitation-update-status/{id}', [PmsApi\SpecialInvitationController::class, 'updateStatus']);
    Route::get('special-invitation-delete-image/{id}', [PmsApi\SpecialInvitationController::class, 'deleteimage']);
    Route::post('special-invitation-save-position', [PmsApi\SpecialInvitationController::class, 'savePosition']);
    // ---------------------------------------- Testimonial -----------------------------------------//
    Route::resource('testimonials', PmsApi\TestimonialController::class);
    Route::post('testimonials/{id}', [PmsApi\TestimonialController::class, 'update']);
    Route::post('testimonials-delete-multiple-record', [PmsApi\TestimonialController::class, 'deleteMultipleRecord']);
    Route::post('testimonials-update-status/{id}', [PmsApi\TestimonialController::class, 'updateStatus']);
    Route::get('testimonials-delete-image/{id}', [PmsApi\TestimonialController::class, 'deletefile']);
    Route::post('testimonials-save-position', [PmsApi\TestimonialController::class, 'savePosition']);
    // ----------------------------------------- Second Home ---------------------------------------//
    Route::resource('second-home', PmsApi\SecondHomeController::class);
    Route::delete('second-home', [PmsApi\SecondHomeController::class, 'destroy']);
    Route::post('second-home-delete-image', [PmsApi\SecondHomeController::class, 'deleteImage']);
    Route::get('get-ru-location-list', [PmsApi\LocationController::class, 'getRuLocationList']);
    Route::post('/property/list', [PmsApi\PropertyController::class, 'propertyList']);
    Route::post('/property/list/by/id', [PmsApi\PropertyController::class, 'propertyListById']);
    Route::post('/property/booking', [PmsApi\PropertyController::class, 'savePropertyBooking']);
    Route::get('/property/booking/list/{role?}/{userId?}', [PmsApi\PropertyController::class, 'propertyBookingList']);
    Route::get('/property/booking/{id}', [PmsApi\PropertyController::class, 'getPropertyBookingDetail']);
    Route::post('/property/booking/payment/request', [PmsApi\PropertyController::class, 'saveBookingPaymentRequest']);

    Route::post('/property/booking/payment/request/update', [PmsApi\PropertyController::class, 'updatePaymentRequest']);
    Route::post('/property/booking/payment/request/status/update', [PmsApi\PropertyController::class, 'updatePaymentRequestStatus']);
    Route::post('/property/avaliability/detail', [PmsApi\PropertyController::class, 'propertyAvailabilityDetail']);
    Route::post('/get/property/detail', [PmsApi\PropertyController::class, 'getPropertyDetail']);
    Route::post('/property/unavaliabile/dates', [PmsApi\PropertyController::class, 'getPropertyBookingUnavailableDates']);
    Route::get('/property/booking/request/detail/{id}', [PmsApi\PropertyController::class, 'getPaymentRequestDetail']);
    Route::delete('delete-booking/{id}', [PmsApi\PropertyController::class, 'deleteBooking']);
    Route::post('booking/export', [PmsApi\PropertyController::class, 'bookingExport']);
    Route::post('property/booking/ids', [PmsApi\PropertyController::class, 'savePropertyBookingIds']);
    Route::get('property/bookings/enquiry', [PmsApi\PropertyController::class, 'getBookingEnquiry']);
    Route::get('boooking-invoice/{id}', [PmsApi\PropertyController::class, 'downloadInvoice']);
    // -------------------------------------------- Blogs -------------------------------------------//
    Route::resource('blogs', PmsApi\BlogController::class);
    Route::post('blogs/{id}', [PmsApi\BlogController::class, 'update']);
    Route::post('blogs-update-status/{id}', [PmsApi\BlogController::class, 'updateStatus']);
    Route::get('blogs-delete-image/{id}', [PmsApi\BlogController::class, 'deleteImage']);
    Route::post('blogs-delete-multiple-record', [PmsApi\BlogController::class, 'deleteMultipleRecord']);
    // --------------------------------------------- Join Our Network Intro --------------------------------//
    Route::resource('join-our-network-intro', PmsApi\JoinOurNetworkIntroController::class);
    Route::delete('join-our-network-intro', [PmsApi\JoinOurNetworkIntroController::class, 'destroy']);
    Route::post('join-our-network-intro-delete-image', [PmsApi\JoinOurNetworkIntroController::class, 'deleteImage']);
    // ---------------------------------------------- Join Our Network Faqs ------------------------------//
    Route::resource('join-our-network-faqs', PmsApi\JoinOurNetworkFaqsController::class);
    Route::post('join-our-network-faqs/{id}', [PmsApi\JoinOurNetworkFaqsController::class, 'update']);
    Route::post('join-our-network-faqs-delete-multiple', [PmsApi\JoinOurNetworkFaqsController::class, 'deleteMultipleRecord']);
    Route::post('join-our-network-faqs-update-status/{id}', [PmsApi\JoinOurNetworkFaqsController::class, 'updateStatus']);
    Route::post('join-our-network-faqs-save-position', [PmsApi\JoinOurNetworkFaqsController::class, 'savePosition']);

    //----------------------User api -----------------------------------//
    Route::resource('user-list', PmsApi\UserController::class);
    Route::post('delete-multiple-users', [PmsApi\UserController::class, 'deleteMultipleRecord']);
    Route::delete('delete-user/{id}', [PmsApi\UserController::class, 'destroy']);
    Route::post('user-update-status/{id}', [PmsApi\UserController::class, 'updateStatus']);
    Route::post('save-user-detail', [PmsApi\UserController::class, 'store']);
    Route::post('save-user-detail/{id}', [PmsApi\UserController::class, 'store']);
    Route::get('user-detail/{id?}', [PmsApi\UserController::class, 'detail']);
    //----------------------End of User api -----------------------------------//
    Route::post('update-booking-blocking-hour', [PmsApi\SitesettingController::class, 'changeBlockingHour']);
    Route::post('save-comms', [PmsApi\HomeController::class, 'saveComms']);

    Route::post('save-home-faq', [PmsApi\HomeController::class, 'saveHomeFaq']);
    Route::delete('delete-home-faq/{id}', [PmsApi\HomeController::class, 'deleteHomeFaq']);

 

});
// Route::resource('location', Location::class);


Route::get('/get/property/by/propertyTypes', [PmsApi\CouponCodeController::class, 'getPropertyListByPropertyTypes']);
Route::get('/get/coupon/code/list', [PmsApi\CouponCodeController::class, 'list']);
Route::get('/coupon/code/show/{id}', [PmsApi\CouponCodeController::class, 'show']);
Route::post('/coupon/code/save', [PmsApi\CouponCodeController::class, 'save']);
Route::delete('/coupon/code/delete/{id}', [PmsApi\CouponCodeController::class, 'destroy']);
Route::post('/coupon/code/update/status/{id}', [PmsApi\CouponCodeController::class, 'updateStatus']);
Route::delete('/coupon/code/delete/multiple', [PmsApi\CouponCodeController::class, 'deleteMultipleRecord']);
Route::post('/guest/database', [PmsApi\CouponCodeController::class, 'getGuestDatabase']);
Route::post('/guest/database/export', [PmsApi\CouponCodeController::class, 'guestDatabaseExport']);
Route::post('/guestlist', [PmsApi\CouponCodeController::class, 'getGuestlist']);
Route::get('/permission/list/{id}', [PmsApi\SettingController::class, 'permissionList']);
Route::post('review-update-status/{id}', [PmsApi\HomeController::class, 'updateReviewStatus']);
Route::post('couponcode/export', [PmsApi\CouponCodeController::class, 'couponCodeExport']);
// -------------------------------------------- Blogs -------------------------------------------//


//----------------------Quotation api -----------------------------------//
Route::get('quotation/list', [PmsApi\QuotationController::class, 'getQuotationList']);
Route::post('quotation/delete/multiple', [PmsApi\QuotationController::class, 'deleteMultipleQuotation']);
Route::delete('quotation/delete/{id}', [PmsApi\QuotationController::class, 'destroy']);
Route::post('quotation/update/status/{id}', [PmsApi\QuotationController::class, 'updateBookingQuotationStatus']);
Route::post('quotation/save', [PmsApi\QuotationController::class, 'saveBookingQuation']);
Route::get('quotation/detail/{id?}', [PmsApi\QuotationController::class, 'bookingQuationDetail']);
Route::get('qlocation/detail/{id?}', [PmsApi\QuotationController::class, 'allLocation']);
Route::post('enquiry/email/status/update', [PmsApi\PropertyController::class, 'updateEmailStatus']);

Route::post('achievements/create', [PmsApi\SitesettingController::class, 'setAchievements']);
Route::get('/cancel/booking/{id}', [PmsApi\PropertyController::class, 'cancelBooking']);

Route::post('/get/min/stay', [PmsApi\PropertyController::class, 'getMinStay']);

//----------------------End of Quotation api -----------------------------------//

Route::post("/pms-login",[PmsApi\PmsAuthController::class,'pms_login']);
