@extends('layout.main')
@section('content')

<div class="page-wrapper">
    <section class="section section-pb-40">
        <div class="container">
            <div class="section-heading">
                <div class="row">
                    <div class="col">
                        <div class="row gx-3 align-items-baseline">
                            <div class="col-12 col-lg-auto">
                                <div class="back-nav">
                                    <a href="javascript:void(0)" class="icon-link icon-link-hover back-link h2">
                                        <i class="icon-arrow-left"></i>
                                        <span class="d-lg-none">Back</span>
                                    </a>
                                </div>
                            </div>
                            <div class="col-12 col-lg">
                                <h2>{{ isset($mainQuery->title) ? $mainQuery->title : '' }}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <p>{{ isset($mainQuery->sub_title) ? $mainQuery->sub_title : '' }}
                        </p>
                    </div>
                </div>
            </div>

            
            <div class="row g-equal">

                @if(!empty($mainQuery->property))
                    @foreach($mainQuery->property as $propty)
                            <div class="col-12 col-md-6 col-lg-4 col-xxl-3">
                                <div class="card card-property">
                                    <div class="card-img-top">
                                        <a href="javascript:void(0)" class="swiper-outer">
                                            <div class="swiper swiper-property-image">
                                                <div class="swiper-wrapper">

                                                @if($propty->homeImageVideo->isNotEmpty())
                                                    @foreach($propty->homeImageVideo as $media)
                                                    
                                                        <div class="swiper-slide">
                                                            {{-- <img src="{{ isset($media->website_image) ? $media->website_image : '' }}" class="w-100" alt=""> --}}
                                                            <img src="{{ isset($media->website_image) ? asset($media->website_image) : '' }}" class="w-100" alt="">
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <div class="swiper-slide">
                                                        <img src="{{ asset('storage/home/images/no-image.png') }}" class="w-100" alt="No Image Available">
                                                    </div>
                                                @endif


                                                   


                                                </div>
                                                <div class="swiper-button-next"></div>
                                                <div class="swiper-button-prev"></div>
                                                <div class="swiper-pagination"></div>
                                            </div>
                                        </a>
                                        <a href="javascript:void(0)" class="card-tag"><i class="icon-beach-access"></i>Beach</a>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col align-self-center">
                                                <a href="javascript:void(0)" class="card-title h4 mb-0">Vile-Parle East</a>
                                            </div>
                                            <div class="col-12">
                                                <div class="card-text">
                                                    <ul class="property-info">
                                                        <li>5 nights</li>
                                                        <li>22-27 Aug</li>
                                                    </ul> 
                                                </div>
                                                <div class="card-text fw-normal">INR 27,430 total before taxes</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        
                    @endforeach
                    @endif
            </div>
            

            <div class="section-small border-bottom border-light">
                <div class="row">
                    <div class="col-12">
                        <div class="pagination-list">
                            <ul>
                                <li>
                                    <a href="javascript:void(0);">
                                        <i class="icon-chevron-left"></i>
                                    </a>
                                </li>
                                <li class="active">
                                    <a href="javascript:void(0);">1</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);">2</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);">3</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);">4</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);">
                                        <i class="icon-chevron-right"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
<script>
    document.addEventListener('DOMContentLoaded', () => {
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
