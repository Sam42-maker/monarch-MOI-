@extends('layouts.app')

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

    <div class="space100"></div>

    <div class="wrapper inverse-text" style="background: linear-gradient(135deg, #5b0000 0%, #8b0000 100%);">
        <div class="container" style="padding-top: 70px; padding-bottom: 40px;">
            <div class="row">
                <div class="text-left">
                    <h2 class="title-dark-red mb-20" style="color: #ffffff; font-weight: bold; font-size: 3rem;">Research & Publications</h2>
                    <p class="dislay-3" style="font-size: 1.2rem; font-weight: semi-bold; color: #D4AF37;">ADVANCING IT KNOWLEDGE & GRANTS</p>
                </div>
            </div>
        </div>
    </div>

    <div class="wrapper inverse-text" style="background: #D4AF37;">
        <div class="container" style="padding-top: 1px; padding-bottom: 3px;">
        </div>
    </div>

    <div class="wrapper white-wrapper">
        <div class="container inner" style="padding-top: 80px; padding-bottom: 60px;">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <h2 class="section-title" style="color: #800000; font-weight: bold; font-size: 2rem;">Research Areas & Groups</h2>
                <a href="{{ route('grants.all') }}" style="color: #d8a027; font-weight: bold; font-size: 0.85rem; letter-spacing: 1px; text-decoration: none; transition: color 0.3s;" onmouseover="this.style.color='#8b0000'" onmouseout="this.style.color='#d8a027'">View All Grants &rarr;</a>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div style="background: #ffffff; border: 1px solid #eaeaea; border-top: 4px solid #8b0000; border-radius: 8px; padding: 30px; height: 100%; box-shadow: 0 4px 15px rgba(0,0,0,0.03); transition: transform 0.3s ease, box-shadow 0.3s ease;"
                         onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 15px 35px rgba(139,0,0,0.1)';" 
                         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.03)';">
                        <h4 style="font-weight: bold; font-size: 1.2rem; margin-bottom: 15px; color: #000;">Fintech Research Group</h4>
                        <p style="color: #777777; font-size: 0.9rem; line-height: 1.6; margin-bottom: 25px;">Focused on the convergence of finance and technology, investigating blockchain scalability, smart contract security, and digital payment resilience in Indonesian markets.</p>
                        
                        <h6 style="font-size: 0.75rem; color: #d8a027; text-transform: uppercase; font-weight: bold; letter-spacing: 1px; margin-bottom: 10px;">Recent Publications</h6>
                        <ul style="color: #8b0000; font-size: 0.85rem; padding-left: 15px; margin: 0; line-height: 1.5;">
                            <li style="margin-bottom: 8px;">Analysis of Cryptographic Resilience in Quantum Computing Eras.</li>
                            <li>Evaluating Blockchain Interoperability for Cross-Border Financial Transactions.</li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div style="background: #ffffff; border: 1px solid #eaeaea; border-top: 4px solid #8b0000; border-radius: 8px; padding: 30px; height: 100%; box-shadow: 0 4px 15px rgba(0,0,0,0.03); transition: transform 0.3s ease, box-shadow 0.3s ease;"
                         onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 15px 35px rgba(139,0,0,0.1)';" 
                         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.03)';">
                        <h4 style="font-weight: bold; font-size: 1.2rem; margin-bottom: 15px; color: #000;">Enterprise System Group</h4>
                        <p style="color: #777777; font-size: 0.9rem; line-height: 1.6; margin-bottom: 25px;">Analyzing large-scale organizational software architectures, cloud-native deployments, and the integration of IoT sensors for domestic environmental monitoring.</p>
                        
                        <h6 style="font-size: 0.75rem; color: #d8a027; text-transform: uppercase; font-weight: bold; letter-spacing: 1px; margin-bottom: 10px;">Recent Publications</h6>
                        <ul style="color: #8b0000; font-size: 0.85rem; padding-left: 15px; margin: 0; line-height: 1.5;">
                            <li style="margin-bottom: 8px;">Optimizing IoT-Based AgriSense Systems for High-Precision Data Collection.</li>
                            <li>A Framework for Scalable Microservices in Government Digital Transformation.</li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div style="background: #ffffff; border: 1px solid #eaeaea; border-top: 4px solid #8b0000; border-radius: 8px; padding: 30px; height: 100%; box-shadow: 0 4px 15px rgba(0,0,0,0.03); transition: transform 0.3s ease, box-shadow 0.3s ease;"
                         onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 15px 35px rgba(139,0,0,0.1)';" 
                         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.03)';">
                        <h4 style="font-weight: bold; font-size: 1.2rem; margin-bottom: 15px; color: #000;">IT Governance Lab</h4>
                        <p style="color: #777777; font-size: 0.9rem; line-height: 1.6; margin-bottom: 25px;">Dedicated to the study of the CIA Triad, cybersecurity risks in government efficiency initiatives, and the implementation of international security standards.</p>
                        
                        <h6 style="font-size: 0.75rem; color: #d8a027; text-transform: uppercase; font-weight: bold; letter-spacing: 1px; margin-bottom: 10px;">Recent Publications</h6>
                        <ul style="color: #8b0000; font-size: 0.85rem; padding-left: 15px; margin: 0; line-height: 1.5;">
                            <li style="margin-bottom: 8px;">Comparative Strategic Analysis of Global Cybersecurity Risk Mitigation.</li>
                            <li>Evaluating Authorization Vulnerabilities in Modern SaaS Architectures.</li>
                        </ul>
                    </div>
                </div>
            </div>
            
        </div>
    </div>

    <div class="wrapper light-wrapper">
        <div class="container inner" style="padding-top: 40px; padding-bottom: 80px;">
            <h2 style="font-weight: bold; font-size: 2.2rem; color: #8b0000; margin-bottom: 25px;">Conferences, Seminars & Workshops</h2>
            
            <div style="width: 80px; height: 4px; background-color: #d8a027; margin-bottom: 40px;"></div>
            
            <div style="background: linear-gradient(135deg, #4a0f0f 0%, #7b0000 100%); padding: 40px; border-radius: 10px; margin-bottom: 25px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); transition: transform 0.3s ease;"
                 onmouseover="this.style.transform='scale(1.01)'" 
                 onmouseout="this.style.transform='scale(1)'">
                <div class="row align-items-center">
                    <div class="col-md-9">
                        <span style="background-color: #d8a027; color: #ffffff; padding: 5px 15px; font-size: 0.7rem; font-weight: bold; border-radius: 20px; display: inline-block; margin-bottom: 15px; text-transform: uppercase; letter-spacing: 0.5px;">International Conference</span>
                        <h3 style="color: #ffffff; font-weight: bold; margin-bottom: 15px; font-size: 1.6rem;">SECURE-IT 2026: The Future of Quantum Cryptography</h3>
                        <p style="margin: 0; font-size: 0.95rem; color: rgba(255,255,255,0.85); max-width: 700px; line-height: 1.6;">Join industry experts and academic researchers as we discuss the implementation of post-quantum cryptographic standards to protect global financial infrastructures from emerging computational threats.</p>
                    </div>
                    <div class="col-md-3 text-md-right mt-4 mt-md-0">
                        <a href="#" class="btn btn-sm" data-toggle="modal" data-target="#submitPaperModal" style="background-color: #ffffff; color: #4a0f0f; font-weight: bold; padding: 12px 30px; border-radius: 5px; font-size: 0.9rem; text-transform: uppercase; transition: all 0.3s;" onmouseover="this.style.backgroundColor='#d8a027'; this.style.color='#ffffff';" onmouseout="this.style.backgroundColor='#ffffff'; this.style.color='#4a0f0f';">Submit Paper</a>
                    </div>
                </div>
            </div>
            
            <div style="background: linear-gradient(135deg, #1a1528 0%, #2a2240 100%); padding: 40px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); transition: transform 0.3s ease;"
                 onmouseover="this.style.transform='scale(1.01)'" 
                 onmouseout="this.style.transform='scale(1)'">
                <div class="row align-items-center">
                    <div class="col-md-9">
                        <span style="background-color: #d8a027; color: #ffffff; padding: 5px 15px; font-size: 0.7rem; font-weight: bold; border-radius: 20px; display: inline-block; margin-bottom: 15px; text-transform: uppercase; letter-spacing: 0.5px;">International Seminar</span>
                        <h3 style="color: #ffffff; font-weight: bold; margin-bottom: 15px; font-size: 1.6rem;">AI ETHICS 2026: The Role of Generative AI in Academic Integrity</h3>
                        <p style="margin: 0; font-size: 0.95rem; color: rgba(255,255,255,0.85); max-width: 700px; line-height: 1.6;">A strategic seminar exploring the balance between AI-driven innovation in software development and the ethical considerations of automated content generation in higher education.</p>
                    </div>
                    <div class="col-md-3 text-md-right mt-4 mt-md-0">
                        <a href="#" class="btn btn-sm" style="background-color: #ffffff; color: #1a1528; font-weight: bold; padding: 12px 30px; border-radius: 5px; font-size: 0.9rem; text-transform: uppercase; transition: all 0.3s;" onmouseover="this.style.backgroundColor='#d8a027'; this.style.color='#ffffff';" onmouseout="this.style.backgroundColor='#ffffff'; this.style.color='#1a1528';">Register</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Submitted Papers Section -->
    <div class="wrapper white-wrapper">
        <div class="container inner" style="padding-top: 40px; padding-bottom: 80px;">
            <h2 style="font-weight: bold; font-size: 2.2rem; color: #8b0000; margin-bottom: 25px;">Submitted Papers</h2>
            <div style="width: 80px; height: 4px; background-color: #d8a027; margin-bottom: 40px;"></div>
            <div class="row">
                @forelse($papers as $paper)
                <div class="col-md-4 mb-4">
                    <div style="background: #ffffff; border: 1px solid #eaeaea; border-top: 4px solid #8b0000; border-radius: 8px; padding: 30px; height: 100%; box-shadow: 0 4px 15px rgba(0,0,0,0.03); transition: transform 0.3s ease, box-shadow 0.3s ease;"
                         onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 15px 35px rgba(139,0,0,0.1)';" 
                         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.03)';">
                        <h4 style="font-weight: bold; font-size: 1.2rem; margin-bottom: 15px; color: #000;">{{ $paper->name }}</h4>
                        <p style="color: #777777; font-size: 0.9rem; line-height: 1.6; margin-bottom: 15px;"><strong>Author:</strong> {{ $paper->author }}</p>
                        <p style="color: #777777; font-size: 0.9rem; line-height: 1.6;">{{ $paper->description }}</p>
                    </div>
                </div>
                @empty
                <p style="color: #777777; font-size: 1rem;">No papers submitted yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Submit Paper Modal -->
    <div class="modal fade" id="submitPaperModal" tabindex="-1" role="dialog" aria-labelledby="submitPaperModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="submitPaperModalLabel">Submit Paper</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('research.submitPaper') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="author">Author</label>
                            <input type="text" class="form-control" id="author" name="author" required>
                        </div>
                        <div class="form-group">
                            <label for="description">Description / ISI</label>
                            <textarea class="form-control" id="description" name="description" rows="5" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection