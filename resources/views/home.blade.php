@extends('layouts.app')

@section('content')
    
    <div class="wrapper image-wrapper bg-image page-title-wrapper inverse-text" data-image-src="style/images/is_photo_1.png">
      <div class="container inner pb-100">
        <div class="space100"></div>
        <div class="row">
          <div class="col-lg-10 col-xl-9">
            <h6 class="display-3" data-aos="fade-up" data-aos-delay="800" style="font-weight: bold; color: #ffffff; font-size: 1.5rem;"><span class="typer" id="typer" data-delay="100" data-delim=":" data-words="Welcome to:欢迎来到:ようこそ:Bienvenido a:مرحبًا بكم في:Bienvenue à:Selamat datang di"></span><span class="cursor color:" data-owner="typer"></span></h1>
            <div class="space10"></div>
            <h1 class="display-1" data-aos="fade-up" data-aos-delay="800" style="font-weight: bold; color: #ffffff; font-size: 3.5rem;">School of Information System</h1>
            <div class="space10"></div>
            <p class="lead larger" data-aos="fade-up" data-aos-delay="1300" style="font-size: 1.25rem; line-height: 1.7; color: rgba(255, 255, 255, 0.9);">Empowering visionaries across Digital Banking, Enterprise Service Management, and Corporate IT Governance.</p>
            <div class="space25"></div>
            <div class="d-inline-block" data-aos="fade-up" data-aos-delay="2300" >
              <a href="#study-programs-target" class="btn btn-l" style="background-color: #5B0000; color: #ffffff; border: 2px solid #5B0000; text-transform: uppercase; letter-spacing: 1px; font-weight: bold;">EXPLORE MAJORS &rarr;</a>
            </div>
          </div>
        </div>
      </div>
     
    </div>

    <div class="wrapper white-wrapper">
      <div class="container  text-center " style="padding-top: 70px; padding-bottom: 40px; ">  
        <div class="row counter">
          <div class="col-md-3 text-center">
            <h3 style="color: #8b0000; font-weight: bold; font-size: 1.75rem;"><span class="value">{{ $stats['students'] }}</span>+</h3>
            <p style="font-weight: semi-bold; font-size: 1.1rem;">Active Student</p>
          </div>
          <div class="col-md-3 text-center">
            <h3 style="color: #8b0000; font-weight: bold; font-size: 1.75rem;"><span class="value">{{ $stats['lecturers'] }}</span>+</h3>
            <p style="font-weight: semi-bold; font-size: 1.1rem;">Expert Lecturer</p>
          </div>
          <div class="col-md-3 text-center">
            <h3 style="color: #8b0000; font-weight: bold ; font-size: 1.75rem;"><span class="value">{{ $stats['alumni'] }}</span>+</h3>
            <p style="font-weight: semi-bold; font-size: 1.1rem;">Alumni</p>
          </div>
          <div class="col-md-3 text-center">
            <h3 style="color: #8b0000; font-weight: bold; font-size: 1.75rem;"><span class="value">{{ $stats['partners'] }}</span>+</h3>
            <p style="font-weight: semi-bold; font-size: 1.1rem;">Industry Partners</p>
          </div>
        </div>
      </div>
    </div>

    <div class="wrapper light-wrapper">
      <div class="container-fluid" style="padding-left: 5%; padding-right: 5%; padding-top: 50px; padding-bottom: 20px;">
        <div class="row align-items-center">
          <div class="col-md-4 col-lg-3 offset-lg-1 mb-30 mb-md-0">
            <figure style="margin-bottom: 15px; padding: 0; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                <img src="style/images/head.png" alt="Head of Program" style="width: 100%; max-width: 300px;">
            </figure>
            <div class="info p-0">
                <h6 class="mb-0" style="font-weight: bold; color: #000000; font-size: 1.1rem;">  Lawrence Adi Supriyono.</h6>
                <span class="meta mb-0" style="text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; color: #888888;">  Head of Study Program</span>
            </div>
          </div>
          <div class="col-md-8 col-lg-7 pl-md-15">
            <h2 style="color: #8b0000; font-weight: bold; font-size: 2.5rem; margin-bottom: 25px;">Message From the Head</h2>
            <div class="space20"></div>
            <p style="color: #777777; line-height: 1.5; margin-bottom: 20px; font-size: 1.05rem;">
                "Welcome to the Faculty of Information Systems. In today’s rapidly evolving digital landscape, information systems play a vital role in connecting technology, business, and innovation. Our faculty is committed to developing graduates who possess strong technical competencies, critical thinking skills, and ethical values needed to address real-world challenges."
            </p>
            <p style="color: #777777; line-height: 1.5 margin-bottom: 0; font-size: 1.05rem;">
                "Through a curriculum that integrates academic excellence, practical experience, and industry collaboration, we aim to foster creativity, adaptability, and lifelong learning. We strive to build an inclusive academic environment that encourages research, innovation, and professional growth, preparing students to become future-ready professionals who contribute positively to organizations and society in the era of digital transformation."
            </p>
          </div>
        </div>
      </div>
    </div>

    <div class="wrapper inverse-text" style="background: linear-gradient(135deg, #5b0000 0%, #8b0000 100%);">
      <div class="container inner">
        <div class="text-center">
            <h2 class="section-title" style="color: #ffffff; font-weight: bold; font-size: 2.5rem; margin-bottom: 25px;">Vision</h2>
            <h6 class="mb-1" style="font-size: 1rem; line-height: 1.6; max-width: 900px; margin: 0 auto;" data-aos="fade-up" data-aos-delay="0" >Menjadi program studi yang berorientasi global dalam bidang Sistem Informasi, dengan keunggulan dalam merancang dan mengimplementasikan teknologi informasi untuk mendukung transformasi digital, meningkatkan efisiensi organisasi, serta memberikan dampak positif bagi masyarakat melalui pendekatan kolaboratif lintas bidang.</h6>
            
            <div class="space80"></div>
            
            <h2 class="display-3" style="color: #ffffff; font-weight: bold; font-size: 2.5rem; margin-bottom: 40px;">Mission</h2>
            <div class="row gutter-60 text-center">
              <div class="col-md-6 mb-4" data-aos="fade-up" data-aos-delay="0">
                <h6>Menyelenggarakan pendidikan di bidang Sistem Informasi yang berorientasi pada standar internasional untuk mendukung pengakuan global sebagai bagian dari world class university.</h6>
              </div>
              <div class="col-md-6 mb-4" data-aos="fade-up" data-aos-delay="0">
                <h6>Mendorong riset dan pengembangan inovatif dalam Sistem Informasi guna menciptakan solusi berbasis teknologi yang mampu menjawab tantangan industri dan kebutuhan masyarakat.</h6>
              </div>
              <div class="col-md-6 mb-4" data-aos="fade-up" data-aos-delay="0">
                <h6>Membangun lingkungan akademik yang kondusif dan inklusif, sehingga menghasilkan lulusan dengan keahlian analitis, pemahaman teknologi, serta jiwa wirausaha dan kepemimpinan.</h6>
              </div>
              <div class="col-md-6 mb-4" data-aos="fade-up" data-aos-delay="0">
                <h6>Memperkuat kerja sama strategis dengan sektor industri, komunitas bisnis, dan institusi akademik untuk mengoptimalkan kontribusi penerapan teknologi Sistem Informasi dalam pertumbuhan ekonomi dan perkembangan sosial.</h6>
              </div>
            </div>

            <div class="mt-5" style="text-align: right; width: 100%;">
              <div class="space20"></div>
              <a href="\about&partners" class="profile-button" style="color: #d8a027; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">READ FULL PROFILE &rarr;</a>
            </div>
        </div>
      </div>
    </div>

    <div id="study-programs-target" class="wrapper light-wrapper">
      <div class="container inner study-programs-section">
        <h6 class="subtitle-gold">INFORMATION SYSTEM</h6>
        <div class="space10"></div>
        <h2 class="title-dark-red mb-40">STUDY PROGRAMS</h2>
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-30">
                <div class="study-card">
                    <div class="card-image-wrapper">
                        <img src="style/images/fintech.png" alt="Digital Bank" class="card-custom-img">
                        <div class="space15"></div>
                    </div>
                    <h3>Digital Bank &<br>Fintech</h3>
                    <p>Learn how digital banking and fintech work, how they change financial services, and how to operate within this fast-growing digital finance ecosystem.</p>
                    <a href="{{ url('/academic&downloads') }}#fintech-tab" style="color: #8b0000; font-weight: bold; font-size: 0.85rem; text-decoration: none; text-transform: uppercase; letter-spacing: 1px; transition: color 0.3s ease;" onmouseover="this.style.color='#d8a027'" onmouseout="this.style.color='#8b0000'">
                        VIEW TRACK DETAILS &rarr;
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-30">
                <div class="study-card">
                    <div class="card-image-wrapper">
                        <img src="style/images/digital-services.png" alt="Digital Service" class="card-custom-img">
                        <div class="space15"></div>
                    </div>
                    <h3>Digital Service<br>Management</h3>
                    <p>Learn how to manage, improve, and deliver digital services effectively so companies can meet customer needs and stay competitive.</p>
                    <a href="{{ url('/academic&downloads') }}#service-tab" style="color: #8b0000; font-weight: bold; font-size: 0.85rem; text-decoration: none; text-transform: uppercase; letter-spacing: 1px; transition: color 0.3s ease;" onmouseover="this.style.color='#d8a027'" onmouseout="this.style.color='#8b0000'">
                        VIEW TRACK DETAILS &rarr;
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-30">
                <div class="study-card">
                    <div class="card-image-wrapper">
                        <img src="style/images/it-governence.png" alt="IT Strategy" class="card-custom-img">
                        <div class="space15"></div>
                    </div>
                    <h3>IT Strategy &<br>Governence</h3>
                    <p>Learn how to plan and control IT systems so they support business goals, follow best practices, and comply with regulations.</p>
                    <a href="{{ url('/academic&downloads') }}#strategy-tab" style="color: #8b0000; font-weight: bold; font-size: 0.85rem; text-decoration: none; text-transform: uppercase; letter-spacing: 1px; transition: color 0.3s ease;" onmouseover="this.style.color='#d8a027'" onmouseout="this.style.color='#8b0000'">
                        VIEW TRACK DETAILS &rarr;
                    </a>
                </div>
            </div>
        </div>
      </div>
    </div>

    <section class="updates-section">
        <div class="container inner">
            <div class="updates-header">
                <div class="header-titles">
                    <h6 class="subtitle-gold">UNIVERSITY UPDATES</h6>
                    <div class="space10"></div>
                    <h2 class="title-dark-red">Latest News & Upcoming Events</h2>
                </div>
                <a href="\research" class="view-all-btn">View All &rarr;</a>
            </div>
            <div class="row">
                <div class="col-md-6 mb-30">
                    <div class="column-heading">
                        <h3>Upcoming Events</h3>
                    </div>
                    <div class="content-card large-card"></div>
                    <div class="content-card"></div>
                </div>
                <div class="col-md-6 mb-30">
                    <div class="column-heading">
                        <h3>Latest News</h3>
                    </div>
                    <div class="content-card news-card"></div>
                    <div class="content-card news-card"></div>
                    <div class="content-card news-card"></div>
                    <div class="content-card news-card"></div>
                </div>
            </div>
        </div>
    </section>

    <div class="wrapper white-wrapper">
      <div class="space30"></div>
      <h2 class="text-center title-dark-red">Industry & Partnership</h2>
      <div class="carousel owl-carousel clients" data-margin="30" data-loop="true" data-dots="false" data-autoplay="true" data-autoplay-timeout="3000" data-responsive='{"0":{"items": "2"}, "768":{"items": "4"}, "992":{"items": "5"}, "1140":{"items": "6"}}'>
          <div class="item pl-15 pr-15"><img src="style/images/partner/bisp.png" alt="" /></div>
          <div class="item pl-15 pr-15"><img src="style/images/partner/liverpool.png" alt="" /></div>
          <div class="item pl-15 pr-15"><img src="style/images/partner/long-beach.png" alt="" /></div>
          <div class="item pl-15 pr-15"><img src="style/images/partner/monash.png" alt="" /></div>
          <div class="item pl-15 pr-15"><img src="style/images/partner/oregon-state.png" alt="" /></div>
          <div class="item pl-15 pr-15"><img src="style/images/partner/san-fransisco.png" alt="" /></div>
          <div class="item pl-15 pr-15"><img src="style/images/partner/western-michigan.png" alt="" /></div>
          <div class="item pl-15 pr-15"><img src="style/images/partner/xian.png" alt="" /></div>
      </div>
      <div class="space50"></div>
    </div>
    
@endsection