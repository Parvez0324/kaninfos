<!-- Perfectly Aligned Header -->
<nav class="navbar navbar-expand-lg" style="padding-top: 14px; padding-bottom: 14px;">
  <div class="container-fluid justify-content-between align-items-center d-flex">
    
    <!-- Logo (Vertically Centered) -->
    <a class="navbar-brand d-flex align-items-center m-0 p-0" href="{{ route('home') }}">
    <img src="{{ asset('images/KANGlobal-CorporateLogo-Normal.png') }}" alt="KAN Infocom" class="img-fluid" style="height: clamp(46px, 4.4vw, 60px); max-height: none; width: auto; object-fit: contain; display: block;">
    </a>

    <!-- Toggler -->
    <button class="navbar-toggler custom-toggler collapsed" type="button" data-bs-toggle="collapse"
      data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span></span>
      <span></span>
      <span></span>
    </button>

    <!-- Menu Wrapper -->
    <div class="collapse navbar-collapse align-items-center" id="navbarNav">
      <ul class="navbar-nav mx-auto align-items-center">
        
        <!-- Navigation Links -->
        <li class="nav-item">
          <a class="nav-link {{ Route::is('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ Route::is('about') ? 'active' : '' }}" href="{{ route('about') }}">About Us</a>
        </li>

        <!-- Dropdown Menu -->
        <li class="nav-item dropdown">
          <a class="nav-link {{ (Route::is('bi') || Route::is('datavisualization') || Route::is('embeddedanalytics') || Route::is('staffing') || Route::is('hrms') || Route::is('qlik') || Route::is('cloudanalytics') || Route::is('businessolutions')) ? 'active' : '' }}" 
             href="#" id="offeringsDropdown" role="button" data-bs-toggle="dropdown">
            Offerings <i class="fa fa-angle-down"></i>
          </a>
          <ul class="dropdown-menu" data-bs-auto-close="false">
            <li class="dropdown-submenu">
              <a class="dropdown-item {{ (Route::is('bi') || Route::is('datavisualization') || Route::is('embeddedanalytics')) ? 'active' : '' }}" href="{{ route('bi') }}">
                BI & Advanced Analytics <i class="fa fa-angle-down"></i>
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('qlik') }}" target="_blank" rel="noopener noreferrer">Data Integration and Quality</a></li>
                <li><a class="dropdown-item" href="{{ route('datavisualization') }}" target="_blank" rel="noopener noreferrer">Data and Advance Analytics</a></li>
              </ul>
            </li>
            <li><a class="dropdown-item {{ request()->is('enterprise-data-ai-transformation') ? 'active' : '' }}" href="{{ url('/enterprise-data-ai-transformation') }}" target="_blank" rel="noopener noreferrer">Enterprise Data &amp; AI Transformation</a></li>

            
            <li><a class="dropdown-item {{ Route::is('staffing') ? 'active' : '' }}" href="{{ route('staffing') }}" target="_blank" rel="noopener noreferrer">Staffing Augmentation</a></li>
            <li><a class="dropdown-item {{ Route::is('hrms') ? 'active' : '' }}" href="{{ route('hrms') }}" target="_blank" rel="noopener noreferrer">HRMS Solution</a></li>
            <li><a class="dropdown-item {{ Route::is('cloudanalytics') ? 'active' : '' }}" href="{{ route('cloudanalytics') }}" target="_blank" rel="noopener noreferrer">Cloud Analytics</a></li>
            <li><a class="dropdown-item {{ Route::is('businessolutions') ? 'active' : '' }}" href="{{ route('businessolutions') }}" target="_blank" rel="noopener noreferrer">Business Solutions</a></li>
          </ul>
        </li>
        
            <li class="nav-item dropdown"><a class="nav-link {{ request()->is('crm', 'ats') ? 'active' : '' }}" href="#" id="productOfferingsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">Product Offerings <i class="fa fa-angle-down"></i> </a>
        <ul class="dropdown-menu" aria-labelledby="productOfferingsDropdown">
            <li><a class="dropdown-item {{ request()->is('crm') ? 'active' : '' }}" href="{{ url('/crm') }}">Customer Relationship Management (CRM)</a></li>
             <li><a class="dropdown-item {{ request()->is('ats') ? 'active' : '' }}" href="{{ url('/ats') }}">Global HR Platform (ATS)</a></li>
          </ul>
        </li>

        <li class="nav-item"><a class="nav-link {{ Route::is('career') ? 'active' : '' }}" href="{{ route('career') }}">Career</a></li>
        <li class="nav-item"><a class="nav-link {{ Route::is('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a></li>
        <li class="nav-item"><a class="nav-link {{ (Request::is('eventsandblogs') || Request::is('single-post*')) ? 'active' : '' }}" href="{{ route('eventsandblogs') }}">Events & Blogs</a></li>
        <li class="nav-item"><a class="nav-link {{ (Route::is('industrysolutionmain') || Route::is('industrysolution') || Route::is('industrysolutionsapbw') || Route::is('industrysolutiondatalake')) ? 'active' : '' }}" href="{{ route('industrysolutionmain') }}">Industry Solution</a></li>
      </ul>

      <!-- "Request a Demo" Button -->
      <a href="{{ route('contact') }}" class="btn btn-get-quote d-none d-lg-flex my-auto align-self-center">
        Request a Demo
      </a>
    </div>
  </div>
</nav>