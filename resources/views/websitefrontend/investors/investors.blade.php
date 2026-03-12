 
@extends('layout.main')
@section('content')


<section class="section section-hero page-hero  innerpage-hero pb-0 bg-primary-light">
    <div class="swiper hero-slides">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <div class="hero-slide-img" style="background-image: url(./assets/images/about-hero.webp);"></div>
            </div>
        </div>
    </div>
    <div class="container animFade">
        <div class="hero-content text-xl-center  flex-grow-1">
            <div class="hero-title">
                <h1>Investors
                    <!-- <em>HOME centric venture</em> -->
                </h1>    
            </div>         
        </div>       
    </div>
</section>

<section class="section py-3 py-lg-5">
    <div class="container">
         <div class="content text-secondary">
            <div class="row justify-content-center text-xl-center">
                <div class="col-12 col-xl-9">
                   <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was po</p>
                </div>
            </div>
         </div>        
    </div>  
</section>

@endsection