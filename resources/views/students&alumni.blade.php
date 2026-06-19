@extends('layouts.app')

@section('content')

    <div class="space100"></div>
   
    <div class="wrapper inverse-text" style="background: linear-gradient(135deg, #5b0000 0%, #8b0000 100%);">
        <div class="container" style="padding-top: 70px; padding-bottom: 40px;">
            <div class="row">
                <div class="text-left">
                    <h2 class="title-dark-red mb-20" style="color: #ffffff; font-weight: bold; font-size: 3rem;">Students & Alumni</h2>
                    <p class="dislay-3" style="font-size: 1.2rem; font-weight: semi-bold; color: #D4AF37;">ORGANIZATIONS, PROJECTS & TRACER STUDY</p>
                </div>
            </div>
        </div>
    </div>

    <div class="wrapper inverse-text" style="background: #D4AF37;">
        <div class="container" style="padding-top: 1px; padding-bottom: 3px;">
        </div>
    </div>

    <div class="wrapper light-wrapper">
        <div class="container inner text-center">
            <h2 class="section-title" style="color: #800000; font-weight: bold; font-size: 2rem;">Student Life & Achievements</h2>

            {{-- This is the yellow line under the title --}}
            <div style="width: 100px; height: 4px; background-color: #d8a027; margin: 15px auto 40px auto;"></div>    
      
            <div class="space40"></div>
            
            <div class="row text-left">
    
                <div class="col-lg-5 mb-5" style="padding-right: 40px;">
                    <div class="d-flex flex-column justify-content-center text-justify" style="background: #ffffff; padding: 40px; border-radius: 10px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);">
                        
                        <h3 style="color: #000; font-weight: bold; margin-bottom: 25px; font-size: 1.1rem;">Student Organization & Activities</h3>

                        <div class="mb-4 pb-3" style="border-bottom: 1px solid #eaeaea;">
                            <h5 style="font-size: 0.8rem; font-weight: bold; margin-bottom: 8px;">
                                <a href="{{ url('/organizations/hima-is') }}" style="color: #8b0000; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#d8a027'" onmouseout="this.style.color='#8b0000'">HIMA-IS (IS Student Association)</a>
                            </h5>
                            <p style="color: #777777; line-height: 1.5; margin-bottom: 0; font-size: 0.75rem; text-align: justify;">
                                The core representative body for Information Systems students. HIMA-IS organizes tech seminars, networking events with industry professionals, and student welfare initiatives.
                            </p>
                        </div>

                        <div class="mb-4 pb-3" style="border-bottom: 1px solid #eaeaea;">
                            <h5 style="font-size: 0.8rem; font-weight: bold; margin-bottom: 8px;">
                                <a href="{{ url('/organizations/fintech') }}" style="color: #8b0000; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#d8a027'" onmouseout="this.style.color='#8b0000'">FinTech & Blockchain Society</a>
                            </h5>
                            <p style="color: #777777; line-height: 1.5; margin-bottom: 0; font-size: 0.75rem; text-align: justify;">
                                A collaborative space exploring the intersection of finance and modern technology. Members analyze market trends and discuss digital banking innovations.
                            </p>
                        </div>

                        <div class="mb-0">
                            <h5 style="font-size: 0.8rem; font-weight: bold; margin-bottom: 8px;">
                                <a href="{{ url('/organizations/iot-club') }}" style="color: #8b0000; text-decoration: none; transition: color 0.2s;" onmouseover="this.style.color='#d8a027'" onmouseout="this.style.color='#8b0000'">IoT & Smart Systems Innovation Club</a>
                            </h5>
                            <p style="color: #777777; line-height: 1.5; margin-bottom: 0; font-size: 0.75rem; text-align: justify;">
                                A hands-on community where students design and build automated systems and connected devices, turning conceptual ideas into working prototypes.
                            </p>
                        </div>

                    </div>
                </div>

                <div class="col-lg-7 mb-5">
                    
                    <div class="d-flex justify-content-between align-items-end mb-4" style="padding-top: 10px;">
                        <h3 style="color: #000; font-weight: bold; margin-bottom: 0; font-size: 1.1rem;">Student Project & Achievement Gallery</h3>
                        <a href="{{ url('/projects') }}" style="color: #d8a027; font-weight: bold; font-size: 0.85rem; text-decoration: none; letter-spacing: 0.5px;">View All &rarr;</a>
                    </div>

                    <div class="row">
                        @foreach($projects as $project)
                        <div class="col-md-6 mb-4">
                            
                            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#mainProjectModal{{ $project->id }}" style="text-decoration: none;">
                                <div class="d-flex flex-column" style="background: #ffffff; border: 1px solid #eaeaea; border-radius: 10px; padding: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); transition: border-color 0.3s ease, box-shadow 0.3s ease;"
                                     onmouseover="this.style.borderColor='#d8a027'; this.style.boxShadow='0 6px 20px rgba(216,160,39,0.15)';" 
                                     onmouseout="this.style.borderColor='#eaeaea'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.03)';">
                                    
                                    <div style="border-radius: 6px; margin-bottom: 15px; overflow: hidden; height: 160px; background: #f4f4f4;">
                                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #aaaaaa; font-size: 0.8rem; transition: transform 0.4s ease; background-image: url('{{ $project->image ?? 'https://picsum.photos/seed/'.$project->id.'/600/400' }}'); background-size: cover; background-position: center;" 
                                             onmouseover="this.style.transform='scale(1.08)'" 
                                             onmouseout="this.style.transform='scale(1)'">
                                        </div>
                                    </div>
                                    <h5 class="text-center" style="font-size: 0.85rem; font-weight: bold; margin-bottom: 5px; color: #8b0000;">{{ $project->title }}</h5>
                                </div>
                            </a>

                            <div class="modal fade text-left" id="mainProjectModal{{ $project->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 15px 40px rgba(0,0,0,0.3); overflow: hidden;">
                                        
                                        <div class="modal-header" style="background-color: #ffffff; border-bottom: 2px solid #fdf5e6; padding: 20px 30px;">
                                            <h5 class="modal-title" style="color: #8b0000; font-weight: bold; font-size: 1.5rem;">
                                                {{ $project->title }}
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="color: #8b0000;"></button>
                                        </div>
                                        
                                        <div class="modal-body" style="padding: 30px;">
                                            <div class="mb-4 text-center">
                                                <span style="background-color: #fdf5e6; color: #d8a027; font-size: 0.85rem; font-weight: bold; padding: 6px 15px; border-radius: 20px; text-transform: uppercase; letter-spacing: 1px;">
                                                    {{ $project->category }}
                                                </span>
                                            </div>

                                            <div style="border-radius: 8px; margin-bottom: 25px; height: 350px; background: #f4f4f4; background-image: url('{{ $project->image ?? 'https://picsum.photos/seed/'.$project->id.'/800/500' }}'); background-size: cover; background-position: center;">
                                            </div>

                                            <h6 style="color: #000; font-weight: bold; margin-bottom: 12px; font-size: 1.1rem;">Project Overview</h6>
                                            <p style="color: #555555; line-height: 1.7; text-align: justify; font-size: 0.95rem;">
                                                {{ $project->description }}
                                            </p>
                                        </div>

                                        <div class="modal-footer" style="border-top: none; padding: 15px 30px 25px; background-color: #ffffff;">
                                            <button type="button" style="background-color: #8b0000; color: #ffffff; border: none; padding: 10px 25px; border-radius: 6px; font-weight: bold; transition: background-color 0.2s; cursor: pointer;" 
                                                    data-bs-dismiss="modal" 
                                                    onmouseover="this.style.backgroundColor='#d8a027'" 
                                                    onmouseout="this.style.backgroundColor='#8b0000'">
                                                Close Details
                                            </button>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                        @endforeach
                    </div> </div> </div> </div> </div> <div class="container"> 
        <div class="mt-5 mb-5" style="background-color: #5e0000; padding: 75px 20px; border-radius: 10px; text-align: center;">
            <h2 style="color: #d8a027; font-weight: bold; margin-bottom: 35px; font-size: 1.8rem;">Tracer Study & Alumni Database</h2>
            
            <p style="color: #ffffff; max-width: 650px; margin: 0 auto 35px auto; line-height: 1.5; font-size: 0.95rem;">
                Our graduates hold a 95% employment rate within 3 months of graduation. Explore career paths across Digital Banks, Consulting Firms, and Tech Giants.
            </p>
            
            <div class="d-flex justify-content-center align-items-center flex-wrap">
                <a href="#" style="background-color: #ffffff; color: #5e0000; font-weight: bold; padding: 12px 25px; border-radius: 5px; text-decoration: none; margin: 0 10px; border: 2px solid #ffffff; font-size: 0.9rem; transition: border-color 0.3s ease;" 
                  onmouseover="this.style.borderColor='#d8a027'" 
                  onmouseout="this.style.borderColor='#ffffff'">
                    Access Alumni Network
                </a>
                
                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#tracerModal" style="background-color: transparent; color: #d8a027; font-weight: bold; padding: 12px 25px; border-radius: 5px; text-decoration: none; border: 2px solid #d8a027; margin: 0 10px; font-size: 0.9rem; transition: all 0.3s ease;" 
                    onmouseover="this.style.backgroundColor='#d8a027'; this.style.color='#ffffff';" 
                    onmouseout="this.style.backgroundColor='transparent'; this.style.color='#d8a027';">
                        View Tracer Result
                </a>
            </div>
        </div>
    </div> 

    <div class="modal fade text-left" id="tracerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        {{-- i think we must build database for this one, but for now we only type it here not in the database  --}}
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 15px 40px rgba(0,0,0,0.3); overflow: hidden;">
            
            <div class="modal-header" style="background-color: #5b0000; padding: 25px 30px; border-bottom: 4px solid #d8a027;">
                <div>
                    <h5 class="modal-title" style="color: #ffffff; font-weight: bold; font-size: 1.8rem; margin-bottom: 5px;">
                        2025 Tracer Study Results
                    </h5>
                    <p style="color: rgba(255,255,255,0.8); margin: 0; font-size: 0.9rem;">Information Systems Graduate Employment Data</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body" style="padding: 35px 30px; background-color: #fcfcfc;">
                
                <div class="row text-center mb-5">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <div style="background: #ffffff; padding: 20px; border-radius: 8px; border: 1px solid #eaeaea; box-shadow: 0 4px 10px rgba(0,0,0,0.02);">
                            <h2 style="color: #8b0000; font-weight: bold; font-size: 2.5rem; margin-bottom: 5px;">95%</h2>
                            <p style="color: #777777; font-weight: bold; font-size: 0.85rem; margin: 0; text-transform: uppercase;">Employed in <br>3 Months</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <div style="background: #ffffff; padding: 20px; border-radius: 8px; border: 1px solid #eaeaea; box-shadow: 0 4px 10px rgba(0,0,0,0.02);">
                            <h2 style="color: #d8a027; font-weight: bold; font-size: 2.5rem; margin-bottom: 5px;">$85k</h2>
                            <p style="color: #777777; font-weight: bold; font-size: 0.85rem; margin: 0; text-transform: uppercase;">Average Starting<br>Salary</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div style="background: #ffffff; padding: 20px; border-radius: 8px; border: 1px solid #eaeaea; box-shadow: 0 4px 10px rgba(0,0,0,0.02);">
                            <h2 style="color: #8b0000; font-weight: bold; font-size: 2.5rem; margin-bottom: 5px;">100+</h2>
                            <p style="color: #777777; font-weight: bold; font-size: 0.85rem; margin: 0; text-transform: uppercase;">Global Hiring<br>Partners</p>
                        </div>
                    </div>
                </div>

                <h6 style="color: #000; font-weight: bold; margin-bottom: 20px; font-size: 1.2rem;">Graduate Career Sectors</h6>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between" style="font-size: 0.9rem; font-weight: bold; margin-bottom: 5px;">
                        <span style="color: #444;">Tech Giants (Google, Microsoft, GoTo)</span>
                        <span style="color: #8b0000;">45%</span>
                    </div>
                    <div class="progress" style="height: 12px; border-radius: 6px; background-color: #eaeaea;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 45%; background-color: #8b0000;" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between" style="font-size: 0.9rem; font-weight: bold; margin-bottom: 5px;">
                        <span style="color: #444;">Digital Banks & FinTech</span>
                        <span style="color: #d8a027;">35%</span>
                    </div>
                    <div class="progress" style="height: 12px; border-radius: 6px; background-color: #eaeaea;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 35%; background-color: #d8a027;" aria-valuenow="35" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between" style="font-size: 0.9rem; font-weight: bold; margin-bottom: 5px;">
                        <span style="color: #444;">IT Consulting Firms</span>
                        <span style="color: #333333;">15%</span>
                    </div>
                    <div class="progress" style="height: 12px; border-radius: 6px; background-color: #eaeaea;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 15%; background-color: #333333;" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between" style="font-size: 0.9rem; font-weight: bold; margin-bottom: 5px;">
                        <span style="color: #444;">Venture-Backed Startups</span>
                        <span style="color: #777777;">5%</span>
                    </div>
                    <div class="progress" style="height: 12px; border-radius: 6px; background-color: #eaeaea;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 5%; background-color: #777777;" aria-valuenow="5" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>

            <div class="modal-footer" style="border-top: 1px solid #eaeaea; padding: 15px 30px; background-color: #ffffff; justify-content: center;">
                            <button type="button" style="background-color: transparent; color: #8b0000; border: 2px solid #8b0000; padding: 8px 25px; border-radius: 5px; font-weight: bold; transition: all 0.2s; cursor: pointer;" 
                                    data-bs-dismiss="modal" 
                                    onmouseover="this.style.backgroundColor='#8b0000'; this.style.color='#ffffff';" 
                                    onmouseout="this.style.backgroundColor='transparent'; this.style.color='#8b0000';">
                                Close Report
                            </button>
                        </div>

                    </div>
                </div>
            </div>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <div class="container mt-5 mb-5">
      <div class="space60"></div>
        
        <div class="swiper testimonialSwiper" style="padding-bottom: 40px;">
            <div class="swiper-wrapper">
                
                @foreach($testimonials as $testimonial)
                <div class="swiper-slide">
                    <div style="background: #ffffff; border: 1px solid #eaeaea; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); height: 100%; display: flex; flex-direction: column;">
                        
                        <div style="margin-bottom: 20px;">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#d8a027" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="5"></circle>
                                <polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline>
                            </svg>
                        </div>

                        <p style="color: #666666; font-style: italic; line-height: 1.6; font-size: 0.9rem; flex-grow: 1;">
                            "{{ $testimonial->quote }}"
                        </p>

                        <div style="margin-top: 20px;">
                            <h6 style="color: #8b0000; font-weight: bold; margin-bottom: 1px; font-size: 0.95rem;">{{ $testimonial->name }}</h6>
                            <p style="color: #999999; font-size: 0.77rem; margin-bottom: 0;">{{ $testimonial->position }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
                
            </div>
            
            <div class="swiper-pagination"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper(".testimonialSwiper", {
            slidesPerView: 1, 
            spaceBetween: 20,
            autoplay: {
                delay: 5000, 
                disableOnInteraction: false, 
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            breakpoints: {
                768: {
                    slidesPerView: 2,
                    spaceBetween: 30,
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 30,
                },
            },
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <div class="wrapper white-wrapper">
        <div class="container inner">
        </div>
    </div>
    
@endsection