@extends('layouts.app')

@section('content')

    <div class="space100"></div>
   
    <div class="wrapper inverse-text" style="background: linear-gradient(135deg, #5b0000 0%, #8b0000 100%);">
        <div class="container" style="padding-top: 70px; padding-bottom: 40px;">
            <div class="row">
                <div class="text-left">
                    <h2 class="title-dark-red mb-20" style="color: #ffffff; font-weight: bold; font-size: 3rem;">Academic & Downloads</h2>
                    <p class="dislay-3" style="font-size: 1.2rem; font-weight: semi-bold; color: #D4AF37;">CURRICULUM, GUIDELINES & DOWNLOADS</p>
                </div>
            </div>
        </div>
    </div>

    <div class="wrapper inverse-text" style="background: #D4AF37;">
        <div class="container" style="padding-top: 1px; padding-bottom: 3px;">
        </div>
    </div>

    <div class="wrapper" style="background-color: #fcfcfc;">
        <div class="container" style="padding-top: 60px; padding-bottom: 100px;">
            <div class="row">
                
                <div class="col-lg-8 pr-lg-5 mb-5 mb-lg-0">
                    
                    <div class="d-flex align-items-center mb-4">
                        <i class="fa fa-book" style="color: #d8a027; font-size: 2rem; margin-right: 15px;"></i>
                        <h2 class="section-title" style="color: #800000; font-weight: bold; font-size: 2rem;">Curriculum Structure</h2>
                    </div>

                    <style>
                        .custom-tabs { flex-wrap: nowrap; overflow: hidden; }
                        
                        /* Added !important to permanently nuke the purple default */
                        .custom-tabs .nav-link { 
                            background-color: #f0f0f0 !important; 
                            color: #8b0000 !important; 
                            font-weight: 800 !important; 
                            padding: 10px 4px !important; 
                            border-radius: 4px; 
                            border: none; 
                            font-size: 0.6rem !important; /* Shrunk down to fit */
                            letter-spacing: 0px !important; 
                            transition: all 0.3s ease; 
                            white-space: nowrap; 
                            opacity: 0.6; 
                        }
                        
                        .custom-tabs .nav-link:hover { 
                            background-color: #e8e8e8 !important; 
                            opacity: 1; 
                        }
                        
                        /* Active state forced to Maroon */
                        .custom-tabs .nav-link.active { 
                            background-color: #ffffff !important; 
                            color: #8b0000 !important; 
                            box-shadow: 0 4px 10px rgba(0,0,0,0.05) !important; 
                            border-bottom: 3px solid #8b0000 !important; 
                            opacity: 1; 
                        }
                    </style>

                    <ul class="nav nav-tabs custom-tabs border-0 mb-4 d-flex" id="curriculumTabs" role="tablist" style="gap: 5px;">
                        <li class="nav-item flex-fill text-center" role="presentation" style="min-width: 0;">
                            <button class="nav-link active w-100 text-uppercase" id="fintech-tab" data-bs-toggle="tab" data-bs-target="#fintech" type="button" role="tab" style="overflow: hidden; text-overflow: ellipsis;">Digital Bank & Fintech</button>
                        </li>
                        <li class="nav-item flex-fill text-center" role="presentation" style="min-width: 0;">
                            <button class="nav-link w-100 text-uppercase" id="service-tab" data-bs-toggle="tab" data-bs-target="#service" type="button" role="tab" style="overflow: hidden; text-overflow: ellipsis;">Digital Service Management</button>
                        </li>
                        <li class="nav-item flex-fill text-center" role="presentation" style="min-width: 0;">
                            <button class="nav-link w-100 text-uppercase" id="strategy-tab" data-bs-toggle="tab" data-bs-target="#strategy" type="button" role="tab" style="overflow: hidden; text-overflow: ellipsis;">IT Strategy & Governance</button>
                        </li>
                    </ul>

                    <div class="tab-content mb-5" id="curriculumTabsContent">
                        
                        <div class="tab-pane fade show active" id="fintech" role="tabpanel">
                            <div style="background: #ffffff; border: 1px solid #eaeaea; box-shadow: 0 5px 25px rgba(0,0,0,0.04); padding: 20px; border-radius: 4px;">
                                <img src="https://assets.bizclikmedia.net/1800/6cc7fab927c0f3fdfa1763604714054c:f7f4e7d5c48f6002cc8c59700549b8bb/gettyimages-1368593225.jpg" alt="Digital Bank & Fintech" style="width: 100%; height: 400px; border-radius: 4px; display: block; margin-bottom: 20px;">
                                <div class="text-center">
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#fintechModal" style="background-color: #8b0000; color: #ffffff; padding: 10px 30px; border-radius: 4px; font-weight: bold; text-decoration: none; font-size: 0.85rem; transition: background 0.3s; display: inline-block;" onmouseover="this.style.backgroundColor='#d8a027'" onmouseout="this.style.backgroundColor='#8b0000'">
                                        Read More Details &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="tab-pane fade" id="service" role="tabpanel">
                            <div style="background: #ffffff; border: 1px solid #eaeaea; box-shadow: 0 5px 25px rgba(0,0,0,0.04); padding: 20px; border-radius: 4px;">
                                <img src="https://media.licdn.com/dms/image/v2/C4D12AQGuEUKNi09m6g/article-cover_image-shrink_600_2000/article-cover_image-shrink_600_2000/0/1618473319936?e=2147483647&v=beta&t=GJaH2xO2eBnG1iUt6xx2FiYhnzsyMYJ9-7yfI-wYWQs" alt="Digital Service Management" style="width: 100%; height: 400px; border-radius: 4px; display: block; margin-bottom: 20px;">
                                <div class="text-center">
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#serviceModal" style="background-color: #8b0000; color: #ffffff; padding: 10px 30px; border-radius: 4px; font-weight: bold; text-decoration: none; font-size: 0.85rem; transition: background 0.3s; display: inline-block;" onmouseover="this.style.backgroundColor='#d8a027'" onmouseout="this.style.backgroundColor='#8b0000'">
                                        Read More Details &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="strategy" role="tabpanel">
                            <div style="background: #ffffff; border: 1px solid #eaeaea; box-shadow: 0 5px 25px rgba(0,0,0,0.04); padding: 20px; border-radius: 4px;">
                                <img src="https://www.owlpoint.com/wp-content/uploads/2019/05/iStock-1068069710-e1558996702788.jpg" alt="IT Strategy & Governance" style="width: 100%; height: 400px; border-radius: 4px; display: block; margin-bottom: 20px;">
                                <div class="text-center">
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#strategyModal" style="background-color: #8b0000; color: #ffffff; padding: 10px 30px; border-radius: 4px; font-weight: bold; text-decoration: none; font-size: 0.85rem; transition: background 0.3s; display: inline-block;" onmouseover="this.style.backgroundColor='#d8a027'" onmouseout="this.style.backgroundColor='#8b0000'">
                                        Read More Details &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class= space50></div>
                    <div class="d-flex align-items-center mt-5 mb-4">
                        <i class="fa fa-calendar" style="color: #d8a027; font-size: 1.8rem; margin-right: 15px;"></i>
                        <h2 class="section-title" style="color: #800000; font-weight: bold; font-size: 2rem;">Academic Information</h2>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <div style="background-color: #5b0000; padding: 30px; border-radius: 4px; height: 100%; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fa fa-certificate" style="color: #d8a027; font-size: 1.2rem; margin-right: 10px;"></i>
                                    <h5 style="color: #d8a027; font-weight: bold; margin: 0; font-size: 1.1rem;">MBKM Program</h5>
                                </div>
                                <p style="color: rgba(255,255,255,0.8); font-size: 0.85rem; line-height: 1.6; margin-bottom: 25px;">The Merdeka Belajar Kampus Merdeka (MBKM) program allows students to gain credits through real-world experience. Participate in certified internships, independent studies, or student exchange programs to accelerate your career readiness.</p>
                                <a href="#" style="color: #ffffff; font-weight: bold; font-size: 0.85rem; text-decoration: none; letter-spacing: 0.5px; transition: color 0.3s ease;" onmouseover="this.style.color='#d8a027'" onmouseout="this.style.color='#ffffff'">Read Guidelines &rarr;</a>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div style="background-color: #ffffff; border: 1px solid #eaeaea; padding: 30px; border-radius: 4px; height: 100%; box-shadow: 0 5px 25px rgba(0,0,0,0.04);">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fa fa-building-o" style="color: #8b0000; font-size: 1.2rem; margin-right: 10px;"></i>
                                    <h5 style="color: #8b0000; font-weight: bold; margin: 0; font-size: 1.1rem;">Internship & Thesis</h5>
                                </div>
                                <p style="color: #888888; font-size: 0.85rem; line-height: 1.6; margin-bottom: 25px;">In your final year, apply your academic knowledge to solve complex industry problems. Secure a 6-month placement with our corporate partners and document your solutions in a formal, defended thesis project.</p>
                                <a href="#" style="color: #d8a027; font-weight: bold; font-size: 0.85rem; text-decoration: none; letter-spacing: 0.5px; transition: color 0.3s ease;" onmouseover="this.style.color='#8b0000'" onmouseout="this.style.color='#d8a027'">View System &rarr;</a>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex w-100" style="gap: 8px;">
                        
                        <a href="https://drive.google.com/file/d/1pOwSLldn2l5dbqVLZ5y3rXKToun3Efst/view?usp=sharing" class="flex-fill text-center" style="background-color: #d9d9d9; color: #444; padding: 10px 5px; border-radius: 4px; font-size: 0.65rem; font-weight: bold; text-decoration: none; transition: background 0.2s; white-space: nowrap;" 
                           onmouseover="this.style.backgroundColor='#cccccc'" 
                           onmouseout="this.style.backgroundColor='#d9d9d9'">
                           ACADEMIC CALENDAR
                        </a>
                        
                        <a href="https://drive.google.com/file/d/1PDXNo_37ymGaav3Vfk9Uhgabh2fxfKnT/view?usp=sharing" class="flex-fill text-center" style="background-color: #d9d9d9; color: #444; padding: 10px 5px; border-radius: 4px; font-size: 0.65rem; font-weight: bold; text-decoration: none; transition: background 0.2s; white-space: nowrap;" 
                           onmouseover="this.style.backgroundColor='#cccccc'" 
                           onmouseout="this.style.backgroundColor='#d9d9d9'">
                           ACADEMIC GUIDELINES
                        </a>
                        
                        <a href="https://lms.jic.ac.id/my/" class="flex-fill text-center" style="background-color: #d9d9d9; color: #444; padding: 10px 5px; border-radius: 4px; font-size: 0.65rem; font-weight: bold; text-decoration: none; transition: background 0.2s; white-space: nowrap;" 
                           onmouseover="this.style.backgroundColor='#cccccc'" 
                           onmouseout="this.style.backgroundColor='#d9d9d9'">
                           LEARNING SYSTEM
                        </a>
                        
                        <a href="https://drive.google.com/file/d/1b5cuy6idxQz3QA73MK-mg_zE0rOhvo6u/view?usp=sharing" class="flex-fill text-center" style="background-color: #d9d9d9; color: #444; padding: 10px 5px; border-radius: 4px; font-size: 0.65rem; font-weight: bold; text-decoration: none; transition: background 0.2s; white-space: nowrap;" 
                           onmouseover="this.style.backgroundColor='#cccccc'" 
                           onmouseout="this.style.backgroundColor='#d9d9d9'">
                           REGULATIONS
                        </a>
                        
                    </div>

                </div>

                <div class="col-lg-4">
                    
                    <div style="background: #ffffff; border-radius: 8px; box-shadow: 0 10px 40px rgba(0,0,0,0.08); border-top: 8px solid #5b0000; padding: 35px 30px; position: sticky; top: 120px;">
                        
                        <div class="d-flex align-items-center mb-3">
                            <i class="fa fa-download" style="color: #d8a027; font-size: 1.8rem; margin-right: 15px;"></i>
                            <h4 style="font-weight: bold; color: #000; margin: 0; font-size: 1.1rem;">Download Center</h4>
                        </div>
                        
                        <p style="color: #888; font-size: 0.7rem; line-height: 1.5; margin-bottom: 25px; padding-bottom: 25px; border-bottom: 1px solid #eaeaea;">Access important academic documents and templates here</p>

                        <ul class="list-unstyled m-0">
                            
                            <li class="mb-4">
                                <a href="#" class="d-flex align-items-start" style="text-decoration: none; transition: opacity 0.2s;" onmouseover="this.style.opacity='0.7'" onmouseout="this.style.opacity='1'">
                                    <i class="fa fa-file-pdf-o" style="color: #8b0000; font-size: 1.5rem; margin-right: 15px; margin-top: 2px;"></i>
                                    <div>
                                        <h6 style="color: #000; font-weight: bold; font-size: 0.8rem; margin-bottom: 2px;">Academic Guidelines 2026</h6>
                                        <p style="color: #888; font-size: 0.7rem; margin: 0; line-height: 1.4;">Yearly update on rules, policies, and calendar.</p>
                                    </div>
                                </a>
                            </li>
                            
                            <li class="mb-4">
                                <a href="#" class="d-flex align-items-start" style="text-decoration: none; transition: opacity 0.2s;" onmouseover="this.style.opacity='0.7'" onmouseout="this.style.opacity='1'">
                                    <i class="fa fa-file-word-o" style="color: #8b0000; font-size: 1.5rem; margin-right: 15px; margin-top: 2px;"></i>
                                    <div>
                                        <h6 style="color: #000; font-weight: bold; font-size: 0.8rem; margin-bottom: 2px;">Thesis / Final Project Template</h6>
                                        <p style="color: #888; font-size: 0.7rem; margin: 0; line-height: 1.4;">Official formatting and guidelines for final submission.</p>
                                    </div>
                                </a>
                            </li>
                            
                            <li class="mb-4">
                                <a href="#" class="d-flex align-items-start" style="text-decoration: none; transition: opacity 0.2s;" onmouseover="this.style.opacity='0.7'" onmouseout="this.style.opacity='1'">
                                    <i class="fa fa-file-pdf-o" style="color: #8b0000; font-size: 1.5rem; margin-right: 15px; margin-top: 2px;"></i>
                                    <div>
                                        <h6 style="color: #000; font-weight: bold; font-size: 0.8rem; margin-bottom: 2px;">Internship Approval Form</h6>
                                        <p style="color: #888; font-size: 0.7rem; margin: 0; line-height: 1.4;">Required for starting your industry placement.</p>
                                    </div>
                                </a>
                            </li>
                            
                            <li class="mb-4">
                                <a href="#" class="d-flex align-items-start" style="text-decoration: none; transition: opacity 0.2s;" onmouseover="this.style.opacity='0.7'" onmouseout="this.style.opacity='1'">
                                    <i class="fa fa-file-pdf-o" style="color: #8b0000; font-size: 1.5rem; margin-right: 15px; margin-top: 2px;"></i>
                                    <div>
                                        <h6 style="color: #000; font-weight: bold; font-size: 0.8rem; margin-bottom: 2px;">Curriculum Documents (Syllabus)</h6>
                                        <p style="color: #888; font-size: 0.7rem; margin: 0; line-height: 1.4;">Complete course details for all four years.</p>
                                    </div>
                                </a>
                            </li>
                            
                            <li>
                                <a href="#" class="d-flex align-items-start" style="text-decoration: none; transition: opacity 0.2s;" onmouseover="this.style.opacity='0.7'" onmouseout="this.style.opacity='1'">
                                    <i class="fa fa-file-pdf-o" style="color: #8b0000; font-size: 1.5rem; margin-right: 15px; margin-top: 2px;"></i>
                                    <div>
                                        <h6 style="color: #000; font-weight: bold; font-size: 0.8rem; margin-bottom: 2px;">Study Program Handbook</h6>
                                        <p style="color: #888; font-size: 0.7rem; margin: 0; line-height: 1.4;">Student life, support services, and ethics.</p>
                                    </div>
                                </a>
                            </li>

                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @include('partials.academic-modals')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // 1. Check if the URL has a #hash (e.g., #service-tab)
            if (window.location.hash) {
                // Remove the '#' to get just the ID
                var hashId = window.location.hash; 
                
                // 2. Find the actual button/link that has that ID
                var targetTabButton = document.querySelector(hashId);
                
                if (targetTabButton) {
                    // 3. Physically trigger a click on the tab button
                    // This forces Bootstrap to swap the images and active states
                    targetTabButton.click();
                    
                    // 4. Smoothly scroll down so the Curriculum title is at the top
                    setTimeout(function() {
                        const element = document.getElementById('curriculumTabs');
                        const offset = 120; // Adjust this so it doesn't hide under your navbar
                        const bodyRect = document.body.getBoundingClientRect().top;
                        const elementRect = element.getBoundingClientRect().top;
                        const elementPosition = elementRect - bodyRect;
                        const offsetPosition = elementPosition - offset;

                        window.scrollTo({
                            top: offsetPosition,
                            behavior: 'smooth'
                        });
                    }, 500); // 500ms delay ensures the page is fully settled
                }
            }
        });
    </script>

@endsection