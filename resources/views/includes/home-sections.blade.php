{{-- =====================================================================
     KAN home page sections (everything below the hero banner).
     Included from layouts/app.blade.php inside the home-page @if block.
     All content lives in the lists at the top of this file; edit there.
     ===================================================================== --}}
@php
    $stats = [
        [8,   'Years in business'],
        [500, 'Projects delivered'],
        [50,  'Clients worldwide'],
        [150, 'Skilled professionals'],
    ];

    $tools = ['Qlik Sense', 'Talend', 'Qlik Replicate', 'Vizlib', 'Power BI', 'SAP BW/4HANA', 'SAP Analytics Cloud', 'Azure', 'AWS', 'Google Cloud'];

    $clients = [
        ['kalelogistics_logo.png', 'Kale Logistics Solutions'],
        ['HDFC_ERGO_Logo_2025.png', 'HDFC ERGO General Insurance'],
        ['kotak-mahindra-bank-tenders-informati/Power BIon-service.png', 'Kotak Mahindra Bank'],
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

    /* icon, goal (tab), label, heading, text, points, links */
    $goals = [
        ['fa-chart-pie', 'Get clear answers from our data', 'Data and analytics', 'Dashboards your teams will use every day',
            'Business intelligence on Qlik Sense, Power BI and Vizlib that turns raw data into decisions.',
            ['Interactive dashboards and self-service BI', 'Predictive and conversational analytics', 'Analytics embedded in your own applications'],
            [['Explore analytics', '/datavisualization'], ['BI and embedded analytics', '/bi']]],
        ['fa-brain', 'Get our data ready for AI', 'Enterprise Data and AI Transformation', 'A real-time, governed platform AI can rely on',
            'Move from legacy warehouses and nightly batch jobs to an open platform for analytics, machine learning and AI agents.',
            ['Real-time data integration and quality', 'Cloud lakehouse migration', 'Governed data products for AI'],
            [['Explore the programme', '/enterprise-data-ai-transformation'], ['Data integration', '/qlik']]],
        ['fa-users', 'Add skilled people to our team', 'IT staffing', 'The right people, in the right role, at the right time',
            'Build and flex your workforce so critical projects never wait for a hire.',
            ['Contract and contract-to-hire talent', 'Offshore delivery teams', 'Permanent recruitment'],
            [['Explore staffing', '/staffing']]],
        ['fa-table-columns', 'Run sales or hiring on one platform', 'KAN products', 'KAN CRM and KAN ATS, built by our own team',
            'Two platforms that bring customers, deals, candidates and hiring pipelines into connected workspaces.',
            ['KAN CRM for customers, sales and marketing', 'KAN ATS for recruitment and hiring analytics', 'Demonstrated on your own workflows'],
            [['See KAN CRM', '/crm'], ['See KAN ATS', '/ats']]],
        ['fa-cloud', 'Move analytics to the cloud', 'Cloud analytics', 'Secure, scalable and cost-efficient cloud',
            'From strategy and migration to managed infrastructure on Azure, AWS and Google Cloud.',
            ['Cloud consulting and migration', 'Hybrid and multi-cloud solutions', 'DevOps and automation'],
            [['Explore cloud analytics', '/cloudanalytics']]],
    ];

    $services = [
        ['fa-chart-pie',       'Data and analytics',          'Qlik Sense, Power BI and Vizlib dashboards that give every team one version of the truth.', '/bi'],
        ['fa-diagram-project', 'Data integration and quality','Talend and Qlik Replicate pipelines that move and clean data in real time.', '/qlik'],
        ['fa-user-tie',        'IT staffing',                 'Contract, contract-to-hire, offshore and permanent technology talent.', '/staffing'],
        ['fa-cloud',           'Cloud analytics',             'Migration, analytics and managed infrastructure on Azure, AWS and Google Cloud.', '/cloudanalytics'],
        ['fa-people-group',    'HR tech and payroll',         'KAN HRMS automates HR from recruitment to compliance, with payroll as a service.', '/hrms'],
        ['fa-laptop-code',     'Business solutions',          'Custom web, mobile and enterprise applications built around how you work.', '/businessolutions'],
    ];

    $cases = [
        ['Talend',      'Automating data preparation and uploads with Talend',                 '/industrysolution',         'images/dsbuilds.jpg'],
        ['Data lake',   'A unified data lake and BI platform for real-time decisions',         '/industrysolutiondatalake', 'images/delivieringexcellentcustomer.jpg'],
        ['SAP',         'Real-time insights by integrating SAP BW with SAP Analytics Cloud',   '/industrysolutionsapbw',    'images/beautiful-cryptocurrwncy-concept.jpg'],
    ];

    $partners = [
        ['qlikpartner.png', 'Qlik partner'], ['vizlib.png', 'Vizlib'], ['microsoft.png', 'Microsoft'], ['powerbi.png', 'Power BI'], ['hp.png', 'HP'],
        ['cisco.png', 'Cisco'], ['fortinet.png', 'Fortinet'], ['Quikchex-logo.webp', 'Quikchex'], ['poweron.png', 'Power On'],
    ];

    $faqs = [
        ['What services does KAN Infocom offer?', 'KAN Infocom delivers business intelligence and analytics, data integration, Enterprise Data and AI Transformation, cloud analytics, enterprise applications and IT staffing. We also build our own software: KAN CRM, KAN ATS and KAN HRMS.'],
        ['Does KAN Infocom implement Qlik Sense and Power BI?', 'Yes. KAN Infocom is an authorised Qlik partner and has delivered 200+ BI applications and 2,000+ reports on Qlik Sense, Power BI and Vizlib.'],
        ['Can KAN Infocom supply IT staff on contract?', 'Yes. Our staffing practice provides contract, contract-to-hire, permanent and offshore technology professionals.'],
        ['What are KAN CRM and KAN ATS?', 'KAN CRM is our customer relationship management software for leads, deals and marketing. KAN ATS is our applicant tracking system that manages hiring from job post to offer.'],
        ['How do I request a demo?', 'Use the Request a Demo button, email connect@kaninfos.com or call +91 96644 44786. We will arrange a session on your own use case.'],
    ];

    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(function ($f) {
            return ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]];
        }, $faqs),
    ];
@endphp

@verbatim
<style>
.kn{--navy:#191946;--deep:#080820;--red:#ED1C24;--red-deep:#c5121a;--red-soft:#ff8a8e;--violet:#7c6cff;--sky:#4cc9f0;--ink:#14172b;--mute:#5a6178;--line:#e1e4ee;--soft:#f4f5fa;--ok:#0f7b4f;--grad:linear-gradient(100deg,#ff5a5f 0%,#c95be8 52%,#7c6cff 100%);
  font-family:Poppins,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--ink);font-size:1rem;line-height:1.6;background:#fff;-webkit-font-smoothing:antialiased;overflow-x:clip}
.kn *,.kn *::before,.kn *::after{box-sizing:border-box}
.kn-wrap{max-width:1240px;margin:0 auto;padding:0 24px}
:where(.kn) :is(h1,h2,h3){font-family:inherit;margin:0}
:where(.kn) p{margin:0}
:where(.kn) :is(ul,ol){margin:0;padding:0;list-style:none}
:where(.kn) fieldset{border:0;margin:0;padding:0;min-width:0}
.kn a{text-decoration:none}
.kn h2{font-size:clamp(1.9rem,3.4vw,2.9rem);font-weight:600;line-height:1.08;letter-spacing:-.035em;color:var(--navy);text-wrap:balance}
.kn-grad{background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.kn-lead{color:var(--mute);font-size:1.05rem;max-width:56ch;margin-top:12px}
.kn-sec{position:relative;padding:clamp(52px,5.4vw,84px) 0;scroll-margin-top:84px}
.kn-sec--soft{background:var(--soft)}
.kn-head{display:flex;flex-wrap:wrap;align-items:end;justify-content:space-between;gap:16px 32px;margin-bottom:clamp(24px,2.8vw,36px)}
.kn :is(a,button,input,textarea,select):focus-visible{outline:3px solid var(--red-soft);outline-offset:3px}
.kn-btn{position:relative;display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:52px;padding:0 26px;border-radius:99px;font:inherit;font-weight:600;font-size:1rem;border:0;background:var(--red);color:#fff;cursor:pointer;white-space:nowrap;overflow:hidden;transition:transform .25s cubic-bezier(.2,.7,.2,1),box-shadow .25s,background .2s,color .2s}
.kn-btn::before{content:"";position:absolute;inset:0;background:linear-gradient(110deg,transparent 30%,rgb(255 255 255 / .35) 50%,transparent 70%);transform:translateX(-120%);transition:transform .6s}
.kn-btn:hover{color:#fff;transform:translateY(-2px);box-shadow:0 18px 34px -12px rgb(237 28 36 / .75)}
.kn-btn:hover::before{transform:translateX(120%)}
.kn-btn[disabled]{opacity:.7;cursor:progress;transform:none;box-shadow:none}
.kn-btn--glass{background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .3);backdrop-filter:blur(8px)}
.kn-btn--glass:hover{background:#fff;color:var(--navy);box-shadow:0 18px 34px -16px #000}
.kn-btn--navy{background:var(--navy)}
.kn-btn--navy:hover{box-shadow:0 18px 34px -14px rgb(25 25 70 / .85)}
.kn-btn--ghost{background:#fff;color:var(--navy);box-shadow:inset 0 0 0 1.5px var(--line)}
.kn-btn--ghost:hover{color:var(--navy);box-shadow:inset 0 0 0 1.5px var(--navy)}
.kn-btn i{font-size:.85rem;transition:transform .25s}
.kn-btn:hover i.fa-arrow-right{transform:translateX(4px)}

/* reveal on scroll: classes are added by script, so content is visible without JavaScript */
.kn-js [data-rv]{opacity:0;transform:translateY(28px) scale(.985);transition:opacity .8s cubic-bezier(.2,.7,.2,1),transform .8s cubic-bezier(.2,.7,.2,1);transition-delay:calc(var(--d,0) * 90ms)}
.kn-js [data-rv].is-in{opacity:1;transform:none}
/* cursor spotlight */
.kn-spot{position:relative;isolation:isolate}
.kn-spot::after{content:"";position:absolute;inset:0;border-radius:inherit;pointer-events:none;z-index:-1;opacity:0;transition:opacity .3s;background:radial-gradient(360px circle at var(--mx,50%) var(--my,50%),rgb(124 108 255 / .2),transparent 65%)}
.kn-spot:hover::after{opacity:1}

/* ---------- Hero ---------- */
.kn-hero{position:relative;color:#fff;overflow:hidden;padding:clamp(112px,8.6vw,132px) 0 0;background:var(--deep)}
.kn-aurora{position:absolute;inset:0;overflow:hidden;pointer-events:none}
.kn-aurora i{position:absolute;border-radius:50%;filter:blur(90px);opacity:.75;will-change:transform}
.kn-aurora i:nth-child(1){width:560px;height:560px;right:-120px;top:-180px;background:#e0182a;animation:kn-drift 16s ease-in-out infinite alternate}
.kn-aurora i:nth-child(2){width:520px;height:520px;left:-160px;bottom:-220px;background:#5b4bff;animation:kn-drift 20s ease-in-out infinite alternate-reverse}
.kn-aurora i:nth-child(3){width:380px;height:380px;left:42%;top:30%;background:#1b6cff;opacity:.38;animation:kn-drift 24s ease-in-out infinite alternate}
@keyframes kn-drift{0%{transform:translate3d(0,0,0) scale(1)}100%{transform:translate3d(60px,40px,0) scale(1.18)}}
.kn-hero::before{content:"";position:absolute;inset:0;background-image:linear-gradient(rgb(255 255 255 / .05) 1px,transparent 1px),linear-gradient(90deg,rgb(255 255 255 / .05) 1px,transparent 1px);background-size:64px 64px;mask-image:radial-gradient(1000px 620px at 30% 30%,#000,transparent 78%);-webkit-mask-image:radial-gradient(1000px 620px at 30% 30%,#000,transparent 78%)}
.kn-hero-grid{position:relative;display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);gap:clamp(28px,5vw,80px);align-items:center;padding-bottom:clamp(40px,4.6vw,64px)}
.kn-pill{display:inline-flex;align-items:center;gap:10px;padding:7px 16px 7px 12px;border-radius:99px;font-size:.88rem;font-weight:500;color:#fff;background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .2);backdrop-filter:blur(8px);transition:background .2s}
.kn-pill:hover{background:rgb(255 255 255 / .16);color:#fff}
.kn-pill b{font-weight:600}
.kn-pill i{font-size:.7rem;opacity:.8}
.kn-dot{width:9px;height:9px;border-radius:50%;background:#3ddc84;animation:kn-pulse 2s infinite}
@keyframes kn-pulse{0%{box-shadow:0 0 0 0 rgb(61 220 132 / .65)}70%{box-shadow:0 0 0 10px rgb(61 220 132 / 0)}100%{box-shadow:0 0 0 0 rgb(61 220 132 / 0)}}
.kn-hero h1{font-size:clamp(2.5rem,4.9vw,4.4rem);font-weight:600;line-height:1;letter-spacing:-.045em;color:#fff;margin-top:22px}
.kn-hero h1 span{display:block;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent;padding-bottom:.12em}
.kn-hero-lead{font-size:clamp(1.05rem,1.3vw,1.2rem);color:rgb(255 255 255 / .8);max-width:46ch;margin-top:14px}
.kn-hero-cta{display:flex;flex-wrap:wrap;gap:12px;margin-top:30px}
/* tool marquee */
.kn-marquee{position:relative;display:flex;align-items:center;gap:24px;border-top:1px solid rgb(255 255 255 / .12);padding:16px 0;background:rgb(255 255 255 / .03);backdrop-filter:blur(6px)}
.kn-marquee>span{flex:none;padding-left:max(24px,calc((100vw - 1240px) / 2 + 24px));font-size:.86rem;font-weight:600;color:rgb(255 255 255 / .6)}
.kn-track{display:flex;overflow:hidden;flex:1;mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);-webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
.kn-track ul{display:flex;flex:none;gap:12px;padding-right:12px;animation:kn-scroll 34s linear infinite}
.kn-track:hover ul{animation-play-state:paused}
@keyframes kn-scroll{to{transform:translateX(-100%)}}
.kn-track li{display:flex;align-items:center;gap:9px;white-space:nowrap;font-size:.92rem;font-weight:500;color:rgb(255 255 255 / .86);padding:7px 16px;border-radius:99px;box-shadow:inset 0 0 0 1px rgb(255 255 255 / .16)}
.kn-track li i{color:var(--red-soft);font-size:.8rem}

@keyframes kn-float{0%,100%{transform:translate3d(0,0,0)}50%{transform:translate3d(0,-8px,0)}}

/* ---------- About: hero stats ---------- */
.kn-hero h1{font-size:clamp(2.1rem,3.9vw,3.5rem);line-height:1.06}
.kn-hero h1 span{display:inline}
.kn-stats{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.kn-stats li{padding:22px 24px;border-radius:22px;background:linear-gradient(135deg,rgb(255 255 255 / .14),rgb(255 255 255 / .04));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .18),0 30px 60px -30px #000;backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);animation:kn-float 7s ease-in-out infinite;animation-delay:calc(var(--i,0) * -1.7s)}
.kn-stats b{display:block;font-size:clamp(2.2rem,3.6vw,3.2rem);font-weight:600;line-height:1;letter-spacing:-.04em;font-variant-numeric:tabular-nums;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.kn-stats li>span{display:block;margin-top:8px;font-size:.95rem;color:rgb(255 255 255 / .78)}
.kn-track li img{height:18px;width:auto}

/* ---------- Who we are ---------- */
.kn-two{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);gap:clamp(28px,5vw,72px);align-items:center}
.kn-two p+p{margin-top:14px}
.kn-two p{color:var(--mute);font-size:1.03rem}
.kn-two p.kn-strong{color:var(--navy);font-weight:600;font-size:1.12rem}
.kn-ticks{display:grid;gap:10px;margin-top:20px}
.kn-ticks li{display:grid;grid-template-columns:28px minmax(0,1fr);gap:12px;align-items:start;font-size:.98rem}
.kn-ticks i{width:28px;height:28px;border-radius:50%;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:.7rem}
.kn-video{position:relative;display:block;width:100%;aspect-ratio:16/10;border:0;padding:0;border-radius:28px;overflow:hidden;cursor:pointer;background:linear-gradient(135deg,#191946,#2a1f55);box-shadow:0 50px 80px -50px rgb(25 25 70 / .9);transition:transform .4s cubic-bezier(.2,.7,.2,1)}
.kn-video:hover{transform:translateY(-4px) scale(1.01)}
.kn-video img{width:100%;height:100%;object-fit:cover;display:block;opacity:.8;transition:opacity .25s,transform .6s}
.kn-video:hover img{opacity:1;transform:scale(1.05)}
.kn-video span{position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);width:84px;height:84px;border-radius:50%;background:var(--red);color:#fff;display:grid;place-items:center;font-size:1.5rem;box-shadow:0 0 0 14px rgb(255 255 255 / .22);animation:kn-ring 2.4s infinite}
@keyframes kn-ring{0%{box-shadow:0 0 0 0 rgb(255 255 255 / .5)}70%{box-shadow:0 0 0 22px rgb(255 255 255 / 0)}100%{box-shadow:0 0 0 0 rgb(255 255 255 / 0)}}
.kn-video em{position:absolute;left:0;right:0;bottom:0;padding:40px 22px 18px;font-style:normal;font-size:.92rem;font-weight:600;color:#fff;text-align:left;background:linear-gradient(transparent,rgb(8 8 32 / .9))}
.kn-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}

/* ---------- Services ---------- */
.kn-svc{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.kn-svc a{display:flex;flex-direction:column;padding:24px;border-radius:24px;background:#fff;color:var(--ink);box-shadow:inset 0 0 0 1px var(--line);overflow:hidden;transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.kn-svc a::before{content:"";position:absolute;left:0;right:0;top:0;height:5px;background:var(--grad);transform:scaleX(0);transform-origin:left;transition:transform .45s cubic-bezier(.2,.7,.2,1)}
.kn-svc a:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 44px 64px -44px rgb(25 25 70 / .95)}
.kn-svc a:hover::before{transform:none}
.kn-svc a>i{width:52px;height:52px;border-radius:16px;display:grid;place-items:center;background:var(--navy);color:#fff;font-size:1.1rem;margin-bottom:18px;transition:background .3s,transform .3s}
.kn-svc a:hover>i{background:var(--red);transform:rotate(-6deg) scale(1.05)}
.kn-svc h3{font-size:1.14rem;font-weight:600;letter-spacing:-.02em;color:var(--navy);line-height:1.25}
.kn-svc p{color:var(--mute);font-size:.93rem;margin:8px 0 18px}
.kn-svc em{margin-top:auto;font-style:normal;font-weight:600;font-size:.9rem;color:var(--red-deep);display:inline-flex;align-items:center;gap:8px}
.kn-svc em i{font-size:.72rem;transition:transform .25s}
.kn-svc a:hover em i{transform:translateX(5px)}
.kn-svc a.kn-svc-cta{background:var(--grad);box-shadow:none;color:#fff;justify-content:space-between}
.kn-svc a.kn-svc-cta h3,.kn-svc a.kn-svc-cta p,.kn-svc a.kn-svc-cta em{color:#fff}
.kn-svc a.kn-svc-cta::before{display:none}

/* ---------- Dark bands: products, journey ---------- */
.kn-dark{position:relative;overflow:hidden;background:var(--deep);color:#fff}
.kn-dark .kn-aurora i{opacity:.45}
.kn-dark .kn-wrap{position:relative}
.kn-dark h2{color:#fff}
.kn-dark .kn-lead{color:rgb(255 255 255 / .75)}
.kn-prod{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.kn-prod a{display:flex;flex-direction:column;padding:28px;border-radius:26px;color:#fff;background:linear-gradient(135deg,rgb(255 255 255 / .12),rgb(255 255 255 / .03));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .16);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);transition:transform .35s cubic-bezier(.2,.7,.2,1),background .3s,box-shadow .3s}
.kn-prod a:hover{color:#fff;transform:translateY(-6px);background:linear-gradient(135deg,rgb(255 255 255 / .2),rgb(255 255 255 / .07));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .42),0 40px 60px -40px #000}
.kn-prod a>i{width:58px;height:58px;border-radius:18px;display:grid;place-items:center;background:var(--grad);font-size:1.25rem;box-shadow:0 14px 26px -12px rgb(201 91 232 / .9);margin-bottom:22px}
.kn-prod small{font-size:.8rem;font-weight:600;color:var(--red-soft)}
.kn-prod h3{font-size:1.5rem;font-weight:600;letter-spacing:-.03em;color:#fff;margin-top:2px}
.kn-prod p{color:rgb(255 255 255 / .76);font-size:.97rem;margin:10px 0 24px}
.kn-prod em{margin-top:auto;display:flex;align-items:center;justify-content:space-between;padding-top:18px;border-top:1px solid rgb(255 255 255 / .16);font-style:normal;font-weight:600}
.kn-prod em i{width:42px;height:42px;border-radius:50%;display:grid;place-items:center;background:#fff;color:var(--navy);font-size:.85rem;transition:transform .25s,background .25s,color .25s}
.kn-prod a:hover em i{background:var(--red);color:#fff;transform:rotate(-45deg)}

/* ---------- Partners ---------- */
.kn-part{display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr);gap:clamp(24px,4.6vw,64px);align-items:center}
.kn-part ul{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
.kn-part li{height:96px;display:grid;place-items:center;padding:18px;border-radius:20px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .3s,box-shadow .3s}
.kn-part li:hover{transform:translateY(-4px);box-shadow:inset 0 0 0 1px #c9cde0,0 30px 44px -34px rgb(25 25 70 / .9)}
.kn-part img{max-width:100%;max-height:54px;width:auto;height:auto;object-fit:contain}
.kn-part li.kn-part-txt{font-weight:600;color:var(--navy);font-size:1.02rem;text-align:center;line-height:1.3}

/* ---------- Clients ---------- */
.kn-logos{overflow:hidden;margin-top:6px;mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);-webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
.kn-logos ul{display:flex;gap:16px;width:max-content;padding:6px 0;animation:kn-slide 50s linear infinite}
.kn-logos:hover ul{animation-play-state:paused}
.kn-logos li{flex:none;width:190px;height:92px;display:grid;place-items:center;background:#fff;border-radius:20px;padding:18px 22px;box-shadow:inset 0 0 0 1px var(--line)}
.kn-logos img{max-width:100%;max-height:56px;width:auto;height:auto;object-fit:contain}
@keyframes kn-slide{to{transform:translateX(calc(-50% - 8px))}}
.kn-inds{display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin-top:26px}
.kn-inds li{display:flex;align-items:center;gap:10px;padding:10px 20px;border-radius:99px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);font-weight:600;color:var(--navy);font-size:.95rem}
.kn-inds i{color:var(--red);font-size:.85rem}
.kn-center{text-align:center}
.kn-center .kn-lead{margin-left:auto;margin-right:auto}
.kn-more{margin-top:26px}

/* ---------- Offices ---------- */
.kn-off{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.kn-off li{position:relative;padding:28px;border-radius:26px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);overflow:hidden;transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.kn-off li::before{content:"";position:absolute;left:0;right:0;top:0;height:5px;background:linear-gradient(90deg,var(--navy),#2f5fd0)}
.kn-off li:last-child::before{background:linear-gradient(90deg,var(--red),#ff6a5f)}
.kn-off li:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 44px 64px -44px rgb(25 25 70 / .95)}
.kn-off-top{display:flex;align-items:center;justify-content:space-between;gap:12px}
.kn-ico{width:76px;height:76px;border-radius:50%;display:grid;place-items:center;color:var(--navy);background:linear-gradient(160deg,#fff,#eef0fa);box-shadow:0 12px 22px -12px rgb(25 25 70 / .5),inset 0 0 0 1px var(--line)}
.kn-ico svg{width:50px;height:50px;display:block}
.kn-off time{font-size:.86rem;font-weight:600;padding:6px 14px;border-radius:99px;background:var(--soft);color:var(--navy);font-variant-numeric:tabular-nums}
.kn-off small{display:block;font-size:.82rem;font-weight:600;color:var(--red-deep);margin-top:20px}
.kn-off h3{font-size:1.5rem;font-weight:600;letter-spacing:-.03em;color:var(--navy)}
.kn-off p{color:var(--mute);font-size:.96rem;margin-top:8px}

/* ---------- Vision and mission ---------- */
.kn-vm{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.kn-vm article{position:relative;padding:clamp(26px,3vw,40px);border-radius:28px;overflow:hidden}
.kn-vm article:first-child{background:linear-gradient(155deg,#191946,#0b0b26 75%);color:#fff}
.kn-vm article:last-child{background:var(--grad);color:#fff}
.kn-vm i{font-size:1.3rem;width:56px;height:56px;border-radius:18px;display:grid;place-items:center;background:rgb(255 255 255 / .14);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .22);margin-bottom:22px}
.kn-vm small{font-size:.86rem;font-weight:600;opacity:.8}
.kn-vm p{font-size:clamp(1.25rem,2vw,1.6rem);font-weight:500;line-height:1.35;letter-spacing:-.02em;margin-top:6px}

/* ---------- Journey ---------- */
.kn-timenav{display:flex;gap:10px}
.kn-timenav[hidden]{display:none}
.kn-timenav button{width:50px;height:50px;border-radius:50%;border:0;background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .28);color:#fff;font-size:.95rem;cursor:pointer;transition:background .2s,opacity .2s}
.kn-timenav button:hover:not(:disabled){background:var(--red);box-shadow:none}
.kn-timenav button:disabled{opacity:.35;cursor:default}
.kn-time{display:flex;gap:20px;overflow-x:auto;scroll-snap-type:x mandatory;padding:8px 2px 14px;scrollbar-width:thin;scrollbar-color:rgb(255 255 255 / .3) transparent;-webkit-overflow-scrolling:touch}
.kn-time::-webkit-scrollbar{height:6px}
.kn-time::-webkit-scrollbar-thumb{background:rgb(255 255 255 / .3);border-radius:6px}
.kn-time li{position:relative;flex:0 0 280px;scroll-snap-align:start;padding-top:40px;display:flex}
.kn-time li::after{content:"";position:absolute;top:14px;left:0;right:-20px;height:2px;background:linear-gradient(90deg,#ff5a5f,#7c6cff);opacity:.55}
.kn-time li:last-child::after{right:0;background:linear-gradient(90deg,#7c6cff,transparent)}
.kn-time li::before{content:"";position:absolute;z-index:1;top:6px;left:24px;width:18px;height:18px;border-radius:50%;background:#fff;box-shadow:0 0 0 5px rgb(237 28 36 / .7)}
.kn-time div{flex:1;padding:22px;border-radius:22px;background:linear-gradient(135deg,rgb(255 255 255 / .1),rgb(255 255 255 / .03));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .15);transition:transform .3s,box-shadow .3s}
.kn-time li:hover div{transform:translateY(-5px);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .45)}
.kn-time b{display:block;font-size:2.2rem;font-weight:600;line-height:1;letter-spacing:-.04em;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.kn-time h3{font-size:1.1rem;font-weight:600;color:#fff;margin-top:12px}
.kn-time p{font-size:.93rem;color:rgb(255 255 255 / .76);margin-top:6px}

/* ---------- Why ---------- */
.kn-why{display:grid;grid-template-columns:repeat(5,1fr);gap:14px}
.kn-why li{padding:24px 22px;border-radius:24px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.kn-why li:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 40px 60px -44px rgb(25 25 70 / .9)}
.kn-why i{width:50px;height:50px;border-radius:15px;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:1.05rem;margin-bottom:16px}
.kn-why h3{font-size:1.1rem;font-weight:600;color:var(--navy);letter-spacing:-.015em}
.kn-why p{color:var(--mute);font-size:.92rem;margin-top:6px}

/* ---------- FAQ ---------- */
.kn-faq-grid{display:grid;grid-template-columns:minmax(0,380px) minmax(0,1fr);gap:clamp(24px,4.6vw,64px);align-items:start}
.kn-faq{display:grid;gap:10px}
.kn-faq details{border-radius:20px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:box-shadow .25s}
.kn-faq details[open]{box-shadow:inset 0 0 0 1.5px var(--navy),0 30px 44px -36px rgb(25 25 70 / .9)}
.kn-faq summary{list-style:none;display:flex;align-items:center;justify-content:space-between;gap:16px;padding:18px 22px;cursor:pointer;font-weight:600;color:var(--navy);font-size:1.04rem;border-radius:20px}
.kn-faq summary::-webkit-details-marker{display:none}
.kn-faq summary i{flex:none;width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--soft);font-size:.78rem;transition:transform .3s,background .3s,color .3s}
.kn-faq details[open] summary i{transform:rotate(45deg);background:var(--red);color:#fff}
.kn-faq p{padding:0 22px 20px;color:var(--mute);font-size:.98rem;max-width:70ch}

/* ---------- CTA ---------- */
.kn-cta{position:relative;overflow:hidden;border-radius:36px;padding:clamp(34px,5vw,68px);text-align:center;color:#fff;background:var(--deep)}
.kn-cta>*{position:relative}
.kn-cta .kn-aurora{position:absolute}
.kn-cta h2{color:#fff;font-size:clamp(2rem,4vw,3.3rem)}
.kn-cta p{color:rgb(255 255 255 / .8);font-size:1.08rem;max-width:52ch;margin:14px auto 0}
.kn-cta div.kn-hero-cta{justify-content:center}

@media (max-width:1040px){
  .kn-hero-grid,.kn-two,.kn-part,.kn-faq-grid{grid-template-columns:1fr}
  .kn-t1{grid-column:span 12;grid-row:span 1}
  .kn-svc{grid-template-columns:repeat(2,1fr)}
  .kn-prod,.kn-off{grid-template-columns:1fr}
  .kn-why{grid-template-columns:repeat(2,1fr)}
  .kn-stats li{animation:none}
}
@media (max-width:720px){
  .kn-wrap{padding:0 16px}
  .kn-hero{padding-top:104px}
  .kn-aurora i{filter:blur(70px)}
  .kn-aurora i:nth-child(1){width:300px;height:300px;right:-110px;top:-110px;opacity:.6}
  .kn-aurora i:nth-child(2){width:320px;height:320px}
  .kn-aurora i:nth-child(3){display:none}
  .kn-hero-cta .kn-btn{flex:1 1 100%}
  .kn-marquee>span{display:none}
  .kn-stats li{padding:18px}
  .kn-svc,.kn-vm,.kn-why{grid-template-columns:1fr}
  .kn-part ul{grid-template-columns:repeat(2,1fr)}
  .kn-time li{flex-basis:84%}
  .kn-cta{border-radius:26px}
  .kn-head{align-items:start}
}
@media (prefers-reduced-motion:reduce){
  .kn *,.kn *::before,.kn *::after{animation:none!important;transition:none!important}
  .kn-logos ul{flex-wrap:wrap;justify-content:center;width:auto}.kn-logos li[aria-hidden]{display:none}.kn-logos{mask-image:none;-webkit-mask-image:none}
}

/* ================= Home-specific ================= */
/* intro band sits under the hero banner, so it needs no room for the fixed menu */
.kn-hero{padding-top:clamp(48px,5vw,76px)}
.kn-hero h2{font-size:clamp(2.1rem,3.9vw,3.5rem);font-weight:600;line-height:1.06;letter-spacing:-.045em;color:#fff;margin-top:22px}
.kn-hero h2 span{background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.kn-sec--tight{padding:clamp(34px,3.6vw,52px) 0}
.kn-trust{text-align:center;font-weight:600;color:var(--navy);font-size:1.05rem}

/* goal finder */
.kn-goal{display:grid;grid-template-columns:minmax(0,400px) minmax(0,1fr);gap:18px;align-items:stretch}
.kn-goals{display:grid;gap:10px;align-content:start}
.kn-goals button{font:inherit;text-align:left;display:grid;grid-template-columns:46px minmax(0,1fr) 20px;gap:14px;align-items:center;padding:14px 18px 14px 14px;border-radius:20px;border:0;background:#fff;color:var(--ink);box-shadow:inset 0 0 0 1px var(--line);cursor:pointer;transition:transform .3s cubic-bezier(.2,.7,.2,1),box-shadow .3s,background .3s}
.kn-goals button>i:first-child{width:46px;height:46px;border-radius:14px;display:grid;place-items:center;background:var(--soft);color:var(--navy);font-size:1rem;transition:background .3s,color .3s}
.kn-goals button b{font-weight:600;font-size:1.02rem;color:var(--navy);line-height:1.3}
.kn-goals button>i:last-child{font-size:.8rem;color:#b3b8cc;transition:transform .3s,color .3s}
.kn-goals button:hover{transform:translateX(4px);box-shadow:inset 0 0 0 1px var(--navy)}
.kn-goals button[aria-selected="true"]{background:var(--navy);box-shadow:0 26px 40px -26px rgb(25 25 70 / .95);transform:translateX(8px)}
.kn-goals button[aria-selected="true"] b{color:#fff}
.kn-goals button[aria-selected="true"]>i:first-child{background:var(--grad);color:#fff}
.kn-goals button[aria-selected="true"]>i:last-child{color:#fff;transform:translateX(3px)}
.kn-answer{position:relative;overflow:hidden;border-radius:28px;padding:clamp(26px,3.4vw,46px);background:var(--deep);color:#fff;display:flex;flex-direction:column;justify-content:center;min-height:100%}
.kn-answer[hidden]{display:none}
.kn-answer>*{position:relative}
.kn-answer .kn-aurora{position:absolute}
.kn-answer .kn-aurora i{opacity:.55}
.kn-js .kn-answer:not([hidden])>*:not(.kn-aurora){animation:kn-pane .5s cubic-bezier(.2,.7,.2,1) both}
@keyframes kn-pane{from{opacity:0;transform:translateY(14px)}}
.kn-answer small{font-size:.86rem;font-weight:600;color:var(--red-soft)}
.kn-answer h3{font-size:clamp(1.6rem,2.7vw,2.3rem);font-weight:600;letter-spacing:-.035em;line-height:1.12;color:#fff;margin-top:6px;max-width:20ch}
.kn-answer p{color:rgb(255 255 255 / .8);font-size:1.04rem;max-width:54ch;margin-top:12px}
.kn-answer ul{display:grid;gap:9px;margin-top:20px}
.kn-answer li{display:grid;grid-template-columns:26px minmax(0,1fr);gap:12px;align-items:center;font-size:.98rem}
.kn-answer li i{width:26px;height:26px;border-radius:50%;display:grid;place-items:center;background:var(--grad);font-size:.66rem}
.kn-answer .kn-hero-cta{margin-top:26px}

/* services bento (dark) */
.kn-bento{display:grid;grid-template-columns:repeat(4,1fr);grid-auto-rows:minmax(190px,auto);gap:16px}
.kn-bento a{position:relative;isolation:isolate;display:flex;flex-direction:column;padding:24px;border-radius:24px;color:#fff;overflow:hidden;background:linear-gradient(135deg,rgb(255 255 255 / .1),rgb(255 255 255 / .03));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .14);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s,background .3s}
.kn-bento a::after{content:"";position:absolute;inset:0;z-index:-1;opacity:0;transition:opacity .3s;background:radial-gradient(340px circle at var(--mx,50%) var(--my,50%),rgb(255 90 95 / .28),transparent 65%)}
.kn-bento a:hover{color:#fff;transform:translateY(-6px);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .42),0 40px 60px -40px #000}
.kn-bento a:hover::after{opacity:1}
.kn-bento a>i{width:50px;height:50px;border-radius:15px;display:grid;place-items:center;background:rgb(255 255 255 / .1);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .18);font-size:1.05rem;margin-bottom:16px;transition:background .3s,transform .3s}
.kn-bento a:hover>i{background:var(--red);transform:rotate(-6deg) scale(1.05)}
.kn-bento h3{font-size:1.14rem;font-weight:600;letter-spacing:-.02em;color:#fff;line-height:1.25}
.kn-bento p{color:rgb(255 255 255 / .72);font-size:.92rem;margin:8px 0 16px}
.kn-bento em{margin-top:auto;font-style:normal;font-weight:600;font-size:.9rem;color:var(--red-soft);display:inline-flex;align-items:center;gap:8px}
.kn-bento em i{font-size:.72rem;transition:transform .25s}
.kn-bento a:hover em i{transform:translateX(5px)}
.kn-bento a.kn-feat{grid-column:span 2;grid-row:span 2;padding:clamp(26px,3vw,38px);background:linear-gradient(150deg,rgb(237 28 36 / .34),rgb(124 108 255 / .22) 60%,rgb(255 255 255 / .04))}
.kn-feat small{font-size:.82rem;font-weight:600;color:var(--red-soft)}
.kn-bento .kn-feat h3{font-size:clamp(1.6rem,2.6vw,2.2rem);letter-spacing:-.035em;margin-top:4px;line-height:1.1}
.kn-bento .kn-feat p{font-size:1.02rem;max-width:44ch;color:rgb(255 255 255 / .82)}
.kn-chart{margin-top:auto;padding-top:10px}
.kn-chart svg{display:block;width:100%;height:auto;overflow:visible}
.kn-chart .ln{fill:none;stroke:url(#kn-g);stroke-width:3.2;stroke-linecap:round;stroke-linejoin:round;stroke-dasharray:620;stroke-dashoffset:620}
.kn-chart .ar{fill:url(#kn-a);opacity:0}
.kn-chart .pt{fill:#fff;opacity:0}
.is-in .kn-chart .ln,.kn:not(.kn-js) .kn-chart .ln{animation:kn-draw 2.2s .3s cubic-bezier(.3,.7,.2,1) forwards}
.is-in .kn-chart .ar,.kn:not(.kn-js) .kn-chart .ar{animation:kn-fade 1.2s 1.4s forwards}
.is-in .kn-chart .pt,.kn:not(.kn-js) .kn-chart .pt{animation:kn-fade .5s 2.2s forwards}
@keyframes kn-draw{to{stroke-dashoffset:0}}
@keyframes kn-fade{to{opacity:1}}
.kn-bento a.kn-ask{grid-column:span 2;background:var(--grad);box-shadow:none;justify-content:space-between}
.kn-bento a.kn-ask p,.kn-bento a.kn-ask em{color:#fff}

/* product switcher */
.kn-seg{display:flex;gap:6px;padding:6px;border-radius:99px;background:#fff;box-shadow:inset 0 0 0 1px var(--line)}
.kn-seg button{font:inherit;font-size:.95rem;font-weight:600;padding:10px 24px;border-radius:99px;border:0;background:transparent;color:var(--ink);cursor:pointer;transition:background .2s,color .2s,box-shadow .2s}
.kn-seg button[aria-selected="true"]{background:var(--navy);color:#fff;box-shadow:0 10px 18px -10px rgb(25 25 70 / .9)}
.kn-show{display:grid;grid-template-columns:minmax(0,.85fr) minmax(0,1.15fr);gap:clamp(24px,4.6vw,64px);align-items:center}
.kn-show[hidden]{display:none}
.kn-js .kn-show:not([hidden]){animation:kn-pane .5s cubic-bezier(.2,.7,.2,1)}
.kn-show small{font-size:.86rem;font-weight:600;color:var(--red-deep)}
.kn-show h3{font-size:clamp(1.7rem,2.9vw,2.5rem);font-weight:600;letter-spacing:-.035em;line-height:1.1;color:var(--navy);margin-top:6px}
.kn-show p{color:var(--mute);font-size:1.04rem;margin-top:12px}
.kn-show .kn-ticks{margin-top:18px}
.kn-show .kn-hero-cta{margin-top:26px}
.kn-shot{margin:0;border-radius:22px;overflow:hidden;background:#fff;box-shadow:0 60px 90px -50px rgb(25 25 70 / .8),inset 0 0 0 1px var(--line);transform:perspective(1400px) rotateY(-6deg) rotateX(2deg);transition:transform .6s cubic-bezier(.2,.7,.2,1)}
.kn-shot:hover{transform:none}
.kn-shot div{display:flex;gap:7px;padding:12px 16px;background:#eef0f7}
.kn-shot div span{width:11px;height:11px;border-radius:50%;background:#cfd3e2}
.kn-shot div span:first-child{background:#ff6b6b}
.kn-shot img{display:block;width:100%;height:auto}
.kn-also{margin-top:26px;padding:16px 22px;border-radius:18px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px 24px;color:var(--mute)}
.kn-also b{color:var(--navy);font-weight:600}
.kn-also a{font-weight:600;color:var(--red-deep);white-space:nowrap}

/* case studies */
.kn-cases{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.kn-cases a{position:relative;display:flex;flex-direction:column;justify-content:flex-end;min-height:340px;padding:26px;border-radius:26px;overflow:hidden;color:#fff;background:var(--deep);transition:transform .4s cubic-bezier(.2,.7,.2,1),box-shadow .4s}
.kn-cases a:hover{color:#fff;transform:translateY(-6px);box-shadow:0 50px 70px -46px rgb(25 25 70 / .95)}
.kn-cases img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.55;transition:transform .8s cubic-bezier(.2,.7,.2,1),opacity .4s}
.kn-cases a:hover img{transform:scale(1.08);opacity:.4}
.kn-cases a::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgb(8 8 32 / .1) 0%,rgb(8 8 32 / .92) 78%)}
.kn-cases a>*:not(img){position:relative;z-index:1}
.kn-cases span{align-self:flex-start;font-size:.8rem;font-weight:600;padding:5px 13px;border-radius:99px;background:var(--red);margin-bottom:auto}
.kn-cases h3{font-size:1.3rem;font-weight:600;letter-spacing:-.02em;line-height:1.25;color:#fff}
.kn-cases em{margin-top:14px;font-style:normal;font-weight:600;font-size:.92rem;display:inline-flex;align-items:center;gap:8px;color:var(--red-soft)}
.kn-cases em i{font-size:.72rem;transition:transform .25s}
.kn-cases a:hover em i{transform:translateX(5px)}

/* about row */
.kn-places{display:grid;gap:12px}
.kn-places li{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:4px 16px;align-items:center;padding:18px 22px;border-radius:20px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);transition:transform .3s,box-shadow .3s}
.kn-places li:hover{transform:translateX(6px);box-shadow:inset 0 0 0 1px var(--navy)}
.kn-places b{font-weight:600;color:var(--navy);font-size:1.12rem}
.kn-places span{grid-column:1;color:var(--mute);font-size:.92rem}
.kn-places time{grid-row:1 / span 2;grid-column:2;font-size:.88rem;font-weight:600;padding:6px 14px;border-radius:99px;background:var(--soft);color:var(--navy);font-variant-numeric:tabular-nums}

/* partner logos, large and moving */
.kn-plogos{overflow:hidden;mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);-webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
.kn-plogos ul{display:flex;gap:18px;width:max-content;padding:6px 0;animation:kn-slide 40s linear infinite reverse}
.kn-plogos:hover ul{animation-play-state:paused}
.kn-plogos li{flex:none;width:230px;height:120px;display:grid;place-items:center;background:#fff;border-radius:22px;padding:22px 28px;box-shadow:inset 0 0 0 1px var(--line)}
.kn-plogos img{max-width:100%;max-height:74px;width:auto;height:auto;object-fit:contain}

@media (max-width:1040px){
  .kn-goal,.kn-show{grid-template-columns:1fr}
  .kn-goals button[aria-selected="true"],.kn-goals button:hover{transform:none}
  .kn-bento{grid-template-columns:repeat(2,1fr)}
  .kn-cases{grid-template-columns:1fr}
  .kn-cases a{min-height:260px}
  .kn-shot{transform:none}
}
@media (max-width:720px){
  .kn-bento{grid-template-columns:1fr;grid-auto-rows:auto}
  .kn-bento a.kn-feat,.kn-bento a.kn-ask{grid-column:auto;grid-row:auto}
  .kn-goals{grid-auto-flow:column;grid-auto-columns:minmax(230px,78%);overflow-x:auto;scroll-snap-type:x mandatory;padding-bottom:6px;scrollbar-width:none}
  .kn-goals::-webkit-scrollbar{display:none}
  .kn-goals button{scroll-snap-align:start}
  .kn-seg{width:100%}
  .kn-seg button{flex:1;padding:10px 8px}
  .kn-plogos li{width:170px;height:96px;padding:16px 20px}
  .kn-plogos img{max-height:58px}
}
@media (prefers-reduced-motion:reduce){
  .kn-plogos ul{flex-wrap:wrap;justify-content:center;width:auto}.kn-plogos li[aria-hidden]{display:none}.kn-plogos{mask-image:none;-webkit-mask-image:none}
  .kn-chart .ln{stroke-dashoffset:0}.kn-chart .ar,.kn-chart .pt{opacity:1}
}
</style>
@endverbatim

<div class="kn" id="kn-root">

  {{-- ================= INTRO AND NUMBERS ================= --}}
  <section class="kn-hero" id="kn-intro">
    <div class="kn-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="kn-wrap kn-hero-grid">
      <div>
        <span class="kn-pill"><span class="kn-dot"></span> Authorised Qlik partner since 2019</span>
        <h2>The Data, Analytics and Technology Partner <span>behind 50+ enterprises</span></h2>
        <p class="kn-hero-lead">From Qlik, Power BI and Tabeau dashboarding to Talend-powered data integration, from modern cloud or cloud data platforms like Azure, AWS, GCP, Snowflake and Databricks to IT staffing solutions and our own CRM and ATS platforms, KAN brings everything together under one roof. One accountable technology partner. From raw data to intelligent insights, and from technology to measurable business outcomes.</p>
        <div class="kn-hero-cta">
          <a class="kn-btn" href="{{ url('/contact') }}">Request a demo <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <a class="kn-btn kn-btn--glass" href="#kn-start">Find your starting point</a>
        </div>
      </div>
      <ul class="kn-stats" aria-label="KAN Infocom in numbers">
        @foreach ($stats as $s)
        <li style="--i:{{ $loop->index }}"><b><span data-kn-count="{{ $s[0] }}">{{ $s[0] }}</span>+</b><span>{{ $s[1] }}</span></li>
        @endforeach
      </ul>
    </div>
    <div class="kn-marquee">
      <span>What we work with</span>
      <div class="kn-track">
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

  {{-- ================= CLIENTS ================= --}}
  <section class="kn-sec kn-sec--tight" id="kn-clients">
    <div class="kn-wrap"><p class="kn-trust">Trusted by leading banks, insurers, manufacturers and pharma companies</p></div>
    <div class="kn-logos" style="margin-top:20px">
      <ul>
        @foreach ([false, true] as $copy)
        @foreach ($clients as $c)
        <li @if ($copy) aria-hidden="true" @endif><img src="{{ asset('ourclientimages/' . $c[0]) }}" alt="{{ $copy ? '' : $c[1] }}" loading="lazy" decoding="async"></li>
        @endforeach
        @endforeach
      </ul>
    </div>
  </section>

  {{-- ================= GOAL FINDER ================= --}}
  <section class="kn-sec kn-sec--soft" id="kn-start">
    <div class="kn-wrap">
      <div class="kn-head" data-rv>
        <div>
          <h2>What would you like <span class="kn-grad">to solve?</span></h2>
          <p class="kn-lead">Pick the goal closest to yours and we will point you to the right service, product or team.</p>
        </div>
      </div>
      <div class="kn-goal" data-rv>
        <div class="kn-goals" role="tablist" aria-label="Business goals" aria-orientation="vertical">
          @foreach ($goals as $g)
          <button type="button" role="tab" id="kn-goal-{{ $loop->iteration }}" aria-controls="kn-answer-{{ $loop->iteration }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">
            <i class="fa-solid {{ $g[0] }}" aria-hidden="true"></i><b>{{ $g[1] }}</b><i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
          </button>
          @endforeach
        </div>
        <div>
          @foreach ($goals as $g)
          <div class="kn-answer" role="tabpanel" id="kn-answer-{{ $loop->iteration }}" aria-labelledby="kn-goal-{{ $loop->iteration }}" tabindex="0" @if (! $loop->first) hidden @endif>
            <div class="kn-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
            <small>{{ $g[2] }}</small>
            <h3>{{ $g[3] }}</h3>
            <p>{{ $g[4] }}</p>
            <ul>
              @foreach ($g[5] as $point)
              <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>{{ $point }}</span></li>
              @endforeach
            </ul>
            <div class="kn-hero-cta">
              @foreach ($g[6] as $link)
              <a class="kn-btn {{ $loop->first ? '' : 'kn-btn--glass' }}" href="{{ url($link[1]) }}">{{ $link[0] }} @if ($loop->first)<i class="fa-solid fa-arrow-right" aria-hidden="true"></i>@endif</a>
              @endforeach
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  {{-- ================= SERVICES ================= --}}
  <section class="kn-sec kn-dark" id="kn-services">
    <div class="kn-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="kn-wrap">
      <div class="kn-head" data-rv>
        <div>
          <h2>Everything between raw data and <span class="kn-grad">real results</span></h2>
          <p class="kn-lead">Analytics, data, cloud, applications and people from one partner.</p>
        </div>
      </div>
      <div class="kn-bento">
        <a class="kn-feat" href="{{ url('/enterprise-data-ai-transformation') }}" data-rv>
          <small>Featured programme</small>
          <h3>Enterprise Data and AI Transformation</h3>
          <p>Move from legacy warehouses and nightly batch jobs to a governed, real-time platform that analytics, machine learning and AI agents can rely on.</p>
          <div class="kn-chart" aria-hidden="true">
            <svg viewBox="0 0 420 150">
              <defs>
                <linearGradient id="kn-g" x1="0" x2="1"><stop offset="0" stop-color="#ff8a8e"/><stop offset="1" stop-color="#b8aeff"/></linearGradient>
                <linearGradient id="kn-a" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#7c6cff" stop-opacity=".5"/><stop offset="1" stop-color="#7c6cff" stop-opacity="0"/></linearGradient>
              </defs>
              <g stroke="rgba(255,255,255,.12)"><path d="M0 30h420M0 75h420M0 120h420"/></g>
              <path class="ar" d="M4 126C60 118 80 88 130 92s60 24 110 4 70-64 172-84V148H4z"/>
              <path class="ln" d="M4 126C60 118 80 88 130 92s60 24 110 4 70-64 172-84"/>
              <circle class="pt" cx="412" cy="12" r="6"/>
            </svg>
          </div>
          <em>Explore the programme <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></em>
        </a>
        @foreach ($services as $s)
        <a href="{{ url($s[3]) }}" data-rv style="--d:{{ $loop->index % 3 }}">
          <i class="fa-solid {{ $s[0] }}" aria-hidden="true"></i>
          <h3>{{ $s[1] }}</h3>
          <p>{{ $s[2] }}</p>
          <em>Explore <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></em>
        </a>
        @endforeach
        <a class="kn-ask" href="{{ url('/contact') }}" data-rv style="--d:2">
          <div><h3>Not sure where to start?</h3><p>Tell us your goal and we will point you to the right team.</p></div>
          <em>Talk to us <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></em>
        </a>
      </div>
    </div>
  </section>

  {{-- ================= PRODUCTS ================= --}}
  <section class="kn-sec kn-sec--soft" id="kn-products">
    <div class="kn-wrap">
      <div class="kn-head" data-rv>
        <div>
          <h2>Software we build and <span class="kn-grad">run ourselves</span></h2>
          <p class="kn-lead">Two platforms from KAN, demonstrated on your own workflows.</p>
        </div>
        <div class="kn-seg" role="tablist" aria-label="KAN products">
          <button type="button" role="tab" id="kn-ptab-1" aria-controls="kn-prod-1" aria-selected="true">KAN CRM</button>
          <button type="button" role="tab" id="kn-ptab-2" aria-controls="kn-prod-2" aria-selected="false">KAN ATS</button>
        </div>
      </div>
      <div class="kn-show" role="tabpanel" id="kn-prod-1" aria-labelledby="kn-ptab-1" tabindex="0">
        <div>
          <small>Customer relationship management</small>
          <h3>Build stronger relationships. Drive real growth.</h3>
          <p>One workspace for customer information, sales opportunities, business activities and marketing.</p>
          <ul class="kn-ticks">
            <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Accounts, contacts, leads and deals in one place</span></li>
            <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Sales forecasting and team performance</span></li>
            <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Campaigns, automation and segmentation</span></li>
          </ul>
          <div class="kn-hero-cta"><a class="kn-btn" href="{{ url('/crm') }}">Explore KAN CRM <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a><a class="kn-btn kn-btn--ghost" href="{{ url('/contact') }}">Request a demo</a></div>
        </div>
        <figure class="kn-shot"><div aria-hidden="true"><span></span><span></span><span></span></div><img src="{{ asset('images/products/kan-crm-overview.webp') }}" alt="KAN CRM dashboard with customers, leads, deals and sales pipeline" width="961" height="640" loading="lazy" decoding="async"></figure>
      </div>
      <div class="kn-show" role="tabpanel" id="kn-prod-2" aria-labelledby="kn-ptab-2" tabindex="0" hidden>
        <div>
          <small>Global HR platform</small>
          <h3>Unify talent. Power possibilities.</h3>
          <p>An enterprise applicant tracking system to streamline recruitment, coordinate teams and track hiring progress in one connected workspace.</p>
          <ul class="kn-ticks">
            <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Jobs, candidate pipeline and reports</span></li>
            <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Recruiter governance and role-based access</span></li>
            <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>External partners and a talent marketplace</span></li>
          </ul>
          <div class="kn-hero-cta"><a class="kn-btn" href="{{ url('/ats') }}">Explore KAN ATS <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a><a class="kn-btn kn-btn--ghost" href="{{ url('/contact') }}">Request a demo</a></div>
        </div>
        <figure class="kn-shot"><div aria-hidden="true"><span></span><span></span><span></span></div><img src="{{ asset('images/products/kan-ats-hiring-workspace.webp') }}" alt="KAN ATS hiring workspace with open jobs, pipeline, interviews and hires" width="863" height="547" loading="lazy" decoding="async"></figure>
      </div>
      <p class="kn-also"><span><b>Also from KAN:</b> KAN HRMS for recruitment, attendance, payroll and compliance.</span><a href="{{ url('/hrms') }}">See KAN HRMS <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></p>
    </div>
  </section>

  {{-- ================= CASE STUDIES ================= --}}
  <section class="kn-sec" id="kn-cases">
    <div class="kn-wrap">
      <div class="kn-head" data-rv>
        <div>
          <h2>Proof, not <span class="kn-grad">promises</span></h2>
          <p class="kn-lead">How we solved real data problems for finance and banking clients.</p>
        </div>
        <a class="kn-btn kn-btn--ghost" href="{{ url('/industrysolutionmain') }}">All case studies <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
      </div>
      <div class="kn-cases">
        @foreach ($cases as $c)
        <a href="{{ url($c[2]) }}" data-rv style="--d:{{ $loop->index }}">
          <img src="{{ asset($c[3]) }}" alt="" loading="lazy" decoding="async" width="800" height="500">
          <span>{{ $c[0] }}</span>
          <h3>{{ $c[1] }}</h3>
          <em>Read the case study <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></em>
        </a>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ================= ABOUT ================= --}}
  <section class="kn-sec kn-sec--soft" id="kn-about">
    <div class="kn-wrap kn-two">
      <div data-rv>
        <h2>One partner instead of <span class="kn-grad">five vendors</span></h2>
        <p style="margin-top:18px">Since 2018, KAN Infocom has helped enterprises turn scattered data into decisions. Our consultants design the solution, our engineers build it, and our support team stays after go-live.</p>
        <ul class="kn-ticks">
          <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Authorised partner of Qlik, Vizlib, Microsoft and HP</span></li>
          <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Onshore and offshore delivery from Navi Mumbai</span></li>
          <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Round-the-clock support after go-live</span></li>
        </ul>
        <div class="kn-hero-cta" style="margin-top:26px">
          <a class="kn-btn kn-btn--navy" href="{{ url('/about') }}">About KAN Infocom <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <a class="kn-btn kn-btn--ghost" href="{{ url('/career') }}">Careers</a>
        </div>
      </div>
      <ul class="kn-places" data-rv style="--d:1">
        <li><b>Mumbai, India</b><span>Headquarters and global delivery centre</span><time data-tz="Asia/Kolkata"></time></li>
        <li><b>Dubai, UAE</b><span>Serving the Middle East, Europe and Africa</span><time data-tz="Asia/Dubai"></time></li>
        <li><b>Sheridan, USA</b><span>Serving the United States and Canada</span><time data-tz="America/Denver"></time></li>
      </ul>
    </div>
  </section>

  {{-- ================= PARTNERS ================= --}}
  <section class="kn-sec kn-sec--tight" id="kn-partners">
    <div class="kn-wrap kn-center" data-rv>
      <h2>Backed by the platforms you <span class="kn-grad">already trust</span></h2>
    </div>
    <div class="kn-plogos" style="margin-top:26px">
      <ul>
        @foreach ([false, true] as $copy)
        @foreach ($partners as $p)
        <li @if ($copy) aria-hidden="true" @endif><img src="{{ asset('ourpartnerimages/' . $p[0]) }}" alt="{{ $copy ? '' : $p[1] }}" loading="lazy" decoding="async" onerror="this.parentNode.remove()"></li>
        @endforeach
        @endforeach
      </ul>
    </div>
  </section>

  {{-- ================= FAQ ================= --}}
  <section class="kn-sec kn-sec--soft" id="kn-faq">
    <div class="kn-wrap kn-faq-grid">
      <div data-rv>
        <h2>Questions we <span class="kn-grad">hear most</span></h2>
        <p class="kn-lead">Short answers before you get in touch.</p>
      </div>
      <div class="kn-faq" data-rv style="--d:1">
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
  <section class="kn-sec">
    <div class="kn-wrap">
      <div class="kn-cta" data-rv>
        <div class="kn-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
        <h2>Tell us where your <span class="kn-grad">data hurts</span></h2>
        <p>Share your goal or your problem. We will bring the right people and technology to solve it.</p>
        <div class="kn-hero-cta">
          <a class="kn-btn" href="{{ url('/contact') }}">Request a demo <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <a class="kn-btn kn-btn--glass" href="{{ url('/industrysolutionmain') }}">See our work</a>
        </div>
      </div>
    </div>
  </section>

</div>

<script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>

@verbatim
<script>
(function () {
  var root = document.getElementById('kn-root'); if (!root) return;
  root.classList.add('kn-js');
  var $ = function (s) { return [].slice.call(root.querySelectorAll(s)); };
  var calm = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* video: the YouTube player loads only when clicked */
  $('[data-kn-video]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var f = document.createElement('iframe');
      f.src = 'https://www.youtube-nocookie.com/embed/' + btn.getAttribute('data-kn-video') + '?autoplay=1&rel=0';
      f.title = 'KAN Infocom story video';
      f.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
      f.allowFullscreen = true;
      btn.innerHTML = ''; btn.appendChild(f);
    }, { once: true });
  });

  /* cursor spotlight on cards */
  $('.kn-spot').forEach(function (el) {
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
  $('.kn-bento a').forEach(function (el) {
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
  var track = document.getElementById('kn-none'), nav = root.querySelector('.kn-timenav');
  if (track && nav) {
    var btns = nav.querySelectorAll('button');
    var sync = function () {
      btns[0].disabled = track.scrollLeft < 8;
      btns[1].disabled = track.scrollLeft + track.clientWidth > track.scrollWidth - 8;
    };
    [].forEach.call(btns, function (b) {
      b.addEventListener('click', function () {
        var card = track.querySelector('li'), step = card ? card.offsetWidth + 20 : 300;
        track.scrollBy({ left: step * parseInt(b.getAttribute('data-kn-time'), 10), behavior: calm ? 'auto' : 'smooth' });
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
      var el = e.target, end = parseInt(el.getAttribute('data-kn-count'), 10), t0 = null;
      function step(t) {
        if (!t0) t0 = t; var p = Math.min((t - t0) / 1500, 1);
        el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step);
      }
      el.textContent = '0'; requestAnimationFrame(step);
    });
  }, { threshold: 0.6 });
  $('[data-kn-count]').forEach(function (el) { counts.observe(el); });
})();
</script>
@endverbatim
