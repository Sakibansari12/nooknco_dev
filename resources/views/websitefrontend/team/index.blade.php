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
                            @if($tag_data->isNotEmpty())
                            @foreach($tag_data as $tag)
                            <div class="swiper-slide">
                                <div class="card card-filter">
                                    <a href="{{ route('tag-property-list', [
                                                    'tag_name' => $tag->tags_name,  
                                                ]) }}" class="card-body">
                                        <div class="card-icon">
                                            <img loading="lazy"  src="{{ isset($tag->tags_image) ? asset('storage/home/images/' . $tag->tags_image) : '' }}" alt="{{ $tag->tags_name ?? '' }}">
                                        </div>
                                        <div class="card-text">{{ isset($tag->tags_name) ? $tag->tags_name : '' }}</div>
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
                @php
                $tags_data = getTags();
                @endphp
                <div class="row">
                    <div class="col">
                        <h2>{{ $tags_data->tag_title ?? '' }}</h2>
                    </div>
                    <div class="col-auto align-self-center">
                        <a href="{{ route('see-all-property') }}" class="icon-link icon-link-hover">See All <i class="bi icon-chevron-right"></i></a>
                    </div>
                    <div class="col-12">
                        <p>{{ $tags_data->tab_sub_title ?? '' }}</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="swiper-main-outer">
                        <div class="swiper swiper-property overflow-visible">
                            <div class="swiper-wrapper">
                                @if(!empty($onTopPropertyArray))
                                @foreach($onTopPropertyArray as $property)
                                @php $priceAndAvaliability = getPriceAndAvalibility($property->ru_property_id);   @endphp
                                    <div class="swiper-slide">
                                        <!--<p>let it down</p>-->
                                        <div class="card card-property card-location">
                                                <a href="{{ route('property-detail', ['slug' => $property->url_key]) }}" class="card-img-top">
                                                <div class="swiper-outer">
                                                    <div class="swiper swiper-property-image">
                                                        <div class="swiper-wrapper">
                                                        @if($property->homeImageVideo->isNotEmpty())
                                                            @foreach($property->homeImageVideo as $media)
                                                                <div class="swiper-slide">
                                                                    <img loading="lazy"  src="{{ $media->website_image ?? asset('storage/home/images/no-image.png') }}" class="w-100" alt="Image Title Goes Here">
                                                                </div>
                                                            @endforeach
                                                        @else
                                                            <div class="swiper-slide">
                                                                <img  src="{{ asset('storage/home/images/no-image.png') }}" class="w-100" alt="No Image Available">
                                                            </div>
                                                        @endif
                                                        </div>
                                                        <div class="swiper-button-next"></div>
                                                        <div class="swiper-button-prev"></div>
                                                        <div class="swiper-pagination"></div>
                                                    </div>
                                                </div>
                                                <div class="card-tag">{{ isset($property->state) ? $property->state : '' }}</div>
                                            </a>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col align-self-center">
                                                        <a href="{{ route('property-detail', ['slug' => $property->url_key]) }}" class="card-title h4 mb-0">{{ isset($property->home_name) ? $property->home_name : '' }}</a>
                                                    </div>
                                                    <div class="col-auto">
                                                        <a href="javascript:void(0);" class="card-tag">
                                                            @php
                                                                $tag = $tag_data->where('tag_show_on_page', 0)->first();
                                                            @endphp
                                                            <img loading="lazy"  src="{{ optional($tag)->tags_image ? asset('storage/home/images/' . $tag->tags_image) : '' }}">
                                                            <span>{{ optional($tag_data->where('tag_show_on_page', 0)->last())->tags_name ?? '' }}</span></a>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="card-text">{{ isset($property->state) ? $property->state : '' }}, {{ isset($property->location) ? $property->location : '' }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer">
                                                <div class="row align-items-center">
                                                    <div class="col">
                                                        <div class="card-text mt-0">from INR {{ number_format($priceAndAvaliability['per_night_price'] ?? '' ) }} / night</div>
                                                    </div>
                                                    <div class="col-auto">
                                                        <a href="{{ route('property-detail', ['slug' => $property->url_key]) }}" class="icon-link icon-link-hover"><span>VIEW</span> <i class="bi icon-chevron-right"></i></a>
                                                    <!--{{ route('location-all-property', ['slug_location' => $property->location,]) }}-->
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

    @foreach($locations as $location)
        @if($location->properties->count() > 0)
            <section class="section section-swiper {{ $loop->index != 0 ? 'section-swiper-small' : '' }} {{ $loop->last ? 'pb-lg-4' : '' }}">
                <div class="container">
                    <div class="section-heading">
                        <div class="row">
                            <div class="col">
                                <h2>{{ isset($location->title) ? $location->title : '' }}</h2>
                            </div>
                            <div class="col-auto align-self-center">
                                <a href="{{ route('location-all-property', ['slug_location' => $location->slug_name]) }}" class="icon-link icon-link-hover">See All <i class="bi icon-chevron-right"></i></a>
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
                                        @php $priceAndAvaliability = getPriceAndAvalibility($property->ru_property_id);   @endphp

                            
                                        <div class="swiper-slide">
                                            <div class="card card-property">
                                                <div class="card-img-top">
                                                    <a href="{{ route('property-detail', [
                                                            'slug' => $property->url_key, 
                                                        ]) }}" class="swiper-outer">
                                                        <div class="swiper swiper-property-image">
                                                            <div class="swiper-wrapper">
                                                                @if($property->homeImageVideo->isNotEmpty())
                                                                        @foreach($property->homeImageVideo as $media)
                                                                            <div class="swiper-slide">
                                                                                <img loading="lazy"  src="{{ $media->website_image ?? asset('storage/home/images/no-image.png') }}" class="w-100" alt="Image Title Goes Here">
                                                                            </div>
                                                                        @endforeach
                                                                    @else
                                                                        <!-- Display this only if no images are available -->
                                                                        <div class="swiper-slide">
                                                                            <img loading="lazy"  src="{{ asset('storage/home/images/no-image.png') }}" class="w-100" alt="No Image Available">
                                                                        </div>
                                                                    @endif
                                                            </div>
                                                            <div class="swiper-button-next"></div>
                                                            <div class="swiper-button-prev"></div>
                                                            <div class="swiper-pagination"></div>
                                                        </div>
                                                    </a>
                                                    <!--<a href="javascript:void(0)" class="card-tag"><i class="icon-beach-access"></i>{{ isset($location->location_name) ? $location->location_name : '' }}</a>-->
                                                    <a href="javascript:void(0)" class="card-tag">
                                                        @php
                                                            $firstTag = $property->tags->first();
                                                        @endphp
                                                    
                                                        <img  src="{{ isset($firstTag->tags_image) ? asset('storage/home/images/' . $firstTag->tags_image) : '' }}" alt="">
                                                        {{ $firstTag->tags_name ?? '' }}
                                                    </a>
                                                </div>
                                             
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col align-self-center">
                                                            <a href="{{ route('property-detail', ['slug' => $property->url_key]) }}" class="card-title h4 mb-0">{{ isset($property->home_name) ? $property->home_name : '' }}</a>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="card-text">
                                                                <ul class="property-info">
                                                                    <li>1 night</li>
                                                                    <li>
                                                                        @if(isset($priceAndAvaliability['next_available_date_from'], $priceAndAvaliability['next_available_date_to']))
                                                                            {{ \Carbon\Carbon::parse($priceAndAvaliability['next_available_date_from'])->format('d') . '-' . 
                                                                            \Carbon\Carbon::parse($priceAndAvaliability['next_available_date_to'])->format('d M') }}
                                                                        @endif
                                                                    </li>
                                                                </ul> 
                                                            </div>
                                                            <div class="card-text fw-normal">INR {{ number_format($priceAndAvaliability['per_night_price']) }} total before taxes</div>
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