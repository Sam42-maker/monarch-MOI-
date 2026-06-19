@extends('layouts.app')

@section('content')
<style>
    .detail-wrapper { background-color: #610000; padding: 40px 0; min-height: 100vh; }
    .main-content-card { background: white; padding: 30px; border-radius: 4px; height: 100%; }
    .sidebar-card { background: white; padding: 15px; border-radius: 4px; margin-bottom: 15px; border-left: 5px solid #d4af37; transition: 0.3s; text-decoration: none; display: block; }
    .sidebar-card:hover { background: #fdf7e3; transform: translateX(5px); }
    .sidebar-card h6 { color: #000; font-size: 0.8rem; margin: 0; font-weight: bold; }
    .btn-pdf { background-color: #d4af37; color: #610000; font-weight: bold; border: none; padding: 10px 20px; border-radius: 4px; }
</style>

<div style="height: 100px; background-color: #fff;"></div>

<div class="wrapper" style="background-color: #800000; padding: 25px 0;">
    <div class="container text-center">
        <h2 style="color: #ffffff; font-weight: bold; font-size: 2rem; margin: 0;">
            Research <span style="border-bottom: 2px solid #d4af37;">Areas</span> & Groups
        </h2>
    </div>
</div>

<div class="detail-wrapper">
    <div class="container">
        <div class="text-right mb-3">
            <a href="{{ route('grants.all') }}" style="color: #d4af37; font-weight: bold; text-decoration: none;">&laquo; BACK</a>
        </div>

        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="main-content-card">
                    <h3 class="text-center" style="color: #800000; font-weight: bold; margin-bottom: 20px;">
                        {{ strtoupper($category) }} Research Details
                    </h3>
                    
                    <div class="text-center mb-4">
                        <img src="https://via.placeholder.com/600x300" class="img-fluid rounded" alt="Journal Image">
                    </div>

                    <p style="color: #333; line-height: 1.8; text-align: justify;">
                        Ini adalah area deskripsi jurnal. Anda dapat mengisi narasi publikasi di sini. 
                        Penelitian di bidang <strong>{{ ucfirst($category) }}</strong> ini berfokus pada inovasi terbaru tahun 2026 
                        dan kontribusi akademis bagi industri teknologi informasi.
                    </p>

                    <div class="text-center mt-5">
                        <a href="#" class="btn btn-pdf">
                            <i class="fa fa-file-pdf"></i> Access To PDF
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <h5 style="color: #d4af37; font-weight: bold; margin-bottom: 20px;">Other Publications</h5>
                
                @for($i=1; $i<=4; $i++)
                <a href="#" class="sidebar-card shadow-sm">
                    <h6>Related Research {{ $i }} in {{ ucfirst($category) }}</h6>
                    <small class="text-muted">Published: Jan 2026</small>
                </a>
                @endfor

                <div class="text-center" style="color: #d4af37; font-size: 1.5rem;">
                    <i class="fa fa-chevron-up d-block"></i>
                    <i class="fa fa-chevron-down d-block"></i>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection