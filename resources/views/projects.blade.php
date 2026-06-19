@extends('layouts.app') 

@section('content')

<div style="background: linear-gradient(135deg, #3a0000 0%, #8b0000 100%); min-height: 100vh; padding-top: 100px; padding-bottom: 80px;">
    
    <div class="container" style="padding-top: 40px;">
        
        <a href="{{ url('/students&alumni') }}" style="display: inline-flex; align-items: center; color: #fdf5e6; text-decoration: none; font-weight: bold; font-size: 0.8rem; margin-bottom: 20px; transition: all 0.3s ease;"
           onmouseover="this.style.color='#d8a027'; this.style.transform='translateX(-5px)';"
           onmouseout="this.style.color='#fdf5e6'; this.style.transform='translateX(0)';">
            <span style="margin-right: 8px; font-size: 0.8rem;">&larr;</span> Back to Students & Alumni
        </a>
        
        <div class="text-center mb-5 mt-2">
            <div class="space20"></div>
            <h2 style="color: #ffffff; font-weight: bold; font-size: 2.2rem;">Student Projects & Achievements</h2>
            
            <div style="width: 80px; height: 4px; background-color: #d8a027; margin: 15px auto 0 auto;"></div>
            
            <h3 class="mt-3" style="color: #fdf5e6; max-width: 900px; margin: 0 auto; font-weight: bold; font-size: 1rem;">
                Discover the projects, designs, and achievements created by our Information Systems students.
            </h3>
            <div class="space40"></div>
        </div>

        <div class="row">
            
            @foreach($projects as $project)
            <div class="col-lg-4 col-md-6 mb-4">
                
                <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#projectModal{{ $project->id }}" style="text-decoration: none; height: 100%; display: block;">
                    <div class="d-flex flex-column" style="background: #ffffff; border: 1px solid #eaeaea; border-radius: 10px; padding: 15px; height: 100%; box-shadow: 0 10px 25px rgba(0,0,0,0.15); transition: transform 0.3s ease, box-shadow 0.3s ease;"
                         onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 15px 35px rgba(216,160,39,0.25)';" 
                         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,0.15)';">
                        
                        <div style="margin-bottom: 10px;">
                            <span style="background-color: #fdf5e6; color: #d8a027; font-size: 0.7rem; font-weight: bold; padding: 4px 10px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px;">
                                {{ $project->category }}
                            </span>
                        </div>

                        <div style="border-radius: 6px; margin-bottom: 15px; overflow: hidden; height: 200px; background: #f4f4f4;">
                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #aaaaaa; font-size: 0.8rem; transition: transform 0.4s ease; background-image: url('{{ $project->image ?? 'https://picsum.photos/seed/'.$project->id.'/600/400' }}'); background-size: cover; background-position: center;" 
                                 onmouseover="this.style.transform='scale(1.08)'" 
                                 onmouseout="this.style.transform='scale(1)'">
                            </div>
                        </div>
                        
                        <h5 style="font-size: 1.1rem; font-weight: bold; margin-bottom: 10px; color: #8b0000;">{{ $project->title }}</h5>
                        <p style="color: #777777; font-size: 0.85rem; line-height: 1.5; margin-bottom: 0; text-align: justify; flex-grow: 1;">
                            {{ \Illuminate\Support\Str::limit($project->description, 100, '...') }}
                        </p>
                    </div>
                </a>

                <div class="modal fade" id="projectModal{{ $project->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $project->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 15px 40px rgba(0,0,0,0.3); overflow: hidden;">
                            
                            <div class="modal-header" style="background-color: #ffffff; border-bottom: 2px solid #fdf5e6; padding: 20px 30px;">
                                <h5 class="modal-title" id="modalLabel{{ $project->id }}" style="color: #8b0000; font-weight: bold; font-size: 1.5rem;">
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

                                <div style="border-radius: 8px; margin-bottom: 25px; height: 350px; background: #f4f4f4; display: flex; align-items: center; justify-content: center; background-image: url('{{ $project->image ?? 'https://picsum.photos/seed/'.$project->id.'/800/500' }}'); background-size: cover; background-position: center;">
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

        </div> 
    </div> 
</div> 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        
<div class="wrapper white-wrapper">
    <div class="container inner">
    </div>
</div>
@endsection