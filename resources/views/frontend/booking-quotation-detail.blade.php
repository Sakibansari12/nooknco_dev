@extends('components.layouts.app')
@section('content')
<style>
.strike{
    position: relative;
    display: inline-block;
}
.strike:after{position: absolute; content:''; width: 100%; height: 1px; background: #ff0000; top: 50%; left: 0px;}
</style>    
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <section class="section header-pad-top section-properties-filter bg-secondary-light3 pb-0 px-xl-3">
        <div class="container py-3 mw-xl-100 animFade">
            <div class="row gy-3">
                <div class="col-12 col-xl">
                    <div class="booking-form-wrapper booking-form-small">
                        <div class="booking-form">
                            <form action="{{ route('booking') }}" method="POST">
                                @csrf
                                <div class="row ff-row g-0">
                                    <div class="col-12 col-xl">
                                        <div class="dropdown dropdown-select">
                                            <input type="text" name="destination" class="d-none select-input">
                                            <button class="btn destination-btn btn-control" type="button"  data-bs-toggle="dropdown" aria-expanded="false" data-bs-offset="0,5"  data-bs-display="static">
                                                <span class="data-text">{{ $quotationDetail->location->location_name }}</span>
                                                <i class="icon-location"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-12 col-xl-auto calendar-column dropdown">
                                        <div class="row g-0">
                                            <div class="col-6 col-xl">
                                                <button class="btn btn-start-date btn-control toggle-date" type="button">
                                                    <span>{{  date('jS M', strtotime($quotationDetail->checkin_date))  }} </span>
                                                    <i class="icon-calendar-start"></i>
                                                </button>
                                            </div>
                                            <div class="col-6 col-xl">
                                                <button class="btn btn-end-date btn-control toggle-date" type="button">
                                                    <span>{{  date('jS M', strtotime($quotationDetail->checkout_date))  }}</span>
                                                    <i class="icon-calendar-end"></i>
                                                </button>
                                            </div>
                                        </div> 
                                        <button class="w-100 d-none calendar-btn" data-bs-toggle="dropdown" aria-expanded="false" data-bs-offset="0,5" data-bs-auto-close="outside" data-bs-reference="parent" type="button" data-bs-display="static"></button>
                                        <div class="dropdown-menu p-0">
                                            <input id="input-calendar"  type="text" class="d-none">
                                        </div>
                                    </div>
                                    <!-- Hidden input fields for arrival and departure dates -->
                                    <div class="col-12 col-xl">
                                        <div class="dropdown dropdown-guests">
                                            <button class="btn guests-btn btn-control" type="button" data-bs-toggle="dropdown" aria-expanded="false" data-bs-offset="0,5" data-bs-auto-close="outside" data-bs-display="static" type="button">
                                                <span>@php if($quotationDetail->guest_included_count >1) echo $quotationDetail->guest_included_count.' Guests'; else echo $quotationDetail->guest_included_count.' Guest';   @endphp</span>
                                                <i class="icon-guests"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-12 col-xl-auto d-none d-xl-block">
                                        <div class="btn-call-wrap">
                                            <a style="font-style: normal;" class="btn border-0 btn-control" href="tel:+91 98100 74777"><i class="icon-phone-call"></i> +91 98100 74777</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section-properties-listing py-5 pt-3 pt-lg-5">
        <div class="container">
            <div class="properties-listing">
                @foreach ($quotationDetail->bookingProperties as $property )
                    <div class="property-item animFade">
                        <div class="row gy-3">
                            <div class="col-12 col-lg-6">
                                <div class="swiper card-slider">
                                    <div class="swiper-wrapper">
                                        @foreach ($property->images as $media)
                                            <div class="swiper-slide">
                                                <img class="w-100" src="{{ $media->filename }}" alt="" loading="lazy">
                                            </div>
                                        @endforeach
                                    </div>
                                    @if ($property->images->count() > 1)
                                        <div class="cs-next"><i class="bi bi-chevron-right"></i></div>
                                        <div class="cs-prev"><i class="bi bi-chevron-left"></i></div>
                                    @endif
                                    <div class="swiper-pagination"></div>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <h2>{{$property['home_name']}}</h2>
                                <div class="pr-location mb-3">{{$property['home_type']}}, {{$property['state']}}</div>
                                <p>{{$property['short_description']}}</p>
                                <ul class="key-features nav">
                                    <li><span><img src="{{ asset('assets/images/occupancy.svg') }}" alt="8 Guests"></span><span>{{$property['maximum_number_of_guests']}} <br>Guests</span></li>
                                    <li><span><img src="{{ asset('assets/images/bedrooms.svg') }}" alt="3 Bedrooms"></span><span>{{$property['no_of_bedrooms']}} <br>Bedrooms</span></li>
                                    <li><span><img src="{{ asset('assets/images/bathrooms.svg') }}" alt="3 Bathrooms"></span><span>{{$property['no_of_bathrooms']}} <br>Bathrooms</span></li>
                                    <li><span><img src="{{ asset('assets/images/staff.svg') }}" alt="2 Staff"></span><span>{{$property['no_of_staff']}} <br>Staff</span></li>
                                    @if($property->is_pet_friendly)
                                       <li><span><img src="{{ asset('assets/images/pet.svg') }}" alt="Pet Friendly"></span><span>Pet <br>Friendly</span></li>
                                    @else
                                    @endif
                                </ul>
                                <div class="pr-price mb-4"><small>
                                    @if(round($property->discounted_per_night_price) < round($property->current_per_night_price))
                                    <span class="strike">INR {{ number_format($property->current_per_night_price) }} /night</span></small> 
                                    @endif
                                    <span class="text-primary">INR {{ number_format($property->discounted_per_night_price) }} /night</span> + taxes <span class="p-room">(approx. INR {{number_format($property->discounted_per_night_price/$property->no_of_bedrooms)  }}/room)</span>
                                </div>   
                                <div class="row g-3">
                                    <div class="col-auto">
                                        <a href="{{ route('booking.quotation.property.detail', ['id' =>base64_encode ($property->booking_req_property_id)]) }}" class="btn btn-secondary">VIEW DETAIL</a>
                                    </div>
                                    <div class="col-auto">
                                        <a href="{{ route('booking.quotation.property.detail', ['id' =>base64_encode ($property->booking_req_property_id)]) }}" class="btn btn-primary">Book Now</a>
                                    </div>
                                    <div class="col-auto">
                                        <a href="{{ route('faqs') }}" class="btn btn-secondary">FAQ's</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @if(!$quotationDetail->bookingProperties)
                <div class="load-more-wrap pt-5 d-flex justify-content-center">
                    <button class="btn btn-link fw-bold" disabled>
                        {{-- <i class="bi bi-arrow-down"></i> --}}
                        No Property found
                    </button>
                </div>
            @endif
        </div>
    </section>
</section>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var cardSwiper = new Swiper('.card-slider', {
            // Optional parameters
            loop: true,
            navigation: {
                nextEl: '.cs-next',
                prevEl: '.cs-prev',
            },
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        
    });
</script>


@endsection



