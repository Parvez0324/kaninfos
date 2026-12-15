@extends('layouts.app')

@section('title', 'KAN Infocom - BI & Advanced Analytics')

@section('content')

@include('includes.header')

<!-- BI Page Banner -->
<section class="bi-banner full-width-section">
  <div class="banner-overlay">
    <div class="banner-content">
      <div class="breadcrumb">
        <h1 class="bi-title">Embedded Analytics Bring the power of insight to any application, product, portal, workflow
          or process</h1>
      </div>
    </div>
  </div>
</section>

<!-- Embedded Analytics Section -->
<section class="embedded-analytics-section">
  <div class="container">

    <!-- Text Content -->
    <div class="embedded-analytics">
      <h2 class="section-title">What is Embedded Analytics?</h2>
      <p class="section-paragraph">
        Embedded analytics seamlessly integrate analytic capabilities and content into business applications,
        products, websites or portals. It lets users quickly access relevant data and insights in their daily
        workflows without slowing down and switching to use a separate analytics application.
      </p>
      <p class="section-paragraph">
        This makes it easier for organizations to empower employees, customers, suppliers, and partners with the
        information
        they need right where they work to answer questions, make better decisions, and take action faster.
      </p>
    </div>

    <!-- Image on the Right -->
    <div class="embedded-analytics">
      <img src="{{ asset('images/embedded-analytics.jpg') }}" alt="Embedded analytics for business intelligence">
    </div>

  </div>
</section>

<!-- Embedded Analytics Examples Section -->
<section class="analytics-examples-section">
  <div class="container">

    <!-- Heading -->
    <h2 class="section-title">Embedded Analytics Examples</h2>

    <!-- Short Paragraph -->
    <p class="examples-section-subtitle">
      Our complete embedded analytics platform gives you the flexibility to meet any use case – now and in the future.
    </p>

    <!-- Examples Grid -->
    <div class="examples-grid">

      <!-- Example 1 -->
      <div class="example-item">
        <div class="example-icon"><i class="fas fa-globe"></i></div>
        <div>
          <h3 class="example-title">External Portals</h3>
          <p class="example-description">
            Securely provide customers, partners, and other stakeholders with relevant insights into your business
            ecosystem to optimize processes, drive innovation, and increase the value of your relationship.
          </p>
        </div>
      </div>

      <!-- Example 2 -->
      <div class="example-item">
        <div class="example-icon"><i class="fas fa-chart-bar"></i></div>
        <div>
          <h3 class="example-title">Business Applications and Processes</h3>
          <p class="example-description">
            Help employees make better decisions by embedding analytics insights right at the point of decision within
            the applications (ERP, CRM, HR, etc.) and processes they focus on every day.
          </p>
        </div>
      </div>

      <!-- Example 3 -->
      <div class="example-item">
        <div class="example-icon"><i class="fas fa-globe-americas"></i></div>
        <div>
          <h3 class="example-title">Public Websites</h3>
          <p class="example-description">
            Elevate your web and mobile user experience with interactive analytics to surface data-driven insights and
            enhance knowledge sharing while deepening interest and engagement.
          </p>
        </div>
      </div>

      <!-- Example 4 -->
      <div class="example-item">
        <div class="example-icon"><i class="fas fa-laptop-code"></i></div>
        <div>
          <h3 class="example-title">Commercial Software Products</h3>
          <p class="example-description">
            Boost revenue, drive adoption, and get to market faster with best-in-class analytics, visualizations and
            dashboards that add the insight and context your customers crave.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>


<section class="modern-analytics-section">
  <div class="container">

    <!-- Left Content -->
    <div class="analytics-text">
      <div class="text-top">
        <h2 class="section-title">A modern platform for world-class embedded analytics</h2>
        <p class="section-paragraph">
          Take advantage of the industry’s leading data analytics platform, purpose-built to embed intelligence
          anywhere.
          Easily combine any data source, no matter how large, and create powerful embedded data analytics seamlessly
          integrated into your users’ workflows, from simple widgets and web mashups to fully custom embedded analytics
          applications.
          Fine-grained APIs, a complete library of rich visualizations and our uniquely powerful Associative engine lets
          you
          put information in exactly the right context to help users make faster, more accurate decisions.
        </p>
      </div>

      <ul class="analytics-points">
        <li>Freely explore all your data</li>
        <li>Deliver an unmatched embedded analytics experience</li>
        <li>Launch embedded analytics applications faster</li>
      </ul>
    </div>

    <!-- Right Image Slider -->
    <div class="analytics-image">
      <div class="image-slider">
        <img src="{{ asset('images/modern-embedded-analytics-platform.jpg') }}" alt="KAN Infocom embedded analytics platform for data insights" class="active">
        <img src="{{ asset('images/analytics-solutions-visualizations.jpg') }}" alt="Modern analytics solutions with powerful visualizations by KAN Infocom">
        <img src="{{ asset('images/integrated-analytics-apps-apis.png') }}" alt="Integrated analytics applications and APIs for smarter business decisions">
      </div>
    </div>

  </div>
</section>

<!-- Build vs Buy Section -->
<section class="build-buy-alt">
  <div class="container">
    <!-- Left Text -->
    <div class="content">
      <h2>Embedded analytics – to build, or to buy</h2>
      <p>
        Developers may be tempted to build their own KPI dashboards, visualizations and reporting
        functionality for use within a product or website, but by leveraging our complete embedded
        analytics platform, they can customize white label analytics solutions to meet business
        requirements faster and deliver more value overall:
      </p>
      <div class="points">
        <div class="point">Deliver an unparalleled intuitive analytics experience for the end user</div>
        <div class="point">Provide proven, best-in-class BI technology</div>
        <div class="point">Accelerate development and time-to-market</div>
        <div class="point">Benefit from ongoing product development</div>
      </div>
    </div>

    <!-- Right Image -->
    <div class="image-side">
      <span class="circle circle1"></span>
      <span class="circle circle2"></span>
      <img src="{{ asset('images/build-buy-embedded-analytics-solutions.png') }}" alt="KAN Infocom build and buy embedded analytics solutions">
    </div>
  </div>
</section>

<!-- Development Capabilities Section -->
<section class="dev-capabilities-section">
  <div class="container">

    <!-- Left Text -->
    <div class="dev-capabilities-text">
      <h2 class="section-title">Flexible and powerful development capabilities</h2>
      <p class="section-paragraph">
        Qlik’s broad set of RESTful APIs were built using modern standards like JSON to work with the latest web and
        application technologies.
        Developers can leverage these APIs with familiar frameworks, languages (e.g. HTML5, CSS3, JavaScript),
        charting libraries, and data integration options to build and extend embedded analytics solutions in almost any
        application or browser-based UI.
      </p>
    </div>

    <!-- Right Image with overlay -->
    <div class="dev-capabilities-image">
      <img src="{{ asset('images/api-development-integration-capabilities.jpg') }}" alt="KAN Infocom API development and integration capabilities">
    </div>

  </div>
</section>


<!-- Security, Scalability & Performance Section -->
<section class="security-performance-section">
  <div class="container">

    <!-- Left Text -->
    <div class="security-performance-text">
      <h2 class="section-title">Optimized for security, scalability, and performance</h2>
      <p class="section-paragraph">
        Qlik offers a single governance framework to allow for common security, manageability and re-usability.
        The platform can be deployed on a single server and scale both vertically and horizontally to address
        the availability and processing requirements of your deployment, whether on-premise or in the cloud.
        High performance in-memory analytics handle massive data sets, while aligning to your security model.
      </p>
    </div>

    <!-- Right Image -->
    <div class="security-performance-image">
      <img src="{{ asset('images/security-scalability-performance-solutions.png') }}" alt="KAN Infocom security, scalability, and high-performance solutions">
    </div>

  </div>
</section>


<section class="qlik-embedded-section">
  <div class="qlik-container no-image">
    <div class="qlik-text">
      <h2 class="qlik-title">Qlik Sense for embedded analytics</h2>
      <h3 class="qlik-subtitle">Qlik Sense®</h3>
      <p class="qlik-desc">
        Powerful self-service oriented embedded analytics. <br><br>
        Create and embed our industry-leading self-service analytics experience with
        "code-free" analytics development, enterprise security, manageability, and re-usability.
      </p>
      <a href="https://www.qlik.com/us/products/qlik-sense" class="qlik-btn">Explore Qlik Sense®</a>
    </div>
  </div>
</section>

<section class="success-flat-section">
  <div class="success-container">
    <h2 class="success-title">Here to help you on the path to success</h2>

    <div class="success-grid">
      <!-- Block 1 -->
      <div class="success-block">
        <div class="success-icon">
          <!-- Partnership Icon (Handshake SVG) -->
          <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#007bff" viewBox="0 0 24 24">
            <path
              d="M12 0a12 12 0 1012 12A12.013 12.013 0 0012 0zm3 17h-2v2a1 1 0 01-2 0v-2H9a1 1 0 010-2h2v-2a1 1 0 012 0v2h2a1 1 0 010 2z" />
          </svg>
        </div>
        <h3>Join over 900 OEM partners</h3>
        <p>Gain access to powerful education and support services designed to help you succeed.</p>
        <a href="#">Explore OEM/ISV Partnership →</a>
      </div>

      <!-- Block 2 -->
      <div class="success-block">
        <div class="success-icon">
          <!-- Education Icon (Book SVG) -->
          <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#00b140" viewBox="0 0 24 24">
            <path
              d="M19 2H10a2 2 0 00-2 2v15a1 1 0 002 1h9a1 1 0 001-1V3a1 1 0 00-1-1zm-1 16h-7V4h7zM7 4H5a1 1 0 00-1 1v15h3z" />
          </svg>
        </div>
        <h3>Powerful education options</h3>
        <p>Qlik offers a range of embedded analytics examples and courses to quickly bring your technical team up to
          speed.</p>
        <a href="#">View Training Options →</a>
      </div>

      <!-- Block 3 -->
      <div class="success-block">
        <div class="success-icon">
          <!-- Developer Icon (Code Brackets SVG) -->
          <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#ff9800" viewBox="0 0 24 24">
            <path
              d="M8.586 16.586L4 12l4.586-4.586L7.172 6 0 13.172 7.172 20zM16.828 6l-1.414 1.414L20 12l-4.586 4.586L16.828 18 24 10.828z" />
          </svg>
        </div>
        <h3>Extensive developer resources</h3>
        <p>Access documentation, code samples, and other resources or get help from our developer community.</p>
        <a href="#">Visit Developer Site →</a>
      </div>
    </div>
  </div>
</section>

<section class="resources-highlight">
  <div class="container">
    <h2 class="resources-heading">Featured resources</h2>
    <div class="resources-list">
      <div class="resource">
        <span class="res-number">01</span>
        <p class="res-title">Embedded Analytics for Dummies</p>
      </div>
      <div class="resource">
        <span class="res-number">02</span>
        <p class="res-title">The Ultimate Guide to Embedded Analytics: Keys to Product Selection and Implementation</p>
      </div>
      <div class="resource">
        <span class="res-number">03</span>
        <p class="res-title">Solutions for Embedded Analytics</p>
      </div>
      <div class="resource">
        <span class="res-number">04</span>
        <p class="res-title">Partner with Qlik for Embedded Analytics</p>
      </div>
    </div>
  </div>
</section>

<section class="cta-box-section">
  <div class="cta-box">
    <h2>Learn more about Qlik for your embedded analytics needs.</h2>
    <a href="{{ route('contact') }}" class="cta-box-btn">Contact Us</a>
  </div>
</section>

@endsection