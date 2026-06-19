 <nav class="navbar fixed-top navbar-expand-lg" style="background-color: #ffffff; box-shadow: 0 2px 15px rgba(0,0,0,0.08);">
        <div class="container-fluid" style="padding-left: 50px; padding-right: 50px;">
            
            <div class="navbar-brand" style="margin-right: auto;">
                <a href="\">
                    <img src="style/images/uniji_logo.png" alt="UNIJI Logo" style="max-height: 100px; width: auto;" />
                </a>
            </div>
            
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav mx-auto"> 
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}" style="color: #8b0000 !important; font-weight: {{ request()->is('/') ? 'bold' : '500' }};">
                            <span style="{{ request()->is('/') ? 'border-bottom: 3px solid #d8a027; padding-bottom: 4px;' : '' }}">Home</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/about&partners') }}" style="color: #8b0000 !important; font-weight: {{ request()->is('about&partners') ? 'bold' : '500' }};">
                            <span style="{{ request()->is('about&partners') ? 'border-bottom: 3px solid #d8a027; padding-bottom: 4px;' : '' }}">About & Partners</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/academic&downloads') }}" style="color: #8b0000 !important; font-weight: {{ request()->is('academic&downloads') ? 'bold' : '500' }};">
                            <span style="{{ request()->is('academic&downloads') ? 'border-bottom: 3px solid #d8a027; padding-bottom: 4px;' : '' }}">Academic & Downloads</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/research') }}" style="color: #8b0000 !important; font-weight: {{ request()->is('research') ? 'bold' : '500' }};">
                            <span style="{{ request()->is('research') ? 'border-bottom: 3px solid #d8a027; padding-bottom: 4px;' : '' }}">Research & News</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/students&alumni') }}" style="color: #8b0000 !important; font-weight: {{ request()->is('students&alumni') ? 'bold' : '500' }};">
                            <span style="{{ request()->is('students&alumni') ? 'border-bottom: 3px solid #d8a027; padding-bottom: 4px;' : '' }}">Students & Alumni</span>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link" href="{{ url('/ccontact') }}" style="color: #8b0000 !important; font-weight: {{ request()->is('ccontact') ? 'bold' : '500' }};">
                            <span style="{{ request()->is('ccontact') ? 'border-bottom: 3px solid #d8a027; padding-bottom: 4px;' : '' }}">Contact</span>
                        </a>
                    </li>
                    
                </ul>
            </div>
        </div>
    </nav>