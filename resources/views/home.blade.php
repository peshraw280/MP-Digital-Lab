@extends('layouts.app')

@section('title', 'MP Digital Lab | Software Development & Digital Solutions')

@section('content')

{{-- Hero Section --}}
<section class="hero-section" id="home">
    <div class="container text-center">
        <div class="navy-gradient-box d-inline-block p-4 mb-4">
            <h1 class="hero-logo">
                <span class="hero-logo-main">MP</span>
                <span class="hero-logo-sub">Digital Lab</span>
            </h1>
        </div>

        <p class="hero-subtitle">
            SOFTWARE DEVELOPMENT • DIGITAL SOLUTIONS • BUSINESS TRANSFORMATION
        </p>

        <p class="hero-description">
            We develop cutting-edge software solutions, custom ERP systems,
            financial platforms, and digital products that transform businesses.
        </p>

     <a href="#portfolio" class="cta-button me-3">
    {{ $hero->button_one_text ?? 'View Our Work' }}
    </a>

       <a href="#contact" class="cta-button">
    {{ $hero->button_two_text ?? 'Start a Project' }}
         </a>



    </div>
</section>


<!-- Solutions Section -->
<section class="works-section" id="works">
    <div class="container">
        <h2 class="section-title text-center">Our Solutions</h2>
        <div class="row">
            @foreach($works as $work)
                <div class="col-lg-4 col-md-6">
                    <div class="work-card">
                        <div class="work-image">
                            <i class="{{ $work->icon }}"></i>
                        </div>
                        <div class="work-content">
                            <div class="work-number">{{ $work->number }}</div>
                            <h3>{{ $work->title }}</h3>
                            <p>{{ $work->description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="services-section" id="services">
    <div class="container">
        <h2 class="section-title text-center">Our Services</h2>

        <div class="service-tabs d-flex justify-content-center flex-wrap mb-5">
            @foreach($services as $service)
                <button class="service-tab {{ $loop->first ? 'active' : '' }}" data-service="{{ $service->slug }}">
                    {{ $service->title }}
                </button>
            @endforeach
        </div>

        @foreach($services as $service)
            <div class="service-content {{ $loop->first ? 'active' : '' }}" id="{{ $service->slug }}-service">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="service-image">
                            <i class="{{ $service->icon }}"></i>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="service-details">
                            <h3>{{ $service->title }}</h3>
                            <p>{{ $service->description }}</p>
                            <ul>
                                @foreach($service->list_items as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>


    
<!-- About Section -->
<section class="about-section" id="about">
    <div class="container">
        {{-- About Main Content --}}
        <h2 class="section-title">{{ $aboutSection->title }}</h2>
        <div class="row">
            <div class="col-lg-6">
                <div class="about-content">
                    <h3 class="mb-4">{{ $aboutSection->icon_title }}</h3>
                    <p>{{ $aboutSection->description }}</p>
                    <p>{{ $aboutSection->icon_subtitle }}</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="navy-gradient-box h-100 d-flex align-items-center justify-content-center">
                    <div class="text-center">
                        <i class="fas fa-brain mb-3" style="font-size: 4rem; color: var(--accent-teal);"></i>
                        <h4 class="text-light">{{ $aboutSection->icon_title }}</h4>
                        <p class="text-light">{{ $aboutSection->icon_subtitle }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Why Choose Us Section --}}
        <div class="why-choose-us mt-5">
            <h3 class="section-title text-center mb-5">Why Choose Us?</h3>
            <div class="row">
                @foreach($aboutReasons as $reason)
                    <div class="col-lg-4 col-md-6">
                        <div class="reason-box">
                            <div class="reason-icon">
                                <i class="{{ $reason->icon }}"></i>
                            </div>
                            <h4>{{ $reason->title }}</h4>
                            <p>{{ $reason->description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>



<!-- Clients Section -->
<section class="brands-section" id="clients">
    <div class="container">
        <h2 class="section-title text-center">Our Brands</h2>

        <div class="brands-container">
            @foreach($clients as $client)
                <a href="{{ $client->website }}"
                   target="_blank"
                   class="brand-card"
                   title="{{ $client->name }}">

                    <img
                        src="{{ asset($client->logo) }}"
                        alt="{{ $client->name }}"
                    >

                </a>
            @endforeach
        </div>
    </div>
</section>


<!-- Portfolio Section -->
    <section class="portfolio-section" id="portfolio">
     <div class="container">
        <h2 class="section-title text-center">Our Portfolio</h2>
        <p class="text-center mb-5">Explore our recent projects and case studies</p>

        <div class="row">
            @foreach($portfolios as $project)
                <div class="col-lg-6 mb-4">
                    <div class="navy-gradient-box h-100 d-flex align-items-center justify-content-center">
                        <div class="text-center">
                            @if($project->icon)
                                <i class="{{ $project->icon }}" style="font-size: 4rem; color: var(--accent-teal);"></i>
                            @elseif($project->image)
                                <img src="{{ asset($project->image) }}" alt="{{ $project->title }}" style="max-width: 80px;">
                            @endif
                            <h4 class="text-light mt-3">{{ $project->title }}</h4>
                            <p class="text-light">{{ $project->description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
     </div>
    </section>




<!-- Contact Section -->
<section class="contact-section" id="contact">
    <div class="container">
        <h2 class="section-title text-center">Contact Us</h2>
        <p class="text-center mb-5">Let's discuss your next digital project</p>

        <div class="row">
            <!-- Contact Info -->
            <div class="col-lg-5 mb-4 mb-lg-0">
                <div class="contact-info-box">
                    <h3 class="mb-4">Get In Touch</h3>

                    <!-- Location -->
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div>
                            <h5>{{ $contact->location_title ?? 'Location' }}</h5>
                            <p>{!! nl2br($contact->location ?? '') !!}</p>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fas fa-phone"></i></div>
                        <div>
                            <h5>{{ $contact->phone_title ?? 'Phone' }}</h5>
                            <p>{!! nl2br($contact->phone ?? '') !!}</p>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                        <div>
                            <h5>{{ $contact->email_title ?? 'Email' }}</h5>
                            <p>{!! nl2br($contact->email ?? '') !!}</p>
                        </div>
                    </div>

                    <!-- Working Hours -->
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fas fa-clock"></i></div>
                        <div>
                            <h5>{{ $contact->hours_title ?? 'Hours' }}</h5>
                            <p>{!! nl2br($contact->hours ?? '') !!}</p>
                        </div>
                    </div>

                    <!-- Social Links -->
                    @php
                        $socialLinks = json_decode($contact->social_links, true) ?? [];
                    @endphp

                    @if(!empty($socialLinks))
                        <div class="social-icons mt-3">
                            @foreach($socialLinks as $social)
                                <a href="{{ $social['link'] ?? '#' }}" class="social-icon" target="_blank">
                                    <i class="{{ $social['icon'] ?? '' }}"></i>
                                </a>
                            @endforeach
                        </div>
                    @endif

                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="contact-form">
                    <h3 class="mb-4">Start Your Project</h3>
                    <form id="contactForm">
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" class="form-control" placeholder="Your Name" required>
                            </div>
                            <div class="col-md-6">
                                <input type="email" class="form-control" placeholder="Your Email" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" class="form-control" placeholder="Company" required>
                            </div>
                            <div class="col-md-6">
                                <select class="form-control" required>
                                    <option value="" disabled selected>Project Type</option>
                                    <option>Web Development</option>
                                    <option>ERP System</option>
                                    <option>Mobile App</option>
                                    <option>UI/UX Design</option>
                                    <option>IT Consulting</option>
                                    <option>Other</option>
                                </select>
                            </div>
                        </div>
                        <textarea class="form-control" rows="5" placeholder="Tell us about your project requirements" required></textarea>
                        <button type="submit" class="submit-btn">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>




    <!-- Back to Top Button -->
    <a href="#home" class="back-to-top">
        <i class="fas fa-chevron-up"></i>
    </a>

  
@endsection
