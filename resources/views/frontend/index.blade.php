@extends('layouts.frontend')
@section('page-content')
<!-- Swiper container -->
<section id="banner__container" class="size-standard visible">
    <div class="swiper banner-swiper">
        <div class="swiper-wrapper">
            <!-- Slide 1 -->
            <div class="swiper-slide banner">
                <div class="banner__images">
                    <div class="banner__image" style="background-image: url('{{URL::asset('assets/images/essentialOilSlider.png')}}');"></div>
                </div>
                <div class="banner__overlay variant-dark"></div>
                <div class="banner__content banner__content_index text-light" style="margin-left: 0;">
                    <div class="content-wrapper" style="display: flex; align-items: center; flex-direction: column; text-align: center;">
                        <div class="banner__heading h1">Unlocking Nature. Advancing Science. Creating Value.</div>
                        <a href="{{route('aboutUs')}}" class="style-light variant-secondary h5 arrow-link">
                            Learn more
                            <span class="arrow-circle"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="swiper-slide banner">
                <div class="banner__images">
                    <div class="banner__image" style="background-image: url('{{URL::asset('assets/images/scentSlider.png')}}');"></div>
                </div>
                <div class="banner__overlay variant-dark"></div>
                <div class="banner__content banner__content_index text-light" style="margin-left: 0;">
                    <div class="content-wrapper" style="display: flex; align-items: center; flex-direction: column; text-align: center;">
                        <div class="banner__heading h1">Unlocking Nature. Advancing Science. Creating Value.</div>
                        <a href="{{route('aboutUs')}}" class="style-light variant-secondary h5 arrow-link">
                            Learn more
                            <span class="arrow-circle"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="swiper-slide banner">
                <div class="banner__images">
                    <div class="banner__image third__image" style="background-image: url('{{URL::asset('assets/images/cosmeticsSlider.png')}}');"></div>
                </div>
                <div class="banner__overlay variant-dark"></div>
                <div class="banner__content banner__content_index text-light" style="margin-left: 0;">
                    <div class="content-wrapper" style="display: flex; align-items: center; flex-direction: column; text-align: center;">
                        <div class="banner__heading h1">Unlocking Nature. Advancing Science. Creating Value.</div>
                        <a href="{{route('aboutUs')}}" class="style-light variant-secondary h5 arrow-link">
                            Learn more
                            <span class="arrow-circle"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Optional navigation -->
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-pagination"></div>
    </div>
</section>

<main id="content" class="content-wrapper">
    <section id="field_0">
        <div id="c54" class="rd frame frame-default ctype-iffcomponents_flexible tx-iff-components-flexible layout-2 image-width-medium images-1">
            <div class="rd-left-card">
                <h2>Research and Development</h2>
                <p>{{config('app.name')}} is presently working on various Nigerian underutilised indigenous plants for value addition and product development.</p>
                <p>List of plants &amp; crops under research:</p>
                <ul>
                    <li>Lemongrass</li>
                    <li>Scent Leaf</li>
                    <li>Sweet Basil</li>
                    <li>Bitter Leaf</li>
                    <li>Moringa Leaf</li>
                    <li>Water Hyacinth</li>
                    <li>Ginger</li>
                    <li>Turmeric</li>
                </ul>
            </div>
            <div class="rd-right-image">
                <img src="{{URL::asset('assets/images/r&d.png')}}" alt="Research and Development">
            </div>
        </div>
        <div id="c55" class="sustainability frame frame-default ctype-iffcomponents_flexible tx-iff-components-flexible layout-2 image-width-medium images-1">
            <div class="section-image">
                <img src="{{URL::asset('assets/images/Sustainability.png')}}" alt="Sustainability" />
            </div>
            <div class="text-card">
                <h2>Our Sustainability</h2>
                <p>
                    {{config('app.name')}}, upholds sustainability at the heart of everything we do. We partner with farmers to cultivate medicinal and aromatic plants like palmarosa, lemongrass, scent leaf, thyme, turmeric, and ginger using eco-friendly practices.
                </p>
            </div>
        </div>
        <div id="c57" class="frame frame-default ctype-iffcomponents_panel tx-iff-components-panel size-standard type-signpost">
            <div class="panel lazyload" data-lazyload-576-src="{{URL::asset('assets/images/Nardus-signs.png')}}" data-lazyload-768-src="{{URL::asset('assets/images/Nardus-signs.png')}}" data-lazyload-1024-src="{{URL::asset('assets/images/Nardus-signs.png')}}" data-lazyload-1440-src="{{URL::asset('assets/images/Nardus-signs.png')}}" data-lazyload-2560-src="{{URL::asset('assets/images/Nardus-signs.png')}}">
                <div class="content-wrapper">
                    <div class="panel__content background-color-blue text-light">
                        <div class="h3">NARDUS VISION 2030</div>
                        <div class="bodytext large-body">
                            <p>{{config('app.name')}} is positioning the plant extract industry to generate an annual $1 billion revenue from the Nigeria Non-Oil sector.</p>

                            <p>The global herbal market is worth roughly $120–$160 billion a year, {{config('app.name')}} is leading industrial-scale extraction, standardization, and export compliance for plant extracts in Nigeria</p>

                            <p>Moving beyond raw roots, leaves, and bark to standardized extracts, essential oils, nutraceutical ingredients, and pharmaceutical intermediates will capture much higher export margins.</p>

                            <p>We are working with farmers to create cluster  farms for high-demand medicinal and aromatic plants to keep supply steady for production.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- <div id="c4" class="featured-news frame frame-default ctype-iffcomponents_flexible layout-1 image-width-medium images-1">
            <div class="title-container">
                <h2 class="section-title">Featured News</h2>
            </div>
            <div class="news-grid"> -->
                <!-- News Card 1 -->
                <!-- <div class="news-card">
                    <div class="news-image">
                        <img src="{{URL::asset('assets/images/N-65.png')}}" alt="N-65">
                    </div>
                    <div class="news-content">
                        <h3 class="news-title">N-65 Fragrance</h3>
                        <p class="news-description">
                            The potency of Nigerian aromatic plants is unlocked in the N-65 fragrance, a combination of natural oil extracts from indigenous Nigerian plants. It celebrates the 65th independence anniversary of Nigeria. &ldquo;Even in the diversity of the aroma in the different plants, they blend together to give a sweet scent of unity.&rdquo;
                        </p>
                    </div>
                </div> -->

                <!-- News Card 2 -->
                <!-- <div class="news-card">
                    <div class="news-image">
                        <img src="{{URL::asset('assets/images/Nardus-signs.png')}}" alt="Nardus Signs">
                    </div>
                    <div class="news-content">
                        <h3 class="news-title">{{config('app.name')}} Signs $100M Essential Oil Offtake MoU with Best Engineering Technology</h3>
                        <p class="news-description">
                            {{config('app.name')}} has partnered with Best Engineering Technology of Hyderabad, India, to offtake 500+ tons of essential oils from Nigeria. Beyond purchasing, Best Engineering Technology will provide technical expertise and training.
                        </p>
                        <p class="news-description">
                            The project covers 3,000 hectares across Ogun, Oyo, and Kogi states, engaging 1,250 youths and women. Key crops include lemongrass, basil, thyme, ginger, and turmeric, with operations underway at {{config('app.name')}}&rsquo; processing hubs in Abeokuta, Tede, and Lokoja.
                        </p>
                        <p class="news-description">
                            This agreement strengthens Nigeria&rsquo;s non-oil exports while creating sustainable economic opportunities.
                        </p>
                    </div>
                </div>
            </div>
        </div> -->
    </section>
</main>

<div class="display-banner">
    <div class="display-banner-overlay">
        <h1 class="display-banner-title">About Nardus</h1>
        <p class="display-banner-subtitle">{{config('app.name')}} is an integrated value chain enterprise transforming aromatic and medicinal plants into high-value natural products.</p>
        <a href="{{route('aboutUs')}}" class="display-cta-button">Learn More</a>
    </div>
</div>
@endsection

<!-- Footer -->
@section('footer')
@includeIf('layouts.footer', [
'whatsapp' => '#',
'facebook' => '#',
'instagram' => '#',
'twitter' => '#',
])
@endsection
<!-- Footer Ends -->
