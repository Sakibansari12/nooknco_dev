@extends('layout.main')

@section('content')

    <section class="section section-filters propertiesPage" id="scroll-fixed">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="innerFilterWrap">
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
                                                        <img loading="lazy" src="{{ isset($tag->tags_image) ? asset('storage/home/images/' . $tag->tags_image) : '' }}" alt="{{ $tag->tags_name ?? '' }}">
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
        </div>
    </section>

<div class="page-wrapper">

    <section class="section section-pb-40">
        @if($properties->count() >0)

            <div class="container">

                <div class="section-heading">
            @php
               $tags_data = getTags();
            @endphp
                    <div class="row">

                        <div class="col">

                            <div class="row gx-3 align-items-baseline">

                                <div class="col-12 col-lg-auto">

                                    <div class="back-nav">

                                        <a href="/" class="icon-link icon-link-hover back-link h2">

                                            <i class="icon-arrow-left"></i>

                                            <span class="d-lg-none">Back</span>

                                        </a>

                                    </div>

                                </div>

                                <div class="col-12 col-lg" data-pin-disabled>

                                    <h2>{{ $getTag->tag_title ?? '' }}</h2>

                                </div>

                            </div>

                        </div>

                        <div class="col-12" data-pin-disabled>

                            <p>{{ $getTag->tab_sub_title ?? '' }}</p>

                        </div>

                    </div>

                </div>



                

                <div class="row g-equal">

            

                    @if(!empty($properties) && $properties->count() >0)

                        @foreach($properties as $property)

                                <div class="col-12 col-md-6 col-lg-4 col-xxl-3">

                                    <div class="card card-property">

                                        <div class="card-img-top">

                                            <a href="{{ route('property-detail', ['slug' => $property->url_key]) }}" class="swiper-outer">

                                                <div class="swiper swiper-property-image">

                                                    <div class="swiper-wrapper">

                                                    @if($property->homeImageVideo->isNotEmpty())

                                                        @foreach($property->homeImageVideo as $media)

                                                            <div class="swiper-slide">

                                                                <img src="{{ isset($media->website_image) ? asset($media->website_image) : '' }}" class="w-100" alt="">

                                                            </div>

                                                        @endforeach

                                                    @else

                                                        <div class="swiper-slide">

                                                            <img src="https://nooknco.com/storage/home/images/no-image.png" class="w-100" alt="No Image Available">

                                                        </div>

                                                    @endif

                                                    </div>

                                                    <div class="swiper-button-next"></div>

                                                    <div class="swiper-button-prev"></div>

                                                    <div class="swiper-pagination"></div>

                                                </div>

                                            </a>
                                             <div class="card-tag">{{ isset($property->location) ? $property->location : '' }}</div>
                                            <!--<a href="javascript:void(0)" class="card-tag"><i class="icon-beach-access"></i>{{ isset($property->location) ? $property->location : '' }}</a>-->

                                        </div>

                                        <div class="card-body">

                                            <div class="row">

                                                <div class="col align-self-center">

                                                    <a href="{{ route('property-detail', ['slug' => $property->url_key]) }}" class="card-title h4 mb-0">{{ isset($property->home_name) ? $property->home_name : '' }}</a>

                                                </div>

                                                <div class="col-12">

                                                    <div class="card-text">

                                                        <ul class="property-info">

                                                            <li>{{ isset($property->noOfNights) ? $property->noOfNights . ' ' . ($property->noOfNights == 1 ? 'night' : 'nights') : '' }}</li>

                                                            <li>{{ isset($property->checkInDate, $property->checkOutDate) ? \Carbon\Carbon::parse($property->checkInDate)->format('d') . '-' . \Carbon\Carbon::parse($property->checkOutDate)->format('d M') : '' }}</li>

                                                        </ul> 

                                                    </div>

                                                    <div class="card-text fw-normal">INR {{ number_format($property->per_night_price * $property->noOfNights) }} total before taxes</div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            

                        @endforeach
                        @else 

                            <div class="col-12 col-md-6 col-lg-4 col-xxl-3">
                                <div class="card card-property">
                                    <div class="card-img-top">
                                        No Property Found!
                                    </div>
                                </div>
                            </div>            

                        @endif

                </div>

                


                @if($properties->lastPage() > 1)
                   <div class="section-small border-bottom border-light">

                    <div class="row">

                        <div class="col-12">

                            <div class="pagination-list">

                                <ul>

                                    <!-- Previous page link -->

                                    <!--<li>-->

                                    <!--    <a href="{{ $properties->previousPageUrl() }}">-->

                                    <!--        <i class="icon-chevron-left"></i>-->

                                    <!--    </a>-->

                                    <!--</li>-->

                                    <!-- Page numbers -->

                                    <!--@foreach($properties->getUrlRange(1, $properties->lastPage()) as $page => $url)-->

                                    <!--    <li class="{{ $page == $properties->currentPage() ? 'active' : '' }}">-->

                                    <!--        <a href="{{ $url }}">{{ $page }}</a>-->

                                    <!--    </li>-->

                                    <!--@endforeach-->

                                    <!-- Next page link -->

                                    <!--<li>-->

                                    <!--    <a href="{{ $properties->nextPageUrl() }}">-->

                                    <!--        <i class="icon-chevron-right"></i>-->

                                    <!--    </a>-->

                                    <!--</li>-->
                                @if($properties->lastPage() > 1)
                                <li>
                                    <a href="{{ $properties->previousPageUrl() }}">
                                        <i class="icon-chevron-left"></i>
                                    </a>
                                </li>
                                <!-- Page numbers -->
                                @foreach($properties->getUrlRange(1, $properties->lastPage()) as $page => $url)
                                    <li class="{{ $page == $properties->currentPage() ? 'active' : '' }}">
                                        <a href="{{ $url }}">{{ $page }}</a>
                                    </li>
                                @endforeach
                                <!-- Next page link -->
                                <li>
                                    <a href="{{ $properties->nextPageUrl() }}">
                                        <i class="icon-chevron-right"></i>
                                    </a>
                                </li>
                                @endif
                                
                                </ul>

                            </div>

                        </div>

                    </div>

                </div>
                @endif

            </div>

        @else 
            <div class="container">
                <div class="section-heading">
                    <div class="text-center">
                        No Property Found!
                    </div>
                </div>

            </div>
        @endif

    </section>

</div>

<script>

    document.addEventListener('DOMContentLoaded', () => {
        
        const filterSwiper = new Swiper('.swiper-filter', {
            slidesPerView: "auto",
            freeMode: true,
            watchSlidesProgress: true,
        })

        let propertySwiperImageElement = document.querySelectorAll('.swiper-property-image')



        propertySwiperImageElement.forEach((item, idx) => {

            const PropertyImageSwiper = new Swiper(item, {

                slidesPerView: 1,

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