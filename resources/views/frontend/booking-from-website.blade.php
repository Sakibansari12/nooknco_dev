

@extends('components.layouts.app')



@section('content')

<style>

    .booking-information .booking-amount .input-group .btn.btn-danger{

        background-color: #dc3545 !important

    }

</style>

<section class="section section-top section-booking">

    <div class="container">

        <form action="#" method="post" id="booking_form">

            @csrf

            <div class="row g-5">

                <div class="col-12 col-lg-7">

                     <div class="form-wrapper pt-lg-4">

                        <h2>Guest Information</h2>

                        <div class="row g-3">

                            <div class="col-12 col-lg-6">

                                <div class="form-group">

                                    <label>First Name <sup>*</sup></label>

                                    <input type="text" class="form-control @error('first_name') border-danger  @enderror" name="first_name" id="first_name"  value="{{ old('first_name') }}">

                                </div>

                            </div>

                            <div class="col-12 col-lg-6">

                                <div class="form-group">

                                    <label>Last Name <sup>*</sup></label>

                                    <input type="text" class="form-control @error('last_name') border-danger  @enderror" name="last_name" id="last_name" value="{{ old('last_name') }}">

                                </div>

                            </div>

                            <div class="col-12 col-lg-6">

                                <div class="form-group">

                                    <label>Phone Number <sup>*</sup></label>

                                    <input type="text" class="form-control @error('phone_number') border-danger  @enderror" name="phone_number" id="phone_number" value="{{ old('phone_number') }}">

                                </div>

                            </div>

                            <div class="col-12 col-lg-6">

                                <div class="form-group">

                                    <label>Email Address <sup>*</sup></label>

                                    <input type="text" class="form-control @error('email') border-danger  @enderror" name="email" id="email" value="{{ old('email') }}">

                                </div>

                            </div>

                            <div class="col-12 col-lg-6">

                                <div class="form-group">

                                    <label>State <sup>*</sup></label>

                                    <input type="text" class="form-control @error('state') border-danger  @enderror" name="state" id="state" value="{{ old('state') }}">

                                </div>

                            </div>

                            <div class="col-12 col-lg-6">

                                <div class="form-group">

                                    <label>City <sup>*</sup></label>

                                    <input type="text" class="form-control @error('city') border-danger  @enderror" name="city" id="city" value="{{ old('city') }}">

                                </div>

                            </div>

                            <div class="col-12">

                                <div class="form-group">

                                    <label>Address</label>

                                    <input type="text" class="form-control" name="addresss" id="addresss" value="{{ old('addresss') }}">

                                </div>

                            </div>

                            <div class="col-12">

                                <div class="form-group">

                                    <div class="form-check">

                                        <input class="form-check-input company_info_check" type="checkbox" value="checked" id="company_info" name="company_info" @if(old('company_info')) checked="checked"  @endif>

                                        <label class="form-check-label" for="company_info">

                                            Check this if you wish to enter company info

                                        </label>

                                    </div>

                                </div>

                            </div>

                        </div>

                     </div>



                     <div class="form-wrapper pt-5 mt-5 border-top border-top-1 border-secondary-light d-none company_info">

                        <h2>Company Information</h2>

                        <div class="row g-3">

                            <div class="col-12 col-lg-6">

                                <div class="form-group">

                                    <label>Company Name <sup>*</sup></label>

                                    <input type="text" class="form-control @error('company_name') border-danger  @enderror" name="company_name" id="company_name" value="{{ old('company_name') }}">

                                </div>

                            </div>

                            <div class="col-12 col-lg-6">

                                <div class="form-group">

                                    <label>GST No. <sup>*</sup></label>

                                    <input type="text" class="form-control @error('gst_no') border-danger  @enderror" name="gst_no" id="gst_no" value="{{ old('gst_no') }}">

                                </div>

                            </div>

                            <div class="col-12 col-lg-6">

                                <div class="form-group">

                                    <label>State <sup>*</sup></label>

                                    <input type="text" class="form-control @error('company_state') border-danger  @enderror" name="company_state" id="company_state" value="{{ old('company_state') }}">

                                </div>

                            </div>

                            <div class="col-12 col-lg-6">

                                <div class="form-group">

                                    <label>City <sup>*</sup></label>

                                    <input type="text" class="form-control @error('company_city') border-danger  @enderror" name="company_city" id="company_city" value="{{ old('company_city') }}">

                                </div>

                            </div>

                            <div class="col-12">

                                <div class="form-group">

                                    <label>Address</label>

                                    <input type="text" class="form-control" name="company_address" id="company_address" value="{{ old('company_address') }}">

                                </div>

                            </div>

                        </div>

                     </div>

                     <div class="form-wrapper pt-5">

                        <div class="row g-3">

                            <div class="col-12">

                                <div class="form-group">

                                    <div class="form-check">

                                        <input class="form-check-input @error('consent') border-danger  @enderror" type="checkbox" value="consent" id="consent" name="consent" id="consent" >

                                        <label class="form-check-label" for="consent">

                                            I certify that the information provided above is correct and this can be considered as my signature.

                                        </label>

                                    </div>

                                </div>

                            </div>

                            <div class="col-12">

                                <div class="form-group">

                                    <div class="form-check">

                                        <input class="form-check-input @error('check_terms') border-danger  @enderror" type="checkbox" value="check_terms" id="check_terms"  name="check_terms" id="check_terms">

                                        <label class="form-check-label" for="check_terms">

                                            I accept all the <a href="{{ route('terms.and.conditions') }}" target="blank">terms and conditions</a>.

                                        </label>

                                    </div>

                                </div>

                            </div>

                            <div class="col-12">

                                <div class="form-group">

                                    <div class="form-check">

                                        <input class="form-check-input" type="checkbox" value="form-check-input" id="check_home_rules"  name="check_home_rules" id="check_home_rules">

                                        <label  for="check_home_rules" class="form-check-label">

                                            I accept the home rules.

                                        </label>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-12 col-lg-5">

                    <div class="booking-information py-4 rounded-5">

                        <h3>Booking Information</h3>

                        <input type="hidden" name="propertyId" id="propertyId" value="{{ $property->id }}">

                        <div class="swiper card-slider rounded-5">

                            <div class="swiper-wrapper">

                                @foreach($property->imagesVideos->where('type', 'image') as $imagesKey=>$images)

                                    <div class="swiper-slide">

                                        <span><img class="w-100" src="{{ asset($images->filename) }}"  loading="lazy" alt=""></span>

                                    </div>

                                @endforeach

                            </div>

                            <div class="cs-next"><i class="bi bi-chevron-right"></i></div>

                            <div class="cs-prev"><i class="bi bi-chevron-left"></i></div>

                            <div class="swiper-pagination"></div>

                        </div>

                        <div class="booking-info-text">

                            <div class="property-name mb-3">

                                <h3 class="h1 fw-bold mb-2">{{ $property->home_name }}</h3>

                                <p>{{ $property->home_type }}, {{ $property->state }}</p>

                            </div>

                            <ul class="list-unstyled small">

                                 <li class="mb-3">

                                    <div class="row gx-5">

                                        <div class="col-6">

                                            Arrival<br> <strong>{{ date('d M Y', strtotime($requestParameters['check_in_date'])) }}</strong>

                                        </div>

                                        <div class="col-6 border-start">

                                            Departure<br><strong>{{ date('d M Y', strtotime($requestParameters['check_out_date'])) }}</strong>

                                        </div>

                                    </div>

                                 </li> 

                                 <li>

                                    <strong>No. of Nights</strong> - {{ $requestParameters['total_night'] }} @if($requestParameters['total_night'] >1)nights @else night @endif                                         

                                 </li>

                                 <li>

                                 <strong>No. of Guests</strong> - {{ $requestParameters['age_18_plus'] }} @if($requestParameters['age_18_plus'] >1){{'adults'}}@if($requestParameters['age_6_17'] >0),@endif @else{{'adult'}}@if($requestParameters['age_6_17'] >0),@endif @endif @if($requestParameters['age_6_17'] >0){{ $requestParameters['age_6_17'] }} @if($requestParameters['age_6_17'] >1)children @else child @endif @endif

                                 </li>

                            </ul>

                            <input type="hidden" name="check_in_date" id="checkin_date" value="{{ $requestParameters['check_in_date'] }}">

                            <input type="hidden" name="check_out_date" id="check_out_date" value="{{ $requestParameters['check_out_date'] }}">

                            <input type="hidden" name="total_night" id="total_night" value="{{ $requestParameters['total_night'] }}">

                            <input type="hidden" name="age_18_plus" id="age_18_plus" value="{{ $requestParameters['age_18_plus'] }}">

                            <input type="hidden" name="age_6_17" id="age_6_17" value="{{ $requestParameters['age_6_17'] }}">

                            <input type="hidden" name="total_price" id="total_price" value="{{ $requestParameters['total_price'] }}">

                            <input type="hidden" name="property_id" id="property_id" value="{{ $property->id }}">

                        </div>

                        

                        <div class="booking-amount">

                            <table class="table table-borderless">

                                <tr>

                                    <td>

                                        INR {{ number_format($bookingInfo['base_price_per_night']) }}  x {{ $requestParameters['total_night'] }} nights</td>

                                        <td class="fw-bold" align="right">INR {{ number_format($bookingInfo['base_price'] ) }}

                                    </td>

                                </tr>

                                @if($bookingInfo['extra_guest_charge'] !=0)

                                    <tr>

                                        <td>Extra Guest Charge</td>

                                        <td class="fw-bold" align="right">INR {{ number_format($bookingInfo['extra_guest_charge'] ) }}</td>

                                    </tr>

                                    {{-- <tr>

                                        <td><b>Sub Total</b></td>

                                        <td class="fw-bold" align="right">INR {{ number_format($bookingInfo['extra_guest_charge'] + $bookingInfo['base_price'] ) }}</td>

                                    </tr> --}}

                                @endif

                                @if($bookingInfo['total_additional_charges'] !=0)

                                    <tr>

                                        <td><strong>Add-ons</strong></td>

                                    </tr>

                                    @foreach($property->additionalCharge as $akey=>$avalue)

                                        <tr>

                                            <td>{{ $avalue->name }}</td>

                                            <td class="fw-bold" align="right">INR {{ number_format($avalue->price*$requestParameters['total_night'] ) }}</td>

                                        </tr>

                                    @endforeach

                                    {{-- <tr>

                                        <td><b>Sub Total</b></td>

                                        <td class="fw-bold" align="right">INR {{ number_format($bookingInfo['total_additional_charges'] ) }}</td>

                                    </tr> --}}

                                @endif

                                <tr>

                                    <td><b>Total Taxable Amount</b></td>

                                    <td class="fw-bold" align="right">INR {{ number_format($bookingInfo['taxable_amount'] ) }}</td>

                                </tr>

                                <tr>

                                    <td>Tax</td>

                                    <td class="fw-bold" align="right">{{ $bookingInfo['tax'] }}%</td>

                                </tr>

                                <tr>

                                    <td>Tax Amount</td>

                                    <td class="fw-bold" align="right">INR {{ $bookingInfo['tax_amount'] }}</td>

                                </tr>

                                <tr>

                                    <td colspan="2">
                                        <div class="input-group">
                                            <input type="text" class="form-control text-uppercase" placeholder="Coupon code" name="coupon_code" id="coupon_code">
                                            <button class="btn btn-secondary apply_coupon" type="button">Apply</button>

                                        </div>
                                        <small class="coupon_error"></small>
                                    </td>
                                </tr>

                                <tr class="d-none discount">

                                    <td>Discount</td>

                                    <td align="right">INR <span class="discount_amount_span">{{ number_format($bookingInfo['total_price']) }}</span></td>

                                </tr>

                                <tr class="fw-bold">

                                    <input type="hidden" name="discount" id="discount"/>

                                    <input type="hidden" name="discount_amount" id="discount_amount"/>

                                    <input type="hidden" name="total_payable_amount" id="total_payable_amount" value="{{ number_format($bookingInfo['total_price']) }}" />

                                    <input type="hidden" name="total_payable_amount" id="total_payable_amount" value="{{ number_format($bookingInfo['total_price']) }}" />

                                    <td>Total</td>

                                    <td align="right">INR <span class="total_payable_amount_span">{{ number_format($bookingInfo['total_price']) }}</span></td>

                                </tr>

                            </table>

                        </div>

                        <button class="btn btn-primary rounded-pill fw-bold w-100 booking_form_submit_btn">PAY NOW</button>

                    </div>

                </div>

            </div>

        </form>

    </div>

</section>



<div id="home-rules-popup" class="popup" style="display: none;">

    <div class="container-fluid">

        <div class="title mb-4">

            <h3>HOME RULES</h3>

        </div>

        <div class="content lh-lg">

            {!! $property->house_rules !!}

        </div>

        <div class="text-center pt-4"><button onclick="Fancybox.close()" class="btn btn-primary">Accept</button></div>

    </div>

</div>



<script>

    let totAmount = 0;

    let bookingInfo = @json($bookingInfo);

    document.addEventListener("DOMContentLoaded", function(){

        $(document).on("change",".company_info_check", function(){

            console.log('hi')

            if($(this).prop('checked')){

                $(".company_info").removeClass('d-none')

            }

            else{

                $(".company_info").addClass('d-none')

            }

        }) 

        $(document).on("change","#check_home_rules", function(){
            if($(this).prop('checked')){
                Fancybox.show([{ src: "#home-rules-popup", type: "inline" }],{
                    closeButton: false,
                    dragToClose: false,
                    backdropClick: false,
                    keyboard:{
                        Escape: "",
                    }
                });
            }
        }) 

        $(document).on('click', '.apply_coupon', function (e) {
            e.preventDefault();
            $('.coupon_error').text('');
            $('.coupon_error').removeClass('text-danger');
            if($('#coupon_code').val() !=''){
                if($(this).text() == 'Apply'){
                    $.ajax({
                        url: "booking/apply/coupon/code",
                        type: 'POST',
                        headers: {'X-CSRF-TOKEN': $("input[name=_token]").val()},
                        data: {
                            coupon_code: $('#coupon_code').val(),
                            checkin_date:$('#checkin_date').val(),
                            checkout_date:$('#check_out_date').val(),
                            propertyId:$('#propertyId').val()
                        },

                        success: function(res) {
                            totAmount = $('#total_payable_amount').val();
                            let total_payable_amount = $('#total_payable_amount').val();
                            total_payable_amount = parseInt(total_payable_amount.split(',').join(''));
                            if(res.status){
                                let discountAmount = '';
                                if(res.discount_type =='percentage'){
                                    discountAmount = Math.round(total_payable_amount*(res.discount/100));
                                }
                                else{
                                    discountAmount = res.discount;
                                }
                                payable_amount = total_payable_amount - discountAmount;
                                $('.discount').removeClass('d-none');
                                $('#total_payable_amount').val(payable_amount);
                                $('#discount_amount').val(discountAmount);
                                $('.total_payable_amount_span').text(payable_amount);
                                $('.discount_amount_span').text(discountAmount);
                                $('.apply_coupon').text('Remove').removeClass('btn-secondary').addClass('btn-danger')
                                $('.coupon_error').text('Coupon Applied Successfully').removeClass('text-danger').addClass('text-success');
                            }
                            else{
                                $('.coupon_error').text(res.message).addClass('text-danger');
                            } 
                        },
                        error: function(res) {
                            $('.coupon_error').text(res.message).addClass('text-danger');
                        }
                    });
                }
                else{
                    $('#discount_amount').val('');
                    $('#total_payable_amount').val(totAmount);
                    $('.total_payable_amount_span').text(totAmount);
                    $('.discount_amount_span').text('');
                    $('.discount').addClass('d-none');
                    $('#coupon_code').val('')
                    $('.apply_coupon').text('Apply').removeClass('btn-danger').addClass('btn-secondary')
                }    
            }
            else{
                $('.coupon_error').text('Enter Coupon Code').addClass('text-danger');
            }    
        });



        $('#booking_form').on('submit', function(e) {

            e.preventDefault();

            let form = $(this);

            let formData = $(this).serializeArray();

            formData.push({ name: 'bookingInfo', value: JSON.stringify(bookingInfo) });

            let serializedData = $.param(formData);

            $.ajax({
                url: "customer/property/book/form/post",
                type: 'POST',
                headers: {'X-CSRF-TOKEN': $("input[name=_token]").val()},

                data:serializedData,

                success: function(res) {

                    if(res.status){

                        window.location.href ='/payu'

                    } 

                },

                error: function(res) {

                    $('#booking_form .form-control').removeClass('border-danger');

                    $('#booking_form .form-check-input').removeClass('border-danger');

                    let errors = JSON.parse(JSON.stringify(res.responseJSON.errors));

                    Object.entries(errors).forEach(error=>{

                        $('#'+error[0]).addClass('border-danger');

                    })

                }

            });

        })

    })

</script>

@endsection

