@extends('layouts.app')

@section('content')

@include('includes.header')

<main>
  <section class="blog-post-section">
    <div class="blog-layout-grid">

      <!-- Main Blog Content -->
      <div class="blog-main-content">
        <div class="blog-image-container">
          <img src="{{ asset('images/eventsandblogspost.jpg') }}" alt="Shahbaj Khan leading a strategy session with sticky notes.">
        </div>
        <div class="blog-post-body">
          <div class="blog-post-meta">
            <div class="blog-author-info">
              <img src="https://images.unsplash.com/photo-1599566150163-29194dcaad36?q=80&w=2487&auto=format&fit=crop" alt="Author Avatar" class="blog-author-avatar">
              <span>KAN INFOCOM PR</span>
            </div>
            <div class="blog-post-date">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/></svg>
              <span>17 Jun 2025</span>
            </div>
          </div>
          <h1 class="blog-post-title">Press Release: Shahbaj Khan's Impact on KAN INFOCOM</h1>
          <p>When Shahbaj Khan joined our team, we were a growing IT firm with clear potential but in need of refined strategic direction. Through his visionary leadership and relentless efforts, Shahbaj played an instrumental role in transforming our trajectory. His focus on data-driven decision-making and client-centric solutions was a catalyst for unprecedented growth.</p>
          <p>Under his guidance, our client base expanded by over 40% in just two years. He spearheaded initiatives to streamline internal operations, leveraging automation to reduce project delivery times and enhance efficiency. This not only boosted revenue but also significantly improved client satisfaction and retention. Shahbaj’s dedication continues to inspire our team to achieve new heights of innovation and service excellence.</p>
        </div>
      </div>

      <!-- Sidebar -->
      @include('includes.blog-sidebar')

    </div>
  </section>
</main>
