@extends('layouts.app')
@section('title', 'Industry Solutions and Case Studies | KAN Infocom')
@section('meta_description', 'Case studies from KAN Infocom across banking, finance and manufacturing: Talend data automation, unified data lake and BI platforms, and SAP BW with SAP Analytics Cloud.')
@section('content')
@include('includes.header')

@verbatim
<style>
.ki{--navy:#191946;--deep:#0b0b26;--navy-mid:#2a2a6a;--red:#ED1C24;--red-deep:#c5121a;--red-soft:#ff8a8e;--violet:#7c6cff;--ink:#14172b;--mute:#5a6178;--line:#e1e4ee;--soft:#f4f5fa;
  margin:0 calc(var(--bs-gutter-x,1.5rem) * -.5);font-family:Poppins,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--ink);font-size:1rem;line-height:1.65;background:#fff;-webkit-font-smoothing:antialiased}
.ki *,.ki *::before,.ki *::after{box-sizing:border-box}
.ki-wrap{max-width:1240px;margin:0 auto;padding:0 24px}
.ki-sec{padding:clamp(44px,5vw,72px) 0;scroll-margin-top:96px}
.ki-sec--soft{background:var(--soft)}
:where(.ki) :is(h1,h2,h3){font-family:inherit;margin:0}
.ki h2{font-size:clamp(1.8rem,3.4vw,2.8rem);font-weight:600;line-height:1.1;letter-spacing:-.03em;color:var(--navy);text-wrap:balance}
.ki h3{font-size:1.15rem;font-weight:600;line-height:1.3;letter-spacing:-.015em;color:var(--navy)}
:where(.ki) p{margin:0}
:where(.ki) :is(ul,ol){margin:0;padding:0;list-style:none}
.ki img{max-width:100%;display:block}
.ki a{text-decoration:none}
.ki-chip{display:inline-flex;align-items:center;gap:9px;font-size:.82rem;font-weight:600;color:var(--navy);padding:7px 14px 7px 12px;border-radius:99px;background:#fff;border:1px solid var(--line);margin-bottom:18px}
.ki-chip::before{content:"";width:8px;height:8px;border-radius:50%;background:var(--red);box-shadow:0 0 0 4px rgb(237 28 36 / .16)}
.ki-lead{font-size:1.08rem;color:var(--mute);max-width:58ch;margin-top:16px}
.ki-head{display:grid;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr);gap:clamp(20px,5vw,72px);align-items:end;margin-bottom:clamp(24px,3vw,40px)}
.ki-head .ki-lead{margin-top:0}
.ki-btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:52px;padding:0 26px;white-space:nowrap;border-radius:12px;font-weight:600;font-size:.98rem;border:1.5px solid var(--red);background:var(--red);color:#fff;cursor:pointer;font-family:inherit;transition:background .2s,border-color .2s,color .2s,transform .2s,box-shadow .2s}
.ki-btn:hover{background:var(--red-deep);border-color:var(--red-deep);color:#fff;transform:translateY(-2px);box-shadow:0 14px 28px -12px rgb(237 28 36 / .65)}
.ki-btn--line{background:rgb(255 255 255 / .06);border-color:rgb(255 255 255 / .35);color:#fff}
.ki-btn--line:hover{background:#fff;border-color:#fff;color:var(--navy);box-shadow:none}
.ki-btn--ghost{background:#fff;border-color:var(--line);color:var(--navy)}
.ki-btn--ghost:hover{background:#fff;border-color:var(--navy);color:var(--navy);box-shadow:none}
.ki-btn i{font-size:.8rem;transition:transform .2s}
.ki-btn:hover i{transform:translateX(3px)}
.ki a:focus-visible,.ki button:focus-visible{outline:3px solid var(--red-soft);outline-offset:3px;border-radius:12px}

/* ---------- Hero ---------- */
.ki-hero{position:relative;overflow:hidden;color:#fff;padding:clamp(124px,10.5vw,152px) 0 clamp(44px,5vw,68px);
  background:radial-gradient(900px 520px at 88% -8%,rgb(237 28 36 / .26),transparent 62%),radial-gradient(700px 520px at -6% 108%,rgb(124 108 255 / .28),transparent 60%),linear-gradient(180deg,var(--deep),var(--navy) 75%)}
.ki-hero::before{content:"";position:absolute;inset:0;background-image:linear-gradient(rgb(255 255 255 / .045) 1px,transparent 1px),linear-gradient(90deg,rgb(255 255 255 / .045) 1px,transparent 1px);background-size:56px 56px;-webkit-mask-image:linear-gradient(180deg,#000,transparent 92%);mask-image:linear-gradient(180deg,#000,transparent 92%);pointer-events:none}
.ki-hero-grid{position:relative;display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,.9fr);gap:clamp(28px,5vw,72px);align-items:center}
.ki-kicker{display:flex;align-items:center;gap:12px;font-size:.95rem;font-weight:600;color:var(--red-soft);margin-bottom:18px}
.ki-kicker::before{content:"";width:28px;height:2px;background:var(--red)}
.ki-hero h1{font-size:clamp(2.3rem,4.6vw,3.7rem);font-weight:600;line-height:1.06;letter-spacing:-.035em;color:#fff;text-wrap:balance}
.ki-hero-copy>p:not(.ki-kicker){font-size:1.14rem;color:rgb(255 255 255 / .8);max-width:52ch;margin-top:20px}
.ki-hero-cta{display:flex;flex-wrap:wrap;gap:12px;margin-top:30px}
.ki-sectors{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.ki-sectors li{display:flex;align-items:center;gap:14px;padding:16px 18px;border-radius:16px;border:1px solid rgb(255 255 255 / .14);background:rgb(255 255 255 / .06);backdrop-filter:blur(6px);font-weight:600;font-size:1rem;color:#fff}
.ki-sectors li:first-child{grid-column:span 2}
.ki-sectors i{flex:0 0 42px;height:42px;border-radius:12px;display:grid;place-items:center;background:rgb(255 255 255 / .1);color:var(--red-soft);font-size:1rem}
.ki-sectors small{display:block;font-weight:400;font-size:.84rem;color:rgb(255 255 255 / .65);line-height:1.35}

/* ---------- Filters ---------- */
.ki-toolbar{display:flex;flex-wrap:wrap;align-items:center;gap:14px 34px;padding:16px 20px;border:1px solid var(--line);border-radius:18px;background:#fff;box-shadow:0 20px 40px -34px rgb(25 25 70 / .6);margin-bottom:26px}
.ki-filter{display:flex;flex-wrap:wrap;align-items:center;gap:8px;border:0;padding:0;margin:0;min-width:0}
.ki-filter legend{float:left;width:auto;font-size:.88rem;font-weight:600;color:var(--navy);margin:0 6px 0 0;padding:0;line-height:38px}
.ki-filter label{position:relative;cursor:pointer}
.ki-filter input{position:absolute;opacity:0;width:1px;height:1px}
.ki-filter span{display:inline-flex;align-items:center;min-height:38px;padding:0 16px;border-radius:99px;border:1px solid var(--line);background:#fff;font-size:.9rem;font-weight:500;color:var(--mute);transition:background .2s,color .2s,border-color .2s}
.ki-filter label:hover span{border-color:#b9bfd6;color:var(--navy)}
.ki-filter input:checked+span{background:var(--navy);border-color:var(--navy);color:#fff}
.ki-filter input:focus-visible+span{outline:3px solid var(--red-soft);outline-offset:2px}
.ki-count{margin-left:auto;font-size:.9rem;color:var(--mute)}
.ki-count b{color:var(--navy);font-weight:600}

/* ---------- Case cards ---------- */
.ki-cases{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.ki-case{display:flex;flex-direction:column;border:1px solid var(--line);border-radius:22px;overflow:hidden;background:#fff;color:var(--mute);transition:border-color .25s,transform .25s,box-shadow .25s}
.ki-case[hidden]{display:none}
.ki-case-media{position:relative;aspect-ratio:16/10;overflow:hidden;background:var(--soft)}
.ki-case-media img{width:100%;height:100%;object-fit:cover;transition:transform .6s cubic-bezier(.2,.7,.2,1)}
.ki-case-media::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,transparent 45%,rgb(11 11 38 / .55))}
.ki-tags{position:absolute;left:16px;bottom:14px;z-index:1;display:flex;gap:8px}
.ki-tags span{font-size:.78rem;font-weight:600;padding:5px 12px;border-radius:99px;background:#fff;color:var(--navy)}
.ki-tags span:first-child{background:var(--red);color:#fff}
.ki-case-body{display:flex;flex-direction:column;flex:1;padding:22px 24px 24px}
.ki .ki-case h3{font-size:1.2rem;line-height:1.3}
.ki-case p{font-size:.95rem;margin-top:10px}
.ki-case ul{margin-top:14px;display:grid;gap:7px}
.ki-case li{position:relative;padding-left:24px;font-size:.9rem;color:var(--ink)}
.ki-case li::before{content:"\f00c";font-family:"Font Awesome 6 Free";font-weight:900;font-size:.62rem;position:absolute;left:0;top:4px;width:16px;height:16px;border-radius:50%;display:grid;place-items:center;background:rgb(237 28 36 / .12);color:var(--red-deep)}
.ki-go{margin-top:auto;padding-top:20px;font-size:.92rem;font-weight:600;color:var(--red-deep);display:inline-flex;align-items:center;gap:8px}
.ki-go i{font-size:.72rem;transition:transform .2s}
.ki-case:hover{border-color:#c9cee0;transform:translateY(-5px);box-shadow:0 30px 54px -34px rgb(25 25 70 / .6);color:var(--mute)}
.ki-case:hover img{transform:scale(1.05)}
.ki-case:hover .ki-go i{transform:translateX(5px)}
.ki-empty{grid-column:1 / -1;text-align:center;padding:44px 20px;border:1px dashed #c3c8dc;border-radius:22px;background:var(--soft)}
.ki-empty[hidden]{display:none}
.ki-empty p{color:var(--mute);margin:6px 0 18px}

/* ---------- Industries ---------- */
.ki-inds{display:grid;grid-template-columns:repeat(5,1fr);gap:14px}
.ki-inds li{padding:24px 22px;border-radius:20px;background:#fff;border:1px solid var(--line);transition:border-color .2s,transform .2s,box-shadow .2s}
.ki-inds li:hover{border-color:#c9cee0;transform:translateY(-4px);box-shadow:0 24px 44px -32px rgb(25 25 70 / .6)}
.ki-inds i{width:46px;height:46px;border-radius:13px;display:grid;place-items:center;background:#fdecee;color:var(--red);font-size:1.05rem;margin-bottom:16px}
.ki-inds b{display:block;font-weight:600;font-size:1.08rem;color:var(--navy);letter-spacing:-.01em;margin-bottom:6px}
.ki-inds span{display:block;font-size:.9rem;color:var(--mute);line-height:1.55}

/* ---------- Approach ---------- */
.ki-steps{display:grid;grid-template-columns:repeat(3,1fr);gap:0;counter-reset:st;border:1px solid var(--line);border-radius:22px;overflow:hidden}
.ki-steps li{counter-increment:st;padding:30px 30px 28px;border-left:1px solid var(--line);background:#fff}
.ki-steps li:first-child{border-left:0}
.ki-steps li::before{content:"0" counter(st);display:block;font-size:2.4rem;font-weight:600;letter-spacing:-.04em;line-height:1;color:transparent;-webkit-text-stroke:1.5px var(--red);margin-bottom:18px}
.ki-steps b{display:block;font-size:1.2rem;font-weight:600;color:var(--navy);letter-spacing:-.015em;margin-bottom:6px}
.ki-steps span{display:block;font-size:.95rem;color:var(--mute)}

/* ---------- CTA ---------- */
.ki-ctasec{padding:clamp(36px,4.6vw,64px) 0;background:#fff}
.ki-cta{position:relative;overflow:hidden;border-radius:32px;color:#fff;padding:clamp(34px,5vw,68px);display:grid;grid-template-columns:minmax(0,1.3fr) auto;gap:26px 56px;align-items:center;
  background:radial-gradient(640px 420px at 100% 0,rgb(237 28 36 / .55),transparent 62%),radial-gradient(560px 420px at 0 100%,rgb(124 108 255 / .45),transparent 62%),linear-gradient(150deg,var(--deep),var(--navy))}
.ki .ki-cta h2{color:#fff;font-size:clamp(1.9rem,3.8vw,3.1rem)}
.ki-cta p{color:rgb(255 255 255 / .8);font-size:1.08rem;max-width:52ch;margin-top:14px}
.ki-cta-actions{display:flex;flex-direction:column;gap:12px;min-width:230px}

@media (max-width:1099px){
  .ki-inds{grid-template-columns:repeat(3,1fr)}
  .ki-cases{grid-template-columns:repeat(2,1fr)}
}
@media (max-width:991px){
  .ki-hero-grid,.ki-head,.ki-cta{grid-template-columns:minmax(0,1fr)}
  .ki-head{align-items:start;gap:14px}
  .ki-steps{grid-template-columns:minmax(0,1fr)}
  .ki-steps li{border-left:0;border-top:1px solid var(--line)}
  .ki-steps li:first-child{border-top:0}
  .ki-cta-actions{flex-direction:row;flex-wrap:wrap}
  .ki-count{margin-left:0;flex-basis:100%}
}
@media (max-width:640px){
  .ki-wrap{padding:0 18px}
  .ki-hero{padding-top:116px}
  .ki-cases,.ki-inds{grid-template-columns:minmax(0,1fr)}
  .ki-btn{width:100%}
  .ki-toolbar{padding:14px}
  .ki-filter legend{float:none;width:100%;line-height:1.4;margin-bottom:2px}
  .ki-cta{border-radius:24px}
}
@media (prefers-reduced-motion:reduce){
  .ki *,.ki *::before,.ki *::after{transition:none!important}
  html{scroll-behavior:auto}
}
</style>
@endverbatim

<div class="ki" id="ki-page">

  <!-- ================= HERO ================= -->
  <section class="ki-hero" aria-labelledby="ki-hero-title">
    <div class="ki-wrap ki-hero-grid">
      <div class="ki-hero-copy">
        <p class="ki-kicker">Industry solutions</p>
        <h1 id="ki-hero-title">Our Industry Solutions</h1>
        <p>Discover insights, success stories and innovations driving the future of business.</p>
        <div class="ki-hero-cta">
          <a href="#ki-cases" class="ki-btn">Browse case studies <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <a href="{{ url('/contact') }}" class="ki-btn ki-btn--line">Request a demo</a>
        </div>
      </div>
      <ul class="ki-sectors" aria-label="Sectors we work in">
        <li><i class="fa-solid fa-building-columns" aria-hidden="true"></i><span>Banking and financial services<small>Reporting, risk and customer insight</small></span></li>
        <li><i class="fa-solid fa-umbrella" aria-hidden="true"></i><span>Insurance</span></li>
        <li><i class="fa-solid fa-flask" aria-hidden="true"></i><span>Pharma</span></li>
        <li><i class="fa-solid fa-industry" aria-hidden="true"></i><span>Manufacturing</span></li>
        <li><i class="fa-solid fa-truck-fast" aria-hidden="true"></i><span>Logistics</span></li>
      </ul>
    </div>
  </section>

  <!-- ================= CASE STUDIES ================= -->
  <section class="ki-sec ki-sec--soft" id="ki-cases">
    <div class="ki-wrap">
      <div class="ki-head">
        <div><p class="ki-chip">Success stories</p><h2>Case studies from real engagements</h2></div>
        <p class="ki-lead">Filter by domain or technology to find the work closest to your own challenge.</p>
      </div>
      <div class="ki-toolbar" id="ki-filters">
        <fieldset class="ki-filter"><legend>Domain</legend><label><input type="radio" name="domain" value="all" checked><span>All</span></label><label><input type="radio" name="domain" value="finance"><span>Finance</span></label><label><input type="radio" name="domain" value="banking"><span>Banking</span></label></fieldset>
        <fieldset class="ki-filter"><legend>Product / Technology</legend><label><input type="radio" name="technology" value="all" checked><span>All</span></label><label><input type="radio" name="technology" value="bi"><span>BI</span></label><label><input type="radio" name="technology" value="talend"><span>Talend</span></label><label><input type="radio" name="technology" value="application"><span>Application</span></label></fieldset>
        <p class="ki-count" aria-live="polite">Showing <b id="ki-shown">3</b> of 3</p>
      </div>
      <div class="ki-cases">
        <a href="{{ url('/industrysolution') }}" class="ki-case" data-domain="finance" data-technology="talend"><div class="ki-case-media"><img src="{{ asset('images/dsbuilds.jpg') }}" alt="Data integration workspace for the Talend automation case study" loading="lazy" decoding="async" width="640" height="400"><div class="ki-tags"><span>Talend</span><span>Finance</span></div></div><div class="ki-case-body"><h3>Talend Case Study: Automation of Data Preparation and Upload Process</h3><p>Manual, Excel-based data preparation replaced with Talend pipelines that load validated data into the Foresight and Netop applications through APIs.</p><ul><li>Fully automated flow from source systems</li><li>Standardised, validated data across countries</li><li>Planning moved from monthly to weekly or daily</li></ul><span class="ki-go">Read the case study <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span></div></a><a href="{{ url('/industrysolutiondatalake') }}" class="ki-case" data-domain="banking" data-technology="bi"><div class="ki-case-media"><img src="{{ asset('images/delivieringexcellentcustomer.jpg') }}" alt="Analytics team reviewing dashboards for the unified data lake case study" loading="lazy" decoding="async" width="640" height="400"><div class="ki-tags"><span>BI</span><span>Banking</span></div></div><div class="ki-case-body"><h3>Architecting a Unified Data Lake &amp; BI Platform for Real-Time Decisions</h3><p>Sales, finance, payroll, HR and service-desk data from separate applications brought into one architecture that feeds live leadership dashboards.</p><ul><li>Master data management across applications</li><li>ETL on Azure using Synapse</li><li>Standardised CXO dashboards with live reporting</li></ul><span class="ki-go">Read the case study <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span></div></a><a href="{{ url('/industrysolutionsapbw') }}" class="ki-case" data-domain="banking" data-technology="application"><div class="ki-case-media"><img src="{{ asset('images/beautiful-cryptocurrwncy-concept.jpg') }}" alt="Financial analytics visual for the SAP BW and SAP Analytics Cloud case study" loading="lazy" decoding="async" width="640" height="400"><div class="ki-tags"><span>Application</span><span>Banking</span></div></div><div class="ki-case-body"><h3>Powering Real-Time Insights by Integrating SAP BW with SAP Analytics Cloud</h3><p>SAP BW/4HANA integrated with SAP Analytics Cloud to standardise reporting across entities and business functions.</p><ul><li>Centralised architecture across entities</li><li>Data validated and tested end to end</li><li>Dashboards built around user requirements</li></ul><span class="ki-go">Read the case study <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span></div></a>
        <div class="ki-empty" id="ki-empty" hidden>
          <h3>No case study matches both filters yet</h3>
          <p>Try a different combination, or ask us about similar work.</p>
          <button type="button" class="ki-btn ki-btn--ghost" id="ki-reset">Show all case studies</button>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= INDUSTRIES ================= -->
  <section class="ki-sec" id="ki-industries">
    <div class="ki-wrap">
      <div class="ki-head">
        <div><p class="ki-chip">Where we work</p><h2>Solutions shaped by the questions each industry asks</h2></div>
        <p class="ki-lead">The technology is shared. What we build on top of it follows the decisions each business has to make.</p>
      </div>
      <ul class="ki-inds"><li><i class="fa-solid fa-building-columns" aria-hidden="true"></i><b>Banking</b><span>Customer 360, risk and regulatory reporting on data that reconciles.</span></li><li><i class="fa-solid fa-umbrella" aria-hidden="true"></i><b>Insurance</b><span>Claims, persistency and distribution analytics from policy systems.</span></li><li><i class="fa-solid fa-flask" aria-hidden="true"></i><b>Pharma</b><span>Supply, quality and commercial data brought together with traceability.</span></li><li><i class="fa-solid fa-industry" aria-hidden="true"></i><b>Manufacturing</b><span>Plant, inventory and SAP data combined for planning and reporting.</span></li><li><i class="fa-solid fa-truck-fast" aria-hidden="true"></i><b>Logistics</b><span>Shipment visibility and exception alerts across partners.</span></li></ul>
    </div>
  </section>

  <!-- ================= APPROACH ================= -->
  <section class="ki-sec ki-sec--soft" id="ki-approach">
    <div class="ki-wrap">
      <div class="ki-head">
        <div><p class="ki-chip">How every engagement runs</p><h2>From challenge to measurable outcome</h2></div>
        <p class="ki-lead">Each case study follows the same three steps, so you can see what was hard, what we built and what changed.</p>
      </div>
      <ol class="ki-steps">
        <li><b>Challenges</b><span>We document the manual effort, data quality issues and limits that hold the business back.</span></li>
        <li><b>Solutions</b><span>We design the architecture, connect the source systems and automate the flow of data.</span></li>
        <li><b>Outcomes</b><span>We measure what changed: less manual work, better data quality and faster decisions.</span></li>
      </ol>
    </div>
  </section>

  <!-- ================= CTA ================= -->
  <section class="ki-ctasec">
    <div class="ki-wrap">
      <div class="ki-cta">
        <div><h2>Have a similar challenge?</h2><p>Tell us about your systems and what you need from your data. We will share relevant work and a practical first step.</p></div>
        <div class="ki-cta-actions">
          <a href="{{ url('/contact') }}" class="ki-btn">Request a demo <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <a href="{{ url('/enterprise-data-ai-transformation') }}" class="ki-btn ki-btn--line">Data &amp; AI transformation</a>
        </div>
      </div>
    </div>
  </section>
</div>

@verbatim
<script type="application/ld+json">
{
 "@context": "https://schema.org",
 "@graph": [
  {
   "@type": "CollectionPage",
   "name": "Industry Solutions and Case Studies",
   "description": "Case studies from KAN Infocom across banking, finance and manufacturing: Talend data automation, unified data lake and BI platforms, and SAP BW with SAP Analytics Cloud.",
   "url": "https://kaninfos.com/industrysolutionmain",
   "isPartOf": {
    "@type": "WebSite",
    "name": "KAN Infocom",
    "url": "https://kaninfos.com"
   }
  },
  {
   "@type": "ItemList",
   "itemListElement": [
    {
     "@type": "ListItem",
     "position": 1,
     "name": "Talend Case Study: Automation of Data Preparation and Upload Process",
     "url": "https://kaninfos.com/industrysolution"
    },
    {
     "@type": "ListItem",
     "position": 2,
     "name": "Architecting a Unified Data Lake & BI Platform for Real-Time Decisions",
     "url": "https://kaninfos.com/industrysolutiondatalake"
    },
    {
     "@type": "ListItem",
     "position": 3,
     "name": "Powering Real-Time Insights by Integrating SAP BW with SAP Analytics Cloud",
     "url": "https://kaninfos.com/industrysolutionsapbw"
    }
   ]
  },
  {
   "@type": "BreadcrumbList",
   "itemListElement": [
    {
     "@type": "ListItem",
     "position": 1,
     "name": "Home",
     "item": "https://kaninfos.com"
    },
    {
     "@type": "ListItem",
     "position": 2,
     "name": "Industry Solutions",
     "item": "https://kaninfos.com/industrysolutionmain"
    }
   ]
  }
 ]
}
</script>

<script>
(function () {
  var root = document.getElementById('ki-page');
  if (!root) return;
  var radios = Array.prototype.slice.call(root.querySelectorAll('#ki-filters input[type="radio"]'));
  var cards = Array.prototype.slice.call(root.querySelectorAll('.ki-case'));
  var shown = document.getElementById('ki-shown');
  var empty = document.getElementById('ki-empty');
  function value(name) {
    var el = root.querySelector('#ki-filters input[name="' + name + '"]:checked');
    return el ? el.value : 'all';
  }
  function apply() {
    var d = value('domain'), t = value('technology'), n = 0;
    cards.forEach(function (card) {
      var ok = (d === 'all' || d === card.getAttribute('data-domain')) &&
               (t === 'all' || t === card.getAttribute('data-technology'));
      card.hidden = !ok;
      if (ok) n++;
    });
    shown.textContent = n;
    empty.hidden = n !== 0;
  }
  radios.forEach(function (r) { r.addEventListener('change', apply); });
  document.getElementById('ki-reset').addEventListener('click', function () {
    radios.forEach(function (r) { r.checked = r.value === 'all'; });
    apply();
  });
  apply();
})();
</script>
@endverbatim
@endsection
