@extends('layout.main')

@section('content')

<div class="page-wrapper">

   



    <!--- For mobile -->

    <section class="section pb-0 d-lg-none">

        <div class="container">

            <div class="section-heading mb-0">

                <div class="row">

                    <div class="col">

                        <div class="row gx-3 align-items-baseline">

                            <div class="col-12 col-lg-auto">

                                <div class="back-nav mb-0">

                                    <div class="row align-items-center">

                                        <div class="col">

                                            <a href="javascript:void(0)" class="icon-link icon-link-hover back-link h2">

                                                <i class="bi icon-arrow-left"></i>

                                                <span class="d-lg-none">Back</span>

                                            </a>

                                        </div>

                                        <div class="col">

                                            <a href="javascript:void(0)" class="icon-link icon-link-hover back-link h2 justify-content-end">

                                                <i class="icon-share"></i>

                                            </a>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!--- For mobile -->





    <!--- For Desktop -->

    <div class="section-booking-header list-booking-header bg-white" id="scroll-fixed">

        <div class="container">

            <div class="booking-header p-4">

                <div class="row">

                    <div class="col-6 pt-2">

                        <h1>{{ isset($property->home_name) ? $property->home_name : '' }}</h1>

                        <div class="tags">

                            <div class="row g-2">

                                @if($property->tags->isNotEmpty())

                                  @foreach($property->tags as $image)

                                    <div class="col-auto">

                                        <a href="javascript:void(0)" class="card-tag">

                                              <img src="{{ isset($image->tags_image) && $image->tags_image ? url('storage/home/images/' . $image->tags_image) : '' }}" alt="">

                                              <span>{{ $image->tags_name ?? '' }}</span>

                                         </a>

                                    </div>

                                  @endforeach

                                @endif

                                <!--<div class="col-auto">-->

                                <!--    <a href="javascript:void(0)" class="card-tag"><i class="icon-location-city"></i><span>Urban</span></a>-->

                                <!--</div>-->

                                <!--<div class="col-auto">-->

                                <!--    <a href="javascript:void(0)" class="card-tag"><i class="icon-laptop-mac"></i><span>Remote-friendly</span></a>-->

                                <!--</div>-->

                                <!--<div class="col-auto">-->

                                <!--    <a href="javascript:void(0)" class="card-tag"><i class="icon-home-pin"></i><span>Bengaluru</span></a>-->

                                <!--</div>-->

                            </div>

                        </div>



                        <div class="bh-price fw-bold">

                            &#8377;{{ number_format($property->per_night_price) }} <small class="fw-normal">per night</small>

                        </div>

                        {{-- @include('websitefrontend.search.search-detail') --}}

{{-- start calender --}}

                        <div class="main-search-outer detail-page-search ms-0">

                            <div class="main-search">

                                <div class="row g-0 align-items-center">

                                    <div class="col-8 field-col d-flex position-relative">

                                        <button class="btn text-start btn-checkin search-field">

                                            <strong>Check in</strong>

                                            <div class="search-field-value js-checkin-text"> Add dates</div>

                                            <span class="clear-dates">&times;</span>

                                        </button>

                                        <button class="btn text-start btn-checkout search-field">

                                            <strong>Check out</strong>

                                            <div class="search-field-value js-checkout-text">Add dates</div>

                                            <span class="clear-dates">&times;</span>

                                        </button>

                                        <div class="custom-dropdown calendar-dropdown">

                                             <input id="detail-page-calendar" type="text" style="display:none;" />

                                        </div>

                                    </div>

                                    <div class="col field-col position-relative">

                                        <button class="btn text-start search-field search-field-guest">

                                            <strong>Guests</strong>

                                            <div class="search-field-value-detail add-guests-detail-value">Add guests</div>

                                        </button>   

                                        <div class="custom-dropdown guests-counter guests-dropdown">

                                            <input type="hidden" name="capacity" id="capacity" value="{{ $property->guests_included ?? '' }}">

                                            <ul class="list-unstyled m-0">

                                                @if (!empty($guest_data) && $guest_data->isNotEmpty())

                                                    @foreach ($guest_data as $guest)

                                                    

                                                <li>

                                                    <div class="row flex-nowrap align-items-center">

                                                        <div class="col">

                                                            <div class="guests-title">

                                                                <strong>{{ isset($guest->title) ? $guest->title : '' }}</strong>

                                                                <small>{{ isset($guest->name) ? $guest->name : '' }}</small>

                                                            </div>

                                                        </div>

                                                        <div class="col-auto">

                                                            <div class="counter">

                                                                {{-- <a href="javascript:void(0)" class="btn counter-col c-minus disabled">

                                                                    <span class="icon-minus"></span>

                                                                </a> --}}

                                                                <a href="javascript:void(0)" class="btn counter-col counter-col-detail c-minus {{ ($guest->type == 'Adults' && $guest->count == 1) || ($guest->type != 'Adults' && $guest->count == 0) ? 'disabled' : '' }}" data-detail-type="{{ $guest->type }}" data-allow-detail-guest-count="{{ $guest->allow_guest_count }}" onclick="updateDetailCounter(this, -1)">

                                                                    <span class="icon-minus"></span>

                                                                </a>

                                                                <div class="counter-col counter-col-detail">

                                                                    {{-- <input type="hidden" class="adults-count" name="" value="">

                                                                    <strong class="count-val">0</strong> --}}

                        

                                                                    <input type="hidden" class="count-input count-detail-input" name="{{ strtolower($guest->title) }}_count" value="{{ isset($guest->count) ? $guest->count : 0 }}">

                                                                    <strong class="count-val count-detail-val">{{ isset($guest->count) ? $guest->count : 0 }}</strong>

                        

                        

                                                                </div>

                                                                <a href="javascript:void(0)" class="btn counter-col 

                                                                counter-col-detail c-plus" data-detail-type="{{ $guest->type }}"

                                                                 data-allow-detail-guest-count="{{ $guest->allow_guest_count }}" onclick="updateDetailCounter(this, 1)" >

                                                                    <span class="icon-plus"></span>

                                                                </a>

                                                               



                                                                

                                                            </div>

                                                        </div>

                                                    </div>

                                                </li>

                                                @endforeach

                                                    @endif

                                            </ul>

                                            

                                        </div>

                                    </div>            

                                </div>

                            </div>

                        </div>

{{-- end calender --}}

                    </div>

                    <div class="col-6">

                        <div class="table-subtotal">

                            {{-- <table class="table mb-0 table-borderless">

                                <tr>

                                    <td>&#8377;{{ isset($property->per_night_price) ? number_format($property->per_night_price) : '' }} 

                                            x {{ isset($property->noOfNights) ? $property->noOfNights . ' ' . ($property->noOfNights == 1 ? 'night' : 'nights') : '' }} </td>

                                        <td align="right">&#8377;{{ number_format($property->per_night_price * $property->noOfNights) }}</td>

                                </tr>

                                <tr>

                                    <td>Govt. Taxes (18%)</td>

                                    <td align="right">&#8377; {{ number_format(round(($property->per_night_price*18 )/100), 0) }}</td>





                                </tr>

                            </table> --}}

                            <table class="table mb-0 table-borderless">

                                <tr>

                                    <td>

                                        &#8377;<span id="perNightPrice">{{ isset($property->per_night_price) ? number_format(round($property->per_night_price, 2)) : '' }}</span> 

                                        x 

                                        <span id="nightsDisplay">{{ isset($property->noOfNights) ? $property->noOfNights . ' ' . ($property->noOfNights == 1 ? 'night' : 'nights') : '' }}</span>

                                    </td>

                                    <td align="right" id="totalPrice">

                                        &#8377;{{ number_format(round($property->per_night_price * $property->noOfNights, 2)) }}

                                    </td>

                                </tr>

                                <tr>

                                    <td>Govt. Taxes (18%)</td>

                                    <td align="right" id="govtTaxes">

                                        &#8377; {{ number_format(round(($property->per_night_price * 18) / 100), 0) }}

                                    </td>

                                </tr>

                            </table>

                            



                        </div>

                        <table class="table mb-0 table-borderless">

                            <tr class="fw-bold">

                                <td>Total incl. taxes</td>

                                <td align="right" id="TotalTaxesValue">

                                    &#8377; {{ number_format(round(($property->per_night_price * $property->noOfNights) * 1.18, 2)) }}

                                </td>

                            </tr>

                        </table>

                        <div class="promo-link text-center">

                            <a href="javascript:void(0)" data-src="#coupon" data-custom-fancy>Have a promo code?</a>

                        </div>

                        <div class="reserve-button">

                            <a href="{{ route('booking-confirmation', ['slug' => $property->slug]) }}" class="btn w-100 btn-primary icon-link icon-link-hover">Make a Reservation <i class="bi icon-chevron-right"></i></a>  

                        </div>

                        <div class="note small text-center">You will be charged on the next screen</div>

                    </div>

                </div>

            </div>

        </div>

    </div>



    <!--- For Desktop -->







    <!--- For Mobile -->

    <section class="section swiper-property-image section-mobile-gallery pt-0">

        <div class="container-fluid px-0">

            <div class="swiper swiper-gallery">

                <div class="swiper-wrapper">

                    <div class="swiper-slide">

                        <a href="javascript:void(0)" data-gallery-type="all">

                            <img src="{{ asset('assets-website/images/gal-1.jpg') }}" alt="Living Room">

                        </a>

                    </div>

                    <div class="swiper-slide">

                        <a href="javascript:void(0)" data-gallery-type="all">

                            <img src="{{ asset('assets-website/images/gal-3.jpg') }}" alt="Living Room">

                        </a>

                    </div>

                </div>

                <div class="swiper-pagination"></div>

            </div>

        </div>

    </section>

    <!--- For Mobile -->





    <!--- For Desktop -->

    <section class="section section-property-gallery">

    <div class="container">

        <div class="row g-equal">

            @if($property->imagesVideos->isNotEmpty())

                {{-- Display the first image --}}

                <div class="col-12 col-lg-6">

                    <a href="#" class="gallery-card" data-gallery-type="{{$property->imagesVideos->first()->title}}">

                        <img src="{{ asset($property->imagesVideos->first()->filename ?? '') }}" alt="Living Room">

                        @if($property->imagesVideos->first()->title)

                        <span>{{ ($property->imagesVideos->first()->title ?? '') }}</span>

                        @endif

                    </a>

                </div>

                

                {{-- Display the remaining 4 images --}}

                <div class="col-12 col-lg-6">

                    <div class="row g-equal">

                        @foreach($property->imagesVideos->skip(1)->take(3) as $image)

                            <div class="col-6">

                                <a href="#" class="gallery-card" data-gallery-type="{{ $image->title }}">

                                    <img src="{{ asset($image->filename ?? '') }}" alt="{{ $image->title }}">

                                    @if($image->title)

                                    <span>{{ isset($image->title) ? $image->title : '' }}</span> @endif

                                </a>

                            </div>

                        @endforeach



                        {{-- "See All" badge at the end --}}

                        <div class="col-6">

                            <a href="#" class="gallery-card" data-gallery-type="all">

                                <img src="{{ asset($property->imagesVideos->last()->filename ?? '') }}" alt="See All">

                                <span class="badge-bottom"><i class="icon-image me-2 lh-1"></i>See All ({{ $property->imagesVideos->count() }})</span>

                            </a>

                        </div>

                    </div>

                </div>

            @else

                <p>No images available</p>

            @endif

        </div>

    </div>

</section>



    <!--- For Desktop -->







    <section class="section section-checkin-info pt-0">

        <div class="container">

            

            <h3>Entire {{ isset($property->home_type) ? $property->home_type : '' }} in  {{ isset($property->location) ? $property->location : '' }}, {{ isset($property->state) ? $property->state : '' }} </h3>

            <p class="text-darkgray mb-0">{{ isset($property->guests_included) ? $property->guests_included : '' }} Guests &bull; 

                {{ isset($property->no_of_bedrooms) ? $property->no_of_bedrooms : '' }} Bedrooms &bull; 

                {{ isset($property->no_of_bathrooms) ? $property->no_of_bathrooms : '' }} Bathrooms  <b>{{ isset($property->property_size) ? $property->property_size : '' }}</b></p>

            <ul class="list-unstyled mb-0">

                <li>

                    <div class="row gx-2 gx-md-3">

                        <div class="col-auto">

                            <i class="icon-timer"></i>

                        </div>

                        <div class="col">

                            <strong>

                            

                             Check in at {{ date('g:iA', strtotime($property->checkin_time)) }}. 

                             Check out at {{ date('g:iA', strtotime($property->checkout_time)) }}.

                            </strong>

                            <p class="text-darkgray">Please contact us after your booking for any questions.</p>

                        </div>

                    </div>

                </li>

                <li>

                    <div class="row gx-2 gx-md-3">

                        <div class="col-auto">

                            <i class="icon-self-check"></i>

                        </div>

                        <div class="col">

                            <strong>Self check-in</strong>

                            <p class="text-darkgray">Check yourself in using the lockbox.</p>

                        </div>

                    </div>

                </li>

            </ul>

        </div>

    </section>





    <section class="section section-about-property pt-0">

        <div class="container">

            <div class="row gx-equal gy-5">

                <div class="col-12 col-lg-6">

                    <div class="card-info card-about">

                        <h3 class="ci-title">About the listing</h3>  

                        <div class="content">

                           {!! isset($property->description) ? $property->description : '' !!}

                        </div>

                        <ul class="amenities-list list-unstyled m-0">

                            @if(!empty($property->amenities) && $property->amenities->isNotEmpty())

                               @foreach($property->amenities as $amenitie)

                                <li>

                                    {{-- <i class="icon-smart-tv"></i> --}}

                                    <img src="{{ isset($amenitie->amenities_image) ? asset('storage/amenities/' . $amenitie->amenities_image) : '' }}" height="20" alt="">

                                    <span>{{ isset($amenitie->amenities_name) ? $amenitie->amenities_name : '' }}</span>

                                </li>       

                               @endforeach

                            @endif

                            

                        </ul>

                        <div class="content">

                            <strong>Don’t see something you need?</strong>

                            <p>Please contact us and we will try our best to accommodate your request</p>

                        </div>

                    </div>

                </div>

                <div class="col-12 col-lg-6">

                    <div class="card-info card-about">

                        <h3 class="ci-title">Where you’ll be</h3>  

                        <div class="ci-map border border-light br-8 overflow-hidden">

                            <div class="map-card">

                                <h3>{{ isset($property->state) ? $property->state : '' }}, {{ isset($property->location) ? $property->location : '' }}</h3>

                                <p>{{ isset($property->map_blurb) ? $property->map_blurb : '' }}</p>

                            </div>

                            <div id="map"></div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <section class="section pt-0">

        <div class="container">

            <div class="section-heading">

                <div class="row">

                    <div class="col">

                        <h3>Frequently Asked Questions</h3>

                    </div>

                </div>

            </div>  

            <div class="row">

                <div class="col-12">

                    <div class="swiper swiper-faqs overflow-visible">

                        <div class="swiper-wrapper">

                            

                           @if(!empty($property->homeFaqs) && $property->homeFaqs->isNotEmpty())

                                    @foreach($property->homeFaqs as $faq)

                                        <div class="swiper-slide">

                                            <div class="card-faq">

                                                <div class="card-title">{{ $faq->question ?? '' }}</div>

                                                <div class="card-text text-gray-500">

                                                    <p>{{ $faq->answer ?? '' }}</p>

                                                </div>

                                            </div>

                                        </div>

                                    @endforeach

                                @endif

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>



<section class="section pt-0">

    <div class="container">

        <div class="section-heading">

            <div class="row">

                <div class="col">

                    <h3>Important Information</h3>

                </div>

            </div>

        </div>  

        <div class="row g-3 g-lg-equal">

            @foreach($importantInformation as $key => $info)

                <div class="col-4">

                    <a href="javascript:void(0)" class="card-link" data-custom-fancy data-src="#{{ Str::slug($key, '-') }}">

                        <div class="card-icon">

                        <i class="{{ $iconMap[$key] ?? 'icon-default' }}"></i>

                        </div>

                        <div class="card-title">{{ $key }}</div>

                    </a>

                </div>

            @endforeach

            <div class="col-12">

                <p class="mb-2">Still have questions?</p>

                <a href="javascript:void(0)" class="icon-link icon-link-hover">CONTACT US <i class="bi icon-chevron-right"></i></a>

            </div>

        </div>

    </div>

</section>



<!-- Popup Modals for Important Information -->

@foreach($importantInformation as $key => $info)

    <div class="section-fancybox full-fanybox mxw-600" id="{{ Str::slug($key, '-') }}" style="display: none;">

        <div class="row">

            <div class="col-12">

                <div class="fancy-heading">

                    <div class="row">

                        <div class="col">

                            <h3>{{ $key }}</h3>

                        </div>

                        <div class="col-auto">

                            <a href="javascript:void(0)" class="fancy-close" onclick="Fancybox.close()">

                                <i class="icon-close"></i>

                            </a>

                        </div>

                    </div>

                </div>

            </div>

            <div class="col-12">

                <ul class="list-unstyled m-0">

                    @foreach($info as $item)

                        <li>

                            <div class="li-title">

                               

                               {{--  {!! $item->icon_image !!} --}}

                                <i class="">

                                    {!! $item->iconImage->icons_code ?? '' !!}

                                </i>

                                <span>{{ $item->title }}</span>

                            </div>

                            <div class="fancy-content text-gray-500">

                                <p>{{ $item->sub_title }}</p>

                            </div>

                        </li>

                    @endforeach

                </ul>

            </div>

        </div>

    </div>

@endforeach















     <!--- For House Rules Popup -->





</div>





<!--- For mobile -->

<div class="mobile-search-wrapper container d-lg-none">

    

    @include('websitefrontend.search.mobile-detail-calendar')

</div>







    <div class="mobile-reserve-wrap">

        <div class="container">



            <div class="row pb-2">   

                <div class="col">

                    <h1 class="h3 mb-0">The Burrow House</h1>

                </div>

                <div class="col-auto">

                    <a href="javascript:void(0)" class="card-tag single-tag"><i class="icon-location-city"></i><span>Urban</span></a>

                </div>

            </div>





            <div class="mob-expand">

                <div class="tags mb-3">

                    <div class="row g-2">

                        <div class="col-auto">

                            <a href="javascript:void(0)" class="card-tag"><i class="icon-location-city"></i><span>Urban</span></a>

                        </div>

                        <div class="col-auto">

                            <a href="javascript:void(0)" class="card-tag"><i class="icon-laptop-mac"></i><span>Remote-friendly</span></a>

                        </div>

                        <div class="col-auto">

                            <a href="javascript:void(0)" class="card-tag"><i class="icon-home-pin"></i><span>Bengaluru</span></a>

                        </div>

                    </div>

                </div>

                <div class="mob-booking-table mb-2 pb-3 border-bottom rounded-0">

                    <table class="table mb-0 table-borderless">

                        <tbody>

                            <tr>

                                <td>₹8,990 x 5 nights</td>

                                <td align="right">₹35,960</td>

                            </tr>

                            <tr>

                                <td>Govt. Taxes (18%)</td>

                                <td align="right">₹6,472</td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>  







            <div class="row pt-1">

                <div class="col">

                    <div class="m-booking-info">

                        <strong>₹42,990</strong> incl. taxes <br>

                        <ul class="list-unstyled mb-0 bi-info search-link">

                            <li>22 - 27 Aug</li>

                            <li>5 nights</li>

                        </ul>

                    </div>

                </div>

                <div class="col-auto">

                    <a href="javascript:void(0)" class="btn w-100 btn-primary icon-link icon-link-hover px-4">Reserve <i class="bi icon-chevron-right"></i></a>

                </div>

            </div>

        </div>

    </div>

<!--- For mobile --> 









<script>

let data_image =  @json($property->imagesVideos);


    let galleryImages = ({imageCategory, imageArray})=>{
        
        if (imageCategory === 'all') {
            return imageArray.map((v)=>({src:`${location.origin}/${v.filename}`}));
        }
        
       return imageArray.filter((v)=>{
            return v.title === imageCategory
        }).map((v)=>({src:`${location.origin}/${v.filename}`}))
    }

    //console.log("data_image",data_image)
    //console.log("galleryImages",galleryImages({imageCategory:"Living Room",imageArray:data_image}))





    document.addEventListener("DOMContentLoaded", function(){

        const faqSwiper = new Swiper('.swiper-faqs', {

            spaceBetween: 30,

            grabCursor: true,

            freeMode: true,

            breakpoints: {

                0: {

                    slidesPerView: 1.2,

                },

                768: {

                    slidesPerView: 1.8,

                },

                992: {

                    slidesPerView: 2.4, 

                },

                1200: {

                    slidesPerView: 2.3,

                },

                1350: {

                    slidesPerView: 2.5,

                },

                1700: {

                    slidesPerView: 3.5,

                }

            }

        })





        const mobileGallery = new Swiper('.swiper-gallery', {

            spaceBetween: 0,

            slidesPerView: 1,

            grabCursor: true,

            freeMode: true,

            pagination: {

                el: ".section-mobile-gallery .swiper-pagination",

                dynamicBullets: true,

            },

        })









        $(document).on("click",'[data-gallery-type]', function(e){

            e.preventDefault();

            let galType = $(this).attr('data-gallery-type');

            Fancybox.show(galleryImages({imageCategory:galType,imageArray:data_image}),{

                Thumbs: false,

                mainClass: "gallery-popup",

                Toolbar: {

                    display: {

                    left: ["infobar"],

                    middle: [],

                    right: ["close"],

                    },

                },

                Images: {

                    initialSize: "fit",

                },

                tpl: {

                    main: `<div class="fancybox__container" role="dialog" aria-modal="true" aria-label="MODAL" tabindex="-1">

                        <div class="fancybox__backdrop"></div>

                        <div class="container d-flex flex-column flex-grow-1">

                            <div class="d-flex flex-column flex-grow-1 position-relative">

                                <div class="fancybox__toolbar"></div>

                                <div class="fancybox__carousel">

                            </div>

                        </div>

                        </div>

                        <div class="fancybox__footer"></div>

                    </div>`

                }

            });

        })

 



        

 

    })

    

    

    let mapStyles = [

            {

                "featureType": "administrative",

                "elementType": "labels.text.fill",

                "stylers": [

                    {

                        "color": "#444444"

                    }

                ]

            },

            {

                "featureType": "landscape",

                "elementType": "all",

                "stylers": [

                    {

                        "color": "#f2f2f2"

                    }

                ]

            },

            {

                "featureType": "poi",

                "elementType": "all",

                "stylers": [

                    {

                        "visibility": "off"

                    }

                ]

            },

            {

                "featureType": "road",

                "elementType": "all",

                "stylers": [

                    {

                        "saturation": -100

                    },

                    {

                        "lightness": "6"

                    },

                    {

                        "color": "#cce6e0"

                    }

                ]

            },

            {

                "featureType": "road",

                "elementType": "labels",

                "stylers": [

                    {

                        "color": "#716e6e"

                    }

                ]

            },

            {

                "featureType": "road",

                "elementType": "labels.text.fill",

                "stylers": [

                    {

                        "weight": "0.01"

                    }

                ]

            },

            {

                "featureType": "road",

                "elementType": "labels.text.stroke",

                "stylers": [

                    {

                        "weight": "0.01"

                    }

                ]

            },

            {

                "featureType": "road.highway",

                "elementType": "all",

                "stylers": [

                    {

                        "visibility": "simplified"

                    }

                ]

            },

            {

                "featureType": "road.arterial",

                "elementType": "labels.icon",

                "stylers": [

                    {

                        "visibility": "off"

                    }

                ]

            },

            {

                "featureType": "transit",

                "elementType": "all",

                "stylers": [

                    {

                        "visibility": "off"

                    }

                ]

            },

            {

                "featureType": "water",

                "elementType": "all",

                "stylers": [

                    {

                        "color": "#cddae5"

                    },

                    {

                        "visibility": "on"

                    }

                ]

            }

        ]

    

    

    window.initMap = function(){

        const location = { lat: {{ $property->map_latitude ?? 0 }}, lng: {{ $property->map_longitude ?? 0 }}  }; 

        // Create the map, centered at the location

        const map = new google.maps.Map(document.getElementById("map"), {

            zoom: 18,

            center: location,

            styles: mapStyles,

            disableDefaultUI: true

        });

    }

</script>

<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBadtfvHfxj3uAeNivR0Prec9tEWQUZoX0&callback=initMap"></script>



<script>

    document.addEventListener("DOMContentLoaded", function () {

       let parentElClass = '.detail-page-search';    

       let inputCalendar = document.getElementById('detail-page-calendar');

       function resetDateInput(){

         $(parentElClass).find(".js-checkin-text,.js-checkout-text").removeClass('hasValue').text("Add dates");

         datepickerHero.clear();

       }        

      

    //    window.datepickerHero = new HotelDatepicker(inputCalendar, {

    //        inline: true,

    //        moveBothMonths: true,           

    //        // clearButton: true,

    //        // minNights: 4,

    //        showTopbar: false,

    //        disabledDates: JSON.parse('{!! json_encode($propertyUnavailableDates) !!}'),

    //        onSelectRange: function() {

    //            let startDate = fecha.format(this.start, `Do MMM`);

    //            let endDate = fecha.format(this.end, `Do MMM`);

    //            $(parentElClass).find(".js-checkin-text").addClass('hasValue').html(startDate);

    //            $(parentElClass).find(".js-checkout-text").addClass('hasValue').html(endDate);   

    //            //calendarBtn.toggle();             

    //        } ,

    //        onDayClick: function() { 

    //         const startDate = new Date(this.start);

    //         const endDate = new Date(this.end);

    //         const timeDifference = endDate - startDate;

    //         const nights = timeDifference / (1000 * 60 * 60 * 24);

    //         console.log(nights, "nights");

            







    //            if(this.start){

    //                //$(".btn-end-date span").text("Departure");

    //                let startDate = fecha.format(this.start, `Do MMM`);

                   

    //                $(parentElClass).find(".js-checkin-text").addClass('hasValue').text(startDate).parent().removeClass('active');

    //                $(parentElClass).find(".js-checkout-text").parent().addClass('active');

    //            }

    //            if(this.end){

    //                let endDate = fecha.format(this.end, `Do MMM`);

                   

    //                $(parentElClass).find(".js-checkout-text").addClass('hasValue').text(endDate); 

    //            }

    //            if(this.start && this.end){



    //             const startDate = new Date(this.start);

    //             const endDate = new Date(this.end);

    //             const timeDifference = endDate - startDate;

    //             const nights = timeDifference / (1000 * 60 * 60 * 24);

    //            // console.log(nights, "nights");





    //                $(parentElClass).find(".js-checkin-text,.js-checkout-text").parent().removeClass('active');

    //            }

    //            if(!this.start && !this.end){

    //                resetDateInput()

    //            }

    //        }         

    //    });



    window.datepickerHero = new HotelDatepicker(inputCalendar, {

    inline: true,

    moveBothMonths: true,

    showTopbar: false,

    disabledDates: JSON.parse('{!! json_encode($propertyUnavailableDates) !!}'),

    

    // When a date range is selected

    onSelectRange: function() {

        let startDate = fecha.format(this.start, `Do MMM`);

        let endDate = fecha.format(this.end, `Do MMM`);

        

        $(parentElClass).find(".js-checkin-text").addClass('hasValue').html(startDate);

        $(parentElClass).find(".js-checkout-text").addClass('hasValue').html(endDate);

        

        // Calculate the nights

        //const startDate = new Date(this.start);

//const endDate = new Date(this.end);

const timeDifference = endDate - startDate;

const nights = timeDifference / (1000 * 60 * 60 * 24);



// Update the number of nights in the display

updatePriceDetails(nights);



    },

    

    // Handle individual day clicks

    onDayClick: function() {

        const startDateObj = new Date(this.start);

        const endDateObj = new Date(this.end);

        const timeDifference = endDateObj - startDateObj;

        const nights = timeDifference / (1000 * 60 * 60 * 24);

        

        if (nights > 0) {

            // Update total calculation

            updatePriceDetails(nights);

        }

        

        if (this.start) {

            let startDate = fecha.format(this.start, `Do MMM`);

            $(parentElClass).find(".js-checkin-text").addClass('hasValue').text(startDate).parent().removeClass('active');

            $(parentElClass).find(".js-checkout-text").parent().addClass('active');

        }

        if (this.end) {

            let endDate = fecha.format(this.end, `Do MMM`);

            $(parentElClass).find(".js-checkout-text").addClass('hasValue').text(endDate);

        }

        if (this.start && this.end) {

            $(parentElClass).find(".js-checkin-text,.js-checkout-text").parent().removeClass('active');

        }

        if (!this.start && !this.end) {

            resetDateInput();

        }

    }

});



function updatePriceDetails(nights) {

    const perNightPrice = parseFloat('{{ $property->per_night_price ?? 0 }}');

    if (isNaN(perNightPrice) || isNaN(nights)) {

        console.error('Invalid perNightPrice or nights:', perNightPrice, nights);

        return;

    }

    const nightsText = nights === 1 ? 'night' : 'nights';

    document.getElementById('nightsDisplay').textContent = `${nights} ${nightsText}`;

    const totalWithoutTax = Math.round(perNightPrice * nights);

    const taxAmount = Math.round((totalWithoutTax * 18) / 100);

    const TotalTaxesValue = Math.round(totalWithoutTax + taxAmount);



    document.getElementById('totalPrice').textContent = `₹ ${numberWithCommas(totalWithoutTax.toFixed(2))}`;

    document.getElementById('govtTaxes').textContent = `₹ ${numberWithCommas(taxAmount.toFixed(2))}`;

    document.getElementById('TotalTaxesValue').textContent = `₹ ${numberWithCommas(TotalTaxesValue)}`;

}

function numberWithCommas(x) {

    const formattedNumber = parseFloat(x).toFixed(0);

    return formattedNumber.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");

}



const startDate = new Date(this.start);

const endDate = new Date(this.end);



if (!isNaN(startDate) && !isNaN(endDate)) {

    const timeDifference = endDate - startDate;

    const nights = timeDifference / (1000 * 60 * 60 * 24);



    if (!isNaN(nights) && nights > 0) {

        updatePriceDetails(nights);

    } 

} 











       $(".clear-dates").on("click",function(e){

           e.stopPropagation();

           resetDateInput();

       });

      



   });





   function updateDetailCounter(element, increment) {

       

   const type = element.getAttribute('data-detail-type');

   const allow_guest = element.getAttribute('data-allow-detail-guest-count');

   

   const counterContainer = element.closest('.counter');

   const countDisplay = counterContainer.querySelector('.count-detail-val');

   const hiddenInput = counterContainer.querySelector('.count-detail-input');

   const minusBtn = counterContainer.querySelector('.c-minus');

   const plusBtn = counterContainer.querySelector('.c-plus');

   let count = parseInt(hiddenInput.value) || 0;

   count += increment;

   if (type === 'Adults') {

    let capacity = $('#capacity').val();

    if (count >= capacity) {

        plusBtn.classList.add('disabled'); // Disable the plus button if count reaches capacity

    } else {

        plusBtn.classList.remove('disabled'); // Enable the plus button if count is below capacity

    }

       count = Math.max(1, count); 

   } else {

       count = Math.max(0, count); 

   }

   countDisplay.textContent = count;

   hiddenInput.value = count;

   if (type === 'Adults') {

       minusBtn.classList.toggle('disabled', count <= 1); 

   } else {

       minusBtn.classList.toggle('disabled', count === 0); 

   }

   let listType;

   if(type == 'children'){

       listType = type;

   }else{

       listType = ''

   }

   updateGuestSummaryDetail(type, allow_guest);

}



function updateGuestSummaryDetail(type, allow_guest) {

   

   let adultsCount = 0;

   let childrenCount = 0;

   let petsCount = 0;

   document.querySelectorAll('.counter-col-detail .count-detail-input').forEach(input => {

       const count = parseInt(input.value) || 0;

       let type = input.name.replace('_count', ''); 

       if (type === 'adults') {

           adultsCount = count;

       } else if (type === 'children') {

           childrenCount = count;

       } else if (type === 'pets') {

           petsCount = count;

       }

   });



   const combinedGuests = adultsCount + childrenCount

   const guestSummary = [];

   if (combinedGuests > 0) {

       const guestText = combinedGuests === 1 ? "Guest" : "Guests";

       guestSummary.push(`${combinedGuests} ${guestText}`);

   }

   if (petsCount > 0) {

   const petText = petsCount === 1 ? "Pet" : "Pets";

   guestSummary.push(`${petsCount} ${petText}`);

}

   const displayText = guestSummary.length > 0 ? guestSummary.join(', ') : 'Add guests';

  

  //let displayText =  guestSummary.join(', ') || 'Add guests';

   

   const guestSummaryElement = document.querySelector('.search-field-value-detail.add-guests-detail-value');

   

   if (guestSummaryElement) {

       guestSummaryElement.textContent = displayText;

   } else {

       console.error('Element not found: .search-field-value-detail.add-guests-detail-value');

   }

}

document.addEventListener('DOMContentLoaded', () => {

   updateGuestSummaryDetail();

});







</script>



@endsection