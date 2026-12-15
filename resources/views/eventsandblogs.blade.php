@extends('layouts.app')

@section('title', 'KAN Infocom - Events & Blogs')

@section('content')

@include('includes.header')

{{-- =====================================================================
     Events & Blogs page.
     Classes are prefixed "keb-" so nothing clashes with css/style.css.
     Uses only what the layout already loads: Bootstrap 5.3, Font Awesome 6.5.
     Cover images live in public/images; if one is missing the card shows a coloured cover instead.

     HOW TO EDIT THE POSTS
     Every card on the page comes from the $posts list below.
       type    : 'Event', 'Blog' or 'Press Release' (drives the filter buttons)
       title   : card heading
       summary : one or two sentences
       date    : free text such as '12 March 2026', or '' to hide it
       url     : where the card goes when clicked (LinkedIn links open in a new tab)
       label   : optional link text; '' gives "Read on LinkedIn" or "Read more"
       image   : optional, e.g. 'images/my-photo.webp' in public/, or '' for the coloured cover
       alt     : short description of the image for screen readers and search engines
       size    : [width, height] of the image in pixels, or [] if there is no image
     Cards appear in the order listed here, newest first.
     To add a post, copy one block, paste it at the top and change the values.
     ===================================================================== --}}
@php
$posts = [
    [
        'type'    => 'Event',
        'title'   => 'Meet KAN Infos at GITEX Global 2026, Dubai',
        'summary' => 'We are at GITEX Global 2026, where the world of technology meets the future of data, security and AI. Find us at Dubai Exhibition Centre, Expo City Dubai, and connect with Manju Sagar Mahadevaiah, Senior Enterprise Sales Director.',
        'date'    => '8–11 December 2026 · Dubai, UAE',
        'url'     => route('contact'),
        'label'   => 'Book a meeting',
        'image'   => 'images/event-gitex-global-2026.webp',
        'alt'     => 'KAN Infos at GITEX Global 2026, Dubai Exhibition Centre, 8 to 11 December 2026',
        'size'    => [960, 540],
    ],
    [
        'type'    => 'Blog',
        'title'   => 'Unlocking SAP Data for Real-Time Analytics & AI',
        'summary' => 'How enterprises can move beyond traditional SAP data extraction and build a more responsive analytics ecosystem, with faster incremental data access, seamless integration with modern platforms and a stronger foundation for AI.',
        'date'    => '25 November 2026',
        'url'     => 'https://www.linkedin.com/pulse/unlocking-sap-data-real-time-analytics-ai-building-smarter-imran-khan-c7xuf/',
        'label'   => '',
        'image'   => 'images/blog-unlocking-sap-data.webp',
        'alt'     => 'Unlocking SAP data for real-time analytics and AI with Qlik Replicate change data capture',
        'size'    => [960, 540],
    ],
    [
        'type'    => 'Blog',
        'title'   => 'Why AI Projects Struggle: The Role of Data Quality and Governance',
        'summary' => 'It is not always the AI. It is the data, strategy and execution. Why poor data quality, governance gaps and unclear goals hold AI projects back, and how a trusted data foundation turns AI ambitions into business outcomes.',
        'date'    => '27 October 2026',
        'url'     => 'https://www.linkedin.com/pulse/why-ai-projects-struggle-role-data-quality-governance-imran-khan-azzyf/',
        'label'   => '',
        'image'   => 'images/blog-why-ai-projects-struggle.webp',
        'alt'     => 'Why AI projects fail: the missing data foundation',
        'size'    => [960, 540],
    ],
    [
        'type'    => 'Press Release',
        'title'   => "Shahbaj Khan's impact on KAN Infocom",
        'summary' => 'How strategic vision and sustained effort helped expand our client base, streamline operations and grow revenue.',
        'date'    => '17 June 2025',
        'url'     => url('/single-post'),
        'label'   => '',
        'image'   => '',
        'alt'     => '',
        'size'    => [],
    ],
];

$kebIcons = ['Event' => 'fa-calendar-days', 'Blog' => 'fa-pen-nib', 'Press Release' => 'fa-bullhorn'];
$kebTypes = array_values(array_unique(array_column($posts, 'type')));
@endphp

<style>
.keb{--k-red:#ed1c24;--k-red-d:#c4131a;--k-rose:#ff9aa0;--k-navy:#191946;--k-ink:#1f2433;--k-mute:#525a6b;--k-line:#e3e8ef;--k-soft:#f5f6fb;
  margin:0 calc(var(--bs-gutter-x,1.5rem) * -.5);font-family:Poppins,Montserrat,system-ui,sans-serif;color:var(--k-ink);line-height:1.65}
.keb *{box-sizing:border-box}
.keb section{padding:clamp(34px,4.2vw,54px) 20px}
.keb-wrap{max-width:1160px;margin:0 auto}
.keb h2{font-size:clamp(1.5rem,2.7vw,2.15rem);font-weight:600;color:var(--k-navy);line-height:1.25;margin:0 0 12px}
.keb h2::after{content:"";display:block;width:70px;height:3px;border-radius:3px;background:var(--k-red);margin-top:12px}
.keb-center{text-align:center}
.keb .keb-center h2::after{margin-left:auto;margin-right:auto}
.keb-eyebrow{display:inline-block;font-size:.78rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--k-red-d);margin-bottom:10px}

/* Buttons */
.keb-btn{display:inline-flex;align-items:center;gap:10px;padding:13px 30px;border-radius:50px;font-weight:700;font-size:.96rem;text-decoration:none;border:2px solid var(--k-red);background:var(--k-red);color:#fff;transition:transform .25s,background .25s,color .25s}
.keb-btn:hover{background:var(--k-red-d);border-color:var(--k-red-d);color:#fff;transform:translateY(-3px)}
.keb-btn--ghost{background:transparent;border-color:#fff}
.keb-btn--ghost:hover{background:#fff;border-color:#fff;color:var(--k-navy)}
.keb a:focus-visible,.keb button:focus-visible{outline:3px solid var(--k-rose);outline-offset:3px}

/* Hero */
.keb .keb-hero{position:relative;padding:124px 20px 64px;color:#fff;text-align:center;overflow:hidden;
  background:radial-gradient(circle at 88% 12%,rgb(237 28 36 / .38) 0,transparent 42%),radial-gradient(circle at 8% 95%,rgb(237 28 36 / .2) 0,transparent 40%),linear-gradient(120deg,#12123a 0%,#191946 55%,#2a1f55 100%)}
.keb-hero::after{content:"";position:absolute;inset:0;background-image:radial-gradient(rgb(255 255 255 / .16) 1px,transparent 1.4px);background-size:26px 26px;-webkit-mask-image:linear-gradient(to bottom,#000,transparent 85%);mask-image:linear-gradient(to bottom,#000,transparent 85%);pointer-events:none}
.keb-hero .keb-wrap{position:relative;z-index:1}
.keb-hero .keb-eyebrow{color:var(--k-rose)}
.keb-hero h1{font-size:clamp(2rem,4.4vw,3.1rem);font-weight:700;line-height:1.18;max-width:820px;margin:0 auto 16px;color:#fff}
.keb-hero h1 span{color:var(--k-rose)}
.keb-hero p{max-width:660px;margin:0 auto;font-size:1.06rem;color:rgb(255 255 255 / .88)}

/* Filter bar */
.keb-filter{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin:8px 0 26px}
.keb-filter button{padding:9px 20px;border-radius:50px;border:1px solid var(--k-line);background:#fff;color:var(--k-navy);font:inherit;font-weight:600;font-size:.9rem;cursor:pointer;transition:.2s}
.keb-filter button:hover{border-color:var(--k-red);color:var(--k-red-d)}
.keb-filter button[aria-pressed="true"]{background:var(--k-navy);border-color:var(--k-navy);color:#fff}
.keb-filter[hidden]{display:none}

/* Cards */
.keb-posts{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
.keb-card{display:flex;flex-direction:column;background:#fff;border:1px solid var(--k-line);border-radius:18px;overflow:hidden;text-decoration:none;color:inherit;transition:transform .25s,box-shadow .25s,border-color .25s}
.keb-card:hover{transform:translateY(-6px);border-color:var(--k-red);box-shadow:0 22px 40px -22px rgb(25 25 70 / .4);color:inherit}
.keb-card[hidden]{display:none}
.keb-cover{position:relative;aspect-ratio:16/9;display:grid;place-items:center;overflow:hidden;color:rgb(255 255 255 / .9);font-size:2.6rem;background:linear-gradient(135deg,#191946 0%,#2a1f55 55%,#7a1626 100%)}
.keb-cover::after{content:"";position:absolute;inset:0;background-image:radial-gradient(rgb(255 255 255 / .18) 1px,transparent 1.4px);background-size:22px 22px;opacity:.6}
.keb-cover--Blog{background:linear-gradient(135deg,#12123a 0%,#1d2a6b 60%,#3b4fb0 100%)}
.keb-cover--Press{background:linear-gradient(135deg,#7a1626 0%,#c4131a 60%,#ed1c24 100%)}
.keb-cover img{position:absolute;inset:0;z-index:1;width:100%;height:100%;object-fit:cover;transition:transform .5s}
.keb-card:hover .keb-cover img{transform:scale(1.03)}
.keb-cover i{position:relative;z-index:0}
.keb-meta{display:flex;flex-wrap:wrap;align-items:center;gap:8px 12px;margin-bottom:10px}
.keb-tag{padding:4px 12px;border-radius:50px;background:var(--k-navy);color:#fff;font-size:.7rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase}
.keb-body{display:flex;flex-direction:column;flex:1;padding:20px 22px 22px}
.keb-date{font-size:.82rem;font-weight:600;color:var(--k-red-d)}
.keb .keb-body h3{font-size:1.1rem;font-weight:600;line-height:1.35;color:var(--k-navy);margin:0 0 8px}
.keb .keb-body p{font-size:.94rem;color:var(--k-mute);margin:0 0 16px}
.keb-go{margin-top:auto;font-size:.88rem;font-weight:600;color:var(--k-red-d)}
.keb-go i{font-size:.74rem;margin-left:6px;transition:transform .2s}
.keb-card:hover .keb-go i{transform:translate(3px,-3px)}

/* Follow band */
.keb .keb-follow{background:var(--k-soft)}
.keb-followbox{display:grid;grid-template-columns:1.2fr 1fr;gap:28px;align-items:center}
.keb-followbox p{color:var(--k-mute);margin:0}
.keb-social{list-style:none;margin:0;padding:0;display:flex;flex-wrap:wrap;gap:12px;justify-content:flex-end}
.keb-social a{display:inline-flex;align-items:center;gap:10px;padding:11px 18px;border-radius:14px;border:1px solid var(--k-line);background:#fff;color:var(--k-navy);font-weight:600;font-size:.9rem;text-decoration:none;transition:.2s}
.keb-social a:hover{border-color:var(--k-red);color:var(--k-red-d);transform:translateY(-3px)}
.keb-social i{font-size:1.1rem;color:var(--k-red)}

/* Closing CTA */
.keb .keb-cta{background:linear-gradient(120deg,#12123a 0%,#191946 55%,#7a1626 100%);color:#fff;text-align:center}
.keb-cta h2{color:#fff}
.keb-cta h2::after{background:var(--k-rose);margin-left:auto;margin-right:auto}
.keb-cta p{max-width:640px;margin:0 auto 22px;color:rgb(255 255 255 / .86)}

@media (max-width:991px){
  .keb-posts{grid-template-columns:repeat(2,1fr)}
  .keb-followbox{grid-template-columns:1fr}
  .keb-social{justify-content:flex-start}
}
@media (max-width:575px){
  .keb .keb-hero{padding:108px 16px 54px}
  .keb-posts{grid-template-columns:1fr}
  .keb-btn{width:100%;justify-content:center}
}
@media (prefers-reduced-motion:reduce){.keb *{transition:none!important}}
</style>

<div class="keb" id="keb-root">

  {{-- ================= HERO ================= --}}
  <section class="keb-hero" aria-labelledby="keb-hero-title">
    <div class="keb-wrap">
      <span class="keb-eyebrow">Events &amp; Blogs</span>
      <h1 id="keb-hero-title">News, events and <span>insights</span> from KAN Infocom</h1>
      <p>Where we have been, what we are building and what we are learning about data, analytics and technology.</p>
    </div>
  </section>

  {{-- ================= POSTS ================= --}}
  <section id="keb-latest" aria-labelledby="keb-latest-title">
    <div class="keb-wrap">
      <div class="keb-center">
        <span class="keb-eyebrow">Latest</span>
        <h2 id="keb-latest-title">Our recent updates</h2>
      </div>

      {{-- Filter buttons appear only when scripts are available --}}
      <div class="keb-filter" role="group" aria-label="Filter posts by type" hidden>
        <button type="button" data-keb-filter="all" aria-pressed="true">All</button>
        @foreach ($kebTypes as $t)
          <button type="button" data-keb-filter="{{ $t }}" aria-pressed="false">{{ $t }}s</button>
        @endforeach
      </div>

      <div class="keb-posts">
        @foreach ($posts as $i => $p)
          @php
            $ext = !\Illuminate\Support\Str::startsWith($p['url'], url('/'));
            $onLinkedIn = \Illuminate\Support\Str::contains($p['url'], ['lnkd.in', 'linkedin.com']);
          @endphp
          <a class="keb-card" href="{{ $p['url'] }}" data-keb-type="{{ $p['type'] }}"
             @if ($ext) target="_blank" rel="noopener" @endif>
            <div class="keb-cover keb-cover--{{ \Illuminate\Support\Str::before($p['type'], ' ') }}">
              <i class="fa-solid {{ $kebIcons[$p['type']] ?? 'fa-newspaper' }}" aria-hidden="true"></i>
              @if (!empty($p['image']))
                <img src="{{ asset($p['image']) }}" alt="{{ $p['alt'] ?? '' }}" onerror="this.remove()"
                     @if (!empty($p['size'])) width="{{ $p['size'][0] }}" height="{{ $p['size'][1] }}" @endif
                     loading="{{ $i < 3 ? 'eager' : 'lazy' }}" decoding="async">
              @endif
            </div>
            <div class="keb-body">
              <div class="keb-meta">
                <span class="keb-tag">{{ $p['type'] }}</span>
                @if (!empty($p['date']))<span class="keb-date">{{ $p['date'] }}</span>@endif
              </div>
              <h3>{{ $p['title'] }}</h3>
              <p>{{ $p['summary'] }}</p>
              <span class="keb-go">
                @php $label = !empty($p['label']) ? $p['label'] : ($onLinkedIn ? 'Read on LinkedIn' : 'Read more'); @endphp
                {{ $label }}
                @if ($ext)
                  <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i><span class="visually-hidden"> (opens in a new tab)</span>
                @else
                  <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                @endif
              </span>
            </div>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ================= FOLLOW ================= --}}
  <section class="keb-follow" aria-labelledby="keb-follow-title">
    <div class="keb-wrap keb-followbox">
      <div>
        <span class="keb-eyebrow">Stay in the loop</span>
        <h2 id="keb-follow-title">Follow KAN Infocom</h2>
        <p>We share event photos, announcements and articles on our social channels first.</p>
      </div>
      <ul class="keb-social">
        <li><a href="https://www.linkedin.com/company/kan-infocom/" target="_blank" rel="noopener"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>LinkedIn</a></li>
        <li><a href="https://www.youtube.com/@KANInfocomSolution" target="_blank" rel="noopener"><i class="fa-brands fa-youtube" aria-hidden="true"></i>YouTube</a></li>
        <li><a href="https://www.instagram.com/kan.infocom/" target="_blank" rel="noopener"><i class="fa-brands fa-instagram" aria-hidden="true"></i>Instagram</a></li>
        <li><a href="https://www.facebook.com/Kaninfos/" target="_blank" rel="noopener"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i>Facebook</a></li>
        <li><a href="https://x.com/kan_india" target="_blank" rel="noopener"><i class="fa-brands fa-x-twitter" aria-hidden="true"></i>X</a></li>
      </ul>
    </div>
  </section>

  {{-- ================= CLOSING CTA ================= --}}
  <section class="keb-cta">
    <div class="keb-wrap">
      <h2>Meet us at our next event</h2>
      <p>Want to connect with our team, invite us to speak or discuss a topic you have read about here? We would like to hear from you.</p>
      <a href="{{ route('contact') }}" class="keb-btn">Get in Touch</a>
    </div>
  </section>
</div>

<script>
(function () {
  var root = document.getElementById('keb-root');
  if (!root) return;
  var bar = root.querySelector('.keb-filter');
  var cards = root.querySelectorAll('.keb-card');
  if (!bar || bar.querySelectorAll('button').length < 3) return; // one type only: no filter needed
  bar.hidden = false;
  bar.addEventListener('click', function (e) {
    var btn = e.target.closest('button');
    if (!btn) return;
    var want = btn.getAttribute('data-keb-filter');
    bar.querySelectorAll('button').forEach(function (b) { b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'); });
    cards.forEach(function (c) {
      c.hidden = !(want === 'all' || c.getAttribute('data-keb-type') === want);
    });
  });
})();
</script>

@endsection
