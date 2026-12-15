@extends('layouts.app')

@section('title', 'KAN CRM | Customer Relationship Management Software')
@section('meta_description', 'KAN CRM is one platform for customers, sales and marketing: accounts, leads, deals, forecasting, campaigns, segmentation and integrations. Request a demo.')

@section('content')

@include('includes.header')

@php
    /* ------------------------------------------------------------------
     | Page content. Edit the lists below to change what the page shows.
     | ------------------------------------------------------------------ */
    $brochure = asset('brochures/KAN-CRM-Brochure.pdf');

    $strip = ['Customer management', 'Sales pipeline and deal tracking', 'Marketing automation', 'Task and activity management', 'Analytics and reports', 'Sales forecasting', 'Lists and segments', 'Website integration', 'Campaign API'];

    $pains = [
        ['fa-shuffle',        'Scattered customer information', 'Customer information is spread across different systems, so no one has a single customer view.'],
        ['fa-filter-circle-xmark', 'Missed sales opportunities', 'Potential leads and valuable opportunities slip through the cracks.'],
        ['fa-clock-rotate-left', 'Unorganized follow-ups',      'Inconsistent follow-ups lead to delayed responses and lost engagement.'],
        ['fa-eye-slash',      'Limited sales visibility',       'Without centralized reporting, tracking performance and spotting growth is difficult.'],
        ['fa-hand',           'Manual marketing activities',    'Manual processes consume valuable time and reduce marketing efficiency.'],
    ];

    /* id, tab name, heading, text, points, image file, image description, width, height */
    $areas = [
        ['dashboard', 'Dashboard', 'Your entire business on one dashboard',
            'Access real-time business information, monitor team activities, track sales performance and understand your entire CRM operation from one centralized view.',
            ['Real-time overview of accounts, contacts, leads, deals and tasks', 'Team performance tracking for every team member', 'AI insights on deals needing follow-up and leads awaiting response'],
            'kan-crm-dashboard.webp', 'KAN CRM dashboard with team performance overview and AI insights', 1058, 604],
        ['sales', 'Sales and forecast', 'Track sales performance. Plan for growth.',
            'Monitor sales targets, review actual revenue, analyse open opportunities and forecast business performance from one platform.',
            ['Sales performance against quota, weighted pipeline and closed won', 'Forecast versus actual revenue, month by month', 'Pipeline by stage and attainment for each sales representative'],
            'kan-crm-sales-forecast.webp', 'KAN CRM sales and forecast view with quota target, forecast versus actual revenue and pipeline by stage', 1618, 535],
        ['marketing', 'Marketing', 'Plan, automate and manage every marketing activity',
            'Run campaigns, automations, templates, landing pages, social media and email sequences from the same workspace as your sales data.',
            ['Campaigns with reach, engagement and conversion tracking', 'Automations and sequences triggered by new leads', 'Landing pages, templates and social scheduling in one place'],
            'kan-crm-marketing.webp', 'KAN CRM marketing management with campaign performance, landing pages and social media overview', 891, 655],
        ['lists', 'Lists and segments', 'Organize your contacts. Target smarter.',
            'Manage your marketing database by collecting, organizing and segmenting contacts in one centralized workspace.',
            ['Forms capture new contacts', 'Lists group contacts the way your business works', 'Segments filter by location, engagement and status to reach the right audience'],
            'kan-crm-lists-segments.webp', 'KAN CRM forms, contacts, lists, segments and contact overview', 1626, 502],
        ['email', 'Email settings', 'Control every sending detail',
            'Manage email delivery settings, sending infrastructure, domain identity and tracking preferences through one configuration workspace.',
            ['Sending servers and domains under your own identity', 'Tracking domains and bounce handling', 'Blacklist management for restricted contacts'],
            'kan-crm-email-settings.webp', 'KAN CRM email sending configuration with sending servers, sending domains and blacklist', 1610, 679],
        ['integrations', 'Integrations and API', 'Connect your platforms',
            'Connect your website, manage external integrations and use the Campaign API so your CRM and other business applications stay in step.',
            ['Website integration brings new leads straight into the CRM', 'Managed connections to external applications and webhooks', 'Campaign API with secure authentication'],
            'kan-crm-integrations.webp', 'KAN CRM website integration, external application connections and Campaign API', 1422, 560],
    ];

    $modules = [
        ['fa-people-group', 'My Team',         'Manage team members, ownership and individual performance through a centralized team view.'],
        ['fa-earth-asia',   'Global Accounts', 'Explore a centralized database of global business accounts and identify potential customers.'],
        ['fa-building',     'Accounts',        'Organize company information, account ownership, customer status and business relationships.'],
        ['fa-address-book', 'Contacts',        'Maintain customer contact information and build stronger professional relationships.'],
        ['fa-bullseye',     'Leads',           'Capture, organize and track potential customers through the lead management journey.'],
        ['fa-handshake',    'Deals',           'Manage sales opportunities, monitor deal stages and track progress towards closure.'],
        ['fa-list-check',   'Activities',      'Maintain a record of customer-related activities and sales interactions.'],
        ['fa-calendar-check','Tasks',          'Organize assignments, schedule follow-ups and monitor task progress and priorities.'],
    ];

    $steps = [
        ['fa-magnet',       'Lead management',       'Capture',  'Capture and manage high-quality leads.'],
        ['fa-folder-tree',  'Customer management',   'Organize', 'Keep every customer with complete account and contact details.'],
        ['fa-arrow-trend-up','Deal tracking',        'Progress', 'Track opportunities effectively from new to won.'],
        ['fa-comments',     'Customer interactions', 'Engage',   'Stay connected through activities, tasks and emails.'],
        ['fa-chart-column', 'Sales visibility',      'Measure',  'Monitor performance and forecast growth.'],
    ];

    $benefits = [
        ['fa-layer-group', 'Better organization', 'Keep customer, lead and deal information in one place and stay on top of daily activities.',
            ['Centralized customer and contact information', 'Organized lead and deal records', 'Structured tasks and activities', 'Easy access to business information']],
        ['fa-binoculars', 'Improved sales visibility', 'Track sales activities, monitor opportunities and plan for growth with real-time insights.',
            ['Sales performance overview', 'Deal tracking and opportunity visibility', 'Sales forecast visualization', 'Business performance indicators']],
        ['fa-heart', 'Better customer management', 'Build stronger relationships with organized customer data and meaningful interactions.',
            ['Organized customer accounts and contacts', 'Customer interaction history', 'Email and activity management', 'Tasks and follow-up tracking']],
        ['fa-bullhorn', 'Connected marketing', 'Plan, manage and track marketing activities in one place, for better engagement and results.',
            ['Campaign management', 'Marketing contact organization', 'Social media management', 'Email templates, automation and sequences']],
    ];

    $faqs = [
        ['What is KAN CRM?', 'KAN CRM is a centralized platform designed to organize customer information, manage sales opportunities, track business activities and support marketing operations in one unified workspace.'],
        ['Which modules does KAN CRM include?', 'Core CRM management covers My Team, Global Accounts, Accounts, Contacts, Leads, Deals, Activities and Tasks. Alongside these are the dashboard, sales and forecast reporting, marketing management, lists and segmentation, email settings and integrations.'],
        ['Does KAN CRM include marketing tools?', 'Yes. Marketing management covers campaigns, automations, templates, landing pages, social media scheduling and email sequences, with contact lists and segments to target the right audience.'],
        ['Can KAN CRM connect with our website and other applications?', 'Yes. Website integration brings new leads from your site into the CRM, connections to external applications are managed centrally, and the Campaign API lets other systems exchange campaign data with secure authentication.'],
        ['How does KAN CRM help sales managers?', 'Managers see quota targets, weighted pipeline, closed-won revenue, forecast versus actual revenue and pipeline by stage, together with performance for each team member, on one dashboard.'],
        ['Can we send email from our own domain?', 'Yes. Sending servers, sending domains, sending identity, tracking domains and a blacklist of restricted contacts are managed in the settings workspace.'],
        ['How can we see KAN CRM in action?', 'Request a free demo. Our team will walk you through the platform and discuss how it can support your business operations.'],
    ];

    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'SoftwareApplication',
                'name' => 'KAN CRM',
                'applicationCategory' => 'BusinessApplication',
                'operatingSystem' => 'Web',
                'url' => 'https://kaninfos.com/crm',
                'description' => 'KAN CRM is one platform for customers, sales and marketing: accounts, leads, deals, forecasting, campaigns, segmentation and integrations. Request a demo.',
                'image' => asset('images/products/kan-crm-overview.webp'),
                'featureList' => array_merge(array_column($areas, 1), array_column($modules, 1)),
                'publisher' => ['@type' => 'Organization', 'name' => 'KAN Infocom', 'url' => 'https://kaninfos.com/'],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://kaninfos.com'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'KAN CRM', 'item' => 'https://kaninfos.com/crm'],
                ],
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => array_map(function ($f) {
                    return ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]];
                }, $faqs),
            ],
        ],
    ];
@endphp

@verbatim
<style>
.kx{margin:0 calc(var(--bs-gutter-x,1.5rem) * -.5);--navy:#191946;--deep:#080820;--red:#ED1C24;--red-deep:#c5121a;--red-soft:#ff8a8e;--violet:#7c6cff;--sky:#4cc9f0;--ink:#14172b;--mute:#5a6178;--line:#e1e4ee;--soft:#f4f5fa;--ok:#0f7b4f;--grad:linear-gradient(100deg,#ff5a5f 0%,#c95be8 52%,#7c6cff 100%);
  font-family:Poppins,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--ink);font-size:1rem;line-height:1.6;background:#fff;-webkit-font-smoothing:antialiased;overflow-x:clip}
.kx *,.kx *::before,.kx *::after{box-sizing:border-box}
.kx-wrap{max-width:1240px;margin:0 auto;padding:0 24px}
:where(.kx) :is(h1,h2,h3){font-family:inherit;margin:0}
:where(.kx) p{margin:0}
:where(.kx) :is(ul,ol){margin:0;padding:0;list-style:none}
:where(.kx) fieldset{border:0;margin:0;padding:0;min-width:0}
.kx a{text-decoration:none}
.kx h2{font-size:clamp(1.9rem,3.4vw,2.9rem);font-weight:600;line-height:1.08;letter-spacing:-.035em;color:var(--navy);text-wrap:balance}
.kx-grad{background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.kx-lead{color:var(--mute);font-size:1.05rem;max-width:56ch;margin-top:12px}
.kx-sec{position:relative;padding:clamp(52px,5.4vw,84px) 0;scroll-margin-top:84px}
.kx-sec--soft{background:var(--soft)}
.kx-head{display:flex;flex-wrap:wrap;align-items:end;justify-content:space-between;gap:16px 32px;margin-bottom:clamp(24px,2.8vw,36px)}
.kx :is(a,button,input,textarea,select):focus-visible{outline:3px solid var(--red-soft);outline-offset:3px}
.kx-btn{position:relative;display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:52px;padding:0 26px;border-radius:99px;font:inherit;font-weight:600;font-size:1rem;border:0;background:var(--red);color:#fff;cursor:pointer;white-space:nowrap;overflow:hidden;transition:transform .25s cubic-bezier(.2,.7,.2,1),box-shadow .25s,background .2s,color .2s}
.kx-btn::before{content:"";position:absolute;inset:0;background:linear-gradient(110deg,transparent 30%,rgb(255 255 255 / .35) 50%,transparent 70%);transform:translateX(-120%);transition:transform .6s}
.kx-btn:hover{color:#fff;transform:translateY(-2px);box-shadow:0 18px 34px -12px rgb(237 28 36 / .75)}
.kx-btn:hover::before{transform:translateX(120%)}
.kx-btn[disabled]{opacity:.7;cursor:progress;transform:none;box-shadow:none}
.kx-btn--glass{background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .3);backdrop-filter:blur(8px)}
.kx-btn--glass:hover{background:#fff;color:var(--navy);box-shadow:0 18px 34px -16px #000}
.kx-btn--navy{background:var(--navy)}
.kx-btn--navy:hover{box-shadow:0 18px 34px -14px rgb(25 25 70 / .85)}
.kx-btn--ghost{background:#fff;color:var(--navy);box-shadow:inset 0 0 0 1.5px var(--line)}
.kx-btn--ghost:hover{color:var(--navy);box-shadow:inset 0 0 0 1.5px var(--navy)}
.kx-btn i{font-size:.85rem;transition:transform .25s}
.kx-btn:hover i.fa-arrow-right{transform:translateX(4px)}

/* reveal on scroll: classes are added by script, so content is visible without JavaScript */
.kx-js [data-rv]{opacity:0;transform:translateY(28px) scale(.985);transition:opacity .8s cubic-bezier(.2,.7,.2,1),transform .8s cubic-bezier(.2,.7,.2,1);transition-delay:calc(var(--d,0) * 90ms)}
.kx-js [data-rv].is-in{opacity:1;transform:none}
/* cursor spotlight */
.kx-spot{position:relative;isolation:isolate}
.kx-spot::after{content:"";position:absolute;inset:0;border-radius:inherit;pointer-events:none;z-index:-1;opacity:0;transition:opacity .3s;background:radial-gradient(360px circle at var(--mx,50%) var(--my,50%),rgb(124 108 255 / .2),transparent 65%)}
.kx-spot:hover::after{opacity:1}

/* ---------- Hero ---------- */
.kx-hero{position:relative;color:#fff;overflow:hidden;padding:clamp(112px,8.6vw,132px) 0 0;background:var(--deep)}
.kx-aurora{position:absolute;inset:0;overflow:hidden;pointer-events:none}
.kx-aurora i{position:absolute;border-radius:50%;filter:blur(90px);opacity:.75;will-change:transform}
.kx-aurora i:nth-child(1){width:560px;height:560px;right:-120px;top:-180px;background:#e0182a;animation:kx-drift 16s ease-in-out infinite alternate}
.kx-aurora i:nth-child(2){width:520px;height:520px;left:-160px;bottom:-220px;background:#5b4bff;animation:kx-drift 20s ease-in-out infinite alternate-reverse}
.kx-aurora i:nth-child(3){width:380px;height:380px;left:42%;top:30%;background:#1b6cff;opacity:.38;animation:kx-drift 24s ease-in-out infinite alternate}
@keyframes kx-drift{0%{transform:translate3d(0,0,0) scale(1)}100%{transform:translate3d(60px,40px,0) scale(1.18)}}
.kx-hero::before{content:"";position:absolute;inset:0;background-image:linear-gradient(rgb(255 255 255 / .05) 1px,transparent 1px),linear-gradient(90deg,rgb(255 255 255 / .05) 1px,transparent 1px);background-size:64px 64px;mask-image:radial-gradient(1000px 620px at 30% 30%,#000,transparent 78%);-webkit-mask-image:radial-gradient(1000px 620px at 30% 30%,#000,transparent 78%)}
.kx-hero-grid{position:relative;display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);gap:clamp(28px,5vw,80px);align-items:center;padding-bottom:clamp(40px,4.6vw,64px)}
.kx-pill{display:inline-flex;align-items:center;gap:10px;padding:7px 16px 7px 12px;border-radius:99px;font-size:.88rem;font-weight:500;color:#fff;background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .2);backdrop-filter:blur(8px);transition:background .2s}
.kx-pill:hover{background:rgb(255 255 255 / .16);color:#fff}
.kx-pill b{font-weight:600}
.kx-pill i{font-size:.7rem;opacity:.8}
.kx-dot{width:9px;height:9px;border-radius:50%;background:#3ddc84;animation:kx-pulse 2s infinite}
@keyframes kx-pulse{0%{box-shadow:0 0 0 0 rgb(61 220 132 / .65)}70%{box-shadow:0 0 0 10px rgb(61 220 132 / 0)}100%{box-shadow:0 0 0 0 rgb(61 220 132 / 0)}}
.kx-hero h1{font-size:clamp(2.5rem,4.9vw,4.4rem);font-weight:600;line-height:1;letter-spacing:-.045em;color:#fff;margin-top:22px}
.kx-hero h1 span{display:block;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent;padding-bottom:.12em}
.kx-hero-lead{font-size:clamp(1.05rem,1.3vw,1.2rem);color:rgb(255 255 255 / .8);max-width:46ch;margin-top:14px}
.kx-hero-cta{display:flex;flex-wrap:wrap;gap:12px;margin-top:30px}
/* tool marquee */
.kx-marquee{position:relative;display:flex;align-items:center;gap:24px;border-top:1px solid rgb(255 255 255 / .12);padding:16px 0;background:rgb(255 255 255 / .03);backdrop-filter:blur(6px)}
.kx-marquee>span{flex:none;padding-left:max(24px,calc((100vw - 1240px) / 2 + 24px));font-size:.86rem;font-weight:600;color:rgb(255 255 255 / .6)}
.kx-track{display:flex;overflow:hidden;flex:1;mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);-webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
.kx-track ul{display:flex;flex:none;gap:12px;padding-right:12px;animation:kx-scroll 34s linear infinite}
.kx-track:hover ul{animation-play-state:paused}
@keyframes kx-scroll{to{transform:translateX(-100%)}}
.kx-track li{display:flex;align-items:center;gap:9px;white-space:nowrap;font-size:.92rem;font-weight:500;color:rgb(255 255 255 / .86);padding:7px 16px;border-radius:99px;box-shadow:inset 0 0 0 1px rgb(255 255 255 / .16)}
.kx-track li i{color:var(--red-soft);font-size:.8rem}

@keyframes kx-float{0%,100%{transform:translate3d(0,0,0)}50%{transform:translate3d(0,-8px,0)}}

/* ---------- About: hero stats ---------- */
.kx-hero h1{font-size:clamp(2.1rem,3.9vw,3.5rem);line-height:1.06}
.kx-hero h1 span{display:inline}
.kx-stats{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.kx-stats li{padding:22px 24px;border-radius:22px;background:linear-gradient(135deg,rgb(255 255 255 / .14),rgb(255 255 255 / .04));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .18),0 30px 60px -30px #000;backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);animation:kx-float 7s ease-in-out infinite;animation-delay:calc(var(--i,0) * -1.7s)}
.kx-stats b{display:block;font-size:clamp(2.2rem,3.6vw,3.2rem);font-weight:600;line-height:1;letter-spacing:-.04em;font-variant-numeric:tabular-nums;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.kx-stats li>span{display:block;margin-top:8px;font-size:.95rem;color:rgb(255 255 255 / .78)}
.kx-track li img{height:18px;width:auto}

/* ---------- Who we are ---------- */
.kx-two{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);gap:clamp(28px,5vw,72px);align-items:center}
.kx-two p+p{margin-top:14px}
.kx-two p{color:var(--mute);font-size:1.03rem}
.kx-two p.kx-strong{color:var(--navy);font-weight:600;font-size:1.12rem}
.kx-ticks{display:grid;gap:10px;margin-top:20px}
.kx-ticks li{display:grid;grid-template-columns:28px minmax(0,1fr);gap:12px;align-items:start;font-size:.98rem}
.kx-ticks i{width:28px;height:28px;border-radius:50%;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:.7rem}
.kx-video{position:relative;display:block;width:100%;aspect-ratio:16/10;border:0;padding:0;border-radius:28px;overflow:hidden;cursor:pointer;background:linear-gradient(135deg,#191946,#2a1f55);box-shadow:0 50px 80px -50px rgb(25 25 70 / .9);transition:transform .4s cubic-bezier(.2,.7,.2,1)}
.kx-video:hover{transform:translateY(-4px) scale(1.01)}
.kx-video img{width:100%;height:100%;object-fit:cover;display:block;opacity:.8;transition:opacity .25s,transform .6s}
.kx-video:hover img{opacity:1;transform:scale(1.05)}
.kx-video span{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);width:84px;height:84px;border-radius:50%;background:var(--red);color:#fff;display:grid;place-items:center;font-size:1.5rem;box-shadow:0 0 0 14px rgb(255 255 255 / .22);animation:kx-ring 2.4s infinite}
@keyframes kx-ring{0%{box-shadow:0 0 0 0 rgb(255 255 255 / .5)}70%{box-shadow:0 0 0 22px rgb(255 255 255 / 0)}100%{box-shadow:0 0 0 0 rgb(255 255 255 / 0)}}
.kx-video em{position:absolute;left:0;right:0;bottom:0;padding:40px 22px 18px;font-style:normal;font-size:.92rem;font-weight:600;color:#fff;text-align:left;background:linear-gradient(transparent,rgb(8 8 32 / .9))}
.kx-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}

/* ---------- Services ---------- */
.kx-svc{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.kx-svc a{display:flex;flex-direction:column;padding:24px;border-radius:24px;background:#fff;color:var(--ink);box-shadow:inset 0 0 0 1px var(--line);overflow:hidden;transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.kx-svc a::before{content:"";position:absolute;left:0;right:0;top:0;height:5px;background:var(--grad);transform:scaleX(0);transform-origin:left;transition:transform .45s cubic-bezier(.2,.7,.2,1)}
.kx-svc a:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 44px 64px -44px rgb(25 25 70 / .95)}
.kx-svc a:hover::before{transform:none}
.kx-svc a>i{width:52px;height:52px;border-radius:16px;display:grid;place-items:center;background:var(--navy);color:#fff;font-size:1.1rem;margin-bottom:18px;transition:background .3s,transform .3s}
.kx-svc a:hover>i{background:var(--red);transform:rotate(-6deg) scale(1.05)}
.kx-svc h3{font-size:1.14rem;font-weight:600;letter-spacing:-.02em;color:var(--navy);line-height:1.25}
.kx-svc p{color:var(--mute);font-size:.93rem;margin:8px 0 18px}
.kx-svc em{margin-top:auto;font-style:normal;font-weight:600;font-size:.9rem;color:var(--red-deep);display:inline-flex;align-items:center;gap:8px}
.kx-svc em i{font-size:.72rem;transition:transform .25s}
.kx-svc a:hover em i{transform:translateX(5px)}
.kx-svc a.kx-svc-cta{background:var(--grad);box-shadow:none;color:#fff;justify-content:space-between}
.kx-svc a.kx-svc-cta h3,.kx-svc a.kx-svc-cta p,.kx-svc a.kx-svc-cta em{color:#fff}
.kx-svc a.kx-svc-cta::before{display:none}

/* ---------- Dark bands: products, journey ---------- */
.kx-dark{position:relative;overflow:hidden;background:var(--deep);color:#fff}
.kx-dark .kx-aurora i{opacity:.45}
.kx-dark .kx-wrap{position:relative}
.kx-dark h2{color:#fff}
.kx-dark .kx-lead{color:rgb(255 255 255 / .75)}
.kx-prod{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.kx-prod a{display:flex;flex-direction:column;padding:28px;border-radius:26px;color:#fff;background:linear-gradient(135deg,rgb(255 255 255 / .12),rgb(255 255 255 / .03));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .16);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);transition:transform .35s cubic-bezier(.2,.7,.2,1),background .3s,box-shadow .3s}
.kx-prod a:hover{color:#fff;transform:translateY(-6px);background:linear-gradient(135deg,rgb(255 255 255 / .2),rgb(255 255 255 / .07));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .42),0 40px 60px -40px #000}
.kx-prod a>i{width:58px;height:58px;border-radius:18px;display:grid;place-items:center;background:var(--grad);font-size:1.25rem;box-shadow:0 14px 26px -12px rgb(201 91 232 / .9);margin-bottom:22px}
.kx-prod small{font-size:.8rem;font-weight:600;color:var(--red-soft)}
.kx-prod h3{font-size:1.5rem;font-weight:600;letter-spacing:-.03em;color:#fff;margin-top:2px}
.kx-prod p{color:rgb(255 255 255 / .76);font-size:.97rem;margin:10px 0 24px}
.kx-prod em{margin-top:auto;display:flex;align-items:center;justify-content:space-between;padding-top:18px;border-top:1px solid rgb(255 255 255 / .16);font-style:normal;font-weight:600}
.kx-prod em i{width:42px;height:42px;border-radius:50%;display:grid;place-items:center;background:#fff;color:var(--navy);font-size:.85rem;transition:transform .25s,background .25s,color .25s}
.kx-prod a:hover em i{background:var(--red);color:#fff;transform:rotate(-45deg)}

/* ---------- Partners ---------- */
.kx-part{display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr);gap:clamp(24px,4.6vw,64px);align-items:center}
.kx-part ul{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
.kx-part li{height:96px;display:grid;place-items:center;padding:18px;border-radius:20px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .3s,box-shadow .3s}
.kx-part li:hover{transform:translateY(-4px);box-shadow:inset 0 0 0 1px #c9cde0,0 30px 44px -34px rgb(25 25 70 / .9)}
.kx-part img{max-width:100%;max-height:54px;width:auto;height:auto;object-fit:contain}
.kx-part li.kx-part-txt{font-weight:600;color:var(--navy);font-size:1.02rem;text-align:center;line-height:1.3}

/* ---------- Clients ---------- */
.kx-logos{overflow:hidden;margin-top:6px;mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);-webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
.kx-logos ul{display:flex;gap:16px;width:max-content;padding:6px 0;animation:kx-slide 50s linear infinite}
.kx-logos:hover ul{animation-play-state:paused}
.kx-logos li{flex:none;width:190px;height:92px;display:grid;place-items:center;background:#fff;border-radius:20px;padding:18px 22px;box-shadow:inset 0 0 0 1px var(--line)}
.kx-logos img{max-width:100%;max-height:56px;width:auto;height:auto;object-fit:contain}
@keyframes kx-slide{to{transform:translateX(calc(-50% - 8px))}}
.kx-inds{display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin-top:26px}
.kx-inds li{display:flex;align-items:center;gap:10px;padding:10px 20px;border-radius:99px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);font-weight:600;color:var(--navy);font-size:.95rem}
.kx-inds i{color:var(--red);font-size:.85rem}
.kx-center{text-align:center}
.kx-center .kx-lead{margin-left:auto;margin-right:auto}
.kx-more{margin-top:26px}

/* ---------- Offices ---------- */
.kx-off{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.kx-off li{position:relative;padding:28px;border-radius:26px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);overflow:hidden;transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.kx-off li::before{content:"";position:absolute;left:0;right:0;top:0;height:5px;background:linear-gradient(90deg,var(--navy),#2f5fd0)}
.kx-off li:last-child::before{background:linear-gradient(90deg,var(--red),#ff6a5f)}
.kx-off li:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 44px 64px -44px rgb(25 25 70 / .95)}
.kx-off-top{display:flex;align-items:center;justify-content:space-between;gap:12px}
.kx-ico{width:76px;height:76px;border-radius:50%;display:grid;place-items:center;color:var(--navy);background:linear-gradient(160deg,#fff,#eef0fa);box-shadow:0 12px 22px -12px rgb(25 25 70 / .5),inset 0 0 0 1px var(--line)}
.kx-ico svg{width:50px;height:50px;display:block}
.kx-off time{font-size:.86rem;font-weight:600;padding:6px 14px;border-radius:99px;background:var(--soft);color:var(--navy);font-variant-numeric:tabular-nums}
.kx-off small{display:block;font-size:.82rem;font-weight:600;color:var(--red-deep);margin-top:20px}
.kx-off h3{font-size:1.5rem;font-weight:600;letter-spacing:-.03em;color:var(--navy)}
.kx-off p{color:var(--mute);font-size:.96rem;margin-top:8px}

/* ---------- Vision and mission ---------- */
.kx-vm{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.kx-vm article{position:relative;padding:clamp(26px,3vw,40px);border-radius:28px;overflow:hidden}
.kx-vm article:first-child{background:linear-gradient(155deg,#191946,#0b0b26 75%);color:#fff}
.kx-vm article:last-child{background:var(--grad);color:#fff}
.kx-vm i{font-size:1.3rem;width:56px;height:56px;border-radius:18px;display:grid;place-items:center;background:rgb(255 255 255 / .14);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .22);margin-bottom:22px}
.kx-vm small{font-size:.86rem;font-weight:600;opacity:.8}
.kx-vm p{font-size:clamp(1.25rem,2vw,1.6rem);font-weight:500;line-height:1.35;letter-spacing:-.02em;margin-top:6px}

/* ---------- Journey ---------- */
.kx-timenav{display:flex;gap:10px}
.kx-timenav[hidden]{display:none}
.kx-timenav button{width:50px;height:50px;border-radius:50%;border:0;background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .28);color:#fff;font-size:.95rem;cursor:pointer;transition:background .2s,opacity .2s}
.kx-timenav button:hover:not(:disabled){background:var(--red);box-shadow:none}
.kx-timenav button:disabled{opacity:.35;cursor:default}
.kx-time{display:flex;gap:20px;overflow-x:auto;scroll-snap-type:x mandatory;padding:8px 2px 14px;scrollbar-width:thin;scrollbar-color:rgb(255 255 255 / .3) transparent;-webkit-overflow-scrolling:touch}
.kx-time::-webkit-scrollbar{height:6px}
.kx-time::-webkit-scrollbar-thumb{background:rgb(255 255 255 / .3);border-radius:6px}
.kx-time li{position:relative;flex:0 0 280px;scroll-snap-align:start;padding-top:40px;display:flex}
.kx-time li::after{content:"";position:absolute;top:14px;left:0;right:-20px;height:2px;background:linear-gradient(90deg,#ff5a5f,#7c6cff);opacity:.55}
.kx-time li:last-child::after{right:0;background:linear-gradient(90deg,#7c6cff,transparent)}
.kx-time li::before{content:"";position:absolute;z-index:1;top:6px;left:24px;width:18px;height:18px;border-radius:50%;background:#fff;box-shadow:0 0 0 5px rgb(237 28 36 / .7)}
.kx-time div{flex:1;padding:22px;border-radius:22px;background:linear-gradient(135deg,rgb(255 255 255 / .1),rgb(255 255 255 / .03));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .15);transition:transform .3s,box-shadow .3s}
.kx-time li:hover div{transform:translateY(-5px);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .45)}
.kx-time b{display:block;font-size:2.2rem;font-weight:600;line-height:1;letter-spacing:-.04em;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.kx-time h3{font-size:1.1rem;font-weight:600;color:#fff;margin-top:12px}
.kx-time p{font-size:.93rem;color:rgb(255 255 255 / .76);margin-top:6px}

/* ---------- Why ---------- */
.kx-why{display:grid;grid-template-columns:repeat(5,1fr);gap:14px}
.kx-why li{padding:24px 22px;border-radius:24px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.kx-why li:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 40px 60px -44px rgb(25 25 70 / .9)}
.kx-why i{width:50px;height:50px;border-radius:15px;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:1.05rem;margin-bottom:16px}
.kx-why h3{font-size:1.1rem;font-weight:600;color:var(--navy);letter-spacing:-.015em}
.kx-why p{color:var(--mute);font-size:.92rem;margin-top:6px}

/* ---------- FAQ ---------- */
.kx-faq-grid{display:grid;grid-template-columns:minmax(0,380px) minmax(0,1fr);gap:clamp(24px,4.6vw,64px);align-items:start}
.kx-faq{display:grid;gap:10px}
.kx-faq details{border-radius:20px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:box-shadow .25s}
.kx-faq details[open]{box-shadow:inset 0 0 0 1.5px var(--navy),0 30px 44px -36px rgb(25 25 70 / .9)}
.kx-faq summary{list-style:none;display:flex;align-items:center;justify-content:space-between;gap:16px;padding:18px 22px;cursor:pointer;font-weight:600;color:var(--navy);font-size:1.04rem;border-radius:20px}
.kx-faq summary::-webkit-details-marker{display:none}
.kx-faq summary i{flex:none;width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--soft);font-size:.78rem;transition:transform .3s,background .3s,color .3s}
.kx-faq details[open] summary i{transform:rotate(45deg);background:var(--red);color:#fff}
.kx-faq p{padding:0 22px 20px;color:var(--mute);font-size:.98rem;max-width:70ch}

/* ---------- CTA ---------- */
.kx-cta{position:relative;overflow:hidden;border-radius:36px;padding:clamp(34px,5vw,68px);text-align:center;color:#fff;background:var(--deep)}
.kx-cta>*{position:relative}
.kx-cta .kx-aurora{position:absolute}
.kx-cta h2{color:#fff;font-size:clamp(2rem,4vw,3.3rem)}
.kx-cta p{color:rgb(255 255 255 / .8);font-size:1.08rem;max-width:52ch;margin:14px auto 0}
.kx-cta div.kx-hero-cta{justify-content:center}

@media (max-width:1040px){
  .kx-hero-grid,.kx-two,.kx-part,.kx-faq-grid{grid-template-columns:1fr}
  .kx-t1{grid-column:span 12;grid-row:span 1}
  .kx-svc{grid-template-columns:repeat(2,1fr)}
  .kx-prod,.kx-off{grid-template-columns:1fr}
  .kx-why{grid-template-columns:repeat(2,1fr)}
  .kx-stats li{animation:none}
}
@media (max-width:720px){
  .kx-wrap{padding:0 16px}
  .kx-hero{padding-top:104px}
  .kx-aurora i{filter:blur(70px)}
  .kx-aurora i:nth-child(1){width:300px;height:300px;right:-110px;top:-110px;opacity:.6}
  .kx-aurora i:nth-child(2){width:320px;height:320px}
  .kx-aurora i:nth-child(3){display:none}
  .kx-hero-cta .kx-btn{flex:1 1 100%}
  .kx-marquee>span{display:none}
  .kx-stats li{padding:18px}
  .kx-svc,.kx-vm,.kx-why{grid-template-columns:1fr}
  .kx-part ul{grid-template-columns:repeat(2,1fr)}
  .kx-time li{flex-basis:84%}
  .kx-cta{border-radius:26px}
  .kx-head{align-items:start}
}
@media (prefers-reduced-motion:reduce){
  .kx *,.kx *::before,.kx *::after{animation:none!important;transition:none!important}
  .kx-logos ul{flex-wrap:wrap;justify-content:center;width:auto}.kx-logos li[aria-hidden]{display:none}.kx-logos{mask-image:none;-webkit-mask-image:none}
}

/* ================= Home-specific ================= */
/* intro band sits under the hero banner, so it needs no room for the fixed menu */


.kx-sec--tight{padding:clamp(34px,3.6vw,52px) 0}
.kx-trust{text-align:center;font-weight:600;color:var(--navy);font-size:1.05rem}

/* goal finder */
.kx-goal{display:grid;grid-template-columns:minmax(0,400px) minmax(0,1fr);gap:18px;align-items:stretch}
.kx-goals{display:grid;gap:10px;align-content:start}
.kx-goals button{font:inherit;text-align:left;display:grid;grid-template-columns:46px minmax(0,1fr) 20px;gap:14px;align-items:center;padding:14px 18px 14px 14px;border-radius:20px;border:0;background:#fff;color:var(--ink);box-shadow:inset 0 0 0 1px var(--line);cursor:pointer;transition:transform .3s cubic-bezier(.2,.7,.2,1),box-shadow .3s,background .3s}
.kx-goals button>i:first-child{width:46px;height:46px;border-radius:14px;display:grid;place-items:center;background:var(--soft);color:var(--navy);font-size:1rem;transition:background .3s,color .3s}
.kx-goals button b{font-weight:600;font-size:1.02rem;color:var(--navy);line-height:1.3}
.kx-goals button>i:last-child{font-size:.8rem;color:#b3b8cc;transition:transform .3s,color .3s}
.kx-goals button:hover{transform:translateX(4px);box-shadow:inset 0 0 0 1px var(--navy)}
.kx-goals button[aria-selected="true"]{background:var(--navy);box-shadow:0 26px 40px -26px rgb(25 25 70 / .95);transform:translateX(8px)}
.kx-goals button[aria-selected="true"] b{color:#fff}
.kx-goals button[aria-selected="true"]>i:first-child{background:var(--grad);color:#fff}
.kx-goals button[aria-selected="true"]>i:last-child{color:#fff;transform:translateX(3px)}
.kx-answer{position:relative;overflow:hidden;border-radius:28px;padding:clamp(26px,3.4vw,46px);background:var(--deep);color:#fff;display:flex;flex-direction:column;justify-content:center;min-height:100%}
.kx-answer[hidden]{display:none}
.kx-answer>*{position:relative}
.kx-answer .kx-aurora{position:absolute}
.kx-answer .kx-aurora i{opacity:.55}
.kx-js .kx-answer:not([hidden])>*:not(.kx-aurora){animation:kx-pane .5s cubic-bezier(.2,.7,.2,1) both}
@keyframes kx-pane{from{opacity:0;transform:translateY(14px)}}
.kx-answer small{font-size:.86rem;font-weight:600;color:var(--red-soft)}
.kx-answer h3{font-size:clamp(1.6rem,2.7vw,2.3rem);font-weight:600;letter-spacing:-.035em;line-height:1.12;color:#fff;margin-top:6px;max-width:20ch}
.kx-answer p{color:rgb(255 255 255 / .8);font-size:1.04rem;max-width:54ch;margin-top:12px}
.kx-answer ul{display:grid;gap:9px;margin-top:20px}
.kx-answer li{display:grid;grid-template-columns:26px minmax(0,1fr);gap:12px;align-items:center;font-size:.98rem}
.kx-answer li i{width:26px;height:26px;border-radius:50%;display:grid;place-items:center;background:var(--grad);font-size:.66rem}
.kx-answer .kx-hero-cta{margin-top:26px}

/* services bento (dark) */
.kx-bento{display:grid;grid-template-columns:repeat(4,1fr);grid-auto-rows:minmax(190px,auto);gap:16px}
.kx-bento>*{position:relative;isolation:isolate;display:flex;flex-direction:column;padding:24px;border-radius:24px;color:#fff;overflow:hidden;background:linear-gradient(135deg,rgb(255 255 255 / .1),rgb(255 255 255 / .03));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .14);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s,background .3s}
.kx-bento>*::after{content:"";position:absolute;inset:0;z-index:-1;opacity:0;transition:opacity .3s;background:radial-gradient(340px circle at var(--mx,50%) var(--my,50%),rgb(255 90 95 / .28),transparent 65%)}
.kx-bento>*:hover{color:#fff;transform:translateY(-6px);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .42),0 40px 60px -40px #000}
.kx-bento>*:hover::after{opacity:1}
.kx-bento>*>i{width:50px;height:50px;border-radius:15px;display:grid;place-items:center;background:rgb(255 255 255 / .1);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .18);font-size:1.05rem;margin-bottom:16px;transition:background .3s,transform .3s}
.kx-bento>*:hover>i{background:var(--red);transform:rotate(-6deg) scale(1.05)}
.kx-bento h3{font-size:1.14rem;font-weight:600;letter-spacing:-.02em;color:#fff;line-height:1.25}
.kx-bento p{color:rgb(255 255 255 / .72);font-size:.92rem;margin:8px 0 16px}
.kx-bento em{margin-top:auto;font-style:normal;font-weight:600;font-size:.9rem;color:var(--red-soft);display:inline-flex;align-items:center;gap:8px}
.kx-bento em i{font-size:.72rem;transition:transform .25s}
.kx-bento>*:hover em i{transform:translateX(5px)}
.kx-bento>*.kx-feat{grid-column:span 2;grid-row:span 2;padding:clamp(26px,3vw,38px);background:linear-gradient(150deg,rgb(237 28 36 / .34),rgb(124 108 255 / .22) 60%,rgb(255 255 255 / .04))}
.kx-feat small{font-size:.82rem;font-weight:600;color:var(--red-soft)}
.kx-bento .kx-feat h3{font-size:clamp(1.6rem,2.6vw,2.2rem);letter-spacing:-.035em;margin-top:4px;line-height:1.1}
.kx-bento .kx-feat p{font-size:1.02rem;max-width:44ch;color:rgb(255 255 255 / .82)}
.kx-chart{margin-top:auto;padding-top:10px}
.kx-chart svg{display:block;width:100%;height:auto;overflow:visible}
.kx-chart .ln{fill:none;stroke:url(#kx-g);stroke-width:3.2;stroke-linecap:round;stroke-linejoin:round;stroke-dasharray:620;stroke-dashoffset:620}
.kx-chart .ar{fill:url(#kx-a);opacity:0}
.kx-chart .pt{fill:#fff;opacity:0}
.is-in .kx-chart .ln,.kx:not(.kx-js) .kx-chart .ln{animation:kx-draw 2.2s .3s cubic-bezier(.3,.7,.2,1) forwards}
.is-in .kx-chart .ar,.kx:not(.kx-js) .kx-chart .ar{animation:kx-fade 1.2s 1.4s forwards}
.is-in .kx-chart .pt,.kx:not(.kx-js) .kx-chart .pt{animation:kx-fade .5s 2.2s forwards}
@keyframes kx-draw{to{stroke-dashoffset:0}}
@keyframes kx-fade{to{opacity:1}}
.kx-bento>*.kx-ask{background:var(--grad);box-shadow:none;justify-content:space-between}
.kx-bento>*.kx-ask p,.kx-bento>*.kx-ask em{color:#fff}

/* product switcher */
.kx-seg{display:flex;gap:6px;padding:6px;border-radius:99px;background:#fff;box-shadow:inset 0 0 0 1px var(--line)}
.kx-seg button{font:inherit;font-size:.95rem;font-weight:600;padding:10px 24px;border-radius:99px;border:0;background:transparent;color:var(--ink);cursor:pointer;transition:background .2s,color .2s,box-shadow .2s}
.kx-seg button[aria-selected="true"]{background:var(--navy);color:#fff;box-shadow:0 10px 18px -10px rgb(25 25 70 / .9)}
.kx-show{display:grid;grid-template-columns:minmax(0,.85fr) minmax(0,1.15fr);gap:clamp(24px,4.6vw,64px);align-items:center}
.kx-show[hidden]{display:none}
.kx-js .kx-show:not([hidden]){animation:kx-pane .5s cubic-bezier(.2,.7,.2,1)}
.kx-show small{font-size:.86rem;font-weight:600;color:var(--red-deep)}
.kx-show h3{font-size:clamp(1.7rem,2.9vw,2.5rem);font-weight:600;letter-spacing:-.035em;line-height:1.1;color:var(--navy);margin-top:6px}
.kx-show p{color:var(--mute);font-size:1.04rem;margin-top:12px}
.kx-show .kx-ticks{margin-top:18px}
.kx-show .kx-hero-cta{margin-top:26px}
.kx-shot{margin:0;border-radius:22px;overflow:hidden;background:#fff;box-shadow:0 60px 90px -50px rgb(25 25 70 / .8),inset 0 0 0 1px var(--line);transform:perspective(1400px) rotateY(-6deg) rotateX(2deg);transition:transform .6s cubic-bezier(.2,.7,.2,1)}
.kx-shot:hover{transform:none}
.kx-shot div{display:flex;gap:7px;padding:12px 16px;background:#eef0f7}
.kx-shot div span{width:11px;height:11px;border-radius:50%;background:#cfd3e2}
.kx-shot div span:first-child{background:#ff6b6b}
.kx-shot img{display:block;width:100%;height:auto}
.kx-also{margin-top:26px;padding:16px 22px;border-radius:18px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px 24px;color:var(--mute)}
.kx-also b{color:var(--navy);font-weight:600}
.kx-also a{font-weight:600;color:var(--red-deep);white-space:nowrap}

/* case studies */
.kx-cases{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.kx-cases a{position:relative;display:flex;flex-direction:column;justify-content:flex-end;min-height:340px;padding:26px;border-radius:26px;overflow:hidden;color:#fff;background:var(--deep);transition:transform .4s cubic-bezier(.2,.7,.2,1),box-shadow .4s}
.kx-cases a:hover{color:#fff;transform:translateY(-6px);box-shadow:0 50px 70px -46px rgb(25 25 70 / .95)}
.kx-cases img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.55;transition:transform .8s cubic-bezier(.2,.7,.2,1),opacity .4s}
.kx-cases a:hover img{transform:scale(1.08);opacity:.4}
.kx-cases a::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgb(8 8 32 / .1) 0%,rgb(8 8 32 / .92) 78%)}
.kx-cases a>*:not(img){position:relative;z-index:1}
.kx-cases span{align-self:flex-start;font-size:.8rem;font-weight:600;padding:5px 13px;border-radius:99px;background:var(--red);margin-bottom:auto}
.kx-cases h3{font-size:1.3rem;font-weight:600;letter-spacing:-.02em;line-height:1.25;color:#fff}
.kx-cases em{margin-top:14px;font-style:normal;font-weight:600;font-size:.92rem;display:inline-flex;align-items:center;gap:8px;color:var(--red-soft)}
.kx-cases em i{font-size:.72rem;transition:transform .25s}
.kx-cases a:hover em i{transform:translateX(5px)}

/* about row */
.kx-places{display:grid;gap:12px}
.kx-places li{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:4px 16px;align-items:center;padding:18px 22px;border-radius:20px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .3s,box-shadow .3s}
.kx-places li:hover{transform:translateX(6px);box-shadow:inset 0 0 0 1px var(--navy)}
.kx-places b{font-weight:600;color:var(--navy);font-size:1.12rem}
.kx-places span{grid-column:1;color:var(--mute);font-size:.92rem}
.kx-places time{grid-row:1 / span 2;grid-column:2;font-size:.88rem;font-weight:600;padding:6px 14px;border-radius:99px;background:var(--soft);color:var(--navy);font-variant-numeric:tabular-nums}

/* partner logos, large and moving */
.kx-plogos{overflow:hidden;mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);-webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
.kx-plogos ul{display:flex;gap:18px;width:max-content;padding:6px 0;animation:kx-slide 40s linear infinite reverse}
.kx-plogos:hover ul{animation-play-state:paused}
.kx-plogos li{flex:none;width:230px;height:120px;display:grid;place-items:center;background:#fff;border-radius:22px;padding:22px 28px;box-shadow:inset 0 0 0 1px var(--line)}
.kx-plogos img{max-width:100%;max-height:74px;width:auto;height:auto;object-fit:contain}

@media (max-width:1040px){
  .kx-goal,.kx-show{grid-template-columns:1fr}
  .kx-goals button[aria-selected="true"],.kx-goals button:hover{transform:none}
  .kx-bento{grid-template-columns:repeat(2,1fr)}
  .kx-cases{grid-template-columns:1fr}
  .kx-cases a{min-height:260px}
  .kx-shot{transform:none}
}
@media (max-width:720px){
  .kx-bento{grid-template-columns:1fr;grid-auto-rows:auto}
  .kx-bento>*.kx-feat{grid-column:auto;grid-row:auto}
  .kx-goals{grid-auto-flow:column;grid-auto-columns:minmax(230px,78%);overflow-x:auto;scroll-snap-type:x mandatory;padding-bottom:6px;scrollbar-width:none}
  .kx-goals::-webkit-scrollbar{display:none}
  .kx-goals button{scroll-snap-align:start}
  .kx-seg{width:100%}
  .kx-seg button{flex:1;padding:10px 8px}
  .kx-plogos li{width:170px;height:96px;padding:16px 20px}
  .kx-plogos img{max-height:58px}
}
@media (prefers-reduced-motion:reduce){
  .kx-plogos ul{flex-wrap:wrap;justify-content:center;width:auto}.kx-plogos li[aria-hidden]{display:none}.kx-plogos{mask-image:none;-webkit-mask-image:none}
  .kx-chart .ln{stroke-dashoffset:0}.kx-chart .ar,.kx-chart .pt{opacity:1}
}
/* floating role cards */
.kx-stack{position:relative;display:grid;gap:14px;perspective:1200px}
.kx-stack-in{display:grid;gap:14px;transform:rotateX(var(--rx,0deg)) rotateY(var(--ry,-8deg));transform-style:preserve-3d;transition:transform .35s cubic-bezier(.2,.7,.2,1)}
.kx-role{position:relative;display:grid;grid-template-columns:54px minmax(0,1fr) 40px;gap:16px;align-items:center;padding:18px 20px;border-radius:22px;color:#fff;background:linear-gradient(135deg,rgb(255 255 255 / .14),rgb(255 255 255 / .04));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .18),0 30px 60px -30px #000;backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);margin-left:calc(var(--i,0) * 26px);margin-right:calc((2 - var(--i,0)) * 26px);animation:kx-float 7s ease-in-out infinite;animation-delay:calc(var(--i,0) * -2.2s);transition:background .25s,box-shadow .25s}
@keyframes kx-float{0%,100%{transform:translate3d(0,0,0)}50%{transform:translate3d(0,-9px,24px)}}
.kx-role:hover{color:#fff;background:linear-gradient(135deg,rgb(255 255 255 / .26),rgb(255 255 255 / .1));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .5),0 30px 60px -24px #000}
.kx-role>i:first-child{width:54px;height:54px;border-radius:16px;display:grid;place-items:center;background:var(--grad);font-size:1.15rem;box-shadow:0 12px 24px -10px rgb(201 91 232 / .9)}
.kx-role small{display:block;font-size:.78rem;font-weight:600;color:var(--red-soft)}
.kx-role b{display:block;font-weight:600;font-size:1.12rem;line-height:1.25;letter-spacing:-.015em}
.kx-role span{display:block;font-size:.88rem;color:rgb(255 255 255 / .7);margin-top:2px}
.kx-role>i:last-child{width:40px;height:40px;border-radius:50%;display:grid;place-items:center;background:#fff;color:var(--navy);font-size:.85rem;transition:transform .25s,background .25s,color .25s}
.kx-role:hover>i:last-child{background:var(--red);color:#fff;transform:rotate(-45deg)}
/* ---------- Hiring timeline ---------- */
.kx-line{position:relative;display:grid;grid-template-columns:repeat(6,1fr);gap:20px}
.kx-line::before,.kx-line::after{content:"";position:absolute;left:28px;right:28px;top:27px;height:3px;border-radius:3px;background:#dfe2ee}
.kx-line::after{background:var(--grad);transform:scaleX(var(--p,0));transform-origin:left;transition:transform .2s linear}
.kx-line li{position:relative;z-index:1}
.kx-line li>i{width:56px;height:56px;border-radius:50%;display:grid;place-items:center;background:#fff;color:var(--navy);font-size:1.1rem;box-shadow:inset 0 0 0 2px #dfe2ee,0 0 0 8px var(--soft);transition:background .4s,color .4s,box-shadow .4s,transform .4s}
.kx-line li.is-done>i{background:var(--navy);color:#fff;box-shadow:inset 0 0 0 2px var(--navy),0 0 0 8px var(--soft);transform:scale(1.06)}
.kx-line small{display:block;font-size:.82rem;font-weight:600;color:var(--red-deep);margin-top:18px}
.kx-line b{display:block;font-weight:600;color:var(--navy);font-size:1.15rem;letter-spacing:-.015em}
.kx-line span{display:block;color:var(--mute);font-size:.94rem;margin-top:4px;max-width:28ch}


.kx-role{grid-template-columns:54px minmax(0,1fr) 40px}
.kx-role span{color:rgb(255 255 255 / .74)}
.kx-line span{max-width:24ch}
.kx-line b{font-size:1.06rem}
/* module explorer */
.kx-mod{display:grid;grid-template-columns:minmax(0,330px) minmax(0,1fr);gap:18px;align-items:start}
.kx-panel{border-radius:28px;background:#fff;box-shadow:inset 0 0 0 1px var(--line),0 50px 80px -60px rgb(25 25 70 / .9);overflow:hidden;scroll-margin-top:100px}
.kx-panel[hidden]{display:none}
.kx-js .kx-panel:not([hidden]){animation:kx-pane .5s cubic-bezier(.2,.7,.2,1)}
.kx-panel-top{display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,.9fr);gap:clamp(20px,3vw,40px);align-items:center;padding:clamp(24px,3vw,40px)}
.kx-panel small{font-size:.84rem;font-weight:600;color:var(--red-deep)}
.kx-panel h3{font-size:clamp(1.6rem,2.6vw,2.2rem);font-weight:600;letter-spacing:-.035em;line-height:1.12;color:var(--navy);margin-top:4px}
.kx-panel p{color:var(--mute);font-size:1.02rem;margin-top:12px}
.kx-panel figure{margin:0;border-radius:20px;overflow:hidden;background:var(--soft);aspect-ratio:4/3;display:grid;place-items:center}
.kx-panel figure img{width:100%;height:100%;object-fit:contain;display:block;padding:10px}
.kx-feats{display:grid;grid-template-columns:repeat(4,1fr);gap:1px;background:var(--line);border-top:1px solid var(--line)}
.kx-feats li{display:flex;align-items:center;gap:10px;padding:16px 18px;background:#fff;font-size:.93rem;font-weight:500;color:var(--navy);transition:background .2s}
.kx-feats li:hover{background:var(--soft)}
.kx-feats i{flex:none;width:24px;height:24px;border-radius:50%;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:.62rem}
.kx:not(.kx-js) .kx-panel+.kx-panel{margin-top:18px}
/* benefits */
.kx-why{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.kx-why li{padding:26px 24px;border-radius:24px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.kx-why li:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 40px 60px -44px rgb(25 25 70 / .9)}
.kx-why i{width:52px;height:52px;border-radius:16px;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:1.1rem;margin-bottom:18px}
.kx-why h3{font-size:1.14rem;font-weight:600;color:var(--navy);letter-spacing:-.015em}
.kx-why p{color:var(--mute);font-size:.94rem;margin-top:6px}
@media (max-width:1040px){
  .kx-mod{grid-template-columns:1fr}
  .kx-panel-top{grid-template-columns:1fr}
  .kx-feats{grid-template-columns:repeat(2,1fr)}
  .kx-why{grid-template-columns:repeat(2,1fr)}
  .kx-stack-in{transform:none!important}
  .kx-role{margin-left:0;margin-right:0}
  .kx-line{grid-template-columns:1fr;gap:22px}
  .kx-line::before,.kx-line::after{left:27px;right:auto;top:28px;bottom:28px;width:3px;height:auto}
  .kx-line::after{transform:scaleY(var(--p,0));transform-origin:top}
  .kx-line li{display:grid;grid-template-columns:56px minmax(0,1fr);gap:0 20px;align-items:start}
  .kx-line li>i{grid-row:1 / span 3}
  .kx-line small{margin-top:2px}
  .kx-line span{max-width:none}
}
@media (max-width:720px){
  .kx-why{grid-template-columns:1fr}
  .kx-feats{grid-template-columns:1fr}
  .kx-role{padding:14px;grid-template-columns:46px minmax(0,1fr) 36px;gap:12px;border-radius:18px;animation:none}
  .kx-role>i:first-child{width:46px;height:46px;border-radius:14px}
  .kx-role b{font-size:1rem}
  .kx-role>i:last-child{width:36px;height:36px}
}

.kx-hero h1 span{display:block}
.kx-bento--3{grid-template-columns:repeat(3,1fr);grid-auto-rows:auto}
/* hero diagram: sources -> cloud platform -> outcomes */
.kx-flow{display:grid;grid-template-columns:minmax(0,1fr) 44px minmax(0,1.15fr) 44px minmax(0,1fr);align-items:center;padding:22px;border-radius:28px;background:linear-gradient(135deg,rgb(255 255 255 / .1),rgb(255 255 255 / .03));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .16),0 40px 70px -40px #000;backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px)}
.kx-flow ul{display:grid;gap:10px}
.kx-flow li{display:flex;align-items:center;gap:10px;padding:11px 12px;border-radius:14px;background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .14);font-size:.86rem;font-weight:500;line-height:1.25}
.kx-flow li i{flex:none;width:30px;height:30px;border-radius:9px;display:grid;place-items:center;background:rgb(255 255 255 / .12);font-size:.8rem;color:var(--red-soft)}
.kx-flow small{display:block;font-size:.76rem;font-weight:600;color:rgb(255 255 255 / .6);margin-bottom:10px}
.kx-wire{position:relative;height:100%;min-height:150px}
.kx-wire::before{content:"";position:absolute;left:0;right:0;top:50%;height:2px;background:linear-gradient(90deg,#ff5a5f,#7c6cff);opacity:.5}
.kx-wire i{position:absolute;top:50%;left:0;width:9px;height:9px;margin-top:-4px;border-radius:50%;background:#fff;box-shadow:0 0 12px 3px rgb(255 138 142 / .9);animation:kx-wire 2.2s linear infinite}
.kx-wire i:nth-child(2){animation-delay:-1.1s}
@keyframes kx-wire{from{left:-4px;opacity:0}15%{opacity:1}85%{opacity:1}to{left:calc(100% - 5px);opacity:0}}
.kx-hub{position:relative;text-align:center;padding:26px 16px;border-radius:22px;background:var(--grad);box-shadow:0 24px 50px -20px rgb(201 91 232 / .9)}
.kx-hub::before,.kx-hub::after{content:"";position:absolute;inset:-8px;border-radius:28px;border:1px solid rgb(255 255 255 / .35);animation:kx-ring 2.8s ease-out infinite}
.kx-hub::after{animation-delay:-1.4s}
@keyframes kx-ring{from{transform:scale(.96);opacity:.9}to{transform:scale(1.12);opacity:0}}
.kx-hub>i{font-size:2rem}
.kx-hub b{display:block;font-weight:600;font-size:1.02rem;line-height:1.25;margin-top:10px}
.kx-hub div{display:flex;flex-wrap:wrap;justify-content:center;gap:6px;margin-top:12px}
.kx-hub span{font-size:.74rem;font-weight:600;padding:4px 10px;border-radius:99px;background:rgb(255 255 255 / .22)}
/* results */
.kx-wins{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.kx-wins li{padding:30px 28px;border-radius:26px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.kx-wins li:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 44px 64px -44px rgb(25 25 70 / .95)}
.kx-wins small{font-size:.84rem;font-weight:600;color:var(--red-deep)}
.kx-wins b{display:block;font-size:clamp(2.6rem,4.4vw,3.8rem);font-weight:600;line-height:1;letter-spacing:-.045em;margin:10px 0 12px;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.kx-wins b.kx-word{font-size:clamp(1.9rem,3vw,2.6rem);line-height:1.1}
.kx-wins p{color:var(--mute);font-size:1rem}
@media (max-width:1040px){.kx-bento--3{grid-template-columns:repeat(2,1fr)}.kx-wins{grid-template-columns:1fr}}
@media (max-width:720px){
  .kx-bento--3{grid-template-columns:1fr}
  .kx-flow{grid-template-columns:1fr;gap:0;padding:16px}
  .kx-wire{min-height:34px;height:34px}
  .kx-wire::before{left:50%;right:auto;top:0;bottom:0;width:2px;height:auto;background:linear-gradient(#ff5a5f,#7c6cff)}
  .kx-wire i{left:50%;margin-left:-4px;margin-top:0;animation-name:kx-wire-v}
  .kx-flow ul{grid-template-columns:1fr}
  .kx-hub{margin:0 8px}
}
@keyframes kx-wire-v{from{top:-4px;opacity:0}15%{opacity:1}85%{opacity:1}to{top:calc(100% - 5px);opacity:0}}

/* ================= CRM page ================= */
.kx-hero-grid{grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr)}
.kx-hero .kx-shot{box-shadow:0 60px 100px -40px #000,0 0 0 1px rgb(255 255 255 / .2)}
.kx-shot figcaption{font-size:.76rem;color:var(--mute);padding:8px 14px;background:#fff;border-top:1px solid var(--line)}
.kx-builtby{margin-top:22px;font-size:.9rem;color:rgb(255 255 255 / .66)}
.kx-pain{display:grid;grid-template-columns:repeat(5,1fr);gap:14px}
.kx-pain li{padding:24px 22px;border-radius:24px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.kx-pain li:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 40px 60px -44px rgb(25 25 70 / .9)}
.kx-pain i{width:48px;height:48px;border-radius:14px;display:grid;place-items:center;background:#fdecee;color:var(--red);font-size:1rem;margin-bottom:16px}
.kx-pain h3{font-size:1.06rem;font-weight:600;color:var(--navy);letter-spacing:-.015em;line-height:1.25}
.kx-pain p{color:var(--mute);font-size:.92rem;margin-top:6px}
.kx-answerline{margin-top:20px;padding:18px 24px;border-radius:20px;background:var(--navy);color:#fff;font-weight:600;font-size:1.05rem;display:flex;align-items:center;gap:14px}
.kx-answerline i{flex:none;width:36px;height:36px;border-radius:50%;display:grid;place-items:center;background:var(--grad);font-size:.8rem}
.kx-seg{flex-wrap:wrap;border-radius:26px}
.kx-seg button{padding:10px 18px;font-size:.92rem}
.kx-show{grid-template-columns:minmax(0,.75fr) minmax(0,1.25fr);margin-top:6px}
.kx-show .kx-shot{transform:none}
.kx-bento--4{grid-auto-rows:auto}
.kx-bento--4>*:hover>i{background:var(--grad)}
.kx-line--5{grid-template-columns:repeat(5,1fr)}
.kx-line--5 span{max-width:26ch}
.kx-across{margin-top:26px;display:flex;flex-wrap:wrap;align-items:center;gap:10px 12px;color:var(--mute);font-size:.95rem}
.kx-across b{color:var(--navy);font-weight:600;margin-right:4px}
.kx-across span{display:inline-flex;align-items:center;gap:8px;padding:8px 16px;border-radius:99px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);font-weight:500;color:var(--navy)}
.kx-across i{color:var(--red);font-size:.8rem}
.kx-gain{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.kx-gain li{padding:26px 24px;border-radius:24px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.kx-gain>li:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 40px 60px -44px rgb(25 25 70 / .9)}
.kx-gain>li>i{width:52px;height:52px;border-radius:16px;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:1.1rem;margin-bottom:18px}
.kx-gain h3{font-size:1.16rem;font-weight:600;color:var(--navy);letter-spacing:-.015em}
.kx-gain p{color:var(--mute);font-size:.94rem;margin-top:6px}
.kx-gain ul{display:grid;gap:8px;margin-top:16px;padding-top:16px;border-top:1px solid var(--line)}
.kx-gain ul li{padding:0;border-radius:0;background:none;box-shadow:none;display:grid;grid-template-columns:18px minmax(0,1fr);gap:10px;font-size:.9rem;color:var(--ink)}
.kx-gain ul i{color:var(--ok);font-size:.78rem;margin-top:5px}
.kx-demo{display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,.9fr);gap:clamp(24px,4.6vw,64px);align-items:center}
.kx-demo h2{color:#fff}
.kx-demo>div>p{color:rgb(255 255 255 / .8);font-size:1.04rem;margin-top:12px;max-width:54ch}
.kx-demo .kx-ticks{color:#fff}
.kx-mail{margin-top:16px;font-size:.92rem;color:rgb(255 255 255 / .7)}
.kx-mail a{color:#fff;font-weight:600;text-decoration:underline}
.kx-bro{border-radius:26px;overflow:hidden;background:#fff;color:var(--ink);box-shadow:0 60px 100px -50px #000}
.kx-bro img{display:block;width:100%;height:auto}
.kx-bro div{padding:24px 26px 26px}
.kx-bro h3{font-size:1.25rem;font-weight:600;color:var(--navy);letter-spacing:-.02em}
.kx-bro p{color:var(--mute);font-size:.95rem;margin-top:6px}
.kx-bro small{display:block;font-size:.82rem;color:var(--mute);margin:12px 0 16px}
.kx-legal{margin-top:22px;font-size:.78rem;color:var(--mute);text-align:center;max-width:100ch;margin-left:auto;margin-right:auto}
@media (max-width:1040px){
  .kx-hero-grid,.kx-show,.kx-demo{grid-template-columns:1fr}
  .kx-hero .kx-shot{transform:none}
  .kx-pain{grid-template-columns:repeat(2,1fr)}
  .kx-gain{grid-template-columns:repeat(2,1fr)}
  .kx-line--5{grid-template-columns:1fr}
}
@media (max-width:720px){
  .kx-pain,.kx-gain{grid-template-columns:1fr}
  .kx-seg{flex-wrap:nowrap;overflow-x:auto;border-radius:99px;scrollbar-width:none;width:100%}
  .kx-seg::-webkit-scrollbar{display:none}
  .kx-seg button{flex:none;white-space:nowrap}
}
</style>
@endverbatim

<main class="kx" id="kx-root">

  {{-- ================= HERO ================= --}}
  <section class="kx-hero">
    <div class="kx-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="kx-wrap kx-hero-grid">
      <div>
        <span class="kx-pill"><span class="kx-dot"></span> KAN CRM: customer relationship management</span>
        <h1>Build stronger relationships. <span>Drive real growth.</span></h1>
        <p class="kx-hero-lead">KAN CRM is a centralized platform to organize customer information, manage sales opportunities, track business activities and support marketing operations, all in one unified workspace.</p>
        <div class="kx-hero-cta">
          <a class="kx-btn" href="#kx-demo">Request a demo <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <a class="kx-btn kx-btn--glass" href="{{ $brochure }}" download><i class="fa-solid fa-download" aria-hidden="true"></i> Download brochure</a>
        </div>
        <p class="kx-builtby">Built and supported by KAN Infocom, with teams in India, the UAE and the United States.</p>
      </div>
      <figure class="kx-shot">
        <div aria-hidden="true"><span></span><span></span><span></span></div>
        <img src="{{ asset('images/products/kan-crm-overview.webp') }}" alt="KAN CRM dashboard showing customers, leads, deals won, sales pipeline and team performance" width="961" height="639" fetchpriority="high" decoding="async">
        <figcaption>Illustrative screen with demo data</figcaption>
      </figure>
    </div>
    <div class="kx-marquee">
      <span>What it covers</span>
      <div class="kx-track">
        @foreach ([false, true] as $copy)
        <ul @if ($copy) aria-hidden="true" @endif>
          @foreach ($strip as $s)
          <li><i class="fa-solid fa-check" aria-hidden="true"></i> {{ $s }}</li>
          @endforeach
        </ul>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ================= CHALLENGES ================= --}}
  <section class="kx-sec kx-sec--soft" id="kx-challenges">
    <div class="kx-wrap">
      <div class="kx-head" data-rv>
        <div>
          <h2>Disconnected processes. <span class="kx-grad">Missed opportunities.</span></h2>
          <p class="kx-lead">When customer information, sales activities and marketing are scattered across platforms, relationships suffer and growth becomes inconsistent.</p>
        </div>
      </div>
      <ul class="kx-pain">
        @foreach ($pains as $p)
        <li data-rv style="--d:{{ $loop->index }}"><i class="fa-solid {{ $p[0] }}" aria-hidden="true"></i><h3>{{ $p[1] }}</h3><p>{{ $p[2] }}</p></li>
        @endforeach
      </ul>
      <p class="kx-answerline" data-rv><i class="fa-solid fa-check" aria-hidden="true"></i> One CRM brings customers, sales and marketing into a single connected workspace.</p>
    </div>
  </section>

  {{-- ================= PLATFORM EXPLORER ================= --}}
  <section class="kx-sec" id="kx-platform">
    <div class="kx-wrap">
      <div class="kx-head" data-rv>
        <div>
          <h2>One platform. <span class="kx-grad">Complete control.</span></h2>
          <p class="kx-lead">Select an area to see how KAN CRM connects customer management, sales, email and marketing.</p>
        </div>
      </div>
      <div class="kx-seg" role="tablist" aria-label="Areas of KAN CRM" data-rv>
        @foreach ($areas as $a)
        <button type="button" role="tab" id="kx-tab-{{ $a[0] }}" aria-controls="kx-area-{{ $a[0] }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $a[1] }}</button>
        @endforeach
      </div>
      <div style="margin-top:26px">
        @foreach ($areas as $a)
        <div class="kx-show" role="tabpanel" id="kx-area-{{ $a[0] }}" aria-labelledby="kx-tab-{{ $a[0] }}" tabindex="0" @if (! $loop->first) hidden @endif>
          <div>
            <small>{{ $a[1] }}</small>
            <h3>{{ $a[2] }}</h3>
            <p>{{ $a[3] }}</p>
            <ul class="kx-ticks">
              @foreach ($a[4] as $point)
              <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>{{ $point }}</span></li>
              @endforeach
            </ul>
          </div>
          <figure class="kx-shot">
            <div aria-hidden="true"><span></span><span></span><span></span></div>
            <img src="{{ asset('images/products/' . $a[5]) }}" alt="{{ $a[6] }}" width="{{ $a[7] }}" height="{{ $a[8] }}" loading="lazy" decoding="async">
          </figure>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ================= MODULES ================= --}}
  <section class="kx-sec kx-dark" id="kx-modules">
    <div class="kx-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="kx-wrap">
      <div class="kx-head" data-rv>
        <div>
          <h2>Every relationship. Every opportunity. <span class="kx-grad">One connected workspace.</span></h2>
          <p class="kx-lead">Eight modules keep teams, accounts, contacts and business activities connected.</p>
        </div>
      </div>
      <div class="kx-bento kx-bento--4">
        @foreach ($modules as $m)
        <article data-rv style="--d:{{ $loop->index % 4 }}">
          <i class="fa-solid {{ $m[0] }}" aria-hidden="true"></i>
          <h3>{{ $m[1] }}</h3>
          <p style="margin-bottom:0">{{ $m[2] }}</p>
        </article>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ================= HOW IT WORKS ================= --}}
  <section class="kx-sec kx-sec--soft" id="kx-how">
    <div class="kx-wrap">
      <div class="kx-head" data-rv>
        <div>
          <h2>From first contact to <span class="kx-grad">lasting relationships</span></h2>
          <p class="kx-lead">Five steps, one platform, nothing lost between them.</p>
        </div>
      </div>
      <ol class="kx-line kx-line--5" id="kx-line">
        @foreach ($steps as $s)
        <li><i class="fa-solid {{ $s[0] }}" aria-hidden="true"></i><small>{{ $s[1] }}</small><b>{{ $s[2] }}</b><span>{{ $s[3] }}</span></li>
        @endforeach
      </ol>
      <p class="kx-across" data-rv><b>Across every step:</b>
        <span><i class="fa-solid fa-list-check" aria-hidden="true"></i> Activities to track engagements</span>
        <span><i class="fa-solid fa-calendar-check" aria-hidden="true"></i> Tasks to manage follow-ups</span>
        <span><i class="fa-solid fa-envelope" aria-hidden="true"></i> Email to communicate easily</span>
      </p>
    </div>
  </section>

  {{-- ================= BENEFITS ================= --}}
  <section class="kx-sec" id="kx-benefits">
    <div class="kx-wrap">
      <div class="kx-head" data-rv>
        <div>
          <h2>Bring your business together. <span class="kx-grad">Move every opportunity forward.</span></h2>
        </div>
      </div>
      <ul class="kx-gain">
        @foreach ($benefits as $b)
        <li class="kx-spot" data-rv style="--d:{{ $loop->index }}">
          <i class="fa-solid {{ $b[0] }}" aria-hidden="true"></i>
          <h3>{{ $b[1] }}</h3>
          <p>{{ $b[2] }}</p>
          <ul>
            @foreach ($b[3] as $point)
            <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>{{ $point }}</span></li>
            @endforeach
          </ul>
        </li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- ================= DEMO AND BROCHURE ================= --}}
  <section class="kx-sec kx-dark" id="kx-demo">
    <div class="kx-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="kx-wrap kx-demo">
      <div data-rv>
        <h2>See KAN CRM <span class="kx-grad">in action</span></h2>
        <p>In a free demo, our team walks through the modules that matter to you, using a scenario from your own sales process.</p>
        <ul class="kx-ticks">
          <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Customer, lead and deal management on your kind of data</span></li>
          <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Sales forecasting and team performance views</span></li>
          <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Marketing, segmentation and integration options</span></li>
        </ul>
        <div class="kx-hero-cta">
          <a class="kx-btn" href="{{ url('/contact') }}">Request a demo <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <a class="kx-btn kx-btn--glass" href="mailto:connect@kaninfos.com?subject=KAN%20CRM%20demo%20request">Email us</a>
        </div>
        <p class="kx-mail">Prefer email? Write to <a href="mailto:connect@kaninfos.com?subject=KAN%20CRM%20demo%20request">connect@kaninfos.com</a>.</p>
      </div>
      <aside class="kx-bro" data-rv style="--d:1">
        <img src="{{ asset('images/products/kan-crm-brochure-cover.webp') }}" alt="Cover of the KAN CRM product brochure" width="959" height="540" loading="lazy" decoding="async">
        <div>
          <h3>KAN CRM product brochure</h3>
          <p>The full overview of modules, screens and benefits, to read offline or share with your team.</p>
          <small>PDF, 16 pages, 3.5 MB</small>
          <a class="kx-btn kx-btn--navy" href="{{ $brochure }}" download><i class="fa-solid fa-download" aria-hidden="true"></i> Download brochure</a>
        </div>
      </aside>
    </div>
  </section>

  {{-- ================= FAQ ================= --}}
  <section class="kx-sec kx-sec--soft" id="kx-faq">
    <div class="kx-wrap kx-faq-grid">
      <div data-rv>
        <h2>Frequently asked <span class="kx-grad">questions</span></h2>
        <p class="kx-lead">Not covered here? <a href="{{ url('/contact') }}" style="color:var(--red-deep);font-weight:600">Ask our team.</a></p>
      </div>
      <div class="kx-faq" data-rv style="--d:1">
        @foreach ($faqs as $f)
        <details @if ($loop->first) open @endif>
          <summary>{{ $f[0] }} <i class="fa-solid fa-plus" aria-hidden="true"></i></summary>
          <p>{{ $f[1] }}</p>
        </details>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ================= CLOSING CTA ================= --}}
  <section class="kx-sec">
    <div class="kx-wrap">
      <div class="kx-cta" data-rv>
        <div class="kx-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
        <h2>Let's grow <span class="kx-grad">together</span></h2>
        <p>Build stronger relationships, create better opportunities and grow your business with KAN CRM.</p>
        <div class="kx-hero-cta">
          <a class="kx-btn" href="{{ url('/contact') }}">Request a demo <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <a class="kx-btn kx-btn--glass" href="{{ url('/ats') }}">See KAN ATS</a>
        </div>
      </div>
      <p class="kx-legal">Screens shown are illustrative and use demo data. Functionality and configuration are confirmed during product demonstration, and business benefits depend on customer workflows, configuration and adoption. Third-party names and logos belong to their owners.</p>
    </div>
  </section>

</main>

<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>

@verbatim
<script>
(function () {
  var root = document.getElementById('kx-root'); if (!root) return;
  root.classList.add('kx-js');
  var $ = function (s) { return [].slice.call(root.querySelectorAll(s)); };
  var calm = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* video: the YouTube player loads only when clicked */
  $('[data-kx-video]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var f = document.createElement('iframe');
      f.src = 'https://www.youtube-nocookie.com/embed/' + btn.getAttribute('data-kx-video') + '?autoplay=1&rel=0';
      f.title = 'KAN Infocom story video';
      f.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
      f.allowFullscreen = true;
      btn.innerHTML = ''; btn.appendChild(f);
    }, { once: true });
  });

  /* cursor spotlight on cards */
  $('.kx-spot').forEach(function (el) {
    el.addEventListener('pointermove', function (e) {
      var r = el.getBoundingClientRect();
      el.style.setProperty('--mx', (e.clientX - r.left) + 'px'); el.style.setProperty('--my', (e.clientY - r.top) + 'px');
    });
  });


  /* tabs (goal finder and product switcher), with arrow-key support */
  $('[role="tablist"]').forEach(function (list) {
    var tabs = [].slice.call(list.querySelectorAll('[role="tab"]'));
    function pick(i, focus) {
      tabs.forEach(function (t, n) {
        var on = n === i; t.setAttribute('aria-selected', on ? 'true' : 'false'); t.tabIndex = on ? 0 : -1;
        document.getElementById(t.getAttribute('aria-controls')).hidden = !on;
      });
      if (focus) tabs[i].focus();
    }
    tabs.forEach(function (t, i) {
      t.addEventListener('click', function () { pick(i); });
      t.addEventListener('keydown', function (e) {
        var k = e.key, n = (k === 'ArrowRight' || k === 'ArrowDown') ? i + 1 : (k === 'ArrowLeft' || k === 'ArrowUp') ? i - 1 : k === 'Home' ? 0 : k === 'End' ? tabs.length - 1 : null;
        if (n === null) return; e.preventDefault(); pick((n + tabs.length) % tabs.length, true);
      });
    });
    pick(0);
  });
  $('.kx-bento a').forEach(function (el) {
    el.addEventListener('pointermove', function (e) {
      var r = el.getBoundingClientRect();
      el.style.setProperty('--mx', (e.clientX - r.left) + 'px'); el.style.setProperty('--my', (e.clientY - r.top) + 'px');
    });
  });


  /* hero module cards tilt with the pointer */
  var hero = root.querySelector('.kx-hero'), stack = document.getElementById('kx-stack');
  if (hero && stack && !calm && window.matchMedia('(hover: hover)').matches) {
    hero.addEventListener('pointermove', function (e) {
      var r = hero.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
      stack.style.setProperty('--ry', (-8 + x * 10).toFixed(2) + 'deg'); stack.style.setProperty('--rx', (-y * 8).toFixed(2) + 'deg');
    });
    hero.addEventListener('pointerleave', function () { stack.style.removeProperty('--ry'); stack.style.removeProperty('--rx'); });
  }
  /* links that open a module tab (hero cards) */
  $('[data-kx-open]').forEach(function (a) {
    a.addEventListener('click', function () { var t = document.getElementById(a.getAttribute('data-kx-open')); if (t) t.click(); });
  });
  /* lifecycle line fills as it scrolls into view */
  var line = document.getElementById('kx-line'), steps = line ? [].slice.call(line.querySelectorAll('li')) : [];
  function progress() {
    if (!line) return;
    var r = line.getBoundingClientRect(), vh = window.innerHeight;
    var p = calm ? 1 : Math.max(0, Math.min(1, (vh * .82 - r.top) / (r.height + vh * .3)));
    line.style.setProperty('--p', p.toFixed(3));
    steps.forEach(function (s, i) { s.classList.toggle('is-done', p >= i / (steps.length - 1) - .02); });
  }
  window.addEventListener('scroll', progress, { passive: true }); window.addEventListener('resize', progress); progress();

  /* local time at each office */
  var clocks = $('time[data-tz]');
  function tick() {
    var now = new Date();
    clocks.forEach(function (c) {
      try { c.textContent = new Intl.DateTimeFormat('en-GB', { timeZone: c.getAttribute('data-tz'), hour: 'numeric', minute: '2-digit', hour12: true }).format(now); }
      catch (err) { c.textContent = ''; }
    });
  }
  if (clocks.length) { tick(); setInterval(tick, 30000); }

  /* journey: arrow buttons scroll one card at a time */
  var track = document.getElementById('kx-none'), nav = root.querySelector('.kx-timenav');
  if (track && nav) {
    var btns = nav.querySelectorAll('button');
    var sync = function () {
      btns[0].disabled = track.scrollLeft < 8;
      btns[1].disabled = track.scrollLeft + track.clientWidth > track.scrollWidth - 8;
    };
    [].forEach.call(btns, function (b) {
      b.addEventListener('click', function () {
        var card = track.querySelector('li'), step = card ? card.offsetWidth + 20 : 300;
        track.scrollBy({ left: step * parseInt(b.getAttribute('data-kx-time'), 10), behavior: calm ? 'auto' : 'smooth' });
      });
    });
    track.addEventListener('scroll', sync, { passive: true }); window.addEventListener('resize', sync);
    nav.hidden = false; sync();
  }

  /* reveal on scroll and count-up numbers */
  var rv = $('[data-rv]');
  if (!('IntersectionObserver' in window) || calm) { rv.forEach(function (el) { el.classList.add('is-in'); }); return; }
  var io = new IntersectionObserver(function (es) {
    es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); } });
  }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
  rv.forEach(function (el) { io.observe(el); });
  var counts = new IntersectionObserver(function (es) {
    es.forEach(function (e) {
      if (!e.isIntersecting) return; counts.unobserve(e.target);
      var el = e.target, end = parseInt(el.getAttribute('data-kx-count'), 10), t0 = null;
      function step(t) {
        if (!t0) t0 = t; var p = Math.min((t - t0) / 1500, 1);
        el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step);
      }
      el.textContent = '0'; requestAnimationFrame(step);
    });
  }, { threshold: 0.6 });
  $('[data-kx-count]').forEach(function (el) { counts.observe(el); });
})();
</script>
@endverbatim

@endsection
