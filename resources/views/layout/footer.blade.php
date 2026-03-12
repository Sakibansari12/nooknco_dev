

@php

    $home_footer_banners = getHomeFooterBanners();

@endphp

<section class="section section-info bg-accent-3 section-paddy-70">

    <div class="container">

        <div class="row gy-4 gx-5 justify-content-between">

            <div class="col-12 col-lg-8 col-xxl-6">

                @foreach($home_footer_banners as $footer_banner)

                  <div class="big-title">{!! isset($footer_banner->title) ? $footer_banner->title : '' !!}</div>

                @endforeach

            </div>

            <div class="col-12 col-lg-4 col-xl-auto">

                <div class="content max-width-320">

                    <ul class="list-unstyled m-0">

                        @foreach($home_footer_banners as $footer_banner)

                            @foreach($footer_banner->list_content as $list)

                              <li>{{ isset($list['list_content']) ? $list['list_content'] : '' }}</li>

                            @endforeach

                        @endforeach

                    </ul>

                </div>

            </div>

            @if(!checkAuth())
            <div class="col-12 col-lg-6">

                <div class="content text-darkgray">

                    @foreach($home_footer_banners as $footer_banner)

                <p>{!! isset($footer_banner->sub_title) ? $footer_banner->sub_title : '' !!}</p>

                @endforeach

                    <p></p>

                </div>

                <div class="newsletter-subscribe-box">
                    <form action="" id="subscribecreate"  method="POST">
                        <div class="row g-4">
                            <div class="col">
                                <input type="text" name="email" id="email" class="form-control rounded-pill" placeholder="Enter your email" style="height:44px;padding-left: 18px;">
                                <p></p>
                                <span class="subscribe-button"></span>
                            </div>
                            <div class="col-auto">
                                <button type="submit" id="SubscribeButton" style="height:44px;" class="btn btn-primary icon-link icon-link-hover">Subscribe <i class="bi icon-chevron-right"></i></button>
                                
                            </div>
                            
                        </div>
                    </form>
                </div>

            </div>
            @endif

        </div>

    </div>

</section>





<footer class="footer-main bg-primary section">

    <div class="container">

        <div class="row gy-4">

            <div class="col-12 col-md">

                <div class="row gx-2 align-items-center">

                    <div class="col-auto">

                        <div class="footer-logo">

                            <img src="{{ asset('assets-website/images/footer-logo.svg') }}" alt="Nook&co">

                        </div>

                    </div>

                    <div class="col fs-12 fw-bold">© <?php echo date('Y'); ?> Nook & Co.</div>

                </div>

            </div>

            <div class="col-12 col-md-8">

                <div class="footer-link footer-link-wrapper">
                    <div class="row gy-3">

                        <div class="col-12 col-md">
                            <ul>
                                <li>
                                    <a href="/about-us">About Us</a>
                                </li>
                                <li>
                                    <a href="/customer-support">Customer Support</a>
                                </li>
                                <li>
                                    <a href="/cancellation-policy">Cancellation Policy</a>
                                </li>
                            </ul>
                        </div>


                        <div class="col-12 col-md">
                            <ul>
                                 <li>
                                    <a href="/corporate-bookings">Corporate Bookings</a>
                                </li>
                                <li>
                                    <a href="/careers">Careers</a>
                                </li>
                            </ul>
                        </div>

                        <div class="col-12 col-md">
                            <ul>
                                <li>
                                    <a href="/privacy-policy">Privacy Policy</a>
                                </li>                                
                                <li>
                                    <a href="/terms-conditions">Terms of Use</a>
                                </li>
                                <li>
                                    <a href="/cookie-policy">Cookie Policy</a>
                                </li>
                            </ul>

                        </div>

                    </div>

                </div>

            </div>

            <div class="col-12 col-lg-auto">

                <div class="row gy-3 align-items-center">

                    <div class="col">

                        <div class="footer-link social-media">

                            <ul>

                                <li>

                                    <a href="https://www.instagram.com/nook.n.co/" target="_blank"><i class="icon-instagram"></i></a>

                                </li>

                                <li>

                                    <a href="https://www.facebook.com/nook.and.co.2023/" target="_blank"><i class="icon-facebook" ></i></a>

                                </li>

                                <li>

                                    <a href="https://www.linkedin.com/company/97868106/" target="_blank"><i class="icon-linkedin" ></i></a>

                                </li>

                            </ul>

                        </div>

                    </div>

                    <div class="col-auto d-lg-none">

                        <div class="fs-12 text-center text-lightGray">Design by Sensory+ <span class="px-2">|</span> <a href="https://www.iws.in/" target="_blank" class="text-lightGray text-decoration-none">Developed by IWS</a></div>

                    </div>

                </div>

                

            </div>

        </div>

    </div>

    <div class="footer-bottom d-none d-lg-block">

        <div class="container">

            <div class="row">

                <div class="col-12 fs-12 text-center text-lightGray">Designed by <a href="https://sensoryplus.framer.website" target="_blank" class="text-lightGray text-decoration-none">Sensory+</a> <span class="px-2">|</span> Developed by <a href="https://www.iws.in/" target="_blank" class="text-lightGray text-decoration-none">IWS</a></div>

            </div>

        </div>

    </div>

</footer>

</main>

</div>







<div class="section-fancybox half-fancybox mxw-600" id="coupon" style="display: none;">

    <div class="row">

        <div class="col-12">

            <div class="fancy-heading">

                <div class="row">

                    <div class="col">

                        <h3>Apply Promo Code</h3>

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

            <form action="">

                <div class="row g-4">

                    <div class="col-12">

                        <div class="form-group cs-input">

                            <label for="">Enter your promo code</label>

                            <input type="text" class="form-control">

                            <span class="error justify-content-center">Incorrect promo code</span>

                        </div>

                    </div>

                    <div class="col-12">

                        <div class="form-group cs-input bottom-toolbar">

                            <div class="row align-items-center">

                                <div class="col-auto d-md-none">

                                    <a href="javascript:void(0)" class="clear-btn">Clear</a>

                                </div>

                                <div class="col text-end">

                                    <button type="submit" class="btn btn-primary icon-link icon-link-hover w-md-100" disabled>Apply <span class="d-none d-md-block"><i class="bi icon-chevron-right"></i></span></button> 

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>








<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="{{ asset('assets-website/js/app.js') }}"></script>
<script src="{{ asset('assets-website/js/hamburger.js') }} "></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>

<script defer>
    $('#SubscribeButton').on('click', function(e) {
        e.preventDefault();  
        let formdata = $('#subscribecreate').serialize();
        $.ajax({
            url: "{{ route('subscribe-store') }}",  
            type: "POST",  
            data: formdata,  
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')  
            },
            success: function(response) {
                if (response['status'] == true) {
                    $('#subscribecreate')[0].reset();
                    $('.subscribe-button').html('<span class="text-success">You have successfully subscribed!</span>');
                    setTimeout(function() {
                        $('.subscribe-button').fadeOut('slow', function() {
                            $(this).html('').show(); 
                        });
                    }, 5000);
                }
                else {
                    var errors = response['errors']; 
                    if (errors) {
                        $.each(errors, function(key, value) {
                            var elementId = key.replace(/\./g, '_'); 
                            var inputElement = $('#' + elementId);
                            inputElement.next('p').addClass('text-danger').html(value[0]);

                            setTimeout(function() {
                                    inputElement.next('p').fadeOut('slow', function() {
                                        $(this).html('').show(); // Clear the error and reset visibility
                                    });
                                }, 5000);
                        });
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX request failed:", error);  
            }
        });
    });
    $(document).ready(function() {
        $('#email').on('input', function() {
            $('#email').removeClass('border-danger').html('');
        });
    });
</script>

<script defer>

    document.addEventListener('DOMContentLoaded', () => {
        
        $(document).on('click', '[data-small-search]', function(e){
            let dataType = $(e.target).data('type')
            setTimeout(() => {
                if(dataType == 'search'){
                    $(`[data-search-id="location"]`).trigger('click')
                }
                else{
                    if(dataType == 'dates'){
                        $(`[data-search-id="${dataType}"]`).first().trigger('click')
                    }
                    else{
                        $(`[data-search-id="${dataType}"]`).trigger('click')
                    } 
                } 
            }, 100)
        })

        Fancybox.bind("[data-custom-fancy]", {

            hideScrollbar: true,

            closeButton: false,

        })

    })

</script>

@if(session('login_success'))
<script defer>
    document.addEventListener('DOMContentLoaded', function () {
        // Parse the query parameters
        swal({
            title: 'Login Successful',
            text: "",
            type: "success",
            showCancelButton: false,
            confirmButtonText: "OK",
            closeOnConfirm: true
        });
    });
</script>
@endif
<script>
/* Location Based */
$(document).ready(function() {

    let selectedAreas = [];
    $(document).on('click', '.area-filter', function() {
        const areaId = $(this).data('area-id');
        const index = selectedAreas.indexOf(areaId);
        if (index === -1) {
            selectedAreas.push(areaId);
            $(this).addClass('active');
        } else {
            selectedAreas.splice(index, 1);
            $(this).removeClass('active');
        }
        fetchFilteredProperties();
    });
    $(document).on('click', '.pagination-l-link', function(e) {
        e.preventDefault();

        const page = $(this).data('page');
        if (page) {
            fetchFilteredProperties(page);
        }
    });

    function fetchFilteredProperties(page = 1) {
        const slugLocation = "{{ request('slug_location') }}"; 
        const areasParam = selectedAreas.join(','); 
        const url = "{{ url('location-all-property') }}";
        const params = {
            slug_location: slugLocation,
            page: page
        };
        if (areasParam) {
           params.areas = areasParam;
        }

        const newUrl = `${url}?${$.param(params)}`;
         window.history.pushState({ path: newUrl }, '', newUrl);

        $.ajax({
            url: url,
            type: 'GET',
            data: params,
            success: function(data) {
                $('#property-list').html(data.properties);
                updatePagination(data);
                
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

        const tagFilterSwiper = new Swiper('.swiper-tag-filter', {
            slidesPerView: 'auto',
            //spaceBetween: 20,
        })
            }
        });
    }
    function updatePagination(data) {
        const currentPage = data.currentPage;
        const lastPage = data.lastPage;
        let paginationHtml = '';
        if(data.total<=12){
            $(".loadPaginationP").hide(); 
        }else{
            $(".loadPaginationP").show(); 
        }
        // Previous Link
        if (currentPage > 1) {
            paginationHtml += `<li id="previous-link"><a href="javascript:void(0);" class="pagination-link" data-page="${currentPage - 1}"><i class="icon-chevron-left"></i></a></li>`;
        } else {
            paginationHtml += `<li id="previous-link" class="disabled"><a href="javascript:void(0);" class="pagination-link"><i class="icon-chevron-left"></i></a></li>`;
        }
        for (let page = 1; page <= lastPage; page++) {
            const activeClass = page === currentPage ? 'active' : '';
            paginationHtml += `<li class="page-item ${activeClass}"><a href="javascript:void(0);" class="pagination-link" data-page="${page}">${page}</a></li>`;
        }

        if (currentPage < lastPage) {
            paginationHtml += `<li id="next-link"><a href="javascript:void(0);" class="pagination-link" data-page="${currentPage + 1}"><i class="icon-chevron-right"></i></a></li>`;
        } else {
            paginationHtml += `<li id="next-link" class="disabled"><a href="javascript:void(0);" class="pagination-link"><i class="icon-chevron-right"></i></a></li>`;
        }
        $('.pagination-list ul').html(paginationHtml);
    }
});



</script>

<script>
   
    
    /* Calender Based */
    $(document).ready(function() {
    
        let selectedAreasC = [];
        $(document).on('click', '.area-filter-alender', function() {
            const areaId = $(this).data('areac-id');
            console.log(areaId,'areaId');
            const index = selectedAreasC.indexOf(areaId);
            if (index === -1) {
                selectedAreasC.push(areaId);
                $(this).addClass('active');
            } else {
                selectedAreasC.splice(index, 1);
                $(this).removeClass('active');
            }
            fetchFilteredCalenderProperties();
        });
        $(document).on('click', '.pagination-calender-link', function(e) {
            e.preventDefault();
    
            const page = $(this).data('page');
            if (page) {
                fetchFilteredCalenderProperties(page);
            }
        });
    
        function fetchFilteredCalenderProperties(page = 1) {
            const slugLocation = "{{ request('city_slug_name') }}"; 
            const checkin_date = "{{ request('checkin_date') }}"; 
            const checkout_date = "{{ request('checkout_date') }}"; 
            const city_id = "{{ request('city_id') }}"; 
            const tot_guest = "{{ request('tot_guest') }}"; 
            const adultsCount = "{{ request('adultsCount') }}";
            const childrenCount = "{{ request('childrenCount') }}"; 
            const petsCount = "{{ request('petsCount') }}"; 
            const all_total_guests = "{{ request('all_total_guests') }}"; 
            const areasParam = selectedAreasC.join(','); 
            const url = "{{ url('property-list') }}";
            const params = {
                city_slug_name: slugLocation,
                checkin_date: checkin_date,
                checkout_date: checkout_date,
                city_id: city_id,
                tot_guest: tot_guest,
                adultsCount: adultsCount,
                childrenCount: childrenCount,
                petsCount: petsCount,
                all_total_guests: all_total_guests,
                page: page
            };
            if (areasParam) {
               params.areas = areasParam;
            }
    
            const newUrl = `${url}?${$.param(params)}`;
             window.history.pushState({ path: newUrl }, '', newUrl);
    
            $.ajax({
                url: url,
                type: 'GET',
                data: params,
                success: function(data) {
                    $('#property-list-calender').html(data.properties);
                    updatePaginationCalender(data);
                    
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

        const tagFilterSwiper = new Swiper('.swiper-tag-filter', {
            slidesPerView: 'auto',
            //spaceBetween: 20,
        })
                }
            });
        }
        function updatePaginationCalender(data) {
            const currentPage = data.currentPage;
            const lastPage = data.lastPage;
            let paginationHtml = '';
            if(data.total<=12){
                $(".PaginationCalender").hide(); 
            }else{
                $(".PaginationCalender").show(); 
            }
            // Previous Link
            if (currentPage > 1) {
                paginationHtml += `<li id="previous-c-link"><a href="javascript:void(0);" class="pagination-calender-link" data-page="${currentPage - 1}"><i class="icon-chevron-left"></i></a></li>`;
            } else {
                paginationHtml += `<li id="previous-c-link" class="disabled"><a href="javascript:void(0);" class="pagination-calender-link"><i class="icon-chevron-left"></i></a></li>`;
            }
            for (let page = 1; page <= lastPage; page++) {
                const activeClass = page === currentPage ? 'active' : '';
                paginationHtml += `<li class="page-item ${activeClass}"><a href="javascript:void(0);" class="pagination-calender-link" data-page="${page}">${page}</a></li>`;
            }
    
            if (currentPage < lastPage) {
                paginationHtml += `<li id="next-c-link"><a href="javascript:void(0);" class="pagination-calender-link" data-page="${currentPage + 1}"><i class="icon-chevron-right"></i></a></li>`;
            } else {
                paginationHtml += `<li id="next-c-link" class="disabled"><a href="javascript:void(0);" class="pagination-calender-link"><i class="icon-chevron-right"></i></a></li>`;
            }
            $('.pagination-calender-list ul').html(paginationHtml);
        }
    });
    
    
    
    </script>
</body>

</html>