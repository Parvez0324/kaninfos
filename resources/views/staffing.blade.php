@extends('layouts.app')

@section('title', 'IT Staffing Augmentation & Recruitment Services | KAN Infocom')

@section('content')

@include('includes.header')

{{-- =====================================================================
     Staffing Augmentation page.
     Classes are prefixed "kst-" so nothing clashes with css/style.css.
     Uses only what the layout already loads: Bootstrap 5.3, Font Awesome 6.5.
     Optional optimised images for public/images (four .webp files);
     each one falls back to the existing .jpg if it is missing.
     ===================================================================== --}}

<style>
.kst{--q-green:#ed1c24;--q-green-d:#c4131a;--q-mint:#ff9aa0;--q-navy:#191946;--q-ink:#1f2433;--q-mute:#525a6b;--q-line:#e3e8ef;--q-soft:#f5f6fb;
  margin:0 calc(var(--bs-gutter-x,1.5rem) * -.5);font-family:Poppins,Montserrat,system-ui,sans-serif;color:var(--q-ink);line-height:1.7}
.kst *{box-sizing:border-box}
.kst section{padding:clamp(48px,6vw,80px) 20px;scroll-margin-top:140px}
.kst-wrap{max-width:1160px;margin:0 auto}
.kst h2{font-size:clamp(1.6rem,3vw,2.4rem);font-weight:600;color:var(--q-navy);line-height:1.25;margin:0 0 14px}
.kst h2::after{content:"";display:block;width:70px;height:3px;border-radius:3px;background:var(--q-green);margin-top:14px}
.kst .kst-center{text-align:center}
.kst .kst-center h2::after{margin-left:auto;margin-right:auto}
.kst h3{font-size:1.12rem;font-weight:600;color:var(--q-navy);margin:0 0 8px}
.kst p{margin:0 0 14px}
.kst-lead{font-size:1.06rem;color:var(--q-mute);max-width:760px}
.kst-center .kst-lead{margin-left:auto;margin-right:auto}
.kst-eyebrow{display:inline-block;font-size:.78rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--q-green-d);margin-bottom:10px}

/* Buttons (pill shape, same as the site's .hero-btn) */
.kst-btn{display:inline-block;padding:14px 34px;border-radius:50px;font-weight:700;font-size:.98rem;text-decoration:none;border:2px solid var(--q-green);background:var(--q-green);color:#fff;transition:transform .25s,background .25s,color .25s}
.kst-btn:hover{background:var(--q-green-d);border-color:var(--q-green-d);color:#fff;transform:translateY(-3px)}
.kst-btn--ghost{background:transparent;border-color:#fff;color:#fff}
.kst-btn--ghost:hover{background:#fff;border-color:#fff;color:var(--q-navy)}
.kst-btn:focus-visible,.kst-chips a:focus-visible,.kst summary:focus-visible{outline:3px solid var(--q-mint);outline-offset:3px}

/* Hero */
.kst .kst-hero{position:relative;padding:150px 20px 90px;color:#fff;text-align:center;overflow:hidden;
  background:radial-gradient(circle at 88% 12%,rgb(237 28 36 / .38) 0,transparent 42%),radial-gradient(circle at 8% 95%,rgb(237 28 36 / .2) 0,transparent 40%),linear-gradient(120deg,#12123a 0%,#191946 55%,#2a1f55 100%)}
.kst-hero::after{content:"";position:absolute;inset:0;background-image:radial-gradient(rgb(255 255 255 / .16) 1px,transparent 1.4px);background-size:26px 26px;-webkit-mask-image:linear-gradient(to bottom,#000,transparent 85%);mask-image:linear-gradient(to bottom,#000,transparent 85%);pointer-events:none}
.kst-hero .kst-wrap{position:relative;z-index:1}
.kst-hero .kst-eyebrow{color:var(--q-mint)}
.kst-hero h1{font-size:clamp(2rem,4.6vw,3.3rem);font-weight:700;line-height:1.18;max-width:900px;margin:0 auto 20px;color:#fff}
.kst-hero h1 span{color:var(--q-mint)}
.kst-hero p{max-width:720px;margin:0 auto 30px;font-size:1.08rem;color:rgb(255 255 255 / .88)}
.kst-cta-row{display:flex;gap:14px;justify-content:center;flex-wrap:wrap}

/* Stat strip */
.kst .kst-stats{padding:0 20px;margin-top:-46px;position:relative;z-index:2}
.kst-stats ul{list-style:none;margin:0 auto;padding:0;max-width:1160px;display:grid;grid-template-columns:repeat(4,1fr);background:#fff;border-radius:16px;box-shadow:0 18px 45px -18px rgb(25 25 70 / .35);overflow:hidden}
.kst-stats li{padding:24px 22px;text-align:center;border-left:1px solid var(--q-line)}
.kst-stats li:first-child{border-left:0}
.kst-stats b{display:block;font-size:1.9rem;line-height:1.1;color:var(--q-green-d);font-weight:700}
.kst-stats span{display:block;font-size:.88rem;line-height:1.45;color:var(--q-mute);margin-top:6px}

/* Capability chips */
.kst .kst-chips{padding:34px 20px 0}
.kst-chips ul{list-style:none;margin:0 auto;padding:0;max-width:1160px;display:flex;flex-wrap:wrap;gap:10px;justify-content:center}
.kst-chips a{display:inline-flex;align-items:center;gap:8px;padding:9px 18px;border:1px solid var(--q-line);border-radius:50px;background:#fff;color:var(--q-navy);font-weight:600;font-size:.9rem;text-decoration:none;transition:.2s}
.kst-chips a i{color:var(--q-green)}
.kst-chips a:hover{border-color:var(--q-green);background:var(--q-soft);color:var(--q-green-d)}

/* Card grid */
.kst-grid{display:grid;gap:22px;grid-template-columns:repeat(3,1fr);margin-top:34px}
.kst-grid--4{grid-template-columns:repeat(4,1fr)}
.kst-card{background:#fff;border:1px solid var(--q-line);border-radius:16px;padding:26px 24px;text-align:left;transition:transform .25s,box-shadow .25s,border-color .25s}
.kst-card:hover{transform:translateY(-6px);border-color:var(--q-green);box-shadow:0 18px 36px -18px rgb(25 25 70 / .35)}
.kst-card p{font-size:.95rem;color:var(--q-mute);margin:0}
.kst-ico{width:48px;height:48px;border-radius:12px;display:grid;place-items:center;background:var(--q-soft);color:var(--q-green-d);font-size:1.2rem;margin-bottom:16px}

/* Dark band */
.kst .kst-dark{background:var(--q-navy);color:#fff}
.kst-dark h2{color:#fff}
.kst-dark .kst-lead{color:rgb(255 255 255 / .8)}
.kst-dark .kst-eyebrow{color:var(--q-mint)}
.kst-dark .kst-card{background:rgb(255 255 255 / .05);border-color:rgb(255 255 255 / .14)}
.kst-dark .kst-card h3{color:#fff}
.kst-dark .kst-card p{color:rgb(255 255 255 / .78)}
.kst-dark .kst-ico{background:rgb(255 154 160 / .14);color:var(--q-mint)}
.kst .kst-note{font-size:.82rem;color:rgb(255 255 255 / .62);margin-top:26px}

/* Product rows */
.kst .kst-tint{background:var(--q-soft)}
.kst-row{display:grid;grid-template-columns:1fr 1fr;gap:clamp(28px,5vw,64px);align-items:center}
.kst-row--flip .kst-row-media{order:-1}
.kst-list{list-style:none;padding:0;margin:18px 0 0}
.kst-list li{position:relative;padding-left:30px;margin-bottom:11px}
.kst-list li::before{content:"\f00c";font-family:"Font Awesome 6 Free";font-weight:900;position:absolute;left:0;top:1px;color:var(--q-green);font-size:.9rem}
.kst-list b{color:var(--q-navy);font-weight:600}
.kst-panel{background:#fff;border:1px solid var(--q-line);border-radius:18px;padding:26px;box-shadow:0 22px 48px -26px rgb(25 25 70 / .35)}
.kst-panel h3{font-size:.8rem;letter-spacing:.12em;text-transform:uppercase;color:var(--q-green-d);margin-bottom:16px}
.kst-row-media img{width:100%;height:auto;border-radius:18px;display:block;box-shadow:0 22px 48px -26px rgb(25 25 70 / .45)}

/* Mini tiles inside panels */
.kst-tiles{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.kst-tile{border:1px solid var(--q-line);border-radius:12px;padding:14px 16px;background:#fff}
.kst-tile b{display:block;color:var(--q-navy);font-size:.95rem;font-weight:600}
.kst-tile span{font-size:.84rem;color:var(--q-mute);line-height:1.45;display:block}
.kst-tile i{color:var(--q-green);margin-right:6px}

/* Numbered steps */
.kst-steps{list-style:none;margin:0;padding:0;counter-reset:kst;display:grid;grid-template-columns:1fr 1fr;gap:12px}
.kst-steps li{counter-increment:kst;display:flex;align-items:center;gap:12px;border:1px solid var(--q-line);border-radius:12px;padding:12px 14px;font-weight:600;color:var(--q-navy);font-size:.93rem}
.kst-steps li::before{content:counter(kst);flex:0 0 30px;height:30px;border-radius:50%;display:grid;place-items:center;background:var(--q-green);color:#fff;font-size:.85rem}

/* Flow */
.kst-flow{list-style:none;margin:36px 0 0;padding:0;display:grid;grid-template-columns:repeat(5,1fr);gap:14px;counter-reset:qf}
.kst-flow li{counter-increment:qf;position:relative;background:#fff;border:1px solid var(--q-line);border-top:4px solid var(--q-green);border-radius:14px;padding:22px 18px;text-align:left}
.kst-flow li::before{content:"0" counter(qf);display:block;font-weight:700;color:var(--q-green-d);font-size:.85rem;letter-spacing:.1em;margin-bottom:6px}
.kst-flow b{display:block;color:var(--q-navy);font-size:1.05rem}
.kst-flow em{display:block;font-style:normal;font-size:.8rem;font-weight:600;color:var(--q-green-d);margin:2px 0 8px}
.kst-flow span{font-size:.88rem;color:var(--q-mute);line-height:1.5;display:block}

/* FAQ */
.kst-faq{max-width:860px;margin:30px auto 0;text-align:left}
.kst-faq details{border:1px solid var(--q-line);border-radius:12px;background:#fff;margin-bottom:12px;overflow:hidden}
.kst-faq details[open]{border-color:var(--q-green)}
.kst-faq summary{cursor:pointer;list-style:none;padding:18px 52px 18px 20px;font-weight:600;color:var(--q-navy);position:relative}
.kst-faq summary::-webkit-details-marker{display:none}
.kst-faq summary::after{content:"+";position:absolute;right:20px;top:50%;transform:translateY(-50%);font-size:1.5rem;font-weight:400;color:var(--q-green-d);transition:transform .2s}
.kst-faq details[open] summary::after{transform:translateY(-50%) rotate(45deg)}
.kst-faq details p{padding:0 20px 18px;margin:0;color:var(--q-mute)}

/* Closing CTA */
.kst .kst-cta{background:linear-gradient(120deg,#12123a 0%,#191946 55%,#7a1626 100%);color:#fff;text-align:center}
.kst-cta h2{color:#fff}
.kst-cta h2::after{background:var(--q-mint);margin-left:auto;margin-right:auto}
.kst-cta p{max-width:680px;margin:0 auto 26px;color:rgb(255 255 255 / .86)}
.kst .kst-legal{font-size:.78rem;color:var(--q-mute);text-align:center;padding:18px 20px;margin:0}

/* Agent pills + platform chips */
.kst-pills{list-style:none;margin:30px auto 0;padding:0;display:flex;flex-wrap:wrap;gap:10px;justify-content:center}
.kst-pills li{padding:8px 16px;border-radius:50px;font-size:.86rem;font-weight:600;border:1px solid rgb(255 255 255 / .22);color:#fff;background:rgb(255 255 255 / .06)}
.kst-pills li i{color:var(--q-mint);margin-right:7px}
.kst-pills--light li{border-color:var(--q-line);color:var(--q-navy);background:#fff}
.kst-pills--light li i{color:var(--q-green)}
/* Photo cards */
.kst-photo{overflow:hidden;padding:0;display:flex;flex-direction:column}
.kst-photo img{width:100%;height:auto;aspect-ratio:3/2;object-fit:cover;display:block}
.kst-photo div{padding:22px 24px 26px}
.kst-photo ul{list-style:none;margin:14px 0 0;padding:0;font-size:.9rem;color:var(--q-ink)}
.kst-photo li{padding-left:22px;position:relative;margin-bottom:6px}
.kst-photo li::before{content:"";position:absolute;left:0;top:.62em;width:8px;height:8px;border-radius:50%;background:var(--q-green)}
/* Numbered model cards */
.kst-num{font-size:.8rem;font-weight:700;letter-spacing:.12em;color:var(--q-mint);display:block;margin-bottom:10px}
/* Comparison table */
.kst-tablewrap{overflow-x:auto;margin-top:30px;border:1px solid var(--q-line);border-radius:16px;background:#fff}
.kst-table{width:100%;min-width:640px;border-collapse:collapse;text-align:left;font-size:.95rem}
.kst-table th{background:var(--q-navy);color:#fff;font-weight:600;padding:14px 18px}
.kst-table td{padding:14px 18px;border-top:1px solid var(--q-line);vertical-align:top;color:var(--q-mute)}
.kst-table td:first-child{font-weight:600;color:var(--q-navy);white-space:nowrap}
.kst-table tr:nth-child(even) td{background:#fafbfe}
/* Two-way CTA */
.kst-split{display:grid;grid-template-columns:1fr 1fr;gap:22px;max-width:900px;margin:0 auto;text-align:left}
.kst-split div{border:1px solid rgb(255 255 255 / .22);border-radius:16px;padding:26px;background:rgb(255 255 255 / .06)}
.kst-split h3{color:#fff;font-size:1.15rem}
.kst-split p{margin:0 0 18px;color:rgb(255 255 255 / .82);font-size:.95rem}

/* Below-the-fold sections render lazily */
.kst .kst-defer{content-visibility:auto;contain-intrinsic-size:auto 700px}

@media (max-width:991px){
  .kst-grid,.kst-grid--4{grid-template-columns:repeat(2,1fr)}
  .kst-row{grid-template-columns:1fr}
  .kst-row--flip .kst-row-media{order:0}
  .kst-flow{grid-template-columns:repeat(2,1fr)}
  .kst-stats ul{grid-template-columns:repeat(2,1fr)}
  .kst-stats li:nth-child(3){border-left:0}
  .kst-stats li:nth-child(n+3){border-top:1px solid var(--q-line)}
}
@media (max-width:575px){
  .kst-split{grid-template-columns:1fr}
  .kst .kst-hero{padding:120px 16px 80px}
  .kst-grid,.kst-grid--4,.kst-flow,.kst-tiles,.kst-steps,.kst-figs{grid-template-columns:1fr}
  .kst-btn{width:100%;text-align:center}
  .kst-stats b{font-size:1.25rem}
  .kst-stats li{padding:18px 12px}
}
@media (prefers-reduced-motion:reduce){.kst *{transition:none!important}html{scroll-behavior:auto}}
</style>

<div class="kst">

  {{-- ================= HERO ================= --}}
  <section class="kst-hero" aria-labelledby="kst-hero-title">
    <div class="kst-wrap">
      <span class="kst-eyebrow">Staffing Augmentation &nbsp;|&nbsp; IT Recruitment &amp; Consulting</span>
      <h1 id="kst-hero-title">The right people, in the right role, <span>at the right time</span></h1>
      <p>KAN Infocom helps you build and flex your workforce with contract, contract-to-hire, offshore and permanent talent, so critical projects never wait for a hire.</p>
      <div class="kst-cta-row">
        <a href="{{ route('contact') }}" class="kst-btn">Hire Talent</a>
        <a href="#kst-models" class="kst-btn kst-btn--ghost">Explore Staffing Models</a>
      </div>
    </div>
  </section>

  {{-- ================= STAT STRIP ================= --}}
  <section class="kst-stats" aria-label="KAN staffing at a glance">
    <ul>
      <li><b>Since 2018</b><span>Supplying technical talent to companies across the IT industry</span></li>
      <li><b>4 models</b><span>Contract, contract-to-hire, offshore and direct payroll placement</span></li>
      <li><b>3 formats</b><span>Permanent, temporary and hybrid staffing under one partner</span></li>
      <li><b>One team</b><span>Recruiting, training and consulting from a single point of contact</span></li>
    </ul>
  </section>

  {{-- ================= SECTION CHIPS ================= --}}
  <nav class="kst-chips" aria-label="Sections on this page">
    <ul>
      <li><a href="#kst-models"><i class="fa-solid fa-handshake" aria-hidden="true"></i>Engagement Models</a></li>
      <li><a href="#kst-types"><i class="fa-solid fa-users" aria-hidden="true"></i>Permanent, Temporary, Hybrid</a></li>
      <li><a href="#kst-roles"><i class="fa-solid fa-id-badge" aria-hidden="true"></i>Roles We Fill</a></li>
      <li><a href="#kst-compare"><i class="fa-solid fa-table-columns" aria-hidden="true"></i>Which Model Fits</a></li>
      <li><a href="#kst-process"><i class="fa-solid fa-route" aria-hidden="true"></i>How It Works</a></li>
      <li><a href="#kst-why"><i class="fa-solid fa-chart-line" aria-hidden="true"></i>Benefits</a></li>
    </ul>
  </nav>

  {{-- ================= ABOUT ================= --}}
  <section id="kst-about">
    <div class="kst-wrap kst-row">
      <div>
        <span class="kst-eyebrow">Staffing at KAN Infocom</span>
        <h2>An IT recruiting, training and consulting partner</h2>
        <p class="kst-lead">KAN Infocom Solution India Pvt Ltd is dedicated to meeting its clients' staffing and training needs with dependable service and the right fit for every role.</p>
        <ul class="kst-list">
          <li><b>Full range of hiring models:</b> contractual staffing, permanent staffing, contract-to-hire and offshore recruitment.</li>
          <li><b>Beyond recruitment:</b> outsourcing and consulting agreements when you need outcomes, not only headcount.</li>
          <li><b>Proven since 2018:</b> technical services delivered to well-known companies in the IT industry.</li>
        </ul>
        <p style="margin-top:22px"><a href="{{ route('contact') }}" class="kst-btn">Discuss Your Requirement</a></p>
      </div>
      <div class="kst-row-media">
        <img src="{{ asset('images/staffing-augmentation-it-recruitment-training.webp') }}" onerror="this.onerror=null;this.src='{{ asset('images/staffing-augmentation-it-recruitment-training.jpg') }}'" alt="Recruitment consultant reviewing a talent network on a tablet" width="1200" height="675" decoding="async">
      </div>
    </div>
  </section>

  {{-- ================= ENGAGEMENT MODELS ================= --}}
  <section class="kst-dark" id="kst-models">
    <div class="kst-wrap kst-center">
      <span class="kst-eyebrow">Engagement models</span>
      <h2>Four ways to work with us</h2>
      <p class="kst-lead">Choose the commitment that matches the work. You can start with one model and move to another as the need changes.</p>
      <div class="kst-grid kst-grid--4">
        <article class="kst-card"><span class="kst-num">01</span><div class="kst-ico"><i class="fa-solid fa-file-contract" aria-hidden="true"></i></div><h3>Contract Staffing</h3><p>Add an individual consultant or a whole team on an hourly basis to deliver critical projects and lift the performance of your core team.</p></article>
        <article class="kst-card"><span class="kst-num">02</span><div class="kst-ico"><i class="fa-solid fa-user-check" aria-hidden="true"></i></div><h3>Contract-to-Hire</h3><p>Work with a professional on contract first, and assess their performance on the job before you make a permanent offer.</p></article>
        <article class="kst-card"><span class="kst-num">03</span><div class="kst-ico"><i class="fa-solid fa-earth-asia" aria-hidden="true"></i></div><h3>Offshore Staffing</h3><p>Extend your team with offshore professionals to reduce cost while keeping high-quality expertise on your projects.</p></article>
        <article class="kst-card"><span class="kst-num">04</span><div class="kst-ico"><i class="fa-solid fa-briefcase" aria-hidden="true"></i></div><h3>Direct Payroll Placement</h3><p>We find and screen the candidate, and they join your organisation directly on your own payroll.</p></article>
      </div>
    </div>
  </section>

  {{-- ================= STAFFING TYPES ================= --}}
  <section class="kst-defer" id="kst-types">
    <div class="kst-wrap kst-center">
      <span class="kst-eyebrow">Staffing formats</span>
      <h2>Permanent, temporary or hybrid</h2>
      <p class="kst-lead">Whether you are filling a long-term position or covering a short-term peak, we match candidates to the role and to the way your teams work.</p>
      <div class="kst-grid">
        <article class="kst-card kst-photo">
          <img src="{{ asset('images/permanent-staffing-technical-nontechnical.webp') }}" onerror="this.onerror=null;this.src='{{ asset('images/permanent-staffing-technical-nontechnical.jpg') }}'" alt="Laptop with a connected network of people across a world map" loading="lazy" decoding="async" width="800" height="533">
          <div><h3>Permanent Staffing</h3><p>Candidates for long-term employment, selected against the factors you specify so each hire is the right fit for the position.</p>
            <ul><li>Long-term roles</li><li>Fit assessed against your criteria</li></ul></div>
        </article>
        <article class="kst-card kst-photo">
          <img src="{{ asset('images/temporary-staffing-technical-nontechnical.webp') }}" onerror="this.onerror=null;this.src='{{ asset('images/temporary-staffing-technical-nontechnical.jpg') }}'" alt="Group of professionals holding a join our team sign" loading="lazy" decoding="async" width="800" height="533">
          <div><h3>Temporary Staffing</h3><p>People recruited on short-term contracts, giving you capacity for a project, a seasonal peak or cover for a vacancy.</p>
            <ul><li>Short-term contracts</li><li>Capacity when you need it</li></ul></div>
        </article>
        <article class="kst-card kst-photo">
          <img src="{{ asset('images/hybrid-staffing-flexible-work-models.webp') }}" onerror="this.onerror=null;this.src='{{ asset('images/hybrid-staffing-flexible-work-models.jpg') }}'" alt="Professional on a video call with a remote team" loading="lazy" decoding="async" width="800" height="533">
          <div><h3>Hybrid Staffing</h3><p>A flexible model in which people work partly at the workplace and partly remotely, from home or another workspace.</p>
            <ul><li>Office and remote combined</li><li>Four scheduling options</li></ul></div>
        </article>
      </div>
    </div>
  </section>

  {{-- ================= HYBRID OPTIONS ================= --}}
  <section class="kst-tint kst-defer" id="kst-hybrid">
    <div class="kst-wrap kst-row">
      <div>
        <span class="kst-eyebrow">Hybrid working</span>
        <h2>Four hybrid schedules to choose from</h2>
        <p class="kst-lead">Hybrid does not have to mean one fixed pattern. Pick the arrangement that suits each team, or combine them.</p>
        <p style="margin-top:22px"><a href="{{ route('contact') }}" class="kst-btn">Plan a Hybrid Team</a></p>
      </div>
      <div class="kst-row-media">
        <div class="kst-panel">
          <h3>Hybrid options</h3>
          <div class="kst-tiles">
            <div class="kst-tile"><b><i class="fa-solid fa-calendar-check" aria-hidden="true"></i>At-will</b><span>Employees choose which days they come into the office.</span></div>
            <div class="kst-tile"><b><i class="fa-solid fa-calendar-week" aria-hidden="true"></i>Split-week</b><span>The company assigns onsite and remote days by team or function.</span></div>
            <div class="kst-tile"><b><i class="fa-solid fa-user-clock" aria-hidden="true"></i>Manager-scheduled</b><span>Managers decide which days their team is in the office.</span></div>
            <div class="kst-tile"><b><i class="fa-solid fa-layer-group" aria-hidden="true"></i>Mix</b><span>A combination of all three, set role by role.</span></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ================= ROLES ================= --}}
  <section class="kst-defer" id="kst-roles">
    <div class="kst-wrap kst-center">
      <span class="kst-eyebrow">Roles we fill</span>
      <h2>Talent across functions</h2>
      <p class="kst-lead">Our permanent and temporary staffing covers three broad groups of roles.</p>
      <div class="kst-grid">
        <article class="kst-card"><div class="kst-ico"><i class="fa-solid fa-laptop-code" aria-hidden="true"></i></div><h3>Technical &amp; non-technical</h3><p>IT professionals for your technology projects, alongside non-technical staff for business functions.</p></article>
        <article class="kst-card"><div class="kst-ico"><i class="fa-solid fa-stethoscope" aria-hidden="true"></i></div><h3>Clinical &amp; non-clinical</h3><p>Staff for healthcare settings, in both clinical and supporting non-clinical positions.</p></article>
        <article class="kst-card"><div class="kst-ico"><i class="fa-solid fa-headset" aria-hidden="true"></i></div><h3>Operations &amp; back-end</h3><p>Operations and back-office personnel who keep day-to-day processes running.</p></article>
      </div>
    </div>
  </section>

  {{-- ================= COMPARISON ================= --}}
  <section class="kst-tint kst-defer" id="kst-compare">
    <div class="kst-wrap kst-center">
      <span class="kst-eyebrow">Which model fits</span>
      <h2>Match the model to the need</h2>
      <p class="kst-lead">A quick guide to help you decide where to start. We will confirm the best option once we understand your requirement.</p>
      <div class="kst-tablewrap">
        <table class="kst-table">
          <thead><tr><th scope="col">Model</th><th scope="col">Best when</th><th scope="col">Your commitment</th></tr></thead>
          <tbody>
            <tr><td>Contract Staffing</td><td>You need extra hands or a specialist skill for a defined project.</td><td>Hourly, for the length of the project.</td></tr>
            <tr><td>Contract-to-Hire</td><td>You want to see a person perform before offering a permanent role.</td><td>Contract first, permanent by choice.</td></tr>
            <tr><td>Offshore Staffing</td><td>You want quality expertise at a lower cost and location is flexible.</td><td>Remote team working to your plan.</td></tr>
            <tr><td>Direct Payroll Placement</td><td>You have a long-term position to fill on your own payroll.</td><td>Permanent hire.</td></tr>
            <tr><td>Temporary Staffing</td><td>You need short-term cover or capacity for a peak in workload.</td><td>Short-term contract.</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  {{-- ================= PROCESS ================= --}}
  <section class="kst-defer" id="kst-process">
    <div class="kst-wrap kst-center">
      <span class="kst-eyebrow">How it works</span>
      <h2>From requirement to onboarding</h2>
      <p class="kst-lead">A clear, simple path, with one point of contact throughout.</p>
      <ol class="kst-flow">
        <li><b>Share</b><em>Your requirement</em><span>Tell us the role, skills, duration and working model.</span></li>
        <li><b>Shortlist</b><em>Matched profiles</em><span>We source and screen candidates against your criteria.</span></li>
        <li><b>Select</b><em>Your decision</em><span>You interview the shortlist and choose who joins.</span></li>
        <li><b>Onboard</b><em>Ready to start</em><span>We complete the paperwork for the chosen model.</span></li>
        <li><b>Support</b><em>Ongoing</em><span>We stay involved for extensions, changes and replacements.</span></li>
      </ol>
    </div>
  </section>

  {{-- ================= WHY ================= --}}
  <section class="kst-dark kst-defer" id="kst-why">
    <div class="kst-wrap kst-center">
      <span class="kst-eyebrow">Why staffing augmentation</span>
      <h2>A workforce that flexes with your business</h2>
      <p class="kst-lead">Buying in the right skills for the right projects lets you move faster and keep fixed costs under control.</p>
      <div class="kst-grid">
        <article class="kst-card"><div class="kst-ico"><i class="fa-solid fa-arrows-up-down" aria-hidden="true"></i></div><h3>Scale up or down</h3><p>Keep a flexible, effective workforce on hand and adjust it as demand changes, including through difficult periods.</p></article>
        <article class="kst-card"><div class="kst-ico"><i class="fa-solid fa-piggy-bank" aria-hidden="true"></i></div><h3>Strategic cost savings</h3><p>Reduce the fixed overhead of permanent employment when part of your workforce is on contract. Statutory benefits apply wherever regulations require them.</p></article>
        <article class="kst-card"><div class="kst-ico"><i class="fa-solid fa-bullseye" aria-hidden="true"></i></div><h3>Skills on demand</h3><p>Bring in specialist expertise for exactly as long as a project needs it.</p></article>
        <article class="kst-card"><div class="kst-ico"><i class="fa-solid fa-magnifying-glass-chart" aria-hidden="true"></i></div><h3>Lower hiring risk</h3><p>Contract-to-hire lets you judge performance on real work before committing to a permanent hire.</p></article>
        <article class="kst-card"><div class="kst-ico"><i class="fa-solid fa-earth-asia" aria-hidden="true"></i></div><h3>Offshore efficiency</h3><p>Offshore teams lower the cost of delivery without lowering the standard of expertise.</p></article>
        <article class="kst-card"><div class="kst-ico"><i class="fa-solid fa-puzzle-piece" aria-hidden="true"></i></div><h3>The right fit</h3><p>The right job, in the right place, with the right person: that is the match we work to make every time.</p></article>
      </div>
    </div>
  </section>

  {{-- ================= FAQ ================= --}}
  <section class="kst-tint kst-defer" id="kst-faq">
    <div class="kst-wrap kst-center">
      <h2>Frequently Asked Questions</h2>
      <div class="kst-faq">
        <details>
          <summary>What is staffing augmentation?</summary>
          <p>Staffing augmentation means adding external professionals to your existing team to deliver a project or cover a skills gap. You direct the work, and the staffing partner sources and supplies the people.</p>
        </details>
        <details>
          <summary>What is the difference between contract staffing and contract-to-hire?</summary>
          <p>With contract staffing, a consultant works with you for the duration of a project. With contract-to-hire, the engagement starts as a contract and you can make the person a permanent employee once you have seen their performance.</p>
        </details>
        <details>
          <summary>Which roles can KAN Infocom staff?</summary>
          <p>We provide technical and non-technical employees, clinical and non-clinical staff, and operations and back-end staff, on both permanent and temporary terms.</p>
        </details>
        <details>
          <summary>Do you offer offshore teams?</summary>
          <p>Yes. Offshore staffing augmentation is one of our engagement models, and it helps reduce cost while keeping quality expertise on your projects.</p>
        </details>
        <details>
          <summary>How do we get started?</summary>
          <p><a href="{{ route('contact') }}">Contact us</a> with the role, skills and timeline you have in mind. We will recommend a staffing model and begin shortlisting.</p>
        </details>
      </div>
    </div>
  </section>

  {{-- ================= CLOSING CTA ================= --}}
  <section class="kst-cta kst-defer">
    <div class="kst-wrap">
      <h2>Let's build your team</h2>
      <p>Whether you are hiring or looking for your next role, we would like to hear from you.</p>
      <div class="kst-split">
        <div><h3>For employers</h3><p>Tell us what you need and we will recommend the right staffing model.</p><a href="{{ route('contact') }}" class="kst-btn">Hire Talent</a></div>
        <div><h3>For job seekers</h3><p>See our current openings and apply for a role that suits your skills.</p><a href="{{ url('/career') }}" class="kst-btn kst-btn--ghost">View Careers</a></div>
      </div>
    </div>
  </section>
</div>

{{-- FAQ structured data for search engines. A doubled at-sign is Blade's escape and prints a single one. --}}
<script type="application/ld+json">
{"@@context":"https://schema.org","@@type":"FAQPage","mainEntity":[
{"@@type":"Question","name":"What is staffing augmentation?","acceptedAnswer":{"@@type":"Answer","text":"Staffing augmentation means adding external professionals to your existing team to deliver a project or cover a skills gap. You direct the work, and the staffing partner sources and supplies the people."}},
{"@@type":"Question","name":"What is the difference between contract staffing and contract-to-hire?","acceptedAnswer":{"@@type":"Answer","text":"With contract staffing, a consultant works with you for the duration of a project. With contract-to-hire, the engagement starts as a contract and you can make the person a permanent employee once you have seen their performance."}},
{"@@type":"Question","name":"Which roles can KAN Infocom staff?","acceptedAnswer":{"@@type":"Answer","text":"KAN Infocom provides technical and non-technical employees, clinical and non-clinical staff, and operations and back-end staff, on both permanent and temporary terms."}},
{"@@type":"Question","name":"Do you offer offshore teams?","acceptedAnswer":{"@@type":"Answer","text":"Yes. Offshore staffing augmentation is one of KAN Infocom's engagement models, and it helps reduce cost while keeping quality expertise on your projects."}},
{"@@type":"Question","name":"How do we get started?","acceptedAnswer":{"@@type":"Answer","text":"Contact KAN Infocom with the role, skills and timeline you have in mind. The team will recommend a staffing model and begin shortlisting."}}
]}
</script>

@endsection
