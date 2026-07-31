@extends('layouts.app')

@section('title', 'Trionova | Data Engineering & Consulting Services')

@section('content')
    <!doctype html>
    <html class="no-js" lang="en">

    <head>
        <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-5JZ9G2GT');</script>
<!-- End Google Tag Manager -->

        {{-- <title>Data Engineering Services &amp; Solutions and Consulting Company | Trionova Innovations</title> --}}
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="author" content="ThemeZaa">
        <meta name="viewport" content="width=device-width,initial-scale=1.0" />
        <meta name="description"
            content="Trionova Innovations, the No.1 data engineering company, provides expert consulting services and solutions to unlock valuable data insights for your business success.">
        <!--<link rel="canonical" href="https://www.trionova.in" />-->
        <meta property="og:title" content="Trionova | Data Engineering & Consulting Services " />
        <meta property="og:description"
            content="Trionova Innovations, the leading data engineering company, offers expert consulting services and innovative solutions to help businesses unlock valuable data insights and drive success." />
        <!--<meta property="og:url" content="https://www.trionova.in/DataScience.html" />-->
        <meta property="og:image" content="https://www.trionova.in/images/logo.png" />
        <meta property="og:image:width" content="1200" />
        <meta property="og:image:height" content="600" />
        <meta property="og:image:type" content="image/jpg" />
        <!-- favicon icon -->
        <link rel="shortcut icon" href="images/favicon.png">
        <link rel="apple-touch-icon" href="images/apple-touch-icon-57x57.png">
        <link rel="apple-touch-icon" sizes="72x72" href="images/apple-touch-icon-72x72.png">
        <link rel="apple-touch-icon" sizes="114x114" href="images/apple-touch-icon-114x114.png">
        <!-- google fonts preconnect -->
        <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        
        <link rel="canonical" href="{{ url()->current() }}">
        <meta property="og:url" content="{{ url()->current() }}" />

    </head>

    <body data-mobile-nav-style="full-screen-menu" data-mobile-nav-bg-color="#252840">
        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5JZ9G2GT" height="0" width="0"
                style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->

           <hr>
        <!-- start breadcrumb -->
        <section class=" border-color-extra-medium-gray brodcrum-section">
            <div class="container">
                <div class="row">
                    <div class="col-12 breadcrumb breadcrumb-style-01 fs-15">
                        <ul>
                            <li><a href="{{ url('/') }}" class="fw-500 color-blue">Home</a></li>
                            <li>Data Science</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <!-- end breadcrumbs -->

 <!-- start section --> 
            <section class="bg-light-turquoise-blue border-radius-8px lg-no-border-radius pt-50 pb-50"> 
                <div class="container mb-5 ">
                    <div class="bg-base-color border-radius-6px pt-4 pb-4 ps-6 pe-6 xl-p-4 " data-anime='{ "opacity": [0,1], "duration": 600, "delay": 100, "staggervalue": 300, "easing": "easeOutQuad" }'>  
                        <div class="row justify-content-center align-items-center">
                            <div class="col-xl-3 lg-mb-25px text-center text-xl-start">
                                <h6 class="text-white fw-700 mb-0 fs-1.35 w-80 xl-w-100">Elevating Data Engineering Services</h6>
                            </div>
                            <div class="col-xl-9">
                                <div class="row row-cols-auto row-cols-lg-8 row-cols-md-8 justify-content-center align-items-center">
                                    <!-- start process step item -->
                                    <div class="col process-step-style-07 position-relative md-mb-30px">
                                        <div class="process-step-item d-flex align-items-center">
                                                                                        <div class="process-content ps-20px last-paragraph-no-margin">
                                                <span class="d-block fw-600 text-white fs-18">At Trionova Innovations, we provide forward-thinking data engineering services, equipping enterprises to not only withstand but thrive in the face of disruption.</span>
                                                 </div>
                                        </div> 
                                    </div>
                                    <!-- end process step item --> 
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!--<div class="position-absolute top-10px right-minus-80px xxl-right-minus-40px lg-right-15px opacity-1 w-350px z-index-minus-1 d-none d-lg-block"><img src="images/demo-medical-pattern.svg" alt="" data-bottom-top="transform: translateY(50px)" data-top-bottom="transform: translateY(-50px)"></div>-->
            </section>
            <!-- end section -->

        <!-- start section -->
        <section>
            <div class="container">
               
                <div class="row align-items-center">
                    <div class="col-lg-6 md-mb-50px sm-mb-30px">
                        <figure class="position-relative mb-0 overflow-hidden">
                            <img src="{{asset('images/images/DataScience-abt.webp')}}" style="border-radius: 10px;" class="w-100" alt="Data science services">

                        </figure>
                    </div>
                    <div class="col-xl-5 col-lg-6 offset-xl-1 text-center text-md-start"
                        data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        <h2 class="text-dark-gray fw-600 alt-font highlight-separator-small">Transforming into a Data-Driven
                            Organization: Integrating Analytics into the Core of Your Strategy</h2>
                        <p>In a world where digital interactions govern both businesses and consumers, the sheer volume and
                            complexity of data generated daily can become overwhelming. Organizations stuck with outdated
                            data strategies and architectures find it increasingly difficult to harness this wealth of
                            information, hindering their ability to stay ahead in an ever-evolving marketplace.</p>
                        <p>Trionova Innovations tackles these issues head-on by employing a cutting-edge, holistic
                            methodology that fosters comprehensive growth. Our data engineering professionals partner with
                            you to determine the pivotal objectives of your digital and business initiatives. This
                            collaborative approach ensures the creation and implementation of data infrastructures that
                            seamlessly align with your strategic vision and operational needs.</p>

                    </div>

                </div>

            </div>
        </section>

        <section>
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-6 col-lg-6 text-center text-md-start"
                        data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        <h2 class="text-dark-gray fw-600 alt-font highlight-separator-small">Driving Data-Driven
                            Transformation Worldwide</h2>
                        <p>For over 20 years, Trionova Innovations has empowered businesses globally to transition into
                            data-centric enterprises. Our seasoned experts have been pivotal in reshaping industries, and
                            consistently developing robust, secure, and accessible data frameworks. By leveraging our
                            expertise, businesses not only modernize their infrastructure but also gain a competitive edge,
                            positioning themselves as industry leaders.</p>



                    </div>
                    <div class="col-lg-6 md-mb-50px sm-mb-30px">
                        <figure class="position-relative mb-0 overflow-hidden">
                            <img src="{{ asset('images/images/DataScience-abt2.webp') }}" style="border-radius: 10px;" class="w-100" alt="Data science expertise">
                        </figure>
                    </div>


                </div>

            </div>
        </section>



        <section class="position-relative overflow-hidden  pt-0">

            <div class="container position-relative">
                <div class="row justify-content-center">
                    <div class="col-lg-12 md-mb-20px sm-mb-0 appear anime-child anime-complete text-center"
                        data-anime="{ &quot;el&quot;: &quot;childs&quot;, &quot;translateY&quot;: [15, 0], &quot;opacity&quot;: [0,1], &quot;duration&quot;: 600, &quot;delay&quot;: 0, &quot;staggervalue&quot;: 300, &quot;easing&quot;: &quot;easeOutQuad&quot; }">


                        <h5 class="text-dark-gray fw-600 alt-font highlight-separator-small">Unleash the Potential of Your
                            Data with Our Tailored Data Engineering Solutions</h5>
                        <p>In the modern era, where data reigns supreme, success hinges on the mastery of turning
                            information into impactful insights. Trionova Innovations specialized data engineering offerings
                            are crafted to achieve precisely that—morphing raw data into strategic insights and substantial
                            business advantages.</p>
                    </div>

                </div>
                <div class="row g-0 counter-style-04 mt-8"
                    data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <div
                        class="col-lg-4 col-md-6  text-start hover-box border-start sm-border border-color-extra-medium-gray ps-35px pe-35px pt-25px pb-25px lg-ps-25px lg-pe-25px md-ps-35px md-pe-35px md-mb-50px sm-mb-30px">
                        <div class="feature-box-content">
                            <h2 class="d-inline-flex text-dark-gray fw-700 ls-minus-2px mb-25 alt-font">
                                Accelerate Revenue Growth</h2>
                            <p class="text-dark-gray  sm-mb-10 fw-500 w-90 fs-17 lh-28">Harness our expert data engineering
                                capabilities and analytics to pinpoint critical, high-value business segments, driving rapid
                                revenue growth and transformation.</p>

                        </div>
                    </div>
                    <div
                        class="col-lg-4 col-md-6  text-start hover-box border-start sm-border border-color-extra-medium-gray md-border-end ps-35px pe-35px pt-25px pb-25px lg-ps-25px lg-pe-25px md-mb-50px sm-mb-30px">
                        <div class="feature-box-content">
                            <h2 class="d-inline-flex text-dark-gray fw-700 ls-minus-2px mb-25 alt-font">
                                Make Decisions with Precision and Agility</h2>
                            <p class="text-dark-gray  sm-mb-10 fw-500 w-90 fs-17 lh-28">Through deep, data-driven analysis,
                                extract profound insights and deploy them to construct dynamic, winning strategies that
                                power your business forward with speed and confidence.</p>

                        </div>
                    </div>
                    <div
                        class="col-lg-4 col-md-6  text-start hover-box border-start sm-border border-color-extra-medium-gray ps-35px pe-35px pt-25px pb-25px lg-ps-25px lg-pe-25px sm-mb-30px">
                        <div class="feature-box-content">
                            <h2 class="d-inline-flex text-dark-gray fw-700 ls-minus-2px mb-25 alt-font">
                                Streamline Business Workflows for Peak Efficiency</h2>
                            <p class="text-dark-gray  sm-mb-10 fw-500 w-90 fs-17 lh-28">Boost operational performance by
                                diagnosing and eliminating inefficiencies within your processes. Our data engineering
                                professionals will identify these weak spots, allowing for a more optimized and streamlined
                                business workflow.</p>

                        </div>
                    </div>
                    <div
                        class="col-lg-4 col-md-6  text-start hover-box border-start sm-border border-color-extra-medium-gray md-border-end ps-35px pe-35px pt-25px pb-25px lg-ps-25px lg-pe-25px">
                        <div class="feature-box-content">
                            <h2 class="d-inline-flex text-dark-gray fw-700 ls-minus-2px mb-25 alt-font">
                                Redefine Customer Engagement</h2>
                            <p class="text-dark-gray  sm-mb-10 fw-500 w-90 fs-17 lh-28">Armed with advanced consumer data
                                insights, understand your audience on a granular level. Tailor and deploy strategies that
                                not only meet but exceed their expectations, establishing a new benchmark for customer
                                satisfaction.</p>

                        </div>
                    </div>

                    <div
                        class="col-lg-4 col-md-6  text-start hover-box border-start sm-border border-color-extra-medium-gray md-border-end ps-35px pe-35px pt-25px pb-25px lg-ps-25px lg-pe-25px">
                        <div class="feature-box-content">
                            <h2 class="d-inline-flex text-dark-gray fw-700 ls-minus-2px mb-25 alt-font">
                                Outpace the Competition with Data-Powered Agility</h2>
                            <p class="text-dark-gray  sm-mb-10 fw-500 w-90 fs-17 lh-28">Navigate the complexities of
                                evolving markets and shifting consumer preferences with certainty. Our cutting-edge data
                                engineering solutions enable you to adapt swiftly and stay one step ahead of your
                                competitors.</p>

                        </div>
                    </div>
                    <div
                        class="col-lg-4 col-md-6  text-start hover-box border-start sm-border border-color-extra-medium-gray md-border-end ps-35px pe-35px pt-25px pb-25px lg-ps-25px lg-pe-25px">
                        <div class="feature-box-content">
                            <h2 class="d-inline-flex text-dark-gray fw-700 ls-minus-2px mb-25 alt-font">
                                Pave the Way for Groundbreaking Innovation</h2>
                            <p class="text-dark-gray  sm-mb-10 fw-500 w-90 fs-17 lh-28">With actionable, high-quality
                                insights in hand, take bold strides in solving your industry's most challenging problems.
                                Innovate confidently with data that empowers your decision-making and execution.</p>

                        </div>
                    </div>
                    <div
                        class="col-lg-4 col-md-6  text-start hover-box border-start sm-border border-color-extra-medium-gray md-border-end ps-35px pe-35px pt-25px pb-25px lg-ps-25px lg-pe-25px">
                        <div class="feature-box-content">
                            <h2 class="d-inline-flex text-dark-gray fw-700 ls-minus-2px mb-25 alt-font">
                                Ignite Your Business’s Data Transformation</h2>
                            <p class="text-dark-gray  sm-mb-10 fw-500 w-90 fs-17 lh-28">Our data engineering process is
                                fueled by more than 20 years of expertise and business insight. Trionova Innovations seasoned
                                team excels at creating bespoke data strategies and implementing them in complex,
                                ever-changing business landscapes—ensuring that you maximize the value your data offers.</p>

                        </div>
                    </div>

                </div>
            </div>
        </section>
        <section class="position-relative overflow-hidden  pt-0">

            <div class="container position-relative">
                <div class="row justify-content-center">
                    <div class="col-lg-12 md-mb-20px sm-mb-0 appear anime-child anime-complete text-center"
                        data-anime="{ &quot;el&quot;: &quot;childs&quot;, &quot;translateY&quot;: [15, 0], &quot;opacity&quot;: [0,1], &quot;duration&quot;: 600, &quot;delay&quot;: 0, &quot;staggervalue&quot;: 300, &quot;easing&quot;: &quot;easeOutQuad&quot; }">


                        <h5 class="text-dark-gray fw-600 alt-font highlight-separator-small">Igniting the Data Revolution
                            for Your Enterprise</h5>
                        <p>
                            With Several of expertise, Trionova Innovations infuses seasoned business acumen into its data
                            engineering methodology. Our specialized team is adept at crafting bespoke data strategies and
                            deploying them in intricate corporate environments, ensuring that our clients maximize the
                            latent power of their data.</p>
                    </div>

                </div>
                <div class="row g-0 counter-style-04 mt-8"
                    data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <div
                        class="col-lg-4 col-md-6  text-start hover-box border-start sm-border border-color-extra-medium-gray ps-35px pe-35px pt-25px pb-25px lg-ps-25px lg-pe-25px md-ps-35px md-pe-35px md-mb-50px sm-mb-30px">
                        <div class="feature-box-content">
                            <h2 class="d-inline-flex text-dark-gray fw-700 ls-minus-2px mb-25 alt-font">
                                Data Discovery</h2>
                            <p class="text-dark-gray  sm-mb-10 fw-500 w-90 fs-17 lh-28">Unlock the distinct challenges and
                                objectives your data presents.
                                We will immerse ourselves in the intricacies of your business processes, data streams, and
                                aspirations, unearthing the precise areas where data engineering can yield the highest
                                value.</p>

                        </div>
                    </div>
                    <div
                        class="col-lg-4 col-md-6  text-start hover-box border-start sm-border border-color-extra-medium-gray md-border-end ps-35px pe-35px pt-25px pb-25px lg-ps-25px lg-pe-25px md-mb-50px sm-mb-30px">
                        <div class="feature-box-content">
                            <h2 class="d-inline-flex text-dark-gray fw-700 ls-minus-2px mb-25 alt-font">
                                Project Definition</h2>
                            <p class="text-dark-gray  sm-mb-10 fw-500 w-90 fs-17 lh-28">Precisely articulate the boundaries
                                and ambitions of your data engineering initiative.
                                In collaboration with you, we will define essential deliverables, success benchmarks, and a
                                project timeline that aligns seamlessly with your broader business objectives.</p>

                        </div>
                    </div>
                    <div
                        class="col-lg-4 col-md-6  text-start hover-box border-start sm-border border-color-extra-medium-gray ps-35px pe-35px pt-25px pb-25px lg-ps-25px lg-pe-25px sm-mb-30px">
                        <div class="feature-box-content">
                            <h2 class="d-inline-flex text-dark-gray fw-700 ls-minus-2px mb-25 alt-font">
                                Data Assessment</h2>
                            <p class="text-dark-gray  sm-mb-10 fw-500 w-90 fs-17 lh-28">Analyze the present condition of
                                your data architecture and pinpoint enhancement opportunities.
                                Our team will conduct an exhaustive evaluation of your data’s quality, accessibility, and
                                practicality, uncovering critical areas where optimization can drive operational excellence.
                            </p>

                        </div>
                    </div>
                    <div
                        class="col-lg-4 col-md-6  text-start hover-box border-start sm-border border-color-extra-medium-gray md-border-end ps-35px pe-35px pt-25px pb-25px lg-ps-25px lg-pe-25px">
                        <div class="feature-box-content">
                            <h2 class="d-inline-flex text-dark-gray fw-700 ls-minus-2px mb-25 alt-font">
                                Solution Design</h2>
                            <p class="text-dark-gray  sm-mb-10 fw-500 w-90 fs-17 lh-28">Engineer a customized data solution
                                tailored to your unique needs.
                                Leveraging our deep understanding of your business context, we will formulate a detailed
                                blueprint that outlines the necessary actions, cutting-edge technologies, and resources
                                required to accomplish your project’s goals.</p>

                        </div>
                    </div>

                    <div
                        class="col-lg-4 col-md-6  text-start hover-box border-start sm-border border-color-extra-medium-gray md-border-end ps-35px pe-35px pt-25px pb-25px lg-ps-25px lg-pe-25px">
                        <div class="feature-box-content">
                            <h2 class="d-inline-flex text-dark-gray fw-700 ls-minus-2px mb-25 alt-font">
                                Implementation Roadmap</h2>
                            <p class="text-dark-gray  sm-mb-10 fw-500 w-90 fs-17 lh-28">Develop a comprehensive, stepwise
                                execution plan for your data engineering project.
                                We will craft a meticulous roadmap, detailing timelines, resource distribution, and risk
                                mitigation strategies to ensure that your project not only succeeds but exceeds
                                expectations.</p>

                        </div>
                    </div>


                </div>
            </div>
        </section>
        <section class="bg-dark-gray">
            <div class="container">
                <div class="row justify-content-center mb-5 sm-mb-30px">
                    <div class="col-xl-6 col-lg-8 col-md-10 text-center"
                        data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        <h3 class="text-white mb-0 fw-600">Serving our clients across the diverse industries.</h3>
                    </div>
                </div>
                <div class="row row-cols-2 row-cols-md-4 row-cols-lg-6 g-0"
                    data-anime='{ "el": "childs", "translateY": [15, 0], "opacity": [0,1], "duration": 300, "delay":0, "staggervalue": 100, "easing": "easeOutQuad" }'>
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all">
                        <div
                            class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border-bottom border-end border-1 border-color-transparent-white-light  ">
                            <div class="feature-box-icon">
                                <i class="line-icon-Microphone-4 icon-extra-large text-white mb-15px"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block text-white fw-600 fs-14 text-uppercase">Publishing</span>
                            </div>
                            <div class="feature-box-overlay bg-base-color"></div>
                        </div>
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all">
                        <div
                            class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border-bottom border-end border-1 sm-border-end-0 border-color-transparent-white-light  ">
                            <div class="feature-box-icon">
                                <i class="line-icon-Basket-Coins icon-extra-large text-white mb-15px"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block text-white fw-600 fs-14 text-uppercase">Finance</span>
                            </div>
                            <div class="feature-box-overlay bg-base-color"></div>
                        </div>
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all">
                        <div
                            class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border-bottom border-end border-1 border-color-transparent-white-light  ">
                            <div class="feature-box-icon">
                                <i class="line-icon-Bee icon-extra-large text-white mb-15px"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block text-white fw-600 fs-14 text-uppercase">Sciences</span>
                            </div>
                            <div class="feature-box-overlay bg-base-color"></div>
                        </div>
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all">
                        <div
                            class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border-bottom border-end border-1 md-border-end-0 border-color-transparent-white-light  ">
                            <div class="feature-box-icon">
                                <i class="line-icon-Management icon-extra-large text-white mb-15px"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block text-white fw-600 fs-14 text-uppercase">Consultant</span>
                            </div>
                            <div class="feature-box-overlay bg-base-color"></div>
                        </div>
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all">
                        <div
                            class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border-bottom border-end border-1 border-color-transparent-white-light  ">
                            <div class="feature-box-icon">
                                <i class="line-icon-French-Fries icon-extra-large text-white mb-15px"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block text-white fw-600 fs-14 text-uppercase">Food</span>
                            </div>
                            <div class="feature-box-overlay bg-base-color"></div>
                        </div>
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all">
                        <div
                            class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border-bottom border-1 md-border-end sm-border-end-0 border-color-transparent-white-light  ">
                            <div class="feature-box-icon">
                                <i class="line-icon-Road-3 icon-extra-large text-white mb-15px"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block text-white fw-600 fs-14 text-uppercase">Travel</span>
                            </div>
                            <div class="feature-box-overlay bg-base-color"></div>
                        </div>
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all">
                        <div
                            class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border-end border-1 md-border-bottom border-color-transparent-white-light  ">
                            <div class="feature-box-icon">
                                <i class="line-icon-Cow icon-extra-large text-white mb-15px"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block text-white fw-600 fs-14 text-uppercase">Dairy</span>
                            </div>
                            <div class="feature-box-overlay bg-base-color"></div>
                        </div>
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all">
                        <div
                            class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border-end border-1 md-border-end-0 md-border-bottom border-color-transparent-white-light  ">
                            <div class="feature-box-icon">
                                <i class="line-icon-Diamond icon-extra-large text-white mb-15px"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block text-white fw-600 fs-14 text-uppercase">Jewellery</span>
                            </div>
                            <div class="feature-box-overlay bg-base-color"></div>
                        </div>
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all">
                        <div
                            class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border-end border-1 sm-border-bottom border-color-transparent-white-light  ">
                            <div class="feature-box-icon">
                                <i class="line-icon-Drop icon-extra-large text-white mb-15px"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block text-white fw-600 fs-14 text-uppercase">Energy</span>
                            </div>
                            <div class="feature-box-overlay bg-base-color"></div>
                        </div>
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all">
                        <div
                            class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border-end border-1 sm-border-end-0 sm-border-bottom border-color-transparent-white-light  ">
                            <div class="feature-box-icon">
                                <i class="line-icon-Environmental-3 icon-extra-large text-white mb-15px"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block text-white fw-600 fs-14 text-uppercase">Farming</span>
                            </div>
                            <div class="feature-box-overlay bg-base-color"></div>
                        </div>
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all">
                        <div
                            class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border-end border-1 border-color-transparent-white-light  ">
                            <div class="feature-box-icon">
                                <i class="line-icon-Gear icon-extra-large text-white mb-15px"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block text-white fw-600 fs-14 text-uppercase">Industries</span>
                            </div>
                            <div class="feature-box-overlay bg-base-color"></div>
                        </div>
                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col icon-with-text-style-04 transition-inner-all">
                        <div
                            class="feature-box hover-box h-100 transition dark-hover pt-25 pb-25 xs-p-12 last-paragraph-no-margin overflow-hidden border-1 border-color-transparent-white-light  ">
                            <div class="feature-box-icon">
                                <i class="line-icon-Environmental-3 icon-extra-large text-white mb-15px"></i>
                            </div>
                            <div class="feature-box-content">
                                <span class="d-inline-block text-white fw-600 fs-14 text-uppercase">Events</span>
                            </div>
                            <div class="feature-box-overlay bg-base-color"></div>
                        </div>
                    </div>
                    <!-- end features box item -->
                </div>
            </div>
        </section>
        <section class=" pb-0">
            <div class="container background-no-repeat background-position-top">
                <div class="row justify-content-center">
                    <div class="col-lg-12 md-mb-20px sm-mb-0 appear anime-child anime-complete text-center"
                        data-anime="{ &quot;el&quot;: &quot;childs&quot;, &quot;translateY&quot;: [15, 0], &quot;opacity&quot;: [0,1], &quot;duration&quot;: 600, &quot;delay&quot;: 0, &quot;staggervalue&quot;: 300, &quot;easing&quot;: &quot;easeOutQuad&quot; }">


                        <h5 class="text-dark-gray fw-600 alt-font highlight-separator-small">Innovative Tools &
                            Technologies Elevating Data Engineering to New Heights</h5>

                    </div>

                </div>
                <div class="row g-0 mt-5 row-cols-1 row-cols-lg-4 row-cols-sm-2 align-items-center mb-3 appear anime-child anime-complete"
                    data-anime="{ &quot;el&quot;: &quot;childs&quot;, &quot;translateX&quot;: [-15, 0], &quot;opacity&quot;: [0,1], &quot;duration&quot;: 600, &quot;delay&quot;:0, &quot;staggervalue&quot;: 300, &quot;easing&quot;: &quot;easeOutQuad&quot; }">
                    <!-- start features box item -->
                    <div class="col services-box-style-07 text-center last-paragraph-no-margin border-end border-color-transparent-dark-very-light md-mb-50px xs-border-end-0"
                        style="">
                        <div class="pe-50px ps-50px pb-40px xl-ps-30px xl-pe-30px">
                            <div class="position-relative ms-auto me-auto mb-25px">
                                <img src="{{ asset('images/images/datascience-icon-8.png') }}" class=" position-relative z-index-1 "
                                    alt="Python icon" data-no-retina="">

                                </div>
                            <span class="fs-18 fw-600 text-dark-gray d-block mb-5px">Python</span>
                            <p class="lh-30">Python empowers data teams to deftly orchestrate vast datasets. Its unmatched
                                flexibility, simplicity, and an expansive array of libraries make it a fundamental tool in
                                today’s data engineering landscape.</p>
                        </div>

                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col services-box-style-07 text-center last-paragraph-no-margin border-end border-color-transparent-dark-very-light md-mb-50px md-border-end-0"
                        style="">
                        <div class="pe-50px ps-50px pb-40px xl-ps-30px xl-pe-30px">
                            <div class="position-relative ms-auto me-auto mb-25px">
                                <img src="{{ asset('images/images/datascience-icon-7.png') }}" class=" position-relative z-index-1 "
                                    alt="Apache Kafka icon" data-no-retina="">

                                </div>
                            <span class="fs-18 fw-600 text-dark-gray d-block mb-5px">Apache Kafka</span>
                            <p class="lh-30">A real-time, fault-resilient, and infinitely scalable platform, Apache Kafka
                                is the backbone for ingesting, storing, and processing vast torrents of data streams,
                                ensuring reliability at scale.</p>
                        </div>

                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col services-box-style-07 text-center last-paragraph-no-margin border-end border-color-transparent-dark-very-light xs-mb-50px xs-border-end-0"
                        style="">
                        <div class="pe-50px ps-50px pb-40px xl-ps-30px xl-pe-30px">
                            <div class="position-relative ms-auto me-auto mb-25px">
                                <img src="{{ asset('images/images/datascience-icon-6.png') }}" class=" position-relative z-index-1 "
                                    alt="Cassandra icon" data-no-retina="">

                                </div>
                            <span class="fs-18 fw-600 text-dark-gray d-block mb-5px">Cassandra</span>
                            <p class="lh-30">With Cassandra, scale is limitless. This distributed system facilitates
                                expansive data storage across multiple servers, guaranteeing high availability without a
                                single point of vulnerability.</p>
                        </div>

                    </div>
                    <!-- end features box item -->
                    <!-- start features box item -->
                    <div class="col services-box-style-07 text-center last-paragraph-no-margin" style="">
                        <div class="pe-50px ps-50px pb-40px xl-ps-30px xl-pe-30px">
                            <div class="position-relative ms-auto me-auto mb-25px">
                                <img src="{{ asset('images/images/datascience-icon-5.png') }}" class=" position-relative z-index-1 "
                                    alt="Databricks icon" data-no-retina="">

                                </div>
                            <span class="fs-18 fw-600 text-dark-gray d-block mb-5px">Databricks</span>
                            <p class="lh-30">Databricks offers a unified platform for overseeing the Data & AI lifecycle.
                                Monitor quality, streamline workflows, and gain actionable insights in real-time, all from
                                one central hub.</p>
                        </div>

                    </div>
                    <!-- end features box item -->
                    <div class="col services-box-style-07 text-center last-paragraph-no-margin border-color-transparent-dark-very-light border-end"
                        style="">
                        <div class="pe-50px ps-50px pb-40px xl-ps-30px xl-pe-30px">
                            <div class="position-relative ms-auto me-auto mb-25px">
                                <img src="{{ asset('images/images/datascience-icon-4.png') }}" class=" position-relative z-index-1 "
                                    alt="Snowflake icon" data-no-retina="">

                                </div>
                            <span class="fs-18 fw-600 text-dark-gray d-block mb-5px">Snowflake</span>
                            <p class="lh-30">Forget the complexities of infrastructure. Snowflake allows you to focus on
                                the true essence of data—delivering insights. We handle the scaling and concurrency, giving
                                you the freedom to innovate.</p>
                        </div>

                    </div>
                    <div class="col services-box-style-07 text-center last-paragraph-no-margin border-color-transparent-dark-very-light border-end"
                        style="">
                        <div class="pe-50px ps-50px pb-40px xl-ps-30px xl-pe-30px">
                            <div class="position-relative ms-auto me-auto mb-25px">
                                <img src="{{ asset('images/images/datascience-icon-3.png') }}" class=" position-relative z-index-1 "
                                    alt="Tableau icon" data-no-retina="">

                            </div>
                            <span class="fs-18 fw-600 text-dark-gray d-block mb-5px">Tableau</span>
                            <p class="lh-30">Tableau puts data insights at your fingertips. Prep, analyze, and share in a
                                self-service fashion, empowering everyone to delve into the data and collaborate
                                effortlessly.</p>
                        </div>

                    </div>
                    <div class="col services-box-style-07 text-center last-paragraph-no-margin border-color-transparent-dark-very-light border-end"
                        style="">
                        <div class="pe-50px ps-50px pb-40px xl-ps-30px xl-pe-30px">
                            <div class="position-relative ms-auto me-auto mb-25px">
                                <img src="{{ asset('images/images/datascience-icon-2.png') }}" class=" position-relative z-index-1 "
                                    alt="Power BI icon" data-no-retina="">

                            </div>
                            <span class="fs-18 fw-600 text-dark-gray d-block mb-5px">Power BI</span>
                            <p class="lh-30">With Power BI, visualize data seamlessly and uncover insights to drive
                                informed decisions. Whether embedded in apps or websites, its live dashboards and reports
                                integrate with any data source.</p>
                        </div>

                    </div>
                    <div class="col services-box-style-07 text-center last-paragraph-no-margin" style="">
                        <div class="pe-50px ps-50px pb-40px xl-ps-30px xl-pe-30px">
                            <div class="position-relative ms-auto me-auto mb-25px">
                                <img src="{{ asset('images/images/datascience-icon-1.png') }}" class=" position-relative z-index-1 "
                                    alt="Hadoop icon" data-no-retina="">

                            </div>
                            <span class="fs-18 fw-600 text-dark-gray d-block mb-5px">Hadoop</span>
                            <p class="lh-30">Hadoop revolutionizes the handling of enormous datasets. Its architecture
                                splits, distributes, and processes data across servers in parallel, offering exceptional
                                performance for complex analyses.</p>
                        </div>

                    </div>
                </div>

            </div>
        </section>



        <section class="">
            <div class="container background-no-repeat background-position-top"
                style="background-image: url('images/demo-it-business-testimonial-bg.png')">
                <div class="row justify-content-center mb-2">
                    <div class="col-xxl-6 col-lg-8 col-md-9 text-center"
                        data-anime='{ "el": "childs", "translateY": [0, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        <h3 class="text-dark-gray fw-700 ls-minus-2px">Testimonials</h3>
                    </div>
                </div>
                <div class="row justify-content-center align-items-center mb-6 sm-mb-8">
                    <div class="col-xl-10 position-relative">
                        <div class="swiper magic-cursor testimonials-style-06"
                            data-slider-options='{ "loop": true, "autoplay": { "delay": 4000, "disableOnInteraction": false }, "keyboard": { "enabled": true, "onlyInViewport": true }, "navigation": { "nextEl": ".swiper-button-next-nav", "prevEl": ".swiper-button-previous-nav", "effect": "fade" } }'>
                            <div class="swiper-wrapper">
                                <!-- start testimonial item -->
                                <div class="swiper-slide ">
                                    <div class="row align-items-center justify-content-center">

                                        <div
                                            class="col-lg-12 col-md-12 cusWidth last-paragraph-no-margin text-center text-md-start">
                                            <span class="fw-800 text-dark-gray">Software Solutions</span>
                                            <span class="mb-5px d-table fs-18 lh-30 fw-500 text-dark-gray">"Trionova’s
                                                custom software has been a game-changer for our operations. Their team took
                                                the time to understand our unique needs, and the result is a streamlined
                                                process that has increased our efficiency by over 30%. Their commitment to
                                                quality and support is unmatched!"</span>
                                            <span class="fs-15 text-uppercase fw-800 text-dark-gray ls-05px">Emma R. | CEO
                                                of Greenleaf Innovations</span>
                                        </div>
                                    </div>
                                </div>
                                <!-- end testimonial item -->
                                <div class="swiper-slide ">
                                    <div class="row align-items-center justify-content-center">

                                        <div
                                            class="col-lg-12 col-md-12 cusWidth last-paragraph-no-margin text-center text-md-start">
                                            <span class="fw-800 text-dark-gray">Software Solutions</span>
                                            <span class="mb-5px d-table fs-18 lh-30 fw-500 text-dark-gray">We turned to
                                                Trionova for a tailored software solution to manage our complex logistics.
                                                Their expertise transformed our operations, giving us real-time insights and
                                                significantly reducing delays. I can’t recommend them highly enough! </span>
                                            <span class="fs-15 text-uppercase fw-800 text-dark-gray ls-05px"> Mark T. |
                                                Operations Manager at TechNova Corp</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide ">
                                    <div class="row align-items-center justify-content-center">

                                        <div
                                            class="col-lg-12 col-md-12 cusWidth last-paragraph-no-margin text-center text-md-start">
                                            <span class="fw-800 text-dark-gray">Website Development</span>
                                            <span class="mb-5px d-table fs-18 lh-30 fw-500 text-dark-gray">he website
                                                designed by Trionova Innovations has exceeded my expectations! It's visually
                                                stunning, user-friendly, and optimized for search engines. Our online sales
                                                have skyrocketed since the launch. The team was professional and responsive
                                                throughout the entire process.</span>
                                            <span class="fs-15 text-uppercase fw-800 text-dark-gray ls-05px">Sarah K. |
                                                Founder of Fashion Forward</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide ">
                                    <div class="row align-items-center justify-content-center">

                                        <div
                                            class="col-lg-12 col-md-12 cusWidth last-paragraph-no-margin text-center text-md-start">
                                            <span class="fw-800 text-dark-gray">Website Development</span>
                                            <span class="mb-5px d-table fs-18 lh-30 fw-500 text-dark-gray">Our new website,
                                                crafted by Trionova, not only looks incredible but also performs
                                                exceptionally well. The analytics provided helped us understand our visitors
                                                better and improve our conversion rates. A big thank you to the Trionova
                                                team for their hard work!</span>
                                            <span class="fs-15 text-uppercase fw-800 text-dark-gray ls-05px">James L. |
                                                Director of Marketing at HealthSphere</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide ">
                                    <div class="row align-items-center justify-content-center">

                                        <div
                                            class="col-lg-12 col-md-12 cusWidth last-paragraph-no-margin text-center text-md-start">
                                            <span class="fw-800 text-dark-gray">Mobile App Development</span>
                                            <span class="mb-5px d-table fs-18 lh-30 fw-500 text-dark-gray">Trionova
                                                Technology took our vision for a fitness app and brought it to life. The app
                                                is intuitive, sleek, and has received rave reviews from our users. Their
                                                development team was attentive, and we couldn’t have asked for a better
                                                partner.</span>
                                            <span class="fs-15 text-uppercase fw-800 text-dark-gray ls-05px">Sophia M. |
                                                Owner of FitTrack App</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide ">
                                    <div class="row align-items-center justify-content-center">

                                        <div
                                            class="col-lg-12 col-md-12 cusWidth last-paragraph-no-margin text-center text-md-start">
                                            <span class="fw-800 text-dark-gray">Mobile App Development</span>
                                            <span class="mb-5px d-table fs-18 lh-30 fw-500 text-dark-gray">Thanks to
                                                Trionova, we now have a mobile app that our customers love. It’s made
                                                ordering from us a breeze and has significantly boosted customer engagement.
                                                The support from their team post-launch has also been fantastic!</span>
                                            <span class="fs-15 text-uppercase fw-800 text-dark-gray ls-05px">David P. | CEO
                                                of QuickOrder Solutions</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide ">
                                    <div class="row align-items-center justify-content-center">

                                        <div
                                            class="col-lg-12 col-md-12 cusWidth last-paragraph-no-margin text-center text-md-start">
                                            <span class="fw-800 text-dark-gray">Artificial Intelligence Solutions</span>
                                            <span class="mb-5px d-table fs-18 lh-30 fw-500 text-dark-gray">Trionova’s AI
                                                solutions have transformed the way we handle data analysis. Their algorithms
                                                provide deeper insights, enabling us to make informed decisions quickly. The
                                                impact on our business strategy has been profound, and I’m excited for the
                                                future!</span>
                                            <span class="fs-15 text-uppercase fw-800 text-dark-gray ls-05px">Rachel H. |
                                                Chief Data Officer at smart analytics</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide ">
                                    <div class="row align-items-center justify-content-center">

                                        <div
                                            class="col-lg-12 col-md-12 cusWidth last-paragraph-no-margin text-center text-md-start">
                                            <span class="fw-800 text-dark-gray">Artificial Intelligence Solutions</span>
                                            <span class="mb-5px d-table fs-18 lh-30 fw-500 text-dark-gray">Integrating AI
                                                solutions from Trionova has revolutionized our customer service. Automated
                                                responses have improved our response time, and personalized recommendations
                                                have significantly enhanced user experience. The return on investment has
                                                been remarkable.</span>
                                            <span class="fs-15 text-uppercase fw-800 text-dark-gray ls-05px">Alan W. | VP
                                                of Innovation at RetailGenius</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide ">
                                    <div class="row align-items-center justify-content-center">

                                        <div
                                            class="col-lg-12 col-md-12 cusWidth last-paragraph-no-margin text-center text-md-start">
                                            <span class="fw-800 text-dark-gray">Cloud Services</span>
                                            <span class="mb-5px d-table fs-18 lh-30 fw-500 text-dark-gray">Our migration to
                                                Trionova’s cloud services was seamless. The scalability and security they
                                                provide are top-notch. We've reduced operational costs and improved
                                                collaboration across our teams. I wholeheartedly recommend their
                                                services!</span>
                                            <span class="fs-15 text-uppercase fw-800 text-dark-gray ls-05px">Nina C. | IT
                                                Manager at FinTech Solutions</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide ">
                                    <div class="row align-items-center justify-content-center">

                                        <div
                                            class="col-lg-12 col-md-12 cusWidth last-paragraph-no-margin text-center text-md-start">
                                            <span class="fw-800 text-dark-gray">Cloud Services</span>
                                            <span class="mb-5px d-table fs-18 lh-30 fw-500 text-dark-gray">Trionova’s cloud
                                                solutions have provided us with the flexibility we desperately needed. The
                                                ability to access data anywhere has empowered our remote teams and improved
                                                our project turnaround times. Trionova has become an invaluable partner in
                                                our growth.</span>
                                            <span class="fs-15 text-uppercase fw-800 text-dark-gray ls-05px">Victor R. |
                                                CTO of Energy Solutions</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- start slider navigation -->
                            <div class="testi-btn-main">
                                <div class="swiper-button-previous-nav swiper-button-prev md-left-0px testi-button-prev rounded-circle bg-color-btn"><i class="feather icon-feather-arrow-left icon-extra-medium text-white"></i></div>
                                <div class="swiper-button-next-nav swiper-button-next md-right-0px testi-button-next rounded-circle bg-color-btn"><i class="feather icon-feather-arrow-right icon-extra-medium text-white"></i></div>
                            </div>
                            <!-- end slider pagination -->
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <section class="pt-0">
            <div class="container background-no-repeat background-position-top">
                <div class="row justify-content-center mb-2">
                    <div class="col-xxl-6 col-lg-8 col-md-9 text-center"
                        data-anime='{ "el": "childs", "translateY": [0, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        <h3 class="text-dark-gray fw-700 ls-minus-2px">FAQ</h3>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="accordion accordion-style-02" id="accordion-style-01"
                            data-active-icon="icon-feather-minus" data-inactive-icon="icon-feather-plus">
                            <!-- start accordion item -->
                            <div class="accordion-item active-accordion">
                                <div class="accordion-header border-bottom border-color-extra-medium-gray pt-0">
                                    <a href="#" data-bs-toggle="collapse" data-bs-target="#accordion-style-01-01"
                                        aria-expanded="false" data-bs-parent="#accordion-style-01" class="collapsed">
                                        <div class="accordion-title mb-0 position-relative text-dark-gray">
                                            <i class="feather icon-feather-plus"></i><span class="fw-500 fs-18">What is
                                                Data Engineering, and why is it important for businesses?</span>
                                        </div>
                                    </a>
                                </div>
                                <div id="accordion-style-01-01" class="accordion-collapse collapse show"
                                    data-bs-parent="#accordion-style-01" style="">
                                    <div
                                        class="accordion-body last-paragraph-no-margin border-bottom border-color-light-medium-gray">
                                        <p>Data engineering involves the design, development, and optimization of systems
                                            that enable businesses to process and analyze vast amounts of data. It's crucial
                                            because it helps organizations transform raw data into valuable insights,
                                            supporting better decision-making and driving business growth.</p>

                                    </div>
                                </div>
                            </div>
                            <!-- end accordion item -->
                            <!-- start accordion item -->
                            <div class="accordion-item">
                                <div class="accordion-header border-bottom border-color-extra-medium-gray">
                                    <a href="#" data-bs-toggle="collapse" data-bs-target="#accordion-style-01-02"
                                        aria-expanded="false" data-bs-parent="#accordion-style-01" class="collapsed">
                                        <div class="accordion-title mb-0 position-relative text-dark-gray">
                                            <i class="feather icon-feather-plus"></i><span class="fw-500 fs-17">What
                                                services does a Data Engineering company offer?</span>
                                        </div>
                                    </a>
                                </div>
                                <div id="accordion-style-01-02" class="accordion-collapse collapse"
                                    data-bs-parent="#accordion-style-01" style="">
                                    <div
                                        class="accordion-body last-paragraph-no-margin border-bottom border-color-light-medium-gray">
                                        <p>Data engineering services include data pipeline development, data integration,
                                            cloud migration, database management, data warehouse design, real-time data
                                            processing, and ensuring data quality. These services help businesses manage
                                            their data effectively and extract actionable insights.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- end accordion item -->
                            <!-- start accordion item -->
                            <div class="accordion-item">
                                <div class="accordion-header border-bottom border-color-light-medium-gray">
                                    <a href="#" data-bs-toggle="collapse" data-bs-target="#accordion-style-01-03"
                                        aria-expanded="true" data-bs-parent="#accordion-style-01" class="">
                                        <div class="accordion-title mb-0 position-relative text-dark-gray">
                                            <i class="feather icon-feather-minus"></i><span class="fw-500 fs-17"> How does
                                                Data Engineering improve business decision-making?</span>
                                        </div>
                                    </a>
                                </div>
                                <div id="accordion-style-01-03" class="accordion-collapse collapse"
                                    data-bs-parent="#accordion-style-01" style="">
                                    <div
                                        class="accordion-body last-paragraph-no-margin border-bottom border-color-light-medium-gray">
                                        <p>By organizing and processing large datasets, data engineering allows businesses
                                            to access accurate, up-to-date insights. These insights enable data-driven
                                            decisions, leading to optimized operations, improved customer experiences, and
                                            better business strategies.</p>

                                    </div>
                                </div>
                            </div>
                            <!-- end accordion item -->
                            <!-- start accordion item -->
                            <div class="accordion-item">
                                <div class="accordion-header border-bottom border-color-light-medium-gray">
                                    <a href="#" data-bs-toggle="collapse" data-bs-target="#accordion-style-01-04"
                                        aria-expanded="false" data-bs-parent="#accordion-style-01" class="collapsed">
                                        <div class="accordion-title mb-0 position-relative text-dark-gray">
                                            <i class="feather icon-feather-plus"></i><span class="fw-500 fs-17"> What
                                                technologies are commonly used in Data Engineering?</span>
                                        </div>
                                    </a>
                                </div>
                                <div id="accordion-style-01-04" class="accordion-collapse collapse"
                                    data-bs-parent="#accordion-style-01">
                                    <div
                                        class="accordion-body last-paragraph-no-margin border-bottom border-color-light-medium-gray">
                                        <p>Technologies frequently used in data engineering include Apache Kafka, Hadoop,
                                            Spark, Python, SQL, NoSQL databases like Cassandra, cloud platforms such as AWS
                                            and Google Cloud, and tools like Snowflake and Databricks for data storage and
                                            processing.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- end accordion item -->
                            <!-- start accordion item -->
                            <div class="accordion-item">
                                <div class="accordion-header border-bottom border-color-light-medium-gray">
                                    <a href="#" data-bs-toggle="collapse" data-bs-target="#accordion-style-01-05"
                                        aria-expanded="false" data-bs-parent="#accordion-style-01" class="collapsed">
                                        <div class="accordion-title mb-0 position-relative text-dark-gray">
                                            <i class="feather icon-feather-plus"></i><span class="fw-500 fs-17">What is
                                                the difference between Data Engineering and Data Science?</span>
                                        </div>
                                    </a>
                                </div>
                                <div id="accordion-style-01-05" class="accordion-collapse collapse"
                                    data-bs-parent="#accordion-style-01">
                                    <div
                                        class="accordion-body last-paragraph-no-margin border-bottom border-color-light-medium-gray">
                                        <p>Data engineering focuses on the infrastructure and tools necessary to store,
                                            process, and make data accessible. Data science, on the other hand, involves
                                            analyzing and interpreting that data to generate insights using algorithms and
                                            statistical methods.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- end accordion item -->
                            <!-- start accordion item -->
                            <div class="accordion-item">
                                <div class="accordion-header border-bottom border-color-light-medium-gray">
                                    <a href="#" data-bs-toggle="collapse" data-bs-target="#accordion-style-01-06"
                                        aria-expanded="false" data-bs-parent="#accordion-style-01" class="collapsed">
                                        <div class="accordion-title mb-0 position-relative text-dark-gray">
                                            <i class="feather icon-feather-plus"></i><span class="fw-500 fs-17">How do
                                                Data Engineering services help with big data management?</span>
                                        </div>
                                    </a>
                                </div>
                                <div id="accordion-style-01-06" class="accordion-collapse collapse"
                                    data-bs-parent="#accordion-style-01">
                                    <div
                                        class="accordion-body last-paragraph-no-margin border-bottom border-color-light-medium-gray">
                                        <p>Data engineering services use scalable tools and architectures such as Hadoop,
                                            Kafka, and cloud-based platforms to handle large, complex datasets. This ensures
                                            that businesses can store, process, and analyze big data efficiently.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header border-bottom border-color-light-medium-gray">
                                    <a href="#" data-bs-toggle="collapse" data-bs-target="#accordion-style-01-07"
                                        aria-expanded="false" data-bs-parent="#accordion-style-01" class="collapsed">
                                        <div class="accordion-title mb-0 position-relative text-dark-gray">
                                            <i class="feather icon-feather-plus"></i><span class="fw-500 fs-17">What are
                                                the benefits of cloud-based Data Engineering?</span>
                                        </div>
                                    </a>
                                </div>
                                <div id="accordion-style-01-07" class="accordion-collapse collapse"
                                    data-bs-parent="#accordion-style-01">
                                    <div
                                        class="accordion-body last-paragraph-no-margin border-bottom border-color-light-medium-gray">
                                        <p>Cloud-based data engineering offers scalability, flexibility, and
                                            cost-efficiency. It allows businesses to access and process data in real time,
                                            scale their infrastructure based on demand, and reduce overhead costs related to
                                            physical hardware and maintenance.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header border-bottom border-color-light-medium-gray">
                                    <a href="#" data-bs-toggle="collapse" data-bs-target="#accordion-style-01-08"
                                        aria-expanded="false" data-bs-parent="#accordion-style-01" class="collapsed">
                                        <div class="accordion-title mb-0 position-relative text-dark-gray">
                                            <i class="feather icon-feather-plus"></i><span class="fw-500 fs-17">How can
                                                Data Engineering services enhance data security and compliance?</span>
                                        </div>
                                    </a>
                                </div>
                                <div id="accordion-style-01-08" class="accordion-collapse collapse"
                                    data-bs-parent="#accordion-style-01">
                                    <div
                                        class="accordion-body last-paragraph-no-margin border-bottom border-color-light-medium-gray">
                                        <p>Data engineering services include implementing secure data pipelines, encryption
                                            methods, and access controls. These measures ensure that data is protected at
                                            all stages, helping businesses comply with regulations like GDPR and HIPAA.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header border-bottom border-color-light-medium-gray">
                                    <a href="#" data-bs-toggle="collapse" data-bs-target="#accordion-style-01-09"
                                        aria-expanded="false" data-bs-parent="#accordion-style-01" class="collapsed">
                                        <div class="accordion-title mb-0 position-relative text-dark-gray">
                                            <i class="feather icon-feather-plus"></i><span class="fw-500 fs-17">What is
                                                the role of automation in Data Engineering?</span>
                                        </div>
                                    </a>
                                </div>
                                <div id="accordion-style-01-09" class="accordion-collapse collapse"
                                    data-bs-parent="#accordion-style-01">
                                    <div
                                        class="accordion-body last-paragraph-no-margin border-bottom border-color-light-medium-gray">
                                        <p>Automation in data engineering helps streamline repetitive tasks, such as data
                                            ingestion, transformation, and quality checks. This leads to faster data
                                            processing, reduced human error, and increased efficiency in managing complex
                                            data environments.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-header border-bottom border-color-light-medium-gray">
                                    <a href="#" data-bs-toggle="collapse" data-bs-target="#accordion-style-01-10"
                                        aria-expanded="false" data-bs-parent="#accordion-style-01" class="collapsed">
                                        <div class="accordion-title mb-0 position-relative text-dark-gray">
                                            <i class="feather icon-feather-plus"></i><span class="fw-500 fs-17">Why is
                                                Data Quality important in Data Engineering?</span>
                                        </div>
                                    </a>
                                </div>
                                <div id="accordion-style-01-10" class="accordion-collapse collapse"
                                    data-bs-parent="#accordion-style-01">
                                    <div
                                        class="accordion-body last-paragraph-no-margin border-bottom border-color-light-medium-gray">
                                        <p>Data quality is crucial because poor-quality data can lead to inaccurate insights
                                            and misguided business decisions. Data engineering focuses on ensuring data
                                            integrity, consistency, and accuracy, which ultimately drives better outcomes
                                            for businesses.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- end accordion item -->
                        </div>
                    </div>
                </div>

            </div>
        </section>
         <section class="bg-white position-relative z-index-0 sm-pt-0">

            <div class="container-fluid overflow-hidden position-relative sm-pt-40px">

                <div class="row justify-content-center mb-2 sm-mb-3">
                    <div class="col-lg-6 text-center"
                        data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        <span
                            class="ps-25px pe-25px mb-15px text-uppercase text-base-color fs-14 lh-42px fw-700 border-radius-100px bg-gradient-quartz-light-transparent d-inline-block">Get
                            in touch with us</span>
                        <h3 class="text-dark-gray fw-700 ls-minus-1px">How we can help you?</h3>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-xl-6 colmd-6 col-lg-6 col-sm-12">
                        <div class="rs-animation-shape">
                            <div class="images">
                                <img src="{{ asset('images/ui-ux-design/contact-us.svg') }}" class="w-100"
                                    alt="Contact us illustration">
                            </div>
                            <div class="middle-image2">
                                {{-- <img class="dance3" src="assets/images/about/effect-1.png" alt="">  --}}
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-6 col-xl-6 col-lg-6">
                       @include('common.contact-form')
                    </div>
                </div>
            </div>
        </section>
        <!-- end section -->

        <!-- end footer -->
        <!-- start scroll progress -->
        <div class="scroll-progress d-none d-xxl-block">
            <a href="#" class="scroll-top" aria-label="scroll">
                <span class="scroll-text">Scroll</span><span class="scroll-line"><span
                        class="scroll-point"></span></span>
            </a>
        </div>
        <!-- end scroll progress -->


                {{-- Popup Form --}}

        {{-- <div id="call-to-action"
            class="container subscribe-popup contact-form-style-01 position-relative text-center mfp-hide">
            <div class="row g-0 align-items-stretch ">

                <!-- Left Side: Image -->
                <div class="col-lg-6 col-md-12 br-17px">
                    <img src="{{ asset('images/mobile-app/cta.webp') }}" alt="App Promo"
                        class="img-fluid w-100 h-100 object-fit-cover br-17px">
                </div>

                <!-- Right Side: Form -->
                <div class="col-lg-6 col-md-12 bg-white align-items-center bl-17px">
                    <h5 class="text-dark pt-5  pb-1">start your business</h5>
                    <!-- <h3 class="text-dark pt-1  pb-1"><span class="text-blue">Mobile App
                        </span>Development</h3> -->
                    <div class="w-100">

                        <!-- HubSpot form container -->
                        <div id="hubspot-form-container"></div>

                        <!-- HubSpot script -->

                    </div>
                </div>

            </div>
        </div> --}}

        <div id="call-to-action"
            class="container subscribe-popup contact-form-style-01 position-relative text-center mfp-hide">

            <div class="row g-0 bg-white align-items-stretch" style="position: relative; border-radius: 17px;">

                <div class="form-bg"></div>

                <!-- Left Image -->
                <div class="col-lg-6 col-md-12 br-17px" style="z-index: 1;">
                    <div class="form-part1-container">
                        <div>
                            <h1>Let's get you set up.</h1>
                            <p>
                                We specialize in building scalable, secure, and high-performance software solutions that help businesses streamline operations and stay ahead of the competition. Whether you need a custom web application, enterprise system, or mobile solution, our team is ready to deliver excellence at every stage. Share your project requirements with us, and let’s create something exceptional that drives measurable results.
                            </p>
                        </div>

                        <div class="margin-contain">
                            <h1>More than four million businesses around the world.</h1>

                            {{-- swiper --}}

                            <div class="sponsor-slider">
                <div class="slider-track">

                    <!-- ===== SET 1 ===== -->
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum"><img
                                src="{{asset('images/images/ride.webp')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client2.jpg')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client3.jpg')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client4.jpg')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client5.jpg')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client6.jpg')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client7.jpg')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client8.jpg')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client9.jpg')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client10.jpg')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client11.webp')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client16.webp')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client17.png')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client18.png')}}"></div>
                    </div>

                    <!-- ===== SET 2 (DUPLICATE) ===== -->
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum"><img
                                src="{{asset('images/images/ride.webp')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client2.jpg')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client3.jpg')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client4.jpg')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client5.jpg')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client6.jpg')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client7.jpg')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client8.jpg')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client9.jpg')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client10.jpg')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client11.webp')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client16.webp')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client17.png')}}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum  "><img
                                src="{{asset('images/images/client18.png')}}"></div>
                    </div>

                </div>
            </div>

                        </div>

                    </div>
                </div>

                <!-- Right Form -->
                <div class="col-lg-6 col-md-12 align-items-center bl-17px" style="z-index: 1;">

                    <div class="form-part2-container">
                        <h5 class="text-dark pb-1">
                            Start your business
                        </h5>

                        @include('common.contact-form')
                    </div>

                </div>

            </div>

        </div>

        {{-- Popup Form --}}




    </body>

    </html>
@endsection
