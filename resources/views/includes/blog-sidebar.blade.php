<!-- =================================
     REUSABLE BLOG SIDEBAR
==================================== -->
<aside class="blog-sidebar">
  <!-- Recent Posts Widget -->
  <div class="blog-widget">
    <h3 class="blog-widget-title">Recent Posts</h3>
    <ul class="blog-recent-posts-list">
        
      <!-- Post 1 -->
      <li class="{{ Request::is('single-post') ? 'active' : '' }}">
        <a href="{{ url('/single-post') }}" class="post-list-image"><img src="{{ asset('images/eventsandblogspost.jpg') }}" alt="Strategy session thumbnail"></a>
        <div class="blog-recent-post-info">
          <span class="post-list-date">
            <!-- SVG Icon remains the same -->
            17 Jun 2025
          </span>
          <a href="{{ url('/single-post') }}" class="post-list-title">Press Release: Shahbaj Khan's Impact on KAN INFOCOM</a>
        </div>
      </li>
    
      <!-- Post 2 -->
      <li class="{{ Request::is('single-post-2') ? 'active' : '' }}">
        <a href="{{ url('/single-post-2') }}" class="post-list-image"><img src="https://images.unsplash.com/photo-1587620962725-abab7fe55159?q=80&w=1931&auto=format&fit=crop" alt="Code on a screen thumbnail"></a>
        <div class="blog-recent-post-info">
          <span class="post-list-date">
            <!-- SVG Icon remains the same -->
            03 Jul 2025
          </span>
          <a href="{{ url('/single-post-2') }}" class="post-list-title">A Culture of Excellence at KAN INFOCOM</a>
        </div>
      </li>

      <!-- Post 3 -->
      <li class="{{ Request::is('single-post-3') ? 'active' : '' }}">
        <a href="{{ url('/single-post-3') }}" class="post-list-image"><img src="https://images.unsplash.com/photo-1542744095-291d1f67b221?q=80&w=2070&auto=format&fit=crop" alt="Data analytics meeting thumbnail"></a>
        <div class="blog-recent-post-info">
          <span class="post-list-date">
            <!-- SVG Icon remains the same -->
            28 Jul 2025
          </span>
          <a href="{{ url('/single-post-3') }}" class="post-list-title">The Future of Data Analytics in 2025</a>
        </div>
      </li>

    </ul>
  </div>

  <!-- Contact Widget -->
  <div class="blog-widget blog-contact-widget">
    <div class="contact-widget-overlay"></div>
    <div class="contact-widget-content">
      <h3 class="blog-widget-title">Need Help With Your Project?</h3>
      <p>Contact us to see how our experts can help you achieve your goals.</p>
      <a href="tel:+919619137131" class="blog-contact-button">
        <!-- Phone SVG Icon remains the same -->
        +91 9619137131
      </a>
    </div>
  </div>
</aside>