@extends('layouts.app')

@section('title', 'Qlik Agentic Analytics, Dashboards & Predictive AI | KAN Infocom')

@section('content')

@include('includes.header')

{{-- =====================================================================
     Data & Advanced Analytics (Qlik) page.
     Classes are prefixed "qda-" so nothing clashes with css/style.css.
     Uses only what the layout already loads: Bootstrap 5.3, Font Awesome 6.5.
     New images required in public/images:
       datavisualization-hero.webp, qlik-interactive-dashboard.webp
     ===================================================================== --}}

<style>
.qda{--q-green:#009845;--q-green-d:#00783a;--q-mint:#3ddc97;--q-navy:#191946;--q-ink:#1f2433;--q-mute:#525a6b;--q-line:#e3e8ef;--q-soft:#f3f8f5;
  margin:0 calc(var(--bs-gutter-x,1.5rem) * -.5);font-family:Poppins,Montserrat,system-ui,sans-serif;color:var(--q-ink);line-height:1.7}
.qda *{box-sizing:border-box}
.qda section{padding:clamp(48px,6vw,80px) 20px;scroll-margin-top:140px}
.qda-wrap{max-width:1160px;margin:0 auto}
.qda h2{font-size:clamp(1.6rem,3vw,2.4rem);font-weight:600;color:var(--q-navy);line-height:1.25;margin:0 0 14px}
.qda h2::after{content:"";display:block;width:70px;height:3px;border-radius:3px;background:var(--q-green);margin-top:14px}
.qda .qda-center{text-align:center}
.qda .qda-center h2::after{margin-left:auto;margin-right:auto}
.qda h3{font-size:1.12rem;font-weight:600;color:var(--q-navy);margin:0 0 8px}
.qda p{margin:0 0 14px}
.qda-lead{font-size:1.06rem;color:var(--q-mute);max-width:760px}
.qda-center .qda-lead{margin-left:auto;margin-right:auto}
.qda-eyebrow{display:inline-block;font-size:.78rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--q-green-d);margin-bottom:10px}

/* Buttons (pill shape, same as the site's .hero-btn) */
.qda-btn{display:inline-block;padding:14px 34px;border-radius:50px;font-weight:700;font-size:.98rem;text-decoration:none;border:2px solid var(--q-green);background:var(--q-green);color:#fff;transition:transform .25s,background .25s,color .25s}
.qda-btn:hover{background:var(--q-green-d);border-color:var(--q-green-d);color:#fff;transform:translateY(-3px)}
.qda-btn--ghost{background:transparent;border-color:#fff;color:#fff}
.qda-btn--ghost:hover{background:#fff;border-color:#fff;color:var(--q-navy)}
.qda-btn:focus-visible,.qda-chips a:focus-visible,.qda summary:focus-visible{outline:3px solid var(--q-mint);outline-offset:3px}

/* Hero */
.qda .qda-hero{position:relative;padding:150px 20px 90px;color:#fff;text-align:center;overflow:hidden;
  background:linear-gradient(120deg,rgb(25 25 70 / .94) 0%,rgb(25 25 70 / .82) 45%,rgb(0 120 58 / .78) 100%),url('{{ asset('images/datavisualization-hero.webp') }}') center/cover no-repeat}
.qda-hero .qda-eyebrow{color:var(--q-mint)}
.qda-hero h1{font-size:clamp(2rem,4.6vw,3.3rem);font-weight:700;line-height:1.18;max-width:900px;margin:0 auto 20px;color:#fff}
.qda-hero h1 span{color:var(--q-mint)}
.qda-hero p{max-width:720px;margin:0 auto 30px;font-size:1.08rem;color:rgb(255 255 255 / .88)}
.qda-cta-row{display:flex;gap:14px;justify-content:center;flex-wrap:wrap}

/* Stat strip */
.qda .qda-stats{padding:0 20px;margin-top:-46px;position:relative;z-index:2}
.qda-stats ul{list-style:none;margin:0 auto;padding:0;max-width:1160px;display:grid;grid-template-columns:repeat(4,1fr);background:#fff;border-radius:16px;box-shadow:0 18px 45px -18px rgb(25 25 70 / .35);overflow:hidden}
.qda-stats li{padding:24px 22px;text-align:center;border-left:1px solid var(--q-line)}
.qda-stats li:first-child{border-left:0}
.qda-stats b{display:block;font-size:1.9rem;line-height:1.1;color:var(--q-green-d);font-weight:700}
.qda-stats span{display:block;font-size:.88rem;line-height:1.45;color:var(--q-mute);margin-top:6px}

/* Capability chips */
.qda .qda-chips{padding:34px 20px 0}
.qda-chips ul{list-style:none;margin:0 auto;padding:0;max-width:1160px;display:flex;flex-wrap:wrap;gap:10px;justify-content:center}
.qda-chips a{display:inline-flex;align-items:center;gap:8px;padding:9px 18px;border:1px solid var(--q-line);border-radius:50px;background:#fff;color:var(--q-navy);font-weight:600;font-size:.9rem;text-decoration:none;transition:.2s}
.qda-chips a i{color:var(--q-green)}
.qda-chips a:hover{border-color:var(--q-green);background:var(--q-soft);color:var(--q-green-d)}

/* Card grid */
.qda-grid{display:grid;gap:22px;grid-template-columns:repeat(3,1fr);margin-top:34px}
.qda-grid--4{grid-template-columns:repeat(4,1fr)}
.qda-card{background:#fff;border:1px solid var(--q-line);border-radius:16px;padding:26px 24px;text-align:left;transition:transform .25s,box-shadow .25s,border-color .25s}
.qda-card:hover{transform:translateY(-6px);border-color:var(--q-green);box-shadow:0 18px 36px -18px rgb(0 152 69 / .45)}
.qda-card p{font-size:.95rem;color:var(--q-mute);margin:0}
.qda-ico{width:48px;height:48px;border-radius:12px;display:grid;place-items:center;background:var(--q-soft);color:var(--q-green-d);font-size:1.2rem;margin-bottom:16px}

/* Dark band */
.qda .qda-dark{background:var(--q-navy);color:#fff}
.qda-dark h2{color:#fff}
.qda-dark .qda-lead{color:rgb(255 255 255 / .8)}
.qda-dark .qda-eyebrow{color:var(--q-mint)}
.qda-dark .qda-card{background:rgb(255 255 255 / .05);border-color:rgb(255 255 255 / .14)}
.qda-dark .qda-card h3{color:#fff}
.qda-dark .qda-card p{color:rgb(255 255 255 / .78)}
.qda-dark .qda-ico{background:rgb(61 220 151 / .14);color:var(--q-mint)}
.qda .qda-note{font-size:.82rem;color:rgb(255 255 255 / .62);margin-top:26px}

/* Product rows */
.qda .qda-tint{background:var(--q-soft)}
.qda-row{display:grid;grid-template-columns:1fr 1fr;gap:clamp(28px,5vw,64px);align-items:center}
.qda-row--flip .qda-row-media{order:-1}
.qda-list{list-style:none;padding:0;margin:18px 0 0}
.qda-list li{position:relative;padding-left:30px;margin-bottom:11px}
.qda-list li::before{content:"\f00c";font-family:"Font Awesome 6 Free";font-weight:900;position:absolute;left:0;top:1px;color:var(--q-green);font-size:.9rem}
.qda-list b{color:var(--q-navy);font-weight:600}
.qda-panel{background:#fff;border:1px solid var(--q-line);border-radius:18px;padding:26px;box-shadow:0 22px 48px -26px rgb(25 25 70 / .35)}
.qda-panel h3{font-size:.8rem;letter-spacing:.12em;text-transform:uppercase;color:var(--q-green-d);margin-bottom:16px}
.qda-row-media img{width:100%;height:auto;border-radius:18px;display:block;box-shadow:0 22px 48px -26px rgb(25 25 70 / .45)}

/* Mini tiles inside panels */
.qda-tiles{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.qda-tile{border:1px solid var(--q-line);border-radius:12px;padding:14px 16px;background:#fff}
.qda-tile b{display:block;color:var(--q-navy);font-size:.95rem;font-weight:600}
.qda-tile span{font-size:.84rem;color:var(--q-mute);line-height:1.45;display:block}
.qda-tile i{color:var(--q-green);margin-right:6px}

/* Numbered steps */
.qda-steps{list-style:none;margin:0;padding:0;counter-reset:qda;display:grid;grid-template-columns:1fr 1fr;gap:12px}
.qda-steps li{counter-increment:qda;display:flex;align-items:center;gap:12px;border:1px solid var(--q-line);border-radius:12px;padding:12px 14px;font-weight:600;color:var(--q-navy);font-size:.93rem}
.qda-steps li::before{content:counter(qda);flex:0 0 30px;height:30px;border-radius:50%;display:grid;place-items:center;background:var(--q-green);color:#fff;font-size:.85rem}

/* Chat mock-up */
.qda-chat{display:flex;flex-direction:column;gap:12px}
.qda-bubble{border-radius:14px;padding:12px 16px;font-size:.93rem;max-width:88%;line-height:1.5}
.qda-bubble--q{align-self:flex-end;background:var(--q-navy);color:#fff;border-bottom-right-radius:4px}
.qda-bubble--a{background:var(--q-soft);border:1px solid #cfe9db;border-bottom-left-radius:4px}
.qda-bubble small{display:block;margin-top:6px;color:var(--q-green-d);font-weight:600}

/* Flow */
.qda-flow{list-style:none;margin:36px 0 0;padding:0;display:grid;grid-template-columns:repeat(5,1fr);gap:14px;counter-reset:qf}
.qda-flow li{counter-increment:qf;position:relative;background:#fff;border:1px solid var(--q-line);border-top:4px solid var(--q-green);border-radius:14px;padding:22px 18px;text-align:left}
.qda-flow li::before{content:"0" counter(qf);display:block;font-weight:700;color:var(--q-green-d);font-size:.85rem;letter-spacing:.1em;margin-bottom:6px}
.qda-flow b{display:block;color:var(--q-navy);font-size:1.05rem}
.qda-flow em{display:block;font-style:normal;font-size:.8rem;font-weight:600;color:var(--q-green-d);margin:2px 0 8px}
.qda-flow span{font-size:.88rem;color:var(--q-mute);line-height:1.5;display:block}

/* FAQ */
.qda-faq{max-width:860px;margin:30px auto 0;text-align:left}
.qda-faq details{border:1px solid var(--q-line);border-radius:12px;background:#fff;margin-bottom:12px;overflow:hidden}
.qda-faq details[open]{border-color:var(--q-green)}
.qda-faq summary{cursor:pointer;list-style:none;padding:18px 52px 18px 20px;font-weight:600;color:var(--q-navy);position:relative}
.qda-faq summary::-webkit-details-marker{display:none}
.qda-faq summary::after{content:"+";position:absolute;right:20px;top:50%;transform:translateY(-50%);font-size:1.5rem;font-weight:400;color:var(--q-green-d);transition:transform .2s}
.qda-faq details[open] summary::after{transform:translateY(-50%) rotate(45deg)}
.qda-faq details p{padding:0 20px 18px;margin:0;color:var(--q-mute)}

/* Closing CTA */
.qda .qda-cta{background:linear-gradient(120deg,var(--q-navy) 0%,#0d4a3a 60%,var(--q-green-d) 100%);color:#fff;text-align:center}
.qda-cta h2{color:#fff}
.qda-cta h2::after{background:var(--q-mint);margin-left:auto;margin-right:auto}
.qda-cta p{max-width:680px;margin:0 auto 26px;color:rgb(255 255 255 / .86)}
.qda .qda-legal{font-size:.78rem;color:var(--q-mute);text-align:center;padding:18px 20px;margin:0}

/* Below-the-fold sections render lazily */
.qda .qda-defer{content-visibility:auto;contain-intrinsic-size:auto 700px}

@media (max-width:991px){
  .qda-grid,.qda-grid--4{grid-template-columns:repeat(2,1fr)}
  .qda-row{grid-template-columns:1fr}
  .qda-row--flip .qda-row-media{order:0}
  .qda-flow{grid-template-columns:repeat(2,1fr)}
  .qda-stats ul{grid-template-columns:repeat(2,1fr)}
  .qda-stats li:nth-child(3){border-left:0}
  .qda-stats li:nth-child(n+3){border-top:1px solid var(--q-line)}
}
@media (max-width:575px){
  .qda .qda-hero{padding:120px 16px 80px}
  .qda-grid,.qda-grid--4,.qda-flow,.qda-tiles,.qda-steps{grid-template-columns:1fr}
  .qda-btn{width:100%;text-align:center}
  .qda-stats b{font-size:1.25rem}
  .qda-stats li{padding:18px 12px}
}
@media (prefers-reduced-motion:reduce){.qda *{transition:none!important}html{scroll-behavior:auto}}
</style>

<div class="qda">

  {{-- ================= HERO ================= --}}
  <section class="qda-hero" aria-labelledby="qda-hero-title">
    <div class="qda-wrap">
      <span class="qda-eyebrow">Qlik Cloud Analytics&reg; &nbsp;|&nbsp; Agentic AI &amp; Modern BI</span>
      <h1 id="qda-hero-title">From dashboards to decisions: <span>agentic analytics</span> on data you can trust</h1>
      <p>Ask questions in plain language, predict what happens next, spot what changed overnight and trigger the next action automatically. KAN Infocom brings the full Qlik analytics stack to your business as an authorised Qlik partner.</p>
      <div class="qda-cta-row">
        <a href="{{ route('contact') }}" class="qda-btn">Request a Free Demo</a>
        <a href="#qda-capabilities" class="qda-btn qda-btn--ghost">Explore Capabilities</a>
      </div>
    </div>
  </section>

  {{-- ================= STAT STRIP ================= --}}
  <section class="qda-stats" aria-label="Qlik at a glance">
    <ul>
      <li><b>16 years</b><span>Qlik named a Leader in the Gartner&reg; Magic Quadrant&trade; for Analytics &amp; BI, through 2026</span></li>
      <li><b>8 capabilities</b><span>AI, prediction, dashboards, embedding, reporting and automation on one platform</span></li>
      <li><b>No-code</b><span>Build dashboards, ML models and workflows without writing SQL or scripts</span></li>
      <li><b>Open</b><span>Works with AWS, Snowflake, Databricks, Azure and Google Cloud data</span></li>
    </ul>
  </section>

  {{-- ================= CAPABILITY CHIPS ================= --}}
  <nav class="qda-chips" id="qda-capabilities" aria-label="Capabilities on this page">
    <ul>
      <li><a href="#qda-agentic"><i class="fa-solid fa-brain" aria-hidden="true"></i>Agentic Analytics</a></li>
      <li><a href="#qda-answers"><i class="fa-solid fa-comments" aria-hidden="true"></i>Qlik Answers</a></li>
      <li><a href="#qda-predict"><i class="fa-solid fa-chart-line" aria-hidden="true"></i>Qlik Predict</a></li>
      <li><a href="#qda-discovery"><i class="fa-solid fa-magnifying-glass-chart" aria-hidden="true"></i>Discovery Agent</a></li>
      <li><a href="#qda-viz"><i class="fa-solid fa-chart-pie" aria-hidden="true"></i>Visualization &amp; Dashboards</a></li>
      <li><a href="#qda-embedded"><i class="fa-solid fa-code" aria-hidden="true"></i>Embedded Analytics</a></li>
      <li><a href="#qda-reporting"><i class="fa-solid fa-file-lines" aria-hidden="true"></i>Reporting Service</a></li>
      <li><a href="#qda-automate"><i class="fa-solid fa-gears" aria-hidden="true"></i>Qlik Automate</a></li>
    </ul>
  </nav>

  {{-- ================= 1. AGENTIC ANALYTICS ================= --}}
  <section class="qda-dark" id="qda-agentic" style="margin-top:48px">
    <div class="qda-wrap qda-center">
      <span class="qda-eyebrow">Agentic Analytics</span>
      <h2>An intelligence layer between your data and your AI</h2>
      <p class="qda-lead">The Qlik Analytics Engine sits between AI models and enterprise data. It does not replace your warehouse or your LLM. It gives them governed context, fast calculation and the relationships a plain query would miss.</p>
      <div class="qda-grid">
        <article class="qda-card"><div class="qda-ico"><i class="fa-solid fa-diagram-project" aria-hidden="true"></i></div><h3>Reasoning that goes deeper</h3><p>Go beyond a single answer with descriptive, diagnostic, comparative, predictive, prescriptive and simulation analysis in one flow.</p></article>
        <article class="qda-card"><div class="qda-ico"><i class="fa-solid fa-plug" aria-hidden="true"></i></div><h3>Bring any AI</h3><p>Run agents inside Qlik Answers, or connect Claude, ChatGPT or Microsoft Copilot through Qlik's MCP server.</p></article>
        <article class="qda-card"><div class="qda-ico"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></div><h3>Trusted data products</h3><p>Agents work on data prepared with change data capture, transformation, quality checks and lineage.</p></article>
        <article class="qda-card"><div class="qda-ico"><i class="fa-solid fa-coins" aria-hidden="true"></i></div><h3>Lower cost per question</h3><p>Follow-up questions are calculated in memory and incrementally, so each new question does not fire a fresh warehouse query.</p></article>
        <article class="qda-card"><div class="qda-ico"><i class="fa-solid fa-recycle" aria-hidden="true"></i></div><h3>Reuse what you built</h3><p>Existing QVDs, analytics apps, business logic and governance models carry straight over to agentic use.</p></article>
        <article class="qda-card"><div class="qda-ico"><i class="fa-solid fa-lock-open" aria-hidden="true"></i></div><h3>Open, no lock-in</h3><p>Read from AWS, Snowflake and Databricks and deliver insight to the AI tools your teams already use.</p></article>
      </div>
      <p class="qda-note">BCG research from 2025, cited by Qlik, found only 5% of organisations get AI value at scale. A governed analytics layer is how the rest close the gap.</p>
    </div>
  </section>

  {{-- ================= 2. QLIK ANSWERS ================= --}}
  <section id="qda-answers">
    <div class="qda-wrap qda-row">
      <div>
        <span class="qda-eyebrow">Qlik Answers&reg;</span>
        <h2>Ask in plain language. Get answers you can verify.</h2>
        <p class="qda-lead">Qlik Answers is an agentic AI assistant that combines your analytics data, unstructured documents and LLM knowledge, then shows how it reached each answer.</p>
        <ul class="qda-list">
          <li><b>All your data in one answer:</b> structured analytics and unstructured content such as policies, contracts and manuals.</li>
          <li><b>Complex questions, broken down:</b> agentic reasoning handles causality, optimisation and prediction, tuned with custom skills.</li>
          <li><b>Transparent by design:</b> analytical reasoning plus citations for every unstructured source.</li>
          <li><b>Quick to stand up:</b> build an assistant from apps and knowledge bases, then embed it in operational tools.</li>
        </ul>
      </div>
      <div class="qda-row-media">
        <div class="qda-panel" role="img" aria-label="Illustration of a question and a cited answer in Qlik Answers">
          <h3>How a conversation looks</h3>
          <div class="qda-chat">
            <div class="qda-bubble qda-bubble--q">Why did margin drop in the West region last month?</div>
            <div class="qda-bubble qda-bubble--a">Freight cost per order rose while average order value fell in two product lines. The discount policy changed on the 4th.<small><i class="fa-solid fa-link" aria-hidden="true"></i> Sources: Sales app &middot; Pricing policy PDF</small></div>
            <div class="qda-bubble qda-bubble--q">What happens if we roll that discount back?</div>
            <div class="qda-bubble qda-bubble--a">Here is a scenario comparison with projected margin for the next quarter.<small><i class="fa-solid fa-chart-line" aria-hidden="true"></i> Powered by Qlik Predict</small></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ================= 3. QLIK PREDICT ================= --}}
  <section class="qda-tint qda-defer" id="qda-predict">
    <div class="qda-wrap qda-row qda-row--flip">
      <div>
        <span class="qda-eyebrow">Qlik Predict&reg;</span>
        <h2>Predictive AI for every analyst, no code required</h2>
        <p class="qda-lead">Forecast churn, revenue and demand with guided machine learning that lives inside Qlik Cloud Analytics, right next to your dashboards.</p>
        <ul class="qda-list">
          <li><b>Three model families:</b> classification, regression and multivariate time series, with the approach chosen automatically from your data.</li>
          <li><b>Explainable results:</b> interactive SHAP visuals show which drivers move each prediction.</li>
          <li><b>Forecasts ready for business:</b> automatic seasonality detection and trend analysis.</li>
          <li><b>Governed and self-improving:</b> model lineage, documentation and audit trail built in; models adapt as new data arrives.</li>
        </ul>
      </div>
      <div class="qda-row-media">
        <div class="qda-panel">
          <h3>Six steps from data to action</h3>
          <ol class="qda-steps">
            <li>Connect data</li><li>Select target</li><li>Generate model</li>
            <li>Generate predictions</li><li>Explore drivers</li><li>Take action</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  {{-- ================= 4. DISCOVERY AGENT ================= --}}
  <section class="qda-defer" id="qda-discovery">
    <div class="qda-wrap qda-row">
      <div>
        <span class="qda-eyebrow">Discovery Agent</span>
        <h2>Know what changed before it reaches a report</h2>
        <p class="qda-lead">Discovery Agent monitors your Qlik apps for anomalies and outliers, weighs them in full business context and hands you a prioritised list of what deserves attention.</p>
        <ul class="qda-list">
          <li><b>Engine-powered detection:</b> no monitoring SQL to write or maintain.</li>
          <li><b>Context, not just a metric:</b> associative analysis evaluates shifts across many dimensions at once.</li>
          <li><b>Scales with you:</b> switch it on across large datasets and many apps.</li>
          <li><b>Flags bad data:</b> missing or inconsistent values surface automatically.</li>
        </ul>
      </div>
      <div class="qda-row-media">
        <div class="qda-panel">
          <h3>What it watches</h3>
          <div class="qda-tiles">
            <div class="qda-tile"><b><i class="fa-solid fa-truck-fast" aria-hidden="true"></i>Operations</b><span>Cancellations, returns, service levels</span></div>
            <div class="qda-tile"><b><i class="fa-solid fa-sack-dollar" aria-hidden="true"></i>Finance</b><span>Revenue, margin, cost, cash flow</span></div>
            <div class="qda-tile"><b><i class="fa-solid fa-users" aria-hidden="true"></i>Customer &amp; product</b><span>Usage, churn, support volume</span></div>
            <div class="qda-tile"><b><i class="fa-solid fa-database" aria-hidden="true"></i>Data quality</b><span>Gaps and distribution shifts</span></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ================= 5. VISUALIZATION & DASHBOARDS ================= --}}
  <section class="qda-tint qda-defer" id="qda-viz">
    <div class="qda-wrap qda-row qda-row--flip">
      <div>
        <span class="qda-eyebrow">Visualization &amp; Dashboards</span>
        <h2>Interactive dashboards that answer the next question too</h2>
        <p class="qda-lead">Build charts, sheets and full analytics apps without code. Qlik's Associative Engine keeps every selection in context, so users explore freely instead of following a fixed drill path.</p>
        <ul class="qda-list">
          <li><b>Select anything, in any direction:</b> calculations update instantly, even at scale.</li>
          <li><b>Design freedom:</b> gridless layouts, stacked elements, layout containers and custom colour schemes without CSS hacks or extensions.</li>
          <li><b>AI-assisted exploration:</b> ask a question instead of writing a query.</li>
          <li><b>Every source together:</b> SAP, Salesforce, Oracle, Snowflake, Databricks, MS SQL and hundreds more, combined and related.</li>
        </ul>
      </div>
      <div class="qda-row-media">
        <img src="{{ asset('images/driverdeeper.png') }}" alt="Qlik dashboard answering a natural-language sales question with ranked charts and insights" loading="lazy" decoding="async" width="1720" height="1100">
      </div>
    </div>
  </section>

  {{-- ================= 6. EMBEDDED ANALYTICS ================= --}}
  <section class="qda-defer" id="qda-embedded">
    <div class="qda-wrap qda-center">
      <span class="qda-eyebrow">Embedded Analytics</span>
      <h2>Put insight inside the apps people already use</h2>
      <p class="qda-lead">Deliver dashboards, reports and visualisations inside your portal, product or business application, so users never have to switch to a separate BI tool.</p>
      <div class="qda-grid">
        <article class="qda-card"><div class="qda-ico"><i class="fa-solid fa-window-maximize" aria-hidden="true"></i></div><h3>iframes</h3><p>The quickest route: drop a governed sheet or chart into any web page.</p></article>
        <article class="qda-card"><div class="qda-ico"><i class="fa-brands fa-js" aria-hidden="true"></i></div><h3>JavaScript libraries</h3><p>Use qlik-embed components for fine control over each object and its interactions.</p></article>
        <article class="qda-card"><div class="qda-ico"><i class="fa-solid fa-terminal" aria-hidden="true"></i></div><h3>APIs</h3><p>Integrate programmatically and build fully custom analytics experiences.</p></article>
        <article class="qda-card"><div class="qda-ico"><i class="fa-solid fa-palette" aria-hidden="true"></i></div><h3>Your brand, your look</h3><p>Apply your own logo, themes, fonts and colours, or white-label the whole experience.</p></article>
        <article class="qda-card"><div class="qda-ico"><i class="fa-solid fa-user-lock" aria-hidden="true"></i></div><h3>Secure by default</h3><p>Single sign-on and row-level security carry over, so each user sees only their data.</p></article>
        <article class="qda-card"><div class="qda-ico"><i class="fa-solid fa-globe" aria-hidden="true"></i></div><h3>Public data sharing</h3><p>Publish analytics to websites and portals for anonymous visitors, with no login required.</p></article>
      </div>
    </div>
  </section>

  {{-- ================= 7. REPORTING SERVICE ================= --}}
  <section class="qda-tint qda-defer" id="qda-reporting">
    <div class="qda-wrap qda-row">
      <div>
        <span class="qda-eyebrow">Qlik Reporting Service</span>
        <h2>Polished reports, delivered on your schedule</h2>
        <p class="qda-lead">Create, share and act on reports straight from your Qlik apps. Reporting Service is included with a Qlik Cloud Analytics subscription.</p>
        <ul class="qda-list">
          <li><b>Create:</b> pull approved data into dashboard, tabular or PixelPerfect layouts with your own images and colours.</li>
          <li><b>Share:</b> schedule delivery by email, cloud storage or Microsoft SharePoint, to unlimited recipients.</li>
          <li><b>Act:</b> one-click subscriptions, alerts and Qlik Automate workflows keep everyone current.</li>
          <li><b>Familiar formats:</b> PowerPoint, PDF and Excel output.</li>
        </ul>
      </div>
      <div class="qda-row-media">
        <div class="qda-panel">
          <h3>Three report types</h3>
          <div class="qda-tiles" style="grid-template-columns:1fr">
            <div class="qda-tile"><b><i class="fa-solid fa-display" aria-hidden="true"></i>Dashboard reports</b><span>Concise visual reports from your Qlik sheets, including on-brand PowerPoint decks.</span></div>
            <div class="qda-tile"><b><i class="fa-solid fa-table" aria-hidden="true"></i>Tabular reports</b><span>Row-and-column reports with native Excel integration.</span></div>
            <div class="qda-tile"><b><i class="fa-solid fa-ruler-combined" aria-hidden="true"></i>PixelPerfect reports</b><span>Pixel-level layout control for print-ready statements and regulatory packs.</span></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ================= 8. QLIK AUTOMATE ================= --}}
  <section class="qda-defer" id="qda-automate">
    <div class="qda-wrap qda-center">
      <span class="qda-eyebrow">Qlik Automate&reg;</span>
      <h2>Turn an insight into an action, automatically</h2>
      <p class="qda-lead">A no-code workflow builder that reacts to your data in the moment, and that AI agents can call on their own.</p>
      <div class="qda-grid qda-grid--4">
        <article class="qda-card"><div class="qda-ico"><i class="fa-solid fa-arrow-pointer" aria-hidden="true"></i></div><h3>Drag-and-drop design</h3><p>Start from pre-built templates for reports, data reloads and process flows.</p></article>
        <article class="qda-card"><div class="qda-ico"><i class="fa-solid fa-bolt" aria-hidden="true"></i></div><h3>Smart triggers</h3><p>Run on a data change, a schedule, an API call, a user action or an agent request.</p></article>
        <article class="qda-card"><div class="qda-ico"><i class="fa-solid fa-network-wired" aria-hidden="true"></i></div><h3>Connected systems</h3><p>Sync CRM, ERP and ticketing tools; connect Salesforce, Teams, Slack, GitHub and more.</p></article>
        <article class="qda-card"><div class="qda-ico"><i class="fa-solid fa-bell" aria-hidden="true"></i></div><h3>Alerts that resolve</h3><p>Notify by Slack, Teams or email, then launch the mitigation workflow before issues grow.</p></article>
      </div>
    </div>
  </section>

  {{-- ================= HOW IT FITS TOGETHER ================= --}}
  <section class="qda-tint qda-defer" id="qda-flow">
    <div class="qda-wrap qda-center">
      <span class="qda-eyebrow">One connected loop</span>
      <h2>How the pieces work together</h2>
      <p class="qda-lead">Each capability is useful alone. Together they close the gap between seeing a number and doing something about it.</p>
      <ol class="qda-flow">
        <li><b>Detect</b><em>Discovery Agent</em><span>A meaningful shift is caught and prioritised.</span></li>
        <li><b>Ask</b><em>Qlik Answers</em><span>You ask why, and get a cited explanation.</span></li>
        <li><b>Predict</b><em>Qlik Predict</em><span>Scenarios show what is likely next.</span></li>
        <li><b>Act</b><em>Qlik Automate</em><span>A workflow updates systems and alerts owners.</span></li>
        <li><b>Share</b><em>Dashboards, Embedded, Reporting</em><span>Everyone sees the outcome where they work.</span></li>
      </ol>
    </div>
  </section>

  {{-- ================= WHY KAN ================= --}}
  <section class="qda-defer" id="qda-why">
    <div class="qda-wrap qda-row">
      <div class="qda-row-media">
        <img src="{{ asset('images/qlik-interactive-dashboard.webp') }}" alt="Business team reviewing an analytics dashboard on a laptop" loading="lazy" decoding="async" width="1200" height="675">
      </div>
      <div>
        <span class="qda-eyebrow">Why KAN Infocom</span>
        <h2>Your authorised Qlik partner, from licence to live</h2>
        <p class="qda-lead">We help you choose the right Qlik capabilities, implement them on your data and get your teams using them with confidence.</p>
        <ul class="qda-list">
          <li><b>Authorised Qlik partner</b> covering analytics, data integration and quality.</li>
          <li><b>Global delivery centre in Navi Mumbai</b> with an office in Dubai.</li>
          <li><b>End-to-end engagement:</b> assessment, implementation, enablement and support.</li>
          <li><b>Proof before commitment:</b> see a demo built around your own use case.</li>
        </ul>
        <p style="margin-top:22px"><a href="{{ route('contact') }}" class="qda-btn">Talk to a Qlik Specialist</a></p>
      </div>
    </div>
  </section>

  {{-- ================= FAQ ================= --}}
  <section class="qda-tint qda-defer" id="qda-faq">
    <div class="qda-wrap qda-center">
      <h2>Frequently Asked Questions</h2>
      <div class="qda-faq">
        <details>
          <summary>What is agentic analytics?</summary>
          <p>Agentic analytics uses AI agents that can reason over your data, break a complex question into steps, run the analysis and suggest or trigger an action. In Qlik, those agents run on the Qlik Analytics Engine, so their answers rest on governed data and business logic.</p>
        </details>
        <details>
          <summary>What is the difference between Qlik Cloud Analytics and Qlik Sense?</summary>
          <p>Qlik Cloud Analytics is the SaaS platform that includes the capabilities on this page. Qlik Sense is the client-managed option for organisations that need to run analytics in their own environment.</p>
        </details>
        <details>
          <summary>Can we use our own AI assistant with Qlik?</summary>
          <p>Yes. You can work with agents inside Qlik Answers, or connect assistants such as Claude, ChatGPT or Microsoft Copilot to Qlik through its MCP server.</p>
        </details>
        <details>
          <summary>Do we need data scientists to use Qlik Predict?</summary>
          <p>No. Qlik Predict is a guided, no-code workflow for classification, regression and time series models, with explanations of what drives each prediction. Data science teams can still review and govern the models.</p>
        </details>
        <details>
          <summary>Which data sources does Qlik connect to?</summary>
          <p>Hundreds of sources, including SAP, Salesforce, Oracle, MS SQL, MySQL, MongoDB, Snowflake, Databricks, AWS, Azure and Google Cloud.</p>
        </details>
        <details>
          <summary>How is Qlik priced, and how do we get started?</summary>
          <p>Pricing depends on edition, users and data volume. <a href="{{ route('contact') }}">Contact KAN Infocom</a> for a tailored quote and a demo built on your use case.</p>
        </details>
      </div>
    </div>
  </section>

  {{-- ================= CLOSING CTA ================= --}}
  <section class="qda-cta qda-defer">
    <div class="qda-wrap">
      <h2>See agentic analytics on your own data</h2>
      <p>Book a session with our Qlik team. We will walk through the capabilities that fit your goals and show them working on a scenario from your business.</p>
      <a href="{{ route('contact') }}" class="qda-btn">Request a Free Demo</a>
    </div>
  </section>

  <p class="qda-legal">Qlik&reg;, Qlik Sense&reg;, Qlik Cloud&reg;, Qlik Answers&reg;, Qlik Predict&reg; and Qlik Automate&reg; are trademarks of QlikTech International AB. Gartner and Magic Quadrant are trademarks of Gartner, Inc. KAN Infocom is an authorised Qlik partner.</p>
</div>

{{-- FAQ structured data for search engines. "@@" is Blade's escape and prints a single "@". --}}
<script type="application/ld+json">
{"@@context":"https://schema.org","@@type":"FAQPage","mainEntity":[
{"@@type":"Question","name":"What is agentic analytics?","acceptedAnswer":{"@@type":"Answer","text":"Agentic analytics uses AI agents that can reason over your data, break a complex question into steps, run the analysis and suggest or trigger an action. In Qlik, those agents run on the Qlik Analytics Engine, so their answers rest on governed data and business logic."}},
{"@@type":"Question","name":"What is the difference between Qlik Cloud Analytics and Qlik Sense?","acceptedAnswer":{"@@type":"Answer","text":"Qlik Cloud Analytics is the SaaS platform that includes agentic analytics, prediction, dashboards, embedding, reporting and automation. Qlik Sense is the client-managed option for organisations that need to run analytics in their own environment."}},
{"@@type":"Question","name":"Can we use our own AI assistant with Qlik?","acceptedAnswer":{"@@type":"Answer","text":"Yes. You can work with agents inside Qlik Answers, or connect assistants such as Claude, ChatGPT or Microsoft Copilot to Qlik through its MCP server."}},
{"@@type":"Question","name":"Do we need data scientists to use Qlik Predict?","acceptedAnswer":{"@@type":"Answer","text":"No. Qlik Predict is a guided, no-code workflow for classification, regression and time series models, with explanations of what drives each prediction."}},
{"@@type":"Question","name":"Which data sources does Qlik connect to?","acceptedAnswer":{"@@type":"Answer","text":"Hundreds of sources, including SAP, Salesforce, Oracle, MS SQL, MySQL, MongoDB, Snowflake, Databricks, AWS, Azure and Google Cloud."}},
{"@@type":"Question","name":"How is Qlik priced, and how do we get started?","acceptedAnswer":{"@@type":"Answer","text":"Pricing depends on edition, users and data volume. Contact KAN Infocom for a tailored quote and a demo built on your use case."}}
]}
</script>

@endsection
