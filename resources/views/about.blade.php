@extends('layouts.app')

@section('title', 'About KAN Infocom | Qlik Partner for Data, AI and IT Staffing')
@section('meta_description', 'KAN Infocom is a Qlik partner founded in 2018. We deliver analytics, data integration, cloud, IT staffing and our own CRM and ATS from India, UAE and the USA.')

@section('content')

@include('includes.header')

@php
    /* ------------------------------------------------------------------
     | Page content. Edit the lists below to change what the page shows.
     | ------------------------------------------------------------------ */
    $stats = [
        [8,   'Years in business'],
        [500, 'Projects delivered'],
        [50,  'Clients worldwide'],
        [150, 'Skilled professionals'],
    ];

    $tools = ['Qlik Sense', 'Talend', 'Qlik Replicate', 'Vizlib', 'Power BI', 'SAP BW/4HANA', 'SAP Analytics Cloud', 'Azure', 'AWS', 'Google Cloud'];

    $services = [
        ['fa-chart-pie',      'Business intelligence and analytics', 'Qlik Sense, Power BI and Vizlib dashboards that give every team one version of the truth. 200+ BI applications and 2,000+ reports delivered.', '/datavisualization'],
        ['fa-diagram-project','Data integration',                    'Talend and Qlik Replicate pipelines that move and clean data automatically, replacing manual spreadsheets and late-night uploads.', '/qlik'],
        ['fa-brain',          'Enterprise Data and AI Transformation','A modern data platform that makes your business ready for AI: governed data, cloud warehousing and practical AI use cases.', '/enterprise-data-ai-transformation'],
        ['fa-cloud',          'Cloud and infrastructure',            'Migration, analytics and managed infrastructure on Azure, AWS and Google Cloud.', '/cloudanalytics'],
        ['fa-laptop-code',    'Enterprise applications',             'Custom web and mobile applications, built and supported by our in-house engineers.', '/businessolutions'],
        ['fa-user-tie',       'IT staffing',                         'Contract, contract-to-hire, permanent and offshore technology talent, screened by people who do the work themselves.', '/staffing'],
        ['fa-screwdriver-wrench','Managed services',                 'We run, monitor and improve your solutions after go-live, so your team can focus on the business.', '/contact'],
    ];

    $products = [
        ['fa-handshake',   'Customer relationship management', 'KAN CRM',  'Track every lead, deal and follow-up in one place, so sales teams close more and chase less.', '/crm'],
        ['fa-users-gear',  'Global HR platform',               'KAN ATS',  'Take hiring from job post to offer, with every candidate and interview on one screen.', '/ats'],
        ['fa-people-group','HR and payroll software',          'KAN HRMS', 'Recruitment, attendance, payroll and compliance in one system. We also run payroll as a managed service.', '/hrms'],
    ];

    $partners = [
        ['qlikpartner.png', 'Qlik partner'],
        ['vizlib.png',      'Vizlib'],
        ['microsoft.png',   'Microsoft'],
        ['powerbi.png',     'Power BI'],
        ['hp.png',          'HP'],
    ];

    $clients = [
        ['kalelogistics_logo.png', 'Kale Logistics Solutions'],
        ['HDFC_ERGO_Logo_2025.png', 'HDFC ERGO General Insurance'],
        ['kotak-mahindra-bank-tenders-information-service.png', 'Kotak Mahindra Bank'],
        ['piramal-pharma-logo.png', 'Piramal Pharma Solutions'],
        ['HDFCLife25Yearslogo.png', 'HDFC Life Insurance'],
        ['tata-aia.png', 'Tata AIA Life Insurance'],
        ['PNB_MetLife.png', 'PNB MetLife Insurance'],
        ['Axis_Bank_logo.svg.png', 'Axis Bank'],
        ['mahindrabrokers.png', 'Mahindra Brokers'],
        ['nsdl.jpg', 'NSDL'],
        ['S&P_CRISIL_logo.png', 'S&P CRISIL Ratings'],
        ['LogoHolcim2021.svg.png', 'Holcim'],
        ['MS%20logo.png', 'Servlet Technologies'],
        ['Eureka-Forbes-Logo-Vector.svg-.png', 'Eureka Forbes'],
    ];

    $industries = [
        ['fa-building-columns', 'Banking'], ['fa-shield-halved', 'Insurance'], ['fa-coins', 'Financial services'],
        ['fa-capsules', 'Pharma'], ['fa-industry', 'Manufacturing'], ['fa-truck-fast', 'Logistics'],
    ];

    $journey = [
        ['2018', 'KAN is founded', 'Started in Mumbai with one aim: make enterprise data useful.'],
        ['2019', 'Qlik partnership',       'Began delivering Qlik analytics with an in-house consulting team.'],
        ['2020', 'Microsoft partnership',  'Added Power BI. Crossed 200 BI applications and 2,000 reports delivered.'],
        ['2021', 'KAN HRMS launches',      'Our first product, covering recruitment to compliance. The team passed 80 people.'],
        ['2022', 'Cloud practice',         'Started delivering on Azure, AWS and Google Cloud.'],
        ['2023', 'UAE launch',             'Opened in Dubai to serve the Middle East, Europe and Africa.'],
        ['2024', 'HP partnership',         'Added HP products and solutions for our customers.'],
        ['2026', 'USA launch',             'Started operations in the United States to serve customers across North America.'],
    ];

    $reasons = [
        ['fa-comments',      'We listen first',     'Every project starts with your process and your numbers, not a product pitch.'],
        ['fa-user-graduate', 'Skilled people',      'We invest in continuous training and certification, so your consultant knows the tool in depth.'],
        ['fa-layer-group',   'Focused practices',   'Dedicated teams for analytics, data integration, cloud, applications and staffing.'],
        ['fa-stopwatch',     'On time, on budget',  'Agile delivery with clear milestones you can check.'],
        ['fa-headset',       'We stay after go-live','Round-the-clock support, and relationships that last for years.'],
    ];

    $faqs = [
        ['What does KAN do?', 'KAN is a technology services company. We deliver business intelligence, data integration, cloud, enterprise applications and IT staffing, and we build our own CRM, ATS and HRMS software.'],
        ['Is KAN Infocom a Qlik partner?', 'Yes. KAN is an authorised Qlik partner and delivers Qlik Sense, Talend and Qlik Replicate projects. We are also a partner of Vizlib, Microsoft and HP.'],
        ['Where is KAN located?', 'We are headquartered in Mumbai, India, with offices in Dubai, UAE and Wyoming, USA.'],
        ['Which industries does KAN Infocom serve?', 'Mainly banking, insurance, financial services, pharma, manufacturing and logistics.'],
        ['How do I contact KAN?', 'Email connect@kaninfos.com, call +91 96644 44786, or use the form on our Contact page.'],
    ];

    /* Structured data for search engines, built from the lists above. */
    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => 'https://kaninfos.com/#organization',
                'name' => 'KAN Infocom',
                'alternateName' => ['Kan Infos', 'KAN Infos Information Technology'],
                'url' => 'https://kaninfos.com/',
                'logo' => 'https://kaninfos.com/images/KANGlobal-CorporateLogo-Normal.png',
                'foundingDate' => '2018',
                'description' => 'KAN Infocom is a Qlik partner delivering business intelligence, data integration, cloud, enterprise applications and IT staffing, with its own CRM, ATS and HRMS products.',
                'email' => 'connect@kaninfos.com',
                'telephone' => '+91-96644-44786',
                'address' => [
                    ['@type' => 'PostalAddress', 'streetAddress' => 'Unit 818, 8th Floor, The Wadhwa Gateway, Mulund Goregaon Link Road, Mulund (West)', 'addressLocality' => 'Mumbai', 'addressRegion' => 'Maharashtra', 'postalCode' => '400080', 'addressCountry' => 'IN'],
                    ['@type' => 'PostalAddress', 'streetAddress' => 'H-70 Al Barsha First Building (373-408), Plot No. 34-0', 'addressLocality' => 'Dubai', 'addressCountry' => 'AE'],
                    ['@type' => 'PostalAddress', 'streetAddress' => '30 N Gould St', 'addressLocality' => 'Sheridan', 'addressRegion' => 'WY', 'postalCode' => '82801', 'addressCountry' => 'US'],
                ],
                'areaServed' => ['IN', 'AE', 'US'],
                'knowsAbout' => ['Qlik Sense', 'Talend', 'Business intelligence', 'Data integration', 'Cloud analytics', 'IT staffing', 'CRM software', 'Applicant tracking system'],
                /* Add your LinkedIn, Facebook, Instagram, X and YouTube profile addresses here. */
                'sameAs' => [],
            ],
            [
                '@type' => 'AboutPage',
                'name' => 'About KAN Infocom',
                'url' => 'https://kaninfos.com/about',
                'about' => ['@id' => 'https://kaninfos.com/#organization'],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://kaninfos.com'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'About', 'item' => 'https://kaninfos.com/about'],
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
.ka{--navy:#191946;--deep:#080820;--red:#ED1C24;--red-deep:#c5121a;--red-soft:#ff8a8e;--violet:#7c6cff;--sky:#4cc9f0;--ink:#14172b;--mute:#5a6178;--line:#e1e4ee;--soft:#f4f5fa;--ok:#0f7b4f;--grad:linear-gradient(100deg,#ff5a5f 0%,#c95be8 52%,#7c6cff 100%);
  margin:0 calc(var(--bs-gutter-x,1.5rem) * -.5);font-family:Poppins,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--ink);font-size:1rem;line-height:1.6;background:#fff;-webkit-font-smoothing:antialiased;overflow-x:clip}
.ka *,.ka *::before,.ka *::after{box-sizing:border-box}
.ka-wrap{max-width:1240px;margin:0 auto;padding:0 24px}
:where(.ka) :is(h1,h2,h3){font-family:inherit;margin:0}
:where(.ka) p{margin:0}
:where(.ka) :is(ul,ol){margin:0;padding:0;list-style:none}
:where(.ka) fieldset{border:0;margin:0;padding:0;min-width:0}
.ka a{text-decoration:none}
.ka h2{font-size:clamp(1.9rem,3.4vw,2.9rem);font-weight:600;line-height:1.08;letter-spacing:-.035em;color:var(--navy);text-wrap:balance}
.ka-grad{background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.ka-lead{color:var(--mute);font-size:1.05rem;max-width:56ch;margin-top:12px}
.ka-sec{position:relative;padding:clamp(52px,5.4vw,84px) 0;scroll-margin-top:84px}
.ka-sec--soft{background:var(--soft)}
.ka-head{display:flex;flex-wrap:wrap;align-items:end;justify-content:space-between;gap:16px 32px;margin-bottom:clamp(24px,2.8vw,36px)}
.ka :is(a,button,input,textarea,select):focus-visible{outline:3px solid var(--red-soft);outline-offset:3px}
.ka-btn{position:relative;display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:52px;padding:0 26px;border-radius:99px;font:inherit;font-weight:600;font-size:1rem;border:0;background:var(--red);color:#fff;cursor:pointer;white-space:nowrap;overflow:hidden;transition:transform .25s cubic-bezier(.2,.7,.2,1),box-shadow .25s,background .2s,color .2s}
.ka-btn::before{content:"";position:absolute;inset:0;background:linear-gradient(110deg,transparent 30%,rgb(255 255 255 / .35) 50%,transparent 70%);transform:translateX(-120%);transition:transform .6s}
.ka-btn:hover{color:#fff;transform:translateY(-2px);box-shadow:0 18px 34px -12px rgb(237 28 36 / .75)}
.ka-btn:hover::before{transform:translateX(120%)}
.ka-btn[disabled]{opacity:.7;cursor:progress;transform:none;box-shadow:none}
.ka-btn--glass{background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .3);backdrop-filter:blur(8px)}
.ka-btn--glass:hover{background:#fff;color:var(--navy);box-shadow:0 18px 34px -16px #000}
.ka-btn--navy{background:var(--navy)}
.ka-btn--navy:hover{box-shadow:0 18px 34px -14px rgb(25 25 70 / .85)}
.ka-btn--ghost{background:#fff;color:var(--navy);box-shadow:inset 0 0 0 1.5px var(--line)}
.ka-btn--ghost:hover{color:var(--navy);box-shadow:inset 0 0 0 1.5px var(--navy)}
.ka-btn i{font-size:.85rem;transition:transform .25s}
.ka-btn:hover i.fa-arrow-right{transform:translateX(4px)}

/* reveal on scroll: classes are added by script, so content is visible without JavaScript */
.ka-js [data-rv]{opacity:0;transform:translateY(28px) scale(.985);transition:opacity .8s cubic-bezier(.2,.7,.2,1),transform .8s cubic-bezier(.2,.7,.2,1);transition-delay:calc(var(--d,0) * 90ms)}
.ka-js [data-rv].is-in{opacity:1;transform:none}
/* cursor spotlight */
.ka-spot{position:relative;isolation:isolate}
.ka-spot::after{content:"";position:absolute;inset:0;border-radius:inherit;pointer-events:none;z-index:-1;opacity:0;transition:opacity .3s;background:radial-gradient(360px circle at var(--mx,50%) var(--my,50%),rgb(124 108 255 / .2),transparent 65%)}
.ka-spot:hover::after{opacity:1}

/* ---------- Hero ---------- */
.ka-hero{position:relative;color:#fff;overflow:hidden;padding:clamp(112px,8.6vw,132px) 0 0;background:var(--deep)}
.ka-aurora{position:absolute;inset:0;overflow:hidden;pointer-events:none}
.ka-aurora i{position:absolute;border-radius:50%;filter:blur(90px);opacity:.75;will-change:transform}
.ka-aurora i:nth-child(1){width:560px;height:560px;right:-120px;top:-180px;background:#e0182a;animation:ka-drift 16s ease-in-out infinite alternate}
.ka-aurora i:nth-child(2){width:520px;height:520px;left:-160px;bottom:-220px;background:#5b4bff;animation:ka-drift 20s ease-in-out infinite alternate-reverse}
.ka-aurora i:nth-child(3){width:380px;height:380px;left:42%;top:30%;background:#1b6cff;opacity:.38;animation:ka-drift 24s ease-in-out infinite alternate}
@keyframes ka-drift{0%{transform:translate3d(0,0,0) scale(1)}100%{transform:translate3d(60px,40px,0) scale(1.18)}}
.ka-hero::before{content:"";position:absolute;inset:0;background-image:linear-gradient(rgb(255 255 255 / .05) 1px,transparent 1px),linear-gradient(90deg,rgb(255 255 255 / .05) 1px,transparent 1px);background-size:64px 64px;mask-image:radial-gradient(1000px 620px at 30% 30%,#000,transparent 78%);-webkit-mask-image:radial-gradient(1000px 620px at 30% 30%,#000,transparent 78%)}
.ka-hero-grid{position:relative;display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);gap:clamp(28px,5vw,80px);align-items:center;padding-bottom:clamp(40px,4.6vw,64px)}
.ka-pill{display:inline-flex;align-items:center;gap:10px;padding:7px 16px 7px 12px;border-radius:99px;font-size:.88rem;font-weight:500;color:#fff;background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .2);backdrop-filter:blur(8px);transition:background .2s}
.ka-pill:hover{background:rgb(255 255 255 / .16);color:#fff}
.ka-pill b{font-weight:600}
.ka-pill i{font-size:.7rem;opacity:.8}
.ka-dot{width:9px;height:9px;border-radius:50%;background:#3ddc84;animation:ka-pulse 2s infinite}
@keyframes ka-pulse{0%{box-shadow:0 0 0 0 rgb(61 220 132 / .65)}70%{box-shadow:0 0 0 10px rgb(61 220 132 / 0)}100%{box-shadow:0 0 0 0 rgb(61 220 132 / 0)}}
.ka-hero h1{font-size:clamp(2.5rem,4.9vw,4.4rem);font-weight:600;line-height:1;letter-spacing:-.045em;color:#fff;margin-top:22px}
.ka-hero h1 span{display:block;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent;padding-bottom:.12em}
.ka-hero-lead{font-size:clamp(1.05rem,1.3vw,1.2rem);color:rgb(255 255 255 / .8);max-width:46ch;margin-top:14px}
.ka-hero-cta{display:flex;flex-wrap:wrap;gap:12px;margin-top:30px}
/* tool marquee */
.ka-marquee{position:relative;display:flex;align-items:center;gap:24px;border-top:1px solid rgb(255 255 255 / .12);padding:16px 0;background:rgb(255 255 255 / .03);backdrop-filter:blur(6px)}
.ka-marquee>span{flex:none;padding-left:max(24px,calc((100vw - 1240px) / 2 + 24px));font-size:.86rem;font-weight:600;color:rgb(255 255 255 / .6)}
.ka-track{display:flex;overflow:hidden;flex:1;mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);-webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
.ka-track ul{display:flex;flex:none;gap:12px;padding-right:12px;animation:ka-scroll 34s linear infinite}
.ka-track:hover ul{animation-play-state:paused}
@keyframes ka-scroll{to{transform:translateX(-100%)}}
.ka-track li{display:flex;align-items:center;gap:9px;white-space:nowrap;font-size:.92rem;font-weight:500;color:rgb(255 255 255 / .86);padding:7px 16px;border-radius:99px;box-shadow:inset 0 0 0 1px rgb(255 255 255 / .16)}
.ka-track li i{color:var(--red-soft);font-size:.8rem}

@keyframes ka-float{0%,100%{transform:translate3d(0,0,0)}50%{transform:translate3d(0,-8px,0)}}

/* ---------- About: hero stats ---------- */
.ka-hero h1{font-size:clamp(2.1rem,3.9vw,3.5rem);line-height:1.06}
.ka-hero h1 span{display:inline}
.ka-stats{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.ka-stats li{padding:22px 24px;border-radius:22px;background:linear-gradient(135deg,rgb(255 255 255 / .14),rgb(255 255 255 / .04));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .18),0 30px 60px -30px #000;backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);animation:ka-float 7s ease-in-out infinite;animation-delay:calc(var(--i,0) * -1.7s)}
.ka-stats b{display:block;font-size:clamp(2.2rem,3.6vw,3.2rem);font-weight:600;line-height:1;letter-spacing:-.04em;font-variant-numeric:tabular-nums;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.ka-stats li>span{display:block;margin-top:8px;font-size:.95rem;color:rgb(255 255 255 / .78)}
.ka-track li img{height:18px;width:auto}

/* ---------- Who we are ---------- */
.ka-two{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);gap:clamp(28px,5vw,72px);align-items:center}
.ka-two p+p{margin-top:14px}
.ka-two p{color:var(--mute);font-size:1.03rem}
.ka-two p.ka-strong{color:var(--navy);font-weight:600;font-size:1.12rem}
.ka-ticks{display:grid;gap:10px;margin-top:20px}
.ka-ticks li{display:grid;grid-template-columns:28px minmax(0,1fr);gap:12px;align-items:start;font-size:.98rem}
.ka-ticks i{width:28px;height:28px;border-radius:50%;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:.7rem}
.ka-video{position:relative;display:block;width:100%;aspect-ratio:16/10;border:0;padding:0;border-radius:28px;overflow:hidden;cursor:pointer;background:linear-gradient(135deg,#191946,#2a1f55);box-shadow:0 50px 80px -50px rgb(25 25 70 / .9);transition:transform .4s cubic-bezier(.2,.7,.2,1)}
.ka-video:hover{transform:translateY(-4px) scale(1.01)}
.ka-video img{width:100%;height:100%;object-fit:cover;display:block;opacity:.8;transition:opacity .25s,transform .6s}
.ka-video:hover img{opacity:1;transform:scale(1.05)}
.ka-video span{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);width:84px;height:84px;border-radius:50%;background:var(--red);color:#fff;display:grid;place-items:center;font-size:1.5rem;box-shadow:0 0 0 14px rgb(255 255 255 / .22);animation:ka-ring 2.4s infinite}
@keyframes ka-ring{0%{box-shadow:0 0 0 0 rgb(255 255 255 / .5)}70%{box-shadow:0 0 0 22px rgb(255 255 255 / 0)}100%{box-shadow:0 0 0 0 rgb(255 255 255 / 0)}}
.ka-video em{position:absolute;left:0;right:0;bottom:0;padding:40px 22px 18px;font-style:normal;font-size:.92rem;font-weight:600;color:#fff;text-align:left;background:linear-gradient(transparent,rgb(8 8 32 / .9))}
.ka-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}

/* ---------- Services ---------- */
.ka-svc{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.ka-svc a{display:flex;flex-direction:column;padding:24px;border-radius:24px;background:#fff;color:var(--ink);box-shadow:inset 0 0 0 1px var(--line);overflow:hidden;transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.ka-svc a::before{content:"";position:absolute;left:0;right:0;top:0;height:5px;background:var(--grad);transform:scaleX(0);transform-origin:left;transition:transform .45s cubic-bezier(.2,.7,.2,1)}
.ka-svc a:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 44px 64px -44px rgb(25 25 70 / .95)}
.ka-svc a:hover::before{transform:none}
.ka-svc a>i{width:52px;height:52px;border-radius:16px;display:grid;place-items:center;background:var(--navy);color:#fff;font-size:1.1rem;margin-bottom:18px;transition:background .3s,transform .3s}
.ka-svc a:hover>i{background:var(--red);transform:rotate(-6deg) scale(1.05)}
.ka-svc h3{font-size:1.14rem;font-weight:600;letter-spacing:-.02em;color:var(--navy);line-height:1.25}
.ka-svc p{color:var(--mute);font-size:.93rem;margin:8px 0 18px}
.ka-svc em{margin-top:auto;font-style:normal;font-weight:600;font-size:.9rem;color:var(--red-deep);display:inline-flex;align-items:center;gap:8px}
.ka-svc em i{font-size:.72rem;transition:transform .25s}
.ka-svc a:hover em i{transform:translateX(5px)}
.ka-svc a.ka-svc-cta{background:var(--grad);box-shadow:none;color:#fff;justify-content:space-between}
.ka-svc a.ka-svc-cta h3,.ka-svc a.ka-svc-cta p,.ka-svc a.ka-svc-cta em{color:#fff}
.ka-svc a.ka-svc-cta::before{display:none}

/* ---------- Dark bands: products, journey ---------- */
.ka-dark{position:relative;overflow:hidden;background:var(--deep);color:#fff}
.ka-dark .ka-aurora i{opacity:.45}
.ka-dark .ka-wrap{position:relative}
.ka-dark h2{color:#fff}
.ka-dark .ka-lead{color:rgb(255 255 255 / .75)}
.ka-prod{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.ka-prod a{display:flex;flex-direction:column;padding:28px;border-radius:26px;color:#fff;background:linear-gradient(135deg,rgb(255 255 255 / .12),rgb(255 255 255 / .03));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .16);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);transition:transform .35s cubic-bezier(.2,.7,.2,1),background .3s,box-shadow .3s}
.ka-prod a:hover{color:#fff;transform:translateY(-6px);background:linear-gradient(135deg,rgb(255 255 255 / .2),rgb(255 255 255 / .07));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .42),0 40px 60px -40px #000}
.ka-prod a>i{width:58px;height:58px;border-radius:18px;display:grid;place-items:center;background:var(--grad);font-size:1.25rem;box-shadow:0 14px 26px -12px rgb(201 91 232 / .9);margin-bottom:22px}
.ka-prod small{font-size:.8rem;font-weight:600;color:var(--red-soft)}
.ka-prod h3{font-size:1.5rem;font-weight:600;letter-spacing:-.03em;color:#fff;margin-top:2px}
.ka-prod p{color:rgb(255 255 255 / .76);font-size:.97rem;margin:10px 0 24px}
.ka-prod em{margin-top:auto;display:flex;align-items:center;justify-content:space-between;padding-top:18px;border-top:1px solid rgb(255 255 255 / .16);font-style:normal;font-weight:600}
.ka-prod em i{width:42px;height:42px;border-radius:50%;display:grid;place-items:center;background:#fff;color:var(--navy);font-size:.85rem;transition:transform .25s,background .25s,color .25s}
.ka-prod a:hover em i{background:var(--red);color:#fff;transform:rotate(-45deg)}

/* ---------- Partners ---------- */
.ka-part{display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr);gap:clamp(24px,4.6vw,64px);align-items:center}
.ka-part ul{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
.ka-part li{height:96px;display:grid;place-items:center;padding:18px;border-radius:20px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .3s,box-shadow .3s}
.ka-part li:hover{transform:translateY(-4px);box-shadow:inset 0 0 0 1px #c9cde0,0 30px 44px -34px rgb(25 25 70 / .9)}
.ka-part img{max-width:100%;max-height:54px;width:auto;height:auto;object-fit:contain}
.ka-part li.ka-part-txt{font-weight:600;color:var(--navy);font-size:1.02rem;text-align:center;line-height:1.3}

/* ---------- Clients ---------- */
.ka-logos{overflow:hidden;margin-top:6px;mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);-webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
.ka-logos ul{display:flex;gap:16px;width:max-content;padding:6px 0;animation:ka-slide 50s linear infinite}
.ka-logos:hover ul{animation-play-state:paused}
.ka-logos li{flex:none;width:190px;height:92px;display:grid;place-items:center;background:#fff;border-radius:20px;padding:18px 22px;box-shadow:inset 0 0 0 1px var(--line)}
.ka-logos img{max-width:100%;max-height:56px;width:auto;height:auto;object-fit:contain}
@keyframes ka-slide{to{transform:translateX(calc(-50% - 8px))}}
.ka-inds{display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin-top:26px}
.ka-inds li{display:flex;align-items:center;gap:10px;padding:10px 20px;border-radius:99px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);font-weight:600;color:var(--navy);font-size:.95rem}
.ka-inds i{color:var(--red);font-size:.85rem}
.ka-center{text-align:center}
.ka-center .ka-lead{margin-left:auto;margin-right:auto}
.ka-more{margin-top:26px}

/* ---------- Offices ---------- */
.ka-off{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.ka-off li{position:relative;padding:28px;border-radius:26px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);overflow:hidden;transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.ka-off li::before{content:"";position:absolute;left:0;right:0;top:0;height:5px;background:linear-gradient(90deg,var(--navy),#2f5fd0)}
.ka-off li:last-child::before{background:linear-gradient(90deg,var(--red),#ff6a5f)}
.ka-off li:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 44px 64px -44px rgb(25 25 70 / .95)}
.ka-off-top{display:flex;align-items:center;justify-content:space-between;gap:12px}
.ka-ico{width:76px;height:76px;border-radius:50%;display:grid;place-items:center;color:var(--navy);background:linear-gradient(160deg,#fff,#eef0fa);box-shadow:0 12px 22px -12px rgb(25 25 70 / .5),inset 0 0 0 1px var(--line)}
.ka-ico svg{width:50px;height:50px;display:block}
.ka-off time{font-size:.86rem;font-weight:600;padding:6px 14px;border-radius:99px;background:var(--soft);color:var(--navy);font-variant-numeric:tabular-nums}
.ka-off small{display:block;font-size:.82rem;font-weight:600;color:var(--red-deep);margin-top:20px}
.ka-off h3{font-size:1.5rem;font-weight:600;letter-spacing:-.03em;color:var(--navy)}
.ka-off p{color:var(--mute);font-size:.96rem;margin-top:8px}

/* ---------- Vision and mission ---------- */
.ka-vm{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.ka-vm article{position:relative;padding:clamp(26px,3vw,40px);border-radius:28px;overflow:hidden}
.ka-vm article:first-child{background:linear-gradient(155deg,#191946,#0b0b26 75%);color:#fff}
.ka-vm article:last-child{background:var(--grad);color:#fff}
.ka-vm i{font-size:1.3rem;width:56px;height:56px;border-radius:18px;display:grid;place-items:center;background:rgb(255 255 255 / .14);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .22);margin-bottom:22px}
.ka-vm small{font-size:.86rem;font-weight:600;opacity:.8}
.ka-vm p{font-size:clamp(1.25rem,2vw,1.6rem);font-weight:500;line-height:1.35;letter-spacing:-.02em;margin-top:6px}

/* ---------- Journey ---------- */
.ka-timenav{display:flex;gap:10px}
.ka-timenav[hidden]{display:none}
.ka-timenav button{width:50px;height:50px;border-radius:50%;border:0;background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .28);color:#fff;font-size:.95rem;cursor:pointer;transition:background .2s,opacity .2s}
.ka-timenav button:hover:not(:disabled){background:var(--red);box-shadow:none}
.ka-timenav button:disabled{opacity:.35;cursor:default}
.ka-time{display:flex;gap:20px;overflow-x:auto;scroll-snap-type:x mandatory;padding:8px 2px 14px;scrollbar-width:thin;scrollbar-color:rgb(255 255 255 / .3) transparent;-webkit-overflow-scrolling:touch}
.ka-time::-webkit-scrollbar{height:6px}
.ka-time::-webkit-scrollbar-thumb{background:rgb(255 255 255 / .3);border-radius:6px}
.ka-time li{position:relative;flex:0 0 280px;scroll-snap-align:start;padding-top:40px;display:flex}
.ka-time li::after{content:"";position:absolute;top:14px;left:0;right:-20px;height:2px;background:linear-gradient(90deg,#ff5a5f,#7c6cff);opacity:.55}
.ka-time li:last-child::after{right:0;background:linear-gradient(90deg,#7c6cff,transparent)}
.ka-time li::before{content:"";position:absolute;z-index:1;top:6px;left:24px;width:18px;height:18px;border-radius:50%;background:#fff;box-shadow:0 0 0 5px rgb(237 28 36 / .7)}
.ka-time div{flex:1;padding:22px;border-radius:22px;background:linear-gradient(135deg,rgb(255 255 255 / .1),rgb(255 255 255 / .03));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .15);transition:transform .3s,box-shadow .3s}
.ka-time li:hover div{transform:translateY(-5px);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .45)}
.ka-time b{display:block;font-size:2.2rem;font-weight:600;line-height:1;letter-spacing:-.04em;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.ka-time h3{font-size:1.1rem;font-weight:600;color:#fff;margin-top:12px}
.ka-time p{font-size:.93rem;color:rgb(255 255 255 / .76);margin-top:6px}

/* ---------- Why ---------- */
.ka-why{display:grid;grid-template-columns:repeat(5,1fr);gap:14px}
.ka-why li{padding:24px 22px;border-radius:24px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.ka-why li:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 40px 60px -44px rgb(25 25 70 / .9)}
.ka-why i{width:50px;height:50px;border-radius:15px;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:1.05rem;margin-bottom:16px}
.ka-why h3{font-size:1.1rem;font-weight:600;color:var(--navy);letter-spacing:-.015em}
.ka-why p{color:var(--mute);font-size:.92rem;margin-top:6px}

/* ---------- FAQ ---------- */
.ka-faq-grid{display:grid;grid-template-columns:minmax(0,380px) minmax(0,1fr);gap:clamp(24px,4.6vw,64px);align-items:start}
.ka-faq{display:grid;gap:10px}
.ka-faq details{border-radius:20px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:box-shadow .25s}
.ka-faq details[open]{box-shadow:inset 0 0 0 1.5px var(--navy),0 30px 44px -36px rgb(25 25 70 / .9)}
.ka-faq summary{list-style:none;display:flex;align-items:center;justify-content:space-between;gap:16px;padding:18px 22px;cursor:pointer;font-weight:600;color:var(--navy);font-size:1.04rem;border-radius:20px}
.ka-faq summary::-webkit-details-marker{display:none}
.ka-faq summary i{flex:none;width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--soft);font-size:.78rem;transition:transform .3s,background .3s,color .3s}
.ka-faq details[open] summary i{transform:rotate(45deg);background:var(--red);color:#fff}
.ka-faq p{padding:0 22px 20px;color:var(--mute);font-size:.98rem;max-width:70ch}

/* ---------- CTA ---------- */
.ka-cta{position:relative;overflow:hidden;border-radius:36px;padding:clamp(34px,5vw,68px);text-align:center;color:#fff;background:var(--deep)}
.ka-cta>*{position:relative}
.ka-cta .ka-aurora{position:absolute}
.ka-cta h2{color:#fff;font-size:clamp(2rem,4vw,3.3rem)}
.ka-cta p{color:rgb(255 255 255 / .8);font-size:1.08rem;max-width:52ch;margin:14px auto 0}
.ka-cta div.ka-hero-cta{justify-content:center}

@media (max-width:1040px){
  .ka-hero-grid,.ka-two,.ka-part,.ka-faq-grid{grid-template-columns:1fr}
  .ka-t1{grid-column:span 12;grid-row:span 1}
  .ka-svc{grid-template-columns:repeat(2,1fr)}
  .ka-prod,.ka-off{grid-template-columns:1fr}
  .ka-why{grid-template-columns:repeat(2,1fr)}
  .ka-stats li{animation:none}
}
@media (max-width:720px){
  .ka-wrap{padding:0 16px}
  .ka-hero{padding-top:104px}
  .ka-aurora i{filter:blur(70px)}
  .ka-aurora i:nth-child(1){width:300px;height:300px;right:-110px;top:-110px;opacity:.6}
  .ka-aurora i:nth-child(2){width:320px;height:320px}
  .ka-aurora i:nth-child(3){display:none}
  .ka-hero-cta .ka-btn{flex:1 1 100%}
  .ka-marquee>span{display:none}
  .ka-stats li{padding:18px}
  .ka-svc,.ka-vm,.ka-why{grid-template-columns:1fr}
  .ka-part ul{grid-template-columns:repeat(2,1fr)}
  .ka-time li{flex-basis:84%}
  .ka-cta{border-radius:26px}
  .ka-head{align-items:start}
}
@media (prefers-reduced-motion:reduce){
  .ka *,.ka *::before,.ka *::after{animation:none!important;transition:none!important}
  .ka-logos ul{flex-wrap:wrap;justify-content:center;width:auto}.ka-logos li[aria-hidden]{display:none}.ka-logos{mask-image:none;-webkit-mask-image:none}
}
</style>
@endverbatim

<main class="ka" id="ka-root">

  {{-- ================= HERO ================= --}}
  <section class="ka-hero">
    <div class="ka-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="ka-wrap ka-hero-grid">
      <div>
        <span class="ka-pill"><span class="ka-dot"></span> About KAN Infocom</span>
        <h1>The data, analytics and technology partner <span>behind 50+ enterprises</span></h1>
        <p class="ka-hero-lead">KAN Infocom helps banks, insurers, manufacturers and growing businesses turn scattered data into decisions. Since 2018 we have built the dashboards, data pipelines, cloud platforms and teams that keep them running, from offices in Mumbai, Dubai and the USA.</p>
        <div class="ka-hero-cta">
          <a class="ka-btn" href="{{ url('/contact') }}">Talk to our team <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <a class="ka-btn ka-btn--glass" href="#ka-journey">See our journey</a>
        </div>
      </div>
      <ul class="ka-stats" aria-label="KAN Infocom in numbers">
        @foreach ($stats as $s)
        <li style="--i:{{ $loop->index }}"><b><span data-ka-count="{{ $s[0] }}">{{ $s[0] }}</span>+</b><span>{{ $s[1] }}</span></li>
        @endforeach
      </ul>
    </div>
    <div class="ka-marquee">
      <span>What we work with</span>
      <div class="ka-track">
        @foreach ([false, true] as $copy)
        <ul @if ($copy) aria-hidden="true" @endif>
          @foreach ($tools as $tool)
          <li><i class="fa-solid fa-bolt" aria-hidden="true"></i> {{ $tool }}</li>
          @endforeach
        </ul>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ================= WHO WE ARE ================= --}}
  <section class="ka-sec" id="ka-who">
    <div class="ka-wrap ka-two">
      <div data-rv>
        <style>
          .ka-grad{
            background:linear-gradient(100deg,#ED1C24 0%,#b0185a 50%,#191946 100%);
            -webkit-background-clip:text;
            background-clip:text;
            color:transparent;
          }
    </style>
        
        <h2>Your Global Partner for <span class="ka-grad">Technology, Innovation &amp; Digital Transformation</span></h2>
        <p style="margin-top:18px">KAN is a global enterprise technology solutions, IT consulting and software product company helping businesses transform, innovate and scale through intelligent technology.</p>
        <p>We deliver end-to-end solutions across Data &amp; Analytics, Artificial Intelligence, Data Integration, Cloud Computing, Cybersecurity, Enterprise Applications, Business Automation and IT Staffing. Our proprietary software products, including CRM, ATS and HRMS, empower organizations to streamline operations and accelerate business growth.</p>
        <p>With a presence across India, the UAE and the USA, we combine technology expertise, strategic partnerships and industry-specific solutions to help enterprises achieve operational excellence, accelerate digital transformation and create sustainable business value.</p>
        <p><span class="ka-grad">Partnering with businesses. Engineering innovation. Delivering outcomes.</span></p>
        <ul class="ka-ticks">
          <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Global delivery centre in Navi Mumbai for onshore and offshore projects</span></li>
          <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Dubai office serving the Middle East, Europe and Africa</span></li>
          <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>USA office serving the United States and Canada</span></li>
        </ul>
      </div>
      <div data-rv style="--d:1">
        <button type="button" class="ka-video" data-ka-video="LjX4Vsy_4DU" aria-label="Play video: the KAN Infocom story">
          <img src="https://i.ytimg.com/vi/LjX4Vsy_4DU/hqdefault.jpg" alt="Preview of the KAN Infocom story video" loading="lazy" decoding="async" width="480" height="360">
          <span><i class="fa-solid fa-play" aria-hidden="true"></i></span>
          <em>Watch: the KAN Infocom story</em>
        </button>
      </div>
    </div>
  </section>

  {{-- ================= WHAT WE DO ================= --}}
  <section class="ka-sec ka-sec--soft" id="ka-services">
    <div class="ka-wrap">
      <div class="ka-head" data-rv>
        <div>
          <h2>Services built around <span class="ka-grad">your data</span></h2>
          <p class="ka-lead">Seven practices, one accountable partner.</p>
        </div>
      </div>
      <div class="ka-svc">
        @foreach ($services as $s)
        <a class="ka-spot" href="{{ url($s[3]) }}" data-rv style="--d:{{ $loop->index % 4 }}">
          <i class="fa-solid {{ $s[0] }}" aria-hidden="true"></i>
          <h3>{{ $s[1] }}</h3>
          <p>{{ $s[2] }}</p>
          <em>{{ $s[3] === '/contact' ? 'Talk to us' : 'Explore' }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></em>
        </a>
        @endforeach
        <a class="ka-svc-cta" href="{{ url('/industrysolutionmain') }}" data-rv style="--d:3">
          <div><h3>See it in practice</h3><p>Read how we solved real data problems for finance and banking clients.</p></div>
          <em>Case studies <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></em>
        </a>
      </div>
    </div>
  </section>

  {{-- ================= OUR PRODUCTS ================= --}}
  <section class="ka-sec ka-dark" id="ka-products">
    <div class="ka-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="ka-wrap">
      <div class="ka-head" data-rv>
        <div>
          <h2>Software we build and <span class="ka-grad">run ourselves</span></h2>
          <p class="ka-lead">We use our own products every day, so we build them the way a business actually works.</p>
        </div>
      </div>
      <div class="ka-prod">
        @foreach ($products as $p)
        <a href="{{ url($p[4]) }}" data-rv style="--d:{{ $loop->index }}">
          <i class="fa-solid {{ $p[0] }}" aria-hidden="true"></i>
          <small>{{ $p[1] }}</small>
          <h3>{{ $p[2] }}</h3>
          <p>{{ $p[3] }}</p>
          <em>View {{ $p[2] }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></em>
        </a>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ================= PARTNERS ================= --}}
  <section class="ka-sec" id="ka-partners">
    <div class="ka-wrap ka-part">
      <div data-rv>
        <h2>Backed by the platforms you <span class="ka-grad">already trust</span></h2>
        <p class="ka-lead">KAN Infocom is an authorised partner of Qlik, covering Qlik Sense, Talend and Qlik Replicate, and a partner of Vizlib, Microsoft and HP. As an authorised reseller, we supply genuine licences with direct vendor support.</p>
      </div>
      <ul data-rv style="--d:1">
        @foreach ($partners as $p)
        <li><img src="{{ asset('ourpartnerimages/' . $p[0]) }}" alt="{{ $p[1] }}" loading="lazy" decoding="async"></li>
        @endforeach
        <li class="ka-part-txt">Talend and Qlik Replicate</li>
      </ul>
    </div>
  </section>

  {{-- ================= CLIENTS ================= --}}
  <section class="ka-sec ka-sec--soft" id="ka-clients">
    <div class="ka-wrap ka-center" data-rv>
      <h2>Trusted where data <span class="ka-grad">cannot be wrong</span></h2>
      <p class="ka-lead">Our clients work in regulated, high-volume industries where a wrong number has real consequences.</p>
    </div>
    <div class="ka-logos" style="margin-top:26px">
      <ul>
        @foreach ([false, true] as $copy)
        @foreach ($clients as $c)
        <li @if ($copy) aria-hidden="true" @endif><img src="{{ asset('ourclientimages/' . $c[0]) }}" alt="{{ $copy ? '' : $c[1] }}" loading="lazy" decoding="async"></li>
        @endforeach
        @endforeach
      </ul>
    </div>
    <div class="ka-wrap ka-center">
      <ul class="ka-inds" aria-label="Industries we serve">
        @foreach ($industries as $i)
        <li><i class="fa-solid {{ $i[0] }}" aria-hidden="true"></i> {{ $i[1] }}</li>
        @endforeach
      </ul>
      <p class="ka-more"><a class="ka-btn ka-btn--navy" href="{{ url('/industrysolutionmain') }}">Read our case studies <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></p>
    </div>
  </section>

  {{-- ================= WHERE WE WORK ================= --}}
  <section class="ka-sec" id="ka-presence">
    <div class="ka-wrap">
      <div class="ka-head" data-rv>
        <div>
          <h2>Local expertise, <span class="ka-grad">global delivery</span></h2>
          <p class="ka-lead">Three offices give clients nearby support and cost-effective delivery at the same time.</p>
        </div>
        <a class="ka-btn ka-btn--ghost" href="{{ url('/contact') }}">Contact our offices <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
      </div>
      <ul class="ka-off">
        <li class="ka-spot" data-rv>
          <div class="ka-off-top"><span class="ka-ico"><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 41h40"/><path d="M7 41V25h8M41 41V25h-8"/><path d="M15 41V19h18v22"/><path d="M20 41V31a4 4 0 0 1 8 0v10"/><path d="M9.5 41v-8a1.5 1.5 0 0 1 3 0v8M35.5 41v-8a1.5 1.5 0 0 1 3 0v8"/><path d="M13.5 19h21M18 24h12"/><path d="M19 19a5 5 0 0 1 10 0"/><path d="M24 14v-4"/><path d="M15 19v-4M33 19v-4M7 25v-3M41 25v-3"/></svg></span><time data-tz="Asia/Kolkata"></time></div>
          <small>India</small><h3>Mumbai</h3>
          <p>Headquarters and global delivery centre for onshore and offshore projects.</p>
        </li>
        <li class="ka-spot" data-rv style="--d:1">
          <div class="ka-off-top"><span class="ka-ico"><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 42h36"/><path d="M20 42V4"/><path d="M16.5 7h7"/><path d="M20 10c9 6 13.5 17 13.5 32"/><path d="M20 10c-1 12-3 22-6.5 32"/><path d="M18.6 22h9.200000000000001M17.4 28h13.6M16 34h16.6M19.4 16h5.6"/><path d="M27.5 15.500000000000002h5"/></svg></span><time data-tz="Asia/Dubai"></time></div>
          <small>UAE</small><h3>Dubai</h3>
          <p>KAN Infos Information Technology Co. LLC, serving the Middle East, Europe and Africa.</p>
        </li>
        <li class="ka-spot" data-rv style="--d:2">
          <div class="ka-off-top"><span class="ka-ico"><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 43h26"/><path d="M15 43v-6h18v6"/><path d="M17.5 37l1.2-5h10.6l1.2 5"/><path d="M20 32c0-6 .8-10 2-13h5c1.4 4 2 8 2 13"/><circle cx="24.500000000000004" cy="15" r="2.6"/><path d="M22 12.8l-1.6-2M24.5 12V9.5M27 12.8l1.6-2"/><path d="M22 20l-4.4-9"/><path d="M15.6 11h3.6l-.6-2.200000000000001h-2.4z"/><path d="M17.4 8.8c-1.3-1.5-.5-3 0-4.300000000000001 1 1.3 1.3 2.8 0 4.300000000000001z"/><path d="M27.2 22l3.6 1-1 5-3.1-.8"/><path d="M23.2 23l-.8 9M26 24v8"/></svg></span><time data-tz="America/Denver"></time></div>
          <small>USA</small><h3>Sheridan, Wyoming</h3>
          <p>KAN Infos Information Technology LLC, serving the United States and Canada.</p>
        </li>
      </ul>
    </div>
  </section>

  {{-- ================= VISION AND MISSION ================= --}}
  <section class="ka-sec ka-sec--soft" id="ka-vision">
    <div class="ka-wrap">
      <div class="ka-vm">
        <article data-rv>
          <i class="fa-solid fa-eye" aria-hidden="true"></i>
          <small>Our vision</small>
          <p>To be the partner enterprises call first when data, technology and people need to work together.</p>
        </article>
        <article data-rv style="--d:1">
          <i class="fa-solid fa-bullseye" aria-hidden="true"></i>
          <small>Our mission</small>
          <p>To help organisations make better decisions faster, with reliable analytics, modern data platforms, practical software and skilled people, on time and at a fair cost.</p>
        </article>
      </div>
    </div>
  </section>

  {{-- ================= JOURNEY ================= --}}
  <section class="ka-sec ka-dark" id="ka-journey">
    <div class="ka-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="ka-wrap">
      <div class="ka-head" data-rv>
        <div>
          <h2>From a 2018 start-up to <span class="ka-grad">three countries</span></h2>
          <p class="ka-lead">The milestones that shaped KAN Infocom.</p>
        </div>
        <div class="ka-timenav" hidden>
          <button type="button" data-ka-time="-1" aria-label="Earlier milestones"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i></button>
          <button type="button" data-ka-time="1" aria-label="Later milestones"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
        </div>
      </div>
      <ol class="ka-time" id="ka-time" tabindex="0" aria-label="KAN Infocom milestones, 2018 to 2026">
        @foreach ($journey as $j)
        <li><div><b>{{ $j[0] }}</b><h3>{{ $j[1] }}</h3><p>{{ $j[2] }}</p></div></li>
        @endforeach
      </ol>
    </div>
  </section>

  {{-- ================= WHY KAN ================= --}}
  <section class="ka-sec" id="ka-why">
    <div class="ka-wrap">
      <div class="ka-head" data-rv>
        <div>
          <h2>Five reasons clients <span class="ka-grad">stay with KAN</span></h2>
          <p class="ka-lead">We deliver the results our customers expect, cost-effectively, and stay with them after go-live.</p>
        </div>
      </div>
      <ul class="ka-why">
        @foreach ($reasons as $r)
        <li class="ka-spot" data-rv style="--d:{{ $loop->index }}"><i class="fa-solid {{ $r[0] }}" aria-hidden="true"></i><h3>{{ $r[1] }}</h3><p>{{ $r[2] }}</p></li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- ================= FAQ ================= --}}
  <section class="ka-sec ka-sec--soft" id="ka-faq">
    <div class="ka-wrap ka-faq-grid">
      <div data-rv>
        <h2>Questions people ask <span class="ka-grad">about KAN</span></h2>
        <p class="ka-lead">Short answers to what prospects ask us most.</p>
      </div>
      <div class="ka-faq" data-rv style="--d:1">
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
  <section class="ka-sec">
    <div class="ka-wrap">
      <div class="ka-cta" data-rv>
        <div class="ka-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
        <h2>Tell us where your data hurts.</h2>
        <p>Share your goal or your problem. We will bring the right people and technology to solve it.</p>
        <div class="ka-hero-cta">
          <a class="ka-btn" href="{{ url('/contact') }}">Request a demo <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <a class="ka-btn ka-btn--glass" href="{{ url('/career') }}">Join our team</a>
        </div>
      </div>
    </div>
  </section>

</main>

<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>

@verbatim
<script>
(function () {
  var root = document.getElementById('ka-root'); if (!root) return;
  root.classList.add('ka-js');
  var $ = function (s) { return [].slice.call(root.querySelectorAll(s)); };
  var calm = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* video: the YouTube player loads only when clicked */
  $('[data-ka-video]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var f = document.createElement('iframe');
      f.src = 'https://www.youtube-nocookie.com/embed/' + btn.getAttribute('data-ka-video') + '?autoplay=1&rel=0';
      f.title = 'KAN Infocom story video';
      f.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
      f.allowFullscreen = true;
      btn.innerHTML = ''; btn.appendChild(f);
    }, { once: true });
  });

  /* cursor spotlight on cards */
  $('.ka-spot').forEach(function (el) {
    el.addEventListener('pointermove', function (e) {
      var r = el.getBoundingClientRect();
      el.style.setProperty('--mx', (e.clientX - r.left) + 'px'); el.style.setProperty('--my', (e.clientY - r.top) + 'px');
    });
  });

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
  var track = document.getElementById('ka-time'), nav = root.querySelector('.ka-timenav');
  if (track && nav) {
    var btns = nav.querySelectorAll('button');
    var sync = function () {
      btns[0].disabled = track.scrollLeft < 8;
      btns[1].disabled = track.scrollLeft + track.clientWidth > track.scrollWidth - 8;
    };
    [].forEach.call(btns, function (b) {
      b.addEventListener('click', function () {
        var card = track.querySelector('li'), step = card ? card.offsetWidth + 20 : 300;
        track.scrollBy({ left: step * parseInt(b.getAttribute('data-ka-time'), 10), behavior: calm ? 'auto' : 'smooth' });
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
      var el = e.target, end = parseInt(el.getAttribute('data-ka-count'), 10), t0 = null;
      function step(t) {
        if (!t0) t0 = t; var p = Math.min((t - t0) / 1500, 1);
        el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step);
      }
      el.textContent = '0'; requestAnimationFrame(step);
    });
  }, { threshold: 0.6 });
  $('[data-ka-count]').forEach(function (el) { counts.observe(el); });
})();
</script>
@endverbatim

@endsection
