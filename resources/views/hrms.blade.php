@extends('layouts.app')

@section('title', 'KAN HRMS | HR, Leave, Attendance and Payroll Software')
@section('meta_description', 'KAN HRMS is HR software for employee records, onboarding, leave, attendance, payroll and statutory compliance, configured to your policies. Book a demo.')

@section('content')

@include('includes.header')

@php
    /* ------------------------------------------------------------------
     | Page content. Edit the lists below to change what the page shows.
     | Module fields: id, icon, tab name, label, heading, text, image, image description, features.
     | ------------------------------------------------------------------ */
    $modules = [
        ['hr', 'fa-id-card', 'Human resource', 'Core HR', 'Know every employee, and place them where they count',
            'KAN HRMS captures the personal, professional, academic, skill and competency details of every employee, so you can put the right person in the right position.',
            'images/human-resource-management-staffing-solutions.png', 'KAN HRMS core HR and employee management',
            ['Position management', 'Employee profile', 'Profile update process', 'Onboarding', 'Offboarding', 'Strategic movement', 'Awards and recognition', 'Disciplinary action']],
        ['leave', 'fa-calendar-check', 'Leave and holiday', 'Leave management', 'Any leave policy, configured rather than coded',
            'A fully parameterised leave system. Configure any leave type and approval workflow, with an escalation matrix, to suit your business, work culture and region. Employees can choose the festival holidays that matter to them.',
            'images/leave-holiday-management-solutions.png', 'KAN HRMS leave and holiday management',
            ['Configurable leave types', 'Leave application workflow', 'Escalation matrix', 'Leave encashment', 'Leave credit', 'Holiday policy', 'Optional holidays by choice', 'Regional and festival holidays']],
        ['time', 'fa-clock', 'Time and attendance', 'Time and attendance', 'Attendance that runs itself',
            'Automate time and attendance, and give managers their team\'s time records at their fingertips.',
            'images/time-attendance-management-solutions.jpg', 'KAN HRMS time and attendance management',
            ['Shift master and shift patterns', 'Work schedules', 'Workflow configuration', 'Attendance recording', 'Irregularity policy configuration', 'Attendance timesheets', 'Attendance calculation', 'Disciplinary action']],
        ['payroll', 'fa-file-invoice-dollar', 'Payroll management', 'Payroll', 'Payroll without manual intervention',
            'Set up finance policies for salary, reimbursement, loans, statutory compliance and full and final settlement. KAN HRMS handles the complete financial life cycle of an employee, reducing risk and speeding up processing.',
            'images/payroll-management-employee-salary-solutions.png', 'KAN HRMS payroll management and employee salary processing',
            ['Payroll configuration', 'Loans and advances', 'Reimbursement', 'Salary arrears', 'Bonus and gratuity', 'Statutory compliance', 'Payroll calculation', 'Full and final settlement (FFS)']],
    ];

    $strip = ['Position management', 'Onboarding', 'Employee profiles', 'Leave encashment', 'Escalation matrix', 'Shift patterns', 'Attendance timesheets', 'Payroll calculation', 'Statutory compliance', 'Bonus and gratuity', 'Full and final settlement'];

    $lifecycle = [
        ['fa-sitemap',             'Plan',    'Define positions and the structure of your teams.'],
        ['fa-user-plus',           'Onboard', 'Bring new joiners in with a set onboarding process.'],
        ['fa-clock',               'Attend',  'Record shifts, schedules and attendance automatically.'],
        ['fa-calendar-check',      'Leave',   'Apply, approve and track leave against your policy.'],
        ['fa-file-invoice-dollar', 'Pay',     'Run payroll with loans, reimbursements and compliance.'],
        ['fa-door-open',           'Exit',    'Close out cleanly with offboarding and final settlement.'],
    ];

    $benefits = [
        ['fa-sliders',        'Configured, not custom-coded', 'Leave, holiday, attendance and payroll policies are set through parameters, so the system fits how you already work.'],
        ['fa-diagram-next',   'Workflows with escalation',    'Approvals follow your hierarchy, with an escalation matrix so requests never sit unanswered.'],
        ['fa-users-viewfinder','Managers see their team',     'Team attendance and time records are available to managers at their fingertips.'],
        ['fa-shield-halved',  'Compliance built in',          'Statutory compliance, bonus, gratuity and final settlement are part of payroll, not a separate task.'],
    ];

    $related = [
        ['fa-users-gear',   'Global HR platform',               'KAN ATS',     'Hire with KAN ATS, then manage every new joiner in KAN HRMS.', '/ats'],
        ['fa-handshake',    'Customer relationship management', 'KAN CRM',     'Track every lead, deal and follow-up in one place.', '/crm'],
        ['fa-user-tie',     'People when you need them',        'IT staffing', 'Contract, contract-to-hire, permanent and offshore technology talent.', '/staffing'],
    ];

    $faqs = [
        ['What is KAN HRMS?', 'KAN HRMS is human resource management software from KAN Infocom. It manages employee records, leave and holidays, time and attendance, and payroll in one system.'],
        ['Which modules does KAN HRMS include?', 'Four modules: Human Resource for employee records and movements, Leave and Holiday, Time and Attendance, and Payroll Management.'],
        ['Can we configure our own leave and holiday policies?', 'Yes. You can configure any leave type and approval workflow with an escalation matrix, including leave encashment and leave credit, and set a holiday policy that lets employees choose their own festival holidays.'],
        ['Does KAN HRMS handle statutory compliance and full and final settlement?', 'Yes. The payroll module covers payroll configuration and calculation, loans and advances, reimbursement, salary arrears, bonus and gratuity, statutory compliance and full and final settlement.'],
        ['How do I see a demo of KAN HRMS?', 'Use the Request a demo button, email connect@kaninfos.com or call +91 96644 44786, and we will walk you through the modules that matter to you.'],
    ];

    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'SoftwareApplication',
                'name' => 'KAN HRMS',
                'applicationCategory' => 'BusinessApplication',
                'operatingSystem' => 'Web',
                'url' => 'https://kaninfos.com/hrms',
                'description' => 'KAN HRMS is HR software for employee records, onboarding, leave, attendance, payroll and statutory compliance, configured to your policies. Book a demo.',
                'featureList' => array_map(function ($m) { return $m[2]; }, $modules),
                'publisher' => ['@type' => 'Organization', 'name' => 'KAN Infocom', 'url' => 'https://kaninfos.com/'],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://kaninfos.com'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'KAN HRMS', 'item' => 'https://kaninfos.com/hrms'],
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
.km{margin:0 calc(var(--bs-gutter-x,1.5rem) * -.5);--navy:#191946;--deep:#080820;--red:#ED1C24;--red-deep:#c5121a;--red-soft:#ff8a8e;--violet:#7c6cff;--sky:#4cc9f0;--ink:#14172b;--mute:#5a6178;--line:#e1e4ee;--soft:#f4f5fa;--ok:#0f7b4f;--grad:linear-gradient(100deg,#ff5a5f 0%,#c95be8 52%,#7c6cff 100%);
  font-family:Poppins,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--ink);font-size:1rem;line-height:1.6;background:#fff;-webkit-font-smoothing:antialiased;overflow-x:clip}
.km *,.km *::before,.km *::after{box-sizing:border-box}
.km-wrap{max-width:1240px;margin:0 auto;padding:0 24px}
:where(.km) :is(h1,h2,h3){font-family:inherit;margin:0}
:where(.km) p{margin:0}
:where(.km) :is(ul,ol){margin:0;padding:0;list-style:none}
:where(.km) fieldset{border:0;margin:0;padding:0;min-width:0}
.km a{text-decoration:none}
.km h2{font-size:clamp(1.9rem,3.4vw,2.9rem);font-weight:600;line-height:1.08;letter-spacing:-.035em;color:var(--navy);text-wrap:balance}
.km-grad{background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.km-lead{color:var(--mute);font-size:1.05rem;max-width:56ch;margin-top:12px}
.km-sec{position:relative;padding:clamp(52px,5.4vw,84px) 0;scroll-margin-top:84px}
.km-sec--soft{background:var(--soft)}
.km-head{display:flex;flex-wrap:wrap;align-items:end;justify-content:space-between;gap:16px 32px;margin-bottom:clamp(24px,2.8vw,36px)}
.km :is(a,button,input,textarea,select):focus-visible{outline:3px solid var(--red-soft);outline-offset:3px}
.km-btn{position:relative;display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:52px;padding:0 26px;border-radius:99px;font:inherit;font-weight:600;font-size:1rem;border:0;background:var(--red);color:#fff;cursor:pointer;white-space:nowrap;overflow:hidden;transition:transform .25s cubic-bezier(.2,.7,.2,1),box-shadow .25s,background .2s,color .2s}
.km-btn::before{content:"";position:absolute;inset:0;background:linear-gradient(110deg,transparent 30%,rgb(255 255 255 / .35) 50%,transparent 70%);transform:translateX(-120%);transition:transform .6s}
.km-btn:hover{color:#fff;transform:translateY(-2px);box-shadow:0 18px 34px -12px rgb(237 28 36 / .75)}
.km-btn:hover::before{transform:translateX(120%)}
.km-btn[disabled]{opacity:.7;cursor:progress;transform:none;box-shadow:none}
.km-btn--glass{background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .3);backdrop-filter:blur(8px)}
.km-btn--glass:hover{background:#fff;color:var(--navy);box-shadow:0 18px 34px -16px #000}
.km-btn--navy{background:var(--navy)}
.km-btn--navy:hover{box-shadow:0 18px 34px -14px rgb(25 25 70 / .85)}
.km-btn--ghost{background:#fff;color:var(--navy);box-shadow:inset 0 0 0 1.5px var(--line)}
.km-btn--ghost:hover{color:var(--navy);box-shadow:inset 0 0 0 1.5px var(--navy)}
.km-btn i{font-size:.85rem;transition:transform .25s}
.km-btn:hover i.fa-arrow-right{transform:translateX(4px)}

/* reveal on scroll: classes are added by script, so content is visible without JavaScript */
.km-js [data-rv]{opacity:0;transform:translateY(28px) scale(.985);transition:opacity .8s cubic-bezier(.2,.7,.2,1),transform .8s cubic-bezier(.2,.7,.2,1);transition-delay:calc(var(--d,0) * 90ms)}
.km-js [data-rv].is-in{opacity:1;transform:none}
/* cursor spotlight */
.km-spot{position:relative;isolation:isolate}
.km-spot::after{content:"";position:absolute;inset:0;border-radius:inherit;pointer-events:none;z-index:-1;opacity:0;transition:opacity .3s;background:radial-gradient(360px circle at var(--mx,50%) var(--my,50%),rgb(124 108 255 / .2),transparent 65%)}
.km-spot:hover::after{opacity:1}

/* ---------- Hero ---------- */
.km-hero{position:relative;color:#fff;overflow:hidden;padding:clamp(112px,8.6vw,132px) 0 0;background:var(--deep)}
.km-aurora{position:absolute;inset:0;overflow:hidden;pointer-events:none}
.km-aurora i{position:absolute;border-radius:50%;filter:blur(90px);opacity:.75;will-change:transform}
.km-aurora i:nth-child(1){width:560px;height:560px;right:-120px;top:-180px;background:#e0182a;animation:km-drift 16s ease-in-out infinite alternate}
.km-aurora i:nth-child(2){width:520px;height:520px;left:-160px;bottom:-220px;background:#5b4bff;animation:km-drift 20s ease-in-out infinite alternate-reverse}
.km-aurora i:nth-child(3){width:380px;height:380px;left:42%;top:30%;background:#1b6cff;opacity:.38;animation:km-drift 24s ease-in-out infinite alternate}
@keyframes km-drift{0%{transform:translate3d(0,0,0) scale(1)}100%{transform:translate3d(60px,40px,0) scale(1.18)}}
.km-hero::before{content:"";position:absolute;inset:0;background-image:linear-gradient(rgb(255 255 255 / .05) 1px,transparent 1px),linear-gradient(90deg,rgb(255 255 255 / .05) 1px,transparent 1px);background-size:64px 64px;mask-image:radial-gradient(1000px 620px at 30% 30%,#000,transparent 78%);-webkit-mask-image:radial-gradient(1000px 620px at 30% 30%,#000,transparent 78%)}
.km-hero-grid{position:relative;display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);gap:clamp(28px,5vw,80px);align-items:center;padding-bottom:clamp(40px,4.6vw,64px)}
.km-pill{display:inline-flex;align-items:center;gap:10px;padding:7px 16px 7px 12px;border-radius:99px;font-size:.88rem;font-weight:500;color:#fff;background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .2);backdrop-filter:blur(8px);transition:background .2s}
.km-pill:hover{background:rgb(255 255 255 / .16);color:#fff}
.km-pill b{font-weight:600}
.km-pill i{font-size:.7rem;opacity:.8}
.km-dot{width:9px;height:9px;border-radius:50%;background:#3ddc84;animation:km-pulse 2s infinite}
@keyframes km-pulse{0%{box-shadow:0 0 0 0 rgb(61 220 132 / .65)}70%{box-shadow:0 0 0 10px rgb(61 220 132 / 0)}100%{box-shadow:0 0 0 0 rgb(61 220 132 / 0)}}
.km-hero h1{font-size:clamp(2.5rem,4.9vw,4.4rem);font-weight:600;line-height:1;letter-spacing:-.045em;color:#fff;margin-top:22px}
.km-hero h1 span{display:block;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent;padding-bottom:.12em}
.km-hero-lead{font-size:clamp(1.05rem,1.3vw,1.2rem);color:rgb(255 255 255 / .8);max-width:46ch;margin-top:14px}
.km-hero-cta{display:flex;flex-wrap:wrap;gap:12px;margin-top:30px}
/* tool marquee */
.km-marquee{position:relative;display:flex;align-items:center;gap:24px;border-top:1px solid rgb(255 255 255 / .12);padding:16px 0;background:rgb(255 255 255 / .03);backdrop-filter:blur(6px)}
.km-marquee>span{flex:none;padding-left:max(24px,calc((100vw - 1240px) / 2 + 24px));font-size:.86rem;font-weight:600;color:rgb(255 255 255 / .6)}
.km-track{display:flex;overflow:hidden;flex:1;mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);-webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
.km-track ul{display:flex;flex:none;gap:12px;padding-right:12px;animation:km-scroll 34s linear infinite}
.km-track:hover ul{animation-play-state:paused}
@keyframes km-scroll{to{transform:translateX(-100%)}}
.km-track li{display:flex;align-items:center;gap:9px;white-space:nowrap;font-size:.92rem;font-weight:500;color:rgb(255 255 255 / .86);padding:7px 16px;border-radius:99px;box-shadow:inset 0 0 0 1px rgb(255 255 255 / .16)}
.km-track li i{color:var(--red-soft);font-size:.8rem}

@keyframes km-float{0%,100%{transform:translate3d(0,0,0)}50%{transform:translate3d(0,-8px,0)}}

/* ---------- About: hero stats ---------- */
.km-hero h1{font-size:clamp(2.1rem,3.9vw,3.5rem);line-height:1.06}
.km-hero h1 span{display:inline}
.km-stats{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.km-stats li{padding:22px 24px;border-radius:22px;background:linear-gradient(135deg,rgb(255 255 255 / .14),rgb(255 255 255 / .04));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .18),0 30px 60px -30px #000;backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);animation:km-float 7s ease-in-out infinite;animation-delay:calc(var(--i,0) * -1.7s)}
.km-stats b{display:block;font-size:clamp(2.2rem,3.6vw,3.2rem);font-weight:600;line-height:1;letter-spacing:-.04em;font-variant-numeric:tabular-nums;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.km-stats li>span{display:block;margin-top:8px;font-size:.95rem;color:rgb(255 255 255 / .78)}
.km-track li img{height:18px;width:auto}

/* ---------- Who we are ---------- */
.km-two{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);gap:clamp(28px,5vw,72px);align-items:center}
.km-two p+p{margin-top:14px}
.km-two p{color:var(--mute);font-size:1.03rem}
.km-two p.km-strong{color:var(--navy);font-weight:600;font-size:1.12rem}
.km-ticks{display:grid;gap:10px;margin-top:20px}
.km-ticks li{display:grid;grid-template-columns:28px minmax(0,1fr);gap:12px;align-items:start;font-size:.98rem}
.km-ticks i{width:28px;height:28px;border-radius:50%;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:.7rem}
.km-video{position:relative;display:block;width:100%;aspect-ratio:16/10;border:0;padding:0;border-radius:28px;overflow:hidden;cursor:pointer;background:linear-gradient(135deg,#191946,#2a1f55);box-shadow:0 50px 80px -50px rgb(25 25 70 / .9);transition:transform .4s cubic-bezier(.2,.7,.2,1)}
.km-video:hover{transform:translateY(-4px) scale(1.01)}
.km-video img{width:100%;height:100%;object-fit:cover;display:block;opacity:.8;transition:opacity .25s,transform .6s}
.km-video:hover img{opacity:1;transform:scale(1.05)}
.km-video span{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);width:84px;height:84px;border-radius:50%;background:var(--red);color:#fff;display:grid;place-items:center;font-size:1.5rem;box-shadow:0 0 0 14px rgb(255 255 255 / .22);animation:km-ring 2.4s infinite}
@keyframes km-ring{0%{box-shadow:0 0 0 0 rgb(255 255 255 / .5)}70%{box-shadow:0 0 0 22px rgb(255 255 255 / 0)}100%{box-shadow:0 0 0 0 rgb(255 255 255 / 0)}}
.km-video em{position:absolute;left:0;right:0;bottom:0;padding:40px 22px 18px;font-style:normal;font-size:.92rem;font-weight:600;color:#fff;text-align:left;background:linear-gradient(transparent,rgb(8 8 32 / .9))}
.km-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}

/* ---------- Services ---------- */
.km-svc{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.km-svc a{display:flex;flex-direction:column;padding:24px;border-radius:24px;background:#fff;color:var(--ink);box-shadow:inset 0 0 0 1px var(--line);overflow:hidden;transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.km-svc a::before{content:"";position:absolute;left:0;right:0;top:0;height:5px;background:var(--grad);transform:scaleX(0);transform-origin:left;transition:transform .45s cubic-bezier(.2,.7,.2,1)}
.km-svc a:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 44px 64px -44px rgb(25 25 70 / .95)}
.km-svc a:hover::before{transform:none}
.km-svc a>i{width:52px;height:52px;border-radius:16px;display:grid;place-items:center;background:var(--navy);color:#fff;font-size:1.1rem;margin-bottom:18px;transition:background .3s,transform .3s}
.km-svc a:hover>i{background:var(--red);transform:rotate(-6deg) scale(1.05)}
.km-svc h3{font-size:1.14rem;font-weight:600;letter-spacing:-.02em;color:var(--navy);line-height:1.25}
.km-svc p{color:var(--mute);font-size:.93rem;margin:8px 0 18px}
.km-svc em{margin-top:auto;font-style:normal;font-weight:600;font-size:.9rem;color:var(--red-deep);display:inline-flex;align-items:center;gap:8px}
.km-svc em i{font-size:.72rem;transition:transform .25s}
.km-svc a:hover em i{transform:translateX(5px)}
.km-svc a.km-svc-cta{background:var(--grad);box-shadow:none;color:#fff;justify-content:space-between}
.km-svc a.km-svc-cta h3,.km-svc a.km-svc-cta p,.km-svc a.km-svc-cta em{color:#fff}
.km-svc a.km-svc-cta::before{display:none}

/* ---------- Dark bands: products, journey ---------- */
.km-dark{position:relative;overflow:hidden;background:var(--deep);color:#fff}
.km-dark .km-aurora i{opacity:.45}
.km-dark .km-wrap{position:relative}
.km-dark h2{color:#fff}
.km-dark .km-lead{color:rgb(255 255 255 / .75)}
.km-prod{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.km-prod a{display:flex;flex-direction:column;padding:28px;border-radius:26px;color:#fff;background:linear-gradient(135deg,rgb(255 255 255 / .12),rgb(255 255 255 / .03));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .16);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);transition:transform .35s cubic-bezier(.2,.7,.2,1),background .3s,box-shadow .3s}
.km-prod a:hover{color:#fff;transform:translateY(-6px);background:linear-gradient(135deg,rgb(255 255 255 / .2),rgb(255 255 255 / .07));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .42),0 40px 60px -40px #000}
.km-prod a>i{width:58px;height:58px;border-radius:18px;display:grid;place-items:center;background:var(--grad);font-size:1.25rem;box-shadow:0 14px 26px -12px rgb(201 91 232 / .9);margin-bottom:22px}
.km-prod small{font-size:.8rem;font-weight:600;color:var(--red-soft)}
.km-prod h3{font-size:1.5rem;font-weight:600;letter-spacing:-.03em;color:#fff;margin-top:2px}
.km-prod p{color:rgb(255 255 255 / .76);font-size:.97rem;margin:10px 0 24px}
.km-prod em{margin-top:auto;display:flex;align-items:center;justify-content:space-between;padding-top:18px;border-top:1px solid rgb(255 255 255 / .16);font-style:normal;font-weight:600}
.km-prod em i{width:42px;height:42px;border-radius:50%;display:grid;place-items:center;background:#fff;color:var(--navy);font-size:.85rem;transition:transform .25s,background .25s,color .25s}
.km-prod a:hover em i{background:var(--red);color:#fff;transform:rotate(-45deg)}

/* ---------- Partners ---------- */
.km-part{display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr);gap:clamp(24px,4.6vw,64px);align-items:center}
.km-part ul{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
.km-part li{height:96px;display:grid;place-items:center;padding:18px;border-radius:20px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .3s,box-shadow .3s}
.km-part li:hover{transform:translateY(-4px);box-shadow:inset 0 0 0 1px #c9cde0,0 30px 44px -34px rgb(25 25 70 / .9)}
.km-part img{max-width:100%;max-height:54px;width:auto;height:auto;object-fit:contain}
.km-part li.km-part-txt{font-weight:600;color:var(--navy);font-size:1.02rem;text-align:center;line-height:1.3}

/* ---------- Clients ---------- */
.km-logos{overflow:hidden;margin-top:6px;mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);-webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
.km-logos ul{display:flex;gap:16px;width:max-content;padding:6px 0;animation:km-slide 50s linear infinite}
.km-logos:hover ul{animation-play-state:paused}
.km-logos li{flex:none;width:190px;height:92px;display:grid;place-items:center;background:#fff;border-radius:20px;padding:18px 22px;box-shadow:inset 0 0 0 1px var(--line)}
.km-logos img{max-width:100%;max-height:56px;width:auto;height:auto;object-fit:contain}
@keyframes km-slide{to{transform:translateX(calc(-50% - 8px))}}
.km-inds{display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin-top:26px}
.km-inds li{display:flex;align-items:center;gap:10px;padding:10px 20px;border-radius:99px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);font-weight:600;color:var(--navy);font-size:.95rem}
.km-inds i{color:var(--red);font-size:.85rem}
.km-center{text-align:center}
.km-center .km-lead{margin-left:auto;margin-right:auto}
.km-more{margin-top:26px}

/* ---------- Offices ---------- */
.km-off{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.km-off li{position:relative;padding:28px;border-radius:26px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);overflow:hidden;transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.km-off li::before{content:"";position:absolute;left:0;right:0;top:0;height:5px;background:linear-gradient(90deg,var(--navy),#2f5fd0)}
.km-off li:last-child::before{background:linear-gradient(90deg,var(--red),#ff6a5f)}
.km-off li:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 44px 64px -44px rgb(25 25 70 / .95)}
.km-off-top{display:flex;align-items:center;justify-content:space-between;gap:12px}
.km-ico{width:76px;height:76px;border-radius:50%;display:grid;place-items:center;color:var(--navy);background:linear-gradient(160deg,#fff,#eef0fa);box-shadow:0 12px 22px -12px rgb(25 25 70 / .5),inset 0 0 0 1px var(--line)}
.km-ico svg{width:50px;height:50px;display:block}
.km-off time{font-size:.86rem;font-weight:600;padding:6px 14px;border-radius:99px;background:var(--soft);color:var(--navy);font-variant-numeric:tabular-nums}
.km-off small{display:block;font-size:.82rem;font-weight:600;color:var(--red-deep);margin-top:20px}
.km-off h3{font-size:1.5rem;font-weight:600;letter-spacing:-.03em;color:var(--navy)}
.km-off p{color:var(--mute);font-size:.96rem;margin-top:8px}

/* ---------- Vision and mission ---------- */
.km-vm{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.km-vm article{position:relative;padding:clamp(26px,3vw,40px);border-radius:28px;overflow:hidden}
.km-vm article:first-child{background:linear-gradient(155deg,#191946,#0b0b26 75%);color:#fff}
.km-vm article:last-child{background:var(--grad);color:#fff}
.km-vm i{font-size:1.3rem;width:56px;height:56px;border-radius:18px;display:grid;place-items:center;background:rgb(255 255 255 / .14);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .22);margin-bottom:22px}
.km-vm small{font-size:.86rem;font-weight:600;opacity:.8}
.km-vm p{font-size:clamp(1.25rem,2vw,1.6rem);font-weight:500;line-height:1.35;letter-spacing:-.02em;margin-top:6px}

/* ---------- Journey ---------- */
.km-timenav{display:flex;gap:10px}
.km-timenav[hidden]{display:none}
.km-timenav button{width:50px;height:50px;border-radius:50%;border:0;background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .28);color:#fff;font-size:.95rem;cursor:pointer;transition:background .2s,opacity .2s}
.km-timenav button:hover:not(:disabled){background:var(--red);box-shadow:none}
.km-timenav button:disabled{opacity:.35;cursor:default}
.km-time{display:flex;gap:20px;overflow-x:auto;scroll-snap-type:x mandatory;padding:8px 2px 14px;scrollbar-width:thin;scrollbar-color:rgb(255 255 255 / .3) transparent;-webkit-overflow-scrolling:touch}
.km-time::-webkit-scrollbar{height:6px}
.km-time::-webkit-scrollbar-thumb{background:rgb(255 255 255 / .3);border-radius:6px}
.km-time li{position:relative;flex:0 0 280px;scroll-snap-align:start;padding-top:40px;display:flex}
.km-time li::after{content:"";position:absolute;top:14px;left:0;right:-20px;height:2px;background:linear-gradient(90deg,#ff5a5f,#7c6cff);opacity:.55}
.km-time li:last-child::after{right:0;background:linear-gradient(90deg,#7c6cff,transparent)}
.km-time li::before{content:"";position:absolute;z-index:1;top:6px;left:24px;width:18px;height:18px;border-radius:50%;background:#fff;box-shadow:0 0 0 5px rgb(237 28 36 / .7)}
.km-time div{flex:1;padding:22px;border-radius:22px;background:linear-gradient(135deg,rgb(255 255 255 / .1),rgb(255 255 255 / .03));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .15);transition:transform .3s,box-shadow .3s}
.km-time li:hover div{transform:translateY(-5px);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .45)}
.km-time b{display:block;font-size:2.2rem;font-weight:600;line-height:1;letter-spacing:-.04em;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.km-time h3{font-size:1.1rem;font-weight:600;color:#fff;margin-top:12px}
.km-time p{font-size:.93rem;color:rgb(255 255 255 / .76);margin-top:6px}

/* ---------- Why ---------- */
.km-why{display:grid;grid-template-columns:repeat(5,1fr);gap:14px}
.km-why li{padding:24px 22px;border-radius:24px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.km-why li:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 40px 60px -44px rgb(25 25 70 / .9)}
.km-why i{width:50px;height:50px;border-radius:15px;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:1.05rem;margin-bottom:16px}
.km-why h3{font-size:1.1rem;font-weight:600;color:var(--navy);letter-spacing:-.015em}
.km-why p{color:var(--mute);font-size:.92rem;margin-top:6px}

/* ---------- FAQ ---------- */
.km-faq-grid{display:grid;grid-template-columns:minmax(0,380px) minmax(0,1fr);gap:clamp(24px,4.6vw,64px);align-items:start}
.km-faq{display:grid;gap:10px}
.km-faq details{border-radius:20px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:box-shadow .25s}
.km-faq details[open]{box-shadow:inset 0 0 0 1.5px var(--navy),0 30px 44px -36px rgb(25 25 70 / .9)}
.km-faq summary{list-style:none;display:flex;align-items:center;justify-content:space-between;gap:16px;padding:18px 22px;cursor:pointer;font-weight:600;color:var(--navy);font-size:1.04rem;border-radius:20px}
.km-faq summary::-webkit-details-marker{display:none}
.km-faq summary i{flex:none;width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--soft);font-size:.78rem;transition:transform .3s,background .3s,color .3s}
.km-faq details[open] summary i{transform:rotate(45deg);background:var(--red);color:#fff}
.km-faq p{padding:0 22px 20px;color:var(--mute);font-size:.98rem;max-width:70ch}

/* ---------- CTA ---------- */
.km-cta{position:relative;overflow:hidden;border-radius:36px;padding:clamp(34px,5vw,68px);text-align:center;color:#fff;background:var(--deep)}
.km-cta>*{position:relative}
.km-cta .km-aurora{position:absolute}
.km-cta h2{color:#fff;font-size:clamp(2rem,4vw,3.3rem)}
.km-cta p{color:rgb(255 255 255 / .8);font-size:1.08rem;max-width:52ch;margin:14px auto 0}
.km-cta div.km-hero-cta{justify-content:center}

@media (max-width:1040px){
  .km-hero-grid,.km-two,.km-part,.km-faq-grid{grid-template-columns:1fr}
  .km-t1{grid-column:span 12;grid-row:span 1}
  .km-svc{grid-template-columns:repeat(2,1fr)}
  .km-prod,.km-off{grid-template-columns:1fr}
  .km-why{grid-template-columns:repeat(2,1fr)}
  .km-stats li{animation:none}
}
@media (max-width:720px){
  .km-wrap{padding:0 16px}
  .km-hero{padding-top:104px}
  .km-aurora i{filter:blur(70px)}
  .km-aurora i:nth-child(1){width:300px;height:300px;right:-110px;top:-110px;opacity:.6}
  .km-aurora i:nth-child(2){width:320px;height:320px}
  .km-aurora i:nth-child(3){display:none}
  .km-hero-cta .km-btn{flex:1 1 100%}
  .km-marquee>span{display:none}
  .km-stats li{padding:18px}
  .km-svc,.km-vm,.km-why{grid-template-columns:1fr}
  .km-part ul{grid-template-columns:repeat(2,1fr)}
  .km-time li{flex-basis:84%}
  .km-cta{border-radius:26px}
  .km-head{align-items:start}
}
@media (prefers-reduced-motion:reduce){
  .km *,.km *::before,.km *::after{animation:none!important;transition:none!important}
  .km-logos ul{flex-wrap:wrap;justify-content:center;width:auto}.km-logos li[aria-hidden]{display:none}.km-logos{mask-image:none;-webkit-mask-image:none}
}

/* ================= Home-specific ================= */
/* intro band sits under the hero banner, so it needs no room for the fixed menu */


.km-sec--tight{padding:clamp(34px,3.6vw,52px) 0}
.km-trust{text-align:center;font-weight:600;color:var(--navy);font-size:1.05rem}

/* goal finder */
.km-goal{display:grid;grid-template-columns:minmax(0,400px) minmax(0,1fr);gap:18px;align-items:stretch}
.km-goals{display:grid;gap:10px;align-content:start}
.km-goals button{font:inherit;text-align:left;display:grid;grid-template-columns:46px minmax(0,1fr) 20px;gap:14px;align-items:center;padding:14px 18px 14px 14px;border-radius:20px;border:0;background:#fff;color:var(--ink);box-shadow:inset 0 0 0 1px var(--line);cursor:pointer;transition:transform .3s cubic-bezier(.2,.7,.2,1),box-shadow .3s,background .3s}
.km-goals button>i:first-child{width:46px;height:46px;border-radius:14px;display:grid;place-items:center;background:var(--soft);color:var(--navy);font-size:1rem;transition:background .3s,color .3s}
.km-goals button b{font-weight:600;font-size:1.02rem;color:var(--navy);line-height:1.3}
.km-goals button>i:last-child{font-size:.8rem;color:#b3b8cc;transition:transform .3s,color .3s}
.km-goals button:hover{transform:translateX(4px);box-shadow:inset 0 0 0 1px var(--navy)}
.km-goals button[aria-selected="true"]{background:var(--navy);box-shadow:0 26px 40px -26px rgb(25 25 70 / .95);transform:translateX(8px)}
.km-goals button[aria-selected="true"] b{color:#fff}
.km-goals button[aria-selected="true"]>i:first-child{background:var(--grad);color:#fff}
.km-goals button[aria-selected="true"]>i:last-child{color:#fff;transform:translateX(3px)}
.km-answer{position:relative;overflow:hidden;border-radius:28px;padding:clamp(26px,3.4vw,46px);background:var(--deep);color:#fff;display:flex;flex-direction:column;justify-content:center;min-height:100%}
.km-answer[hidden]{display:none}
.km-answer>*{position:relative}
.km-answer .km-aurora{position:absolute}
.km-answer .km-aurora i{opacity:.55}
.km-js .km-answer:not([hidden])>*:not(.km-aurora){animation:km-pane .5s cubic-bezier(.2,.7,.2,1) both}
@keyframes km-pane{from{opacity:0;transform:translateY(14px)}}
.km-answer small{font-size:.86rem;font-weight:600;color:var(--red-soft)}
.km-answer h3{font-size:clamp(1.6rem,2.7vw,2.3rem);font-weight:600;letter-spacing:-.035em;line-height:1.12;color:#fff;margin-top:6px;max-width:20ch}
.km-answer p{color:rgb(255 255 255 / .8);font-size:1.04rem;max-width:54ch;margin-top:12px}
.km-answer ul{display:grid;gap:9px;margin-top:20px}
.km-answer li{display:grid;grid-template-columns:26px minmax(0,1fr);gap:12px;align-items:center;font-size:.98rem}
.km-answer li i{width:26px;height:26px;border-radius:50%;display:grid;place-items:center;background:var(--grad);font-size:.66rem}
.km-answer .km-hero-cta{margin-top:26px}

/* services bento (dark) */
.km-bento{display:grid;grid-template-columns:repeat(4,1fr);grid-auto-rows:minmax(190px,auto);gap:16px}
.km-bento a{position:relative;isolation:isolate;display:flex;flex-direction:column;padding:24px;border-radius:24px;color:#fff;overflow:hidden;background:linear-gradient(135deg,rgb(255 255 255 / .1),rgb(255 255 255 / .03));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .14);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s,background .3s}
.km-bento a::after{content:"";position:absolute;inset:0;z-index:-1;opacity:0;transition:opacity .3s;background:radial-gradient(340px circle at var(--mx,50%) var(--my,50%),rgb(255 90 95 / .28),transparent 65%)}
.km-bento a:hover{color:#fff;transform:translateY(-6px);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .42),0 40px 60px -40px #000}
.km-bento a:hover::after{opacity:1}
.km-bento a>i{width:50px;height:50px;border-radius:15px;display:grid;place-items:center;background:rgb(255 255 255 / .1);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .18);font-size:1.05rem;margin-bottom:16px;transition:background .3s,transform .3s}
.km-bento a:hover>i{background:var(--red);transform:rotate(-6deg) scale(1.05)}
.km-bento h3{font-size:1.14rem;font-weight:600;letter-spacing:-.02em;color:#fff;line-height:1.25}
.km-bento p{color:rgb(255 255 255 / .72);font-size:.92rem;margin:8px 0 16px}
.km-bento em{margin-top:auto;font-style:normal;font-weight:600;font-size:.9rem;color:var(--red-soft);display:inline-flex;align-items:center;gap:8px}
.km-bento em i{font-size:.72rem;transition:transform .25s}
.km-bento a:hover em i{transform:translateX(5px)}
.km-bento a.km-feat{grid-column:span 2;grid-row:span 2;padding:clamp(26px,3vw,38px);background:linear-gradient(150deg,rgb(237 28 36 / .34),rgb(124 108 255 / .22) 60%,rgb(255 255 255 / .04))}
.km-feat small{font-size:.82rem;font-weight:600;color:var(--red-soft)}
.km-bento .km-feat h3{font-size:clamp(1.6rem,2.6vw,2.2rem);letter-spacing:-.035em;margin-top:4px;line-height:1.1}
.km-bento .km-feat p{font-size:1.02rem;max-width:44ch;color:rgb(255 255 255 / .82)}
.km-chart{margin-top:auto;padding-top:10px}
.km-chart svg{display:block;width:100%;height:auto;overflow:visible}
.km-chart .ln{fill:none;stroke:url(#km-g);stroke-width:3.2;stroke-linecap:round;stroke-linejoin:round;stroke-dasharray:620;stroke-dashoffset:620}
.km-chart .ar{fill:url(#km-a);opacity:0}
.km-chart .pt{fill:#fff;opacity:0}
.is-in .km-chart .ln,.km:not(.km-js) .km-chart .ln{animation:km-draw 2.2s .3s cubic-bezier(.3,.7,.2,1) forwards}
.is-in .km-chart .ar,.km:not(.km-js) .km-chart .ar{animation:km-fade 1.2s 1.4s forwards}
.is-in .km-chart .pt,.km:not(.km-js) .km-chart .pt{animation:km-fade .5s 2.2s forwards}
@keyframes km-draw{to{stroke-dashoffset:0}}
@keyframes km-fade{to{opacity:1}}
.km-bento a.km-ask{background:var(--grad);box-shadow:none;justify-content:space-between}
.km-bento a.km-ask p,.km-bento a.km-ask em{color:#fff}

/* product switcher */
.km-seg{display:flex;gap:6px;padding:6px;border-radius:99px;background:#fff;box-shadow:inset 0 0 0 1px var(--line)}
.km-seg button{font:inherit;font-size:.95rem;font-weight:600;padding:10px 24px;border-radius:99px;border:0;background:transparent;color:var(--ink);cursor:pointer;transition:background .2s,color .2s,box-shadow .2s}
.km-seg button[aria-selected="true"]{background:var(--navy);color:#fff;box-shadow:0 10px 18px -10px rgb(25 25 70 / .9)}
.km-show{display:grid;grid-template-columns:minmax(0,.85fr) minmax(0,1.15fr);gap:clamp(24px,4.6vw,64px);align-items:center}
.km-show[hidden]{display:none}
.km-js .km-show:not([hidden]){animation:km-pane .5s cubic-bezier(.2,.7,.2,1)}
.km-show small{font-size:.86rem;font-weight:600;color:var(--red-deep)}
.km-show h3{font-size:clamp(1.7rem,2.9vw,2.5rem);font-weight:600;letter-spacing:-.035em;line-height:1.1;color:var(--navy);margin-top:6px}
.km-show p{color:var(--mute);font-size:1.04rem;margin-top:12px}
.km-show .km-ticks{margin-top:18px}
.km-show .km-hero-cta{margin-top:26px}
.km-shot{margin:0;border-radius:22px;overflow:hidden;background:#fff;box-shadow:0 60px 90px -50px rgb(25 25 70 / .8),inset 0 0 0 1px var(--line);transform:perspective(1400px) rotateY(-6deg) rotateX(2deg);transition:transform .6s cubic-bezier(.2,.7,.2,1)}
.km-shot:hover{transform:none}
.km-shot div{display:flex;gap:7px;padding:12px 16px;background:#eef0f7}
.km-shot div span{width:11px;height:11px;border-radius:50%;background:#cfd3e2}
.km-shot div span:first-child{background:#ff6b6b}
.km-shot img{display:block;width:100%;height:auto}
.km-also{margin-top:26px;padding:16px 22px;border-radius:18px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px 24px;color:var(--mute)}
.km-also b{color:var(--navy);font-weight:600}
.km-also a{font-weight:600;color:var(--red-deep);white-space:nowrap}

/* case studies */
.km-cases{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.km-cases a{position:relative;display:flex;flex-direction:column;justify-content:flex-end;min-height:340px;padding:26px;border-radius:26px;overflow:hidden;color:#fff;background:var(--deep);transition:transform .4s cubic-bezier(.2,.7,.2,1),box-shadow .4s}
.km-cases a:hover{color:#fff;transform:translateY(-6px);box-shadow:0 50px 70px -46px rgb(25 25 70 / .95)}
.km-cases img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.55;transition:transform .8s cubic-bezier(.2,.7,.2,1),opacity .4s}
.km-cases a:hover img{transform:scale(1.08);opacity:.4}
.km-cases a::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgb(8 8 32 / .1) 0%,rgb(8 8 32 / .92) 78%)}
.km-cases a>*:not(img){position:relative;z-index:1}
.km-cases span{align-self:flex-start;font-size:.8rem;font-weight:600;padding:5px 13px;border-radius:99px;background:var(--red);margin-bottom:auto}
.km-cases h3{font-size:1.3rem;font-weight:600;letter-spacing:-.02em;line-height:1.25;color:#fff}
.km-cases em{margin-top:14px;font-style:normal;font-weight:600;font-size:.92rem;display:inline-flex;align-items:center;gap:8px;color:var(--red-soft)}
.km-cases em i{font-size:.72rem;transition:transform .25s}
.km-cases a:hover em i{transform:translateX(5px)}

/* about row */
.km-places{display:grid;gap:12px}
.km-places li{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:4px 16px;align-items:center;padding:18px 22px;border-radius:20px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .3s,box-shadow .3s}
.km-places li:hover{transform:translateX(6px);box-shadow:inset 0 0 0 1px var(--navy)}
.km-places b{font-weight:600;color:var(--navy);font-size:1.12rem}
.km-places span{grid-column:1;color:var(--mute);font-size:.92rem}
.km-places time{grid-row:1 / span 2;grid-column:2;font-size:.88rem;font-weight:600;padding:6px 14px;border-radius:99px;background:var(--soft);color:var(--navy);font-variant-numeric:tabular-nums}

/* partner logos, large and moving */
.km-plogos{overflow:hidden;mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);-webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
.km-plogos ul{display:flex;gap:18px;width:max-content;padding:6px 0;animation:km-slide 40s linear infinite reverse}
.km-plogos:hover ul{animation-play-state:paused}
.km-plogos li{flex:none;width:230px;height:120px;display:grid;place-items:center;background:#fff;border-radius:22px;padding:22px 28px;box-shadow:inset 0 0 0 1px var(--line)}
.km-plogos img{max-width:100%;max-height:74px;width:auto;height:auto;object-fit:contain}

@media (max-width:1040px){
  .km-goal,.km-show{grid-template-columns:1fr}
  .km-goals button[aria-selected="true"],.km-goals button:hover{transform:none}
  .km-bento{grid-template-columns:repeat(2,1fr)}
  .km-cases{grid-template-columns:1fr}
  .km-cases a{min-height:260px}
  .km-shot{transform:none}
}
@media (max-width:720px){
  .km-bento{grid-template-columns:1fr;grid-auto-rows:auto}
  .km-bento a.km-feat{grid-column:auto;grid-row:auto}
  .km-goals{grid-auto-flow:column;grid-auto-columns:minmax(230px,78%);overflow-x:auto;scroll-snap-type:x mandatory;padding-bottom:6px;scrollbar-width:none}
  .km-goals::-webkit-scrollbar{display:none}
  .km-goals button{scroll-snap-align:start}
  .km-seg{width:100%}
  .km-seg button{flex:1;padding:10px 8px}
  .km-plogos li{width:170px;height:96px;padding:16px 20px}
  .km-plogos img{max-height:58px}
}
@media (prefers-reduced-motion:reduce){
  .km-plogos ul{flex-wrap:wrap;justify-content:center;width:auto}.km-plogos li[aria-hidden]{display:none}.km-plogos{mask-image:none;-webkit-mask-image:none}
  .km-chart .ln{stroke-dashoffset:0}.km-chart .ar,.km-chart .pt{opacity:1}
}
/* floating role cards */
.km-stack{position:relative;display:grid;gap:14px;perspective:1200px}
.km-stack-in{display:grid;gap:14px;transform:rotateX(var(--rx,0deg)) rotateY(var(--ry,-8deg));transform-style:preserve-3d;transition:transform .35s cubic-bezier(.2,.7,.2,1)}
.km-role{position:relative;display:grid;grid-template-columns:54px minmax(0,1fr) 40px;gap:16px;align-items:center;padding:18px 20px;border-radius:22px;color:#fff;background:linear-gradient(135deg,rgb(255 255 255 / .14),rgb(255 255 255 / .04));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .18),0 30px 60px -30px #000;backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);margin-left:calc(var(--i,0) * 26px);margin-right:calc((2 - var(--i,0)) * 26px);animation:km-float 7s ease-in-out infinite;animation-delay:calc(var(--i,0) * -2.2s);transition:background .25s,box-shadow .25s}
@keyframes km-float{0%,100%{transform:translate3d(0,0,0)}50%{transform:translate3d(0,-9px,24px)}}
.km-role:hover{color:#fff;background:linear-gradient(135deg,rgb(255 255 255 / .26),rgb(255 255 255 / .1));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .5),0 30px 60px -24px #000}
.km-role>i:first-child{width:54px;height:54px;border-radius:16px;display:grid;place-items:center;background:var(--grad);font-size:1.15rem;box-shadow:0 12px 24px -10px rgb(201 91 232 / .9)}
.km-role small{display:block;font-size:.78rem;font-weight:600;color:var(--red-soft)}
.km-role b{display:block;font-weight:600;font-size:1.12rem;line-height:1.25;letter-spacing:-.015em}
.km-role span{display:block;font-size:.88rem;color:rgb(255 255 255 / .7);margin-top:2px}
.km-role>i:last-child{width:40px;height:40px;border-radius:50%;display:grid;place-items:center;background:#fff;color:var(--navy);font-size:.85rem;transition:transform .25s,background .25s,color .25s}
.km-role:hover>i:last-child{background:var(--red);color:#fff;transform:rotate(-45deg)}
/* ---------- Hiring timeline ---------- */
.km-line{position:relative;display:grid;grid-template-columns:repeat(6,1fr);gap:20px}
.km-line::before,.km-line::after{content:"";position:absolute;left:28px;right:28px;top:27px;height:3px;border-radius:3px;background:#dfe2ee}
.km-line::after{background:var(--grad);transform:scaleX(var(--p,0));transform-origin:left;transition:transform .2s linear}
.km-line li{position:relative;z-index:1}
.km-line li>i{width:56px;height:56px;border-radius:50%;display:grid;place-items:center;background:#fff;color:var(--navy);font-size:1.1rem;box-shadow:inset 0 0 0 2px #dfe2ee,0 0 0 8px var(--soft);transition:background .4s,color .4s,box-shadow .4s,transform .4s}
.km-line li.is-done>i{background:var(--navy);color:#fff;box-shadow:inset 0 0 0 2px var(--navy),0 0 0 8px var(--soft);transform:scale(1.06)}
.km-line small{display:block;font-size:.82rem;font-weight:600;color:var(--red-deep);margin-top:18px}
.km-line b{display:block;font-weight:600;color:var(--navy);font-size:1.15rem;letter-spacing:-.015em}
.km-line span{display:block;color:var(--mute);font-size:.94rem;margin-top:4px;max-width:28ch}


.km-role{grid-template-columns:54px minmax(0,1fr) 40px;padding:14px 18px}
.km-stack,.km-stack-in{gap:12px}
.km-hero h1 span{display:block}
.km-role span{color:rgb(255 255 255 / .74)}
.km-line span{max-width:24ch}
.km-line b{font-size:1.06rem}
/* module explorer */
.km-mod{display:grid;grid-template-columns:minmax(0,330px) minmax(0,1fr);gap:18px;align-items:start}
.km-panel{border-radius:28px;background:#fff;box-shadow:inset 0 0 0 1px var(--line),0 50px 80px -60px rgb(25 25 70 / .9);overflow:hidden;scroll-margin-top:100px}
.km-panel[hidden]{display:none}
.km-js .km-panel:not([hidden]){animation:km-pane .5s cubic-bezier(.2,.7,.2,1)}
.km-panel-top{display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,.9fr);gap:clamp(20px,3vw,40px);align-items:center;padding:clamp(24px,3vw,40px)}
.km-panel small{font-size:.84rem;font-weight:600;color:var(--red-deep)}
.km-panel h3{font-size:clamp(1.6rem,2.6vw,2.2rem);font-weight:600;letter-spacing:-.035em;line-height:1.12;color:var(--navy);margin-top:4px}
.km-panel p{color:var(--mute);font-size:1.02rem;margin-top:12px}
.km-panel figure{margin:0;border-radius:20px;overflow:hidden;background:var(--soft);aspect-ratio:4/3;display:grid;place-items:center}
.km-panel figure img{width:100%;height:100%;object-fit:contain;display:block;padding:10px}
.km-feats{display:grid;grid-template-columns:repeat(4,1fr);gap:1px;background:var(--line);border-top:1px solid var(--line)}
.km-feats li{display:flex;align-items:center;gap:10px;padding:16px 18px;background:#fff;font-size:.93rem;font-weight:500;color:var(--navy);transition:background .2s}
.km-feats li:hover{background:var(--soft)}
.km-feats i{flex:none;width:24px;height:24px;border-radius:50%;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:.62rem}
.km:not(.km-js) .km-panel+.km-panel{margin-top:18px}
/* benefits */
.km-why{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.km-why li{padding:26px 24px;border-radius:24px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.km-why li:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 40px 60px -44px rgb(25 25 70 / .9)}
.km-why i{width:52px;height:52px;border-radius:16px;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:1.1rem;margin-bottom:18px}
.km-why h3{font-size:1.14rem;font-weight:600;color:var(--navy);letter-spacing:-.015em}
.km-why p{color:var(--mute);font-size:.94rem;margin-top:6px}
@media (max-width:1040px){
  .km-mod{grid-template-columns:1fr}
  .km-panel-top{grid-template-columns:1fr}
  .km-feats{grid-template-columns:repeat(2,1fr)}
  .km-why{grid-template-columns:repeat(2,1fr)}
  .km-stack-in{transform:none!important}
  .km-role{margin-left:0;margin-right:0}
  .km-line{grid-template-columns:1fr;gap:22px}
  .km-line::before,.km-line::after{left:27px;right:auto;top:28px;bottom:28px;width:3px;height:auto}
  .km-line::after{transform:scaleY(var(--p,0));transform-origin:top}
  .km-line li{display:grid;grid-template-columns:56px minmax(0,1fr);gap:0 20px;align-items:start}
  .km-line li>i{grid-row:1 / span 3}
  .km-line small{margin-top:2px}
  .km-line span{max-width:none}
}
@media (max-width:720px){
  .km-why{grid-template-columns:1fr}
  .km-feats{grid-template-columns:1fr}
  .km-role{padding:14px;grid-template-columns:46px minmax(0,1fr) 36px;gap:12px;border-radius:18px;animation:none}
  .km-role>i:first-child{width:46px;height:46px;border-radius:14px}
  .km-role b{font-size:1rem}
  .km-role>i:last-child{width:36px;height:36px}
}
</style>
@endverbatim

<main class="km" id="km-root">

  {{-- ================= HERO ================= --}}
  <section class="km-hero">
    <div class="km-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="km-wrap km-hero-grid">
      <div>
        <span class="km-pill"><span class="km-dot"></span> KAN HRMS</span>
        <h1>HRMS software that runs HR <span>from hire to payroll</span></h1>
        <p class="km-hero-lead">KAN HRMS brings employee records, leave, attendance and payroll into one configurable system, so HR teams spend less time on paperwork and more on people.</p>
        <div class="km-hero-cta">
          <a class="km-btn" href="{{ url('/contact') }}">Request a demo <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <a class="km-btn km-btn--glass" href="#km-modules">Explore the modules</a>
        </div>
      </div>
      <div class="km-stack">
        <div class="km-stack-in" id="km-stack">
          @foreach ($modules as $m)
          <a class="km-role" href="#km-modules" data-km-open="km-tab-{{ $m[0] }}" style="--i:{{ [0, 1, 2, 1][$loop->index % 4] }}">
            <i class="fa-solid {{ $m[1] }}" aria-hidden="true"></i>
            <div><small>{{ $m[3] }}</small><b>{{ $m[2] }}</b><span>{{ $m[8][0] }}, {{ lcfirst($m[8][1]) }}</span></div>
            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
          </a>
          @endforeach
        </div>
      </div>
    </div>
    <div class="km-marquee">
      <span>What it covers</span>
      <div class="km-track">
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

  {{-- ================= LIFECYCLE ================= --}}
  <section class="km-sec km-sec--soft" id="km-lifecycle">
    <div class="km-wrap">
      <div class="km-head" data-rv>
        <div>
          <h2>One system for the whole <span class="km-grad">employee lifecycle</span></h2>
          <p class="km-lead">From the first day to the final settlement, every step is recorded in the same place.</p>
        </div>
      </div>
      <ol class="km-line" id="km-line">
        @foreach ($lifecycle as $s)
        <li><i class="fa-solid {{ $s[0] }}" aria-hidden="true"></i><small>Step {{ $loop->iteration }}</small><b>{{ $s[1] }}</b><span>{{ $s[2] }}</span></li>
        @endforeach
      </ol>
    </div>
  </section>

  {{-- ================= MODULES ================= --}}
  <section class="km-sec" id="km-modules">
    <div class="km-wrap">
      <div class="km-head" data-rv>
        <div>
          <h2>Four modules that <span class="km-grad">work as one</span></h2>
          <p class="km-lead">Pick a module to see what it does and everything it includes.</p>
        </div>
      </div>
      <div class="km-mod" data-rv>
        <div class="km-goals" role="tablist" aria-label="KAN HRMS modules" aria-orientation="vertical">
          @foreach ($modules as $m)
          <button type="button" role="tab" id="km-tab-{{ $m[0] }}" aria-controls="km-panel-{{ $m[0] }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">
            <i class="fa-solid {{ $m[1] }}" aria-hidden="true"></i><b>{{ $m[2] }}</b><i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
          </button>
          @endforeach
        </div>
        <div>
          @foreach ($modules as $m)
          <article class="km-panel" role="tabpanel" id="km-panel-{{ $m[0] }}" aria-labelledby="km-tab-{{ $m[0] }}" tabindex="0" @if (! $loop->first) hidden @endif>
            <div class="km-panel-top">
              <div>
                <small>{{ $m[3] }}</small>
                <h3>{{ $m[4] }}</h3>
                <p>{{ $m[5] }}</p>
              </div>
              <figure><img src="{{ asset($m[6]) }}" alt="{{ $m[7] }}" loading="lazy" decoding="async"></figure>
            </div>
            <ul class="km-feats">
              @foreach ($m[8] as $f)
              <li><i class="fa-solid fa-check" aria-hidden="true"></i> {{ $f }}</li>
              @endforeach
            </ul>
          </article>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  {{-- ================= BENEFITS ================= --}}
  <section class="km-sec km-sec--soft" id="km-why">
    <div class="km-wrap">
      <div class="km-head" data-rv>
        <div>
          <h2>Built for HR teams that are <span class="km-grad">done with spreadsheets</span></h2>
          <p class="km-lead">Four things that make KAN HRMS easy to live with.</p>
        </div>
      </div>
      <ul class="km-why">
        @foreach ($benefits as $b)
        <li class="km-spot" data-rv style="--d:{{ $loop->index }}"><i class="fa-solid {{ $b[0] }}" aria-hidden="true"></i><h3>{{ $b[1] }}</h3><p>{{ $b[2] }}</p></li>
        @endforeach
      </ul>
    </div>
  </section>

  {{-- ================= RELATED ================= --}}
  <section class="km-sec km-dark" id="km-related">
    <div class="km-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="km-wrap">
      <div class="km-head" data-rv>
        <div>
          <h2>Goes further with the rest of <span class="km-grad">KAN</span></h2>
          <p class="km-lead">Products and services from KAN that work alongside KAN HRMS.</p>
        </div>
      </div>
      <div class="km-prod">
        @foreach ($related as $p)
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

  {{-- ================= FAQ ================= --}}
  <section class="km-sec km-sec--soft" id="km-faq">
    <div class="km-wrap km-faq-grid">
      <div data-rv>
        <h2>Questions about <span class="km-grad">KAN HRMS</span></h2>
        <p class="km-lead">Short answers before you book a demo.</p>
      </div>
      <div class="km-faq" data-rv style="--d:1">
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
  <section class="km-sec">
    <div class="km-wrap">
      <div class="km-cta" data-rv>
        <div class="km-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
        <h2>See KAN HRMS on <span class="km-grad">your own policies</span></h2>
        <p>Tell us how you handle leave, attendance and payroll today. We will show you the same process running in KAN HRMS.</p>
        <div class="km-hero-cta">
          <a class="km-btn" href="{{ url('/contact') }}">Request a demo <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <a class="km-btn km-btn--glass" href="{{ url('/ats') }}">See KAN ATS</a>
        </div>
      </div>
    </div>
  </section>

</main>

<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>

@verbatim
<script>
(function () {
  var root = document.getElementById('km-root'); if (!root) return;
  root.classList.add('km-js');
  var $ = function (s) { return [].slice.call(root.querySelectorAll(s)); };
  var calm = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* video: the YouTube player loads only when clicked */
  $('[data-km-video]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var f = document.createElement('iframe');
      f.src = 'https://www.youtube-nocookie.com/embed/' + btn.getAttribute('data-km-video') + '?autoplay=1&rel=0';
      f.title = 'KAN Infocom story video';
      f.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
      f.allowFullscreen = true;
      btn.innerHTML = ''; btn.appendChild(f);
    }, { once: true });
  });

  /* cursor spotlight on cards */
  $('.km-spot').forEach(function (el) {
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
  $('.km-bento a').forEach(function (el) {
    el.addEventListener('pointermove', function (e) {
      var r = el.getBoundingClientRect();
      el.style.setProperty('--mx', (e.clientX - r.left) + 'px'); el.style.setProperty('--my', (e.clientY - r.top) + 'px');
    });
  });


  /* hero module cards tilt with the pointer */
  var hero = root.querySelector('.km-hero'), stack = document.getElementById('km-stack');
  if (hero && stack && !calm && window.matchMedia('(hover: hover)').matches) {
    hero.addEventListener('pointermove', function (e) {
      var r = hero.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
      stack.style.setProperty('--ry', (-8 + x * 10).toFixed(2) + 'deg'); stack.style.setProperty('--rx', (-y * 8).toFixed(2) + 'deg');
    });
    hero.addEventListener('pointerleave', function () { stack.style.removeProperty('--ry'); stack.style.removeProperty('--rx'); });
  }
  /* links that open a module tab (hero cards) */
  $('[data-km-open]').forEach(function (a) {
    a.addEventListener('click', function () { var t = document.getElementById(a.getAttribute('data-km-open')); if (t) t.click(); });
  });
  /* lifecycle line fills as it scrolls into view */
  var line = document.getElementById('km-line'), steps = line ? [].slice.call(line.querySelectorAll('li')) : [];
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
  var track = document.getElementById('km-none'), nav = root.querySelector('.km-timenav');
  if (track && nav) {
    var btns = nav.querySelectorAll('button');
    var sync = function () {
      btns[0].disabled = track.scrollLeft < 8;
      btns[1].disabled = track.scrollLeft + track.clientWidth > track.scrollWidth - 8;
    };
    [].forEach.call(btns, function (b) {
      b.addEventListener('click', function () {
        var card = track.querySelector('li'), step = card ? card.offsetWidth + 20 : 300;
        track.scrollBy({ left: step * parseInt(b.getAttribute('data-km-time'), 10), behavior: calm ? 'auto' : 'smooth' });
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
      var el = e.target, end = parseInt(el.getAttribute('data-km-count'), 10), t0 = null;
      function step(t) {
        if (!t0) t0 = t; var p = Math.min((t - t0) / 1500, 1);
        el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step);
      }
      el.textContent = '0'; requestAnimationFrame(step);
    });
  }, { threshold: 0.6 });
  $('[data-km-count]').forEach(function (el) { counts.observe(el); });
})();
</script>
@endverbatim

@endsection
