@extends('layouts.app')

@section('content')

@include('includes.header')

<main>
  <section class="blog-post-section">
    <div class="blog-layout-grid">

      <!-- Main Blog Content -->
      <div class="blog-main-content">
        <div class="blog-image-container">
          <img src="https://images.unsplash.com/photo-1587620962725-abab7fe55159?q=80&w=1931&auto=format&fit=crop" alt="A developer's desk setup, representing innovation and culture.">
        </div>
        <div class="blog-post-body">
          <div class="blog-post-meta">
            <div class="blog-author-info">
              <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?q=80&w=2487&auto=format&fit=crop" alt="Author Avatar" class="blog-author-avatar">
              <span>KAN INFOCOM Team</span>
            </div>
            <div class="blog-post-date">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/></svg>
              <span>03 Jul 2025</span>
            </div>
          </div>
          <h1 class="blog-post-title">A Culture of Excellence at KAN INFOCOM</h1>
          <p>What defines KAN INFOCOM? It's more than just the services we offer; it's the deeply ingrained culture of excellence that fuels our every action. We foster an environment where innovation isn't just encouraged—it's expected. Our success is built on a foundation of collaboration, where diverse perspectives come together to solve complex challenges.</p>
          <p>This culture is driven by three core pillars: continuous learning, radical ownership, and unwavering client commitment. Every team member is empowered to take initiative, challenge the status quo, and own their results. The results-driven mindset demonstrated by our leadership inspires us to not only meet expectations but to consistently exceed them, ensuring we deliver exceptional value and build lasting partnerships.</p>
        </div>
      </div>

      <!-- Sidebar -->
      @include('includes.blog-sidebar')

    </div>
  </section>
</main>