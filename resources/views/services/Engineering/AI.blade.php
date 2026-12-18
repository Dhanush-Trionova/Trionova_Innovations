@extends('layouts.app')
@section('title', 'AI Development Company in Chennai | Trionova Innovations')
@section('meta')
    <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-5JZ9G2GT');</script>
<!-- End Google Tag Manager -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="author" content="Trionova Innovations" />
    <meta name="description"
        content="Looking to put AI to work in your business? Trionova Innovations develops Generative AI applications, machine learning solutions, NLP systems and intelligent automation for real business challenges.">

    <meta property="og:description"
        content="Transform your business with AI solutions from Trionova Innovations. We develop AI applications, machine learning models, chatbots, automation tools, and intelligent business solutions. 
">
<meta property="og:site_name" content="Trionova Innovations">
<meta property="og:locale" content="en_US">
<meta name="twitter:image:alt" content="AI Development Company in Chennai">
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="600" />
    <meta property="og:image:type" content="image/webp" />


    <meta property="og:title" content="AI Development Company in Chennai | Trionova Innovations">
    <meta property="og:type" content="website">

    <!-- google fonts preconnect -->
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="AI Development Company in Chennai | Custom AI & ML Solutions – Trionova">
    <meta name="twitter:description"
        content="Transform your business with AI solutions from Trionova Innovations. We develop AI applications, machine learning models, chatbots, automation tools, and intelligent business solutions.">
    <meta name="twitter:image"
        content="{{ asset('images/AI-Development/Leading-Artificial-Intelligence-Development-Company.webp') }}">
    <meta property="og:image"
        content="{{ asset('images/AI-Development/Leading-Artificial-Intelligence-Development-Company.webp') }}">

    <link rel="canonical" href="{{ $canonicalUrl }}" />
    <meta property="og:url" content="{{ $canonicalUrl }}" />
    <meta name="twitter:url" content="{{ $canonicalUrl }}">

    <!-- Schema Block 1: Organization -->
    <script type="application/ld+json"> { "@context": "https://schema.org", "@type": "Organization", "name": "Trionova Innovations", "url": "https://trionova.in", "logo": "https://trionova.in/images/trionova/Logo-blue.png", "description": "Top AI development company in Chennai offering custom AI solutions, Gen AI, ML, NLP development, and AI agent development for enterprises across India.", "address": [ { "@type": "PostalAddress", "streetAddress": "128, 2nd Floor, Second Street, Shanthi Nagar, Chromepet", "addressLocality": "Chennai", "addressRegion": "Tamil Nadu", "postalCode": "600044", "addressCountry": "IN" }, { "@type": "PostalAddress", "streetAddress": "VISTAS, East Coast Road, Thiruvalluvar Nagar, Thiruvanmiyur", "addressLocality": "Chennai", "addressRegion": "Tamil Nadu", "postalCode": "600041", "addressCountry": "IN" } ], "telephone": "+919442132694", "email": "info@trionova.in", "sameAs": [ "https://www.facebook.com/trionovainnovation/", "https://www.linkedin.com/company/trionova-technologies-private-limited/", "https://x.com/TrionovaInno", "https://www.instagram.com/trionova_innovations/" ] } </script>

    <!-- Schema Block 2: LocalBusiness — helps "near me" keyword rank -->
     <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "Trionova Innovations – AI Development Company in Chennai",
  "image": "https://trionova.in/images/AI-Development/Leading-Artificial-Intelligence-Development-Company.webp",
  "url": "https://trionova.in/AI",
  "telephone": "+919442132694",
  "openingHoursSpecification": [
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
      "opens": "09:00",
      "closes": "18:00"
    }
  ]
}
</script>


    <script type="application/ld+json">
{
 "@context": "https://schema.org",
 "@graph":[
  {
   "@type":"Service",
   "name":"Artificial Intelligence Development Company in Chennai",
   "description":"Trionova Innovations provides AI development services including machine learning solutions, predictive analytics, automation, and intelligent business applications.",
   "provider":{
     "@type":"Organization",
     "name":"Trionova Innovations",
     "url":"https://trionova.in"
   },
   "areaServed":{
     "@type":"City",
     "name":"Chennai"
   }
  },
{
  "@type": "Service",
  "name": "AI & Machine Learning Solutions",
  "description": "Custom AI and ML solutions including predictive analytics, NLP, computer vision, and intelligent automation for enterprises.",
  "provider": {
    "@type": "Organization",
    "name": "Trionova Innovations",
    "url": "https://trionova.in"
  },
  "offers": {
    "@type": "Offer",
    "availability": "https://schema.org/InStock"
  }
}
 ]
}
</script>

    <script type="application/ld+json">
{
 "@context": "https://schema.org",
 "@type": "FAQPage",
 "mainEntity": [
  {
   "@type": "Question",
   "name": "How long does it take to build an AI solution?",
   "acceptedAnswer": {
     "@type": "Answer",
     "text": "The timeline to build an AI solution typically ranges from 6 to 8 months, depending on several factors. These include project complexity, team size, the type of AI model used, the quality and availability of data, and integration with existing systems. Smaller proof-of-concept projects may take a few weeks, while enterprise-grade AI platforms usually need more time for testing and deployment."
   }
  },
  {
   "@type": "Question",
   "name": "How much does AI development cost in India?",
   "acceptedAnswer": {
     "@type": "Answer",
     "text": "AI development costs in India usually range between $50,000 and $500,000 (₹40 lakhs to ₹4 crores). The cost depends on factors such as the type of AI solution, development platform, model complexity, project duration, hiring model, and the expertise of the development team. Working with an experienced AI company in India often provides a cost-effective balance between quality and affordability."
   }
  },
  {
   "@type": "Question",
   "name": "Can AI be integrated into my existing business applications?",
   "acceptedAnswer": {
     "@type": "Answer",
     "text": "Yes, AI can be seamlessly integrated into your existing business applications and IT infrastructure. Whether you want to enhance your ERP, CRM, HRMS, or customer-facing apps, AI solutions such as predictive analytics, chatbots, recommendation engines, and fraud detection can be added without disrupting your current operations."
   }
  },
  {
   "@type": "Question",
   "name": "What industries benefit most from AI development in India?",
   "acceptedAnswer": {
     "@type": "Answer",
     "text": "AI is highly versatile and benefits almost every industry. The most common industries adopting AI solutions in India include: Healthcare (predictive diagnostics and patient data analysis), Finance and Banking (fraud detection and risk analysis), Retail and eCommerce (personalized shopping and inventory optimization), Manufacturing (predictive maintenance and quality control), Logistics and Transport (smart routing and fleet management), and Real Estate (property valuation and market insights)."
   }
  },
  {
   "@type": "Question",
   "name": "What are the different types of AI solutions your company builds?",
   "acceptedAnswer": {
     "@type": "Answer",
     "text": "We deliver a wide range of AI-powered solutions tailored to business needs, including: Generative AI (text, image, code automation), NLP and Chatbots (multilingual, contextual, conversational AI), Computer Vision (image recognition, video analysis, biometric systems), AI Agents and Co-Pilots (decision-making and automation tools), Predictive Analytics (forecasting and trend prediction), AI Security Tools (threat detection and anomaly detection), and AI for IoT and Edge AI (real-time data processing on devices)."
   }
  },
  {
   "@type": "Question",
   "name": "How do you ensure the security and compliance of AI solutions?",
   "acceptedAnswer": {
     "@type": "Answer",
     "text": "We follow international security and compliance standards like GDPR, HIPAA, ISO 27001, SOC 2, and PCI-DSS while developing AI solutions. Our security practices include end-to-end encryption, secure data pipelines, continuous threat monitoring, bias detection in AI models, and regular audits and compliance testing. This ensures that your AI solution is not only powerful but also safe and regulation-compliant."
   }
  },
  {
   "@type": "Question",
   "name": "Can AI help improve decision-making in my business?",
   "acceptedAnswer": {
     "@type": "Answer",
     "text": "Absolutely. AI solutions provide data-driven insights by analyzing historical data, spotting hidden trends, and predicting future outcomes. Businesses use AI-powered Business Intelligence (BI) tools, predictive analytics, and NLP dashboards to make smarter, faster, and more reliable decisions."
   }
  },
  {
   "@type": "Question",
   "name": "Do you offer custom AI development or pre-built solutions?",
   "acceptedAnswer": {
     "@type": "Answer",
     "text": "We specialize in custom AI development tailored to your business needs, ensuring that the AI models align with your unique workflows, goals, and datasets. However, we also provide pre-trained AI models and APIs for businesses that want quick deployment without heavy investment."
   }
  },
  {
   "@type": "Question",
   "name": "Why choose an AI development company in India like Trionova?",
   "acceptedAnswer": {
     "@type": "Answer",
     "text": "Choosing an AI development company in India offers a blend of world-class expertise and cost efficiency. At Trionova, we combine 10+ years of IT experience, a team of certified AI engineers, and partnerships with leading cloud providers (AWS, Azure, GCP) to deliver scalable, future-ready solutions that align with global standards — all at competitive pricing compared to North America or Europe."
   }
  },
  {
   "@type": "Question",
   "name": "How do I get started with AI development for my business?",
   "acceptedAnswer": {
     "@type": "Answer",
     "text": "Getting started is simple: define your business goals and the challenges you want AI to solve, consult with our AI experts to evaluate opportunities and create a roadmap, develop a proof of concept (POC) to test feasibility, then scale into a full AI product with continuous improvement. At Trionova, we guide you through every step of the journey — from ideation to deployment and beyond."
   }
  }
 ]
}
</script>

    <script type="application/ld+json">
{
 "@context": "https://schema.org",
 "@type": "BreadcrumbList",
 "itemListElement": [
 {
  "@type": "ListItem",
  "position": 1,
  "name": "Home",
  "item": "https://trionova.in"
 },
 {
  "@type": "ListItem",
  "position": 2,
  "name": "Artificial Intelligence",
  "item": "https://trionova.in/AI"
 }
 ]
}
</script>


    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-17971556460"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'AW-17971556460');
    </script>

@endsection

@section('content')
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5JZ9G2GT"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
    <!-- Banner Section Start -->
    <div class="wrapper-slider rs-banner">
        <div class="swiper main-slider">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="item">
                        <div class="video">
                            <video autoplay loop muted playsinline class="w-full h-full object-cover absolute inset-0"
                                poster="" preload="metadata">
                                <source src="{{ asset('images/mobile-app/banner-ai.mp4') }}"type="video/mp4">
                                Tu navegador no admite la reproducción de video.
                            </video>
                        </div>
                        <div class="container">
                            <div class="parent-text app-chennai ai-banner text-center">
                                <div class="info-text">
                                    <h1 class="title wow pb-3 fadeinup fw-700"><span class="pink-color clr-one ml2">
                                        AI Development Company in Chennai</span>
                                    </h1>
                                    
                                    <!--<div class="desc wow fadeinup text-white pb-4">-->
                                    <!--    Struggling with inefficient workflows, poor data management, security risks, or-->
                                    <!--    customer drop-offs?-->
                                    <!--    Partner with the leading Artificial Intelligence development services to build-->
                                    <!--    future-ready smart solutions. We help businesses automate operations, streamline-->
                                    <!--    data management, enhance security, and deliver superior customer experiences —-->
                                    <!--    driving sustainable growth in today’s digital era.-->
                                    <!--</div>-->

                                    <div class="desc wow fadeinup text-white pb-4">
                                        As a leading AI development company in Chennai, Trionova helps enterprises overcome
                                        inefficient workflows, data silos, and security challenges with intelligent,
                                        precision-built AI systems. As a trusted custom AI solution development company, our
                                        AI/ML development services automate processes, unlock data insights, and deliver
                                        personalized customer experiences — making us the preferred AI service provider in
                                        Chennai for businesses that demand measurable results.
                                    </div>

                                </div>
                                <div class="ai-banner-buttons-section">
                                    <div class="ai-banner-button-grid">
                                        <div class="ai-banner-btn"><img src="{{ asset('images/AI-Development/ml-ai-frameworks-tools-icon.svg') }}"
                                                alt="ML and AI frameworks icon" srcset="" class="pr-10" loading="lazy" decoding="async"> AI-on-Demand
                                        </div>
                                        <div class="ai-banner-btn"> 10+ Years of Industry Experience</div>
                                        <div class="ai-banner-btn"><img src="{{ asset('images/AI-Development/deep-learning-libraries-tools-icon.svg') }}"
                                                alt="Deep learning icon" class="pr-10" loading="lazy" decoding="async">Proud Creators of MindAI Ninja</div>
                                        <div class="ai-banner-btn"><img src="{{ asset('images/AI-Development/generative-ai-tools-icon.svg') }}"
                                                alt="Generative AI icon" class="pr-10" loading="lazy" decoding="async">End-to-End Solutions</div>
                                    </div>
                                </div>

                                <div class="btn-part mt-2">
                                    <a href="#" class="readon text-white lets-talk cta-btn">Schedule a
                                        Free
                                        Consultation</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-pagination"></div>
            </div>
        </div>
    </div>

    <section class="ai-home ai-setion-bg-1  pt-50 pb-50">

        <div class="users-color-container ai-item">
            <span class="item" style="--i: 1"></span>
            <img class="item" src="{{ asset('images/AI-Development/3.webp') }}" style="--i: 2"
                alt="AI development company in Chennai building custom machine learning solutions" / loading="lazy" decoding="async">

            <span class="item" style="--i: 3"></span>
            <img class="item" src="{{ asset('images/AI-Development/5.webp') }}" style="--i: 4"
                alt="Top AI development agency team working on enterprise AI projects in Chennai" / loading="lazy" decoding="async">

            <img class="item" src="{{ asset('images/AI-Development/2.webp') }}" style="--i: 10"
                alt="Generative AI development services by top AI companies in Chennai" / loading="lazy" decoding="async">
            <span class="item" style="--i: 11"></span>

            <img class="item" src="{{ asset('images/AI-Development/6.webp') }}" style="--i: 12"
                alt="Custom AI solution development for healthcare and fintech industries" / loading="lazy" decoding="async">
            <span class="item" style="--i: 5"></span>

            <span class="item" style="--i: 9"></span>
            <img class="item" src="{{ asset('images/AI-Development/4.webp') }}" style="--i: 8"
                alt="AI ML development company delivering intelligent automation solutions" / loading="lazy" decoding="async">
            <span class="item" style="--i: 7"></span>
            <img class="item" src="{{ asset('images/AI-Development/1.webp') }}" style="--i: 6"
                alt="AI service provider in Chennai integrating AI into enterprise workflows" / loading="lazy" decoding="async">
        </div>
        <div class="ai-description sec-title2">
            <h2 class="ai-title text-white title">
                <span class="gradient-text">AI-Powered Solutions Built for the Future </span> by a Trusted AI Development
                Agency
            </h2>
            <p class="paragraph modern-step-desc">
                With over 10 years of industry expertise and countless successful enterprise deployments, we design
                AI-driven products that grow and adapt alongside your business.
            </p>
            <p class="modern-step-desc">Our capabilities include: </p>
            <ul class="flutter-canada-ul pb-2 modern-step-desc">
                <li><i class="fa fa-check-circle"></i> Enterprise AI Applications – Enhancing business intelligence and
                    accelerating performance. </li>
                <li><i class="fa fa-check-circle"></i> Advanced BI, ML & NLP Systems – Powering smarter, data-driven
                    decision-making. </li>
                <li><i class="fa fa-check-circle"></i> Seamless AI Integrations – Streamlining platforms, workflows, and
                    operations. </li>
                <li><i class="fa fa-check-circle"></i> AI Security & Threat Detection – Protecting systems with adaptive
                    defense tools. </li>
                <li><i class="fa fa-check-circle"></i> Scalable Cloud & Automation Solutions – Ensuring flexibility,
                    reliability, and long-term growth. </li>

            </ul>
            <p>Transform your business with future-ready AI solutions that deliver measurable impact</p>


        </div>
    </section>

    <section class="about-ai  card-container pt-50 pb-50" id="about">

        <div class="container">
            <div class="about-text sec-title2">
                <h2 class="ai-title title">
                    Leading <span class="gradient-text"> AI/ML Development Company & AI Solution Development </span>
                    Company in Chennai
                </h2>
                <!--<p>According to recent studies, businesses that adopt AI-driven strategies experience up to 20% higher-->
                <!--    revenue-->
                <!--    growth compared to those relying on traditional methods. By aligning operations with evolving market-->
                <!--    trends,-->
                <!--    Artificial Intelligence empowers organizations to make smarter, data-driven decisions. </p>-->
                <!--<p>At Trionova Innovations, we help enterprises embrace innovation and gain a competitive edge through-->
                <!--    cutting-edge AI development services. From automation to personalization, our solutions enable-->
                <!--    businesses to-->
                <!--    scale efficiently, optimize resources, and enhance customer experiences. </p>-->

                <p>
                    Artificial Intelligence enables organizations to analyze data intelligently, automate operations, and
                    respond faster to market changes. As one of the top AI companies in Chennai, Trionova Innovations
                    designs and implements custom AI solution development tailored to enterprise needs. Our AI/ML
                    development services help businesses scale efficiently, optimize resources, and strengthen competitive
                    positioning — making us the preferred AI service provider in Chennai and a trusted AI development firm
                    for enterprises across India.
                </p>


                <!--<ul class="flutter-canada-ul pb-2">-->
                <!--    <li><i class="fa fa-check-circle"></i>Automate Tasks for Higher Efficiency </li>-->
                <!--    <li><i class="fa fa-check-circle"></i> Boost Brand Loyalty with Personalized Experiences </li>-->
                <!--    <li><i class="fa fa-check-circle"></i> Optimize Resources for Maximum ROI </li>-->
                <!--    <li><i class="fa fa-check-circle"></i>Lower Costs with Predictive Maintenance </li>-->
                <!--    <li><i class="fa fa-check-circle"></i> Enable Smarter, Data-Driven Decisions </li>-->
                <!--</ul>-->

                <ul class="flutter-canada-ul pb-2">
                    <li><i class="fa fa-check-circle"></i>Automate Tasks for Higher Efficiency</li>
                    <li><i class="fa fa-check-circle"></i>Boost Brand Loyalty with Personalized Experiences</li>
                    <li><i class="fa fa-check-circle"></i>Optimize Resources for Maximum ROI</li>
                    <li><i class="fa fa-check-circle"></i>Lower Costs with Predictive Maintenance</li>
                    <li><i class="fa fa-check-circle"></i>Enable Smarter, Data-Driven Decisions</li>
                </ul>

            </div>
            <div class="about-img">
                <img src="{{ asset('images/AI-Development/Leading-Artificial-Intelligence-Development-Company.webp') }}"
                    alt="Leading AI development company in Chennai — Trionova Innovations" loading="lazy" decoding="async">
            </div>
        </div>

    </section>


    <section class="ai-setion-bg-1 ai-cards pt-50 pb-50" id="card-container">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="text-center sec-title2">
                        <h2 class="text-white title">End-to-End <span class="gradient-text"> Custom AI Solution
                                Development Services
                            </span>— Leading AI Development Agency in Chennai</h2>

                        <p class="text-white">
                            At Trionova Innovations, we deliver scalable AI solutions built around your business goals. As a
                            trusted custom AI solution development company and AI development agency in Chennai, our
                            expertise helps Indian enterprises automate processes, improve efficiency, and gain measurable
                            competitive advantage through intelligent technology.
                        </p>

                    </div>
                </div>
            </div>
        </div>

        <!-- Swiper CSS -->

        <div class="swiper ai-slider">
            <div class="swiper-wrapper">
                <!-- Slide 1 -->
                <div class="swiper-slide">
                    <div class="card" data-tilt>
                        <div class="content">
                            <img src="{{ asset('images/AI-Development/AI-Product-Development.webp') }}"
                                alt="AI Product Development" / loading="lazy" decoding="async">
                            <h3>AI Product Development</h3>
                            <p>
                                Build AI-powered products that evolve with your business.

                                AI Assistants & Co-Pilots – Enhance productivity and user experiences.

                                Predictive Analytics Platforms – Identify trends, optimize operations, and make data-backed
                                decisions.
                            </p>

                        </div>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="swiper-slide">
                    <div class="card" data-tilt>
                        <div class="content">
                            <img src="{{ asset('images/AI-Development/Generative-AI-Development.webp') }}"
                                alt="Generative AI development" / loading="lazy" decoding="async">
                            <h3>Generative AI Development</h3>
                            <p>
                                Unlock creativity with AI-powered content and code generation.

                                Content & Code Automation – Speed up development and creative workflows.

                                Prompt Engineering & Optimization – Design smarter prompts for better AI output.
                            </p>

                        </div>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="swiper-slide">
                    <div class="card" data-tilt>
                        <div class="content">
                            <img src="{{ asset('images/AI-Development/AI-agent-development.webp') }}"
                                alt="AI Agent Development" / loading="lazy" decoding="async">
                            <h3>AI Agent Development</h3>
                            <p>
                                Develop autonomous AI systems that think, act, and learn.

                                Decision-Making Agents – Handle complex tasks in real time.

                                Self-Optimizing Systems – Improve continuously through adaptive learning.
                            </p>

                        </div>
                    </div>
                </div>
                <!-- Slide 4 -->
                <div class="swiper-slide">
                    <div class="card" data-tilt>
                        <div class="content">
                            <img src="{{ asset('images/AI-Development/AI-Assistance-and-chatbots.webp') }}"
                                alt="AI assistance and chatbots" / loading="lazy" decoding="async">
                            <h3>Smart Assistants & Chatbots</h3>
                            <p>
                                Create AI-driven assistants for natural, meaningful conversations.

                                Chatbot Development – Engage customers with intelligent dialogue.

                                Multilingual NLP Chatbots – Connect globally with multi-language support.
                            </p>

                        </div>
                    </div>
                </div>
                <!-- Slide 5 -->
                <div class="swiper-slide">
                    <div class="card" data-tilt>
                        <div class="content">
                            <img src="{{ asset('images/AI-Development/AI-Integration.webp') }}" alt="AI Integration" / loading="lazy" decoding="async">
                            <h3>AI Integration</h3>
                            <p>
                                Seamlessly bring AI into your existing systems and platforms.

                                API Development & Integration – Add AI features with reliable APIs.

                                Legacy System Enhancement – Modernize older systems with AI intelligence.
                            </p>

                        </div>
                    </div>
                </div>
                <!-- Slide 6 -->
                <div class="swiper-slide">
                    <div class="card" data-tilt>
                        <div class="content">
                            <img src="{{ asset('images/AI-Development/Ai-Security.webp') }}" alt="AI Security" / loading="lazy" decoding="async">
                            <h3>AI Security</h3>
                            <p>
                                Protect your business with AI-powered threat detection and automation.

                                Threat Detection & Response – Identify and neutralize risks instantly.

                                Anomaly Detection – Spot unusual patterns before they become threats.
                            </p>

                        </div>
                    </div>
                </div>
                <!-- Slide 7 -->
                <div class="swiper-slide">
                    <div class="card" data-tilt>
                        <div class="content">
                            <img src="{{ asset('images/AI-Development/AI-Enhanced-Design.webp') }}"
                                alt="AI Enhanced Design" / loading="lazy" decoding="async">
                            <h3>AI-Enhanced Design</h3>
                            <p>
                                Accelerate creativity with AI-driven design automation.

                                AI UI/UX Tools – Deliver smarter, user-friendly experiences.

                                Image & Layout Generation – Generate designs that adapt to your needs.
                            </p>

                        </div>
                    </div>
                </div>
                <!-- Slide 8-->
                <div class="swiper-slide">
                    <div class="card" data-tilt>
                        <div class="content">
                            <img src="{{ asset('images/AI-Development/AIOPS.webp') }}" alt="AIOps for IT Operations" / loading="lazy" decoding="async">
                            <h3>AIOps (AI for IT Operations)</h3>
                            <p>
                                Optimize IT operations with real-time AI insights.

                                Event Correlation & Noise Reduction – Simplify data for better clarity.

                                Predictive Incident Management – Prevent issues before they happen.
                            </p>

                        </div>
                    </div>
                </div>
                <!-- Slide 9 -->
                <div class="swiper-slide">
                    <div class="card" data-tilt>
                        <div class="content">
                            <img src="{{ asset('images/AI-Development/AI-as-sevice.webp') }}" alt="AI as a Service" / loading="lazy" decoding="async">
                            <h3>AI-as-a-Service (AIaaS)</h3>
                            <p>
                                Access AI without heavy infrastructure costs.

                                Pre-Trained Model APIs – Plug into ready-to-use AI models.

                                Custom Model Hosting – Deploy and scale AI securely in the cloud.
                            </p>

                        </div>
                    </div>
                </div>
                <!-- Slide 10 -->
                <div class="swiper-slide">
                    <div class="card" data-tilt>
                        <div class="content">
                            <img src="{{ asset('images/AI-Development/Automation-Solutions.webp') }}"
                                alt="Automation Solutions" / loading="lazy" decoding="async">
                            <h3>Automation Solutions</h3>
                            <p>
                                Eliminate repetitive tasks and improve efficiency.

                                Robotic Process Automation (RPA) – Automate routine workflows.

                                Business Workflow Automation – Streamline operations end-to-end.
                            </p>

                        </div>
                    </div>
                </div>
                <!-- Slide 11 -->
                <div class="swiper-slide">
                    <div class="card" data-tilt>
                        <div class="content">
                            <img src="{{ asset('images/AI-Development/AI-Predictive-Modeling.webp') }}"
                                alt="AI Predictive Modeling" / loading="lazy" decoding="async">
                            <h3>Predictive Modeling</h3>
                            <p>
                                Turn data into foresight with predictive AI.

                                Time-Series Forecasting – Anticipate trends and future outcomes.

                                Risk & Behavior Prediction – Predict customer actions and minimize risks.
                            </p>

                        </div>
                    </div>
                </div>

                <!-- Repeat same structure for other slides -->
            </div>

            <div class="swiper-pagination ai-slider-pagination"></div>

        </div>
    </section>
    <section class="sticky-container-section card-container pt-50 pb-50">
        <div class="container">
            <div class="row">
                <!-- Left Column: Sticky Content -->
                <div class="col-lg-6">
                    <div class="sticky-spacer"></div>

                    <div class="sticky-content sec-title2">
                        <h2 class="ai-title title">
                            Tailored <span class="gradient-text"> AI Solutions for Every Industry </span> — From the Top AI
                            Companies in Chennai
                        </h2>
                        <!--<p>At Trionova Innovations, we design AI capabilities customized to your industry and business-->
                        <!--    vision. Our focus is on enhancing customer experiences, streamlining operations, and integrating-->
                        <!--    technology seamlessly for maximum impact. No matter your sector, we work hand-in-hand with your-->
                        <!--    teams to deliver solutions that drive measurable results. </p>-->

                        <p>At Trionova Innovations, we develop AI solutions aligned with your industry requirements and
                            vision. Our focus is on improving customer experiences, streamlining operations, and integrating
                            technology seamlessly into your processes. No matter your sector, we work hand-in-hand with your
                            teams to deliver solutions that drive measurable results.</p>

                        <ul class="list-unstyled">
                            <li><i class="fa-solid fa-check text-primary"></i> Custom App Development</li>
                            <li><i class="fa-solid fa-check text-primary"></i> Cross-Platform Expertise</li>
                            <li><i class="fa-solid fa-check text-primary"></i> Agile Development Process</li>
                            <li><i class="fa-solid fa-check text-primary"></i> Post-Launch Support</li>
                        </ul>
                    </div>
                </div>

                <!-- Right Column: Normal Page Scroll -->
                <div class="col-lg-6 content-hover">
                    <div class="scrollable-content">
                        <div class="faq-section content-block mb-4">
                            <div class="accordion ai-accordion modern-accordion" id="industryAccordion">
                                @php
                                    $industries = [
                                        [
                                            'id' => 'healthcare',
                                            'title' => 'Healthcare',
                                            'icon' => 'fa-heart-pulse',
                                            'items' => [
                                                'Predictive Diagnostics Platforms',
                                                'AI-Driven Patient Data Analysis',
                                                'Workflow Automation Tools',
                                            ],
                                        ],
                                        [
                                            'id' => 'retail',
                                            'title' => 'Retail',
                                            'icon' => 'fa-store',
                                            'items' => [
                                                'Personalized Shopping Experiences',
                                                'AI-Enabled Inventory Optimization',
                                                'Smart Customer Engagement Systems',
                                            ],
                                        ],
                                        [
                                            'id' => 'ecommerce',
                                            'title' => 'E-Commerce',
                                            'icon' => 'fa-cart-shopping',
                                            'items' => [
                                                'Recommendation Engines',
                                                'Predictive Sales Forecasting',
                                                'AI-Powered Customer Support',
                                            ],
                                        ],
                                        [
                                            'id' => 'manufacturing',
                                            'title' => 'Manufacturing',
                                            'icon' => 'fa-industry',
                                            'items' => [
                                                'Predictive Maintenance Solutions',
                                                'AI-Based Production Optimization',
                                                'Intelligent Quality Control Tools',
                                            ],
                                        ],
                                        [
                                            'id' => 'automotive',
                                            'title' => 'Automotive',
                                            'icon' => 'fa-car',
                                            'items' => [
                                                'Autonomous Driving Technologies',
                                                'Real-Time Road Condition Monitoring',
                                                'Smart AI-Powered Navigation',
                                            ],
                                        ],
                                        [
                                            'id' => 'fintech',
                                            'title' => 'FinTech',
                                            'icon' => 'fa-coins',
                                            'items' => [
                                                'Fraud Detection Systems',
                                                'Market Trend Forecasting Algorithms',
                                                'Personalized Financial Experience Platforms',
                                            ],
                                        ],
                                        [
                                            'id' => 'banking',
                                            'title' => 'Banking',
                                            'icon' => 'fa-building-columns',
                                            'items' => [
                                                'Transaction Automation Software',
                                                'AI-Powered Risk Assessment',
                                                'Intelligent Customer Service Tools',
                                            ],
                                        ],
                                        [
                                            'id' => 'insurance',
                                            'title' => 'Insurance',
                                            'icon' => 'fa-shield-halved',
                                            'items' => [
                                                'Automated Claims Processing',
                                                'AI Fraud Detection',
                                                'Smart Policy Management Systems',
                                            ],
                                        ],
                                        [
                                            'id' => 'lending',
                                            'title' => 'Lending',
                                            'icon' => 'fa-hand-holding-dollar',
                                            'items' => [
                                                'AI Credit Scoring Models',
                                                'Loan Automation Solutions',
                                                'Personalized Lending Experiences',
                                            ],
                                        ],
                                        [
                                            'id' => 'payments',
                                            'title' => 'Payments',
                                            'icon' => 'fa-credit-card',
                                            'items' => [
                                                'Secure AI-Driven Transactions',
                                                'Fraud Detection & Prevention Platforms',
                                                'Optimized Payment Routing Systems',
                                            ],
                                        ],
                                        [
                                            'id' => 'energy',
                                            'title' => 'Energy',
                                            'icon' => 'fa-bolt',
                                            'items' => [
                                                'Real-Time Consumption Monitoring',
                                                'Predictive Maintenance for Assets',
                                                'Intelligent Energy Optimization',
                                            ],
                                        ],
                                        [
                                            'id' => 'logistics',
                                            'title' => 'Logistics',
                                            'icon' => 'fa-truck-fast',
                                            'items' => [
                                                'AI Fleet Tracking Systems',
                                                'Smart Route Optimization',
                                                'Predictive Logistics Planning',
                                            ],
                                        ],
                                        [
                                            'id' => 'transportation',
                                            'title' => 'Transportation',
                                            'icon' => 'fa-bus-simple',
                                            'items' => [
                                                'AI-Powered Transportation Management',
                                                'Mobility-as-a-Service (MaaS) Platforms',
                                                'Ride-Sharing & Carpooling Solutions',
                                            ],
                                        ],
                                        [
                                            'id' => 'restaurants',
                                            'title' => 'Restaurants',
                                            'icon' => 'fa-utensils',
                                            'items' => [
                                                'Personalized Menu Creation Software',
                                                'Smart Order Management Systems',
                                                'Inventory Forecasting with AI',
                                            ],
                                        ],
                                        [
                                            'id' => 'ottmedia',
                                            'title' => 'OTT & Media',
                                            'icon' => 'fa-tv',
                                            'items' => [
                                                'Personalized Content Recommendations',
                                                'Smart Viewing Experience Engines',
                                                'Real-Time Audience Analytics',
                                            ],
                                        ],
                                        [
                                            'id' => 'realestate',
                                            'title' => 'Real Estate',
                                            'icon' => 'fa-building',
                                            'items' => [
                                                'Market Intelligence Platforms',
                                                'AI-Powered Property Management',
                                                'Smart Property Valuation Tools',
                                            ],
                                        ],
                                    ];
                                @endphp

                                @foreach ($industries as $index => $industry)
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="heading-{{ $industry['id'] }}">
                                            <button class="accordion-button{{ $index !== 0 ? ' collapsed' : '' }}"
                                                type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapse-{{ $industry['id'] }}"
                                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                                aria-controls="collapse-{{ $industry['id'] }}">
                                                <span class="industry-icon">
                                                    <i class="fa-solid {{ $industry['icon'] }}"></i>
                                                </span>
                                                <span class="industry-title">{{ $industry['title'] }}</span>
                                            </button>
                                        </h2>
                                        <div id="collapse-{{ $industry['id'] }}"
                                            class="accordion-collapse collapse{{ $index === 0 ? ' show' : '' }}"
                                            aria-labelledby="heading-{{ $industry['id'] }}"
                                            data-bs-parent="#industryAccordion">
                                            <div class="accordion-body">
                                                <ul class="list-unstyled">
                                                    @foreach ($industry['items'] as $item)
                                                        <li>
                                                            <i class="fa-solid fa-circle-check text-gradient"></i>
                                                            {{ $item }}
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>


                        </div>

                        <!-- repeat blocks as needed -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class=" ai-setion-bg-1 pt-50 pb-50 ">
        <div class="container">
            <div class="row justify-content-center mb-4">
                <div class="col-lg-10 text-center sec-title2">

                    <h2 class="ai-title text-white title mb-3">
                        <span class="gradient-text">Custom AI Solution Development by a Proven AI Development Firm </span>—
                        Built for Your Business
                    </h2>


                    <div class="desc text-white mb-4">
                        We are a full-service AI development firm and custom AI solution development company delivering
                        solutions aligned with your infrastructure, operational goals, and long-term growth strategy. Every
                        AI implementation we build — whether for healthcare, fintech, retail, or logistics — focuses on
                        performance, scalability, and measurable real-world results.
                    </div>

                </div>
            </div>
            <!-- Slider Start -->
            <div class="ai-feature-slider swiper mb-5" style="max-width: 1100px;">
                <div class="swiper-wrapper">
                    <!-- Slide 1 -->
                    <div class="swiper-slide">
                        <div class="row align-items-center d-flex g-4 ai-feature-slide-box" style="min-width: 0;">
                            <div class="col-md-6">
                                <img src="{{ asset('images/AI-Development/Creative-AI-Approach.webp') }}"
                                    alt="AI Creative Approach" class="img-fluid rounded-4 shadow-lg w-100"
                                    style="min-height:260px;object-fit:cover;" loading="lazy" decoding="async">
                            </div>
                            <div class="col-md-6">
                                <div class="p-4">
                                    <h3 class="ai-title text-white mb-3 title">
                                        <span class="gradient-text">Our Creative AI Approach</span>
                                    </h3>
                                    <div class="desc text-white mb-4">
                                        We blend design thinking with deep tech expertise, turning your boldest ideas into
                                        intelligent, future-ready solutions.
                                    </div>
                                    <a href="#"
                                        class="readon text-white lets-talk cta-btn mt-3 fw-bold px-5 py-3 rounded-pill"
                                        style="background: linear-gradient(90deg, #6a82fb 0%, #fc5c7d 100%); border: none;">
                                        Kickstart Your AI Journey
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Slide 2 -->
                    <div class="swiper-slide">
                        <div class="row align-items-center g-4 d-flex flex-md-row-reverse ai-feature-slide-box"
                            style="min-width: 0;">
                            <div class="col-md-6">
                                <img src="{{ asset('images/AI-Development/Seamless-AI-Integration.webp') }}"
                                    alt="AI Integration" class="img-fluid rounded-4 shadow-lg w-100"
                                    style="min-height:260px;object-fit:cover;" loading="lazy" decoding="async">
                            </div>
                            <div class="col-md-6">
                                <div class="p-4">
                                    <h3 class="ai-title text-white mb-3 title">
                                        <span class="gradient-text">Seamless AI Integration</span>
                                    </h3>
                                    <div class="desc text-white mb-4">
                                        Integrate AI into your business with zero disruption. Our experts ensure smooth
                                        deployment, robust security, and scalable performance, so your AI grows with you.
                                    </div>
                                    <a href="#"
                                        class="readon text-white lets-talk cta-btn mt-3 fw-bold px-5 py-3 rounded-pill"
                                        style="background: linear-gradient(90deg, #6a82fb 0%, #fc5c7d 100%); border: none;">
                                        Discover AI Solutions
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Slide 3 -->
                    <div class="swiper-slide">
                        <div class="row align-items-center d-flex g-4 ai-feature-slide-box" style="min-width: 0;">
                            <div class="col-md-6">
                                <img src="{{ asset('images/AI-Development/AI-that-Drives-Growth.webp') }}"
                                    alt="AI for Growth" class="img-fluid rounded-4 shadow-lg w-100"
                                    style="min-height:260px;object-fit:cover;" loading="lazy" decoding="async">
                            </div>
                            <div class="col-md-6">
                                <div class="p-4">
                                    <h3 class="ai-title text-white mb-3 title">
                                        <span class="gradient-text">AI That Drives Growth</span>
                                    </h3>
                                    <div class="desc text-white mb-4">
                                        Unlock new revenue streams, automate operations, and deliver personalized
                                        experiences. Our AI solutions are engineered for measurable business impact.
                                    </div>
                                    <a href="#"
                                        class="readon text-white lets-talk cta-btn mt-3 fw-bold px-5 py-3 rounded-pill"
                                        style="background: linear-gradient(90deg, #6a82fb 0%, #fc5c7d 100%); border: none;">
                                        Start Growing with AI
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Slider Navigation -->
                <div class="d-flex justify-content-center mt-4">
                    <button class="ai-feature-prev btn btn-light rounded-circle mx-2 shadow"><i
                            class="fa fa-chevron-left"></i></button>
                    <button class="ai-feature-next btn btn-light rounded-circle mx-2 shadow"><i
                            class="fa fa-chevron-right"></i></button>
                </div>
            </div>
            <!-- Slider End -->
        </div>
        <style>
            .ai-feature-slider {
                width: 100%;
                max-width: 1100px;
                margin-left: auto;
                margin-right: auto;
            }

            .ai-feature-slider .swiper-slide {
                background: transparent;
            }

            .ai-feature-slide-box {
                background: rgba(255, 255, 255, 0.07);
                border: 1.5px solid rgba(255, 255, 255, 0.18);
                border-radius: 1.5rem;
                box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.13);
                transition: box-shadow 0.18s, border 0.18s, background 0.18s;
            }

            .ai-feature-slide-box:hover {
                box-shadow: 0 12px 40px 0 rgba(106, 130, 251, 0.18), 0 2px 8px 0 rgba(252, 92, 125, 0.10);
                border: 1.5px solid rgba(106, 130, 251, 0.18);
                background: linear-gradient(120deg, rgba(106, 130, 251, 0.10) 60%, rgba(252, 92, 125, 0.10) 100%);
            }

            .ai-feature-slider .swiper-slide .row {
                border-radius: 50px min-height: 320px;
            }

            .ai-feature-slider .ai-title {
                font-size: 1.7rem;
                letter-spacing: 0.5px;
            }

            .ai-feature-slider .desc {
                font-size: 1.08rem;
                opacity: 0.92;
            }

            .ai-feature-slider .cta-btn {
                font-size: 1.08rem;
                box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.10);
            }

            .ai-feature-slider .btn-light {
                background: rgba(255, 255, 255, 0.85);
                color: #6a82fb;
                border: 1.5px solid rgba(106, 130, 251, 0.13);
                width: 44px;
                height: 44px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.2rem;
                transition: background 0.18s, color 0.18s, border 0.18s;
                box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.10);
            }

            .ai-feature-slider .btn-light:hover {
                background: linear-gradient(90deg, #6a82fb 0%, #fc5c7d 100%);
                color: #fff;
                border: 1.5px solid rgba(252, 92, 125, 0.18);
            }

            @media (max-width: 991.98px) {
                .ai-feature-slider {
                    max-width: 100%;
                }

                .ai-feature-slider .row {
                    flex-direction: column !important;
                }

                .ai-feature-slider .col-md-4,
                .ai-feature-slider .col-md-6 {
                    max-width: 100% !important;
                }

                .ai-feature-slide-box {
                    border-radius: 1rem;
                    min-height: unset;
                }
            }
        </style>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                if (typeof Swiper !== 'undefined') {
                    new Swiper('.ai-feature-slider', {
                        slidesPerView: 1,
                        spaceBetween: 30,
                        loop: true,
                        navigation: {
                            nextEl: '.ai-feature-next',
                            prevEl: '.ai-feature-prev',
                        },
                        // autoplay: {
                        //     delay: 6000,
                        //     disableOnInteraction: false,
                        // },
                        effect: 'slide',
                    });
                }
            });
        </script>
        <style>
            .ai-feature-card {
                background: linear-gradient(120deg, rgba(34, 40, 49, 0.38) 80%, rgba(252, 92, 125, 0.13) 100%);
                border: 1.5px solid rgba(255, 255, 255, 0.18);
                min-height: 260px;
                transition: transform 0.18s, box-shadow 0.18s;
            }

            .ai-feature-card:hover {
                transform: translateY(-8px) scale(1.04);
                box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.18);
                background: linear-gradient(120deg, #6a82fb 60%, #fc5c7d 100%);
            }

            .ai-feature-icon {
                background: rgba(255, 255, 255, 0.13);
                border-radius: 50%;
                width: 56px;
                height: 56px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 0.5rem;
            }

            .ai-feature-title {
                font-size: 1.1rem;
                letter-spacing: 0.5px;
            }

            .ai-feature-desc {
                color: #e0e0e0;
                opacity: 0.85;
            }

            @media (max-width: 991.98px) {
                .ai-feature-card {
                    min-height: unset;
                    margin-bottom: 1.5rem;
                }
            }
        </style>
    </section>

    <section class="card-container  ai-cards pt-50 pb-50" id="card-container">
        <div class="container">
            <div class="row g-3">
                <div class="col-lg-12">
                    <div class="text-center sticky-content bg-sticky-blue sec-title2">
                        <!--<h2 class="text-white title">The Compliance <span class="gradient-text"> Framework Powering-->
                        <!--    </span> Every AI Solution We Deliver</h2>-->

                        <h2 class="text-white title">The Compliance <span class="gradient-text">Framework</span> Behind
                            Every AI Solution</h2>

                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="text-center sticky-content">

                        <!--<p class="text-white">-->
                        <!--    At Trionova Innovations, compliance isn’t an afterthought — it’s the foundation of every AI-->
                        <!--    product we build. Our AI applications and platforms are engineered to meet strict global-->
                        <!--    security, privacy, and quality standards, ensuring trust, transparency, and long-term-->
                        <!--    performance.-->
                        <!--</p>-->
                        <!--<p class="text-white">Backed by ISO 9001 and ISO/IEC 27001 certifications and partnerships with-->
                        <!--    AWS, Azure, and Google Cloud, we guarantee that every AI solution we deliver is secure,-->
                        <!--    scalable, and compliant with industry best practices. </p>-->

                        <p class="text-white">
                            At Trionova Innovations, compliance is built into every AI system we develop. Our solutions are
                            engineered to meet global security, privacy, and quality standards, ensuring transparency,
                            reliability, and long-term performance.
                        </p>
                        <p class="text-white">With ISO 9001 and ISO/IEC 27001 certifications, and strategic partnerships
                            with AWS, Azure, and Google Cloud, we deliver AI platforms that are secure, scalable, and
                            aligned with industry best practices.</p>

                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="scrollable-content">
                        <div
                            class="row g-0 align-items-stretch compliance-book-ui mb-4 p-0 rounded-4 shadow-lg glass-bg overflow-hidden">
                            <!-- Left: Compliance List (like left page) -->
                            <div
                                class="col-md-6 d-flex flex-column justify-content-between p-4 border-end border-white-10 book-left-bg">
                                <div class="compliance-section mb-4">
                                    <h2 class="compliance-title fw-bold mb-3">
                                        <span class="compliance-gradient-text">AI Development Compliances We Follow</span>
                                    </h2>
                                    <div class="compliance-list-book">
                                        <div class="compliance-book-item mb-4">
                                            <div class="compliance-book-label">
                                                <i class="fa fa-check-circle text-primary me-2"></i>
                                                General Data Protection Regulation (GDPR)
                                            </div>

                                        </div>
                                        <div class="compliance-book-item mb-4">
                                            <div class="compliance-book-label">
                                                <i class="fa fa-check-circle text-primary me-2"></i>
                                                ISO/IEC 27001 Information Security Management
                                            </div>

                                        </div>
                                        <div class="compliance-book-item mb-4">
                                            <div class="compliance-book-label">
                                                <i class="fa fa-check-circle text-primary me-2"></i>
                                                Payment Card Industry Data Security Standard (PCI-DSS)
                                            </div>

                                        </div>
                                        <div class="compliance-book-item mb-4">
                                            <div class="compliance-book-label">
                                                <i class="fa fa-check-circle text-primary me-2"></i>
                                                Service Organization Control 2 (SOC 2)
                                            </div>

                                        </div>
                                        <div class="compliance-book-item mb-4">
                                            <div class="compliance-book-label">
                                                <i class="fa fa-check-circle text-primary me-2"></i>
                                                California Consumer Privacy Act ( CCPA)
                                            </div>

                                        </div>
                                        <div class="compliance-book-item mb-4">
                                            <div class="compliance-book-label">
                                                <i class="fa fa-check-circle text-primary me-2"></i>
                                                Health Insurance Portability and Accountability Act (HIPAA)
                                            </div>

                                        </div>
                                        <div class="compliance-book-item mb-4">
                                            <div class="compliance-book-label">
                                                <i class="fa fa-check-circle text-primary me-2"></i>
                                                Federal Information Security Management Act (FISMA)
                                            </div>

                                        </div>
                                        <div class="compliance-book-item mb-4">
                                            <div class="compliance-book-label">
                                                <i class="fa fa-check-circle text-primary me-2"></i>
                                                AI Ethics Guidelines ( OECD, EU)
                                            </div>

                                        </div>
                                        <div class="compliance-book-item">
                                            <div class="compliance-book-label">
                                                <i class="fa fa-check-circle text-primary me-2"></i>
                                                Data Protection Act ( DPA 2018)
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Right: Industry Standards (like right page) -->
                            <div class="col-md-6 d-flex flex-column justify-content-between p-4 book-right-bg">
                                <div class="compliance-section">
                                    <h2 class="compliance-title fw-bold mb-3">
                                        <span class="compliance-gradient-text">AI Industry Standards We Adhere To</span>
                                    </h2>
                                    <div class="compliance-list-book">
                                        <div class="compliance-book-item mb-4">
                                            <div class="compliance-book-label">
                                                <i class="fa fa-certificate text-primary me-2"></i>
                                                ISO/IEC 9001 Quality Management Systems
                                            </div>

                                        </div>
                                        <div class="compliance-book-item mb-4">
                                            <div class="compliance-book-label">
                                                <i class="fa fa-certificate text-primary me-2"></i>
                                                Explainable AI (XAI) Practices
                                            </div>

                                        </div>
                                        <div class="compliance-book-item mb-4">
                                            <div class="compliance-book-label">
                                                <i class="fa fa-certificate text-primary me-2"></i>
                                                AI Model Transparency & Interpretability Standards
                                            </div>

                                        </div>
                                        <div class="compliance-book-item mb-4">
                                            <div class="compliance-book-label">
                                                <i class="fa fa-certificate text-primary me-2"></i>
                                                Algorithm Testing & Validation Guidelines
                                            </div>

                                        </div>
                                        <div class="compliance-book-item mb-4">
                                            <div class="compliance-book-label">
                                                <i class="fa fa-certificate text-primary me-2"></i>
                                                Model Training & Evaluation Frameworks
                                            </div>

                                        </div>
                                        <div class="compliance-book-item mb-4">
                                            <div class="compliance-book-label">
                                                <i class="fa fa-certificate text-primary me-2"></i>
                                                AI Model Governance & Lifecycle Management
                                            </div>

                                        </div>
                                        <div class="compliance-book-item mb-4">
                                            <div class="compliance-book-label">
                                                <i class="fa fa-certificate text-primary me-2"></i>
                                                Edge AI Development Guidelines
                                            </div>

                                        </div>
                                        <div class="compliance-book-item mb-4">
                                            <div class="compliance-book-label">
                                                <i class="fa fa-certificate text-primary me-2"></i>
                                                NIST AI Risk Management Framework
                                            </div>

                                        </div>
                                        <div class="compliance-book-item">
                                            <div class="compliance-book-label">
                                                <i class="fa fa-certificate text-primary me-2"></i>
                                                IEEE Standards for AI Systems & Applications
                                            </div>

                                        </div>
                                    </div>
                                    <!--<p class="compliance-note mt-4 text-white-50 fs-6">-->
                                    <!--    With Trionova, you get innovative AI solutions that are reliable, compliant, and-->
                                    <!--    built to global standards.-->
                                    <!--</p>-->
                                </div>
                            </div>
                        </div>

                        <style>
                            .compliance-book-ui {
                                background: rgba(255, 255, 255, 0.10);
                                backdrop-filter: blur(12px);
                                border: 1.5px solid rgba(255, 255, 255, 0.18);
                                box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.18);
                                min-height: 420px;
                                display: flex;
                            }

                            .book-left-bg {
                                background: linear-gradient(120deg, rgba(34, 40, 49, 0.38) 80%, rgba(255, 255, 255, 0.08) 100%);
                                border-top-left-radius: 1.5rem;
                                border-bottom-left-radius: 1.5rem;
                            }

                            .book-right-bg {
                                background: linear-gradient(-120deg, rgba(34, 40, 49, 0.38) 80%, rgba(255, 255, 255, 0.08) 100%);
                                border-top-right-radius: 1.5rem;
                                border-bottom-right-radius: 1.5rem;
                            }

                            .compliance-gradient-text {
                                background: linear-gradient(90deg, #6a82fb 0%, #fc5c7d 100%);
                                -webkit-background-clip: text;
                                -webkit-text-fill-color: transparent;
                                background-clip: text;
                            }

                            .compliance-title {
                                font-size: 2rem;
                                letter-spacing: 0.5px;
                            }

                            .compliance-list-book {
                                display: flex;
                                flex-direction: column;
                                gap: 0.2rem;
                            }

                            .compliance-book-item {
                                background: rgba(255, 255, 255, 0.13);
                                border: 1px solid rgba(255, 255, 255, 0.15);
                                border-radius: 1rem;
                                padding: 0.8rem 1.2rem;
                                color: #fff;
                                box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.10);
                                transition: background 0.2s, color 0.2s, box-shadow 0.2s;
                                margin-bottom: 0.2rem;
                            }

                            .compliance-book-item:hover {
                                background: linear-gradient(90deg, #6a82fb 0%, #fc5c7d 100%);
                                color: #fff;
                                box-shadow: 0 4px 16px 0 rgba(31, 38, 135, 0.18);
                            }

                            .compliance-book-label {
                                font-weight: 600;
                                font-size: 1.08rem;
                                display: flex;
                                align-items: center;
                            }

                            .compliance-book-desc {
                                margin-left: 2rem;
                                font-size: 0.97rem;
                                opacity: 0.8;
                            }

                            .compliance-note {
                                background: rgba(0, 0, 0, 0.18);
                                border-radius: 1rem;
                                padding: 1rem 1.5rem;
                                color: #e0e0e0;
                                font-style: italic;
                                letter-spacing: 0.2px;
                            }

                            @media (max-width: 991.98px) {
                                .compliance-book-ui {
                                    flex-direction: column !important;
                                    min-height: unset;
                                    padding: 0 !important;
                                }

                                .book-left-bg,
                                .book-right-bg {
                                    border-radius: 1.2rem !important;
                                    border: none !important;
                                }

                                .compliance-title {
                                    font-size: 1.3rem;
                                }

                                .compliance-book-label {
                                    font-size: 1rem;
                                }

                                .compliance-book-desc {
                                    font-size: 0.93rem;
                                    margin-left: 1.2rem;
                                }
                            }
                        </style>
                    </div>



                </div>
            </div>
        </div>
    </section>
    {{-- journey --}}
    <section class="our-highlights ai-setion-bg-1 pt-50px pb-20px">
        <div class="container">
            <div class="develop-head w-70 sec-title2">
                <!--<h2 class="ai-title title">Why Choose-->
                <!--    <span class="gradient-text"> Trionova as Your AI Development Partner </span>for your Business Needs-->
                <!--</h2>-->

                <h2 class="ai-title title">
                    Why Choose Trionova —
                    <span class="gradient-text">Trusted AI Service Providers in Chennai & Top AI Development Firm</span>
                </h2>


                <p class="modern-step-desc">At Trionova Innovations, we transform ambitious ideas into practical,
                    high-impact AI solutions. As one of the most trusted AI companies in Chennai, our team builds custom AI
                    strategies aligned with your business objectives, helping you solve complex challenges and achieve
                    sustainable growth. Whether you are searching for AI service providers in Chennai or need an AI service
                    provider near you, Trionova delivers world-class results from our offices in Chromepet, Chennai. </p>

            </div>

            <div class="row justify-content-center g-4 mb-4">
                <div class="col-md-3 col-sm-12">
                    <div
                        class="ai-feature-card p-4 h-100 d-flex flex-column align-items-center bg-gradient rounded-4 shadow-lg">
                        <div class="ai-feature-icon mb-3">
                            <i class="fa fa-cubes text-white fs-2"></i>
                        </div>
                        <div class="ai-feature-title fw-bold text-white mb-2">Expert AI Engineers </div>
                        <!--<div class="ai-feature-desc text-white-80 small">-->
                        <!--    Recognized for excellence, our team of certified AI specialists combines deep technical-->
                        <!--    expertise with industry knowledge. From solving mission-critical problems to driving digital-->
                        <!--    transformation, we deliver AI-powered solutions that accelerate business success.-->
                        <!--</div>-->

                        <div class="ai-feature-desc text-white-80 small">
                            Our certified AI specialists combine technical expertise with real-world industry insight. From
                            critical implementations to digital transformation, we deliver solutions that create measurable
                            business value.
                        </div>

                    </div>
                </div>
                <div class="col-md-3 col-sm-12">
                    <div
                        class="ai-feature-card p-4 h-100 d-flex flex-column align-items-center bg-gradient rounded-4 shadow-lg">
                        <div class="ai-feature-icon mb-3">
                            <i class="fa fa-bolt text-white fs-2"></i>
                        </div>
                        <div class="ai-feature-title fw-bold text-white mb-2">Smart Scalability </div>
                        <!--<div class="ai-feature-desc text-white-80 small">-->
                        <!--    We design AI systems that scale with your business. Whether you’re a fast-growing startup or an-->
                        <!--    established enterprise, our platforms adapt to your evolving needs—ensuring long-term efficiency-->
                        <!--    and growth.-->
                        <!--</div>-->

                        <div class="ai-feature-desc text-white-80 small">
                            We design AI systems that evolve with your business. Our solutions are built for flexibility,
                            performance, and long-term growth.
                        </div>

                    </div>
                </div>
                <div class="col-md-3 col-sm-12">
                    <div
                        class="ai-feature-card p-4 h-100 d-flex flex-column align-items-center bg-gradient rounded-4 shadow-lg">
                        <div class="ai-feature-icon mb-3">
                            <i class="fa fa-shield-alt text-white fs-2"></i>
                        </div>
                        <div class="ai-feature-title fw-bold text-white mb-2">Data Quality & Integrity </div>
                        <!--<div class="ai-feature-desc text-white-80 small">-->
                        <!--    Accurate AI starts with clean data. Our experts carefully analyze and preprocess datasets,-->
                        <!--    eliminating bias and inconsistencies. This ensures your AI models are trained correctly,-->
                        <!--    delivering reliable and precise outcomes every time.-->
                        <!--</div>-->

                        <div class="ai-feature-desc text-white-80 small">
                            Reliable AI starts with reliable data. We rigorously analyze, clean, and structure datasets to
                            eliminate bias and inconsistencies, ensuring your AI models deliver precise, dependable
                            outcomes.
                        </div>

                    </div>
                </div>
                <div class="col-md-3 col-sm-12">
                    <div
                        class="ai-feature-card p-4 h-100 d-flex flex-column align-items-center bg-gradient rounded-4 shadow-lg">
                        <div class="ai-feature-icon mb-3">
                            <i class="fa fa-sync text-white fs-2"></i>
                        </div>
                        <div class="ai-feature-title fw-bold text-white mb-2">AI Security & Compliance </div>
                        <!--<div class="ai-feature-desc text-white-80 small">-->
                        <!--    Security is at the core of our development process. We integrate end-to-end protection, from-->
                        <!--    secure data pipelines to safe deployment, while ensuring compliance with global standards like-->
                        <!--    GDPR, HIPAA, and ISO. The result: trustworthy, resilient, and future-ready AI solutions.-->
                        <!--</div>-->

                        <div class="ai-feature-desc text-white-80 small">
                            Security is embedded across our AI lifecycle. From secure data pipelines to protected deployment
                            environments, we ensure compliance with global standards such as GDPR, HIPAA, and ISO.
                        </div>

                    </div>
                </div>
                <div class="col-md-12">
                    <!--<p class="compliance-note mt-4 text-white-50 fs-6">-->
                    <!--    Our AI Development Company in Chennai, India you don’t just adopt AI—you gain a technology partner-->
                    <!--    committed to your growth, innovation, and competitive advantage.-->
                    <!--</p>-->
                </div>
            </div>

        </div>
    </section>
    {{-- end --}}
    <!-- start section -->
    <section class="pt-50px pb-5-px card-container ai-cards">
        <div class="container">
            <div class="row justify-content-center mb-1">
                <div class="col-xl-8 col-lg-10 text-center">
                    <div class="sticky-content sec-title2">
                        <!--<h2 class="ai-title text-white title">-->
                        <!--    We Deploy <span class="gradient-text"> AI Technologies </span> That Drive Innovation-->
                        <!--</h2>-->

                        <h2 class="ai-title text-white title">
                            Driving Innovation Through <span class="gradient-text"> Intelligent AI Deployment</span>
                        </h2>

                        <!--<p class="text-white">Our AI experts blend deep technical expertise with strategic insight to-->
                        <!--    transform your toughest-->
                        <!--    business challenges into intelligent solutions. By embedding powerful AI capabilities directly-->
                        <!--    into your operations, we spark innovation, streamline processes, and position your company for-->
                        <!--    the future of digital transformation. </p>-->

                        <p class="text-white">We embed advanced AI capabilities directly into your business ecosystem,
                            transforming operational complexity into strategic advantage. The result is streamlined
                            workflows, smarter decision-making, and sustainable competitive growth.</p>

                    </div>
                </div>
            </div>
            <div class="row align-items-center"
                data-anime='{ "el": "childs", "translateY": [0, 0], "opacity": [0,1], "duration": 1200, "delay": 150, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <div class="col-lg-12">
                    <h3 class="text-center  text-white pt-4 pb-4">Our Core AI Capabilities </h3>
                </div>
                <div class="col-xl-4 col-lg-5 col-md-12 tab-style-05 md-mb-30px sm-mb-20px">
                    <!-- start tab navigation -->
                    <ul class="nav nav-tabs ai-tabs justify-content-center border-0 text-left fw-500 fs-18 alt-font"
                        style="max-height: 250px; overflow-y: auto; scrollbar-width: ; scrollbar-color: #032279 #f5f5f5;">
                        <li class="nav-item"><a data-bs-toggle="tab" href="#tab_four1"
                                class="nav-link d-flex align-items-center active"><span>Machine Learning (ML)

                                </span></a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab_four2"><span>Generative
                                    AI
                                </span></a>
                        </li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab_four3"><span>Natural
                                    Language Processing (NLP)
                                </span></a>
                        </li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab_four4"><span>Robotic
                                    Process Automation (RPA)
                                </span></a>
                        </li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab_four5"><span>Computer
                                    Vision</span></a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab_four6"><span>Data
                                    Science & Analytics</span></a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab_four7"><span>Predictive
                                    & Prescriptive Analytics </span></a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab"
                                href="#tab_four8"><span>Conversational AI </span></a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab_four9"><span>Edge AI
                                </span></a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab_four10"><span>Sentiment
                                    Analysis (Emotional AI)
                                </span></a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab"
                                href="#tab_four11"><span>Explainable AI (XAI)
                                </span></a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab_four12"><span>Green AI
                                </span></a></li>
                    </ul>
                    <style>
                        .tab-style-05 .nav-tabs.ai-tabs .nav-item .nav-link span {
                            color: #ffffff;
                        }

                        .tab-style-05 .nav-tabs.ai-tabs .nav-item .nav-link:hover span {
                            color: #2946f3 !important;
                        }

                        .tab-style-05 .nav-tabs .nav-item .nav-link.active {
                            background-image: linear-gradient(45deg, #022279, #992d2d);
                        }

                        ul.nav-tabs::-webkit-scrollbar {
                            width: 2px;
                        }

                        ul.nav-tabs::-webkit-scrollbar-track {
                            background: #f5f5f5;
                        }

                        ul.nav-tabs::-webkit-scrollbar-thumb {
                            background-color: #ccc;
                            border-radius: 10px;
                        }

                        ul.nav-tabs::-webkit-scrollbar-thumb:hover {
                            background: #aaa;
                        }

                        .imgBx img {
                            height: 50px;
                            width: 50px !important;
                        }
                    </style>
                    <!-- end tab navigation -->
                </div>
                <div class="col-xl-6 col-lg-6 col-md-6">
                    <div class="tab-content ai-skills">
                        <!-- start tab content -->
                        <div class="tab-pane fade in active  show" id="tab_four1">
                            {{-- <span
                                        class="fs-18 fw-500 text-base-color mb-25px d-flex align-items-center justify-content-center justify-content-md-start">Technologies</span>
                                    --}}
                            <div class="skills  sklpad">
                                <div class="skills-container">
                                    <div class="skills-flex-container">
                                        <div class="row  wow fadeInRight animated" data-wow-delay="1.3s">
                                            <div class="contact-wrap">
                                                <div class="sec-title">
                                                    <div class="imgBx pb-2"><img src="{{ asset('images/AI-Development/Machine-Learning.webp') }}" loading="lazy" decoding="async">
                                                    </div>

                                                    <h3>Machine Learning (ML)</h3>
                                                    {{-- <span
                                                                class="bg-solitude-blue text-uppercase fs-13 ps-25px pe-25px alt-font fw-600 text-light-red lh-40 sm-lh-55 border-radius-30px d-inline-block mb-25px">Build
                                                                Smarter. Launch Faster. </span> --}}

                                                    <div class="desc pb-2">
                                                        Leverage supervised, unsupervised, and reinforcement learning models
                                                        to build smarter systems that enable faster, data-driven decisions.
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- <div class="col-md-4 offset-xl-1 sm-mb-30px">
                                        <img src="{{ asset('images/trionova/Technologies/MobileApp.jpg') }}"
                                            alt="trionova innovations" class="border-radius-6px w-100" style="height: 300px" / loading="lazy" decoding="async">
                                    </div> --}}
                            </div>
                        </div>
                        <!-- end tab content -->
                        <!-- start tab content -->
                        <div class="tab-pane fade in" id="tab_four2">

                            {{-- <span
                                            class="fs-18 fw-500 text-base-color mb-25px d-flex align-items-center justify-content-center justify-content-md-start"></span> --}}
                            <div class="skills sklpad">
                                <div class="skills-container">
                                    <div class="skills-flex-container">
                                        <div class="row  wow fadeInRight animated" data-wow-delay="1.3s">
                                            <div class="contact-wrap">
                                                <div class="sec-title">
                                                    <div class="imgBx pb-2"><img src="{{ asset('images/AI-Development/Generative-AI.webp') }}" loading="lazy" decoding="async">
                                                    </div>

                                                    <h3>Generative AI</h3>
                                                    <div class="desc pb-2">
                                                        Harness cutting-edge generative AI to create original content across
                                                        text, images, music, and design, fueling innovation and automation.
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <!-- end tab content -->
                        <!-- start tab content -->
                        <div class="tab-pane fade in" id="tab_four3">
                            {{-- <span
                                            class="fs-18 fw-500 text-base-color mb-25px d-flex align-items-center justify-content-center justify-content-md-start"></span> --}}

                            <div class="skills sklpad">
                                <div class="skills-container">
                                    <div class="skills-flex-container">
                                        <div class="row  wow fadeInRight animated" data-wow-delay="1.3s">
                                            <div class="contact-wrap">
                                                <div class="sec-title mb-3">
                                                    <div class="imgBx pb-2"><img src="{{ asset('images/AI-Development/Natural-Language-Processing.webp') }}" loading="lazy" decoding="async">
                                                    </div>

                                                    <h3>Natural Language Processing (NLP)</h3>
                                                    {{-- <span
                                                                class="bg-solitude-blue text-uppercase fs-13 ps-25px pe-25px alt-font fw-600 text-light-red lh-40 sm-lh-55 border-radius-30px d-inline-block mb-25px">Build
                                                                Smarter. Launch Faster. </span> --}}

                                                    <div class="desc pb-3">
                                                        Develop NLP-driven applications that enhance engagement through
                                                        smart chatbots, real-time speech recognition, and contextual
                                                        understanding.
                                                    </div>

                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end tab content -->


                        <!-- start tab content -->
                        <div class="tab-pane fade in" id="tab_four4">
                            {{-- <span
                                            class="fs-18 fw-500 text-base-color mb-25px d-flex align-items-center justify-content-center justify-content-md-start"></span> --}}

                            <div class="skills sklpad">
                                <div class="skills-container">
                                    <div class="skills-flex-container cms">
                                        <div class="row  wow fadeInRight animated" data-wow-delay="1.3s">
                                            <div class="contact-wrap">
                                                <div class="sec-title mb-3">
                                                    <div class="imgBx pb-2"><img src="{{ asset('images/AI-Development/Robotic-process.webp') }}" loading="lazy" decoding="async">
                                                    </div>

                                                    <h3>Robotic Process Automation (RPA)</h3>
                                                    <div class="desc pb-3">
                                                        Automate repetitive tasks with intelligent RPA solutions that reduce
                                                        costs, improve accuracy, and boost workforce productivity.
                                                    </div>

                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end tab content -->


                        <!-- start tab content -->
                        <div class="tab-pane fade in" id="tab_four5">
                            {{-- <span
                                            class="fs-18 fw-500 text-base-color mb-25px d-flex align-items-center justify-content-center justify-content-md-start"></span> --}}

                            <div class="skills sklpad">
                                <div class="skills-container">
                                    <div class="skills-flex-container cms">
                                        <div class="row  wow fadeInRight animated" data-wow-delay="1.3s">
                                            <div class="contact-wrap">
                                                <div class="sec-title mb-3">
                                                    <div class="imgBx pb-2"><img src="{{ asset('images/AI-Development/Computer-Vision.webp') }}" loading="lazy" decoding="async">
                                                    </div>

                                                    <h3>Computer Vision</h3>
                                                    <div class="desc pb-3">
                                                        Apply advanced visual intelligence to enhance biometric security,
                                                        image recognition, and real-time video analysis.
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end tab content -->

                        <!-- start tab content -->
                        <div class="tab-pane fade in" id="tab_four6">
                            {{-- <span
                                            class="fs-18 fw-500 text-base-color mb-25px d-flex align-items-center justify-content-center justify-content-md-start"></span> --}}

                            <div class="skills sklpad">
                                <div class="skills-container">
                                    <div class="skills-flex-container cms">
                                        <div class="row  wow fadeInRight animated" data-wow-delay="1.3s">
                                            <div class="contact-wrap">
                                                <div class="sec-title mb-3">
                                                    <div class="imgBx pb-2"><img src="{{ asset('images/AI-Development/science.webp') }}" loading="lazy" decoding="async">
                                                    </div>

                                                    <h3>Data Science & Analytics</h3>
                                                    <div class="desc pb-3">
                                                        Unlock insights into customer behavior and operations with data
                                                        analytics solutions that drive smarter business strategies.
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end tab content -->
                        <!-- start tab content -->
                        <div class="tab-pane fade in" id="tab_four7">
                            {{-- <span
                                            class="fs-18 fw-500 text-base-color mb-25px d-flex align-items-center justify-content-center justify-content-md-start"></span> --}}

                            <div class="skills sklpad">
                                <div class="skills-container">
                                    <div class="skills-flex-container cms">
                                        <div class="row  wow fadeInRight animated" data-wow-delay="1.3s">
                                            <div class="contact-wrap">
                                                <div class="sec-title mb-3">
                                                    <div class="imgBx pb-2"><img src="{{ asset('images/AI-Development/predictive-chart.webp') }}" loading="lazy" decoding="async">
                                                    </div>

                                                    <h3>Predictive & Prescriptive Analytics</h3>
                                                    <div class="desc pb-3">
                                                        Anticipate trends, optimize resources, and implement proactive
                                                        strategies with our predictive and prescriptive AI solutions. </div>

                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end tab content -->
                        <!-- start tab content -->
                        <div class="tab-pane fade in" id="tab_four8">
                            {{-- <span
                                            class="fs-18 fw-500 text-base-color mb-25px d-flex align-items-center justify-content-center justify-content-md-start"></span> --}}

                            <div class="skills sklpad">
                                <div class="skills-container">
                                    <div class="skills-flex-container cms">
                                        <div class="row  wow fadeInRight animated" data-wow-delay="1.3s">
                                            <div class="contact-wrap">
                                                <div class="sec-title mb-3">
                                                    <div class="imgBx pb-2"><img src="{{ asset('images/AI-Development/Conversational-AI.webp') }}" loading="lazy" decoding="async">
                                                    </div>

                                                    <h3>Conversational AI</h3>

                                                    <div class="desc pb-3">
                                                        Create intelligent conversational agents that deliver natural,
                                                        meaningful user interactions to strengthen customer relationships.
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end tab content -->
                        <!-- start tab content -->
                        <div class="tab-pane fade in" id="tab_four9">
                            {{-- <span
                                            class="fs-18 fw-500 text-base-color mb-25px d-flex align-items-center justify-content-center justify-content-md-start"></span> --}}

                            <div class="skills sklpad">
                                <div class="skills-container">
                                    <div class="skills-flex-container cms">
                                        <div class="row  wow fadeInRight animated" data-wow-delay="1.3s">
                                            <div class="contact-wrap">
                                                <div class="sec-title mb-3">
                                                    <div class="imgBx pb-2"><img src="{{ asset('images/AI-Development/Edge-Ai.webp') }}" loading="lazy" decoding="async">
                                                    </div>

                                                    <h3>Edge AI</h3>
                                                    <div class="desc pb-3">
                                                        Bring intelligence closer to the source with on-device AI processing
                                                        that ensures real-time, low-latency insights.
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end tab content -->
                        <!-- start tab content -->
                        <div class="tab-pane fade in" id="tab_four10">
                            <div class="skills sklpad">
                                <div class="skills-container">
                                    <div class="skills-flex-container cms">
                                        <div class="row  wow fadeInRight animated" data-wow-delay="1.3s">
                                            <div class="contact-wrap">
                                                <div class="sec-title mb-3">
                                                    <div class="imgBx pb-2"><img src="{{ asset('images/AI-Development/Sentiment-Analysis.webp') }}" loading="lazy" decoding="async">
                                                    </div>

                                                    <h3>Sentiment Analysis (Emotional AI)</h3>
                                                    <div class="desc pb-3">
                                                        Build AI solutions that understand emotional cues to deliver
                                                        personalized, empathetic customer experiences.
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end tab content -->
                        <!-- start tab content -->
                        <div class="tab-pane fade in" id="tab_four11">
                            <div class="skills sklpad">
                                <div class="skills-container">
                                    <div class="skills-flex-container cms">
                                        <div class="row  wow fadeInRight animated" data-wow-delay="1.3s">
                                            <div class="contact-wrap">
                                                <div class="sec-title mb-3">
                                                    <div class="imgBx pb-2"><img src="{{ asset('images/AI-Development/Explainable-AI.webp') }}" loading="lazy" decoding="async">
                                                    </div>

                                                    <h3>Explainable AI (XAI)</h3>
                                                    <div class="desc pb-3">
                                                        Ensure trust and transparency with AI systems designed for
                                                        interpretability and compliance in regulated industries.
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end tab content -->
                        <!-- start tab content -->
                        <div class="tab-pane fade in" id="tab_four12">
                            <div class="skills sklpad">
                                <div class="skills-container">
                                    <div class="skills-flex-container cms">
                                        <div class="row  wow fadeInRight animated" data-wow-delay="1.3s">
                                            <div class="contact-wrap">
                                                <div class="sec-title mb-3">
                                                    <div class="imgBx pb-2"><img src="{{ asset('images/AI-Development/Green.webp') }}" loading="lazy" decoding="async">
                                                    </div>

                                                    <h3>Green AI</h3>
                                                    <div class="desc pb-3">
                                                        Adopt energy-efficient, sustainable AI platforms that reduce
                                                        environmental impact while supporting responsible innovation.
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- end tab content -->
                        </div>
                    </div>
                </div>
            </div>
    </section>
    <section class="pt-50px pb-50px ai-setion-bg-1">
        <div class="container background-no-repeat background-position-top">
            <div class="row justify-content-center mb-2">
                <div class="col-xxl-9 col-lg-12 col-md-12 text-center sec-title2"
                    data-anime='{ "el": "childs", "translateY": [0, 0], "opacity": [0,1], "duration": 600, "delay":0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                    <!--<h3 class=" fw-700 ls-minus-2px text-white title">Our High-Performance Tech Stack Powering AI Innovation</h3>-->

                    <h3 class=" fw-700 ls-minus-2px text-white title">Enterprise-Grade Tech Stack for Advanced AI
                        Innovation</h3>

                    <!--<p class="modern-step-desc">We stand among the leading AI development companies by leveraging a-->
                    <!--    cutting-edge technology stack to-->
                    <!--    design and deploy smart, future-ready applications. Our developers work with industry-leading-->
                    <!--    platforms and frameworks such as TensorFlow, PyTorch, OpenAI GPT models, Apache Kafka, and AWS-->
                    <!--    SageMaker to deliver AI solutions that are scalable, efficient, and built for long-term growth.-->
                    <!--</p>-->
                    <!--<p class="modern-step-desc">By combining robust infrastructure with advanced engineering practices, we-->
                    <!--    ensure your AI-->
                    <!--    applications are not only powerful and secure, but also seamlessly adaptable to your evolving-->
                    <!--    business needs—whether you’re scaling operations, integrating real-time data, or building-->
                    <!--    innovative customer experiences.-->
                    <!--</p>-->

                    <p class="modern-step-desc">
                        We utilize a robust ecosystem of AI frameworks, cloud platforms, and data engineering tools to
                        develop high-performance solutions built for scale. From model training to deployment and
                        orchestration, our stack ensures reliability, flexibility, and long-term sustainability.
                    </p>


                </div>
            </div>
            <div class="accordion-container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="accordion-item1">
                            <button class="accordion-header1">
                                <div><img src="{{ asset('images/AI-Development/programming-languages-tools-icon-1.svg') }}"
                                        alt="Programming languages icon" srcset="" class="pr-30" loading="lazy" decoding="async">
                                    Programming Languages</div> <span class="icon1">+</span>
                            </button>
                            <div class="accordion-content1">
                                <div class="skills sklpad">
                                    <div class="skills-container">
                                        <div class="skills-flex-container cms">
                                            <div class="row  wow fadeInRight animated" data-wow-delay="1.3s"
                                                style="visibility: visible; animation-delay: 1.3s; animation-name: fadeInRight;">
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/python-tech-new-logo.svg') }}"
                                                                alt="Python logo" class="" loading="lazy" decoding="async">
                                                            {{-- <p class="fs-12 mb-0">Python</p> --}}
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/ror-tech-new-logo.svg') }}"
                                                                alt="R programming logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">R</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/c-plus-tech-new-logo.svg') }}"
                                                                alt="C++ logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">C++</p>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item1">
                            <button class="accordion-header1">
                                <div><img src="{{ asset('images/AI-Development/ml-ai-frameworks-tools-icon.svg') }}"
                                        alt="ML and AI frameworks icon" srcset="" class="pr-30" loading="lazy" decoding="async">
                                    ML & AI Frameworks </div><span class="icon1">+</span>

                            </button>
                            <div class="accordion-content1">
                                <div class="skills sklpad">
                                    <div class="skills-container">
                                        <div class="skills-flex-container cms">
                                            <div class="row  wow fadeInRight animated" data-wow-delay="1.3s"
                                                style="visibility: visible; animation-delay: 1.3s; animation-name: fadeInRight;">
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/tensorflow-tech-new-logo.svg') }}"
                                                                alt="TensorFlow logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">TensorFlow</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/pytorch-tech-new-logo.svg') }}"
                                                                alt="PyTorch logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">PyTorch</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/scikit-learn-tech-new-logo.svg') }}"
                                                                alt="Scikit-learn logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Scikit-learn</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/keras-tech-new-logo.svg') }}"
                                                                alt="Keras logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Keras</p>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item1">
                            <button class="accordion-header1">
                                <div><img src="{{ asset('images/AI-Development/deep-learning-libraries-tools-icon.svg') }}"
                                        alt="Deep learning libraries icon" srcset="" class="pr-30" loading="lazy" decoding="async">
                                    Deep Learning Libraries <span class="icon1">+</span>
                                </div> <span class="icon1">+</span>
                            </button>
                            <div class="accordion-content1">
                                <div class="skills sklpad">
                                    <div class="skills-container">
                                        <div class="skills-flex-container cms">
                                            <div class="row  wow fadeInRight animated" data-wow-delay="1.3s"
                                                style="visibility: visible; animation-delay: 1.3s; animation-name: fadeInRight;">
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/opencv-tech-new-logo.svg') }}"
                                                                alt="OpenCV logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">OpenCV</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/mxnet-tech-new-logo.svg') }}"
                                                                alt="MXNet logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">MXNet</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/theano-tech-new-logo.svg') }}"
                                                                alt="Theano logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Theano</p>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item1">
                            <button class="accordion-header1">
                                <div><img src="{{ asset('images/AI-Development/generative-ai-tools-icon.svg') }}"
                                        alt="Generative AI technologies icon" srcset="" class="pr-30" loading="lazy" decoding="async">
                                    Generative AI Technologies</div> <span class="icon1">+</span>
                            </button>
                            <div class="accordion-content1">
                                <div class="skills sklpad">
                                    <div class="skills-container">
                                        <div class="skills-flex-container cms">
                                            <div class="row  wow fadeInRight animated" data-wow-delay="1.3s"
                                                style="visibility: visible; animation-delay: 1.3s; animation-name: fadeInRight;">
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/gpt-models-tech-new-logo.svg') }}"
                                                                alt="GPT Models logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">GPT Models</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/dalle-tech-new-logo.svg') }}"
                                                                alt="DALL-E logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">DALL.E</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/stable-diffusion-tech-new-logo.svg') }}"
                                                                alt="Stable Diffusion logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Stable Diffusion</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/midjourney-tech-new-logo.svg') }}"
                                                                alt="MidJourney logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">MidJourney</p>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item1">
                            <button class="accordion-header1">
                                <div><img src="{{ asset('images/AI-Development/natural-language-processing-tools-icon.svg') }}"
                                        alt="Natural language processing icon" srcset="" class="pr-30" loading="lazy" decoding="async">
                                    Natural Language Processing</div> <span class="icon1">+</span>
                            </button>
                            <div class="accordion-content1">
                                <div class="skills sklpad">
                                    <div class="skills-container">
                                        <div class="skills-flex-container cms">
                                            <div class="row  wow fadeInRight animated" data-wow-delay="1.3s"
                                                style="visibility: visible; animation-delay: 1.3s; animation-name: fadeInRight;">
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/spacy-tech-new-logo.svg') }}"
                                                                alt="SpaCy logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">SpaCy</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/nltk-tech-new-logo.svg') }}"
                                                                alt="NLTK logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">NLTK</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/hugging-face-tech-new-logo.svg') }}"
                                                                alt="Hugging Face Transformers logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Hugging Face Transformers</p>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item1">
                            <button class="accordion-header1">
                                <div><img src="{{ asset('images/AI-Development/computer-vision-tools-icon.svg') }}"
                                        alt="Computer vision icon" srcset="" class="pr-30" loading="lazy" decoding="async">
                                    Computer Vision</div> <span class="icon1">+</span>
                            </button>
                            <div class="accordion-content1">
                                <div class="skills sklpad">
                                    <div class="skills-container">
                                        <div class="skills-flex-container cms">
                                            <div class="row  wow fadeInRight animated" data-wow-delay="1.3s"
                                                style="visibility: visible; animation-delay: 1.3s; animation-name: fadeInRight;">
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/opencv-tech-new-logo.svg') }}"
                                                                alt="OpenCV logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">OpenCV</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/yolo-tech-new-logo.svg') }}"
                                                                alt="YOLO logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">YOLO</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/detectron2-tech-new-logo.svg') }}"
                                                                alt="Detectron2 logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Detectron2</p>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item1">
                            <button class="accordion-header1">
                                <div><img src="{{ asset('images/AI-Development/data-preprocessing-tools-icon.svg') }}"
                                        alt="Data preprocessing icon" srcset="" class="pr-30" loading="lazy" decoding="async">
                                    Data Preprocessing & ETL</div> <span class="icon1">+</span>
                            </button>
                            <div class="accordion-content1">
                                <div class="skills sklpad">
                                    <div class="skills-container">
                                        <div class="skills-flex-container cms">
                                            <div class="row  wow fadeInRight animated" data-wow-delay="1.3s"
                                                style="visibility: visible; animation-delay: 1.3s; animation-name: fadeInRight;">
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/pandas-tech-new-logo.svg') }}"
                                                                alt="Pandas logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Pandas</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/apache-airflow-tech-new-logo.svg') }}"
                                                                alt="Apache Airflow logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Apache Airflow</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/talend-tech-new-logo.svg') }}"
                                                                alt="Talend logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Talend</p>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item1">
                            <button class="accordion-header1">
                                <div><img src="{{ asset('images/AI-Development/data-analysis-visualization-tools-icon.svg') }}"
                                        alt="Data analysis and visualization icon" srcset="" class="pr-30" loading="lazy" decoding="async">
                                    Data Analysis & Visualization</div> <span class="icon1">+</span>
                            </button>
                            <div class="accordion-content1">
                                <div class="skills sklpad">
                                    <div class="skills-container">
                                        <div class="skills-flex-container cms">
                                            <div class="row  wow fadeInRight animated" data-wow-delay="1.3s"
                                                style="visibility: visible; animation-delay: 1.3s; animation-name: fadeInRight;">
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/numpy-tech-new-logo.svg') }}"
                                                                alt="NumPy logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">NumPy</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/matplotlib-tech-new-logo.svg') }}"
                                                                alt="Matplotlib logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Matplotlib</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/plotly-tech-new-logo.svg') }}"
                                                                alt="Plotly logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Plotly</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/tableau-tech-new-logo.svg') }}"
                                                                alt="Tableau logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Tableau</p>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                    <div class="col-lg-6">
                        <div class="accordion-item1">
                            <button class="accordion-header1">
                                <div><img src="{{ asset('images/AI-Development/mlops-tools-icon.svg') }}"
                                        alt="MLops tools icon" srcset="" class="pr-30" loading="lazy" decoding="async">
                                    MLops Tools</div> <span class="icon1">+</span>
                            </button>
                            <div class="accordion-content1">
                                <div class="skills sklpad">
                                    <div class="skills-container">
                                        <div class="skills-flex-container cms">
                                            <div class="row  wow fadeInRight animated" data-wow-delay="1.3s"
                                                style="visibility: visible; animation-delay: 1.3s; animation-name: fadeInRight;">
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/mlflow-tech-new-logo.svg') }}"
                                                                alt="MLflow logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">MLflow</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/kubeflow-tech-new-logo.svg') }}"
                                                                alt="Kubeflow logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Kubeflow</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/dvc-tech-new-logo.svg') }}"
                                                                alt="DVC logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">DVC</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/vertex-ai-tech-new-logo.svg') }}"
                                                                alt="Vertex AI logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Vertex AI</p>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item1">
                            <button class="accordion-header1">
                                <div><img src="{{ asset('images/AI-Development/hyperparameter-optimization-tools-icon.svg') }}"
                                        alt="Hyperparameter optimization icon" srcset="" class="pr-30" loading="lazy" decoding="async">
                                    Hyperparameter Optimization Tools</div> <span class="icon1">+</span>
                            </button>
                            <div class="accordion-content1">
                                <div class="skills sklpad">
                                    <div class="skills-container">
                                        <div class="skills-flex-container cms">
                                            <div class="row  wow fadeInRight animated" data-wow-delay="1.3s"
                                                style="visibility: visible; animation-delay: 1.3s; animation-name: fadeInRight;">
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/optuna-tech-new-logo.svg') }}"
                                                                alt="Optuna logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Optuna</p>
                                                        </div>
                                                    </div>  
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/hyperopt.png') }}"
                                                                alt="Hyperopt logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Hyperopt</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/ray-tech-new-logo.svg') }}"
                                                                alt="Ray logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Ray</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/tune-tech-new-logo.svg') }}"
                                                                alt="Ray Tune logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Tune</p>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item1">
                            <button class="accordion-header1">
                                <div><img src="{{ asset('images/AI-Development/interpretability-monitoring-tools-icon.svg') }}"
                                        alt="AI interpretability and monitoring icon" srcset="" class="pr-30" loading="lazy" decoding="async">
                                    Interpretablity & Monitoring</div> <span class="icon1">+</span>
                            </button>
                            <div class="accordion-content1">
                                <div class="skills sklpad">
                                    <div class="skills-container">
                                        <div class="skills-flex-container cms">
                                            <div class="row  wow fadeInRight animated" data-wow-delay="1.3s"
                                                style="visibility: visible; animation-delay: 1.3s; animation-name: fadeInRight;">
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/shap-tech-new-logo.svg') }}"
                                                                alt="SHAP logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">SHAP</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/lime-tech-new-logo.svg') }}"
                                                                alt="LIME logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">LIME</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/evidently-ai-tech-new-logo.svg') }}"
                                                                alt="Evidently AI logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Evidently AI</p>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item1">
                            <button class="accordion-header1">
                                <div><img src="{{ asset('images/AI-Development/data-analysis-visualization-tools-icon.svg') }}"
                                        alt="Data analysis and visualization icon" srcset="" class="pr-30" loading="lazy" decoding="async">
                                    Cloud Platforms</div> <span class="icon1">+</span>
                            </button>
                            <div class="accordion-content1">
                                <div class="skills sklpad">
                                    <div class="skills-container">
                                        <div class="skills-flex-container cms">
                                            <div class="row  wow fadeInRight animated" data-wow-delay="1.3s"
                                                style="visibility: visible; animation-delay: 1.3s; animation-name: fadeInRight;">
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/aws-tech-new-logo.svg') }}"
                                                                alt="AWS logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">AWS</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/google-cloud-ai-tech-new-logo.svg') }}"
                                                                alt="Google Cloud AI logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Google Colud AI</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/microsoft-azure-ai-tech-new-logo.svg') }}"
                                                                alt="Microsoft Azure AI logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Microsoft Azure AI</p>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item1">
                            <button class="accordion-header1">
                                <div><img src="{{ asset('images/AI-Development/big-data-tools-icon-1.svg') }}"
                                        alt="Big data technologies icon" srcset="" class="pr-30" loading="lazy" decoding="async">
                                    Big Data Technologies</div> <span class="icon1">+</span>
                            </button>
                            <div class="accordion-content1">
                                <div class="skills sklpad">
                                    <div class="skills-container">
                                        <div class="skills-flex-container cms">
                                            <div class="row  wow fadeInRight animated" data-wow-delay="1.3s"
                                                style="visibility: visible; animation-delay: 1.3s; animation-name: fadeInRight;">
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/apache-spark-tech-new-icon.svg') }}"
                                                                alt="Apache Spark logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Apache Spark</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/hadoop-tech-new-logo.svg') }}"
                                                                alt="Hadoop logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Hadoop</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/kafka-tech-new-logo.svg') }}"
                                                                alt="Kafka logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Kafka</p>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item1">
                            <button class="accordion-header1">
                                <div><img src="{{ asset('images/AI-Development/vector-database-tools-icon.svg') }}"
                                        alt="Vector databases icon" srcset="" class="pr-30" loading="lazy" decoding="async">
                                    Vector Databases</div> <span class="icon1">+</span>
                            </button>
                            <div class="accordion-content1">
                                <div class="skills sklpad">
                                    <div class="skills-container">
                                        <div class="skills-flex-container cms">
                                            <div class="row  wow fadeInRight animated" data-wow-delay="1.3s"
                                                style="visibility: visible; animation-delay: 1.3s; animation-name: fadeInRight;">
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/pinecone-tech-new-logo.svg') }}"
                                                                alt="Pinecone logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Pinecone</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/weaviate-tech-new-logo.svg') }}"
                                                                alt="Weaviate logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Weaviate</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/milvus-tech-new-logo.svg') }}"
                                                                alt="Milvus logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Milvus</p>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item1">
                            <button class="accordion-header1">
                                <div><img src="{{ asset('images/AI-Development/3d-modeling-tools-icon.svg') }}"
                                        alt="3D modeling tools icon" srcset="" class="pr-30" loading="lazy" decoding="async">
                                    3D Modeling</div> <span class="icon1">+</span>
                            </button>
                            <div class="accordion-content1">
                                <div class="skills sklpad">
                                    <div class="skills-container">
                                        <div class="skills-flex-container cms">
                                            <div class="row  wow fadeInRight animated" data-wow-delay="1.3s"
                                                style="visibility: visible; animation-delay: 1.3s; animation-name: fadeInRight;">
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/blender-tech-new-logo.svg') }}"
                                                                alt="Blender logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Blender</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/autodesk-maya-tech-new-logo.svg') }}"
                                                                alt="Autodesk Maya logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Autodesk Maya</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 col-sm-4  p-1">
                                                    <div class="skills-box ai-skill-box">
                                                        <div class="skills-image ai-skill-image">
                                                            <img src="{{ asset('images/AI-Development/unity-tech-new-logo.svg') }}"
                                                                alt="Unity logo" class="" loading="lazy" decoding="async">
                                                            <p class="fs-12 mb-0">Unity</p>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
    <section class="position-relative card-container overflow-hidden pt-50 pb-50">

        <div class="container position-relative">

            <div class="row justify-content-center"
                data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <div class="col-lg-6 text-center position-relative">

                    <h2 class="fw-700 alt-font text-white ls-minus-1px pb-2">Our Agile Roadmap to AI Development </h2>

                    <!--<p class="pb-2">We don’t just build AI—we build it smarter, faster, and with agility. Our approach-->
                    <!--    ensures you see results quickly, with iterative improvements at every step, so your AI evolves-->
                    <!--    alongside your business. </p>-->

                    <p class="pb-2">
                        We build AI with speed, precision, and adaptability. Our structured yet agile approach delivers
                        measurable results quickly, while improving performance as your business evolves.
                    </p>

                </div>
            </div>
            {{-- <div class="row row-cols-1 row-cols-lg-12 row-cols-sm-12 justify-content-center appear anime-child anime-complete"
                data-anime="{ &quot;el&quot;: &quot;childs&quot;, &quot;translateY&quot;: [50, 0], &quot;opacity&quot;: [0,1], &quot;duration&quot;: 1200, &quot;delay&quot;: 0, &quot;staggervalue&quot;: 150, &quot;easing&quot;: &quot;easeOutQuad&quot; }">
                <!-- start features box item -->
                <div class="col icon-with-text-style-03" style="">
                    <div class="feature-box  pb-0">
                        <div class="feature-box-icon">
                            <img src="images/images/seoroad.webp" alt="AI service roadmap" loading="lazy" decoding="async">
                        </div>

                    </div>
                </div>

                <!-- end features box item -->
            </div> --}}

            <div class="modern-steps-container d-flex flex-wrap justify-content-center align-items-stretch gap-5 py-4"
                style="background: transparent;">
                <!--@php-->
                                                                            <!--    $steps = [-->
                                                                            <!--        [-->
                                                                            <!--            'number' => '01',-->
                                                                            <!--            'title' => 'Discovery & Vision Alignment',-->
                                                                            <!--            'desc' =>-->
                                                                            <!--                'We immerse ourselves in your business, mapping goals, workflows, and data flows. Through interactive strategy sessions, we co-create a future-proof AI roadmap tailored to your ambitions.',-->
                                                                            <!--            'icon' => 'fa-lightbulb',-->
                                                                            <!--        ],-->
                                                                            <!--        [-->
                                                                            <!--            'number' => '02',-->
                                                                            <!--            'title' => 'Data Fusion & Preparation',-->
                                                                            <!--            'desc' =>-->
                                                                            <!--                'We unify data from every corner—your apps, APIs, and cloud. Our team cleanses, enriches, and engineers features, laying a rock-solid foundation for AI success.',-->
                                                                            <!--            'icon' => 'fa-database',-->
                                                                            <!--        ],-->
                                                                            <!--        [-->
                                                                            <!--            'number' => '03',-->
                                                                            <!--            'title' => 'Model Engineering',-->
                                                                            <!--            'desc' =>-->
                                                                            <!--                'Our experts architect custom AI models—blending machine learning, deep learning, and NLP—to solve your toughest challenges and unlock new value.',-->
                                                                            <!--            'icon' => 'fa-cogs',-->
                                                                            <!--        ],-->
                                                                            <!--        [-->
                                                                            <!--            'number' => '04',-->
                                                                            <!--            'title' => 'Training & Smart Tuning',-->
                                                                            <!--            'desc' =>-->
                                                                            <!--                'We train, validate, and fine-tune models using advanced techniques like transfer learning and hyperparameter optimization, ensuring robust, real-world performance.',-->
                                                                            <!--            'icon' => 'fa-rocket',-->
                                                                            <!--        ],-->
                                                                            <!--        [-->
                                                                            <!--            'number' => '05',-->
                                                                            <!--            'title' => 'Seamless Integration & Launch',-->
                                                                            <!--            'desc' =>-->
                                                                            <!--                'Your AI goes live—securely deployed via APIs or event-driven pipelines, cloud-optimized for scale and reliability. Integration is frictionless, with zero disruption.',-->
                                                                            <!--            'icon' => 'fa-cloud-upload-alt',-->
                                                                            <!--        ],-->
                                                                            <!--        [-->
                                                                            <!--            'number' => '06',-->
                                                                            <!--            'title' => 'Continuous Intelligence',-->
                                                                            <!--            'desc' =>-->
                                                                            <!--                'We monitor, retrain, and evolve your AI in real time—so it adapts, learns, and delivers compounding value as your business grows.',-->
                                                                            <!--            'icon' => 'fa-sync-alt',-->
                                                                            <!--        ],-->
                                                                            <!--    ];-->
                                                                <!--@endphp ?> ?> ?>-->

                @php
                    $steps = [
                        [
                            'number' => '01',
                            'title' => 'Discovery & Strategy Alignment',
                            'desc' =>
                                'We assess your business objectives, workflows, and data ecosystem to define a clear AI roadmap aligned with measurable outcomes.',
                            'icon' => 'fa-lightbulb',
                        ],
                        [
                            'number' => '02',
                            'title' => 'Data Integration & Preparation',
                            'desc' =>
                                'We consolidate data across systems, clean and structure datasets, and engineer relevant features, establishing a reliable foundation for model performance.',
                            'icon' => 'fa-database',
                        ],
                        [
                            'number' => '03',
                            'title' => 'Model Development',
                            'desc' =>
                                'Our engineers design and develop custom AI models using machine learning, deep learning, and NLP techniques tailored to your specific use case.',
                            'icon' => 'fa-cogs',
                        ],
                        [
                            'number' => '04',
                            'title' => 'Training & Optimization',
                            'desc' =>
                                'We train, validate, and fine-tune models using advanced optimization methods to ensure accuracy, scalability, and real-world reliability.',
                            'icon' => 'fa-rocket',
                        ],
                        [
                            'number' => '05',
                            'title' => 'Deployment & System Integration',
                            'desc' =>
                                'Your AI goes live—securely deployed via APIs or event-driven pipelines, cloud-optimized for scale and reliability. Integration is frictionless, with zero disruption.Your AI solution is securely deployed and integrated into your infrastructure via APIs or cloud-native environments, ensuring seamless adoption and minimal disruption.',
                            'icon' => 'fa-cloud-upload-alt',
                        ],
                        [
                            'number' => '06',
                            'title' => 'Monitoring & Continuous Improvement',
                            'desc' =>
                                'We continuously monitor performance, retrain models as needed, and refine outputs, enabling your AI systems to adapt and deliver long-term value.',
                            'icon' => 'fa-sync-alt',
                        ],
                    ];
                @endphp

                @foreach ($steps as $i => $step)
                    <div class="modern-step-box flex-grow-1 d-flex flex-column align-items-center text-center p-4 position-relative"
                        style="background: rgba(255,255,255,0.10); border-radius: 1.5rem; min-width: 220px; max-width: 320px; box-shadow: 0 4px 24px 0 rgba(31,38,135,0.10); border: 1.5px solid rgba(255,255,255,0.18); transition: transform 0.2s;">
                        <div class="modern-step-icon mb-3"
                            style="background: linear-gradient(135deg, #6a82fb 0%, #fc5c7d 100%); border-radius: 50%; width: 56px; height: 56px; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px 0 rgba(31,38,135,0.10);">
                            <i class="fa {{ $step['icon'] }} text-white fs-3"></i>
                        </div>
                        <div class="modern-step-number fw-bold mb-2"
                            style="font-size: 1.5rem; color: #6a82fb; letter-spacing: 2px;">{{ $step['number'] }}</div>
                        <div class="modern-step-title fw-semibold mb-2" style="font-size: 1.15rem; color: #fff;">
                            {{ $step['title'] }}</div>
                        <div class="modern-step-desc text-white-80" style="font-size: 1rem; opacity: 0.85;">
                            {{ $step['desc'] }}</div>
                        @if ($i < count($steps) - 1)
                            <span class="modern-step-arrow d-none d-lg-block"
                                style="position: absolute; right: -30px; top: 50%; transform: translateY(-50%); font-size: 2rem; color: #6a82fb; opacity: 0.5;">
                                <i class="fa fa-arrow-right"></i>
                            </span>
                        @endif
                    </div>
                @endforeach
                <style>
                    .modern-steps-container {
                        background: transparent !important;
                    }

                    .modern-step-box:hover {
                        transform: translateY(-8px) scale(1.03);
                        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.18);
                        background: linear-gradient(120deg, rgba(106, 130, 251, 0.13) 60%, rgba(252, 92, 125, 0.13) 100%);
                    }

                    .modern-step-title {
                        background: linear-gradient(90deg, #6a82fb 0%, #fc5c7d 100%);
                        -webkit-background-clip: text;
                        -webkit-text-fill-color: transparent;
                        background-clip: text;
                    }

                    .modern-step-desc {
                        color: #e0e0e0;
                    }

                    @media (max-width: 991.98px) {
                        .modern-steps-container {
                            flex-direction: column !important;
                            gap: 1.5rem !important;
                        }

                        .modern-step-box {
                            max-width: 100% !important;
                            min-width: unset !important;
                        }

                        .modern-step-arrow {
                            display: none !important;
                        }
                    }
                </style>
            </div>

        </div>
    </section>

    @include('common.testimonial')
    <!-- Slider Section End -->
    <section class="position-relative overflow-hidden pb-50px pt-50px bg-very-light-gray">

        <div class="container position-relative">

            <div class="row justify-content-center mb-1"
                data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <div class="col-lg-6 text-center position-relative">

                    <h2 class="fw-700 alt-font text-dark-gray ls-minus-1px pb-2">Awards </h2>
                </div>
            </div>
            <div class="row row-cols-1 row-cols-lg-3 row-cols-sm-2 justify-content-center appear anime-child anime-complete"
                data-anime="{ &quot;el&quot;: &quot;childs&quot;, &quot;translateY&quot;: [50, 0], &quot;opacity&quot;: [0,1], &quot;duration&quot;: 1200, &quot;delay&quot;: 0, &quot;staggervalue&quot;: 150, &quot;easing&quot;: &quot;easeOutQuad&quot; }">
                <!-- start features box item -->
                <div class="col icon-with-text-style-03" style="">
                    <div class="feature-box p-8 award-card">
                        <div class="feature-box-icon">
                            <img src="{{ asset('images/mobile-app/app-development-01.webp') }}"
                                alt="Mobile app development" loading="lazy" decoding="async">
                        </div>
                        <div class="feature-box-content last-paragraph-no-margin">
                            <span class="d-inline-block fw-700 text-dark-gray mb-5px fs-19">App Development
                                Company of
                                the Year</span>

                        </div>
                    </div>
                </div>
                <!-- end features box item -->
                <!-- start features box item -->
                <div class="col icon-with-text-style-03" style="">
                    <div class="feature-box p-8 award-card">
                        <div class="feature-box-icon">
                            <img src="{{ asset('images/mobile-app/app-development-03.webp') }}"
                                alt="Mobile app development recognition award" loading="lazy" decoding="async">
                        </div>
                        <div class="feature-box-content last-paragraph-no-margin">
                            <span class="d-inline-block fw-700 text-dark-gray mb-5px fs-19">Best Mobile App
                                Developers
                                in Chennai</span>

                        </div>
                    </div>
                </div>
                <!-- end features box item -->
                <!-- start features box item -->
                <div class="col icon-with-text-style-03" style="">
                    <div class="feature-box p-8 award-card">
                        <div class="feature-box-icon">
                            <img src="{{ asset('images/mobile-app/app-development-05.webp') }}"
                                alt="Top mobile app development award" loading="lazy" decoding="async">
                        </div>
                        <div class="feature-box-content last-paragraph-no-margin">
                            <span class="d-inline-block fw-700 text-dark-gray mb-5px fs-19">Top Mobile App
                                Development
                                Company</span>

                        </div>
                    </div>
                </div>
                <!-- end features box item -->
                <!-- start features box item -->
                <div class="col icon-with-text-style-03" style="">
                    <div class="feature-box p-8 award-card">
                        <div class="feature-box-icon">
                            <img src="{{ asset('images/mobile-app/app-development-02.webp') }}"
                                alt="Mobile app development excellence award" loading="lazy" decoding="async">
                        </div>
                        <div class="feature-box-content last-paragraph-no-margin">
                            <span class="d-inline-block fw-700 text-dark-gray mb-5px fs-19">Top Mobile App
                                Development
                                Company in Chennai</span>

                        </div>
                    </div>
                </div>
                <!-- end features box item -->
                <!-- start features box item -->
                <div class="col icon-with-text-style-03" style="">
                    <div class="feature-box p-8 award-card">
                        <div class="feature-box-icon">
                            <img src="{{ asset('images/mobile-app/app-development-04.webp') }}"
                                alt="Best mobile app development award" loading="lazy" decoding="async">
                        </div>
                        <div class="feature-box-content last-paragraph-no-margin">
                            <span class="d-inline-block fw-700 text-dark-gray mb-5px fs-19">Best Mobile App
                                Development Services Provider</span>

                        </div>
                    </div>
                </div>
                <!-- end features box item -->
                <!-- start features box item -->
                <div class="col icon-with-text-style-03" style="">
                    <div class="feature-box p-8 award-card">
                        <div class="feature-box-icon">
                            <img src="{{ asset('images/mobile-app/app-development-06.webp') }}"
                                alt="Leading mobile app development award" loading="lazy" decoding="async">
                        </div>
                        <div class="feature-box-content last-paragraph-no-margin">
                            <span class="d-inline-block fw-700 text-dark-gray mb-5px fs-19">Leading Mobile App
                                Development Company in Chennai</span>

                        </div>
                    </div>
                </div>
                <!-- end features box item -->
            </div>
        </div>
    </section>
    <!-- Cta section start -->
    <div class="rs-cta style1 bg7 pt-70px pb-70px">
        <div class="container">
            <div class="cta-wrap">
                <div class="row align-items-center">
                    <div class="col-lg-9 col-md-12 md-pr-0 pr-148 md-pl-15 md-mb-30 md-center">
                        <div class="title-wrap">
                            <h2 class="epx-title">
                                Top AI Companies in Chennai — Why Trionova Stands Out as Your AI Service Provider Near You
                            </h2>

                            <div class="text-white">
                                Among the top AI companies in Chennai, Trionova stands out for combining deep technical
                                expertise with real business understanding. We work with businesses across e-commerce,
                                logistics, healthcare, finance, education, and real estate to build enterprise-ready AI
                                applications. As your trusted AI service provider near you in Chennai, our experts transform
                                ideas into scalable solutions with optimized backend performance and high market impact.
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-3 col-md-12 text-right d-flex">
                        <div class="button-wrapt md-center">
                            <a class="readon learn-more open-popup-link cta-btn" href="#;">
                                Talk to Our AI Experts
                            </a>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Cta section end -->
    <!--faq section start-->
    <section class="faq-section pt-50px pb-50px bg-white">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7 col-12">
                    <div class="section-heading mb-5 text-center">
                        <h5 class="h6 text-primary">FAQ</h5>
                        <h2>Do You Have Any Questions?</h2>

                    </div>
                </div>
            </div>
            <div class="accordion faq-accordion" id="accordionExample">
                <div class="row justify-content-center">

                    <div class="col-lg-6 col-12">

                        <div class="accordion-item border border-2 active">
                            <h5 class="accordion-header" id="faq-1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse-1" aria-expanded="true">
                                    1.How long does it take to build an AI solution?
                                </button>
                            </h5>
                            <div id="collapse-1" class="accordion-collapse collapse show" aria-labelledby="faq-1"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    The timeline to build an AI solution typically ranges from 6 to 8 months, depending on
                                    several factors. These include project complexity, team size, the type of AI model used,
                                    the quality and availability of data, and integration with existing systems. Smaller
                                    proof-of-concept projects may take a few weeks, while enterprise-grade AI platforms
                                    usually need more time for testing and deployment.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border border-2">
                            <h5 class="accordion-header" id="faq-2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse-2" aria-expanded="false">
                                    2. How much does AI development cost in India?

                                </button>
                            </h5>
                            <div id="collapse-2" class="accordion-collapse collapse" aria-labelledby="faq-2"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    AI development costs in India usually range between $50,000 and $500,000 (₹40 lakhs to
                                    ₹4 crores). The cost depends on factors such as the type of AI solution, development
                                    platform, model complexity, project duration, hiring model, and the expertise of the
                                    development team. Working with an experienced AI company in India often provides a
                                    cost-effective balance between quality and affordability.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border border-2">
                            <h5 class="accordion-header" id="faq-3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse-3" aria-expanded="false">
                                    3. Can AI be integrated into my existing business applications?
                                </button>
                            </h5>
                            <div id="collapse-3" class="accordion-collapse collapse" aria-labelledby="faq-3"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    Yes, AI can be seamlessly integrated into your existing business applications and IT
                                    infrastructure. Whether you want to enhance your ERP, CRM, HRMS, or customer-facing
                                    apps, AI solutions such as predictive analytics, chatbots, recommendation engines, and
                                    fraud detection can be added without disrupting your current operations.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border border-2">
                            <h5 class="accordion-header" id="faq-4">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse-4" aria-expanded="false">
                                    4. What industries benefit most from AI development in India?
                                </button>
                            </h5>
                            <div id="collapse-4" class="accordion-collapse collapse" aria-labelledby="faq-4"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    AI is highly versatile and benefits almost every industry. The most common industries
                                    adopting AI solutions in India include:
                                    <ul class="flutter-canada-ul pb-2">
                                        <li><i class="fa fa-check-circle"></i> Healthcare – predictive diagnostics &
                                            patient data analysis </li>
                                        <li><i class="fa fa-check-circle"></i> Finance & Banking – fraud detection & risk
                                            analysis </li>
                                        <li><i class="fa fa-check-circle"></i> Retail & eCommerce – personalized shopping
                                            &
                                            inventory optimization </li>
                                        <li><i class="fa fa-check-circle"></i> Manufacturing – predictive maintenance &
                                            quality control </li>
                                        <li><i class="fa fa-check-circle"></i> Logistics & Transport – smart routing &
                                            fleet management </li>
                                        <li><i class="fa fa-check-circle"></i> Real Estate – property valuation & market
                                            insights </li>

                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border border-2">
                            <h5 class="accordion-header" id="faq-5">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse-5" aria-expanded="false">
                                    5. What are the different types of AI solutions your company builds?

                                </button>
                            </h5>
                            <div id="collapse-5" class="accordion-collapse collapse" aria-labelledby="faq-5"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    We deliver a wide range of AI-powered solutions tailored to business needs, including:
                                    <ul class="flutter-canada-ul pb-2">
                                        <li><i class="fa fa-check-circle"></i>Generative AI (text, image, code automation)
                                        </li>
                                        <li><i class="fa fa-check-circle"></i> NLP & Chatbots (multilingual, contextual,
                                            conversational AI) </li>
                                        <li><i class="fa fa-check-circle"></i> Computer Vision (image recognition, video
                                            analysis, biometric systems) </li>
                                        <li><i class="fa fa-check-circle"></i> AI Agents & Co-Pilots (decision-making &
                                            automation tools) </li>
                                        <li><i class="fa fa-check-circle"></i> Predictive Analytics (forecasting & trend
                                            prediction) </li>
                                        <li><i class="fa fa-check-circle"></i> AI Security Tools (threat detection &
                                            anomaly detection) </li>
                                        <li><i class="fa fa-check-circle"></i> AI for IoT & Edge AI (real-time data
                                            processing on devices) </li>

                                    </ul>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-lg-6">
                        <div class="accordion-item border border-2">
                            <h5 class="accordion-header" id="faq-6">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse-6" aria-expanded="false">
                                    6. How do you ensure the security and compliance of AI solutions?

                                </button>
                            </h5>
                            <div id="collapse-6" class="accordion-collapse collapse" aria-labelledby="faq-6"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    We follow international security and compliance standards like GDPR, HIPAA, ISO 27001,
                                    SOC 2, and PCI-DSS while developing AI solutions. Our security practices include:
                                    <ul class="flutter-canada-ul pb-2">
                                        <li><i class="fa fa-check-circle"></i>End-to-end encryption
                                        </li>
                                        <li><i class="fa fa-check-circle"></i> Secure data pipelines </li>
                                        <li><i class="fa fa-check-circle"></i>Continuous threat monitoring </li>
                                        <li><i class="fa fa-check-circle"></i> Bias detection in AI models </li>
                                        <li><i class="fa fa-check-circle"></i> Regular audits and compliance testing
                                        </li>

                                    </ul>
                                    This ensures that your AI solution is not only powerful but also safe and
                                    regulation-compliant.

                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border border-2">
                            <h5 class="accordion-header" id="faq-7">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse-7" aria-expanded="false">
                                    7. Can AI help improve decision-making in my business?

                                </button>
                            </h5>
                            <div id="collapse-7" class="accordion-collapse collapse" aria-labelledby="faq-7"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    Absolutely. AI solutions provide data-driven insights by analyzing historical data,
                                    spotting hidden trends, and predicting future outcomes. Businesses use AI-powered
                                    Business Intelligence (BI) tools, predictive analytics, and NLP dashboards to make
                                    smarter, faster, and more reliable decisions.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border border-2">
                            <h5 class="accordion-header" id="faq-8">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse-8" aria-expanded="false">
                                    8. Do you offer custom AI development or pre-built solutions?
                                </button>
                            </h5>
                            <div id="collapse-8" class="accordion-collapse collapse" aria-labelledby="faq-8"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    We specialize in custom AI development tailored to your business needs, ensuring that
                                    the AI models align with your unique workflows, goals, and datasets. However, we also
                                    provide pre-trained AI models and APIs for businesses that want quick deployment without
                                    heavy investment.

                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border border-2">
                            <h5 class="accordion-header" id="faq-9">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse-9" aria-expanded="false">
                                    9. Why choose an AI development company in India like Trionova?

                                </button>
                            </h5>
                            <div id="collapse-9" class="accordion-collapse collapse" aria-labelledby="faq-9"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    Choosing an AI development company in India offers a blend of world-class expertise and
                                    cost efficiency. At Trionova, we combine 10+ years of IT experience, a team of certified
                                    AI engineers, and partnerships with
                                    leading cloud providers (AWS, Azure, GCP) to deliver scalable, future-ready solutions
                                    that align with global standards—all at competitive pricing compared to North America or
                                    Europe.

                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border border-2">
                            <h5 class="accordion-header" id="faq-10">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse-10" aria-expanded="false">
                                    10. How do I get started with AI development for my business?
                                </button>
                            </h5>
                            <div id="collapse-10" class="accordion-collapse collapse" aria-labelledby="faq-10"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    Getting started is simple:
                                    <ul class="flutter-canada-ul pb-2">
                                        <li><i class="fa fa-check-circle"></i> Define your business goals and the
                                            challenges you want AI to solve.
                                        </li>
                                        <li><i class="fa fa-check-circle"></i> Consult with our AI experts to evaluate
                                            opportunities and create a roadmap. </li>
                                        <li><i class="fa fa-check-circle"></i>Develop a proof of concept (POC) to test
                                            feasibility. </li>
                                        <li><i class="fa fa-check-circle"></i> Scale into a full AI product with
                                            continuous improvement.
                                        </li>

                                    </ul>
                                    At Trionova, we guide you through every step of the journey—from ideation to deployment
                                    and beyond.
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>


    {{-- Popup Form --}}

    {{-- <div id="call-to-action"
            class="container subscribe-popup contact-form-style-01 position-relative text-center mfp-hide">
            <div class="row g-0 align-items-stretch ">

                <!-- Left Side: Image -->
                <div class="col-lg-6 col-md-12 br-17px">
                    <img src="{{ asset('images/mobile-app/cta.webp') }}" alt="App Promo"
                        class="img-fluid w-100 h-100 object-fit-cover br-17px" loading="lazy" decoding="async">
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
                        <h2>Let's get you set up.</h2>
                        <p>
                            We specialize in building scalable, secure, and high-performance software solutions that help
                            businesses streamline operations and stay ahead of the competition. Whether you need a custom
                            web application, enterprise system, or mobile solution, our team is ready to deliver excellence
                            at every stage. Share your project requirements with us, and let’s create something exceptional
                            that drives measurable results.
                        </p>
                    </div>

                    <div class="margin-contain">
                        <h2>More than four million businesses around the world.</h2>

                        {{-- swiper --}}

                        <div class="sponsor-slider">
                            <div class="slider-track">

                                <!-- ===== SET 1 ===== -->
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum"><img src="{{ asset('images/images/ride.webp') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client2.jpg') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client3.jpg') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client4.jpg') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client5.jpg') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client6.jpg') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client7.jpg') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client8.jpg') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client9.jpg') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client10.jpg') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client11.webp') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client16.webp') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client17.png') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client18.png') }}" loading="lazy" decoding="async"></div>
                                </div>

                                <!-- ===== SET 2 (DUPLICATE) ===== -->
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum"><img src="{{ asset('images/images/ride.webp') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client2.jpg') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client3.jpg') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client4.jpg') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client5.jpg') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client6.jpg') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client7.jpg') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client8.jpg') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client9.jpg') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client10.jpg') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client11.webp') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client16.webp') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client17.png') }}" loading="lazy" decoding="async"></div>
                                </div>
                                <div class="sponsor">
                                    <div class="sponsor-card sponsor-platinum  "><img src="{{ asset('images/images/client18.png') }}" loading="lazy" decoding="async"></div>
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



    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- <script>
        $(function() {
            var $win = $(window);
            var $section = $('.sticky-container-section').first(); // section
            var $leftCol = $section.find('.col-lg-6').first(); // left column
            var $sticky = $leftCol.find('.sticky-content').first(); // sticky box
            var topOffset = 100; // distance from top (px)

            if (!$section.length || !$leftCol.length || !$sticky.length) return;

            // Ensure section is positioned relative (for absolute positioning)
            $section.css('position', 'relative');

            var ticking = false;

            function resetStickyStyles() {
                $sticky.css({
                    position: '',
                    top: '',
                    left: '',
                    width: ''
                }).removeClass('sticky-fixed sticky-absolute');
            }

            function updateSticky() {
                var winWidth = $win.width();
                if (winWidth < 992) { // disable sticky on small screens
                    resetStickyStyles();
                    return;
                }

                var scrollTop = $win.scrollTop();
                var sectionTop = $section.offset().top;
                var sectionHeight = $section.outerHeight();
                var stickyHeight = $sticky.outerHeight();
                var leftColOffset = $leftCol.offset().left; // document left for fixed
                var leftInSection = $leftCol.position().left; // relative left for absolute
                var leftColWidth = $leftCol.outerWidth();

                // If sticky is taller than viewport (with offset), disable
                if (stickyHeight + topOffset > $win.height()) {
                    resetStickyStyles();
                    return;
                }

                // Start fixing when top reaches section
                var fixStart = sectionTop - topOffset;
                // Stop fixing when sticky bottom touches section bottom
                var fixEnd = (sectionTop + sectionHeight) - stickyHeight;

                if (scrollTop >= fixStart && scrollTop <= fixEnd) {
                    // Fixed to viewport
                    $sticky.css({
                        position: 'fixed',
                        top: topOffset + 'px',
                        left: leftColOffset + 'px',
                        width: leftColWidth + 'px'
                    }).removeClass('sticky-absolute').addClass('sticky-fixed');
                } else if (scrollTop > fixEnd) {
                    // Stick to bottom of section
                    var absTop = sectionHeight - stickyHeight;
                    $sticky.css({
                        position: 'absolute',
                        top: absTop + 'px',
                        left: leftInSection + 'px',
                        width: leftColWidth + 'px'
                    }).removeClass('sticky-fixed').addClass('sticky-absolute');
                } else {
                    // Before section starts
                    resetStickyStyles();
                }
            }

            // Scroll handler (RAF throttled)
            $win.on('scroll', function() {
                if (!ticking) {
                    ticking = true;
                    requestAnimationFrame(function() {
                        updateSticky();
                        ticking = false;
                    });
                }
            });

            // Resize/load handler
            $win.on('resize load', function() {
                resetStickyStyles();
                setTimeout(updateSticky, 50); // recalc after layout settles
            });

            // Initial run
            updateSticky();
        });
        $(function() {
            $(".content-hover").one("mouseenter", function() {
                $(this).find(".scrollable-content").addClass("active");
            });
        });
    </script> -->


    <script>
        $(function() {

            var $win = $(window);
            var $section = $('.sticky-container-section').first();
            var $leftCol = $section.find('.col-lg-6').first();
            var $sticky = $leftCol.find('.sticky-content').first();

            var topOffset = 100;
            var stopOffset = 90;
            var ticking = false;

            if (!$section.length || !$leftCol.length || !$sticky.length) return;

            // Ensure section can contain absolute element
            $section.css('position', 'relative');

            function resetSticky() {
                $sticky.css({
                    position: '',
                    top: '',
                    left: '',
                    width: ''
                }).removeClass('sticky-fixed sticky-absolute');
            }

            function updateSticky() {

                // Disable on small screens
                if ($win.width() < 992) {
                    resetSticky();
                    return;
                }

                var scrollTop = $win.scrollTop();
                var sectionTop = $section.offset().top;
                var sectionHeight = $section.outerHeight();
                var stickyHeight = $sticky.outerHeight();
                var winHeight = $win.height();

                // Prevent breaking if sticky is too tall
                if (stickyHeight + topOffset > winHeight) {
                    resetSticky();
                    return;
                }

                var leftOffset = $leftCol.offset().left;
                var leftRelative = $leftCol.position().left;
                var colWidth = $leftCol.outerWidth();

                var fixStart = sectionTop - topOffset;

                // 👇 EARLY STOP POINT (IMPORTANT FIX)
                var fixEnd = (sectionTop + sectionHeight) - stickyHeight - stopOffset;

                if (scrollTop >= fixStart && scrollTop <= fixEnd) {
                    // FIXED STATE
                    $sticky.css({
                        position: 'fixed',
                        top: topOffset + 'px',
                        left: leftOffset + 'px',
                        width: colWidth + 'px'
                    }).removeClass('sticky-absolute').addClass('sticky-fixed');

                } else if (scrollTop > fixEnd) {
                    // ABSOLUTE STATE (STOPS EARLY)
                    $sticky.css({
                        position: 'absolute',
                        top: (sectionHeight - stickyHeight - stopOffset) + 'px',
                        left: leftRelative + 'px',
                        width: colWidth + 'px'
                    }).removeClass('sticky-fixed').addClass('sticky-absolute');

                } else {
                    // NORMAL STATE
                    resetSticky();
                }
            }

            // Scroll (RAF throttled)
            $win.on('scroll', function() {
                if (!ticking) {
                    ticking = true;
                    requestAnimationFrame(function() {
                        updateSticky();
                        ticking = false;
                    });
                }
            });

            // Resize / Load
            $win.on('resize load', function() {
                resetSticky();
                setTimeout(updateSticky, 60);
            });

            // Initial run
            updateSticky();
        });


        // Optional hover activation logic
        $(function() {
            $(".content-hover").one("mouseenter", function() {
                $(this).find(".scrollable-content").addClass("active");
            });
        });
    </script>





    <script>
        $(function() {
            var $win = $(window);
            var $section = $('.ai-comlince-container').first(); // section
            var $leftCol = $section.find('.col-lg-12').first(); // left column
            var $sticky = $leftCol.find('.sticky-content').first(); // sticky box
            var topOffset = 89; // distance from top (px)

            if (!$section.length || !$leftCol.length || !$sticky.length) return;

            // Ensure section is positioned relative (for absolute positioning)
            $section.css('position', 'relative');

            var ticking = false;

            function resetStickyStyles() {
                $sticky.css({
                    position: '',
                    top: '',
                    left: '',
                    width: ''
                }).removeClass('sticky-fixed sticky-absolute');
            }

            function updateSticky() {
                var winWidth = $win.width();
                if (winWidth < 992) { // disable sticky on small screens
                    resetStickyStyles();
                    return;
                }

                var scrollTop = $win.scrollTop();
                var sectionTop = $section.offset().top;
                var sectionHeight = $section.outerHeight();
                var stickyHeight = $sticky.outerHeight();
                var leftColOffset = $leftCol.offset().left; // document left for fixed
                var leftInSection = $leftCol.position().left; // relative left for absolute
                var leftColWidth = $leftCol.outerWidth();

                // If sticky is taller than viewport (with offset), disable
                if (stickyHeight + topOffset > $win.height()) {
                    resetStickyStyles();
                    return;
                }

                // Start fixing when top reaches section
                var fixStart = sectionTop - topOffset;
                // Stop fixing when sticky bottom touches section bottom
                var fixEnd = (sectionTop + sectionHeight) - stickyHeight;

                if (scrollTop >= fixStart && scrollTop <= fixEnd) {
                    // Fixed to viewport
                    $sticky.css({
                        position: 'fixed',
                        top: topOffset + 'px',
                        left: leftColOffset + 'px',
                        width: leftColWidth + 'px'
                    }).removeClass('sticky-absolute').addClass('sticky-fixed');
                } else if (scrollTop > fixEnd) {
                    // Stick to bottom of section
                    var absTop = sectionHeight - stickyHeight;
                    $sticky.css({
                        position: 'absolute',
                        top: absTop + 'px',
                        left: leftInSection + 'px',
                        width: leftColWidth + 'px'
                    }).removeClass('sticky-fixed').addClass('sticky-absolute');
                } else {
                    // Before section starts
                    resetStickyStyles();
                }
            }

            // Scroll handler (RAF throttled)
            $win.on('scroll', function() {
                if (!ticking) {
                    ticking = true;
                    requestAnimationFrame(function() {
                        updateSticky();
                        ticking = false;
                    });
                }
            });

            // Resize/load handler
            $win.on('resize load', function() {
                resetStickyStyles();
                setTimeout(updateSticky, 50); // recalc after layout settles
            });

            // Initial run
            updateSticky();
        });
        $(function() {
            $(".content-hover").one("mouseenter", function() {
                $(this).find(".scrollable-content").addClass("active");
            });
        });
    </script>

@endsection
