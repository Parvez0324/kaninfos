@extends('layouts.app')

@section('title', 'Qlik Data Integration, Quality & Open Lakehouse | KAN Infocom')

@section('content')

@include('includes.header')

{{-- =====================================================================
     Qlik Data Integration page.
     Classes are prefixed "qdi-" so nothing clashes with css/style.css.
     Uses only what the layout already loads: Bootstrap 5.3, Font Awesome 6.5.
     Optional image for public/images: qlik-data-analyst.webp
     (the page falls back to the existing JPG if it is missing).
     ===================================================================== --}}

<style>
.qdi{--q-green:#009845;--q-green-d:#00783a;--q-mint:#3ddc97;--q-navy:#191946;--q-ink:#1f2433;--q-mute:#525a6b;--q-line:#e3e8ef;--q-soft:#f3f8f5;
  margin:0 calc(var(--bs-gutter-x,1.5rem) * -.5);font-family:Poppins,Montserrat,system-ui,sans-serif;color:var(--q-ink);line-height:1.7}
.qdi *{box-sizing:border-box}
.qdi section{padding:clamp(48px,6vw,80px) 20px;scroll-margin-top:140px}
.qdi-wrap{max-width:1160px;margin:0 auto}
.qdi h2{font-size:clamp(1.6rem,3vw,2.4rem);font-weight:600;color:var(--q-navy);line-height:1.25;margin:0 0 14px}
.qdi h2::after{content:"";display:block;width:70px;height:3px;border-radius:3px;background:var(--q-green);margin-top:14px}
.qdi .qdi-center{text-align:center}
.qdi .qdi-center h2::after{margin-left:auto;margin-right:auto}
.qdi h3{font-size:1.12rem;font-weight:600;color:var(--q-navy);margin:0 0 8px}
.qdi p{margin:0 0 14px}
.qdi-lead{font-size:1.06rem;color:var(--q-mute);max-width:760px}
.qdi-center .qdi-lead{margin-left:auto;margin-right:auto}
.qdi-eyebrow{display:inline-block;font-size:.78rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--q-green-d);margin-bottom:10px}

/* Buttons (pill shape, same as the site's .hero-btn) */
.qdi-btn{display:inline-block;padding:14px 34px;border-radius:50px;font-weight:700;font-size:.98rem;text-decoration:none;border:2px solid var(--q-green);background:var(--q-green);color:#fff;transition:transform .25s,background .25s,color .25s}
.qdi-btn:hover{background:var(--q-green-d);border-color:var(--q-green-d);color:#fff;transform:translateY(-3px)}
.qdi-btn--ghost{background:transparent;border-color:#fff;color:#fff}
.qdi-btn--ghost:hover{background:#fff;border-color:#fff;color:var(--q-navy)}
.qdi-btn:focus-visible,.qdi-chips a:focus-visible,.qdi summary:focus-visible{outline:3px solid var(--q-mint);outline-offset:3px}

/* Hero */
.qdi .qdi-hero{position:relative;padding:150px 20px 90px;color:#fff;text-align:center;overflow:hidden;
  background:radial-gradient(circle at 85% 15%,rgb(61 220 151 / .22) 0,transparent 42%),radial-gradient(circle at 10% 90%,rgb(0 152 69 / .3) 0,transparent 45%),linear-gradient(120deg,#191946 0%,#16224f 45%,#00683a 100%)}
.qdi-hero::after{content:"";position:absolute;inset:0;background-image:radial-gradient(rgb(255 255 255 / .16) 1px,transparent 1.4px);background-size:26px 26px;-webkit-mask-image:linear-gradient(to bottom,#000,transparent 85%);mask-image:linear-gradient(to bottom,#000,transparent 85%);pointer-events:none}
.qdi-hero .qdi-wrap{position:relative;z-index:1}
.qdi-hero .qdi-eyebrow{color:var(--q-mint)}
.qdi-hero h1{font-size:clamp(2rem,4.6vw,3.3rem);font-weight:700;line-height:1.18;max-width:900px;margin:0 auto 20px;color:#fff}
.qdi-hero h1 span{color:var(--q-mint)}
.qdi-hero p{max-width:720px;margin:0 auto 30px;font-size:1.08rem;color:rgb(255 255 255 / .88)}
.qdi-cta-row{display:flex;gap:14px;justify-content:center;flex-wrap:wrap}

/* Stat strip */
.qdi .qdi-stats{padding:0 20px;margin-top:-46px;position:relative;z-index:2}
.qdi-stats ul{list-style:none;margin:0 auto;padding:0;max-width:1160px;display:grid;grid-template-columns:repeat(4,1fr);background:#fff;border-radius:16px;box-shadow:0 18px 45px -18px rgb(25 25 70 / .35);overflow:hidden}
.qdi-stats li{padding:24px 22px;text-align:center;border-left:1px solid var(--q-line)}
.qdi-stats li:first-child{border-left:0}
.qdi-stats b{display:block;font-size:1.9rem;line-height:1.1;color:var(--q-green-d);font-weight:700}
.qdi-stats span{display:block;font-size:.88rem;line-height:1.45;color:var(--q-mute);margin-top:6px}

/* Capability chips */
.qdi .qdi-chips{padding:34px 20px 0}
.qdi-chips ul{list-style:none;margin:0 auto;padding:0;max-width:1160px;display:flex;flex-wrap:wrap;gap:10px;justify-content:center}
.qdi-chips a{display:inline-flex;align-items:center;gap:8px;padding:9px 18px;border:1px solid var(--q-line);border-radius:50px;background:#fff;color:var(--q-navy);font-weight:600;font-size:.9rem;text-decoration:none;transition:.2s}
.qdi-chips a i{color:var(--q-green)}
.qdi-chips a:hover{border-color:var(--q-green);background:var(--q-soft);color:var(--q-green-d)}

/* Card grid */
.qdi-grid{display:grid;gap:22px;grid-template-columns:repeat(3,1fr);margin-top:34px}
.qdi-grid--4{grid-template-columns:repeat(4,1fr)}
.qdi-card{background:#fff;border:1px solid var(--q-line);border-radius:16px;padding:26px 24px;text-align:left;transition:transform .25s,box-shadow .25s,border-color .25s}
.qdi-card:hover{transform:translateY(-6px);border-color:var(--q-green);box-shadow:0 18px 36px -18px rgb(0 152 69 / .45)}
.qdi-card p{font-size:.95rem;color:var(--q-mute);margin:0}
.qdi-ico{width:48px;height:48px;border-radius:12px;display:grid;place-items:center;background:var(--q-soft);color:var(--q-green-d);font-size:1.2rem;margin-bottom:16px}

/* Dark band */
.qdi .qdi-dark{background:var(--q-navy);color:#fff}
.qdi-dark h2{color:#fff}
.qdi-dark .qdi-lead{color:rgb(255 255 255 / .8)}
.qdi-dark .qdi-eyebrow{color:var(--q-mint)}
.qdi-dark .qdi-card{background:rgb(255 255 255 / .05);border-color:rgb(255 255 255 / .14)}
.qdi-dark .qdi-card h3{color:#fff}
.qdi-dark .qdi-card p{color:rgb(255 255 255 / .78)}
.qdi-dark .qdi-ico{background:rgb(61 220 151 / .14);color:var(--q-mint)}
.qdi .qdi-note{font-size:.82rem;color:rgb(255 255 255 / .62);margin-top:26px}

/* Product rows */
.qdi .qdi-tint{background:var(--q-soft)}
.qdi-row{display:grid;grid-template-columns:1fr 1fr;gap:clamp(28px,5vw,64px);align-items:center}
.qdi-row--flip .qdi-row-media{order:-1}
.qdi-list{list-style:none;padding:0;margin:18px 0 0}
.qdi-list li{position:relative;padding-left:30px;margin-bottom:11px}
.qdi-list li::before{content:"\f00c";font-family:"Font Awesome 6 Free";font-weight:900;position:absolute;left:0;top:1px;color:var(--q-green);font-size:.9rem}
.qdi-list b{color:var(--q-navy);font-weight:600}
.qdi-panel{background:#fff;border:1px solid var(--q-line);border-radius:18px;padding:26px;box-shadow:0 22px 48px -26px rgb(25 25 70 / .35)}
.qdi-panel h3{font-size:.8rem;letter-spacing:.12em;text-transform:uppercase;color:var(--q-green-d);margin-bottom:16px}
.qdi-row-media img{width:100%;height:auto;border-radius:18px;display:block;box-shadow:0 22px 48px -26px rgb(25 25 70 / .45)}

/* Mini tiles inside panels */
.qdi-tiles{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.qdi-tile{border:1px solid var(--q-line);border-radius:12px;padding:14px 16px;background:#fff}
.qdi-tile b{display:block;color:var(--q-navy);font-size:.95rem;font-weight:600}
.qdi-tile span{font-size:.84rem;color:var(--q-mute);line-height:1.45;display:block}
.qdi-tile i{color:var(--q-green);margin-right:6px}

/* Numbered steps */
.qdi-steps{list-style:none;margin:0;padding:0;counter-reset:qdi;display:grid;grid-template-columns:1fr 1fr;gap:12px}
.qdi-steps li{counter-increment:qdi;display:flex;align-items:center;gap:12px;border:1px solid var(--q-line);border-radius:12px;padding:12px 14px;font-weight:600;color:var(--q-navy);font-size:.93rem}
.qdi-steps li::before{content:counter(qdi);flex:0 0 30px;height:30px;border-radius:50%;display:grid;place-items:center;background:var(--q-green);color:#fff;font-size:.85rem}

/* Chat mock-up */
.qdi-chat{display:flex;flex-direction:column;gap:12px}
.qdi-bubble{border-radius:14px;padding:12px 16px;font-size:.93rem;max-width:88%;line-height:1.5}
.qdi-bubble--q{align-self:flex-end;background:var(--q-navy);color:#fff;border-bottom-right-radius:4px}
.qdi-bubble--a{background:var(--q-soft);border:1px solid #cfe9db;border-bottom-left-radius:4px}
.qdi-bubble small{display:block;margin-top:6px;color:var(--q-green-d);font-weight:600}

/* Flow */
.qdi-flow{list-style:none;margin:36px 0 0;padding:0;display:grid;grid-template-columns:repeat(5,1fr);gap:14px;counter-reset:qf}
.qdi-flow li{counter-increment:qf;position:relative;background:#fff;border:1px solid var(--q-line);border-top:4px solid var(--q-green);border-radius:14px;padding:22px 18px;text-align:left}
.qdi-flow li::before{content:"0" counter(qf);display:block;font-weight:700;color:var(--q-green-d);font-size:.85rem;letter-spacing:.1em;margin-bottom:6px}
.qdi-flow b{display:block;color:var(--q-navy);font-size:1.05rem}
.qdi-flow em{display:block;font-style:normal;font-size:.8rem;font-weight:600;color:var(--q-green-d);margin:2px 0 8px}
.qdi-flow span{font-size:.88rem;color:var(--q-mute);line-height:1.5;display:block}

/* FAQ */
.qdi-faq{max-width:860px;margin:30px auto 0;text-align:left}
.qdi-faq details{border:1px solid var(--q-line);border-radius:12px;background:#fff;margin-bottom:12px;overflow:hidden}
.qdi-faq details[open]{border-color:var(--q-green)}
.qdi-faq summary{cursor:pointer;list-style:none;padding:18px 52px 18px 20px;font-weight:600;color:var(--q-navy);position:relative}
.qdi-faq summary::-webkit-details-marker{display:none}
.qdi-faq summary::after{content:"+";position:absolute;right:20px;top:50%;transform:translateY(-50%);font-size:1.5rem;font-weight:400;color:var(--q-green-d);transition:transform .2s}
.qdi-faq details[open] summary::after{transform:translateY(-50%) rotate(45deg)}
.qdi-faq details p{padding:0 20px 18px;margin:0;color:var(--q-mute)}

/* Closing CTA */
.qdi .qdi-cta{background:linear-gradient(120deg,var(--q-navy) 0%,#0d4a3a 60%,var(--q-green-d) 100%);color:#fff;text-align:center}
.qdi-cta h2{color:#fff}
.qdi-cta h2::after{background:var(--q-mint);margin-left:auto;margin-right:auto}
.qdi-cta p{max-width:680px;margin:0 auto 26px;color:rgb(255 255 255 / .86)}
.qdi .qdi-legal{font-size:.78rem;color:var(--q-mute);text-align:center;padding:18px 20px;margin:0}

/* Trust score bars */
.qdi-bars{list-style:none;margin:0;padding:0;display:grid;gap:14px}
.qdi-bars li{font-size:.9rem;font-weight:600;color:var(--q-navy)}
.qdi-bars i{display:block;height:8px;border-radius:8px;background:#e3efe8;margin-top:6px;overflow:hidden}
.qdi-bars i::after{content:"";display:block;height:100%;width:var(--w);border-radius:8px;background:linear-gradient(90deg,var(--q-green),var(--q-mint))}
.qdi .qdi-cap{font-size:.78rem;color:var(--q-mute);margin:14px 0 0}
/* Agent pills + platform chips */
.qdi-pills{list-style:none;margin:30px auto 0;padding:0;display:flex;flex-wrap:wrap;gap:10px;justify-content:center}
.qdi-pills li{padding:8px 16px;border-radius:50px;font-size:.86rem;font-weight:600;border:1px solid rgb(255 255 255 / .22);color:#fff;background:rgb(255 255 255 / .06)}
.qdi-pills li i{color:var(--q-mint);margin-right:7px}
.qdi-pills--light li{border-color:var(--q-line);color:var(--q-navy);background:#fff}
.qdi-pills--light li i{color:var(--q-green)}
/* Big figures */
.qdi-figs{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.qdi-fig{border:1px solid var(--q-line);border-radius:12px;padding:16px;background:#fff}
.qdi-fig b{display:block;font-size:1.6rem;line-height:1.1;color:var(--q-green-d);font-weight:700}
.qdi-fig span{display:block;font-size:.84rem;color:var(--q-mute);line-height:1.45;margin-top:6px}
.qdi-steps--one{grid-template-columns:1fr}

/* Below-the-fold sections render lazily */
.qdi .qdi-defer{content-visibility:auto;contain-intrinsic-size:auto 700px}

@media (max-width:991px){
  .qdi-grid,.qdi-grid--4{grid-template-columns:repeat(2,1fr)}
  .qdi-row{grid-template-columns:1fr}
  .qdi-row--flip .qdi-row-media{order:0}
  .qdi-flow{grid-template-columns:repeat(2,1fr)}
  .qdi-stats ul{grid-template-columns:repeat(2,1fr)}
  .qdi-stats li:nth-child(3){border-left:0}
  .qdi-stats li:nth-child(n+3){border-top:1px solid var(--q-line)}
}
@media (max-width:575px){
  .qdi .qdi-hero{padding:120px 16px 80px}
  .qdi-grid,.qdi-grid--4,.qdi-flow,.qdi-tiles,.qdi-steps,.qdi-figs{grid-template-columns:1fr}
  .qdi-btn{width:100%;text-align:center}
  .qdi-stats b{font-size:1.25rem}
  .qdi-stats li{padding:18px 12px}
}
@media (prefers-reduced-motion:reduce){.qdi *{transition:none!important}html{scroll-behavior:auto}}
</style>

<div class="qdi">

  {{-- ================= HERO ================= --}}
  <section class="qdi-hero" aria-labelledby="qdi-hero-title">
    <div class="qdi-wrap">
      <span class="qdi-eyebrow">Qlik Talend Cloud&reg; &nbsp;|&nbsp; Data Integration &amp; Quality</span>
      <h1 id="qdi-hero-title">Trusted, real-time data for analytics and AI, <span>engineered with agents</span></h1>
      <p>Move data from any source as it changes, transform it where it lands, prove its quality and publish it as governed data products. KAN Infocom delivers the full Qlik data integration stack as an authorised Qlik partner.</p>
      <div class="qdi-cta-row">
        <a href="{{ route('contact') }}" class="qdi-btn">Request a Free Demo</a>
        <a href="#qdi-capabilities" class="qdi-btn qdi-btn--ghost">Explore Capabilities</a>
      </div>
    </div>
  </section>

  {{-- ================= STAT STRIP ================= --}}
  <section class="qdi-stats" aria-label="Qlik data integration at a glance">
    <ul>
      <li><b>Real-time</b><span>Change data capture keeps targets current without heavy load on source systems</span></li>
      <li><b>Hundreds</b><span>of sources: databases, SaaS apps, SAP, mainframe, files and streams</span></li>
      <li><b>Open</b><span>Apache Iceberg lakehouse that works with the query engines you already run</span></li>
      <li><b>Leader</b><span>Qlik sits in the Leader quadrant of the Gartner&reg; Magic Quadrant&trade; for Data Integration Tools</span></li>
    </ul>
  </section>

  {{-- ================= CAPABILITY CHIPS ================= --}}
  <nav class="qdi-chips" id="qdi-capabilities" aria-label="Capabilities on this page">
    <ul>
      <li><a href="#qdi-agentic"><i class="fa-solid fa-robot" aria-hidden="true"></i>Agentic Data Engineering</a></li>
      <li><a href="#qdi-movement"><i class="fa-solid fa-right-left" aria-hidden="true"></i>Data Movement</a></li>
      <li><a href="#qdi-transform"><i class="fa-solid fa-shuffle" aria-hidden="true"></i>Data Transformation</a></li>
      <li><a href="#qdi-quality"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i>Quality &amp; Governance</a></li>
      <li><a href="#qdi-products"><i class="fa-solid fa-cubes" aria-hidden="true"></i>Data Products</a></li>
      <li><a href="#qdi-lakehouse"><i class="fa-solid fa-water" aria-hidden="true"></i>Open Lakehouse</a></li>
      <li><a href="#qdi-warehouse"><i class="fa-solid fa-warehouse" aria-hidden="true"></i>Warehouse Automation</a></li>
      <li><a href="#qdi-api"><i class="fa-solid fa-plug" aria-hidden="true"></i>Application &amp; API Integration</a></li>
    </ul>
  </nav>

  {{-- ================= 1. AGENTIC DATA ENGINEERING ================= --}}
  <section class="qdi-dark" id="qdi-agentic" style="margin-top:48px">
    <div class="qdi-wrap qdi-center">
      <span class="qdi-eyebrow">Agentic Data Engineering</span>
      <h2>Data engineered by agents, approved by your engineers</h2>
      <p class="qdi-lead">AI agents take on the repetitive work of building and maintaining pipelines. Your data engineers set the architecture, context and policy, and stay in control of every change.</p>
      <div class="qdi-grid">
        <article class="qdi-card"><div class="qdi-ico"><i class="fa-solid fa-wand-magic-sparkles" aria-hidden="true"></i></div><h3>Declarative pipelines</h3><p>Describe the outcome in plain language. Coding agents generate and update the pipeline, and an engineer reviews and approves it.</p></article>
        <article class="qdi-card"><div class="qdi-ico"><i class="fa-solid fa-broom" aria-hidden="true"></i></div><h3>Faster build and cleansing</h3><p>Agents draft pipelines and data quality rules, so teams spend their time on design instead of boilerplate.</p></article>
        <article class="qdi-card"><div class="qdi-ico"><i class="fa-solid fa-layer-group" aria-hidden="true"></i></div><h3>A trusted context layer</h3><p>Metadata, business logic and quality scores travel with the data, giving downstream AI agents what they need to reason well.</p></article>
        <article class="qdi-card"><div class="qdi-ico"><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i></div><h3>Always-fresh data</h3><p>Real-time delivery supports in-the-moment decisions and quick response when requirements change.</p></article>
        <article class="qdi-card"><div class="qdi-ico"><i class="fa-solid fa-code-branch" aria-hidden="true"></i></div><h3>Works with your AI tools</h3><p>Use Claude Code or GitHub Copilot, and connect agentic systems through Qlik's MCP Server.</p></article>
        <article class="qdi-card"><div class="qdi-ico"><i class="fa-solid fa-rotate" aria-hidden="true"></i></div><h3>A closed feedback loop</h3><p>Agents' reasoning logs are captured and fed back to tune operations over time.</p></article>
      </div>
      <ul class="qdi-pills" aria-label="Agents in Qlik Talend Cloud">
        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Data Quality agent</li>
        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Data Product agent</li>
        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Catalog &amp; Glossary agent</li>
        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Agentic Data Stewardship</li>
      </ul>
    </div>
  </section>

  {{-- ================= 2. DATA MOVEMENT ================= --}}
  <section id="qdi-movement">
    <div class="qdi-wrap qdi-row">
      <div>
        <span class="qdi-eyebrow">Data Movement &amp; CDC</span>
        <h2>Replicate enterprise data in real time, without hand coding</h2>
        <p class="qdi-lead">Automate the path from operational systems to your data lake, warehouse or cloud platform, and keep it in sync as the source changes.</p>
        <ul class="qdi-list">
          <li><b>Reach every source:</b> mainframe, databases, SaaS applications, SAP, files and data lakes, in the cloud or on premises.</li>
          <li><b>Load once, then stream:</b> an initial full load is followed by continuous change data capture.</li>
          <li><b>Schema changes handled:</b> targets are generated from source metadata, and new columns or type changes are replicated for you.</li>
          <li><b>Secure by design:</b> enterprise-grade security and compliance with Private Link and SSH tunnelling.</li>
        </ul>
      </div>
      <div class="qdi-row-media">
        <div class="qdi-panel">
          <h3>From source to target</h3>
          <ol class="qdi-steps qdi-steps--one">
            <li>Connect the source system</li>
            <li>Run the initial full load</li>
            <li>Capture changes continuously</li>
            <li>Replicate schema changes</li>
            <li>Deliver to one or many targets</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  {{-- ================= 3. DATA TRANSFORMATION ================= --}}
  <section class="qdi-tint qdi-defer" id="qdi-transform">
    <div class="qdi-wrap qdi-row qdi-row--flip">
      <div>
        <span class="qdi-eyebrow">Data Transformation</span>
        <h2>Shape data for analytics and AI inside your cloud platform</h2>
        <p class="qdi-lead">Reusable, automated transformations run as pushed-down SQL on Snowflake, Databricks, Google BigQuery, Azure Synapse Analytics and Microsoft Fabric.</p>
        <ul class="qdi-list">
          <li><b>Point-and-click basics:</b> filter data sets, standardise metadata, fill missing values, mask sensitive fields and apply global validation rules.</li>
          <li><b>Advanced modelling:</b> incremental processing, automated denormalisation, star schemas and a semantic layer.</li>
          <li><b>Visual flows:</b> drag-and-drop processors that generate and orchestrate the SQL for you.</li>
          <li><b>Custom SQL welcome:</b> practitioners can add their own logic to any pipeline.</li>
        </ul>
      </div>
      <div class="qdi-row-media">
        <div class="qdi-panel">
          <h3>AI built into the pipeline</h3>
          <div class="qdi-tiles" style="grid-template-columns:1fr">
            <div class="qdi-tile"><b><i class="fa-solid fa-comment-dots" aria-hidden="true"></i>SQL from a prompt</b><span>An AI assistant writes transformation SQL from a natural-language request.</span></div>
            <div class="qdi-tile"><b><i class="fa-solid fa-database" aria-hidden="true"></i>Vector store delivery</b><span>Create embeddings and load Pinecone, Elasticsearch, Neo4j or ChromaDB for RAG applications.</span></div>
            <div class="qdi-tile"><b><i class="fa-solid fa-language" aria-hidden="true"></i>AI processors</b><span>Sentiment analysis, classification and translation as steps in a flow.</span></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- ================= 4. DATA QUALITY & GOVERNANCE ================= --}}
  <section class="qdi-defer" id="qdi-quality">
    <div class="qdi-wrap qdi-row">
      <div>
        <span class="qdi-eyebrow">Data Quality &amp; Governance</span>
        <h2>Know how far you can trust every data set</h2>
        <p class="qdi-lead">Discover, fix and share trusted data with self-service tools, while meeting your regulatory obligations.</p>
        <ul class="qdi-list">
          <li><b>Qlik Trust Score&trade;:</b> a continuous view of quality across dimensions such as completeness, usage and discoverability, tuned to your standards.</li>
          <li><b>Automated profiling:</b> data quality rules are suggested and applied, with support for data stewards.</li>
          <li><b>Metadata-powered catalog:</b> one place for data sets, apps, notes and glossary terms, with lineage.</li>
          <li><b>Agentic stewardship:</b> AI agents find issues and recommend fixes; your stewards approve them.</li>
        </ul>
      </div>
      <div class="qdi-row-media">
        <div class="qdi-panel" role="img" aria-label="Illustration of a trust score broken down by quality dimension">
          <h3>Trust score at a glance</h3>
          <ul class="qdi-bars">
            <li>Completeness<i style="--w:92%"></i></li>
            <li>Validity<i style="--w:86%"></i></li>
            <li>Discoverability<i style="--w:74%"></i></li>
            <li>Usage<i style="--w:68%"></i></li>
          </ul>
          <p class="qdi-cap">Illustrative example, not real measurements.</p>
        </div>
      </div>
    </div>
  </section>

  {{-- ================= 5. DATA PRODUCTS ================= --}}
  <section class="qdi-tint qdi-defer" id="qdi-products">
    <div class="qdi-wrap qdi-center">
      <span class="qdi-eyebrow">Data Products</span>
      <h2>Package data the way the business consumes it</h2>
      <p class="qdi-lead">Curated, documented and owned data products give each business domain data that is ready for analytics, GenAI and RAG applications.</p>
      <div class="qdi-grid">
        <article class="qdi-card"><div class="qdi-ico"><i class="fa-solid fa-bullseye" aria-hidden="true"></i></div><h3>Built around a domain</h3><p>Each product answers a specific business need and is managed by a team aligned to that domain.</p></article>
        <article class="qdi-card"><div class="qdi-ico"><i class="fa-solid fa-store" aria-hidden="true"></i></div><h3>Self-service marketplace</h3><p>Consumers find products by keyword search and filters instead of raising a ticket.</p></article>
        <article class="qdi-card"><div class="qdi-ico"><i class="fa-solid fa-medal" aria-hidden="true"></i></div><h3>Quality on the label</h3><p>Quality metrics, lineage and a Qlik Trust Score are part of every product.</p></article>
        <article class="qdi-card"><div class="qdi-ico"><i class="fa-solid fa-book" aria-hidden="true"></i></div><h3>Shared definitions</h3><p>Metrics and dimensions are defined once in a semantic model, then reused across teams, apps and AI.</p></article>
        <article class="qdi-card"><div class="qdi-ico"><i class="fa-solid fa-user-tie" aria-hidden="true"></i></div><h3>Clear ownership</h3><p>A data product manager documents the product, selects its data sets and assigns owners.</p></article>
        <article class="qdi-card"><div class="qdi-ico"><i class="fa-solid fa-sitemap" aria-hidden="true"></i></div><h3>Impact analysis</h3><p>Trace dependencies and transformations before you change anything upstream.</p></article>
      </div>
      <p class="qdi-cap" style="max-width:760px;margin:26px auto 0">McKinsey &amp; Company (2025) reports that treating data as a product can speed up value capture from use cases by as much as 90% in some cases.</p>
    </div>
  </section>

  {{-- ================= 6. OPEN LAKEHOUSE ================= --}}
  <section class="qdi-defer" id="qdi-lakehouse">
    <div class="qdi-wrap qdi-row qdi-row--flip">
      <div>
        <span class="qdi-eyebrow">Qlik Open Lakehouse</span>
        <h2>An Apache Iceberg lakehouse that tunes itself</h2>
        <p class="qdi-lead">Ingest, transform, govern and optimise Iceberg tables from one platform, then query them with the engine of your choice.</p>
        <ul class="qdi-list">
          <li><b>Real-time ingestion:</b> batch and streaming loads from databases, SaaS apps, SAP, mainframes, Kafka, Kinesis and object storage.</li>
          <li><b>Adaptive Iceberg Optimizer:</b> continuous compaction, snapshot expiry, orphan-file cleanup and schema evolution with no manual tuning.</li>
          <li><b>Open by specification:</b> fully compliant Iceberg tables for Snowflake, Amazon Athena, Apache Spark, Trino, Presto and more.</li>
          <li><b>Zero-copy mirroring:</b> expose Iceberg data in Snowflake, Redshift, BigQuery or Databricks without duplicating it.</li>
        </ul>
      </div>
      <div class="qdi-row-media">
        <div class="qdi-panel">
          <h3>What Qlik's benchmarks report</h3>
          <div class="qdi-figs">
            <div class="qdi-fig"><b>Up to 70%</b><span>lower ingestion spend</span></div>
            <div class="qdi-fig"><b>2.5x to 5x</b><span>faster queries than on unoptimised tables</span></div>
          </div>
          <p class="qdi-cap">Figures published by Qlik. Results depend on workload and configuration.</p>
        </div>
      </div>
    </div>
  </section>

  {{-- ================= 7. DATA WAREHOUSE AUTOMATION ================= --}}
  <section class="qdi-tint qdi-defer" id="qdi-warehouse">
    <div class="qdi-wrap qdi-row">
      <div>
        <span class="qdi-eyebrow">Data Warehouse Automation</span>
        <h2>Design, build and run the warehouse from a model</h2>
        <p class="qdi-lead">Automate the whole warehouse lifecycle, from modelling and real-time ingestion to data marts and governance, without writing the code by hand.</p>
        <ul class="qdi-list">
          <li><b>Model-driven:</b> design once and deploy on premises, in the cloud or in a hybrid set-up.</li>
          <li><b>Generated code:</b> the scripts that load and populate the warehouse and its data marts are produced for you.</li>
          <li><b>Change management:</b> a change in the model flows through ingestion, marts and governance.</li>
          <li><b>Vendor-neutral:</b> Snowflake, Databricks, Google Cloud, Azure and AWS targets from a single interface.</li>
        </ul>
      </div>
      <div class="qdi-row-media">
        <div class="qdi-panel">
          <h3>The automated lifecycle</h3>
          <ol class="qdi-steps">
            <li>Model</li><li>Ingest with CDC</li><li>Generate code</li>
            <li>Build data marts</li><li>Catalog &amp; lineage</li><li>Manage change</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  {{-- ================= 8. APPLICATION & API INTEGRATION ================= --}}
  <section class="qdi-defer" id="qdi-api">
    <div class="qdi-wrap qdi-center">
      <span class="qdi-eyebrow">Application &amp; API Integration</span>
      <h2>Connect any application, with data quality built in</h2>
      <p class="qdi-lead">One platform for API development, application integration, data integration and data quality, inside a governed and secure infrastructure.</p>
      <div class="qdi-grid qdi-grid--4">
        <article class="qdi-card"><div class="qdi-ico"><i class="fa-solid fa-file-signature" aria-hidden="true"></i></div><h3>AI-assisted API design</h3><p>Describe an API in plain language to get a standards-based contract, then refine and mock it before coding.</p></article>
        <article class="qdi-card"><div class="qdi-ico"><i class="fa-solid fa-arrows-turn-to-dots" aria-hidden="true"></i></div><h3>Any format, mapped</h3><p>Transform JSON, AVRO, XML and B2B formats including HL7 and EDI.</p></article>
        <article class="qdi-card"><div class="qdi-ico"><i class="fa-solid fa-cubes-stacked" aria-hidden="true"></i></div><h3>DevOps-ready</h3><p>Native CI/CD support and containerised microservices, with reusable shared components.</p></article>
        <article class="qdi-card"><div class="qdi-ico"><i class="fa-solid fa-tower-broadcast" aria-hidden="true"></i></div><h3>Every integration style</h3><p>Modular APIs, data-as-a-service, publish/subscribe, point-to-point messaging and ESB.</p></article>
      </div>
    </div>
  </section>

  {{-- ================= HOW IT FITS TOGETHER ================= --}}
  <section class="qdi-tint qdi-defer" id="qdi-flow">
    <div class="qdi-wrap qdi-center">
      <span class="qdi-eyebrow">One connected pipeline</span>
      <h2>From raw source to AI-ready data product</h2>
      <p class="qdi-lead">Each capability stands alone. Together they form a single governed path from operational systems to the people and agents that use the data.</p>
      <ol class="qdi-flow">
        <li><b>Move</b><em>Data Movement &amp; CDC</em><span>Changes stream in from every source.</span></li>
        <li><b>Transform</b><em>Data Transformation</em><span>Data is shaped inside your cloud platform.</span></li>
        <li><b>Trust</b><em>Quality &amp; Governance</em><span>Quality is scored, catalogued and traced.</span></li>
        <li><b>Package</b><em>Data Products</em><span>Domains publish owned, documented products.</span></li>
        <li><b>Serve</b><em>Lakehouse, Warehouse, APIs</em><span>Analytics, applications and AI consume it.</span></li>
      </ol>
      <ul class="qdi-pills qdi-pills--light" aria-label="Platforms Qlik works with">
        <li><i class="fa-solid fa-cloud" aria-hidden="true"></i>AWS</li>
        <li><i class="fa-solid fa-cloud" aria-hidden="true"></i>Microsoft Azure</li>
        <li><i class="fa-solid fa-cloud" aria-hidden="true"></i>Google Cloud</li>
        <li><i class="fa-solid fa-snowflake" aria-hidden="true"></i>Snowflake</li>
        <li><i class="fa-solid fa-database" aria-hidden="true"></i>Databricks</li>
        <li><i class="fa-solid fa-database" aria-hidden="true"></i>SAP</li>
        <li><i class="fa-solid fa-database" aria-hidden="true"></i>Oracle</li>
        <li><i class="fa-solid fa-database" aria-hidden="true"></i>Salesforce</li>
        <li><i class="fa-solid fa-database" aria-hidden="true"></i>MS SQL &amp; MySQL</li>
        <li><i class="fa-solid fa-database" aria-hidden="true"></i>MongoDB</li>
      </ul>
    </div>
  </section>

  {{-- ================= WHY KAN ================= --}}
  <section class="qdi-defer" id="qdi-why">
    <div class="qdi-wrap qdi-row">
      <div class="qdi-row-media">
        {{-- Falls back to the existing JPG if the optimised WebP has not been uploaded yet --}}
        <img src="{{ asset('images/qlik-data-analyst.webp') }}" onerror="this.onerror=null;this.src='{{ asset('images/qlik-sense-analytics-business-intelligence.jpg') }}'" alt="Data analyst reviewing charts on a desktop monitor" loading="lazy" decoding="async" width="1200" height="800">
      </div>
      <div>
        <span class="qdi-eyebrow">Why KAN Infocom</span>
        <h2>Your authorised Qlik partner for data integration</h2>
        <p class="qdi-lead">We help you choose the right Qlik data capabilities, connect them to your systems and hand over pipelines your team can run with confidence.</p>
        <ul class="qdi-list">
          <li><b>Authorised Qlik partner</b> across Qlik Talend Cloud, Qlik Replicate and Qlik analytics.</li>
          <li><b>Global delivery centre in Navi Mumbai</b> with an office in Dubai.</li>
          <li><b>End-to-end engagement:</b> assessment, implementation, enablement and support.</li>
          <li><b>Proof before commitment:</b> see a demo built around your own sources and targets.</li>
        </ul>
        <p style="margin-top:22px"><a href="{{ route('contact') }}" class="qdi-btn">Talk to a Qlik Specialist</a></p>
      </div>
    </div>
  </section>

  {{-- ================= FAQ ================= --}}
  <section class="qdi-tint qdi-defer" id="qdi-faq">
    <div class="qdi-wrap qdi-center">
      <h2>Frequently Asked Questions</h2>
      <div class="qdi-faq">
        <details>
          <summary>What is Qlik Talend Cloud?</summary>
          <p>Qlik Talend Cloud is Qlik's data integration and quality platform. It brings data movement, transformation, quality, governance, data products and the open lakehouse together in one service.</p>
        </details>
        <details>
          <summary>What is change data capture (CDC), and why does it matter?</summary>
          <p>CDC reads changes from a source system as they happen and applies only those changes to the target. Targets stay current in near real time, and the source carries far less load than it would with repeated full extracts.</p>
        </details>
        <details>
          <summary>What is agentic data engineering?</summary>
          <p>It is the use of AI agents to generate, update and maintain data pipelines and quality rules from natural-language intent. Engineers remain responsible for architecture and approve each change.</p>
        </details>
        <details>
          <summary>Do we have to move to a new data platform to use Qlik?</summary>
          <p>No. Qlik is cloud and vendor neutral. It delivers to platforms such as Snowflake, Databricks, Google BigQuery, Microsoft Fabric, Azure and AWS, and can use your warehouse's compute for transformations.</p>
        </details>
        <details>
          <summary>What is Qlik Open Lakehouse?</summary>
          <p>It is a capability of Qlik Talend Cloud for building and running Apache Iceberg lakehouses, with real-time ingestion and automatic table optimisation. The tables stay open to any Iceberg-compatible query engine.</p>
        </details>
        <details>
          <summary>How is Qlik data integration priced, and how do we get started?</summary>
          <p>Pricing depends on edition, data volume and capabilities. <a href="{{ route('contact') }}">Contact KAN Infocom</a> for a tailored quote and a demo on your own use case.</p>
        </details>
      </div>
    </div>
  </section>

  {{-- ================= CLOSING CTA ================= --}}
  <section class="qdi-cta qdi-defer">
    <div class="qdi-wrap">
      <h2>See your data moving in real time</h2>
      <p>Book a session with our Qlik team. We will map your sources and targets and show the pipeline working on a scenario from your business.</p>
      <a href="{{ route('contact') }}" class="qdi-btn">Request a Free Demo</a>
    </div>
  </section>

  <p class="qdi-legal">Qlik&reg;, Qlik Talend Cloud&reg;, Qlik Replicate&reg;, Qlik Compose&reg; and Qlik Trust Score&trade; are trademarks of QlikTech International AB. Apache Iceberg is a trademark of the Apache Software Foundation. Gartner and Magic Quadrant are trademarks of Gartner, Inc. Other names belong to their owners. KAN Infocom is an authorised Qlik partner.</p>
</div>

{{-- FAQ structured data for search engines. A doubled at-sign is Blade's escape and prints a single one. --}}
<script type="application/ld+json">
{"@@context":"https://schema.org","@@type":"FAQPage","mainEntity":[
{"@@type":"Question","name":"What is Qlik Talend Cloud?","acceptedAnswer":{"@@type":"Answer","text":"Qlik Talend Cloud is Qlik's data integration and quality platform. It brings data movement, transformation, quality, governance, data products and the open lakehouse together in one service."}},
{"@@type":"Question","name":"What is change data capture (CDC), and why does it matter?","acceptedAnswer":{"@@type":"Answer","text":"CDC reads changes from a source system as they happen and applies only those changes to the target. Targets stay current in near real time, and the source carries far less load than it would with repeated full extracts."}},
{"@@type":"Question","name":"What is agentic data engineering?","acceptedAnswer":{"@@type":"Answer","text":"It is the use of AI agents to generate, update and maintain data pipelines and quality rules from natural-language intent. Engineers remain responsible for architecture and approve each change."}},
{"@@type":"Question","name":"Do we have to move to a new data platform to use Qlik?","acceptedAnswer":{"@@type":"Answer","text":"No. Qlik is cloud and vendor neutral. It delivers to platforms such as Snowflake, Databricks, Google BigQuery, Microsoft Fabric, Azure and AWS, and can use your warehouse's compute for transformations."}},
{"@@type":"Question","name":"What is Qlik Open Lakehouse?","acceptedAnswer":{"@@type":"Answer","text":"It is a capability of Qlik Talend Cloud for building and running Apache Iceberg lakehouses, with real-time ingestion and automatic table optimisation. The tables stay open to any Iceberg-compatible query engine."}},
{"@@type":"Question","name":"How is Qlik data integration priced, and how do we get started?","acceptedAnswer":{"@@type":"Answer","text":"Pricing depends on edition, data volume and capabilities. Contact KAN Infocom for a tailored quote and a demo on your own use case."}}
]}
</script>

@endsection
