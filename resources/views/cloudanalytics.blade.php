@extends('layouts.app')

@section('title', 'Cloud Analytics and Migration Services | KAN Infocom')
@section('meta_description', 'KAN Infocom plans, migrates and manages cloud analytics platforms on Azure, AWS and Google Cloud, with security, compliance, DevOps and 24x7 managed services.')

@section('content')

@include('includes.header')

@php
    /* ------------------------------------------------------------------
     | Page content. Edit the lists below to change what the page shows.
     | ------------------------------------------------------------------ */
    $strip = ['Microsoft Azure', 'Amazon Web Services', 'Google Cloud', 'Hybrid cloud', 'Multi-cloud', 'CI/CD pipelines', 'Infrastructure as Code', 'ISO', 'GDPR', 'RBI guidelines'];

    $journey = [
        ['fa-magnifying-glass-chart', 'Assess',   'Review your applications, data and costs as they stand today.'],
        ['fa-map',                    'Plan',     'Choose public, private or hybrid, and set the roadmap.'],
        ['fa-cloud-arrow-up',         'Migrate',  'Move applications and data with minimal downtime.'],
        ['fa-shield-halved',          'Secure',   'Apply the security and compliance framework you need.'],
        ['fa-screwdriver-wrench',     'Operate',  'Monitor and administer the environment around the clock.'],
        ['fa-gauge-high',             'Optimise', 'Tune performance and cost to raise your cloud ROI.'],
    ];

    $offerings = [
        ['fa-compass',         'Cloud consulting and strategy',   'The right roadmap for you, whether public, private or hybrid, based on your industry needs and growth plans.'],
        ['fa-cloud-arrow-up',  'Cloud migration',                 'Applications and data moved with minimal downtime, so the business keeps running throughout.'],
        ['fa-server',          'Cloud infrastructure management', 'End-to-end monitoring, administration and performance optimisation to get the most from your cloud spend.'],
        ['fa-circle-nodes',    'Hybrid and multi-cloud',          'Integration across AWS, Azure and Google Cloud for flexibility and business resilience.'],
        ['fa-lock',            'Cloud security and compliance',   'Security frameworks that meet standards such as ISO, GDPR and RBI guidelines.'],
        ['fa-gears',           'DevOps and automation',           'CI/CD pipelines, Infrastructure as Code and automated cloud operations that speed up delivery.'],
    ];

    $reasons = [
        ['fa-trophy',        'Proven track record',     'Mission-critical cloud solutions delivered for leaders in banking, financial services, insurance and manufacturing.'],
        ['fa-certificate',   'Certified team',          'Our professionals hold certifications from AWS, Azure and Google Cloud, and we invest in continuous learning.'],
        ['fa-headset',       '24x7 managed services',   'Constant, proactive monitoring keeps your cloud environment secure, optimised and performing.'],
        ['fa-wand-magic-sparkles', 'Tailored and agile', 'Solutions shaped around your goals that control cost, scale with you and keep the business agile.'],
    ];

    /* label, headline figure (or short phrase), description, true when the headline is a phrase rather than a number */
    $results = [
        ['Banking and financial services', '25%',       'Lower compliance costs after a secure cloud migration aligned to RBI guidelines.', false],
        ['Global manufacturing',           '20%',       'Less downtime after implementing hybrid cloud with predictive analytics.', false],
        ['Analytics platform',             'Real time', 'A cloud-native BI and advanced analytics solution for real-time decision-making.', true],
    ];

    $related = [
        ['fa-brain',           'Enterprise Data and AI Transformation', 'A governed, real-time data platform that analytics and AI can rely on.', '/enterprise-data-ai-transformation'],
        ['fa-diagram-project', 'Data integration and quality',          'Talend and Qlik Replicate pipelines that feed your cloud platform with clean data.', '/qlik'],
        ['fa-chart-pie',       'Data and advanced analytics',           'Qlik Sense, Power BI and Vizlib dashboards on top of your cloud data.', '/datavisualization'],
    ];

    $faqs = [
        ['What cloud services does KAN Infocom provide?', 'We provide cloud consulting and strategy, cloud migration, infrastructure management, hybrid and multi-cloud integration, cloud security and compliance, and DevOps and automation.'],
        ['Which cloud platforms does KAN Infocom work with?', 'We work with Microsoft Azure, Amazon Web Services (AWS) and Google Cloud, including hybrid and multi-cloud setups that combine them.'],
        ['Can you migrate our applications and data without disrupting the business?', 'Yes. Our migration service is planned to move applications and data with minimal downtime so that business continuity is maintained.'],
        ['How do you handle cloud security and compliance?', 'We apply security frameworks designed to meet standards such as ISO, GDPR and RBI guidelines, and build them into the migration and day-to-day operations.'],
        ['Do you manage the cloud environment after migration?', 'Yes. Our managed services team monitors, administers and optimises your cloud environment around the clock.'],
    ];

    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://kaninfos.com'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Cloud Analytics', 'item' => 'https://kaninfos.com/cloudanalytics'],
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
.kl{margin:0 calc(var(--bs-gutter-x,1.5rem) * -.5);--navy:#191946;--deep:#080820;--red:#ED1C24;--red-deep:#c5121a;--red-soft:#ff8a8e;--violet:#7c6cff;--sky:#4cc9f0;--ink:#14172b;--mute:#5a6178;--line:#e1e4ee;--soft:#f4f5fa;--ok:#0f7b4f;--grad:linear-gradient(100deg,#ff5a5f 0%,#c95be8 52%,#7c6cff 100%);
  font-family:Poppins,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--ink);font-size:1rem;line-height:1.6;background:#fff;-webkit-font-smoothing:antialiased;overflow-x:clip}
.kl *,.kl *::before,.kl *::after{box-sizing:border-box}
.kl-wrap{max-width:1240px;margin:0 auto;padding:0 24px}
:where(.kl) :is(h1,h2,h3){font-family:inherit;margin:0}
:where(.kl) p{margin:0}
:where(.kl) :is(ul,ol){margin:0;padding:0;list-style:none}
:where(.kl) fieldset{border:0;margin:0;padding:0;min-width:0}
.kl a{text-decoration:none}
.kl h2{font-size:clamp(1.9rem,3.4vw,2.9rem);font-weight:600;line-height:1.08;letter-spacing:-.035em;color:var(--navy);text-wrap:balance}
.kl-grad{background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.kl-lead{color:var(--mute);font-size:1.05rem;max-width:56ch;margin-top:12px}
.kl-sec{position:relative;padding:clamp(52px,5.4vw,84px) 0;scroll-margin-top:84px}
.kl-sec--soft{background:var(--soft)}
.kl-head{display:flex;flex-wrap:wrap;align-items:end;justify-content:space-between;gap:16px 32px;margin-bottom:clamp(24px,2.8vw,36px)}
.kl :is(a,button,input,textarea,select):focus-visible{outline:3px solid var(--red-soft);outline-offset:3px}
.kl-btn{position:relative;display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:52px;padding:0 26px;border-radius:99px;font:inherit;font-weight:600;font-size:1rem;border:0;background:var(--red);color:#fff;cursor:pointer;white-space:nowrap;overflow:hidden;transition:transform .25s cubic-bezier(.2,.7,.2,1),box-shadow .25s,background .2s,color .2s}
.kl-btn::before{content:"";position:absolute;inset:0;background:linear-gradient(110deg,transparent 30%,rgb(255 255 255 / .35) 50%,transparent 70%);transform:translateX(-120%);transition:transform .6s}
.kl-btn:hover{color:#fff;transform:translateY(-2px);box-shadow:0 18px 34px -12px rgb(237 28 36 / .75)}
.kl-btn:hover::before{transform:translateX(120%)}
.kl-btn[disabled]{opacity:.7;cursor:progress;transform:none;box-shadow:none}
.kl-btn--glass{background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .3);backdrop-filter:blur(8px)}
.kl-btn--glass:hover{background:#fff;color:var(--navy);box-shadow:0 18px 34px -16px #000}
.kl-btn--navy{background:var(--navy)}
.kl-btn--navy:hover{box-shadow:0 18px 34px -14px rgb(25 25 70 / .85)}
.kl-btn--ghost{background:#fff;color:var(--navy);box-shadow:inset 0 0 0 1.5px var(--line)}
.kl-btn--ghost:hover{color:var(--navy);box-shadow:inset 0 0 0 1.5px var(--navy)}
.kl-btn i{font-size:.85rem;transition:transform .25s}
.kl-btn:hover i.fa-arrow-right{transform:translateX(4px)}

/* reveal on scroll: classes are added by script, so content is visible without JavaScript */
.kl-js [data-rv]{opacity:0;transform:translateY(28px) scale(.985);transition:opacity .8s cubic-bezier(.2,.7,.2,1),transform .8s cubic-bezier(.2,.7,.2,1);transition-delay:calc(var(--d,0) * 90ms)}
.kl-js [data-rv].is-in{opacity:1;transform:none}
/* cursor spotlight */
.kl-spot{position:relative;isolation:isolate}
.kl-spot::after{content:"";position:absolute;inset:0;border-radius:inherit;pointer-events:none;z-index:-1;opacity:0;transition:opacity .3s;background:radial-gradient(360px circle at var(--mx,50%) var(--my,50%),rgb(124 108 255 / .2),transparent 65%)}
.kl-spot:hover::after{opacity:1}

/* ---------- Hero ---------- */
.kl-hero{position:relative;color:#fff;overflow:hidden;padding:clamp(112px,8.6vw,132px) 0 0;background:var(--deep)}
.kl-aurora{position:absolute;inset:0;overflow:hidden;pointer-events:none}
.kl-aurora i{position:absolute;border-radius:50%;filter:blur(90px);opacity:.75;will-change:transform}
.kl-aurora i:nth-child(1){width:560px;height:560px;right:-120px;top:-180px;background:#e0182a;animation:kl-drift 16s ease-in-out infinite alternate}
.kl-aurora i:nth-child(2){width:520px;height:520px;left:-160px;bottom:-220px;background:#5b4bff;animation:kl-drift 20s ease-in-out infinite alternate-reverse}
.kl-aurora i:nth-child(3){width:380px;height:380px;left:42%;top:30%;background:#1b6cff;opacity:.38;animation:kl-drift 24s ease-in-out infinite alternate}
@keyframes kl-drift{0%{transform:translate3d(0,0,0) scale(1)}100%{transform:translate3d(60px,40px,0) scale(1.18)}}
.kl-hero::before{content:"";position:absolute;inset:0;background-image:linear-gradient(rgb(255 255 255 / .05) 1px,transparent 1px),linear-gradient(90deg,rgb(255 255 255 / .05) 1px,transparent 1px);background-size:64px 64px;mask-image:radial-gradient(1000px 620px at 30% 30%,#000,transparent 78%);-webkit-mask-image:radial-gradient(1000px 620px at 30% 30%,#000,transparent 78%)}
.kl-hero-grid{position:relative;display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);gap:clamp(28px,5vw,80px);align-items:center;padding-bottom:clamp(40px,4.6vw,64px)}
.kl-pill{display:inline-flex;align-items:center;gap:10px;padding:7px 16px 7px 12px;border-radius:99px;font-size:.88rem;font-weight:500;color:#fff;background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .2);backdrop-filter:blur(8px);transition:background .2s}
.kl-pill:hover{background:rgb(255 255 255 / .16);color:#fff}
.kl-pill b{font-weight:600}
.kl-pill i{font-size:.7rem;opacity:.8}
.kl-dot{width:9px;height:9px;border-radius:50%;background:#3ddc84;animation:kl-pulse 2s infinite}
@keyframes kl-pulse{0%{box-shadow:0 0 0 0 rgb(61 220 132 / .65)}70%{box-shadow:0 0 0 10px rgb(61 220 132 / 0)}100%{box-shadow:0 0 0 0 rgb(61 220 132 / 0)}}
.kl-hero h1{font-size:clamp(2.5rem,4.9vw,4.4rem);font-weight:600;line-height:1;letter-spacing:-.045em;color:#fff;margin-top:22px}
.kl-hero h1 span{display:block;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent;padding-bottom:.12em}
.kl-hero-lead{font-size:clamp(1.05rem,1.3vw,1.2rem);color:rgb(255 255 255 / .8);max-width:46ch;margin-top:14px}
.kl-hero-cta{display:flex;flex-wrap:wrap;gap:12px;margin-top:30px}
/* tool marquee */
.kl-marquee{position:relative;display:flex;align-items:center;gap:24px;border-top:1px solid rgb(255 255 255 / .12);padding:16px 0;background:rgb(255 255 255 / .03);backdrop-filter:blur(6px)}
.kl-marquee>span{flex:none;padding-left:max(24px,calc((100vw - 1240px) / 2 + 24px));font-size:.86rem;font-weight:600;color:rgb(255 255 255 / .6)}
.kl-track{display:flex;overflow:hidden;flex:1;mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);-webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
.kl-track ul{display:flex;flex:none;gap:12px;padding-right:12px;animation:kl-scroll 34s linear infinite}
.kl-track:hover ul{animation-play-state:paused}
@keyframes kl-scroll{to{transform:translateX(-100%)}}
.kl-track li{display:flex;align-items:center;gap:9px;white-space:nowrap;font-size:.92rem;font-weight:500;color:rgb(255 255 255 / .86);padding:7px 16px;border-radius:99px;box-shadow:inset 0 0 0 1px rgb(255 255 255 / .16)}
.kl-track li i{color:var(--red-soft);font-size:.8rem}

@keyframes kl-float{0%,100%{transform:translate3d(0,0,0)}50%{transform:translate3d(0,-8px,0)}}

/* ---------- About: hero stats ---------- */
.kl-hero h1{font-size:clamp(2.1rem,3.9vw,3.5rem);line-height:1.06}
.kl-hero h1 span{display:inline}
.kl-stats{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.kl-stats li{padding:22px 24px;border-radius:22px;background:linear-gradient(135deg,rgb(255 255 255 / .14),rgb(255 255 255 / .04));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .18),0 30px 60px -30px #000;backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);animation:kl-float 7s ease-in-out infinite;animation-delay:calc(var(--i,0) * -1.7s)}
.kl-stats b{display:block;font-size:clamp(2.2rem,3.6vw,3.2rem);font-weight:600;line-height:1;letter-spacing:-.04em;font-variant-numeric:tabular-nums;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.kl-stats li>span{display:block;margin-top:8px;font-size:.95rem;color:rgb(255 255 255 / .78)}
.kl-track li img{height:18px;width:auto}

/* ---------- Who we are ---------- */
.kl-two{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);gap:clamp(28px,5vw,72px);align-items:center}
.kl-two p+p{margin-top:14px}
.kl-two p{color:var(--mute);font-size:1.03rem}
.kl-two p.kl-strong{color:var(--navy);font-weight:600;font-size:1.12rem}
.kl-ticks{display:grid;gap:10px;margin-top:20px}
.kl-ticks li{display:grid;grid-template-columns:28px minmax(0,1fr);gap:12px;align-items:start;font-size:.98rem}
.kl-ticks i{width:28px;height:28px;border-radius:50%;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:.7rem}
.kl-video{position:relative;display:block;width:100%;aspect-ratio:16/10;border:0;padding:0;border-radius:28px;overflow:hidden;cursor:pointer;background:linear-gradient(135deg,#191946,#2a1f55);box-shadow:0 50px 80px -50px rgb(25 25 70 / .9);transition:transform .4s cubic-bezier(.2,.7,.2,1)}
.kl-video:hover{transform:translateY(-4px) scale(1.01)}
.kl-video img{width:100%;height:100%;object-fit:cover;display:block;opacity:.8;transition:opacity .25s,transform .6s}
.kl-video:hover img{opacity:1;transform:scale(1.05)}
.kl-video span{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);width:84px;height:84px;border-radius:50%;background:var(--red);color:#fff;display:grid;place-items:center;font-size:1.5rem;box-shadow:0 0 0 14px rgb(255 255 255 / .22);animation:kl-ring 2.4s infinite}
@keyframes kl-ring{0%{box-shadow:0 0 0 0 rgb(255 255 255 / .5)}70%{box-shadow:0 0 0 22px rgb(255 255 255 / 0)}100%{box-shadow:0 0 0 0 rgb(255 255 255 / 0)}}
.kl-video em{position:absolute;left:0;right:0;bottom:0;padding:40px 22px 18px;font-style:normal;font-size:.92rem;font-weight:600;color:#fff;text-align:left;background:linear-gradient(transparent,rgb(8 8 32 / .9))}
.kl-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}

/* ---------- Services ---------- */
.kl-svc{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.kl-svc a{display:flex;flex-direction:column;padding:24px;border-radius:24px;background:#fff;color:var(--ink);box-shadow:inset 0 0 0 1px var(--line);overflow:hidden;transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.kl-svc a::before{content:"";position:absolute;left:0;right:0;top:0;height:5px;background:var(--grad);transform:scaleX(0);transform-origin:left;transition:transform .45s cubic-bezier(.2,.7,.2,1)}
.kl-svc a:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 44px 64px -44px rgb(25 25 70 / .95)}
.kl-svc a:hover::before{transform:none}
.kl-svc a>i{width:52px;height:52px;border-radius:16px;display:grid;place-items:center;background:var(--navy);color:#fff;font-size:1.1rem;margin-bottom:18px;transition:background .3s,transform .3s}
.kl-svc a:hover>i{background:var(--red);transform:rotate(-6deg) scale(1.05)}
.kl-svc h3{font-size:1.14rem;font-weight:600;letter-spacing:-.02em;color:var(--navy);line-height:1.25}
.kl-svc p{color:var(--mute);font-size:.93rem;margin:8px 0 18px}
.kl-svc em{margin-top:auto;font-style:normal;font-weight:600;font-size:.9rem;color:var(--red-deep);display:inline-flex;align-items:center;gap:8px}
.kl-svc em i{font-size:.72rem;transition:transform .25s}
.kl-svc a:hover em i{transform:translateX(5px)}
.kl-svc a.kl-svc-cta{background:var(--grad);box-shadow:none;color:#fff;justify-content:space-between}
.kl-svc a.kl-svc-cta h3,.kl-svc a.kl-svc-cta p,.kl-svc a.kl-svc-cta em{color:#fff}
.kl-svc a.kl-svc-cta::before{display:none}

/* ---------- Dark bands: products, journey ---------- */
.kl-dark{position:relative;overflow:hidden;background:var(--deep);color:#fff}
.kl-dark .kl-aurora i{opacity:.45}
.kl-dark .kl-wrap{position:relative}
.kl-dark h2{color:#fff}
.kl-dark .kl-lead{color:rgb(255 255 255 / .75)}
.kl-prod{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.kl-prod a{display:flex;flex-direction:column;padding:28px;border-radius:26px;color:#fff;background:linear-gradient(135deg,rgb(255 255 255 / .12),rgb(255 255 255 / .03));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .16);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);transition:transform .35s cubic-bezier(.2,.7,.2,1),background .3s,box-shadow .3s}
.kl-prod a:hover{color:#fff;transform:translateY(-6px);background:linear-gradient(135deg,rgb(255 255 255 / .2),rgb(255 255 255 / .07));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .42),0 40px 60px -40px #000}
.kl-prod a>i{width:58px;height:58px;border-radius:18px;display:grid;place-items:center;background:var(--grad);font-size:1.25rem;box-shadow:0 14px 26px -12px rgb(201 91 232 / .9);margin-bottom:22px}
.kl-prod small{font-size:.8rem;font-weight:600;color:var(--red-soft)}
.kl-prod h3{font-size:1.5rem;font-weight:600;letter-spacing:-.03em;color:#fff;margin-top:2px}
.kl-prod p{color:rgb(255 255 255 / .76);font-size:.97rem;margin:10px 0 24px}
.kl-prod em{margin-top:auto;display:flex;align-items:center;justify-content:space-between;padding-top:18px;border-top:1px solid rgb(255 255 255 / .16);font-style:normal;font-weight:600}
.kl-prod em i{width:42px;height:42px;border-radius:50%;display:grid;place-items:center;background:#fff;color:var(--navy);font-size:.85rem;transition:transform .25s,background .25s,color .25s}
.kl-prod a:hover em i{background:var(--red);color:#fff;transform:rotate(-45deg)}

/* ---------- Partners ---------- */
.kl-part{display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr);gap:clamp(24px,4.6vw,64px);align-items:center}
.kl-part ul{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
.kl-part li{height:96px;display:grid;place-items:center;padding:18px;border-radius:20px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .3s,box-shadow .3s}
.kl-part li:hover{transform:translateY(-4px);box-shadow:inset 0 0 0 1px #c9cde0,0 30px 44px -34px rgb(25 25 70 / .9)}
.kl-part img{max-width:100%;max-height:54px;width:auto;height:auto;object-fit:contain}
.kl-part li.kl-part-txt{font-weight:600;color:var(--navy);font-size:1.02rem;text-align:center;line-height:1.3}

/* ---------- Clients ---------- */
.kl-logos{overflow:hidden;margin-top:6px;mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);-webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
.kl-logos ul{display:flex;gap:16px;width:max-content;padding:6px 0;animation:kl-slide 50s linear infinite}
.kl-logos:hover ul{animation-play-state:paused}
.kl-logos li{flex:none;width:190px;height:92px;display:grid;place-items:center;background:#fff;border-radius:20px;padding:18px 22px;box-shadow:inset 0 0 0 1px var(--line)}
.kl-logos img{max-width:100%;max-height:56px;width:auto;height:auto;object-fit:contain}
@keyframes kl-slide{to{transform:translateX(calc(-50% - 8px))}}
.kl-inds{display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin-top:26px}
.kl-inds li{display:flex;align-items:center;gap:10px;padding:10px 20px;border-radius:99px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);font-weight:600;color:var(--navy);font-size:.95rem}
.kl-inds i{color:var(--red);font-size:.85rem}
.kl-center{text-align:center}
.kl-center .kl-lead{margin-left:auto;margin-right:auto}
.kl-more{margin-top:26px}

/* ---------- Offices ---------- */
.kl-off{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.kl-off li{position:relative;padding:28px;border-radius:26px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);overflow:hidden;transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.kl-off li::before{content:"";position:absolute;left:0;right:0;top:0;height:5px;background:linear-gradient(90deg,var(--navy),#2f5fd0)}
.kl-off li:last-child::before{background:linear-gradient(90deg,var(--red),#ff6a5f)}
.kl-off li:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 44px 64px -44px rgb(25 25 70 / .95)}
.kl-off-top{display:flex;align-items:center;justify-content:space-between;gap:12px}
.kl-ico{width:76px;height:76px;border-radius:50%;display:grid;place-items:center;color:var(--navy);background:linear-gradient(160deg,#fff,#eef0fa);box-shadow:0 12px 22px -12px rgb(25 25 70 / .5),inset 0 0 0 1px var(--line)}
.kl-ico svg{width:50px;height:50px;display:block}
.kl-off time{font-size:.86rem;font-weight:600;padding:6px 14px;border-radius:99px;background:var(--soft);color:var(--navy);font-variant-numeric:tabular-nums}
.kl-off small{display:block;font-size:.82rem;font-weight:600;color:var(--red-deep);margin-top:20px}
.kl-off h3{font-size:1.5rem;font-weight:600;letter-spacing:-.03em;color:var(--navy)}
.kl-off p{color:var(--mute);font-size:.96rem;margin-top:8px}

/* ---------- Vision and mission ---------- */
.kl-vm{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.kl-vm article{position:relative;padding:clamp(26px,3vw,40px);border-radius:28px;overflow:hidden}
.kl-vm article:first-child{background:linear-gradient(155deg,#191946,#0b0b26 75%);color:#fff}
.kl-vm article:last-child{background:var(--grad);color:#fff}
.kl-vm i{font-size:1.3rem;width:56px;height:56px;border-radius:18px;display:grid;place-items:center;background:rgb(255 255 255 / .14);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .22);margin-bottom:22px}
.kl-vm small{font-size:.86rem;font-weight:600;opacity:.8}
.kl-vm p{font-size:clamp(1.25rem,2vw,1.6rem);font-weight:500;line-height:1.35;letter-spacing:-.02em;margin-top:6px}

/* ---------- Journey ---------- */
.kl-timenav{display:flex;gap:10px}
.kl-timenav[hidden]{display:none}
.kl-timenav button{width:50px;height:50px;border-radius:50%;border:0;background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .28);color:#fff;font-size:.95rem;cursor:pointer;transition:background .2s,opacity .2s}
.kl-timenav button:hover:not(:disabled){background:var(--red);box-shadow:none}
.kl-timenav button:disabled{opacity:.35;cursor:default}
.kl-time{display:flex;gap:20px;overflow-x:auto;scroll-snap-type:x mandatory;padding:8px 2px 14px;scrollbar-width:thin;scrollbar-color:rgb(255 255 255 / .3) transparent;-webkit-overflow-scrolling:touch}
.kl-time::-webkit-scrollbar{height:6px}
.kl-time::-webkit-scrollbar-thumb{background:rgb(255 255 255 / .3);border-radius:6px}
.kl-time li{position:relative;flex:0 0 280px;scroll-snap-align:start;padding-top:40px;display:flex}
.kl-time li::after{content:"";position:absolute;top:14px;left:0;right:-20px;height:2px;background:linear-gradient(90deg,#ff5a5f,#7c6cff);opacity:.55}
.kl-time li:last-child::after{right:0;background:linear-gradient(90deg,#7c6cff,transparent)}
.kl-time li::before{content:"";position:absolute;z-index:1;top:6px;left:24px;width:18px;height:18px;border-radius:50%;background:#fff;box-shadow:0 0 0 5px rgb(237 28 36 / .7)}
.kl-time div{flex:1;padding:22px;border-radius:22px;background:linear-gradient(135deg,rgb(255 255 255 / .1),rgb(255 255 255 / .03));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .15);transition:transform .3s,box-shadow .3s}
.kl-time li:hover div{transform:translateY(-5px);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .45)}
.kl-time b{display:block;font-size:2.2rem;font-weight:600;line-height:1;letter-spacing:-.04em;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.kl-time h3{font-size:1.1rem;font-weight:600;color:#fff;margin-top:12px}
.kl-time p{font-size:.93rem;color:rgb(255 255 255 / .76);margin-top:6px}

/* ---------- Why ---------- */
.kl-why{display:grid;grid-template-columns:repeat(5,1fr);gap:14px}
.kl-why li{padding:24px 22px;border-radius:24px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.kl-why li:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 40px 60px -44px rgb(25 25 70 / .9)}
.kl-why i{width:50px;height:50px;border-radius:15px;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:1.05rem;margin-bottom:16px}
.kl-why h3{font-size:1.1rem;font-weight:600;color:var(--navy);letter-spacing:-.015em}
.kl-why p{color:var(--mute);font-size:.92rem;margin-top:6px}

/* ---------- FAQ ---------- */
.kl-faq-grid{display:grid;grid-template-columns:minmax(0,380px) minmax(0,1fr);gap:clamp(24px,4.6vw,64px);align-items:start}
.kl-faq{display:grid;gap:10px}
.kl-faq details{border-radius:20px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:box-shadow .25s}
.kl-faq details[open]{box-shadow:inset 0 0 0 1.5px var(--navy),0 30px 44px -36px rgb(25 25 70 / .9)}
.kl-faq summary{list-style:none;display:flex;align-items:center;justify-content:space-between;gap:16px;padding:18px 22px;cursor:pointer;font-weight:600;color:var(--navy);font-size:1.04rem;border-radius:20px}
.kl-faq summary::-webkit-details-marker{display:none}
.kl-faq summary i{flex:none;width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--soft);font-size:.78rem;transition:transform .3s,background .3s,color .3s}
.kl-faq details[open] summary i{transform:rotate(45deg);background:var(--red);color:#fff}
.kl-faq p{padding:0 22px 20px;color:var(--mute);font-size:.98rem;max-width:70ch}

/* ---------- CTA ---------- */
.kl-cta{position:relative;overflow:hidden;border-radius:36px;padding:clamp(34px,5vw,68px);text-align:center;color:#fff;background:var(--deep)}
.kl-cta>*{position:relative}
.kl-cta .kl-aurora{position:absolute}
.kl-cta h2{color:#fff;font-size:clamp(2rem,4vw,3.3rem)}
.kl-cta p{color:rgb(255 255 255 / .8);font-size:1.08rem;max-width:52ch;margin:14px auto 0}
.kl-cta div.kl-hero-cta{justify-content:center}

@media (max-width:1040px){
  .kl-hero-grid,.kl-two,.kl-part,.kl-faq-grid{grid-template-columns:1fr}
  .kl-t1{grid-column:span 12;grid-row:span 1}
  .kl-svc{grid-template-columns:repeat(2,1fr)}
  .kl-prod,.kl-off{grid-template-columns:1fr}
  .kl-why{grid-template-columns:repeat(2,1fr)}
  .kl-stats li{animation:none}
}
@media (max-width:720px){
  .kl-wrap{padding:0 16px}
  .kl-hero{padding-top:104px}
  .kl-aurora i{filter:blur(70px)}
  .kl-aurora i:nth-child(1){width:300px;height:300px;right:-110px;top:-110px;opacity:.6}
  .kl-aurora i:nth-child(2){width:320px;height:320px}
  .kl-aurora i:nth-child(3){display:none}
  .kl-hero-cta .kl-btn{flex:1 1 100%}
  .kl-marquee>span{display:none}
  .kl-stats li{padding:18px}
  .kl-svc,.kl-vm,.kl-why{grid-template-columns:1fr}
  .kl-part ul{grid-template-columns:repeat(2,1fr)}
  .kl-time li{flex-basis:84%}
  .kl-cta{border-radius:26px}
  .kl-head{align-items:start}
}
@media (prefers-reduced-motion:reduce){
  .kl *,.kl *::before,.kl *::after{animation:none!important;transition:none!important}
  .kl-logos ul{flex-wrap:wrap;justify-content:center;width:auto}.kl-logos li[aria-hidden]{display:none}.kl-logos{mask-image:none;-webkit-mask-image:none}
}

/* ================= Home-specific ================= */
/* intro band sits under the hero banner, so it needs no room for the fixed menu */


.kl-sec--tight{padding:clamp(34px,3.6vw,52px) 0}
.kl-trust{text-align:center;font-weight:600;color:var(--navy);font-size:1.05rem}

/* goal finder */
.kl-goal{display:grid;grid-template-columns:minmax(0,400px) minmax(0,1fr);gap:18px;align-items:stretch}
.kl-goals{display:grid;gap:10px;align-content:start}
.kl-goals button{font:inherit;text-align:left;display:grid;grid-template-columns:46px minmax(0,1fr) 20px;gap:14px;align-items:center;padding:14px 18px 14px 14px;border-radius:20px;border:0;background:#fff;color:var(--ink);box-shadow:inset 0 0 0 1px var(--line);cursor:pointer;transition:transform .3s cubic-bezier(.2,.7,.2,1),box-shadow .3s,background .3s}
.kl-goals button>i:first-child{width:46px;height:46px;border-radius:14px;display:grid;place-items:center;background:var(--soft);color:var(--navy);font-size:1rem;transition:background .3s,color .3s}
.kl-goals button b{font-weight:600;font-size:1.02rem;color:var(--navy);line-height:1.3}
.kl-goals button>i:last-child{font-size:.8rem;color:#b3b8cc;transition:transform .3s,color .3s}
.kl-goals button:hover{transform:translateX(4px);box-shadow:inset 0 0 0 1px var(--navy)}
.kl-goals button[aria-selected="true"]{background:var(--navy);box-shadow:0 26px 40px -26px rgb(25 25 70 / .95);transform:translateX(8px)}
.kl-goals button[aria-selected="true"] b{color:#fff}
.kl-goals button[aria-selected="true"]>i:first-child{background:var(--grad);color:#fff}
.kl-goals button[aria-selected="true"]>i:last-child{color:#fff;transform:translateX(3px)}
.kl-answer{position:relative;overflow:hidden;border-radius:28px;padding:clamp(26px,3.4vw,46px);background:var(--deep);color:#fff;display:flex;flex-direction:column;justify-content:center;min-height:100%}
.kl-answer[hidden]{display:none}
.kl-answer>*{position:relative}
.kl-answer .kl-aurora{position:absolute}
.kl-answer .kl-aurora i{opacity:.55}
.kl-js .kl-answer:not([hidden])>*:not(.kl-aurora){animation:kl-pane .5s cubic-bezier(.2,.7,.2,1) both}
@keyframes kl-pane{from{opacity:0;transform:translateY(14px)}}
.kl-answer small{font-size:.86rem;font-weight:600;color:var(--red-soft)}
.kl-answer h3{font-size:clamp(1.6rem,2.7vw,2.3rem);font-weight:600;letter-spacing:-.035em;line-height:1.12;color:#fff;margin-top:6px;max-width:20ch}
.kl-answer p{color:rgb(255 255 255 / .8);font-size:1.04rem;max-width:54ch;margin-top:12px}
.kl-answer ul{display:grid;gap:9px;margin-top:20px}
.kl-answer li{display:grid;grid-template-columns:26px minmax(0,1fr);gap:12px;align-items:center;font-size:.98rem}
.kl-answer li i{width:26px;height:26px;border-radius:50%;display:grid;place-items:center;background:var(--grad);font-size:.66rem}
.kl-answer .kl-hero-cta{margin-top:26px}

/* services bento (dark) */
.kl-bento{display:grid;grid-template-columns:repeat(4,1fr);grid-auto-rows:minmax(190px,auto);gap:16px}
.kl-bento a{position:relative;isolation:isolate;display:flex;flex-direction:column;padding:24px;border-radius:24px;color:#fff;overflow:hidden;background:linear-gradient(135deg,rgb(255 255 255 / .1),rgb(255 255 255 / .03));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .14);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s,background .3s}
.kl-bento a::after{content:"";position:absolute;inset:0;z-index:-1;opacity:0;transition:opacity .3s;background:radial-gradient(340px circle at var(--mx,50%) var(--my,50%),rgb(255 90 95 / .28),transparent 65%)}
.kl-bento a:hover{color:#fff;transform:translateY(-6px);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .42),0 40px 60px -40px #000}
.kl-bento a:hover::after{opacity:1}
.kl-bento a>i{width:50px;height:50px;border-radius:15px;display:grid;place-items:center;background:rgb(255 255 255 / .1);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .18);font-size:1.05rem;margin-bottom:16px;transition:background .3s,transform .3s}
.kl-bento a:hover>i{background:var(--red);transform:rotate(-6deg) scale(1.05)}
.kl-bento h3{font-size:1.14rem;font-weight:600;letter-spacing:-.02em;color:#fff;line-height:1.25}
.kl-bento p{color:rgb(255 255 255 / .72);font-size:.92rem;margin:8px 0 16px}
.kl-bento em{margin-top:auto;font-style:normal;font-weight:600;font-size:.9rem;color:var(--red-soft);display:inline-flex;align-items:center;gap:8px}
.kl-bento em i{font-size:.72rem;transition:transform .25s}
.kl-bento a:hover em i{transform:translateX(5px)}
.kl-bento a.kl-feat{grid-column:span 2;grid-row:span 2;padding:clamp(26px,3vw,38px);background:linear-gradient(150deg,rgb(237 28 36 / .34),rgb(124 108 255 / .22) 60%,rgb(255 255 255 / .04))}
.kl-feat small{font-size:.82rem;font-weight:600;color:var(--red-soft)}
.kl-bento .kl-feat h3{font-size:clamp(1.6rem,2.6vw,2.2rem);letter-spacing:-.035em;margin-top:4px;line-height:1.1}
.kl-bento .kl-feat p{font-size:1.02rem;max-width:44ch;color:rgb(255 255 255 / .82)}
.kl-chart{margin-top:auto;padding-top:10px}
.kl-chart svg{display:block;width:100%;height:auto;overflow:visible}
.kl-chart .ln{fill:none;stroke:url(#kl-g);stroke-width:3.2;stroke-linecap:round;stroke-linejoin:round;stroke-dasharray:620;stroke-dashoffset:620}
.kl-chart .ar{fill:url(#kl-a);opacity:0}
.kl-chart .pt{fill:#fff;opacity:0}
.is-in .kl-chart .ln,.kl:not(.kl-js) .kl-chart .ln{animation:kl-draw 2.2s .3s cubic-bezier(.3,.7,.2,1) forwards}
.is-in .kl-chart .ar,.kl:not(.kl-js) .kl-chart .ar{animation:kl-fade 1.2s 1.4s forwards}
.is-in .kl-chart .pt,.kl:not(.kl-js) .kl-chart .pt{animation:kl-fade .5s 2.2s forwards}
@keyframes kl-draw{to{stroke-dashoffset:0}}
@keyframes kl-fade{to{opacity:1}}
.kl-bento a.kl-ask{background:var(--grad);box-shadow:none;justify-content:space-between}
.kl-bento a.kl-ask p,.kl-bento a.kl-ask em{color:#fff}

/* product switcher */
.kl-seg{display:flex;gap:6px;padding:6px;border-radius:99px;background:#fff;box-shadow:inset 0 0 0 1px var(--line)}
.kl-seg button{font:inherit;font-size:.95rem;font-weight:600;padding:10px 24px;border-radius:99px;border:0;background:transparent;color:var(--ink);cursor:pointer;transition:background .2s,color .2s,box-shadow .2s}
.kl-seg button[aria-selected="true"]{background:var(--navy);color:#fff;box-shadow:0 10px 18px -10px rgb(25 25 70 / .9)}
.kl-show{display:grid;grid-template-columns:minmax(0,.85fr) minmax(0,1.15fr);gap:clamp(24px,4.6vw,64px);align-items:center}
.kl-show[hidden]{display:none}
.kl-js .kl-show:not([hidden]){animation:kl-pane .5s cubic-bezier(.2,.7,.2,1)}
.kl-show small{font-size:.86rem;font-weight:600;color:var(--red-deep)}
.kl-show h3{font-size:clamp(1.7rem,2.9vw,2.5rem);font-weight:600;letter-spacing:-.035em;line-height:1.1;color:var(--navy);margin-top:6px}
.kl-show p{color:var(--mute);font-size:1.04rem;margin-top:12px}
.kl-show .kl-ticks{margin-top:18px}
.kl-show .kl-hero-cta{margin-top:26px}
.kl-shot{margin:0;border-radius:22px;overflow:hidden;background:#fff;box-shadow:0 60px 90px -50px rgb(25 25 70 / .8),inset 0 0 0 1px var(--line);transform:perspective(1400px) rotateY(-6deg) rotateX(2deg);transition:transform .6s cubic-bezier(.2,.7,.2,1)}
.kl-shot:hover{transform:none}
.kl-shot div{display:flex;gap:7px;padding:12px 16px;background:#eef0f7}
.kl-shot div span{width:11px;height:11px;border-radius:50%;background:#cfd3e2}
.kl-shot div span:first-child{background:#ff6b6b}
.kl-shot img{display:block;width:100%;height:auto}
.kl-also{margin-top:26px;padding:16px 22px;border-radius:18px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px 24px;color:var(--mute)}
.kl-also b{color:var(--navy);font-weight:600}
.kl-also a{font-weight:600;color:var(--red-deep);white-space:nowrap}

/* case studies */
.kl-cases{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.kl-cases a{position:relative;display:flex;flex-direction:column;justify-content:flex-end;min-height:340px;padding:26px;border-radius:26px;overflow:hidden;color:#fff;background:var(--deep);transition:transform .4s cubic-bezier(.2,.7,.2,1),box-shadow .4s}
.kl-cases a:hover{color:#fff;transform:translateY(-6px);box-shadow:0 50px 70px -46px rgb(25 25 70 / .95)}
.kl-cases img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.55;transition:transform .8s cubic-bezier(.2,.7,.2,1),opacity .4s}
.kl-cases a:hover img{transform:scale(1.08);opacity:.4}
.kl-cases a::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgb(8 8 32 / .1) 0%,rgb(8 8 32 / .92) 78%)}
.kl-cases a>*:not(img){position:relative;z-index:1}
.kl-cases span{align-self:flex-start;font-size:.8rem;font-weight:600;padding:5px 13px;border-radius:99px;background:var(--red);margin-bottom:auto}
.kl-cases h3{font-size:1.3rem;font-weight:600;letter-spacing:-.02em;line-height:1.25;color:#fff}
.kl-cases em{margin-top:14px;font-style:normal;font-weight:600;font-size:.92rem;display:inline-flex;align-items:center;gap:8px;color:var(--red-soft)}
.kl-cases em i{font-size:.72rem;transition:transform .25s}
.kl-cases a:hover em i{transform:translateX(5px)}

/* about row */
.kl-places{display:grid;gap:12px}
.kl-places li{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:4px 16px;align-items:center;padding:18px 22px;border-radius:20px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .3s,box-shadow .3s}
.kl-places li:hover{transform:translateX(6px);box-shadow:inset 0 0 0 1px var(--navy)}
.kl-places b{font-weight:600;color:var(--navy);font-size:1.12rem}
.kl-places span{grid-column:1;color:var(--mute);font-size:.92rem}
.kl-places time{grid-row:1 / span 2;grid-column:2;font-size:.88rem;font-weight:600;padding:6px 14px;border-radius:99px;background:var(--soft);color:var(--navy);font-variant-numeric:tabular-nums}

/* partner logos, large and moving */
.kl-plogos{overflow:hidden;mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);-webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
.kl-plogos ul{display:flex;gap:18px;width:max-content;padding:6px 0;animation:kl-slide 40s linear infinite reverse}
.kl-plogos:hover ul{animation-play-state:paused}
.kl-plogos li{flex:none;width:230px;height:120px;display:grid;place-items:center;background:#fff;border-radius:22px;padding:22px 28px;box-shadow:inset 0 0 0 1px var(--line)}
.kl-plogos img{max-width:100%;max-height:74px;width:auto;height:auto;object-fit:contain}

@media (max-width:1040px){
  .kl-goal,.kl-show{grid-template-columns:1fr}
  .kl-goals button[aria-selected="true"],.kl-goals button:hover{transform:none}
  .kl-bento{grid-template-columns:repeat(2,1fr)}
  .kl-cases{grid-template-columns:1fr}
  .kl-cases a{min-height:260px}
  .kl-shot{transform:none}
}
@media (max-width:720px){
  .kl-bento{grid-template-columns:1fr;grid-auto-rows:auto}
  .kl-bento a.kl-feat{grid-column:auto;grid-row:auto}
  .kl-goals{grid-auto-flow:column;grid-auto-columns:minmax(230px,78%);overflow-x:auto;scroll-snap-type:x mandatory;padding-bottom:6px;scrollbar-width:none}
  .kl-goals::-webkit-scrollbar{display:none}
  .kl-goals button{scroll-snap-align:start}
  .kl-seg{width:100%}
  .kl-seg button{flex:1;padding:10px 8px}
  .kl-plogos li{width:170px;height:96px;padding:16px 20px}
  .kl-plogos img{max-height:58px}
}
@media (prefers-reduced-motion:reduce){
  .kl-plogos ul{flex-wrap:wrap;justify-content:center;width:auto}.kl-plogos li[aria-hidden]{display:none}.kl-plogos{mask-image:none;-webkit-mask-image:none}
  .kl-chart .ln{stroke-dashoffset:0}.kl-chart .ar,.kl-chart .pt{opacity:1}
}
/* floating role cards */
.kl-stack{position:relative;display:grid;gap:14px;perspective:1200px}
.kl-stack-in{display:grid;gap:14px;transform:rotateX(var(--rx,0deg)) rotateY(var(--ry,-8deg));transform-style:preserve-3d;transition:transform .35s cubic-bezier(.2,.7,.2,1)}
.kl-role{position:relative;display:grid;grid-template-columns:54px minmax(0,1fr) 40px;gap:16px;align-items:center;padding:18px 20px;border-radius:22px;color:#fff;background:linear-gradient(135deg,rgb(255 255 255 / .14),rgb(255 255 255 / .04));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .18),0 30px 60px -30px #000;backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);margin-left:calc(var(--i,0) * 26px);margin-right:calc((2 - var(--i,0)) * 26px);animation:kl-float 7s ease-in-out infinite;animation-delay:calc(var(--i,0) * -2.2s);transition:background .25s,box-shadow .25s}
@keyframes kl-float{0%,100%{transform:translate3d(0,0,0)}50%{transform:translate3d(0,-9px,24px)}}
.kl-role:hover{color:#fff;background:linear-gradient(135deg,rgb(255 255 255 / .26),rgb(255 255 255 / .1));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .5),0 30px 60px -24px #000}
.kl-role>i:first-child{width:54px;height:54px;border-radius:16px;display:grid;place-items:center;background:var(--grad);font-size:1.15rem;box-shadow:0 12px 24px -10px rgb(201 91 232 / .9)}
.kl-role small{display:block;font-size:.78rem;font-weight:600;color:var(--red-soft)}
.kl-role b{display:block;font-weight:600;font-size:1.12rem;line-height:1.25;letter-spacing:-.015em}
.kl-role span{display:block;font-size:.88rem;color:rgb(255 255 255 / .7);margin-top:2px}
.kl-role>i:last-child{width:40px;height:40px;border-radius:50%;display:grid;place-items:center;background:#fff;color:var(--navy);font-size:.85rem;transition:transform .25s,background .25s,color .25s}
.kl-role:hover>i:last-child{background:var(--red);color:#fff;transform:rotate(-45deg)}
/* ---------- Hiring timeline ---------- */
.kl-line{position:relative;display:grid;grid-template-columns:repeat(6,1fr);gap:20px}
.kl-line::before,.kl-line::after{content:"";position:absolute;left:28px;right:28px;top:27px;height:3px;border-radius:3px;background:#dfe2ee}
.kl-line::after{background:var(--grad);transform:scaleX(var(--p,0));transform-origin:left;transition:transform .2s linear}
.kl-line li{position:relative;z-index:1}
.kl-line li>i{width:56px;height:56px;border-radius:50%;display:grid;place-items:center;background:#fff;color:var(--navy);font-size:1.1rem;box-shadow:inset 0 0 0 2px #dfe2ee,0 0 0 8px var(--soft);transition:background .4s,color .4s,box-shadow .4s,transform .4s}
.kl-line li.is-done>i{background:var(--navy);color:#fff;box-shadow:inset 0 0 0 2px var(--navy),0 0 0 8px var(--soft);transform:scale(1.06)}
.kl-line small{display:block;font-size:.82rem;font-weight:600;color:var(--red-deep);margin-top:18px}
.kl-line b{display:block;font-weight:600;color:var(--navy);font-size:1.15rem;letter-spacing:-.015em}
.kl-line span{display:block;color:var(--mute);font-size:.94rem;margin-top:4px;max-width:28ch}


.kl-role{grid-template-columns:54px minmax(0,1fr) 40px}
.kl-role span{color:rgb(255 255 255 / .74)}
.kl-line span{max-width:24ch}
.kl-line b{font-size:1.06rem}
/* module explorer */
.kl-mod{display:grid;grid-template-columns:minmax(0,330px) minmax(0,1fr);gap:18px;align-items:start}
.kl-panel{border-radius:28px;background:#fff;box-shadow:inset 0 0 0 1px var(--line),0 50px 80px -60px rgb(25 25 70 / .9);overflow:hidden;scroll-margin-top:100px}
.kl-panel[hidden]{display:none}
.kl-js .kl-panel:not([hidden]){animation:kl-pane .5s cubic-bezier(.2,.7,.2,1)}
.kl-panel-top{display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,.9fr);gap:clamp(20px,3vw,40px);align-items:center;padding:clamp(24px,3vw,40px)}
.kl-panel small{font-size:.84rem;font-weight:600;color:var(--red-deep)}
.kl-panel h3{font-size:clamp(1.6rem,2.6vw,2.2rem);font-weight:600;letter-spacing:-.035em;line-height:1.12;color:var(--navy);margin-top:4px}
.kl-panel p{color:var(--mute);font-size:1.02rem;margin-top:12px}
.kl-panel figure{margin:0;border-radius:20px;overflow:hidden;background:var(--soft);aspect-ratio:4/3;display:grid;place-items:center}
.kl-panel figure img{width:100%;height:100%;object-fit:contain;display:block;padding:10px}
.kl-feats{display:grid;grid-template-columns:repeat(4,1fr);gap:1px;background:var(--line);border-top:1px solid var(--line)}
.kl-feats li{display:flex;align-items:center;gap:10px;padding:16px 18px;background:#fff;font-size:.93rem;font-weight:500;color:var(--navy);transition:background .2s}
.kl-feats li:hover{background:var(--soft)}
.kl-feats i{flex:none;width:24px;height:24px;border-radius:50%;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:.62rem}
.kl:not(.kl-js) .kl-panel+.kl-panel{margin-top:18px}
/* benefits */
.kl-why{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.kl-why li{padding:26px 24px;border-radius:24px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.kl-why li:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 40px 60px -44px rgb(25 25 70 / .9)}
.kl-why i{width:52px;height:52px;border-radius:16px;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:1.1rem;margin-bottom:18px}
.kl-why h3{font-size:1.14rem;font-weight:600;color:var(--navy);letter-spacing:-.015em}
.kl-why p{color:var(--mute);font-size:.94rem;margin-top:6px}
@media (max-width:1040px){
  .kl-mod{grid-template-columns:1fr}
  .kl-panel-top{grid-template-columns:1fr}
  .kl-feats{grid-template-columns:repeat(2,1fr)}
  .kl-why{grid-template-columns:repeat(2,1fr)}
  .kl-stack-in{transform:none!important}
  .kl-role{margin-left:0;margin-right:0}
  .kl-line{grid-template-columns:1fr;gap:22px}
  .kl-line::before,.kl-line::after{left:27px;right:auto;top:28px;bottom:28px;width:3px;height:auto}
  .kl-line::after{transform:scaleY(var(--p,0));transform-origin:top}
  .kl-line li{display:grid;grid-template-columns:56px minmax(0,1fr);gap:0 20px;align-items:start}
  .kl-line li>i{grid-row:1 / span 3}
  .kl-line small{margin-top:2px}
  .kl-line span{max-width:none}
}
@media (max-width:720px){
  .kl-why{grid-template-columns:1fr}
  .kl-feats{grid-template-columns:1fr}
  .kl-role{padding:14px;grid-template-columns:46px minmax(0,1fr) 36px;gap:12px;border-radius:18px;animation:none}
  .kl-role>i:first-child{width:46px;height:46px;border-radius:14px}
  .kl-role b{font-size:1rem}
  .kl-role>i:last-child{width:36px;height:36px}
}

.kl-hero h1 span{display:block}
.kl-bento--3{grid-template-columns:repeat(3,1fr);grid-auto-rows:auto}
/* hero diagram: sources -> cloud platform -> outcomes */
.kl-flow{display:grid;grid-template-columns:minmax(0,1fr) 44px minmax(0,1.15fr) 44px minmax(0,1fr);align-items:center;padding:22px;border-radius:28px;background:linear-gradient(135deg,rgb(255 255 255 / .1),rgb(255 255 255 / .03));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .16),0 40px 70px -40px #000;backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px)}
.kl-flow ul{display:grid;gap:10px}
.kl-flow li{display:flex;align-items:center;gap:10px;padding:11px 12px;border-radius:14px;background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .14);font-size:.86rem;font-weight:500;line-height:1.25}
.kl-flow li i{flex:none;width:30px;height:30px;border-radius:9px;display:grid;place-items:center;background:rgb(255 255 255 / .12);font-size:.8rem;color:var(--red-soft)}
.kl-flow small{display:block;font-size:.76rem;font-weight:600;color:rgb(255 255 255 / .6);margin-bottom:10px}
.kl-wire{position:relative;height:100%;min-height:150px}
.kl-wire::before{content:"";position:absolute;left:0;right:0;top:50%;height:2px;background:linear-gradient(90deg,#ff5a5f,#7c6cff);opacity:.5}
.kl-wire i{position:absolute;top:50%;left:0;width:9px;height:9px;margin-top:-4px;border-radius:50%;background:#fff;box-shadow:0 0 12px 3px rgb(255 138 142 / .9);animation:kl-wire 2.2s linear infinite}
.kl-wire i:nth-child(2){animation-delay:-1.1s}
@keyframes kl-wire{from{left:-4px;opacity:0}15%{opacity:1}85%{opacity:1}to{left:calc(100% - 5px);opacity:0}}
.kl-hub{position:relative;text-align:center;padding:26px 16px;border-radius:22px;background:var(--grad);box-shadow:0 24px 50px -20px rgb(201 91 232 / .9)}
.kl-hub::before,.kl-hub::after{content:"";position:absolute;inset:-8px;border-radius:28px;border:1px solid rgb(255 255 255 / .35);animation:kl-ring 2.8s ease-out infinite}
.kl-hub::after{animation-delay:-1.4s}
@keyframes kl-ring{from{transform:scale(.96);opacity:.9}to{transform:scale(1.12);opacity:0}}
.kl-hub>i{font-size:2rem}
.kl-hub b{display:block;font-weight:600;font-size:1.02rem;line-height:1.25;margin-top:10px}
.kl-hub div{display:flex;flex-wrap:wrap;justify-content:center;gap:6px;margin-top:12px}
.kl-hub span{font-size:.74rem;font-weight:600;padding:4px 10px;border-radius:99px;background:rgb(255 255 255 / .22)}
/* results */
.kl-wins{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.kl-wins li{padding:30px 28px;border-radius:26px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.kl-wins li:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 44px 64px -44px rgb(25 25 70 / .95)}
.kl-wins small{font-size:.84rem;font-weight:600;color:var(--red-deep)}
.kl-wins b{display:block;font-size:clamp(2.6rem,4.4vw,3.8rem);font-weight:600;line-height:1;letter-spacing:-.045em;margin:10px 0 12px;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.kl-wins b.kl-word{font-size:clamp(1.9rem,3vw,2.6rem);line-height:1.1}
.kl-wins p{color:var(--mute);font-size:1rem}
@media (max-width:1040px){.kl-bento--3{grid-template-columns:repeat(2,1fr)}.kl-wins{grid-template-columns:1fr}}
@media (max-width:720px){
  .kl-bento--3{grid-template-columns:1fr}
  .kl-flow{grid-template-columns:1fr;gap:0;padding:16px}
  .kl-wire{min-height:34px;height:34px}
  .kl-wire::before{left:50%;right:auto;top:0;bottom:0;width:2px;height:auto;background:linear-gradient(#ff5a5f,#7c6cff)}
  .kl-wire i{left:50%;margin-left:-4px;margin-top:0;animation-name:kl-wire-v}
  .kl-flow ul{grid-template-columns:1fr}
  .kl-hub{margin:0 8px}
}
@keyframes kl-wire-v{from{top:-4px;opacity:0}15%{opacity:1}85%{opacity:1}to{top:calc(100% - 5px);opacity:0}}
</style>
@endverbatim

<main class="kl" id="kl-root">

  {{-- ================= HERO ================= --}}
  <section class="kl-hero">
    <div class="kl-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="kl-wrap kl-hero-grid">
      <div>
        <span class="kl-pill"><span class="kl-dot"></span> Cloud analytics</span>
        <h1>Cloud analytics and data modernisation <span>on Azure, AWS and Google Cloud</span></h1>
        <p class="kl-hero-lead">Whether you are starting your cloud journey or optimising an existing environment, KAN Infocom designs, migrates and manages secure, scalable and cost-efficient cloud platforms for your data.</p>
        <div class="kl-hero-cta">
          <a class="kl-btn" href="{{ url('/contact') }}">Talk to a cloud expert <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <a class="kl-btn kl-btn--glass" href="#kl-offerings">See our cloud services</a>
        </div>
      </div>
      <div class="kl-flow" role="img" aria-label="Data from applications, databases and files flows into a cloud data platform on Azure, AWS or Google Cloud, and out to dashboards, analytics and AI.">
        <div aria-hidden="true">
          <small>Your data today</small>
          <ul>
            <li><i class="fa-solid fa-window-restore"></i> Applications</li>
            <li><i class="fa-solid fa-database"></i> Databases</li>
            <li><i class="fa-solid fa-file-excel"></i> Files and spreadsheets</li>
          </ul>
        </div>
        <div class="kl-wire" aria-hidden="true"><i></i><i></i></div>
        <div class="kl-hub" aria-hidden="true">
          <i class="fa-solid fa-cloud"></i>
          <b>Cloud data platform</b>
          <div><span>Azure</span><span>AWS</span><span>Google Cloud</span></div>
        </div>
        <div class="kl-wire" aria-hidden="true"><i></i><i></i></div>
        <div aria-hidden="true">
          <small>What you get</small>
          <ul>
            <li><i class="fa-solid fa-chart-pie"></i> Live dashboards</li>
            <li><i class="fa-solid fa-chart-line"></i> Advanced analytics</li>
            <li><i class="fa-solid fa-brain"></i> AI-ready data</li>
          </ul>
        </div>
      </div>
    </div>
    <div class="kl-marquee">
      <span>What we work with</span>
      <div class="kl-track">
        @foreach ([false, true] as $copy)
        <ul @if ($copy) aria-hidden="true" @endif>
          @foreach ($strip as $s)
          <li><i class="fa-solid fa-bolt" aria-hidden="true"></i> {{ $s }}</li>
          @endforeach
        </ul>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ================= JOURNEY ================= --}}
  <section class="kl-sec kl-sec--soft" id="kl-journey">
    <div class="kl-wrap">
      <div class="kl-head" data-rv>
        <div>
          <h2>Wherever you are on the <span class="kl-grad">cloud journey</span></h2>
          <p class="kl-lead">We can join at any step, and stay for the ones that follow.</p>
        </div>
      </div>
      <ol class="kl-line" id="kl-line">
        @foreach ($journey as $s)
        <li><i class="fa-solid {{ $s[0] }}" aria-hidden="true"></i><small>Step {{ $loop->iteration }}</small><b>{{ $s[1] }}</b><span>{{ $s[2] }}</span></li>
        @endforeach
      </ol>
    </div>
  </section>

  {{-- ================= OFFERINGS ================= --}}
  <section class="kl-sec kl-dark" id="kl-offerings">
    <div class="kl-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="kl-wrap">
      <div class="kl-head" data-rv>
        <div>
          <h2>Six cloud services, <span class="kl-grad">one accountable team</span></h2>
          <p class="kl-lead">Take one service or the full set, from strategy to day-to-day operations.</p>
        </div>
      </div>
      <div class="kl-bento kl-bento--3">
        @foreach ($offerings as $o)
        <a href="{{ url('/contact') }}" data-rv style="--d:{{ $loop->index % 3 }}">
          <i class="fa-solid {{ $o[0] }}" aria-hidden="true"></i>
          <h3>{{ $o[1] }}</h3>
          <p>{{ $o[2] }}</p>
          <em>Discuss this service <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></em>
        </a>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ================= RESULTS ================= --}}
  <section class="kl-sec" id="kl-results">
    <div class="kl-wrap">
      <div class="kl-head" data-rv>
        <div>
          <h2>Results our clients <span class="kl-grad">have seen</span></h2>
          <p class="kl-lead">Three cloud projects and what changed afterwards.</p>
        </div>
        <a class="kl-btn kl-btn--ghost" href="{{ url('/industrysolutionmain') }}">Read our case studies <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
      </div>
      <ul class="kl-wins">
        @foreach ($results as $r)
        <li class="kl-spot" data-rv style="--d:{{ $loop->index }}"><small>{{ $r[0] }}</small><b @if ($r[3]) class="kl-word" @endif>{{ $r[1] }}</b><p>{{ $r[2] }}</p></li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- ================= WHY KAN ================= --}}
  <section class="kl-sec kl-sec--soft" id="kl-why">
    <div class="kl-wrap">
      <div class="kl-head" data-rv>
        <div>
          <h2>Why teams choose KAN <span class="kl-grad">for cloud</span></h2>
        </div>
      </div>
      <ul class="kl-why">
        @foreach ($reasons as $r)
        <li class="kl-spot" data-rv style="--d:{{ $loop->index }}"><i class="fa-solid {{ $r[0] }}" aria-hidden="true"></i><h3>{{ $r[1] }}</h3><p>{{ $r[2] }}</p></li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- ================= RELATED ================= --}}
  <section class="kl-sec" id="kl-related">
    <div class="kl-wrap">
      <div class="kl-head" data-rv>
        <div>
          <h2>What to build on <span class="kl-grad">your cloud</span></h2>
          <p class="kl-lead">Services that turn a cloud platform into decisions.</p>
        </div>
      </div>
      <div class="kl-svc">
        @foreach ($related as $s)
        <a class="kl-spot" href="{{ url($s[3]) }}" data-rv style="--d:{{ $loop->index }}">
          <i class="fa-solid {{ $s[0] }}" aria-hidden="true"></i>
          <h3>{{ $s[1] }}</h3>
          <p>{{ $s[2] }}</p>
          <em>Explore <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></em>
        </a>
        @endforeach
        <a class="kl-svc-cta" href="{{ url('/staffing') }}" data-rv style="--d:3">
          <div><h3>Need cloud engineers?</h3><p>Add certified cloud and DevOps talent to your own team.</p></div>
          <em>IT staffing <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></em>
        </a>
      </div>
    </div>
  </section>

  {{-- ================= FAQ ================= --}}
  <section class="kl-sec kl-sec--soft" id="kl-faq">
    <div class="kl-wrap kl-faq-grid">
      <div data-rv>
        <h2>Cloud questions, <span class="kl-grad">answered</span></h2>
        <p class="kl-lead">Short answers before you talk to us.</p>
      </div>
      <div class="kl-faq" data-rv style="--d:1">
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
  <section class="kl-sec">
    <div class="kl-wrap">
      <div class="kl-cta" data-rv>
        <div class="kl-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
        <h2>Plan your move to <span class="kl-grad">the cloud</span></h2>
        <p>Tell us what you run today and where you want to be. We will come back with a roadmap you can act on.</p>
        <div class="kl-hero-cta">
          <a class="kl-btn" href="{{ url('/contact') }}">Talk to a cloud expert <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <a class="kl-btn kl-btn--glass" href="{{ url('/enterprise-data-ai-transformation') }}">Data and AI Transformation</a>
        </div>
      </div>
    </div>
  </section>

</main>

<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>

@verbatim
<script>
(function () {
  var root = document.getElementById('kl-root'); if (!root) return;
  root.classList.add('kl-js');
  var $ = function (s) { return [].slice.call(root.querySelectorAll(s)); };
  var calm = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* video: the YouTube player loads only when clicked */
  $('[data-kl-video]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var f = document.createElement('iframe');
      f.src = 'https://www.youtube-nocookie.com/embed/' + btn.getAttribute('data-kl-video') + '?autoplay=1&rel=0';
      f.title = 'KAN Infocom story video';
      f.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
      f.allowFullscreen = true;
      btn.innerHTML = ''; btn.appendChild(f);
    }, { once: true });
  });

  /* cursor spotlight on cards */
  $('.kl-spot').forEach(function (el) {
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
  $('.kl-bento a').forEach(function (el) {
    el.addEventListener('pointermove', function (e) {
      var r = el.getBoundingClientRect();
      el.style.setProperty('--mx', (e.clientX - r.left) + 'px'); el.style.setProperty('--my', (e.clientY - r.top) + 'px');
    });
  });


  /* hero module cards tilt with the pointer */
  var hero = root.querySelector('.kl-hero'), stack = document.getElementById('kl-stack');
  if (hero && stack && !calm && window.matchMedia('(hover: hover)').matches) {
    hero.addEventListener('pointermove', function (e) {
      var r = hero.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
      stack.style.setProperty('--ry', (-8 + x * 10).toFixed(2) + 'deg'); stack.style.setProperty('--rx', (-y * 8).toFixed(2) + 'deg');
    });
    hero.addEventListener('pointerleave', function () { stack.style.removeProperty('--ry'); stack.style.removeProperty('--rx'); });
  }
  /* links that open a module tab (hero cards) */
  $('[data-kl-open]').forEach(function (a) {
    a.addEventListener('click', function () { var t = document.getElementById(a.getAttribute('data-kl-open')); if (t) t.click(); });
  });
  /* lifecycle line fills as it scrolls into view */
  var line = document.getElementById('kl-line'), steps = line ? [].slice.call(line.querySelectorAll('li')) : [];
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
  var track = document.getElementById('kl-none'), nav = root.querySelector('.kl-timenav');
  if (track && nav) {
    var btns = nav.querySelectorAll('button');
    var sync = function () {
      btns[0].disabled = track.scrollLeft < 8;
      btns[1].disabled = track.scrollLeft + track.clientWidth > track.scrollWidth - 8;
    };
    [].forEach.call(btns, function (b) {
      b.addEventListener('click', function () {
        var card = track.querySelector('li'), step = card ? card.offsetWidth + 20 : 300;
        track.scrollBy({ left: step * parseInt(b.getAttribute('data-kl-time'), 10), behavior: calm ? 'auto' : 'smooth' });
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
      var el = e.target, end = parseInt(el.getAttribute('data-kl-count'), 10), t0 = null;
      function step(t) {
        if (!t0) t0 = t; var p = Math.min((t - t0) / 1500, 1);
        el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step);
      }
      el.textContent = '0'; requestAnimationFrame(step);
    });
  }, { threshold: 0.6 });
  $('[data-kl-count]').forEach(function (el) { counts.observe(el); });
})();
</script>
@endverbatim

@endsection
