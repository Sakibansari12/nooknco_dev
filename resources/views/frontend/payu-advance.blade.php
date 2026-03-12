
@extends('components.layouts.app')

@section('content')
<style>
    .booking-information .booking-amount .input-group .btn.btn-danger{
        background-color: #dc3545 !important
    }
    .booking-details{
        color: #726659;
    }
    .booking-details > h3{
        color: #000;
        margin-bottom: 2rem;
    }

    .bd-box > *{
       display: block;
    }
    @media(min-width: 992px){
        .booking-details .row > div +  div{
            border-left: 1px dashed #ccc;
        }
    }
</style>
<section class="section section-top section-booking pb-5">
    <div class="container" style="max-width: 900px;">
        <div class="booking-details">
            <h3>Checkout Advance Payment</h3>
            <div class="booking-information p-0 mb-5 rounded-4">
                <div class="row align-items-center">
                    <div class="col-12 col-md-4">
                        <a href="{{ route('index') }}" class="swiper m-0 card-slider rounded-3">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <span>
                                        @if($homeDetail->images)
                                            <img class="g-img" src="{{ asset($homeDetail->images->first()->filename) }}" width="230" height="" alt="Casa Y’na – A Perfect Luxury Retreat" border="0" style="width: 100%; max-width: 230px; background: #dddddd; font-family: Arial, sans-serif; font-size: 14px; line-height: 15px; color: #000000;">
                                        @else
                                            <img class="g-img" src="{{ asset('assets/images/noimage-property.jpg') }}" width="230" height="" alt="Casa Y’na – A Perfect Luxury Retreat" border="0" style="width: 100%; max-width: 230px; background: #dddddd; font-family: Arial, sans-serif; font-size: 14px; line-height: 15px; color: #000000;">
                                        @endif
                                    </span>
                                </div>
                                </div>
                            <div class="cs-next"><i class="bi bi-chevron-right"></i></div>
                            <div class="cs-prev"><i class="bi bi-chevron-left"></i></div>
                            <div class="swiper-pagination"></div>
                        </a>
                    </div>
                    <div class="col-12 col-lg border-0">
                        <div class="booking-info-text p-3 p-lg-0">
                            <div class="property-name mb-3">
                                <h3 class="h1 fw-bold mb-2">{{$homeDetail->home_name}}</h3>
                                <p>{{$homeDetail->location}}, {{$homeDetail->state}}</p>
                            </div>
                            <ul class="list-unstyled small mb-0">
                                <li class="mb-3">
                                    <div class="row gy-3 gx-5">
                                        <div class="col-6 col-md-auto">
                                            Paybale Amount: <strong>INR {{$data['amount']}}</strong>
                                        </div>

                                        <form action='{{ $payuUrl }}' method='post'>
                                            @csrf
                                            <input type="hidden" name="key" value="{{ $data['key'] }}" />
                                            <input type="hidden" name="txnid" value="{{ $data['txnid'] }}" />
                                            <input type="hidden" name="productinfo" value="{{ $data['productinfo'] }}" />
                                            <input type="hidden" name="amount" value="{{ $data['amount'] }}" />
                                            <input type="hidden" name="email" value="{{ $data['email'] }}" />
                                            <input type="hidden" name="firstname" value="{{ $data['firstname'] }}" />
                                            <input type="hidden" name="lastname" value="" />
                                            <input type="hidden" name="surl" value="{{ route('payu.advanced.success') }}" />
                                            <input type="hidden" name="furl" value="{{ route('payu.advanced.failure') }}" />
                                            <input type="hidden" name="phone" value="{{ $data['phone'] }}" />
                                            <input type="hidden" name="hash" value="{{ $data['hash'] }}" />
                                            <button class="btn btn-primary rounded-pill fw-bold w-100 booking_form_submit_btn" type="submit">Continue With Payu</button>
                                        </form>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
