@extends('layouts.frontend')
@section('page-content')
<section id="banner__container" class="size-standard visible" data-banner-count="1">
    <div id="banner__slider-outer">
        <div id="banner__slider" style="width: 100%;">
            <div class="banner">
                <div class="banner__images">
                    <div class="banner__image lazyloaded" data-lazyload-576-src="{{URL::asset('assets/images/aboutUs.png')}}" data-lazyload-768-src="{{URL::asset('assets/images/aboutUs.png')}}" data-lazyload-992-src="{{URL::asset('assets/images/aboutUs.png')}}" data-lazyload-1200-src="{{URL::asset('assets/images/aboutUs.png')}}" data-lazyload-1400-src="{{URL::asset('assets/images/aboutUs.png')}}" data-lazyload-1920-src="{{URL::asset('assets/images/aboutUs.png')}}" data-lazyload-2560-src="{{URL::asset('assets/images/aboutUs.png')}}" style="background-image: url(&quot;{{URL::asset('assets/images/aboutUs.png')}}&quot;);" role="img" aria-label="About us banner"></div>
                </div>
                <div class="banner__overlay variant-dark"></div>
                <div class="banner__content text-light">
                    <div class="content-wrapper">
                        <div class="banner__heading h1">ABOUT US</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="scroll-down" id="scrollArrow" aria-hidden="true">
        &#x2193; <!-- Down Arrow -->
    </div>
</section>
<main id="content" class="content-wrapper">
    <section id="field_0">
        <div id="c372" class="frame frame-default ctype-iffcomponents_flexible tx-iff-components-flexible layout-5 image-width-medium images-0">
            <div class="h2 bodytext large-body" style="color: #194d02; margin-bottom: 1rem;">From Plant to Product, Innovation in Every Drop.</div>
            <div class="large-body">
                <p style="text-align: justify;">
                    An integrated agricultural value chain enterprise dedicated to transforming medicinal and aromatic plants into high-value natural compounds for the pharmaceutical, food, fragrance and cosmetics industries. Its operations span upstream cultivation, midstream extraction and processing, and downstream commercial formulation.
                </p>
            </div>
        </div>
        <div id="c54" class="frame frame-default ctype-iffcomponents_flexible tx-iff-components-flexible layout-2 image-width-medium images-1">
            <div class="left flexible__content background-color-transparent">
                <div class="h3">Who We Are</div>
                <div class="bodytext large-body">
                    <p>{{ config('app.name') }} specialises in the cultivation, extraction, processing and commercialisation of indigenous medicinal and aromatic plants.</p>
                    <p>We operate across the agricultural and industrial value chain, transforming plant-based resources into high-value natural ingredients and finished products for the fragrance, essential oils, cosmetics, personal care, wellness and other industries.</p>
                </div>
            </div>
            <div class="right flexible__image-container">
                <div class="flexible__image lazyload" style="min-height: 400px !important;" data-lazyload-400-src="{{URL::asset('assets/images/whoweare.png')}}" data-lazyload-600-src="{{URL::asset('assets/images/whoweare.png')}}" data-lazyload-800-src="{{URL::asset('assets/images/whoweare.png')}}" role="img" aria-label="Who we are">
                    <div class="background-dimmer"></div>
                </div>
            </div>
        </div>
        <div id="c4" class="frame frame-default ctype-iffcomponents_flexible tx-iff-components-flexible layout-1 image-width-medium images-1">
            <div class="left flexible__image-container">
                <div class="flexible__image lazyload" style="min-height: 350px !important;" data-lazyload-400-src="{{URL::asset('assets/images/whatwedo.jpg')}}" data-lazyload-600-src="{{URL::asset('assets/images/whatwedo.jpg')}}" data-lazyload-800-src="{{URL::asset('assets/images/whatwedo.jpg')}}" role="img" aria-label="What we do">
                    <div class="background-dimmer"></div>
                </div>
            </div>
            <div class="right flexible__content background-color-transparent">
                <div class="h3">What We Do</div>
                <div class="bodytext large-body">
                    <ol>
                        <li>
                            <strong>Sustainable Agriculture and Sourcing</strong><br>
                            Cultivating and sourcing indigenous medicinal and aromatic plants through partnerships with farmers and agricultural communities.
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="what-we-do-row bodytext large-body" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 2rem; padding: 1rem 5% 3rem;">
            <div>
                <span style="font-weight: 700;">2.</span> <strong>Extraction and Processing</strong><br>
                Applying appropriate extraction and processing technologies to transform plant materials into essential oils, botanical extracts and natural ingredients.
            </div>
            <div>
                <span style="font-weight: 700;">3.</span> <strong>Product Development and Manufacturing</strong><br>
                Developing and manufacturing value-added products for the fragrance, cosmetics, personal care and wellness industries.
            </div>
            <div>
                <span style="font-weight: 700;">4.</span> <strong>Commercialisation and Global Trade</strong><br>
                Connecting Nigerian botanical resources to local and international markets through strategic partnerships, supply agreements and exports.
            </div>
        </div>
        <!-- <div id="c57" class="frame frame-default ctype-iffcomponents_panel tx-iff-components-panel size-standard type-signpost">
            <div class="panel lazyload" data-lazyload-576-src="{{URL::asset('assets/images/Nardus-signs.png')}}" data-lazyload-768-src="{{URL::asset('assets/images/Nardus-signs.png')}}" data-lazyload-1024-src="{{URL::asset('assets/images/Nardus-signs.png')}}" data-lazyload-1440-src="{{URL::asset('assets/images/Nardus-signs.png')}}" data-lazyload-2560-src="{{URL::asset('assets/images/Nardus-signs.png')}}">
                <div class="content-wrapper">
                    <div class="panel__content background-color-blue text-light">
                        <div class="h3">Our Vision</div>
                        <div class="bodytext large-body">
                            <p>{{config('app.name')}} is positioning the plant extract industry to generate an annual $1 billion revenue from the Nigeria Non-Oil sector.</p>

                            <p>The global herbal market is worth roughly $120–$160 billion a year, {{config('app.name')}} is leading industrial-scale extraction, standardization, and export compliance for plant extracts in Nigeria</p>

                            <p>Moving beyond raw roots, leaves, and bark to standardized extracts, essential oils, nutraceutical ingredients, and pharmaceutical intermediates will capture much higher export margins.</p>

                            <p>We are working with farmers to create cluster  farms for high-demand medicinal and aromatic plants to keep supply steady for production.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
        <!-- <div id="c58" class="frame frame-default ctype-iffcomponents_flexible tx-iff-components-flexible layout-1 image-width-medium images-1">
            <div class="left flexible__image-container">
                <div class="flexible__image lazyload" style="min-height: 350px !important;" data-lazyload-400-src="{{URL::asset('assets/images/mission.png')}}" data-lazyload-600-src="{{URL::asset('assets/images/mission.png')}}" data-lazyload-800-src="{{URL::asset('assets/images/mission.png')}}" role="img" aria-label="Our mission">
                    <div class="background-dimmer"></div>
                </div>
            </div>
            <div class="right flexible__content background-color-transparent">
                <div class="h3">Our Mission</div>
                <div class="bodytext large-body">
                    <p>To produce natural and plant-based products that support sustainable lifestyles and wellness.</p>
                </div>
            </div>
        </div> -->
        <div id="c59" class="frame frame-default ctype-iffcomponents_flexible tx-iff-components-flexible layout-1 image-width-medium images-1">
            <div class="left flexible__image-container">
                <div class="flexible__image lazyload" style="min-height: 550px !important;" data-lazyload-400-src="{{URL::asset('assets/images/ourPurpose.jpeg')}}" data-lazyload-600-src="{{URL::asset('assets/images/ourPurpose.jpeg')}}" role="img" aria-label="Our purpose">
                    <div class="background-dimmer"></div>
                </div>
            </div>
            <div class="right flexible__content background-color-blue text-light" style="padding-top: 60px !important;">
                <div class="h3">Our Purpose</div>
                <div class="bodytext large-body">
                    <ul>
                        <li>To continuously research and develop innovative products from indigenous medicinal and aromatic plants.</li>
                        <li>To contribute to the growing global demand for natural plant-based compounds and botanical extracts.</li>
                        <li>To promote the use of natural ingredients across the pharmaceutical, food, fragrance and cosmetics industries.</li>
                        <li>To advance sustainable cultivation, extraction and processing of valuable plant resources.</li>
                        <li>To create economic opportunities through the commercialisation of indigenous medicinal and aromatic plants.</li>
                    </ul>
                </div>
            </div>
        </div>
        <div id="c263" class="frame frame-default ctype-iffcomponents_flexible tx-iff-components-flexible layout-2 image-width-medium images-1">
            <div class="left flexible__content background-color-transparent">
                <div class="h3">Our Core Values</div>
                <div class="bodytext large-body">
                    <ul>
                        <li>Sustainability</li>
                        <li>Excellence</li>
                        <li>Empowerment</li>
                        <li>Innovation</li>
                        <li>Teamwork</li>
                    </ul>
                </div>
            </div>
            <div class="right flexible__image-container">
                <div class="flexible__image lazyload" data-lazyload-400-src="{{URL::asset('assets/images/corevalue.png')}}" data-lazyload-600-src="{{URL::asset('assets/images/corevalue.png')}}" data-lazyload-800-src="{{URL::asset('assets/images/corevalue.png')}}" role="img" aria-label="Our core values">
                    <div class="background-dimmer"></div>
                </div>
            </div>
        </div>
        <div id="c56" class="frame frame-default ctype-iffcomponents_cards" style="margin-bottom: 15vh;">
            <div class="h3">Our Products</div>
            <div class="cards-container columns-3">
                <article class="card">
                    <div class="card__image lazyload" data-lazyload-300-src="{{URL::asset('assets/images/EssentialOil.jpg')}}" data-lazyload-400-src="{{URL::asset('assets/images/EssentialOil.jpg')}}" data-lazyload-600-src="{{URL::asset('assets/images/EssentialOil.jpg')}}" role="img" aria-label="Essential oils"></div>
                    <div class="card__metadata">
                        <div class="tag variant-orange homeTag">Essential Oils</div>
                    </div>
                    <p style="font-size: 20px;">From Nature to Home: Find Serenity with Lemongrass Oil - A Natural Path to Wellness</p><a href="{{route('essentialOil')}}" class="card__link" aria-label="Explore essential oils"> Explore </a>
                </article>
                <article class="card">
                    <div class="card__image lazyload" data-lazyload-300-src="{{URL::asset('assets/images/Scent.jpg')}}" data-lazyload-400-src="{{URL::asset('assets/images/Scent.jpg')}}" data-lazyload-600-src="{{URL::asset('assets/images/Scent.jpg')}}" role="img" aria-label="Scents"></div>
                    <div class="card__metadata">
                        <div class="tag variant-orange homeTag">Scents</div>
                    </div>
                    <p style="font-size: 20px;">Promoting an exceptional fragrance brand that utilizes high-quality health ingredients backed by solid scientific research.</p><a href="{{route('scents')}}" class="card__link" aria-label="Explore scents"> Explore </a>
                </article>
                <article class="card">
                    <div class="card__image lazyload" data-lazyload-300-src="{{URL::asset('assets/images/Cosmetics.jpg')}}" data-lazyload-400-src="{{URL::asset('assets/images/Cosmetics.jpg')}}" data-lazyload-600-src="{{URL::asset('assets/images/Cosmetics.jpg')}}" role="img" aria-label="Cosmetics"></div>
                    <div class="card__metadata">
                        <div class="tag variant-orange homeTag">Cosmetics</div>
                    </div>
                    <p style="font-size: 20px;">Unlocking Nature's Haircare Revolution: {{config('app.name')}} Lemongrass Haircare Oil</p><a href="{{route('cosmetics')}}" class="card__link" aria-label="Explore cosmetics"> Explore </a>
                </article>
            </div>
        </div>
    </section>
</main>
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
