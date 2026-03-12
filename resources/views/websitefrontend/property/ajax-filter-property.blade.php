@if(!empty($properties))
                    @foreach($properties as $property)
                            <div class="col-12 col-md-6 col-lg-4 col-xxl-3">
                                <div class="card card-property">
                                    <div class="card-img-top">
                                        <a href="{{ route('property-detail', ['slug' => $property->url_key,
                                        
                                        'city_slug_name' => $city_slug_name,
                                        'city_id' => $city_id,
                                        'tot_guest' => $tot_guest,
                                        'all_total_guests' => $all_total_guests,
                                        
                                        'checkin_date' => $checkin_date, 
                                        'checkout_date' => $checkout_date, 
                                        'adultsCount' => $adultsCount, 
                                        'childrenCount' => $childrenCount, 
                                        'petsCount' => $petsCount
                                        
                                        ]) }}" class="swiper-outer">
                                            <div class="swiper swiper-property-image">
                                                <div class="swiper-wrapper">
                                                @if($property->homeImageVideo->isNotEmpty())
                                                    @foreach($property->homeImageVideo as $media)
                                                        <div class="swiper-slide">
                                                            <img loading="lazy" src="{{ isset($media->website_image) ? asset($media->website_image) : '' }}" class="w-100" alt="">
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <div class="swiper-slide">
                                                        <img loading="lazy" src="{{ asset('storage/home/images/no-image.png') }}" class="w-100" alt="No Image Available">
                                                    </div>
                                                @endif
                                                </div>
                                                <div class="swiper-button-next"></div>
                                                <div class="swiper-button-prev"></div>
                                                <div class="swiper-pagination"></div>
                                            </div>
                                        </a>
                                        <!--<a href="javascript:void(0)" class="card-tag"><i class="icon-beach-access"></i>{{ isset($property->location_name) ? $property->location_name : '' }}</a>-->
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
                    @endif
        