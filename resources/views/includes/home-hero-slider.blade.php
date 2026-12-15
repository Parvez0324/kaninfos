{{-- =====================================================================
     KAN home page hero slider.
     Included from layouts/app.blade.php in place of the old
     <section class="home-hero-banner"> (the 22 MB GIF banner).

     Every banner is drawn with HTML and CSS, so no image files are needed.
     Slides change every 5 seconds; visitors can pause, step or swipe.

     TO EDIT: each slide is one block in the $khSlides list below.
       tag    : small label above the title
       title  : main line            accent : the part shown in gradient colour
       text   : one or two sentences
       points : three short bullet points
       cta    : [label, link]        more   : [label, link] or null
       icon   : Font Awesome icon for the banner card (card : optional card heading)
       glow   : two colours for the background glow
       art    : 'tiles', 'chart', 'flow', 'board' or 'rows' (the banner drawing)
       data   : what the drawing shows (see the existing slides for the format)
     Change $khSeconds to alter the timing.
     ===================================================================== --}}
@php
$khSeconds = 5;

$khSlides = [
[
        'tag' => 'Enterprise Data and AI Transformation', 'title' => 'A real-time, governed platform', 'accent' => 'AI can rely on',
        'text' => 'Move from legacy warehouses and nightly batch jobs to an open platform for analytics, machine learning and AI agents.',
        'points' => ['Real-time data integration and quality', 'Cloud lakehouse migration', 'Governed data products for AI'],
        'cta' => ['Explore the programme', '/enterprise-data-ai-transformation'], 'more' => null,
        'icon' => 'fa-brain', 'glow' => ['#c95be8', '#1b6cff'], 'art' => 'flow',
        'data' => [['fa-server', 'Legacy data'], ['fa-water', 'Open lakehouse'], ['fa-robot', 'AI agents']],
    ],

[
        'tag' => 'Data and analytics', 'title' => 'Dashboards your teams will', 'accent' => 'use every day',
        'text' => 'Business intelligence on Qlik Sense, Power BI and Vizlib that turns raw data into decisions.',
        'points' => ['Interactive dashboards and self-service BI', 'Predictive and conversational analytics', 'Analytics embedded in your own applications'],
        'cta' => ['Explore analytics', '/datavisualization'], 'more' => ['BI and embedded analytics', '/bi'],
        'icon' => 'fa-chart-pie', 'glow' => ['#009845', '#1b6cff'], 'art' => 'chart',
        'data' => [38, 62, 48, 78, 58, 92, 70],
    ],

    [
        'tag' => 'KAN', 'title' => 'Empowering enterprises with', 'accent' => 'data and technology',
        'text' => 'KAN delivers cutting-edge analytics, cloud and digital solutions that help enterprises scale faster and smarter.',
        'points' => ['Authorised Qlik partner', 'Services and our own products', 'One accountable partner'],
        'cta' => ['Request a demo', '/contact'], 'more' => ['Explore our offerings', '#kn-services'],
        'icon' => 'fa-layer-group', 'glow' => ['#e0182a', '#5b4bff'], 'art' => 'tiles', 'card' => 'Services and products',
        'data' => [['fa-chart-pie', 'Analytics'], ['fa-diagram-project', 'Data integration'], ['fa-brain', 'Data and AI'], ['fa-cloud', 'Cloud'], ['fa-user-tie', 'IT staffing'], ['fa-table-columns', 'CRM, ATS, HRMS']],
    ],
    
    [
        'tag' => 'Data integration and quality', 'title' => 'Trusted data, moving in', 'accent' => 'real time',
        'text' => 'Talend and Qlik Replicate pipelines that move and clean data in real time.',
        'points' => ['Real-time replication from any source', 'Data quality and governance built in', 'Ready for warehouse, lakehouse and AI'],
        'cta' => ['Explore data integration', '/qlik'], 'more' => null,
        'icon' => 'fa-diagram-project', 'glow' => ['#00a37a', '#7c6cff'], 'art' => 'flow',
        'data' => [['fa-database', 'Sources'], ['fa-arrows-rotate', 'Move and clean'], ['fa-cubes', 'Trusted data']],
    ],
    
    [
        'tag' => 'KAN CRM', 'title' => 'Customers, deals and marketing in', 'accent' => 'one workspace',
        'text' => 'KAN CRM is our customer relationship management software for leads, deals and marketing, built by our own team.',
        'points' => ['Leads, deals and follow-ups', 'Sales and marketing together', 'Demonstrated on your own workflows'],
        'cta' => ['See KAN CRM', '/crm'], 'more' => ['Request a demo', '/contact'],
        'icon' => 'fa-handshake', 'glow' => ['#ff5a5f', '#7c6cff'], 'art' => 'board',
        'data' => [['Lead', 3], ['Proposal', 2], ['Won', 1]],
    ],
    [
        'tag' => 'KAN ATS', 'title' => 'Hiring managed from', 'accent' => 'job post to offer',
        'text' => 'KAN ATS is our applicant tracking system that brings candidates and hiring pipelines into one connected workspace.',
        'points' => ['Recruitment pipelines', 'Hiring analytics', 'Demonstrated on your own workflows'],
        'cta' => ['See KAN ATS', '/ats'], 'more' => ['Request a demo', '/contact'],
        'icon' => 'fa-users-gear', 'glow' => ['#4cc9f0', '#c95be8'], 'art' => 'board',
        'data' => [['Applied', 3], ['Interview', 2], ['Offer', 1]],
    ],
    [
        'tag' => 'KAN HRMS', 'title' => 'HR that runs from', 'accent' => 'hire to payroll',
        'text' => 'KAN HRMS brings employee records, leave, attendance and payroll into one configurable system.',
        'points' => ['Leave and holiday management', 'Time and attendance', 'Payroll and statutory compliance'],
        'cta' => ['See KAN HRMS', '/hrms'], 'more' => null,
        'icon' => 'fa-people-group', 'glow' => ['#ff8a3d', '#e0182a'], 'art' => 'rows',
        'data' => [['fa-id-card', 'Employee records'], ['fa-calendar-check', 'Leave and holiday'], ['fa-clock', 'Time and attendance'], ['fa-file-invoice-dollar', 'Payroll']],
    ],
    [
        'tag' => 'Professional Services(Staff Augmentation)', 'title' => 'The right people, in the right role,', 'accent' => 'at the right time',
        'text' => 'Build and flex your workforce so critical projects never wait for a hire.',
        'points' => ['Contract and contract-to-hire talent', 'Offshore delivery teams', 'Permanent recruitment'],
        'cta' => ['Explore staffing', '/staffing'], 'more' => null,
        'icon' => 'fa-user-tie', 'glow' => ['#e0182a', '#ff8a3d'], 'art' => 'rows',
        'data' => [['fa-file-contract', 'Contract staffing'], ['fa-user-check', 'Contract-to-hire'], ['fa-earth-asia', 'Offshore teams'], ['fa-briefcase', 'Permanent hiring']],
    ],
    [
        'tag' => 'Cloud Analytics', 'title' => 'Secure, scalable and', 'accent' => 'cost-efficient cloud',
        'text' => 'From strategy and migration to managed infrastructure on Azure, AWS and Google Cloud.',
        'points' => ['Cloud consulting and migration', 'Hybrid and multi-cloud solutions', 'DevOps and automation'],
        'cta' => ['Explore cloud analytics', '/cloudanalytics'], 'more' => null,
        'icon' => 'fa-cloud', 'glow' => ['#1b6cff', '#4cc9f0'], 'art' => 'tiles',
        'data' => [['fa-compass', 'Strategy'], ['fa-truck-fast', 'Migration'], ['fa-cloud', 'Azure'], ['fa-cloud', 'AWS'], ['fa-cloud', 'Google Cloud'], ['fa-gears', 'DevOps']],
    ],
];

$khCount = count($khSlides);
$khLink = function ($to) { return \Illuminate\Support\Str::startsWith($to, '#') ? $to : url($to); };
@endphp

<style>
.kh{--deep:#080820;--red:#ED1C24;--red-soft:#ff8a8e;--grad:linear-gradient(100deg,#ff5a5f 0%,#c95be8 52%,#7c6cff 100%);
  position:relative;overflow:hidden;background:var(--deep);color:#fff;font-family:Poppins,system-ui,-apple-system,"Segoe UI",sans-serif;line-height:1.6;-webkit-font-smoothing:antialiased}
.kh *,.kh *::before,.kh *::after{box-sizing:border-box}
.kh::before{content:"";position:absolute;inset:0;z-index:1;background-image:linear-gradient(rgb(255 255 255 / .05) 1px,transparent 1px),linear-gradient(90deg,rgb(255 255 255 / .05) 1px,transparent 1px);background-size:64px 64px;-webkit-mask-image:radial-gradient(1000px 620px at 30% 40%,#000,transparent);mask-image:radial-gradient(1000px 620px at 30% 40%,#000,transparent);pointer-events:none}
.kh-wrap{max-width:1240px;margin:0 auto;padding:0 24px}
:where(.kh) :is(h1,h2,p,ul,ol){margin:0;padding:0}
:where(.kh) :is(ul,ol){list-style:none}
.kh a{text-decoration:none}
.kh :is(a,button):focus-visible{outline:3px solid var(--red-soft);outline-offset:3px}

/* slides sit on top of each other; the tallest one sets the height */
.kh-slides{position:relative;z-index:2;display:grid}
.kh-slide{grid-area:1 / 1;position:relative;display:flex;align-items:center;min-height:clamp(600px,88vh,780px);padding:clamp(116px,9vw,140px) 0 112px;opacity:0;visibility:hidden;transition:opacity .7s ease,visibility 0s linear .7s}
.kh-slide.is-on{opacity:1;visibility:visible;transition:opacity .7s ease,visibility 0s}
.kh-glow{position:absolute;inset:0;overflow:hidden;pointer-events:none}
.kh-glow i{position:absolute;border-radius:50%;filter:blur(90px);opacity:.7}
.kh-glow i:nth-child(1){width:560px;height:560px;right:-120px;top:-180px;background:var(--g1)}
.kh-glow i:nth-child(2){width:520px;height:520px;left:-160px;bottom:-240px;background:var(--g2)}
.kh-grid{position:relative;width:100%;display:grid;grid-template-columns:minmax(0,1.08fr) minmax(0,.92fr);gap:clamp(28px,5vw,80px);align-items:center}

/* text side */
.kh-tag{display:inline-flex;align-items:center;gap:10px;padding:7px 16px 7px 12px;border-radius:99px;font-size:.88rem;font-weight:500;background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .2);-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px)}
.kh-tag::before{content:"";width:9px;height:9px;border-radius:50%;background:#3ddc84}
.kh-title{font-size:clamp(2.1rem,4.3vw,3.9rem);font-weight:600;line-height:1.05;letter-spacing:-.045em;color:#fff;margin-top:20px;text-wrap:balance}
.kh-title span{background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent;padding-bottom:.1em;display:inline-block}
.kh-text{font-size:clamp(1.02rem,1.3vw,1.18rem);color:rgb(255 255 255 / .82);max-width:50ch;margin-top:16px}
.kh-points{display:flex;flex-wrap:wrap;gap:8px 20px;margin-top:18px;font-size:.93rem;color:rgb(255 255 255 / .86)}
.kh-points li{display:flex;align-items:center;gap:8px}
.kh-points i{width:20px;height:20px;border-radius:50%;display:grid;place-items:center;background:var(--grad);font-size:.56rem}
.kh-cta{display:flex;flex-wrap:wrap;gap:12px;margin-top:28px}
.kh-btn{position:relative;display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:52px;padding:0 26px;border-radius:99px;font-weight:600;font-size:1rem;background:var(--red);color:#fff;overflow:hidden;transition:transform .25s,box-shadow .25s,background .25s,color .25s}
.kh-btn:hover{color:#fff;transform:translateY(-2px);box-shadow:0 18px 34px -12px rgb(237 28 36 / .75)}
.kh-btn i{font-size:.85rem;transition:transform .25s}
.kh-btn:hover i{transform:translateX(4px)}
.kh-btn--glass{background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .3);-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px)}
.kh-btn--glass:hover{background:#fff;color:#191946;box-shadow:0 18px 34px -16px #000}

/* content eases in when its slide becomes active */
.kh-js .kh-slide .kh-copy>*,.kh-js .kh-slide .kh-card{opacity:0;transform:translateY(22px)}
.kh-js .kh-slide.is-on .kh-copy>*,.kh-js .kh-slide.is-on .kh-card{opacity:1;transform:none;transition:opacity .7s cubic-bezier(.2,.7,.2,1),transform .7s cubic-bezier(.2,.7,.2,1);transition-delay:calc(.12s + var(--n,0) * .08s)}
.kh-copy>:nth-child(2){--n:1}.kh-copy>:nth-child(3){--n:2}.kh-copy>:nth-child(4){--n:3}.kh-copy>:nth-child(5){--n:4}
.kh-card{--n:2}

/* banner card */
.kh-card{position:relative;border-radius:28px;padding:22px;background:linear-gradient(135deg,rgb(255 255 255 / .14),rgb(255 255 255 / .04));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .18),0 40px 70px -36px #000;-webkit-backdrop-filter:blur(14px);backdrop-filter:blur(14px)}
.kh-card-top{display:flex;align-items:center;gap:14px;margin-bottom:18px}
.kh-card-top>i{flex:none;width:54px;height:54px;border-radius:16px;display:grid;place-items:center;background:var(--grad);font-size:1.2rem;box-shadow:0 12px 24px -10px rgb(201 91 232 / .9)}
.kh-card-top b{display:block;font-weight:600;font-size:1.1rem;letter-spacing:-.015em;line-height:1.25}
.kh-card-top small{display:block;font-size:.8rem;color:rgb(255 255 255 / .62)}
.kh-art{border-radius:18px;background:rgb(8 8 32 / .5);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .1);padding:18px;min-height:230px;display:grid;align-content:center}
/* art: icon tiles */
.kh-tiles{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
.kh-tiles li{display:grid;justify-items:center;gap:8px;padding:16px 8px;border-radius:14px;background:rgb(255 255 255 / .06);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .1);font-size:.8rem;font-weight:500;text-align:center;line-height:1.3}
.kh-tiles i{font-size:1.15rem;color:var(--red-soft)}
/* art: bar chart */
.kh-chart{display:flex;align-items:flex-end;gap:10px;height:190px;padding-top:8px;border-bottom:1px solid rgb(255 255 255 / .18)}
.kh-chart li{flex:1;height:var(--h);border-radius:8px 8px 0 0;background:linear-gradient(180deg,var(--g1),rgb(255 255 255 / .12));transform-origin:bottom}
.kh-chart li:nth-child(even){background:linear-gradient(180deg,var(--g2),rgb(255 255 255 / .12))}
.kh-js .kh-slide .kh-chart li{transform:scaleY(.15)}
.kh-js .kh-slide.is-on .kh-chart li{transform:none;transition:transform .9s cubic-bezier(.2,.7,.2,1);transition-delay:calc(.3s + var(--b) * .07s)}
/* art: flow */
.kh-flow{display:grid;grid-template-columns:1fr auto 1fr auto 1fr;align-items:center;gap:8px}
.kh-flow li{display:grid;justify-items:center;gap:10px;padding:20px 8px;border-radius:16px;background:rgb(255 255 255 / .06);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .12);font-size:.82rem;font-weight:500;text-align:center;line-height:1.3}
.kh-flow li i{width:46px;height:46px;border-radius:14px;display:grid;place-items:center;background:rgb(255 255 255 / .1);font-size:1.05rem}
.kh-flow li:nth-child(3){background:linear-gradient(150deg,color-mix(in srgb,var(--g1) 45%,transparent),color-mix(in srgb,var(--g2) 35%,transparent))}
.kh-flow li:nth-child(3) i{background:var(--grad)}
.kh-flow .kh-arrow{padding:0;background:none;box-shadow:none;color:rgb(255 255 255 / .55);font-size:.9rem}
/* art: board */
.kh-board{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;align-items:start}
.kh-board>li{border-radius:14px;background:rgb(255 255 255 / .05);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .1);padding:10px}
.kh-board b{display:block;font-size:.78rem;font-weight:600;color:rgb(255 255 255 / .75);margin-bottom:8px}
.kh-board span{display:block;height:34px;border-radius:9px;margin-top:6px;background:linear-gradient(90deg,rgb(255 255 255 / .16),rgb(255 255 255 / .06));position:relative}
.kh-board span::before{content:"";position:absolute;left:9px;top:9px;width:16px;height:16px;border-radius:50%;background:var(--g1);opacity:.9}
.kh-board span::after{content:"";position:absolute;left:33px;right:12px;top:14px;height:6px;border-radius:6px;background:rgb(255 255 255 / .28)}
.kh-board>li:last-child span{background:linear-gradient(90deg,color-mix(in srgb,var(--g2) 55%,transparent),rgb(255 255 255 / .08))}
/* art: rows */
.kh-rows{display:grid;gap:9px}
.kh-rows li{display:grid;grid-template-columns:38px minmax(0,1fr) 22px;gap:12px;align-items:center;padding:10px 12px;border-radius:13px;background:rgb(255 255 255 / .06);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .1);font-size:.9rem;font-weight:500}
.kh-rows li>i:first-child{width:38px;height:38px;border-radius:11px;display:grid;place-items:center;background:rgb(255 255 255 / .1);font-size:.9rem;color:var(--red-soft)}
.kh-rows li>i:last-child{width:22px;height:22px;border-radius:50%;display:grid;place-items:center;background:var(--grad);font-size:.58rem}

/* controls */
.kh-bar{position:absolute;z-index:3;left:0;right:0;bottom:30px}
.kh-bar .kh-wrap{display:flex;align-items:center;gap:14px}
.kh-dots{display:flex;align-items:center;gap:8px;flex:1;min-width:0}
.kh-dots button{flex:0 1 44px;height:24px;padding:0;border:0;background:none;cursor:pointer;position:relative}
.kh-dots button::before,.kh-dots button::after{content:"";position:absolute;left:0;top:10px;height:4px;border-radius:4px}
.kh-dots button::before{right:0;background:rgb(255 255 255 / .26);transition:background .2s}
.kh-dots button:hover::before{background:rgb(255 255 255 / .5)}
.kh-dots button::after{width:0;background:#fff}
.kh-dots button[aria-current="true"]{flex-basis:76px}
.kh-dots button[aria-current="true"]::after{width:100%}
.kh.is-playing .kh-dots button[aria-current="true"]::after{animation:kh-fill var(--kh-time,5s) linear forwards}
@keyframes kh-fill{from{width:0}to{width:100%}}
.kh-count{font-size:.86rem;font-weight:600;font-variant-numeric:tabular-nums;color:rgb(255 255 255 / .7);white-space:nowrap}
.kh-nav{display:flex;gap:8px}
.kh-nav button{width:44px;height:44px;border-radius:50%;border:0;display:grid;place-items:center;background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .28);color:#fff;font-size:.85rem;cursor:pointer;transition:background .2s,color .2s}
.kh-nav button:hover{background:#fff;color:#191946}
.kh-bar[hidden]{display:none}

@media (max-width:1040px){
  .kh-grid{grid-template-columns:1fr}
  .kh-card{max-width:560px}
  .kh-art{min-height:0}
  .kh-chart{height:140px}
  .kh-slide{min-height:0;align-items:flex-start;padding-top:112px}
}
@media (max-width:720px){
  .kh-slide{padding:104px 0 104px}
  .kh-card{display:none}
  .kh-points{flex-direction:column;gap:8px}
  .kh-cta .kh-btn{flex:1 1 100%}
  .kh-count{display:none}
  .kh-dots button{flex-basis:26px}
  .kh-dots button[aria-current="true"]{flex-basis:46px}
}
@media (prefers-reduced-motion:reduce){
  .kh-slide,.kh-slide.is-on,.kh-js .kh-slide.is-on .kh-copy>*,.kh-js .kh-slide.is-on .kh-card,.kh-js .kh-slide.is-on .kh-chart li,.kh-btn,.kh-btn i{transition:none}
  .kh.is-playing .kh-dots button[aria-current="true"]::after{animation:none;width:100%}
}
</style>

<section class="kh" id="kh-root" style="--kh-time:{{ $khSeconds }}s" role="region" aria-roledescription="carousel" aria-label="KAN Infocom services and products">
  <div class="kh-slides" id="kh-slides">
    @foreach ($khSlides as $i => $s)
      <div class="kh-slide {{ $i === 0 ? 'is-on' : '' }}" role="group" aria-roledescription="slide" aria-label="{{ $i + 1 }} of {{ $khCount }}: {{ $s['tag'] }}" style="--g1:{{ $s['glow'][0] }};--g2:{{ $s['glow'][1] }}" @if ($i > 0) aria-hidden="true" inert @endif>
        <div class="kh-glow" aria-hidden="true"><i></i><i></i></div>
        <div class="kh-wrap kh-grid">
          <div class="kh-copy">
            <span class="kh-tag">{{ $s['tag'] }}</span>
            @if ($i === 0)
              <h1 class="kh-title">{{ $s['title'] }} <span>{{ $s['accent'] }}</span></h1>
            @else
              <h2 class="kh-title">{{ $s['title'] }} <span>{{ $s['accent'] }}</span></h2>
            @endif
            <p class="kh-text">{{ $s['text'] }}</p>
            <ul class="kh-points">
              @foreach ($s['points'] as $p)
                <li><i class="fa-solid fa-check" aria-hidden="true"></i>{{ $p }}</li>
              @endforeach
            </ul>
            <div class="kh-cta">
              <a class="kh-btn" href="{{ $khLink($s['cta'][1]) }}">{{ $s['cta'][0] }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
              @if (!empty($s['more']))
                <a class="kh-btn kh-btn--glass" href="{{ $khLink($s['more'][1]) }}">{{ $s['more'][0] }}</a>
              @endif
            </div>
          </div>

          {{-- Banner drawing: decorative, so hidden from screen readers --}}
          <div class="kh-card" aria-hidden="true">
            <div class="kh-card-top">
              <i class="fa-solid {{ $s['icon'] }}"></i>
              <div><b>{{ $s['card'] ?? $s['tag'] }}</b><small>KAN Infocom</small></div>
            </div>
            <div class="kh-art">
              @if ($s['art'] === 'tiles')
                <ul class="kh-tiles">
                  @foreach ($s['data'] as [$icon, $label])
                    <li><i class="fa-solid {{ $icon }}"></i>{{ $label }}</li>
                  @endforeach
                </ul>
              @elseif ($s['art'] === 'chart')
                <ul class="kh-chart">
                  @foreach ($s['data'] as $b => $h)
                    <li style="--h:{{ $h }}%;--b:{{ $b }}"></li>
                  @endforeach
                </ul>
              @elseif ($s['art'] === 'flow')
                <ul class="kh-flow">
                  @foreach ($s['data'] as $n => [$icon, $label])
                    @if ($n > 0)<li class="kh-arrow"><i class="fa-solid fa-arrow-right"></i></li>@endif
                    <li><i class="fa-solid {{ $icon }}"></i>{{ $label }}</li>
                  @endforeach
                </ul>
              @elseif ($s['art'] === 'board')
                <ul class="kh-board">
                  @foreach ($s['data'] as [$col, $cards])
                    <li><b>{{ $col }}</b>@for ($c = 0; $c < $cards; $c++)<span></span>@endfor</li>
                  @endforeach
                </ul>
              @else
                <ul class="kh-rows">
                  @foreach ($s['data'] as [$icon, $label])
                    <li><i class="fa-solid {{ $icon }}"></i>{{ $label }}<i class="fa-solid fa-check"></i></li>
                  @endforeach
                </ul>
              @endif
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  {{-- Controls appear only when scripts are available; without them the first banner shows --}}
  <div class="kh-bar" id="kh-bar" hidden>
    <div class="kh-wrap">
      <div class="kh-dots" role="group" aria-label="Choose a banner">
        @foreach ($khSlides as $i => $s)
          <button type="button" data-kh-go="{{ $i }}" aria-label="Banner {{ $i + 1 }}: {{ $s['tag'] }}" @if ($i === 0) aria-current="true" @endif></button>
        @endforeach
      </div>
      <span class="kh-count" id="kh-count" aria-hidden="true">01 / {{ str_pad($khCount, 2, '0', STR_PAD_LEFT) }}</span>
      <div class="kh-nav">
        <button type="button" id="kh-prev" aria-label="Previous banner"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i></button>
        <button type="button" id="kh-play" aria-label="Pause the banners"><i class="fa-solid fa-pause" aria-hidden="true"></i></button>
        <button type="button" id="kh-next" aria-label="Next banner"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
      </div>
    </div>
  </div>
</section>

<script>
(function () {
  var root = document.getElementById('kh-root');
  if (!root) return;
  var slides = [].slice.call(root.querySelectorAll('.kh-slide'));
  var dots = [].slice.call(root.querySelectorAll('[data-kh-go]'));
  var bar = document.getElementById('kh-bar'), count = document.getElementById('kh-count');
  var play = document.getElementById('kh-play');
  if (slides.length < 2) return;

  var delay = {{ (int) $khSeconds }} * 1000;
  var calm = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var at = 0, timer = null;
  var stopped = calm;        // the visitor pressed pause (or prefers reduced motion)
  var held = false;          // pointer or keyboard focus is on the slider
  var pad = function (n) { return (n < 10 ? '0' : '') + n; };

  function show(n) {
    at = (n + slides.length) % slides.length;
    slides.forEach(function (s, i) {
      var on = i === at;
      s.classList.toggle('is-on', on);
      if (on) { s.removeAttribute('aria-hidden'); s.removeAttribute('inert'); }
      else { s.setAttribute('aria-hidden', 'true'); s.setAttribute('inert', ''); }
    });
    dots.forEach(function (d, i) { if (i === at) d.setAttribute('aria-current', 'true'); else d.removeAttribute('aria-current'); });
    if (count) count.textContent = pad(at + 1) + ' / ' + pad(slides.length);
    run();
  }

  // (re)start the 5 second countdown, unless paused, hovered or the tab is hidden
  function run() {
    clearTimeout(timer);
    root.classList.remove('is-playing');
    if (stopped || held || document.hidden) return;
    void root.offsetWidth;                       // restart the progress animation
    root.classList.add('is-playing');
    timer = setTimeout(function () { show(at + 1); }, delay);
  }

  function setStopped(v) {
    stopped = v;
    play.setAttribute('aria-label', v ? 'Play the banners' : 'Pause the banners');
    play.firstElementChild.className = 'fa-solid ' + (v ? 'fa-play' : 'fa-pause');
    run();
  }

  dots.forEach(function (d, i) { d.addEventListener('click', function () { show(i); }); });
  document.getElementById('kh-prev').addEventListener('click', function () { show(at - 1); });
  document.getElementById('kh-next').addEventListener('click', function () { show(at + 1); });
  play.addEventListener('click', function () { setStopped(!stopped); });

  // hold while a mouse is over the slider or keyboard focus is inside it (not for taps or clicks)
  var over = false, keyed = false;
  var hold = function () { held = over || keyed; run(); };
  root.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') { over = true; hold(); } });
  root.addEventListener('pointerleave', function () { over = false; hold(); });
  root.addEventListener('focusin', function (e) {
    var k = false; try { k = e.target.matches(':focus-visible'); } catch (err) {}
    keyed = k; hold();
  });
  root.addEventListener('focusout', function (e) { if (!root.contains(e.relatedTarget)) { keyed = false; hold(); } });
  document.addEventListener('visibilitychange', run);

  root.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowLeft') show(at - 1);
    else if (e.key === 'ArrowRight') show(at + 1);
  });

  // swipe on touch screens
  var x0 = null, y0 = null;
  root.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; y0 = e.touches[0].clientY; }, { passive: true });
  root.addEventListener('touchend', function (e) {
    if (x0 === null) return;
    var dx = e.changedTouches[0].clientX - x0, dy = e.changedTouches[0].clientY - y0;
    x0 = null;
    if (Math.abs(dx) > 48 && Math.abs(dx) > Math.abs(dy) * 1.4) show(at + (dx < 0 ? 1 : -1));
  }, { passive: true });

  root.classList.add('kh-js');
  bar.hidden = false;
  if (stopped) setStopped(true); else run();
})();
</script>
