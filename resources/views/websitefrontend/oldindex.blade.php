@extends('layout.main')
@section('content')
<section class="section flex-wrap section-hero section-bg">

  

    @foreach($home_banner as $banner)
         @php $heading = $banner->heading; $subtitle = $banner->subtitle; @endphp
    <div class="section-bg" style="background-image: url({{ asset('storage/home_banner/' . $banner->image) }});"></div>
    @endforeach

    <!-- <div class=" flex-grow-1 ">
       
    </div> -->

    <div class="mobile-search-wrapper container d-lg-none">
        @include('websitefrontend.search.mobile-search')
    </div>
   
    <div class="container">
        @include('websitefrontend.search.search')
    </div>

    <div class="container hero-content-container position-relative">
        <div class="row">
            <div class="col-12">
                <div class="hero-card">
                    <h2 class="fw-normal"><?php echo $heading; ?></h2>
                    <h1><?php echo $subtitle; ?></h1>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-filters" id="scroll-fixed">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="swiper swiper-filter overflow-visible">
                    <div class="swiper-wrapper">
                        @if($data_amenities->isNotEmpty())
                        @foreach($data_amenities as $amenities)
                        <div class="swiper-slide">
                            <div class="card card-filter">
                                <a href="javascript:void(0)" class="card-body">
                                    <div class="card-icon">
                                        <img src="{{ isset($amenities->amenities_image) ? asset('storage/amenities/' . $amenities->amenities_image) : asset('storage/amenities/default.png') }}" alt="{{ $amenities->amenities_name ?? 'Amenity' }}">
                                    </div>
                                    
                                    <div class="card-text">{{ isset($amenities->amenities_name) ? $amenities->amenities_name : '' }}</div>
                                </a>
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

{{-- Location --}}
<section class="section section-swiper">
    <div class="container">
        <div class="section-heading">
            <div class="row">
                <div class="col">
                    <h2>Remote-friendly stays, to keep your productivity high</h2>
                </div>
                <div class="col-auto align-self-center">
                    <a href="javascript:void(0)" class="icon-link icon-link-hover">See All <i class="bi icon-chevron-right"></i></a>
                </div>
                <div class="col-12">
                    <p>With everything you need to get everything done, and more</p>
                </div>
            </div>
        </div>
       

        <div class="row">
            <div class="col-12">
                <div class="swiper-main-outer">
                    <div class="swiper swiper-property overflow-visible">
                        <div class="swiper-wrapper">
                            @if(!empty($mainQuery) && $mainQuery->isNotEmpty())
                              @foreach($mainQuery as $location)
                                <div class="swiper-slide">
                                    <div class="card card-property card-location">
                                        <a href="#{{-- ./list-detail.php --}}" class="card-img-top">
                                            <div class="swiper-outer">
                                                <div class="swiper swiper-property-image">
                                                    <div class="swiper-wrapper">

                                                        <div class="swiper-slide">
                                                            <img src="{{ isset($location->image) && $location->image ? url('storage/home/images/' . $location->image) : 'https://nooknco.tempsite.in/storage/home/images/no-image.png' }}" class="w-100" alt="Image Title Goes Here">
                                                        </div>
                                                        {{-- <div class="swiper-slide">
                                                            <img src="./assets/images/location-2.jpg" class="w-100" alt="Image Title Goes Here">
                                                        </div> --}}
                                                    </div>
                                                    <div class="swiper-button-next"></div>
                                                    <div class="swiper-button-prev"></div>
                                                    <div class="swiper-pagination"></div>
                                                </div>
                                            </div>
                                            <div class="card-tag">{{ isset($location->location_name) ? $location->location_name : '' }}</div>
                                        </a>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col align-self-center">
                                                    <a href="javascript:void(0)" class="card-title h4 mb-0">{{ isset($location->title) ? $location->title : '' }}</a>
                                                </div>
                                                <div class="col-auto">
                                                    <a href="javascript:void(0);" class="card-tag"><i class="icon-forest"></i><span>Great Views</span></a>
                                                </div>
                                                <div class="col-12">
                                                    <div class="card-text">{{ isset($location->sub_title) ? $location->sub_title : '' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer">
                                            <div class="row align-items-center">
                                                <div class="col">
                                                    <div class="card-text mt-0">from INR 12,430 / night</div>
                                                </div>
                                                <div class="col-auto">
                                                    <a href="javascript:void(0)" class="icon-link icon-link-hover"><span>VIEW</span> <i class="bi icon-chevron-right"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                               @endforeach
                            @endif
                        </div>
                        <div class="swiper-pagination bottom-pagination"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
{{-- Location Based Property start--}}

@foreach($mainQuery as $location)
@if(!empty($location->properties) && $location->properties->isNotEmpty())
<section class="section section-swiper 
{{ $loop->index != 0 ? 'section-swiper-small' : '' }} 
    {{ $loop->last ? 'pb-lg-4' : '' }}">

    <div class="container">
        <div class="section-heading">
            <div class="row">
                <div class="col">
                    <h2>{{ isset($location->title) ? $location->title : '' }}</h2>
                </div>
                <div class="col-auto align-self-center">
                    <a href="javascript:void(0)" class="icon-link icon-link-hover">See All <i class="bi icon-chevron-right"></i></a>
                </div>
                <div class="col-12">
                    <p>{{ isset($location->sub_title) ? $location->sub_title : '' }}</p>
                </div>
            </div>
        </div>
       

        <div class="row">
            <div class="col-12">
                <div class="swiper-main-outer">
                    <div class="swiper swiper-property overflow-visible">
                        <div class="swiper-wrapper">

                            @foreach($location->properties as $property)
                            <div class="swiper-slide">
                                <div class="card card-property">
                                    <div class="card-img-top">
                                        <a href="javascript:void(0)" class="swiper-outer">
                                            
                                            
                                           

                                            
                                            <div class="swiper swiper-property-image">
                                                <div class="swiper-wrapper">
                                                    @if($property->homeImageVideo->isNotEmpty())
                                                            @foreach($property->homeImageVideo as $media)
                                                                <div class="swiper-slide">
                                                                    <img src="{{ $media->filename ?? 'https://nooknco.tempsite.in/storage/home/images/no-image.png' }}" class="w-100" alt="Image Title Goes Here">
                                                                </div>
                                                            @endforeach
                                                        @else
                                                            <!-- Display this only if no images are available -->
                                                            <div class="swiper-slide">
                                                                <img src="https://nooknco.tempsite.in/storage/home/images/no-image.png" class="w-100" alt="No Image Available">
                                                            </div>
                                                        @endif


                                                </div>
                                                <div class="swiper-button-next"></div>
                                                <div class="swiper-button-prev"></div>
                                                <div class="swiper-pagination"></div>
                                            </div>
                                        </a>
                                        <a href="javascript:void(0)" class="card-tag"><i class="icon-beach-access"></i>{{ isset($location->location_name) ? $location->location_name : '' }}</a>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col align-self-center">
                                                <a href="javascript:void(0)" class="card-title h4 mb-0">{{ isset($property->state) ? $property->state : '' }}</a>
                                            </div>
                                            <div class="col-12">
                                                <div class="card-text">
                                                    <ul class="property-info">
                                                        <li>{{ isset($date_difference_count) ? $date_difference_count . ' ' . ($date_difference_count == 1 ? 'night' : 'nights') : '' }}</li>
                                                        <li>{{ isset($formattedDate) ? $formattedDate : '' }}</li>
                                                    </ul> 
                                                </div>
                                                <div class="card-text fw-normal">INR {{ number_format($property->per_night_price * $date_difference_count) }} total before taxes</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="swiper-pagination bottom-pagination"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif
@endforeach

{{-- Location Based Property end--}}

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const filterSwiper = new Swiper('.swiper-filter', {
            slidesPerView: "auto",
            freeMode: true,
            watchSlidesProgress: true,
        })


        let PropertySwiperElement = document.querySelectorAll('.swiper-property')

        PropertySwiperElement.forEach((item, idx) => {
            const PropertySwiper = new Swiper(item, {
                spaceBetween: 30,
                grabCursor: true,
                freeMode: true,
                pagination: {
                    el: ".swiper-property .swiper-pagination",
                    dynamicBullets: true,
                    clickable: true
                },
                breakpoints: {
                    0: {
                        slidesPerView: 1.2,
                        pagination: false
                    },
                    768: {
                        slidesPerView: 1.8,
                        pagination: false
                    },
                    992: {
                        slidesPerView: 2.4, 
                        //pagination: true,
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
        })
        
        
        let propertySwiperImageElement = document.querySelectorAll('.swiper-property-image')

        propertySwiperImageElement.forEach((item, idx) => {
            const PropertyImageSwiper = new Swiper(item, {
                slidesPerView: 1,
                allowTouchMove: false,
                pagination: {
                    el: ".swiper-property-image .swiper-pagination",
                    dynamicBullets: true,
                    //clickable: true
                },
                navigation: {
                    nextEl: $(item).find('.swiper-button-next').get(0),
                    prevEl: $(item).find('.swiper-button-prev').get(0)
                },
            })
        })
    })
</script>
@endsection