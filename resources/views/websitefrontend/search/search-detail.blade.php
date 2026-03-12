<div class="main-search-outer detail-page-search ms-0">

    <div class="main-search">

        <div class="row g-0 align-items-center">

            <div class="col-8 field-col d-flex position-relative">

                @php 

                    $city_name = isset(request()->cityName)?request()->cityName:''; 

                    $checkin = isset(request()->checkin)?request()->checkin:'' ;

                    $checkout = isset(request()->checkout)?request()->checkout:'' ;

                    $guests = isset(request()->guests)?request()->guests:'' ;

                    

                    $adults_count = isset(request()->adults_count)?request()->adults_count:'' ;

                    $children_count = isset(request()->children_count)?request()->children_count:'' ;

                    $pets_count = isset(request()->pets_count)?request()->pets_count:'' ;

                @endphp   

                <button class="btn text-start btn-checkin search-field">

                    <strong>Check in</strong>

                    <div class="search-field-value js-checkin-text"> {{ $checkin ?? 'Add dates' }}</div>

                    <span class="clear-dates">&times;</span>

                </button>

                <button class="btn text-start btn-checkout search-field">

                    <strong>Check out</strong>

                    <div class="search-field-value js-checkout-text">{{ $checkout ?? 'Add dates' }}</div>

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

                                        <a href="javascript:void(0)" class="btn counter-col counter-col-detail c-plus" data-detail-type="{{ $guest->type }}" data-allow-detail-guest-count="{{ $guest->allow_guest_count }}" onclick="updateDetailCounter(this, 1)">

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



<script>

     document.addEventListener("DOMContentLoaded", function () {

        let parentElClass = '.detail-page-search';    

        let inputCalendar = document.getElementById('detail-page-calendar');

        function resetDateInput(){

          $(parentElClass).find(".js-checkin-text,.js-checkout-text").removeClass('hasValue').text("Add dates");

          datepickerHero.clear();

        }        

       

        window.datepickerHero = new HotelDatepicker(inputCalendar, {

            inline: true,

            moveBothMonths: true,           

            // clearButton: true,

            // minNights: 4,

            showTopbar: false,

            onSelectRange: function() {

                let startDate = fecha.format(this.start, `Do MMM`);

                let endDate = fecha.format(this.end, `Do MMM`);

                $(parentElClass).find(".js-checkin-text").addClass('hasValue').html(startDate);

                $(parentElClass).find(".js-checkout-text").addClass('hasValue').html(endDate);   

                //calendarBtn.toggle();             

            } ,

            onDayClick: function() {                

                if(this.start){

                    $(".js-checkout-text").text("Check out");

                    //$(".btn-end-date span").text("Departure");

                    let startDate = fecha.format(this.start, `Do MMM`);

                    $(parentElClass).find(".js-checkin-text").addClass('hasValue').text(startDate).parent().removeClass('active');

                    $(parentElClass).find(".js-checkout-text").parent().addClass('active');

                }

                if(this.end){

                    let endDate = fecha.format(this.end, `Do MMM`);

                    $(parentElClass).find(".js-checkout-text").addClass('hasValue').text(endDate); 

                }

                if(this.start && this.end){

                    $(parentElClass).find(".js-checkin-text,.js-checkout-text").parent().removeClass('active');

                }

                if(!this.start && !this.end){

                    resetDateInput()

                }

            }         

        });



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



    let count = parseInt(hiddenInput.value) || 0;

    count += increment;

    if (type === 'Adults') {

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

   

   //let displayText = @json($guests) || guestSummary.join(', ') || 'Add guests';

    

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