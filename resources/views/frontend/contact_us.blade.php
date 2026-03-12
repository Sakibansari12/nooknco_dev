    
@extends('layout.main')
@section('content')

<section class="section section-hero page-hero innerpage-hero pb-0 bg-primary-light">
    <div class="swiper hero-slides">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <div class="hero-slide-img" style="background-image: url(./assets/images/hero-3.webp);"></div>
            </div>
        </div>
    </div>
    <div class="container animFade">
        <div class="hero-content text-xl-center  flex-grow-1">
            <div class="hero-title">
                <h1>Contact Us</h1>    
            </div>         
        </div>       
    </div>
</section>

<section class="section py-3 py-lg-5">
    <div class="container">
         <div class="content text-secondary">
            <div class="row justify-content-center">
                <div class="col-12 col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <i class="icon-phone-call fs-2"></i>
                                </div>
                                <div class="col">
                                    <h4>Corporate helpline:</h4>
                                    <a href="tel:+91 0000000">+91 0000000</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <i class="icon-phone-call fs-2"></i>
                                </div>
                                <div class="col">
                                    <h4>Guest helpline:</h4>
                                    <a href="tel:+91 0000000">+91 0000000</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <i class="bi bi-envelope fs-1"></i>
                                </div>
                                <div class="col">
                                    <h4>Email us at:</h4>
                                    <a href="mailto:info@test.com">info@test.com</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
         </div>
         <div class="row mt-5">
            <h3>Join us</h3>
           <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lore</p>
            </div>
    </div>
</section>




@endsection