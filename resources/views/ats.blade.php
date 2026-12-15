@extends('layouts.app')

@section('title', 'KAN ATS | Applicant Tracking System and Global HR Platform')
@section('meta_description', 'KAN ATS is an enterprise applicant tracking system for jobs, candidate pipelines, recruiter governance, external partners, a talent marketplace and analytics.')

@section('content')

@include('includes.header')

@php
    /* ------------------------------------------------------------------
     | Page content. Edit the lists below to change what the page shows.
     | ------------------------------------------------------------------ */
    $brochure = asset('brochures/KAN-ATS-Brochure.pdf');

    $strip = ['Recruitment management', 'Candidate pipeline', 'Recruiter governance', 'External partners', 'Talent marketplace', 'Analytics and reporting', 'Job requisitions', 'Role-based access', 'Audit logs'];

    $pains = [
        ['fa-shuffle',         'Scattered candidate data',         'Profiles and hiring updates become difficult to track across disconnected tools.'],
        ['fa-circle-question', 'Unclear hiring demand',            'Open requirements and ownership become difficult to prioritize.'],
        ['fa-clock-rotate-left','Manual follow-ups',               'Repeated status checks consume recruiter time and create delays.'],
        ['fa-eye-slash',       'Limited performance visibility',   'Teams struggle to identify bottlenecks and measure delivery.'],
        ['fa-people-arrows',   'Fragmented partner coordination',  'External talent submissions need consistent tracking and communication.'],
    ];

    /* id, tab name, heading, text, points, image file, image description, width, height */
    $areas = [
        ['dashboard', 'Dashboard', 'Track, manage and hire the best talent, faster',
            'Get a centralized view of applications, screening progress, interviews, offers and open jobs.',
            ['Application overview and key recruitment metrics at a glance', 'Hiring pipeline from application to hire', 'Source insights, hiring trends and upcoming interviews'],
            'kan-ats-dashboard.webp', 'KAN ATS dashboard with total applications, hiring pipeline, open jobs and top hiring sources', 1117, 482],
        ['jobs', 'Jobs', 'Manage every requirement. Control every priority.',
            'Create, publish and track job openings from one connected workspace, including department-wise demand and client hiring requirements.',
            ['Job requisitions captured, created and managed centrally', 'Department-wise and client-wise hiring views', 'Quick filters and status control for every opening'],
            'kan-ats-job-requisitions.webp', 'KAN ATS job requisitions list with department, client, location, openings, applications and status', 1472, 497],
        ['pipeline', 'Pipeline', 'Every candidate. Every stage. One connected view.',
            'Track and move candidates across screening, assessment and interview workflows from one collaborative hiring board.',
            ['Stage management across sourcing, screening and interviews', 'Job-wise pipeline with board and table views', 'Recruiter ownership with status and sub-status labels'],
            'kan-ats-candidate-pipeline.webp', 'KAN ATS candidate pipeline board with sourced, screening, assessment, interview and offer stages', 1388, 483],
        ['reports', 'Reports', 'Turn candidate activity into actionable reporting',
            'View export-ready candidate records with job, client, stage and application status details from one reporting workspace.',
            ['Centralized reports across jobs, clients and recruiters', 'Stage and sub-stage tracking for every candidate', 'Bulk export to Excel for follow-up and stakeholder reviews'],
            'kan-ats-candidate-reports.webp', 'KAN ATS candidate reports with client, job title, status and sub-status columns', 1385, 511],
        ['analytics', 'Analytics', 'Measure performance. Identify hiring bottlenecks.',
            'Get a centralized view of sourcing, pipeline progression, offers, joiners and recruiter contribution from one analytics workspace.',
            ['Recruitment KPIs and hiring funnel with stage conversion', 'Internal recruiters versus external agencies compared', 'Time to fill and scheduled reports for stakeholders'],
            'kan-ats-analytics.webp', 'KAN ATS analytics with qualified candidates, interviews attended, offers released, joiners and median time to fill', 1292, 549],
        ['team', 'Team and roles', 'Build a connected recruitment delivery team',
            'Manage users, roles, recruiter seats and access controls from one governed workspace.',
            ['User management and invitations with a secure invite flow', 'Organization roles such as tenant admin, hiring manager, internal and external recruiter', 'Role-based access control and recruiter seat quotas'],
            'kan-ats-team-governance.webp', 'KAN ATS team members and recruiter governance with users, roles and access security', 1173, 391],
        ['marketplace', 'Marketplace', 'Connect available talent with hiring demand',
            'Discover bench resources, partner talent and deployment-ready profiles from one connected marketplace.',
            ['Bench talent discovery to find suitable skill profiles', 'Verified partner network of trusted supplier partners', 'Deployment readiness for faster shortlisting and mobilization'],
            'kan-ats-talent-marketplace.webp', 'KAN ATS Global talent marketplace with bench talent, partner network and deployment requests', 1231, 510],
    ];

    /* icon, small label, name, text */
    $modules = [
        ['fa-list-check',     'Pillar', 'Manage',               'Dashboard, Jobs and Candidate Pipeline keep demand and candidates moving.'],
        ['fa-chart-column',   'Pillar', 'Measure',              'Candidate Reports and Analytics show outcomes, funnel movement and recruiter productivity.'],
        ['fa-people-group',   'Pillar', 'Collaborate',          'Team and Recruiters, External Partners and the Talent Marketplace connect everyone involved.'],
        ['fa-scale-balanced', 'Pillar', 'Govern and support',   'Audit Logs, Help and Support, and Account and Settings keep operations accountable.'],
        ['fa-clipboard-list', 'Module', 'Audit logs',           'Review recorded events and user actions for activity traceability and internal governance.'],
        ['fa-life-ring',      'Module', 'Help and support',     'A central point for workflow guidance, product assistance requests and day-to-day adoption.'],
        ['fa-gear',           'Module', 'Account and settings', 'Manage account information, organization and user settings, and operational alignment.'],
        ['fa-user-lock',      'Module', 'Access control',       'Enforce role-based access so the right people see the right data.'],
    ];

    $steps = [
        ['fa-file-signature', 'Jobs',                     'Define demand',        'Capture requirements and hiring context.'],
        ['fa-magnifying-glass','Marketplace and partners', 'Discover talent',      'Explore relevant profiles and submissions.'],
        ['fa-filter',         'Candidate pipeline',       'Screen and submit',    'Coordinate candidate review and progression.'],
        ['fa-comments',       'Pipeline and teams',       'Interview and select', 'Track interview and selection activity.'],
        ['fa-chart-line',     'Reports and analytics',    'Track outcomes',       'Review delivery and performance indicators.'],
    ];

    $benefits = [
        ['fa-layer-group',   'Better organization',            'Bring hiring demand and candidate activity into a structured workspace.'],
        ['fa-binoculars',    'Clearer delivery visibility',    'Review candidate progress, workload and recruitment performance.'],
        ['fa-people-arrows', 'Connected collaboration',        'Coordinate internal recruiters and external talent partners.'],
        ['fa-shield-halved', 'Operational accountability',     'Support traceability, user administration and consistent workflows.'],
        ['fa-building',      'For enterprise HR',              'Coordinate internal hiring and stakeholder reviews.'],
        ['fa-network-wired', 'For staffing firms and networks','Manage multiple requirements and connect talent supply to demand.'],
    ];

    $engage = [
        ['fa-compass',       'Discover',    'Understand',   'Map volumes, teams, workflows and reporting needs.'],
        ['fa-display',       'Demonstrate', 'Walk through', 'See the relevant modules and confirm configuration.'],
        ['fa-vial',          'Validate',    'Pilot',        'Agree pilot scope, data, measures and acceptance criteria.'],
        ['fa-rocket',        'Onboard',     'Go live',      'Finalize commercial terms, training, rollout and support.'],
    ];

    $faqs = [
        ['What is KAN ATS?', 'KAN ATS is an enterprise applicant tracking platform that streamlines recruitment, coordinates teams, tracks hiring progress and brings core hiring operations, analytics and collaboration into a unified SaaS workspace.'],
        ['Who is KAN ATS designed for?', 'It is designed to support enterprise HR teams, staffing firms and recruitment partner networks. Enterprise HR can coordinate internal hiring and stakeholder reviews, while staffing firms can manage multiple requirements and connect talent supply to demand.'],
        ['Which modules does KAN ATS include?', 'Dashboard, Jobs, Candidate Pipeline, Candidate Reports, Analytics, Team and Recruiters, External Partners, Talent Marketplace, Audit Logs, Help and Support, and Account and Settings.'],
        ['Can we work with external recruitment agencies in KAN ATS?', 'Yes. External partners and the talent marketplace let you coordinate supplier partners and bench talent, and analytics compares internal recruiters with external agencies.'],
        ['How does KAN ATS control who can see what?', 'Role-based access control is enforced with standard organization roles such as tenant admin, hiring manager, internal recruiter and external recruiter. Recruiter seats are tracked against your quota and audit logs record user actions.'],
        ['What reporting and analytics are available?', 'Recruitment KPIs, the hiring funnel with stage conversion, recruiter performance, median time to fill, candidate reports with export to Excel, and scheduled reports for stakeholders.'],
        ['How does onboarding work?', 'Engagement follows four steps: discover, demonstrate, validate and onboard. Hosting region, tenant isolation, integrations, retention, backup, support SLA and subscription pricing are confirmed during evaluation.'],
    ];

    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'SoftwareApplication',
                'name' => 'KAN ATS',
                'applicationCategory' => 'BusinessApplication',
                'operatingSystem' => 'Web',
                'url' => 'https://kaninfos.com/ats',
                'description' => 'KAN ATS is an enterprise applicant tracking system for jobs, candidate pipelines, recruiter governance, external partners, a talent marketplace and analytics.',
                'image' => asset('images/products/kan-ats-hiring-workspace.webp'),
                'featureList' => array_merge(array_column($areas, 1), ['External partners', 'Audit logs', 'Access control']),
                'publisher' => ['@type' => 'Organization', 'name' => 'KAN Infocom', 'url' => 'https://kaninfos.com/'],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://kaninfos.com'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'KAN ATS', 'item' => 'https://kaninfos.com/ats'],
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
.ky{margin:0 calc(var(--bs-gutter-x,1.5rem) * -.5);--navy:#191946;--deep:#080820;--red:#ED1C24;--red-deep:#c5121a;--red-soft:#ff8a8e;--violet:#7c6cff;--sky:#4cc9f0;--ink:#14172b;--mute:#5a6178;--line:#e1e4ee;--soft:#f4f5fa;--ok:#0f7b4f;--grad:linear-gradient(100deg,#ff5a5f 0%,#c95be8 52%,#7c6cff 100%);
  font-family:Poppins,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--ink);font-size:1rem;line-height:1.6;background:#fff;-webkit-font-smoothing:antialiased;overflow-x:clip}
.ky *,.ky *::before,.ky *::after{box-sizing:border-box}
.ky-wrap{max-width:1240px;margin:0 auto;padding:0 24px}
:where(.ky) :is(h1,h2,h3){font-family:inherit;margin:0}
:where(.ky) p{margin:0}
:where(.ky) :is(ul,ol){margin:0;padding:0;list-style:none}
:where(.ky) fieldset{border:0;margin:0;padding:0;min-width:0}
.ky a{text-decoration:none}
.ky h2{font-size:clamp(1.9rem,3.4vw,2.9rem);font-weight:600;line-height:1.08;letter-spacing:-.035em;color:var(--navy);text-wrap:balance}
.ky-grad{background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.ky-lead{color:var(--mute);font-size:1.05rem;max-width:56ch;margin-top:12px}
.ky-sec{position:relative;padding:clamp(52px,5.4vw,84px) 0;scroll-margin-top:84px}
.ky-sec--soft{background:var(--soft)}
.ky-head{display:flex;flex-wrap:wrap;align-items:end;justify-content:space-between;gap:16px 32px;margin-bottom:clamp(24px,2.8vw,36px)}
.ky :is(a,button,input,textarea,select):focus-visible{outline:3px solid var(--red-soft);outline-offset:3px}
.ky-btn{position:relative;display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:52px;padding:0 26px;border-radius:99px;font:inherit;font-weight:600;font-size:1rem;border:0;background:var(--red);color:#fff;cursor:pointer;white-space:nowrap;overflow:hidden;transition:transform .25s cubic-bezier(.2,.7,.2,1),box-shadow .25s,background .2s,color .2s}
.ky-btn::before{content:"";position:absolute;inset:0;background:linear-gradient(110deg,transparent 30%,rgb(255 255 255 / .35) 50%,transparent 70%);transform:translateX(-120%);transition:transform .6s}
.ky-btn:hover{color:#fff;transform:translateY(-2px);box-shadow:0 18px 34px -12px rgb(237 28 36 / .75)}
.ky-btn:hover::before{transform:translateX(120%)}
.ky-btn[disabled]{opacity:.7;cursor:progress;transform:none;box-shadow:none}
.ky-btn--glass{background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .3);backdrop-filter:blur(8px)}
.ky-btn--glass:hover{background:#fff;color:var(--navy);box-shadow:0 18px 34px -16px #000}
.ky-btn--navy{background:var(--navy)}
.ky-btn--navy:hover{box-shadow:0 18px 34px -14px rgb(25 25 70 / .85)}
.ky-btn--ghost{background:#fff;color:var(--navy);box-shadow:inset 0 0 0 1.5px var(--line)}
.ky-btn--ghost:hover{color:var(--navy);box-shadow:inset 0 0 0 1.5px var(--navy)}
.ky-btn i{font-size:.85rem;transition:transform .25s}
.ky-btn:hover i.fa-arrow-right{transform:translateX(4px)}

/* reveal on scroll: classes are added by script, so content is visible without JavaScript */
.ky-js [data-rv]{opacity:0;transform:translateY(28px) scale(.985);transition:opacity .8s cubic-bezier(.2,.7,.2,1),transform .8s cubic-bezier(.2,.7,.2,1);transition-delay:calc(var(--d,0) * 90ms)}
.ky-js [data-rv].is-in{opacity:1;transform:none}
/* cursor spotlight */
.ky-spot{position:relative;isolation:isolate}
.ky-spot::after{content:"";position:absolute;inset:0;border-radius:inherit;pointer-events:none;z-index:-1;opacity:0;transition:opacity .3s;background:radial-gradient(360px circle at var(--mx,50%) var(--my,50%),rgb(124 108 255 / .2),transparent 65%)}
.ky-spot:hover::after{opacity:1}

/* ---------- Hero ---------- */
.ky-hero{position:relative;color:#fff;overflow:hidden;padding:clamp(112px,8.6vw,132px) 0 0;background:var(--deep)}
.ky-aurora{position:absolute;inset:0;overflow:hidden;pointer-events:none}
.ky-aurora i{position:absolute;border-radius:50%;filter:blur(90px);opacity:.75;will-change:transform}
.ky-aurora i:nth-child(1){width:560px;height:560px;right:-120px;top:-180px;background:#e0182a;animation:ky-drift 16s ease-in-out infinite alternate}
.ky-aurora i:nth-child(2){width:520px;height:520px;left:-160px;bottom:-220px;background:#5b4bff;animation:ky-drift 20s ease-in-out infinite alternate-reverse}
.ky-aurora i:nth-child(3){width:380px;height:380px;left:42%;top:30%;background:#1b6cff;opacity:.38;animation:ky-drift 24s ease-in-out infinite alternate}
@keyframes ky-drift{0%{transform:translate3d(0,0,0) scale(1)}100%{transform:translate3d(60px,40px,0) scale(1.18)}}
.ky-hero::before{content:"";position:absolute;inset:0;background-image:linear-gradient(rgb(255 255 255 / .05) 1px,transparent 1px),linear-gradient(90deg,rgb(255 255 255 / .05) 1px,transparent 1px);background-size:64px 64px;mask-image:radial-gradient(1000px 620px at 30% 30%,#000,transparent 78%);-webkit-mask-image:radial-gradient(1000px 620px at 30% 30%,#000,transparent 78%)}
.ky-hero-grid{position:relative;display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);gap:clamp(28px,5vw,80px);align-items:center;padding-bottom:clamp(40px,4.6vw,64px)}
.ky-pill{display:inline-flex;align-items:center;gap:10px;padding:7px 16px 7px 12px;border-radius:99px;font-size:.88rem;font-weight:500;color:#fff;background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .2);backdrop-filter:blur(8px);transition:background .2s}
.ky-pill:hover{background:rgb(255 255 255 / .16);color:#fff}
.ky-pill b{font-weight:600}
.ky-pill i{font-size:.7rem;opacity:.8}
.ky-dot{width:9px;height:9px;border-radius:50%;background:#3ddc84;animation:ky-pulse 2s infinite}
@keyframes ky-pulse{0%{box-shadow:0 0 0 0 rgb(61 220 132 / .65)}70%{box-shadow:0 0 0 10px rgb(61 220 132 / 0)}100%{box-shadow:0 0 0 0 rgb(61 220 132 / 0)}}
.ky-hero h1{font-size:clamp(2.5rem,4.9vw,4.4rem);font-weight:600;line-height:1;letter-spacing:-.045em;color:#fff;margin-top:22px}
.ky-hero h1 span{display:block;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent;padding-bottom:.12em}
.ky-hero-lead{font-size:clamp(1.05rem,1.3vw,1.2rem);color:rgb(255 255 255 / .8);max-width:46ch;margin-top:14px}
.ky-hero-cta{display:flex;flex-wrap:wrap;gap:12px;margin-top:30px}
/* tool marquee */
.ky-marquee{position:relative;display:flex;align-items:center;gap:24px;border-top:1px solid rgb(255 255 255 / .12);padding:16px 0;background:rgb(255 255 255 / .03);backdrop-filter:blur(6px)}
.ky-marquee>span{flex:none;padding-left:max(24px,calc((100vw - 1240px) / 2 + 24px));font-size:.86rem;font-weight:600;color:rgb(255 255 255 / .6)}
.ky-track{display:flex;overflow:hidden;flex:1;mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);-webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
.ky-track ul{display:flex;flex:none;gap:12px;padding-right:12px;animation:ky-scroll 34s linear infinite}
.ky-track:hover ul{animation-play-state:paused}
@keyframes ky-scroll{to{transform:translateX(-100%)}}
.ky-track li{display:flex;align-items:center;gap:9px;white-space:nowrap;font-size:.92rem;font-weight:500;color:rgb(255 255 255 / .86);padding:7px 16px;border-radius:99px;box-shadow:inset 0 0 0 1px rgb(255 255 255 / .16)}
.ky-track li i{color:var(--red-soft);font-size:.8rem}

@keyframes ky-float{0%,100%{transform:translate3d(0,0,0)}50%{transform:translate3d(0,-8px,0)}}

/* ---------- About: hero stats ---------- */
.ky-hero h1{font-size:clamp(2.1rem,3.9vw,3.5rem);line-height:1.06}
.ky-hero h1 span{display:inline}
.ky-stats{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.ky-stats li{padding:22px 24px;border-radius:22px;background:linear-gradient(135deg,rgb(255 255 255 / .14),rgb(255 255 255 / .04));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .18),0 30px 60px -30px #000;backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);animation:ky-float 7s ease-in-out infinite;animation-delay:calc(var(--i,0) * -1.7s)}
.ky-stats b{display:block;font-size:clamp(2.2rem,3.6vw,3.2rem);font-weight:600;line-height:1;letter-spacing:-.04em;font-variant-numeric:tabular-nums;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.ky-stats li>span{display:block;margin-top:8px;font-size:.95rem;color:rgb(255 255 255 / .78)}
.ky-track li img{height:18px;width:auto}

/* ---------- Who we are ---------- */
.ky-two{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);gap:clamp(28px,5vw,72px);align-items:center}
.ky-two p+p{margin-top:14px}
.ky-two p{color:var(--mute);font-size:1.03rem}
.ky-two p.ky-strong{color:var(--navy);font-weight:600;font-size:1.12rem}
.ky-ticks{display:grid;gap:10px;margin-top:20px}
.ky-ticks li{display:grid;grid-template-columns:28px minmax(0,1fr);gap:12px;align-items:start;font-size:.98rem}
.ky-ticks i{width:28px;height:28px;border-radius:50%;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:.7rem}
.ky-video{position:relative;display:block;width:100%;aspect-ratio:16/10;border:0;padding:0;border-radius:28px;overflow:hidden;cursor:pointer;background:linear-gradient(135deg,#191946,#2a1f55);box-shadow:0 50px 80px -50px rgb(25 25 70 / .9);transition:transform .4s cubic-bezier(.2,.7,.2,1)}
.ky-video:hover{transform:translateY(-4px) scale(1.01)}
.ky-video img{width:100%;height:100%;object-fit:cover;display:block;opacity:.8;transition:opacity .25s,transform .6s}
.ky-video:hover img{opacity:1;transform:scale(1.05)}
.ky-video span{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);width:84px;height:84px;border-radius:50%;background:var(--red);color:#fff;display:grid;place-items:center;font-size:1.5rem;box-shadow:0 0 0 14px rgb(255 255 255 / .22);animation:ky-ring 2.4s infinite}
@keyframes ky-ring{0%{box-shadow:0 0 0 0 rgb(255 255 255 / .5)}70%{box-shadow:0 0 0 22px rgb(255 255 255 / 0)}100%{box-shadow:0 0 0 0 rgb(255 255 255 / 0)}}
.ky-video em{position:absolute;left:0;right:0;bottom:0;padding:40px 22px 18px;font-style:normal;font-size:.92rem;font-weight:600;color:#fff;text-align:left;background:linear-gradient(transparent,rgb(8 8 32 / .9))}
.ky-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}

/* ---------- Services ---------- */
.ky-svc{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.ky-svc a{display:flex;flex-direction:column;padding:24px;border-radius:24px;background:#fff;color:var(--ink);box-shadow:inset 0 0 0 1px var(--line);overflow:hidden;transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.ky-svc a::before{content:"";position:absolute;left:0;right:0;top:0;height:5px;background:var(--grad);transform:scaleX(0);transform-origin:left;transition:transform .45s cubic-bezier(.2,.7,.2,1)}
.ky-svc a:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 44px 64px -44px rgb(25 25 70 / .95)}
.ky-svc a:hover::before{transform:none}
.ky-svc a>i{width:52px;height:52px;border-radius:16px;display:grid;place-items:center;background:var(--navy);color:#fff;font-size:1.1rem;margin-bottom:18px;transition:background .3s,transform .3s}
.ky-svc a:hover>i{background:var(--red);transform:rotate(-6deg) scale(1.05)}
.ky-svc h3{font-size:1.14rem;font-weight:600;letter-spacing:-.02em;color:var(--navy);line-height:1.25}
.ky-svc p{color:var(--mute);font-size:.93rem;margin:8px 0 18px}
.ky-svc em{margin-top:auto;font-style:normal;font-weight:600;font-size:.9rem;color:var(--red-deep);display:inline-flex;align-items:center;gap:8px}
.ky-svc em i{font-size:.72rem;transition:transform .25s}
.ky-svc a:hover em i{transform:translateX(5px)}
.ky-svc a.ky-svc-cta{background:var(--grad);box-shadow:none;color:#fff;justify-content:space-between}
.ky-svc a.ky-svc-cta h3,.ky-svc a.ky-svc-cta p,.ky-svc a.ky-svc-cta em{color:#fff}
.ky-svc a.ky-svc-cta::before{display:none}

/* ---------- Dark bands: products, journey ---------- */
.ky-dark{position:relative;overflow:hidden;background:var(--deep);color:#fff}
.ky-dark .ky-aurora i{opacity:.45}
.ky-dark .ky-wrap{position:relative}
.ky-dark h2{color:#fff}
.ky-dark .ky-lead{color:rgb(255 255 255 / .75)}
.ky-prod{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.ky-prod a{display:flex;flex-direction:column;padding:28px;border-radius:26px;color:#fff;background:linear-gradient(135deg,rgb(255 255 255 / .12),rgb(255 255 255 / .03));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .16);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);transition:transform .35s cubic-bezier(.2,.7,.2,1),background .3s,box-shadow .3s}
.ky-prod a:hover{color:#fff;transform:translateY(-6px);background:linear-gradient(135deg,rgb(255 255 255 / .2),rgb(255 255 255 / .07));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .42),0 40px 60px -40px #000}
.ky-prod a>i{width:58px;height:58px;border-radius:18px;display:grid;place-items:center;background:var(--grad);font-size:1.25rem;box-shadow:0 14px 26px -12px rgb(201 91 232 / .9);margin-bottom:22px}
.ky-prod small{font-size:.8rem;font-weight:600;color:var(--red-soft)}
.ky-prod h3{font-size:1.5rem;font-weight:600;letter-spacing:-.03em;color:#fff;margin-top:2px}
.ky-prod p{color:rgb(255 255 255 / .76);font-size:.97rem;margin:10px 0 24px}
.ky-prod em{margin-top:auto;display:flex;align-items:center;justify-content:space-between;padding-top:18px;border-top:1px solid rgb(255 255 255 / .16);font-style:normal;font-weight:600}
.ky-prod em i{width:42px;height:42px;border-radius:50%;display:grid;place-items:center;background:#fff;color:var(--navy);font-size:.85rem;transition:transform .25s,background .25s,color .25s}
.ky-prod a:hover em i{background:var(--red);color:#fff;transform:rotate(-45deg)}

/* ---------- Partners ---------- */
.ky-part{display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr);gap:clamp(24px,4.6vw,64px);align-items:center}
.ky-part ul{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
.ky-part li{height:96px;display:grid;place-items:center;padding:18px;border-radius:20px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .3s,box-shadow .3s}
.ky-part li:hover{transform:translateY(-4px);box-shadow:inset 0 0 0 1px #c9cde0,0 30px 44px -34px rgb(25 25 70 / .9)}
.ky-part img{max-width:100%;max-height:54px;width:auto;height:auto;object-fit:contain}
.ky-part li.ky-part-txt{font-weight:600;color:var(--navy);font-size:1.02rem;text-align:center;line-height:1.3}

/* ---------- Clients ---------- */
.ky-logos{overflow:hidden;margin-top:6px;mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);-webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
.ky-logos ul{display:flex;gap:16px;width:max-content;padding:6px 0;animation:ky-slide 50s linear infinite}
.ky-logos:hover ul{animation-play-state:paused}
.ky-logos li{flex:none;width:190px;height:92px;display:grid;place-items:center;background:#fff;border-radius:20px;padding:18px 22px;box-shadow:inset 0 0 0 1px var(--line)}
.ky-logos img{max-width:100%;max-height:56px;width:auto;height:auto;object-fit:contain}
@keyframes ky-slide{to{transform:translateX(calc(-50% - 8px))}}
.ky-inds{display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin-top:26px}
.ky-inds li{display:flex;align-items:center;gap:10px;padding:10px 20px;border-radius:99px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);font-weight:600;color:var(--navy);font-size:.95rem}
.ky-inds i{color:var(--red);font-size:.85rem}
.ky-center{text-align:center}
.ky-center .ky-lead{margin-left:auto;margin-right:auto}
.ky-more{margin-top:26px}

/* ---------- Offices ---------- */
.ky-off{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.ky-off li{position:relative;padding:28px;border-radius:26px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);overflow:hidden;transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.ky-off li::before{content:"";position:absolute;left:0;right:0;top:0;height:5px;background:linear-gradient(90deg,var(--navy),#2f5fd0)}
.ky-off li:last-child::before{background:linear-gradient(90deg,var(--red),#ff6a5f)}
.ky-off li:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 44px 64px -44px rgb(25 25 70 / .95)}
.ky-off-top{display:flex;align-items:center;justify-content:space-between;gap:12px}
.ky-ico{width:76px;height:76px;border-radius:50%;display:grid;place-items:center;color:var(--navy);background:linear-gradient(160deg,#fff,#eef0fa);box-shadow:0 12px 22px -12px rgb(25 25 70 / .5),inset 0 0 0 1px var(--line)}
.ky-ico svg{width:50px;height:50px;display:block}
.ky-off time{font-size:.86rem;font-weight:600;padding:6px 14px;border-radius:99px;background:var(--soft);color:var(--navy);font-variant-numeric:tabular-nums}
.ky-off small{display:block;font-size:.82rem;font-weight:600;color:var(--red-deep);margin-top:20px}
.ky-off h3{font-size:1.5rem;font-weight:600;letter-spacing:-.03em;color:var(--navy)}
.ky-off p{color:var(--mute);font-size:.96rem;margin-top:8px}

/* ---------- Vision and mission ---------- */
.ky-vm{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.ky-vm article{position:relative;padding:clamp(26px,3vw,40px);border-radius:28px;overflow:hidden}
.ky-vm article:first-child{background:linear-gradient(155deg,#191946,#0b0b26 75%);color:#fff}
.ky-vm article:last-child{background:var(--grad);color:#fff}
.ky-vm i{font-size:1.3rem;width:56px;height:56px;border-radius:18px;display:grid;place-items:center;background:rgb(255 255 255 / .14);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .22);margin-bottom:22px}
.ky-vm small{font-size:.86rem;font-weight:600;opacity:.8}
.ky-vm p{font-size:clamp(1.25rem,2vw,1.6rem);font-weight:500;line-height:1.35;letter-spacing:-.02em;margin-top:6px}

/* ---------- Journey ---------- */
.ky-timenav{display:flex;gap:10px}
.ky-timenav[hidden]{display:none}
.ky-timenav button{width:50px;height:50px;border-radius:50%;border:0;background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .28);color:#fff;font-size:.95rem;cursor:pointer;transition:background .2s,opacity .2s}
.ky-timenav button:hover:not(:disabled){background:var(--red);box-shadow:none}
.ky-timenav button:disabled{opacity:.35;cursor:default}
.ky-time{display:flex;gap:20px;overflow-x:auto;scroll-snap-type:x mandatory;padding:8px 2px 14px;scrollbar-width:thin;scrollbar-color:rgb(255 255 255 / .3) transparent;-webkit-overflow-scrolling:touch}
.ky-time::-webkit-scrollbar{height:6px}
.ky-time::-webkit-scrollbar-thumb{background:rgb(255 255 255 / .3);border-radius:6px}
.ky-time li{position:relative;flex:0 0 280px;scroll-snap-align:start;padding-top:40px;display:flex}
.ky-time li::after{content:"";position:absolute;top:14px;left:0;right:-20px;height:2px;background:linear-gradient(90deg,#ff5a5f,#7c6cff);opacity:.55}
.ky-time li:last-child::after{right:0;background:linear-gradient(90deg,#7c6cff,transparent)}
.ky-time li::before{content:"";position:absolute;z-index:1;top:6px;left:24px;width:18px;height:18px;border-radius:50%;background:#fff;box-shadow:0 0 0 5px rgb(237 28 36 / .7)}
.ky-time div{flex:1;padding:22px;border-radius:22px;background:linear-gradient(135deg,rgb(255 255 255 / .1),rgb(255 255 255 / .03));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .15);transition:transform .3s,box-shadow .3s}
.ky-time li:hover div{transform:translateY(-5px);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .45)}
.ky-time b{display:block;font-size:2.2rem;font-weight:600;line-height:1;letter-spacing:-.04em;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.ky-time h3{font-size:1.1rem;font-weight:600;color:#fff;margin-top:12px}
.ky-time p{font-size:.93rem;color:rgb(255 255 255 / .76);margin-top:6px}

/* ---------- Why ---------- */
.ky-why{display:grid;grid-template-columns:repeat(5,1fr);gap:14px}
.ky-why li{padding:24px 22px;border-radius:24px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.ky-why li:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 40px 60px -44px rgb(25 25 70 / .9)}
.ky-why i{width:50px;height:50px;border-radius:15px;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:1.05rem;margin-bottom:16px}
.ky-why h3{font-size:1.1rem;font-weight:600;color:var(--navy);letter-spacing:-.015em}
.ky-why p{color:var(--mute);font-size:.92rem;margin-top:6px}

/* ---------- FAQ ---------- */
.ky-faq-grid{display:grid;grid-template-columns:minmax(0,380px) minmax(0,1fr);gap:clamp(24px,4.6vw,64px);align-items:start}
.ky-faq{display:grid;gap:10px}
.ky-faq details{border-radius:20px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:box-shadow .25s}
.ky-faq details[open]{box-shadow:inset 0 0 0 1.5px var(--navy),0 30px 44px -36px rgb(25 25 70 / .9)}
.ky-faq summary{list-style:none;display:flex;align-items:center;justify-content:space-between;gap:16px;padding:18px 22px;cursor:pointer;font-weight:600;color:var(--navy);font-size:1.04rem;border-radius:20px}
.ky-faq summary::-webkit-details-marker{display:none}
.ky-faq summary i{flex:none;width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--soft);font-size:.78rem;transition:transform .3s,background .3s,color .3s}
.ky-faq details[open] summary i{transform:rotate(45deg);background:var(--red);color:#fff}
.ky-faq p{padding:0 22px 20px;color:var(--mute);font-size:.98rem;max-width:70ch}

/* ---------- CTA ---------- */
.ky-cta{position:relative;overflow:hidden;border-radius:36px;padding:clamp(34px,5vw,68px);text-align:center;color:#fff;background:var(--deep)}
.ky-cta>*{position:relative}
.ky-cta .ky-aurora{position:absolute}
.ky-cta h2{color:#fff;font-size:clamp(2rem,4vw,3.3rem)}
.ky-cta p{color:rgb(255 255 255 / .8);font-size:1.08rem;max-width:52ch;margin:14px auto 0}
.ky-cta div.ky-hero-cta{justify-content:center}

@media (max-width:1040px){
  .ky-hero-grid,.ky-two,.ky-part,.ky-faq-grid{grid-template-columns:1fr}
  .ky-t1{grid-column:span 12;grid-row:span 1}
  .ky-svc{grid-template-columns:repeat(2,1fr)}
  .ky-prod,.ky-off{grid-template-columns:1fr}
  .ky-why{grid-template-columns:repeat(2,1fr)}
  .ky-stats li{animation:none}
}
@media (max-width:720px){
  .ky-wrap{padding:0 16px}
  .ky-hero{padding-top:104px}
  .ky-aurora i{filter:blur(70px)}
  .ky-aurora i:nth-child(1){width:300px;height:300px;right:-110px;top:-110px;opacity:.6}
  .ky-aurora i:nth-child(2){width:320px;height:320px}
  .ky-aurora i:nth-child(3){display:none}
  .ky-hero-cta .ky-btn{flex:1 1 100%}
  .ky-marquee>span{display:none}
  .ky-stats li{padding:18px}
  .ky-svc,.ky-vm,.ky-why{grid-template-columns:1fr}
  .ky-part ul{grid-template-columns:repeat(2,1fr)}
  .ky-time li{flex-basis:84%}
  .ky-cta{border-radius:26px}
  .ky-head{align-items:start}
}
@media (prefers-reduced-motion:reduce){
  .ky *,.ky *::before,.ky *::after{animation:none!important;transition:none!important}
  .ky-logos ul{flex-wrap:wrap;justify-content:center;width:auto}.ky-logos li[aria-hidden]{display:none}.ky-logos{mask-image:none;-webkit-mask-image:none}
}

/* ================= Home-specific ================= */
/* intro band sits under the hero banner, so it needs no room for the fixed menu */


.ky-sec--tight{padding:clamp(34px,3.6vw,52px) 0}
.ky-trust{text-align:center;font-weight:600;color:var(--navy);font-size:1.05rem}

/* goal finder */
.ky-goal{display:grid;grid-template-columns:minmax(0,400px) minmax(0,1fr);gap:18px;align-items:stretch}
.ky-goals{display:grid;gap:10px;align-content:start}
.ky-goals button{font:inherit;text-align:left;display:grid;grid-template-columns:46px minmax(0,1fr) 20px;gap:14px;align-items:center;padding:14px 18px 14px 14px;border-radius:20px;border:0;background:#fff;color:var(--ink);box-shadow:inset 0 0 0 1px var(--line);cursor:pointer;transition:transform .3s cubic-bezier(.2,.7,.2,1),box-shadow .3s,background .3s}
.ky-goals button>i:first-child{width:46px;height:46px;border-radius:14px;display:grid;place-items:center;background:var(--soft);color:var(--navy);font-size:1rem;transition:background .3s,color .3s}
.ky-goals button b{font-weight:600;font-size:1.02rem;color:var(--navy);line-height:1.3}
.ky-goals button>i:last-child{font-size:.8rem;color:#b3b8cc;transition:transform .3s,color .3s}
.ky-goals button:hover{transform:translateX(4px);box-shadow:inset 0 0 0 1px var(--navy)}
.ky-goals button[aria-selected="true"]{background:var(--navy);box-shadow:0 26px 40px -26px rgb(25 25 70 / .95);transform:translateX(8px)}
.ky-goals button[aria-selected="true"] b{color:#fff}
.ky-goals button[aria-selected="true"]>i:first-child{background:var(--grad);color:#fff}
.ky-goals button[aria-selected="true"]>i:last-child{color:#fff;transform:translateX(3px)}
.ky-answer{position:relative;overflow:hidden;border-radius:28px;padding:clamp(26px,3.4vw,46px);background:var(--deep);color:#fff;display:flex;flex-direction:column;justify-content:center;min-height:100%}
.ky-answer[hidden]{display:none}
.ky-answer>*{position:relative}
.ky-answer .ky-aurora{position:absolute}
.ky-answer .ky-aurora i{opacity:.55}
.ky-js .ky-answer:not([hidden])>*:not(.ky-aurora){animation:ky-pane .5s cubic-bezier(.2,.7,.2,1) both}
@keyframes ky-pane{from{opacity:0;transform:translateY(14px)}}
.ky-answer small{font-size:.86rem;font-weight:600;color:var(--red-soft)}
.ky-answer h3{font-size:clamp(1.6rem,2.7vw,2.3rem);font-weight:600;letter-spacing:-.035em;line-height:1.12;color:#fff;margin-top:6px;max-width:20ch}
.ky-answer p{color:rgb(255 255 255 / .8);font-size:1.04rem;max-width:54ch;margin-top:12px}
.ky-answer ul{display:grid;gap:9px;margin-top:20px}
.ky-answer li{display:grid;grid-template-columns:26px minmax(0,1fr);gap:12px;align-items:center;font-size:.98rem}
.ky-answer li i{width:26px;height:26px;border-radius:50%;display:grid;place-items:center;background:var(--grad);font-size:.66rem}
.ky-answer .ky-hero-cta{margin-top:26px}

/* services bento (dark) */
.ky-bento{display:grid;grid-template-columns:repeat(4,1fr);grid-auto-rows:minmax(190px,auto);gap:16px}
.ky-bento>*{position:relative;isolation:isolate;display:flex;flex-direction:column;padding:24px;border-radius:24px;color:#fff;overflow:hidden;background:linear-gradient(135deg,rgb(255 255 255 / .1),rgb(255 255 255 / .03));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .14);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s,background .3s}
.ky-bento>*::after{content:"";position:absolute;inset:0;z-index:-1;opacity:0;transition:opacity .3s;background:radial-gradient(340px circle at var(--mx,50%) var(--my,50%),rgb(255 90 95 / .28),transparent 65%)}
.ky-bento>*:hover{color:#fff;transform:translateY(-6px);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .42),0 40px 60px -40px #000}
.ky-bento>*:hover::after{opacity:1}
.ky-bento>*>i{width:50px;height:50px;border-radius:15px;display:grid;place-items:center;background:rgb(255 255 255 / .1);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .18);font-size:1.05rem;margin-bottom:16px;transition:background .3s,transform .3s}
.ky-bento>*:hover>i{background:var(--red);transform:rotate(-6deg) scale(1.05)}
.ky-bento h3{font-size:1.14rem;font-weight:600;letter-spacing:-.02em;color:#fff;line-height:1.25}
.ky-bento p{color:rgb(255 255 255 / .72);font-size:.92rem;margin:8px 0 16px}
.ky-bento em{margin-top:auto;font-style:normal;font-weight:600;font-size:.9rem;color:var(--red-soft);display:inline-flex;align-items:center;gap:8px}
.ky-bento em i{font-size:.72rem;transition:transform .25s}
.ky-bento>*:hover em i{transform:translateX(5px)}
.ky-bento>*.ky-feat{grid-column:span 2;grid-row:span 2;padding:clamp(26px,3vw,38px);background:linear-gradient(150deg,rgb(237 28 36 / .34),rgb(124 108 255 / .22) 60%,rgb(255 255 255 / .04))}
.ky-feat small{font-size:.82rem;font-weight:600;color:var(--red-soft)}
.ky-bento .ky-feat h3{font-size:clamp(1.6rem,2.6vw,2.2rem);letter-spacing:-.035em;margin-top:4px;line-height:1.1}
.ky-bento .ky-feat p{font-size:1.02rem;max-width:44ch;color:rgb(255 255 255 / .82)}
.ky-chart{margin-top:auto;padding-top:10px}
.ky-chart svg{display:block;width:100%;height:auto;overflow:visible}
.ky-chart .ln{fill:none;stroke:url(#ky-g);stroke-width:3.2;stroke-linecap:round;stroke-linejoin:round;stroke-dasharray:620;stroke-dashoffset:620}
.ky-chart .ar{fill:url(#ky-a);opacity:0}
.ky-chart .pt{fill:#fff;opacity:0}
.is-in .ky-chart .ln,.ky:not(.ky-js) .ky-chart .ln{animation:ky-draw 2.2s .3s cubic-bezier(.3,.7,.2,1) forwards}
.is-in .ky-chart .ar,.ky:not(.ky-js) .ky-chart .ar{animation:ky-fade 1.2s 1.4s forwards}
.is-in .ky-chart .pt,.ky:not(.ky-js) .ky-chart .pt{animation:ky-fade .5s 2.2s forwards}
@keyframes ky-draw{to{stroke-dashoffset:0}}
@keyframes ky-fade{to{opacity:1}}
.ky-bento>*.ky-ask{background:var(--grad);box-shadow:none;justify-content:space-between}
.ky-bento>*.ky-ask p,.ky-bento>*.ky-ask em{color:#fff}

/* product switcher */
.ky-seg{display:flex;gap:6px;padding:6px;border-radius:99px;background:#fff;box-shadow:inset 0 0 0 1px var(--line)}
.ky-seg button{font:inherit;font-size:.95rem;font-weight:600;padding:10px 24px;border-radius:99px;border:0;background:transparent;color:var(--ink);cursor:pointer;transition:background .2s,color .2s,box-shadow .2s}
.ky-seg button[aria-selected="true"]{background:var(--navy);color:#fff;box-shadow:0 10px 18px -10px rgb(25 25 70 / .9)}
.ky-show{display:grid;grid-template-columns:minmax(0,.85fr) minmax(0,1.15fr);gap:clamp(24px,4.6vw,64px);align-items:center}
.ky-show[hidden]{display:none}
.ky-js .ky-show:not([hidden]){animation:ky-pane .5s cubic-bezier(.2,.7,.2,1)}
.ky-show small{font-size:.86rem;font-weight:600;color:var(--red-deep)}
.ky-show h3{font-size:clamp(1.7rem,2.9vw,2.5rem);font-weight:600;letter-spacing:-.035em;line-height:1.1;color:var(--navy);margin-top:6px}
.ky-show p{color:var(--mute);font-size:1.04rem;margin-top:12px}
.ky-show .ky-ticks{margin-top:18px}
.ky-show .ky-hero-cta{margin-top:26px}
.ky-shot{margin:0;border-radius:22px;overflow:hidden;background:#fff;box-shadow:0 60px 90px -50px rgb(25 25 70 / .8),inset 0 0 0 1px var(--line);transform:perspective(1400px) rotateY(-6deg) rotateX(2deg);transition:transform .6s cubic-bezier(.2,.7,.2,1)}
.ky-shot:hover{transform:none}
.ky-shot div{display:flex;gap:7px;padding:12px 16px;background:#eef0f7}
.ky-shot div span{width:11px;height:11px;border-radius:50%;background:#cfd3e2}
.ky-shot div span:first-child{background:#ff6b6b}
.ky-shot img{display:block;width:100%;height:auto}
.ky-also{margin-top:26px;padding:16px 22px;border-radius:18px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px 24px;color:var(--mute)}
.ky-also b{color:var(--navy);font-weight:600}
.ky-also a{font-weight:600;color:var(--red-deep);white-space:nowrap}

/* case studies */
.ky-cases{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.ky-cases a{position:relative;display:flex;flex-direction:column;justify-content:flex-end;min-height:340px;padding:26px;border-radius:26px;overflow:hidden;color:#fff;background:var(--deep);transition:transform .4s cubic-bezier(.2,.7,.2,1),box-shadow .4s}
.ky-cases a:hover{color:#fff;transform:translateY(-6px);box-shadow:0 50px 70px -46px rgb(25 25 70 / .95)}
.ky-cases img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.55;transition:transform .8s cubic-bezier(.2,.7,.2,1),opacity .4s}
.ky-cases a:hover img{transform:scale(1.08);opacity:.4}
.ky-cases a::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgb(8 8 32 / .1) 0%,rgb(8 8 32 / .92) 78%)}
.ky-cases a>*:not(img){position:relative;z-index:1}
.ky-cases span{align-self:flex-start;font-size:.8rem;font-weight:600;padding:5px 13px;border-radius:99px;background:var(--red);margin-bottom:auto}
.ky-cases h3{font-size:1.3rem;font-weight:600;letter-spacing:-.02em;line-height:1.25;color:#fff}
.ky-cases em{margin-top:14px;font-style:normal;font-weight:600;font-size:.92rem;display:inline-flex;align-items:center;gap:8px;color:var(--red-soft)}
.ky-cases em i{font-size:.72rem;transition:transform .25s}
.ky-cases a:hover em i{transform:translateX(5px)}

/* about row */
.ky-places{display:grid;gap:12px}
.ky-places li{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:4px 16px;align-items:center;padding:18px 22px;border-radius:20px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .3s,box-shadow .3s}
.ky-places li:hover{transform:translateX(6px);box-shadow:inset 0 0 0 1px var(--navy)}
.ky-places b{font-weight:600;color:var(--navy);font-size:1.12rem}
.ky-places span{grid-column:1;color:var(--mute);font-size:.92rem}
.ky-places time{grid-row:1 / span 2;grid-column:2;font-size:.88rem;font-weight:600;padding:6px 14px;border-radius:99px;background:var(--soft);color:var(--navy);font-variant-numeric:tabular-nums}

/* partner logos, large and moving */
.ky-plogos{overflow:hidden;mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);-webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
.ky-plogos ul{display:flex;gap:18px;width:max-content;padding:6px 0;animation:ky-slide 40s linear infinite reverse}
.ky-plogos:hover ul{animation-play-state:paused}
.ky-plogos li{flex:none;width:230px;height:120px;display:grid;place-items:center;background:#fff;border-radius:22px;padding:22px 28px;box-shadow:inset 0 0 0 1px var(--line)}
.ky-plogos img{max-width:100%;max-height:74px;width:auto;height:auto;object-fit:contain}

@media (max-width:1040px){
  .ky-goal,.ky-show{grid-template-columns:1fr}
  .ky-goals button[aria-selected="true"],.ky-goals button:hover{transform:none}
  .ky-bento{grid-template-columns:repeat(2,1fr)}
  .ky-cases{grid-template-columns:1fr}
  .ky-cases a{min-height:260px}
  .ky-shot{transform:none}
}
@media (max-width:720px){
  .ky-bento{grid-template-columns:1fr;grid-auto-rows:auto}
  .ky-bento>*.ky-feat{grid-column:auto;grid-row:auto}
  .ky-goals{grid-auto-flow:column;grid-auto-columns:minmax(230px,78%);overflow-x:auto;scroll-snap-type:x mandatory;padding-bottom:6px;scrollbar-width:none}
  .ky-goals::-webkit-scrollbar{display:none}
  .ky-goals button{scroll-snap-align:start}
  .ky-seg{width:100%}
  .ky-seg button{flex:1;padding:10px 8px}
  .ky-plogos li{width:170px;height:96px;padding:16px 20px}
  .ky-plogos img{max-height:58px}
}
@media (prefers-reduced-motion:reduce){
  .ky-plogos ul{flex-wrap:wrap;justify-content:center;width:auto}.ky-plogos li[aria-hidden]{display:none}.ky-plogos{mask-image:none;-webkit-mask-image:none}
  .ky-chart .ln{stroke-dashoffset:0}.ky-chart .ar,.ky-chart .pt{opacity:1}
}
/* floating role cards */
.ky-stack{position:relative;display:grid;gap:14px;perspective:1200px}
.ky-stack-in{display:grid;gap:14px;transform:rotateX(var(--rx,0deg)) rotateY(var(--ry,-8deg));transform-style:preserve-3d;transition:transform .35s cubic-bezier(.2,.7,.2,1)}
.ky-role{position:relative;display:grid;grid-template-columns:54px minmax(0,1fr) 40px;gap:16px;align-items:center;padding:18px 20px;border-radius:22px;color:#fff;background:linear-gradient(135deg,rgb(255 255 255 / .14),rgb(255 255 255 / .04));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .18),0 30px 60px -30px #000;backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);margin-left:calc(var(--i,0) * 26px);margin-right:calc((2 - var(--i,0)) * 26px);animation:ky-float 7s ease-in-out infinite;animation-delay:calc(var(--i,0) * -2.2s);transition:background .25s,box-shadow .25s}
@keyframes ky-float{0%,100%{transform:translate3d(0,0,0)}50%{transform:translate3d(0,-9px,24px)}}
.ky-role:hover{color:#fff;background:linear-gradient(135deg,rgb(255 255 255 / .26),rgb(255 255 255 / .1));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .5),0 30px 60px -24px #000}
.ky-role>i:first-child{width:54px;height:54px;border-radius:16px;display:grid;place-items:center;background:var(--grad);font-size:1.15rem;box-shadow:0 12px 24px -10px rgb(201 91 232 / .9)}
.ky-role small{display:block;font-size:.78rem;font-weight:600;color:var(--red-soft)}
.ky-role b{display:block;font-weight:600;font-size:1.12rem;line-height:1.25;letter-spacing:-.015em}
.ky-role span{display:block;font-size:.88rem;color:rgb(255 255 255 / .7);margin-top:2px}
.ky-role>i:last-child{width:40px;height:40px;border-radius:50%;display:grid;place-items:center;background:#fff;color:var(--navy);font-size:.85rem;transition:transform .25s,background .25s,color .25s}
.ky-role:hover>i:last-child{background:var(--red);color:#fff;transform:rotate(-45deg)}
/* ---------- Hiring timeline ---------- */
.ky-line{position:relative;display:grid;grid-template-columns:repeat(6,1fr);gap:20px}
.ky-line::before,.ky-line::after{content:"";position:absolute;left:28px;right:28px;top:27px;height:3px;border-radius:3px;background:#dfe2ee}
.ky-line::after{background:var(--grad);transform:scaleX(var(--p,0));transform-origin:left;transition:transform .2s linear}
.ky-line li{position:relative;z-index:1}
.ky-line li>i{width:56px;height:56px;border-radius:50%;display:grid;place-items:center;background:#fff;color:var(--navy);font-size:1.1rem;box-shadow:inset 0 0 0 2px #dfe2ee,0 0 0 8px var(--soft);transition:background .4s,color .4s,box-shadow .4s,transform .4s}
.ky-line li.is-done>i{background:var(--navy);color:#fff;box-shadow:inset 0 0 0 2px var(--navy),0 0 0 8px var(--soft);transform:scale(1.06)}
.ky-line small{display:block;font-size:.82rem;font-weight:600;color:var(--red-deep);margin-top:18px}
.ky-line b{display:block;font-weight:600;color:var(--navy);font-size:1.15rem;letter-spacing:-.015em}
.ky-line span{display:block;color:var(--mute);font-size:.94rem;margin-top:4px;max-width:28ch}


.ky-role{grid-template-columns:54px minmax(0,1fr) 40px}
.ky-role span{color:rgb(255 255 255 / .74)}
.ky-line span{max-width:24ch}
.ky-line b{font-size:1.06rem}
/* module explorer */
.ky-mod{display:grid;grid-template-columns:minmax(0,330px) minmax(0,1fr);gap:18px;align-items:start}
.ky-panel{border-radius:28px;background:#fff;box-shadow:inset 0 0 0 1px var(--line),0 50px 80px -60px rgb(25 25 70 / .9);overflow:hidden;scroll-margin-top:100px}
.ky-panel[hidden]{display:none}
.ky-js .ky-panel:not([hidden]){animation:ky-pane .5s cubic-bezier(.2,.7,.2,1)}
.ky-panel-top{display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,.9fr);gap:clamp(20px,3vw,40px);align-items:center;padding:clamp(24px,3vw,40px)}
.ky-panel small{font-size:.84rem;font-weight:600;color:var(--red-deep)}
.ky-panel h3{font-size:clamp(1.6rem,2.6vw,2.2rem);font-weight:600;letter-spacing:-.035em;line-height:1.12;color:var(--navy);margin-top:4px}
.ky-panel p{color:var(--mute);font-size:1.02rem;margin-top:12px}
.ky-panel figure{margin:0;border-radius:20px;overflow:hidden;background:var(--soft);aspect-ratio:4/3;display:grid;place-items:center}
.ky-panel figure img{width:100%;height:100%;object-fit:contain;display:block;padding:10px}
.ky-feats{display:grid;grid-template-columns:repeat(4,1fr);gap:1px;background:var(--line);border-top:1px solid var(--line)}
.ky-feats li{display:flex;align-items:center;gap:10px;padding:16px 18px;background:#fff;font-size:.93rem;font-weight:500;color:var(--navy);transition:background .2s}
.ky-feats li:hover{background:var(--soft)}
.ky-feats i{flex:none;width:24px;height:24px;border-radius:50%;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:.62rem}
.ky:not(.ky-js) .ky-panel+.ky-panel{margin-top:18px}
/* benefits */
.ky-why{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.ky-why li{padding:26px 24px;border-radius:24px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.ky-why li:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 40px 60px -44px rgb(25 25 70 / .9)}
.ky-why i{width:52px;height:52px;border-radius:16px;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:1.1rem;margin-bottom:18px}
.ky-why h3{font-size:1.14rem;font-weight:600;color:var(--navy);letter-spacing:-.015em}
.ky-why p{color:var(--mute);font-size:.94rem;margin-top:6px}
@media (max-width:1040px){
  .ky-mod{grid-template-columns:1fr}
  .ky-panel-top{grid-template-columns:1fr}
  .ky-feats{grid-template-columns:repeat(2,1fr)}
  .ky-why{grid-template-columns:repeat(2,1fr)}
  .ky-stack-in{transform:none!important}
  .ky-role{margin-left:0;margin-right:0}
  .ky-line{grid-template-columns:1fr;gap:22px}
  .ky-line::before,.ky-line::after{left:27px;right:auto;top:28px;bottom:28px;width:3px;height:auto}
  .ky-line::after{transform:scaleY(var(--p,0));transform-origin:top}
  .ky-line li{display:grid;grid-template-columns:56px minmax(0,1fr);gap:0 20px;align-items:start}
  .ky-line li>i{grid-row:1 / span 3}
  .ky-line small{margin-top:2px}
  .ky-line span{max-width:none}
}
@media (max-width:720px){
  .ky-why{grid-template-columns:1fr}
  .ky-feats{grid-template-columns:1fr}
  .ky-role{padding:14px;grid-template-columns:46px minmax(0,1fr) 36px;gap:12px;border-radius:18px;animation:none}
  .ky-role>i:first-child{width:46px;height:46px;border-radius:14px}
  .ky-role b{font-size:1rem}
  .ky-role>i:last-child{width:36px;height:36px}
}

.ky-hero h1 span{display:block}
.ky-bento--3{grid-template-columns:repeat(3,1fr);grid-auto-rows:auto}
/* hero diagram: sources -> cloud platform -> outcomes */
.ky-flow{display:grid;grid-template-columns:minmax(0,1fr) 44px minmax(0,1.15fr) 44px minmax(0,1fr);align-items:center;padding:22px;border-radius:28px;background:linear-gradient(135deg,rgb(255 255 255 / .1),rgb(255 255 255 / .03));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .16),0 40px 70px -40px #000;backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px)}
.ky-flow ul{display:grid;gap:10px}
.ky-flow li{display:flex;align-items:center;gap:10px;padding:11px 12px;border-radius:14px;background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .14);font-size:.86rem;font-weight:500;line-height:1.25}
.ky-flow li i{flex:none;width:30px;height:30px;border-radius:9px;display:grid;place-items:center;background:rgb(255 255 255 / .12);font-size:.8rem;color:var(--red-soft)}
.ky-flow small{display:block;font-size:.76rem;font-weight:600;color:rgb(255 255 255 / .6);margin-bottom:10px}
.ky-wire{position:relative;height:100%;min-height:150px}
.ky-wire::before{content:"";position:absolute;left:0;right:0;top:50%;height:2px;background:linear-gradient(90deg,#ff5a5f,#7c6cff);opacity:.5}
.ky-wire i{position:absolute;top:50%;left:0;width:9px;height:9px;margin-top:-4px;border-radius:50%;background:#fff;box-shadow:0 0 12px 3px rgb(255 138 142 / .9);animation:ky-wire 2.2s linear infinite}
.ky-wire i:nth-child(2){animation-delay:-1.1s}
@keyframes ky-wire{from{left:-4px;opacity:0}15%{opacity:1}85%{opacity:1}to{left:calc(100% - 5px);opacity:0}}
.ky-hub{position:relative;text-align:center;padding:26px 16px;border-radius:22px;background:var(--grad);box-shadow:0 24px 50px -20px rgb(201 91 232 / .9)}
.ky-hub::before,.ky-hub::after{content:"";position:absolute;inset:-8px;border-radius:28px;border:1px solid rgb(255 255 255 / .35);animation:ky-ring 2.8s ease-out infinite}
.ky-hub::after{animation-delay:-1.4s}
@keyframes ky-ring{from{transform:scale(.96);opacity:.9}to{transform:scale(1.12);opacity:0}}
.ky-hub>i{font-size:2rem}
.ky-hub b{display:block;font-weight:600;font-size:1.02rem;line-height:1.25;margin-top:10px}
.ky-hub div{display:flex;flex-wrap:wrap;justify-content:center;gap:6px;margin-top:12px}
.ky-hub span{font-size:.74rem;font-weight:600;padding:4px 10px;border-radius:99px;background:rgb(255 255 255 / .22)}
/* results */
.ky-wins{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.ky-wins li{padding:30px 28px;border-radius:26px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.ky-wins li:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 44px 64px -44px rgb(25 25 70 / .95)}
.ky-wins small{font-size:.84rem;font-weight:600;color:var(--red-deep)}
.ky-wins b{display:block;font-size:clamp(2.6rem,4.4vw,3.8rem);font-weight:600;line-height:1;letter-spacing:-.045em;margin:10px 0 12px;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.ky-wins b.ky-word{font-size:clamp(1.9rem,3vw,2.6rem);line-height:1.1}
.ky-wins p{color:var(--mute);font-size:1rem}
@media (max-width:1040px){.ky-bento--3{grid-template-columns:repeat(2,1fr)}.ky-wins{grid-template-columns:1fr}}
@media (max-width:720px){
  .ky-bento--3{grid-template-columns:1fr}
  .ky-flow{grid-template-columns:1fr;gap:0;padding:16px}
  .ky-wire{min-height:34px;height:34px}
  .ky-wire::before{left:50%;right:auto;top:0;bottom:0;width:2px;height:auto;background:linear-gradient(#ff5a5f,#7c6cff)}
  .ky-wire i{left:50%;margin-left:-4px;margin-top:0;animation-name:ky-wire-v}
  .ky-flow ul{grid-template-columns:1fr}
  .ky-hub{margin:0 8px}
}
@keyframes ky-wire-v{from{top:-4px;opacity:0}15%{opacity:1}85%{opacity:1}to{top:calc(100% - 5px);opacity:0}}

/* ================= CRM page ================= */
.ky-hero-grid{grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr)}
.ky-hero .ky-shot{box-shadow:0 60px 100px -40px #000,0 0 0 1px rgb(255 255 255 / .2)}
.ky-shot figcaption{font-size:.76rem;color:var(--mute);padding:8px 14px;background:#fff;border-top:1px solid var(--line)}
.ky-builtby{margin-top:22px;font-size:.9rem;color:rgb(255 255 255 / .66)}
.ky-pain{display:grid;grid-template-columns:repeat(5,1fr);gap:14px}
.ky-pain li{padding:24px 22px;border-radius:24px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.ky-pain li:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 40px 60px -44px rgb(25 25 70 / .9)}
.ky-pain i{width:48px;height:48px;border-radius:14px;display:grid;place-items:center;background:#fdecee;color:var(--red);font-size:1rem;margin-bottom:16px}
.ky-pain h3{font-size:1.06rem;font-weight:600;color:var(--navy);letter-spacing:-.015em;line-height:1.25}
.ky-pain p{color:var(--mute);font-size:.92rem;margin-top:6px}
.ky-answerline{margin-top:20px;padding:18px 24px;border-radius:20px;background:var(--navy);color:#fff;font-weight:600;font-size:1.05rem;display:flex;align-items:center;gap:14px}
.ky-answerline i{flex:none;width:36px;height:36px;border-radius:50%;display:grid;place-items:center;background:var(--grad);font-size:.8rem}
.ky-seg{flex-wrap:wrap;border-radius:26px}
.ky-seg button{padding:10px 18px;font-size:.92rem}
.ky-show{grid-template-columns:minmax(0,.75fr) minmax(0,1.25fr);margin-top:6px}
.ky-show .ky-shot{transform:none}
.ky-bento--4{grid-auto-rows:auto}
.ky-bento--4>*:hover>i{background:var(--grad)}
.ky-line--5{grid-template-columns:repeat(5,1fr)}
.ky-line--5 span{max-width:26ch}
.ky-across{margin-top:26px;display:flex;flex-wrap:wrap;align-items:center;gap:10px 12px;color:var(--mute);font-size:.95rem}
.ky-across b{color:var(--navy);font-weight:600;margin-right:4px}
.ky-across span{display:inline-flex;align-items:center;gap:8px;padding:8px 16px;border-radius:99px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);font-weight:500;color:var(--navy)}
.ky-across i{color:var(--red);font-size:.8rem}
.ky-gain{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.ky-gain li{padding:26px 24px;border-radius:24px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.ky-gain>li:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 40px 60px -44px rgb(25 25 70 / .9)}
.ky-gain>li>i{width:52px;height:52px;border-radius:16px;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:1.1rem;margin-bottom:18px}
.ky-gain h3{font-size:1.16rem;font-weight:600;color:var(--navy);letter-spacing:-.015em}
.ky-gain p{color:var(--mute);font-size:.94rem;margin-top:6px}
.ky-gain ul{display:grid;gap:8px;margin-top:16px;padding-top:16px;border-top:1px solid var(--line)}
.ky-gain ul li{padding:0;border-radius:0;background:none;box-shadow:none;display:grid;grid-template-columns:18px minmax(0,1fr);gap:10px;font-size:.9rem;color:var(--ink)}
.ky-gain ul i{color:var(--ok);font-size:.78rem;margin-top:5px}
.ky-demo{display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,.9fr);gap:clamp(24px,4.6vw,64px);align-items:center}
.ky-demo h2{color:#fff}
.ky-demo>div>p{color:rgb(255 255 255 / .8);font-size:1.04rem;margin-top:12px;max-width:54ch}
.ky-demo .ky-ticks{color:#fff}
.ky-mail{margin-top:16px;font-size:.92rem;color:rgb(255 255 255 / .7)}
.ky-mail a{color:#fff;font-weight:600;text-decoration:underline}
.ky-bro{border-radius:26px;overflow:hidden;background:#fff;color:var(--ink);box-shadow:0 60px 100px -50px #000}
.ky-bro img{display:block;width:100%;height:auto}
.ky-bro div{padding:24px 26px 26px}
.ky-bro h3{font-size:1.25rem;font-weight:600;color:var(--navy);letter-spacing:-.02em}
.ky-bro p{color:var(--mute);font-size:.95rem;margin-top:6px}
.ky-bro small{display:block;font-size:.82rem;color:var(--mute);margin:12px 0 16px}
.ky-legal{margin-top:22px;font-size:.78rem;color:var(--mute);text-align:center;max-width:100ch;margin-left:auto;margin-right:auto}
@media (max-width:1040px){
  .ky-hero-grid,.ky-show,.ky-demo{grid-template-columns:1fr}
  .ky-hero .ky-shot{transform:none}
  .ky-pain{grid-template-columns:repeat(2,1fr)}
  .ky-gain{grid-template-columns:repeat(2,1fr)}
  .ky-line--5{grid-template-columns:1fr}
}
@media (max-width:720px){
  .ky-pain,.ky-gain{grid-template-columns:1fr}
  .ky-seg{flex-wrap:nowrap;overflow-x:auto;border-radius:99px;scrollbar-width:none;width:100%}
  .ky-seg::-webkit-scrollbar{display:none}
  .ky-seg button{flex:none;white-space:nowrap}
}

/* ================= ATS page ================= */
.ky-line--4{grid-template-columns:repeat(4,1fr)}
.ky-line--4 span{max-width:30ch}
.ky-gain--3{grid-template-columns:repeat(3,1fr)}
.ky-due{margin-top:26px;padding:18px 24px;border-radius:20px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);color:var(--mute);font-size:.95rem;display:grid;grid-template-columns:36px minmax(0,1fr);gap:14px;align-items:start}
.ky-due i{width:36px;height:36px;border-radius:50%;display:grid;place-items:center;background:var(--navy);color:#fff;font-size:.8rem}
.ky-due b{color:var(--navy);font-weight:600}
.ky-bento--4 small{font-size:.78rem;font-weight:600;color:var(--red-soft);margin-bottom:2px}
@media (max-width:1040px){.ky-line--4{grid-template-columns:1fr}.ky-gain--3{grid-template-columns:repeat(2,1fr)}}
@media (max-width:720px){.ky-gain--3{grid-template-columns:1fr}}
</style>
@endverbatim

<main class="ky" id="ky-root">

  {{-- ================= HERO ================= --}}
  <section class="ky-hero">
    <div class="ky-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="ky-wrap ky-hero-grid">
      <div>
        <span class="ky-pill"><span class="ky-dot"></span> KAN ATS: Global HR platform</span>
        <h1>Unify talent. <span>Power possibilities.</span></h1>
        <p class="ky-hero-lead">An enterprise applicant tracking system to streamline recruitment, coordinate teams, track hiring progress and accelerate workforce success, in one connected hiring workspace.</p>
        <div class="ky-hero-cta">
          <a class="ky-btn" href="#ky-demo">Request a demo <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <a class="ky-btn ky-btn--glass" href="{{ $brochure }}" download><i class="fa-solid fa-download" aria-hidden="true"></i> Download brochure</a>
        </div>
        <p class="ky-builtby">Built and supported by KAN Infocom, with teams in India, the UAE and the United States.</p>
      </div>
      <figure class="ky-shot">
        <div aria-hidden="true"><span></span><span></span><span></span></div>
        <img src="{{ asset('images/products/kan-ats-hiring-workspace.webp') }}" alt="KAN ATS hiring workspace showing open jobs, active pipeline, interviews, hires, hiring funnel and open requisitions" width="863" height="547" fetchpriority="high" decoding="async">
        <figcaption>Illustrative screen with demo data</figcaption>
      </figure>
    </div>
    <div class="ky-marquee">
      <span>What it covers</span>
      <div class="ky-track">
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
  <section class="ky-sec ky-sec--soft" id="ky-challenges">
    <div class="ky-wrap">
      <div class="ky-head" data-rv>
        <div>
          <h2>Disconnected hiring. <span class="ky-grad">Missed talent.</span></h2>
          <p class="ky-lead">Fragmented tools and manual follow-ups make it harder to coordinate hiring and measure recruitment outcomes.</p>
        </div>
      </div>
      <ul class="ky-pain">
        @foreach ($pains as $p)
        <li data-rv style="--d:{{ $loop->index }}"><i class="fa-solid {{ $p[0] }}" aria-hidden="true"></i><h3>{{ $p[1] }}</h3><p>{{ $p[2] }}</p></li>
        @endforeach
      </ul>
      <p class="ky-answerline" data-rv><i class="fa-solid fa-check" aria-hidden="true"></i> One connected hiring workspace moves teams from fragmented activity to coordinated execution.</p>
    </div>
  </section>

  {{-- ================= PLATFORM EXPLORER ================= --}}
  <section class="ky-sec" id="ky-platform">
    <div class="ky-wrap">
      <div class="ky-head" data-rv>
        <div>
          <h2>One platform. <span class="ky-grad">Complete recruitment visibility.</span></h2>
          <p class="ky-lead">Select a module to see how KAN ATS brings hiring operations, analytics and collaboration into one workspace.</p>
        </div>
      </div>
      <div class="ky-seg" role="tablist" aria-label="Modules of KAN ATS" data-rv>
        @foreach ($areas as $a)
        <button type="button" role="tab" id="ky-tab-{{ $a[0] }}" aria-controls="ky-area-{{ $a[0] }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $a[1] }}</button>
        @endforeach
      </div>
      <div style="margin-top:26px">
        @foreach ($areas as $a)
        <div class="ky-show" role="tabpanel" id="ky-area-{{ $a[0] }}" aria-labelledby="ky-tab-{{ $a[0] }}" tabindex="0" @if (! $loop->first) hidden @endif>
          <div>
            <small>{{ $a[1] }}</small>
            <h3>{{ $a[2] }}</h3>
            <p>{{ $a[3] }}</p>
            <ul class="ky-ticks">
              @foreach ($a[4] as $point)
              <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>{{ $point }}</span></li>
              @endforeach
            </ul>
          </div>
          <figure class="ky-shot">
            <div aria-hidden="true"><span></span><span></span><span></span></div>
            <img src="{{ asset('images/products/' . $a[5]) }}" alt="{{ $a[6] }}" width="{{ $a[7] }}" height="{{ $a[8] }}" loading="lazy" decoding="async">
          </figure>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ================= PLATFORM OVERVIEW ================= --}}
  <section class="ky-sec ky-dark" id="ky-modules">
    <div class="ky-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="ky-wrap">
      <div class="ky-head" data-rv>
        <div>
          <h2>Manage, measure, collaborate and govern <span class="ky-grad">from one workspace</span></h2>
          <p class="ky-lead">KAN ATS organizes its modules around the four things a recruitment operation has to do well.</p>
        </div>
      </div>
      <div class="ky-bento ky-bento--4">
        @foreach ($modules as $m)
        <article data-rv style="--d:{{ $loop->index % 4 }}">
          <i class="fa-solid {{ $m[0] }}" aria-hidden="true"></i>
          <small>{{ $m[1] }}</small>
          <h3>{{ $m[2] }}</h3>
          <p style="margin-bottom:0">{{ $m[3] }}</p>
        </article>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ================= HOW IT WORKS ================= --}}
  <section class="ky-sec ky-sec--soft" id="ky-how">
    <div class="ky-wrap">
      <div class="ky-head" data-rv>
        <div>
          <h2>From hiring demand to <span class="ky-grad">successful talent delivery</span></h2>
          <p class="ky-lead">A connected recruitment lifecycle spanning internal teams, external partners and operational reporting.</p>
        </div>
      </div>
      <ol class="ky-line ky-line--5">
        @foreach ($steps as $s)
        <li><i class="fa-solid {{ $s[0] }}" aria-hidden="true"></i><small>{{ $s[1] }}</small><b>{{ $s[2] }}</b><span>{{ $s[3] }}</span></li>
        @endforeach
      </ol>
      <p class="ky-across" data-rv><b>Across every stage:</b>
        <span><i class="fa-solid fa-gauge-high" aria-hidden="true"></i> Dashboard visibility</span>
        <span><i class="fa-solid fa-clipboard-list" aria-hidden="true"></i> Audit review</span>
        <span><i class="fa-solid fa-gear" aria-hidden="true"></i> Account administration</span>
        <span><i class="fa-solid fa-life-ring" aria-hidden="true"></i> Support</span>
      </p>
    </div>
  </section>

  {{-- ================= BENEFITS ================= --}}
  <section class="ky-sec" id="ky-benefits">
    <div class="ky-wrap">
      <div class="ky-head" data-rv>
        <div>
          <h2>Bring your recruitment ecosystem <span class="ky-grad">together</span></h2>
          <p class="ky-lead">One platform for enterprise HR teams, staffing firms and recruitment partner networks.</p>
        </div>
      </div>
      <ul class="ky-gain ky-gain--3">
        @foreach ($benefits as $b)
        <li class="ky-spot" data-rv style="--d:{{ $loop->index % 3 }}">
          <i class="fa-solid {{ $b[0] }}" aria-hidden="true"></i>
          <h3>{{ $b[1] }}</h3>
          <p>{{ $b[2] }}</p>
        </li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- ================= ENGAGEMENT ================= --}}
  <section class="ky-sec ky-sec--soft" id="ky-engagement">
    <div class="ky-wrap">
      <div class="ky-head" data-rv>
        <div>
          <h2>A focused path from first conversation <span class="ky-grad">to rollout</span></h2>
          <p class="ky-lead">Explore KAN ATS through a demonstration aligned to your recruitment operating model.</p>
        </div>
      </div>
      <ol class="ky-line ky-line--4">
        @foreach ($engage as $s)
        <li><i class="fa-solid {{ $s[0] }}" aria-hidden="true"></i><small>{{ $s[1] }}</small><b>{{ $s[2] }}</b><span>{{ $s[3] }}</span></li>
        @endforeach
      </ol>
      <p class="ky-due" data-rv><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><span><b>Enterprise due diligence:</b> hosting region, tenant isolation, access controls, integrations, retention, backup, support SLA and subscription pricing are confirmed during evaluation.</span></p>
    </div>
  </section>

  {{-- ================= DEMO AND BROCHURE ================= --}}
  <section class="ky-sec ky-dark" id="ky-demo">
    <div class="ky-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="ky-wrap ky-demo">
      <div data-rv>
        <h2>See KAN ATS <span class="ky-grad">in action</span></h2>
        <p>Request a personalized demo. We walk through the modules relevant to your hiring model, whether you run an enterprise HR team, a staffing firm or a partner network.</p>
        <ul class="ky-ticks">
          <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Jobs, candidate pipeline and reporting on your workflow</span></li>
          <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Recruiter governance, roles and access control</span></li>
          <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>External partners and the talent marketplace</span></li>
        </ul>
        <div class="ky-hero-cta">
          <a class="ky-btn" href="{{ url('/contact') }}">Request a demo <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <a class="ky-btn ky-btn--glass" href="mailto:connect@kaninfos.com?subject=KAN%20ATS%20demo%20request">Email us</a>
        </div>
        <p class="ky-mail">Prefer email? Write to <a href="mailto:connect@kaninfos.com?subject=KAN%20ATS%20demo%20request">connect@kaninfos.com</a>.</p>
      </div>
      <aside class="ky-bro" data-rv style="--d:1">
        <img src="{{ asset('images/products/kan-ats-brochure-cover.webp') }}" alt="Cover of the KAN ATS product brochure" width="959" height="540" loading="lazy" decoding="async">
        <div>
          <h3>KAN ATS product brochure</h3>
          <p>The full overview of modules, screens and benefits, to read offline or share with your team.</p>
          <small>PDF, 15 pages, 3.1 MB</small>
          <a class="ky-btn ky-btn--navy" href="{{ $brochure }}" download><i class="fa-solid fa-download" aria-hidden="true"></i> Download brochure</a>
        </div>
      </aside>
    </div>
  </section>

  {{-- ================= FAQ ================= --}}
  <section class="ky-sec ky-sec--soft" id="ky-faq">
    <div class="ky-wrap ky-faq-grid">
      <div data-rv>
        <h2>Frequently asked <span class="ky-grad">questions</span></h2>
        <p class="ky-lead">Not covered here? <a href="{{ url('/contact') }}" style="color:var(--red-deep);font-weight:600">Ask our team.</a></p>
      </div>
      <div class="ky-faq" data-rv style="--d:1">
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
  <section class="ky-sec">
    <div class="ky-wrap">
      <div class="ky-cta" data-rv>
        <div class="ky-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
        <h2>Let's build your next <span class="ky-grad">recruitment advantage</span></h2>
        <p>See how one connected hiring workspace can move your teams from fragmented activity to coordinated execution.</p>
        <div class="ky-hero-cta">
          <a class="ky-btn" href="{{ url('/contact') }}">Request a demo <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <a class="ky-btn ky-btn--glass" href="{{ url('/crm') }}">See KAN CRM</a>
        </div>
      </div>
      <p class="ky-legal">Screens shown are illustrative and use anonymized demo data. Functionality and configuration are subject to product demonstration, and expected business benefits depend on customer workflows, configuration and adoption.</p>
    </div>
  </section>

</main>

<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>

@verbatim
<script>
(function () {
  var root = document.getElementById('ky-root'); if (!root) return;
  root.classList.add('ky-js');
  var $ = function (s) { return [].slice.call(root.querySelectorAll(s)); };
  var calm = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* video: the YouTube player loads only when clicked */
  $('[data-ky-video]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var f = document.createElement('iframe');
      f.src = 'https://www.youtube-nocookie.com/embed/' + btn.getAttribute('data-ky-video') + '?autoplay=1&rel=0';
      f.title = 'KAN Infocom story video';
      f.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
      f.allowFullscreen = true;
      btn.innerHTML = ''; btn.appendChild(f);
    }, { once: true });
  });

  /* cursor spotlight on cards */
  $('.ky-spot').forEach(function (el) {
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
  $('.ky-bento a').forEach(function (el) {
    el.addEventListener('pointermove', function (e) {
      var r = el.getBoundingClientRect();
      el.style.setProperty('--mx', (e.clientX - r.left) + 'px'); el.style.setProperty('--my', (e.clientY - r.top) + 'px');
    });
  });


  /* hero module cards tilt with the pointer */
  var hero = root.querySelector('.ky-hero'), stack = document.getElementById('ky-stack');
  if (hero && stack && !calm && window.matchMedia('(hover: hover)').matches) {
    hero.addEventListener('pointermove', function (e) {
      var r = hero.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
      stack.style.setProperty('--ry', (-8 + x * 10).toFixed(2) + 'deg'); stack.style.setProperty('--rx', (-y * 8).toFixed(2) + 'deg');
    });
    hero.addEventListener('pointerleave', function () { stack.style.removeProperty('--ry'); stack.style.removeProperty('--rx'); });
  }
  /* links that open a module tab (hero cards) */
  $('[data-ky-open]').forEach(function (a) {
    a.addEventListener('click', function () { var t = document.getElementById(a.getAttribute('data-ky-open')); if (t) t.click(); });
  });
  /* step lines fill as they scroll into view */
  var lines = $('.ky-line');
  function progress() {
    lines.forEach(function (line) {
      var steps = [].slice.call(line.querySelectorAll('li'));
      var r = line.getBoundingClientRect(), vh = window.innerHeight;
      var p = calm ? 1 : Math.max(0, Math.min(1, (vh * .82 - r.top) / (r.height + vh * .3)));
      line.style.setProperty('--p', p.toFixed(3));
      steps.forEach(function (s, i) { s.classList.toggle('is-done', p >= i / (steps.length - 1) - .02); });
    });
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
  var track = document.getElementById('ky-none'), nav = root.querySelector('.ky-timenav');
  if (track && nav) {
    var btns = nav.querySelectorAll('button');
    var sync = function () {
      btns[0].disabled = track.scrollLeft < 8;
      btns[1].disabled = track.scrollLeft + track.clientWidth > track.scrollWidth - 8;
    };
    [].forEach.call(btns, function (b) {
      b.addEventListener('click', function () {
        var card = track.querySelector('li'), step = card ? card.offsetWidth + 20 : 300;
        track.scrollBy({ left: step * parseInt(b.getAttribute('data-ky-time'), 10), behavior: calm ? 'auto' : 'smooth' });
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
      var el = e.target, end = parseInt(el.getAttribute('data-ky-count'), 10), t0 = null;
      function step(t) {
        if (!t0) t0 = t; var p = Math.min((t - t0) / 1500, 1);
        el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step);
      }
      el.textContent = '0'; requestAnimationFrame(step);
    });
  }, { threshold: 0.6 });
  $('[data-ky-count]').forEach(function (el) { counts.observe(el); });
})();
</script>
@endverbatim

@endsection
