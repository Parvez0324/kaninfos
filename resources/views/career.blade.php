@extends('layouts.app')

@section('title', 'Careers at KAN Infocom | Open Roles in India, UAE and Remote')
@section('meta_description', 'Open roles at KAN Infocom in engineering, sales and HR. See current openings in Navi Mumbai, Dubai and remote, and apply online with your resume.')

@section('content')

@include('includes.header')

@php
    /*
     | Open roles. To add, change or remove a role, edit this list only:
     | the hero, the role cards, the filter and the form dropdown all read from it.
     | 'key' is the value saved with the application, so keep existing keys unchanged.
     */
    $jobs = [
        [
            'key'      => 'frontend_developer',
            'title'    => 'Senior Frontend Developer',
            'location' => 'Navi Mumbai, India',
            'team'     => 'Engineering',
            'icon'     => 'fa-code',
            'summary'  => 'We are looking for an experienced Frontend Developer to build and maintain high-quality user interfaces for our flagship products using modern web technologies.',
        ],
        [
            'key'      => 'business_dev_manager',
            'title'    => 'Business Development Manager',
            'location' => 'Dubai, UAE',
            'team'     => 'Sales',
            'icon'     => 'fa-handshake',
            'summary'  => 'Drive our growth in the EMEA region by identifying new business opportunities and building strong, long-lasting client relationships.',
        ],
        [
            'key'      => 'hr_specialist',
            'title'    => 'HR & Talent Acquisition Specialist',
            'location' => 'Remote',
            'team'     => 'Human Resources',
            'icon'     => 'fa-user-group',
            'summary'  => 'Help us find and nurture the best talent. You will be responsible for the full recruitment lifecycle and helping to shape our company culture.',
        ],
    ];
    $teams = array_values(array_unique(array_column($jobs, 'team')));
    $roleCount = count($jobs) . (count($jobs) === 1 ? ' open role' : ' open roles');

    /* Tools shown in the moving strip under the hero. */
    $tools = ['Qlik Sense', 'Talend', 'Qlik Replicate', 'Vizlib', 'SAP BW/4HANA', 'SAP Analytics Cloud', 'Azure Synapse', 'AWS', 'Power BI', 'Laravel'];
@endphp

@verbatim
<style>
.kr{--navy:#191946;--deep:#080820;--red:#ED1C24;--red-deep:#c5121a;--red-soft:#ff8a8e;--violet:#7c6cff;--sky:#4cc9f0;--ink:#14172b;--mute:#5a6178;--line:#e1e4ee;--soft:#f4f5fa;--ok:#0f7b4f;--grad:linear-gradient(100deg,#ff5a5f 0%,#c95be8 52%,#7c6cff 100%);
  margin:0 calc(var(--bs-gutter-x,1.5rem) * -.5);font-family:Poppins,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--ink);font-size:1rem;line-height:1.6;background:#fff;-webkit-font-smoothing:antialiased;overflow-x:clip}
.kr *,.kr *::before,.kr *::after{box-sizing:border-box}
.kr-wrap{max-width:1240px;margin:0 auto;padding:0 24px}
:where(.kr) :is(h1,h2,h3){font-family:inherit;margin:0}
:where(.kr) p{margin:0}
:where(.kr) :is(ul,ol){margin:0;padding:0;list-style:none}
:where(.kr) fieldset{border:0;margin:0;padding:0;min-width:0}
.kr a{text-decoration:none}
.kr h2{font-size:clamp(1.9rem,3.4vw,2.9rem);font-weight:600;line-height:1.08;letter-spacing:-.035em;color:var(--navy);text-wrap:balance}
.kr-grad{background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent}
.kr-lead{color:var(--mute);font-size:1.05rem;max-width:56ch;margin-top:12px}
.kr-sec{position:relative;padding:clamp(52px,5.4vw,84px) 0;scroll-margin-top:84px}
.kr-sec--soft{background:var(--soft)}
.kr-head{display:flex;flex-wrap:wrap;align-items:end;justify-content:space-between;gap:16px 32px;margin-bottom:clamp(24px,2.8vw,36px)}
.kr :is(a,button,input,textarea,select):focus-visible{outline:3px solid var(--red-soft);outline-offset:3px}
.kr-btn{position:relative;display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:52px;padding:0 26px;border-radius:99px;font:inherit;font-weight:600;font-size:1rem;border:0;background:var(--red);color:#fff;cursor:pointer;white-space:nowrap;overflow:hidden;transition:transform .25s cubic-bezier(.2,.7,.2,1),box-shadow .25s,background .2s,color .2s}
.kr-btn::before{content:"";position:absolute;inset:0;background:linear-gradient(110deg,transparent 30%,rgb(255 255 255 / .35) 50%,transparent 70%);transform:translateX(-120%);transition:transform .6s}
.kr-btn:hover{color:#fff;transform:translateY(-2px);box-shadow:0 18px 34px -12px rgb(237 28 36 / .75)}
.kr-btn:hover::before{transform:translateX(120%)}
.kr-btn[disabled]{opacity:.7;cursor:progress;transform:none;box-shadow:none}
.kr-btn--glass{background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .3);backdrop-filter:blur(8px)}
.kr-btn--glass:hover{background:#fff;color:var(--navy);box-shadow:0 18px 34px -16px #000}
.kr-btn--navy{background:var(--navy)}
.kr-btn--navy:hover{box-shadow:0 18px 34px -14px rgb(25 25 70 / .85)}
.kr-btn--ghost{background:#fff;color:var(--navy);box-shadow:inset 0 0 0 1.5px var(--line)}
.kr-btn--ghost:hover{color:var(--navy);box-shadow:inset 0 0 0 1.5px var(--navy)}
.kr-btn i{font-size:.85rem;transition:transform .25s}
.kr-btn:hover i.fa-arrow-right{transform:translateX(4px)}

/* reveal on scroll: classes are added by script, so content is visible without JavaScript */
.kr-js [data-rv]{opacity:0;transform:translateY(28px) scale(.985);transition:opacity .8s cubic-bezier(.2,.7,.2,1),transform .8s cubic-bezier(.2,.7,.2,1);transition-delay:calc(var(--d,0) * 90ms)}
.kr-js [data-rv].is-in{opacity:1;transform:none}
/* cursor spotlight */
.kr-spot{position:relative;isolation:isolate}
.kr-spot::after{content:"";position:absolute;inset:0;border-radius:inherit;pointer-events:none;z-index:-1;opacity:0;transition:opacity .3s;background:radial-gradient(360px circle at var(--mx,50%) var(--my,50%),rgb(124 108 255 / .2),transparent 65%)}
.kr-spot:hover::after{opacity:1}

/* ---------- Hero ---------- */
.kr-hero{position:relative;color:#fff;overflow:hidden;padding:clamp(112px,8.6vw,132px) 0 0;background:var(--deep)}
.kr-aurora{position:absolute;inset:0;overflow:hidden;pointer-events:none}
.kr-aurora i{position:absolute;border-radius:50%;filter:blur(90px);opacity:.75;will-change:transform}
.kr-aurora i:nth-child(1){width:560px;height:560px;right:-120px;top:-180px;background:#e0182a;animation:kr-drift 16s ease-in-out infinite alternate}
.kr-aurora i:nth-child(2){width:520px;height:520px;left:-160px;bottom:-220px;background:#5b4bff;animation:kr-drift 20s ease-in-out infinite alternate-reverse}
.kr-aurora i:nth-child(3){width:380px;height:380px;left:42%;top:30%;background:#1b6cff;opacity:.38;animation:kr-drift 24s ease-in-out infinite alternate}
@keyframes kr-drift{0%{transform:translate3d(0,0,0) scale(1)}100%{transform:translate3d(60px,40px,0) scale(1.18)}}
.kr-hero::before{content:"";position:absolute;inset:0;background-image:linear-gradient(rgb(255 255 255 / .05) 1px,transparent 1px),linear-gradient(90deg,rgb(255 255 255 / .05) 1px,transparent 1px);background-size:64px 64px;mask-image:radial-gradient(1000px 620px at 30% 30%,#000,transparent 78%);-webkit-mask-image:radial-gradient(1000px 620px at 30% 30%,#000,transparent 78%)}
.kr-hero-grid{position:relative;display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);gap:clamp(28px,5vw,80px);align-items:center;padding-bottom:clamp(40px,4.6vw,64px)}
.kr-pill{display:inline-flex;align-items:center;gap:10px;padding:7px 16px 7px 12px;border-radius:99px;font-size:.88rem;font-weight:500;color:#fff;background:rgb(255 255 255 / .08);box-shadow:inset 0 0 0 1px rgb(255 255 255 / .2);backdrop-filter:blur(8px);transition:background .2s}
.kr-pill:hover{background:rgb(255 255 255 / .16);color:#fff}
.kr-pill b{font-weight:600}
.kr-pill i{font-size:.7rem;opacity:.8}
.kr-dot{width:9px;height:9px;border-radius:50%;background:#3ddc84;animation:kr-pulse 2s infinite}
@keyframes kr-pulse{0%{box-shadow:0 0 0 0 rgb(61 220 132 / .65)}70%{box-shadow:0 0 0 10px rgb(61 220 132 / 0)}100%{box-shadow:0 0 0 0 rgb(61 220 132 / 0)}}
.kr-hero h1{font-size:clamp(2.5rem,4.9vw,4.4rem);font-weight:600;line-height:1;letter-spacing:-.045em;color:#fff;margin-top:22px}
.kr-hero h1 span{display:block;background:var(--grad);-webkit-background-clip:text;background-clip:text;color:transparent;padding-bottom:.12em}
.kr-hero-lead{font-size:clamp(1.05rem,1.3vw,1.2rem);color:rgb(255 255 255 / .8);max-width:46ch;margin-top:14px}
.kr-hero-cta{display:flex;flex-wrap:wrap;gap:12px;margin-top:30px}
/* floating role cards */
.kr-stack{position:relative;display:grid;gap:14px;perspective:1200px}
.kr-stack-in{display:grid;gap:14px;transform:rotateX(var(--rx,0deg)) rotateY(var(--ry,-8deg));transform-style:preserve-3d;transition:transform .35s cubic-bezier(.2,.7,.2,1)}
.kr-role{position:relative;display:grid;grid-template-columns:54px minmax(0,1fr) 40px;gap:16px;align-items:center;padding:18px 20px;border-radius:22px;color:#fff;background:linear-gradient(135deg,rgb(255 255 255 / .14),rgb(255 255 255 / .04));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .18),0 30px 60px -30px #000;backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);margin-left:calc(var(--i,0) * 26px);margin-right:calc((2 - var(--i,0)) * 26px);animation:kr-float 7s ease-in-out infinite;animation-delay:calc(var(--i,0) * -2.2s);transition:background .25s,box-shadow .25s}
@keyframes kr-float{0%,100%{transform:translate3d(0,0,0)}50%{transform:translate3d(0,-9px,24px)}}
.kr-role:hover{color:#fff;background:linear-gradient(135deg,rgb(255 255 255 / .26),rgb(255 255 255 / .1));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .5),0 30px 60px -24px #000}
.kr-role>i:first-child{width:54px;height:54px;border-radius:16px;display:grid;place-items:center;background:var(--grad);font-size:1.15rem;box-shadow:0 12px 24px -10px rgb(201 91 232 / .9)}
.kr-role small{display:block;font-size:.78rem;font-weight:600;color:var(--red-soft)}
.kr-role b{display:block;font-weight:600;font-size:1.12rem;line-height:1.25;letter-spacing:-.015em}
.kr-role span{display:block;font-size:.88rem;color:rgb(255 255 255 / .7);margin-top:2px}
.kr-role>i:last-child{width:40px;height:40px;border-radius:50%;display:grid;place-items:center;background:#fff;color:var(--navy);font-size:.85rem;transition:transform .25s,background .25s,color .25s}
.kr-role:hover>i:last-child{background:var(--red);color:#fff;transform:rotate(-45deg)}
/* tool marquee */
.kr-marquee{position:relative;display:flex;align-items:center;gap:24px;border-top:1px solid rgb(255 255 255 / .12);padding:16px 0;background:rgb(255 255 255 / .03);backdrop-filter:blur(6px)}
.kr-marquee>span{flex:none;padding-left:max(24px,calc((100vw - 1240px) / 2 + 24px));font-size:.86rem;font-weight:600;color:rgb(255 255 255 / .6)}
.kr-track{display:flex;overflow:hidden;flex:1;mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent);-webkit-mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)}
.kr-track ul{display:flex;flex:none;gap:12px;padding-right:12px;animation:kr-scroll 34s linear infinite}
.kr-track:hover ul{animation-play-state:paused}
@keyframes kr-scroll{to{transform:translateX(-100%)}}
.kr-track li{display:flex;align-items:center;gap:9px;white-space:nowrap;font-size:.92rem;font-weight:500;color:rgb(255 255 255 / .86);padding:7px 16px;border-radius:99px;box-shadow:inset 0 0 0 1px rgb(255 255 255 / .16)}
.kr-track li i{color:var(--red-soft);font-size:.8rem}

/* ---------- Bento ---------- */
.kr-bento{display:grid;grid-template-columns:repeat(12,1fr);grid-auto-rows:minmax(170px,auto);gap:16px}
.kr-tile{border-radius:26px;padding:clamp(22px,2.4vw,30px);background:#fff;box-shadow:inset 0 0 0 1px var(--line);overflow:hidden;display:flex;flex-direction:column;transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s}
.kr-tile:hover{transform:translateY(-5px);box-shadow:inset 0 0 0 1px #c9cde0,0 40px 60px -44px rgb(25 25 70 / .9)}
.kr-tile h3{font-size:1.35rem;font-weight:600;letter-spacing:-.025em;color:var(--navy)}
.kr-tile p{color:var(--mute);font-size:.97rem;margin-top:6px;max-width:42ch}
.kr-t1{grid-column:span 5;grid-row:span 2;background:linear-gradient(155deg,#191946,#0b0b26 70%);box-shadow:none;color:#fff}
.kr-t1 h3{color:#fff;font-size:1.7rem}
.kr-t1 p{color:rgb(255 255 255 / .75)}
.kr-t1::after{background:radial-gradient(420px circle at var(--mx,50%) var(--my,50%),rgb(237 28 36 / .3),transparent 65%)}
.kr-t2{grid-column:span 4}
.kr-t3{grid-column:span 3}
.kr-t4{grid-column:span 4}
.kr-t5{grid-column:span 3;background:var(--grad);box-shadow:none;color:#fff;justify-content:space-between}
.kr-t5 h3{color:#fff}
.kr-t5 p{color:rgb(255 255 255 / .88)}
.kr-t5 a{display:inline-flex;align-items:center;gap:10px;margin-top:14px;font-weight:600;color:#fff}
.kr-t5 a i{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:#fff;color:var(--navy);font-size:.8rem;transition:transform .25s}
.kr-t5:hover a i{transform:translateX(5px)}
.kr-chart{margin-top:auto;padding-top:18px}
.kr-chart svg{display:block;width:100%;height:auto;overflow:visible}
.kr-chart .ln{fill:none;stroke:url(#kr-g);stroke-width:3.2;stroke-linecap:round;stroke-linejoin:round;stroke-dasharray:620;stroke-dashoffset:620}
.kr-chart .ar{fill:url(#kr-a);opacity:0}
.kr-chart .pt{fill:#fff;opacity:0}
.is-in .kr-chart .ln,.kr:not(.kr-js) .kr-chart .ln{animation:kr-draw 2.2s .3s cubic-bezier(.3,.7,.2,1) forwards}
.is-in .kr-chart .ar,.kr:not(.kr-js) .kr-chart .ar{animation:kr-fade 1.2s 1.4s forwards}
.is-in .kr-chart .pt,.kr:not(.kr-js) .kr-chart .pt{animation:kr-fade .5s 2.2s forwards}
@keyframes kr-draw{to{stroke-dashoffset:0}}
@keyframes kr-fade{to{opacity:1}}
.kr-faces{display:flex;margin-top:auto;padding-top:18px}
.kr-faces i{width:50px;height:50px;border-radius:50%;display:grid;place-items:center;color:#fff;font-size:1rem;border:3px solid #fff;margin-left:-12px;transition:transform .3s cubic-bezier(.2,.7,.2,1)}
.kr-faces i:first-child{margin-left:0}
.kr-faces i:nth-child(1){background:#191946}.kr-faces i:nth-child(2){background:#ED1C24}.kr-faces i:nth-child(3){background:#7c6cff}.kr-faces i:nth-child(4){background:#1b6cff}.kr-faces i:nth-child(5){background:#c95be8}
.kr-tile:hover .kr-faces i{transform:translateX(calc(var(--n) * 6px))}
.kr-bars{display:flex;align-items:flex-end;gap:8px;height:74px;margin-top:auto;padding-top:14px}
.kr-bars i{flex:1;border-radius:8px 8px 3px 3px;background:var(--grad);height:calc(var(--h) * 1%);transform-origin:bottom;transform:scaleY(.2);transition:transform .9s cubic-bezier(.2,.7,.2,1);transition-delay:calc(var(--n) * 90ms)}
.is-in .kr-bars i,.kr:not(.kr-js) .kr-bars i{transform:none}
.kr-clocks{display:grid;gap:8px;margin-top:auto;padding-top:16px}
.kr-clocks li{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:9px 14px;border-radius:14px;background:var(--soft);font-size:.95rem}
.kr-clocks b{font-weight:600;color:var(--navy);display:flex;align-items:center;gap:9px}
.kr-clocks b::before{content:"";width:8px;height:8px;border-radius:50%;background:var(--red)}
.kr-clocks time{font-variant-numeric:tabular-nums;color:var(--mute);font-size:.9rem}

/* ---------- Roles ---------- */
.kr-filter{display:flex;flex-wrap:wrap;gap:6px;padding:6px;border-radius:99px;background:var(--soft);box-shadow:inset 0 0 0 1px var(--line)}
.kr-filter button{font:inherit;font-size:.9rem;font-weight:500;padding:8px 18px;border-radius:99px;border:0;background:transparent;color:var(--ink);cursor:pointer;transition:background .2s,color .2s,box-shadow .2s}
.kr-filter button:hover{color:var(--red-deep)}
.kr-filter button[aria-pressed="true"]{background:var(--navy);color:#fff;box-shadow:0 10px 18px -10px rgb(25 25 70 / .9)}
.kr-jobs{display:grid;grid-template-columns:repeat(auto-fill,minmax(330px,1fr));gap:18px}
.kr-job{display:flex;flex-direction:column;padding:28px;border-radius:26px;background:#fff;box-shadow:inset 0 0 0 1px var(--line);overflow:hidden;transition:transform .35s cubic-bezier(.2,.7,.2,1),box-shadow .35s,opacity .3s}
.kr-job[hidden]{display:none}
.kr-job::before{content:"";position:absolute;left:0;right:0;top:0;height:5px;background:var(--grad);transform:scaleX(0);transform-origin:left;transition:transform .45s cubic-bezier(.2,.7,.2,1)}
.kr-job:hover{transform:translateY(-6px);box-shadow:inset 0 0 0 1px #c9cde0,0 44px 64px -44px rgb(25 25 70 / .95)}
.kr-job:hover::before{transform:none}
.kr-job-top{display:flex;align-items:center;justify-content:space-between;gap:12px}
.kr-job-top>i{width:58px;height:58px;border-radius:18px;display:grid;place-items:center;background:var(--navy);color:#fff;font-size:1.25rem;transition:background .3s,transform .3s}
.kr-job:hover .kr-job-top>i{background:var(--red);transform:rotate(-6deg) scale(1.05)}
.kr-job-top span{font-size:.82rem;font-weight:600;padding:5px 13px;border-radius:99px;background:#fdecee;color:var(--red-deep)}
.kr-job h3{font-size:1.4rem;font-weight:600;letter-spacing:-.025em;color:var(--navy);line-height:1.2;margin-top:22px}
.kr-loc{display:flex;align-items:center;gap:8px;font-size:.92rem;font-weight:500;color:var(--mute);margin-top:8px}
.kr-loc i{color:var(--red);font-size:.82rem}
.kr-job p{color:var(--mute);font-size:.96rem;margin:14px 0 24px}
.kr-apply-link{margin-top:auto;display:flex;align-items:center;justify-content:space-between;gap:12px;padding-top:18px;border-top:1px solid var(--line);font-weight:600;color:var(--navy)}
.kr-apply-link i{width:42px;height:42px;border-radius:50%;display:grid;place-items:center;background:var(--soft);color:var(--navy);font-size:.85rem;transition:background .25s,color .25s,transform .25s}
.kr-job:hover .kr-apply-link{color:var(--red-deep)}
.kr-job:hover .kr-apply-link i{background:var(--red);color:#fff;transform:translateX(4px)}
.kr-apply-link::after{content:"";position:absolute;inset:0}

/* ---------- Hiring timeline ---------- */
.kr-line{position:relative;display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
.kr-line::before,.kr-line::after{content:"";position:absolute;left:28px;right:28px;top:27px;height:3px;border-radius:3px;background:#dfe2ee}
.kr-line::after{background:var(--grad);transform:scaleX(var(--p,0));transform-origin:left;transition:transform .2s linear}
.kr-line li{position:relative;z-index:1}
.kr-line li>i{width:56px;height:56px;border-radius:50%;display:grid;place-items:center;background:#fff;color:var(--navy);font-size:1.1rem;box-shadow:inset 0 0 0 2px #dfe2ee,0 0 0 8px var(--soft);transition:background .4s,color .4s,box-shadow .4s,transform .4s}
.kr-line li.is-done>i{background:var(--navy);color:#fff;box-shadow:inset 0 0 0 2px var(--navy),0 0 0 8px var(--soft);transform:scale(1.06)}
.kr-line small{display:block;font-size:.82rem;font-weight:600;color:var(--red-deep);margin-top:18px}
.kr-line b{display:block;font-weight:600;color:var(--navy);font-size:1.15rem;letter-spacing:-.015em}
.kr-line span{display:block;color:var(--mute);font-size:.94rem;margin-top:4px;max-width:28ch}

/* ---------- Apply ---------- */
.kr-apply{position:relative;overflow:hidden;background:var(--deep);color:#fff}
.kr-apply .kr-aurora i{opacity:.5}
.kr-apply-grid{position:relative;display:grid;grid-template-columns:minmax(0,400px) minmax(0,1fr);gap:clamp(24px,4.6vw,64px);align-items:start}
.kr-side{position:sticky;top:112px}
.kr-side h2{color:#fff}
.kr-side>p{color:rgb(255 255 255 / .75);margin-top:12px}
.kr-picked{margin-top:22px;padding:20px 22px;border-radius:20px;background:linear-gradient(135deg,rgb(255 255 255 / .14),rgb(255 255 255 / .04));box-shadow:inset 0 0 0 1px rgb(255 255 255 / .18);backdrop-filter:blur(12px)}
.kr-picked small{display:block;font-size:.8rem;color:var(--red-soft);font-weight:600}
.kr-picked b{display:block;font-size:1.3rem;font-weight:600;letter-spacing:-.02em;margin-top:2px}
.kr-picked span{display:block;font-size:.9rem;color:rgb(255 255 255 / .72);margin-top:2px}
.kr-tips{display:grid;gap:10px;margin-top:20px;font-size:.94rem;color:rgb(255 255 255 / .78)}
.kr-tips li{display:grid;grid-template-columns:22px minmax(0,1fr);gap:10px}
.kr-tips i{color:#3ddc84;margin-top:5px;font-size:.85rem}
.kr-card{background:#fff;color:var(--ink);border-radius:28px;padding:clamp(20px,2.6vw,34px);box-shadow:0 60px 100px -50px #000}
.kr-stepper{display:none;grid-template-columns:1fr 1fr;gap:10px}
.kr-js .kr-stepper{display:grid}
.kr-stepper li{display:flex;align-items:center;gap:10px;font-size:.9rem;font-weight:600;color:var(--mute)}
.kr-stepper li i{flex:none;width:30px;height:30px;border-radius:50%;display:grid;place-items:center;font-style:normal;font-size:.84rem;background:var(--soft);box-shadow:inset 0 0 0 1.5px var(--line);transition:background .3s,color .3s,box-shadow .3s}
.kr-stepper li.is-on{color:var(--navy)}
.kr-stepper li.is-on i{background:var(--navy);color:#fff;box-shadow:none}
.kr-prog{display:none;height:5px;border-radius:5px;background:var(--soft);margin:14px 0 22px;overflow:hidden}
.kr-js .kr-prog{display:block}
.kr-prog i{display:block;height:100%;width:50%;border-radius:5px;background:var(--grad);transition:width .5s cubic-bezier(.2,.7,.2,1)}
.kr-pane{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.kr-pane+.kr-pane{margin-top:14px}
.kr-js .kr-pane{display:none;margin-top:0}
.kr-js .kr-pane.is-on{display:grid;animation:kr-pane .45s cubic-bezier(.2,.7,.2,1)}
@keyframes kr-pane{from{opacity:0;transform:translateX(18px)}}
.kr:not(.kr-js) .kr-only-js{display:none}
.kr-field{display:grid;gap:6px;align-content:start}
.kr-field--full{grid-column:1/-1}
.kr-field label{font-size:.86rem;font-weight:600;color:var(--navy)}
.kr-field label small{font-weight:400;color:var(--mute);font-size:.8rem}
.kr-field :is(input[type=text],input[type=email],input[type=tel],textarea,select){width:100%;font:inherit;font-size:1rem;color:var(--ink);padding:12px 14px;border-radius:14px;border:1.5px solid var(--line);background-color:var(--soft);transition:border-color .15s,background-color .15s,box-shadow .15s}
.kr-field select{appearance:none;-webkit-appearance:none;padding-right:40px;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 8'%3E%3Cpath d='M1 1.5l5 5 5-5' fill='none' stroke='%23191946' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 15px center;background-size:12px}
.kr-field textarea{min-height:104px;resize:vertical}
.kr-field :is(input,textarea)::placeholder{color:#8b91a5}
.kr-field :is(input,textarea,select):hover{border-color:#c6cadb}
.kr-field :is(input[type=text],input[type=email],input[type=tel],textarea,select):focus{outline:0;border-color:var(--violet);background-color:#fff;box-shadow:0 0 0 4px rgb(124 108 255 / .16)}
.kr-field.is-bad :is(input,textarea,select),.kr-field.is-bad .kr-drop{border-color:var(--red);background-color:#fff7f7}
.kr-err{font-size:.82rem;color:var(--red-deep)}
.kr-err:empty{display:none}
.kr-drop{position:relative;display:flex;align-items:center;gap:16px;padding:18px;border-radius:16px;border:1.5px dashed #b9bed3;background:var(--soft);cursor:pointer;transition:border-color .15s,background .15s,transform .2s}
.kr-drop:hover,.kr-drop.is-over{border-color:var(--violet);background:#f0eeff}
.kr-drop.is-over{transform:scale(1.01)}
.kr-drop:focus-within{border-color:var(--violet);box-shadow:0 0 0 4px rgb(124 108 255 / .16)}
.kr-drop input{position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:pointer}
.kr-drop>i{flex:none;width:50px;height:50px;border-radius:15px;display:grid;place-items:center;background:var(--grad);color:#fff;font-size:1.1rem}
.kr-drop b{display:block;font-weight:600;color:var(--navy);font-size:.98rem;overflow-wrap:anywhere}
.kr-drop span{display:block;font-size:.84rem;color:var(--mute)}
.kr-drop.has-file{border-style:solid;border-color:var(--ok);background:#eef9f3}
.kr-drop.has-file>i{background:var(--ok)}
.kr-actions{grid-column:1/-1;display:flex;flex-wrap:wrap;align-items:center;gap:12px 16px;margin-top:6px}
.kr-actions small{font-size:.82rem;color:var(--mute);flex:1 1 200px}
.kr-alert{margin-bottom:16px;padding:12px 16px;border-radius:14px;font-size:.93rem;display:flex;gap:10px;align-items:flex-start}
.kr-alert i{margin-top:4px}
.kr-alert--ok{background:#e8f6ef;color:var(--ok);box-shadow:inset 0 0 0 1px #bfe5d2}
.kr-alert--bad{background:#fdecee;color:var(--red-deep);box-shadow:inset 0 0 0 1px #f7c6c9}

/* floating apply bar */
.kr-floatbar{position:fixed;left:50%;bottom:22px;z-index:900;display:flex;align-items:center;gap:14px;padding:8px 8px 8px 20px;border-radius:99px;background:rgb(11 11 38 / .86);color:#fff;font-size:.92rem;font-weight:500;box-shadow:inset 0 0 0 1px rgb(255 255 255 / .16),0 24px 40px -18px rgb(0 0 0 / .7);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);transform:translate(-50%,160%);transition:transform .45s cubic-bezier(.2,.7,.2,1)}
.kr-floatbar.is-on{transform:translate(-50%,0)}
.kr-floatbar span{display:flex;align-items:center;gap:10px;white-space:nowrap}
.kr-floatbar .kr-btn{min-height:42px;padding:0 20px;font-size:.92rem}

@media (max-width:1040px){
  .kr-hero-grid,.kr-apply-grid{grid-template-columns:1fr}
  .kr-stack-in{transform:none!important}
  .kr-role{margin-left:0;margin-right:0}
  .kr-side{position:static}
  .kr-t1{grid-column:span 12;grid-row:span 1}
  .kr-t2,.kr-t3,.kr-t4,.kr-t5{grid-column:span 6}
  .kr-line{grid-template-columns:1fr;gap:26px}
  .kr-line::before,.kr-line::after{left:27px;right:auto;top:28px;bottom:28px;width:3px;height:auto}
  .kr-line::after{transform:scaleY(var(--p,0));transform-origin:top}
  .kr-line li{display:grid;grid-template-columns:56px minmax(0,1fr);gap:0 20px;align-items:start}
  .kr-line li>i{grid-row:1 / span 3}
  .kr-line small{margin-top:2px}
  .kr-line span{max-width:none}
}
@media (max-width:720px){
  .kr-wrap{padding:0 16px}
  .kr-hero{padding-top:104px}
  .kr-aurora i{filter:blur(70px)}
  .kr-aurora i:nth-child(1){width:300px;height:300px;right:-110px;top:-110px;opacity:.6}
  .kr-aurora i:nth-child(2){width:320px;height:320px}
  .kr-aurora i:nth-child(3){display:none}
  .kr-hero-cta .kr-btn{flex:1 1 100%}
  .kr-role{padding:14px;grid-template-columns:46px minmax(0,1fr) 36px;gap:12px;border-radius:18px;animation:none}
  .kr-role>i:first-child{width:46px;height:46px;border-radius:14px}
  .kr-role b{font-size:1rem}
  .kr-role>i:last-child{width:36px;height:36px}
  .kr-marquee>span{display:none}
  .kr-t2,.kr-t3,.kr-t4,.kr-t5{grid-column:span 12}
  .kr-bento{grid-auto-rows:auto}
  .kr-jobs{grid-template-columns:1fr}
  .kr-job{padding:22px}
  .kr-filter{border-radius:20px}
  .kr-pane{grid-template-columns:1fr}
  .kr-card{padding:20px 18px;border-radius:22px}
  .kr-actions .kr-btn{flex:1 1 auto}
  .kr-floatbar{left:12px;right:84px;bottom:14px;justify-content:space-between;transform:translateY(180%);padding-left:16px}
  .kr-floatbar.is-on{transform:none}
  .kr-floatbar span b{display:none}
}
@media (prefers-reduced-motion:reduce){
  .kr *,.kr *::before,.kr *::after{animation:none!important;transition:none!important}
  .kr-chart .ln{stroke-dashoffset:0}.kr-chart .ar,.kr-chart .pt{opacity:1}.kr-bars i{transform:none}
}
</style>
@endverbatim

<main class="kr" id="kr-root">

  <section class="kr-hero">
    <div class="kr-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="kr-wrap kr-hero-grid">
      <div>
        <a class="kr-pill" href="#open-positions"><span class="kr-dot"></span> We are hiring: <b>{{ $roleCount }}</b> <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        <h1>Build your future <span>with us</span></h1>
        <p class="kr-hero-lead">Join the team behind analytics, data, cloud and enterprise software for clients across India, the Middle East and the USA.</p>
        <div class="kr-hero-cta">
          <a class="kr-btn" href="#open-positions">Explore open roles <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <a class="kr-btn kr-btn--glass" href="#application-form" data-position="other">Send your resume</a>
        </div>
      </div>

      <div class="kr-stack">
        <div class="kr-stack-in" id="kr-stack">
          @foreach (array_slice($jobs, 0, 3) as $job)
          <a class="kr-role" href="#application-form" data-position="{{ $job['key'] }}" style="--i:{{ $loop->index }}">
            <i class="fa-solid {{ $job['icon'] }}" aria-hidden="true"></i>
            <div><small>{{ $job['team'] }}</small><b>{{ $job['title'] }}</b><span>{{ $job['location'] }}</span></div>
            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
          </a>
          @endforeach
        </div>
      </div>
    </div>

    <div class="kr-marquee">
      <span>What our teams work with</span>
      <div class="kr-track">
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

  <section class="kr-sec kr-sec--soft">
    <div class="kr-wrap">
      <div class="kr-head" data-rv>
        <div>
          <h2>Why people <span class="kr-grad">join our team</span></h2>
          <p class="kr-lead">Real projects, a team that listens, and room to grow.</p>
        </div>
      </div>
      <div class="kr-bento">
        <article class="kr-tile kr-spot kr-t1" data-rv>
          <h3>Innovate and create</h3>
          <p>Work on cutting-edge projects and contribute to solutions that shape the future of our industry.</p>
          <div class="kr-chart" aria-hidden="true">
            <svg viewBox="0 0 420 170">
              <defs>
                <linearGradient id="kr-g" x1="0" x2="1"><stop offset="0" stop-color="#ff5a5f"/><stop offset="1" stop-color="#7c6cff"/></linearGradient>
                <linearGradient id="kr-a" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#7c6cff" stop-opacity=".45"/><stop offset="1" stop-color="#7c6cff" stop-opacity="0"/></linearGradient>
              </defs>
              <g stroke="rgba(255,255,255,.1)"><path d="M0 40h420M0 85h420M0 130h420"/></g>
              <path class="ar" d="M4 140C60 132 80 100 130 104s60 26 110 4 70-70 172-92V168H4z"/>
              <path class="ln" d="M4 140C60 132 80 100 130 104s60 26 110 4 70-70 172-92"/>
              <circle class="pt" cx="412" cy="16" r="6"/>
            </svg>
          </div>
        </article>
        <article class="kr-tile kr-spot kr-t2" data-rv style="--d:1">
          <h3>Collaborative culture</h3>
          <p>Join a diverse and inclusive team where every voice is heard, valued and respected.</p>
          <div class="kr-faces" aria-hidden="true">
            <i class="fa-solid fa-code" style="--n:0"></i><i class="fa-solid fa-chart-pie" style="--n:1"></i><i class="fa-solid fa-handshake" style="--n:2"></i><i class="fa-solid fa-headset" style="--n:3"></i><i class="fa-solid fa-user-group" style="--n:4"></i>
          </div>
        </article>
        <article class="kr-tile kr-spot kr-t3" data-rv style="--d:2">
          <h3>Career growth</h3>
          <p>Continuous learning, mentorship and clear paths for advancement.</p>
          <div class="kr-bars" aria-hidden="true"><i style="--h:30;--n:0"></i><i style="--h:46;--n:1"></i><i style="--h:60;--n:2"></i><i style="--h:78;--n:3"></i><i style="--h:100;--n:4"></i></div>
        </article>
        <article class="kr-tile kr-spot kr-t4" data-rv style="--d:1">
          <h3>Three offices, one team</h3>
          <ul class="kr-clocks">
            <li><b>Mumbai</b><time data-tz="Asia/Kolkata"></time></li>
            <li><b>Dubai</b><time data-tz="Asia/Dubai"></time></li>
            <li><b>Sheridan, USA</b><time data-tz="America/Denver"></time></li>
          </ul>
        </article>
        <article class="kr-tile kr-t5" data-rv style="--d:2">
          <div>
            <h3>Do not see your role?</h3>
            <p>Send your resume anyway and tell us what you are looking for.</p>
          </div>
          <a href="#application-form" data-position="other">General application <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </article>
      </div>
    </div>
  </section>

  <section class="kr-sec" id="open-positions">
    <div class="kr-wrap">
      <div class="kr-head" data-rv>
        <div>
          <h2>Current <span class="kr-grad">openings</span></h2>
          <p class="kr-lead">Pick a role and the application form fills in the position for you.</p>
        </div>
        <div class="kr-filter" id="kr-filter" role="group" aria-label="Filter roles by team">
          <button type="button" data-team="all" aria-pressed="true">All teams</button>
          @foreach ($teams as $team)
          <button type="button" data-team="{{ $team }}" aria-pressed="false">{{ $team }}</button>
          @endforeach
        </div>
      </div>

      <div class="kr-jobs">
        @foreach ($jobs as $job)
        <article class="kr-job kr-spot" data-team="{{ $job['team'] }}" data-rv style="--d:{{ $loop->index % 3 }}">
          <div class="kr-job-top">
            <i class="fa-solid {{ $job['icon'] }}" aria-hidden="true"></i>
            <span>{{ $job['team'] }}</span>
          </div>
          <h3>{{ $job['title'] }}</h3>
          <div class="kr-loc"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> {{ $job['location'] }}</div>
          <p>{{ $job['summary'] }}</p>
          <a class="kr-apply-link" href="#application-form" data-position="{{ $job['key'] }}" aria-label="Apply for {{ $job['title'] }}">Apply now <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </article>
        @endforeach
      </div>
    </div>
  </section>

  <section class="kr-sec kr-sec--soft">
    <div class="kr-wrap">
      <div class="kr-head" data-rv>
        <div>
          <h2>How <span class="kr-grad">hiring works</span></h2>
          <p class="kr-lead">Four steps from application to your first day.</p>
        </div>
      </div>
      <ol class="kr-line" id="kr-line">
        <li><i class="fa-solid fa-paper-plane" aria-hidden="true"></i><small>Step 1</small><b>Apply online</b><span>Send the form with your resume. It takes a couple of minutes.</span></li>
        <li><i class="fa-solid fa-file-lines" aria-hidden="true"></i><small>Step 2</small><b>Resume review</b><span>Our HR team reads your application against the role.</span></li>
        <li><i class="fa-solid fa-comments" aria-hidden="true"></i><small>Step 3</small><b>Interviews</b><span>Meet the people you would work with and talk through real work.</span></li>
        <li><i class="fa-solid fa-rocket" aria-hidden="true"></i><small>Step 4</small><b>Offer and onboarding</b><span>If it is a fit on both sides, we make an offer and plan your start.</span></li>
      </ol>
    </div>
  </section>

  <section class="kr-sec kr-apply" id="application-form">
    <div class="kr-aurora" aria-hidden="true"><i></i><i></i><i></i></div>
    <div class="kr-wrap kr-apply-grid">
      <div class="kr-side">
        <h2>Apply for <span class="kr-grad">a position</span></h2>
        <p>Two short steps. Your details first, then the role and your resume.</p>
        <div class="kr-picked" aria-live="polite">
          <small>You are applying for</small>
          <b id="kr-picked-title">No role selected yet</b>
          <span id="kr-picked-meta">Pick one from the list above, or choose it in step 2.</span>
        </div>
        <ul class="kr-tips">
          <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>Resume as PDF, DOC or DOCX.</span></li>
          <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>A short cover letter helps, but it is optional.</span></li>
          <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>We use your details only for this application.</span></li>
        </ul>
      </div>

      <div class="kr-card">
        @if (session('success'))
        <div class="kr-alert kr-alert--ok" role="status"><i class="fa-solid fa-circle-check" aria-hidden="true"></i><div>{{ session('success') }}</div></div>
        @endif
        @if (session('error'))
        <div class="kr-alert kr-alert--bad" role="alert"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i><div>{{ session('error') }}</div></div>
        @endif
        @if ($errors->any())
        <div class="kr-alert kr-alert--bad" role="alert"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
          <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
        @endif

        <ol class="kr-stepper" aria-label="Application steps">
          <li class="is-on"><i>1</i> Your details</li>
          <li><i>2</i> Role and resume</li>
        </ol>
        <div class="kr-prog" aria-hidden="true"><i id="kr-prog"></i></div>

        <form id="kr-form" action="{{ url('/career') }}" method="POST" enctype="multipart/form-data" novalidate>
          @csrf
          <fieldset class="kr-pane is-on">
            <div class="kr-field">
              <label for="firstName">First name *</label>
              <input type="text" id="firstName" name="firstName" required autocomplete="given-name" placeholder="e.g. John" value="{{ old('firstName') }}" aria-describedby="firstName-err">
              <span class="kr-err" id="firstName-err" data-msg="Please enter your first name."></span>
            </div>
            <div class="kr-field">
              <label for="lastName">Last name *</label>
              <input type="text" id="lastName" name="lastName" required autocomplete="family-name" placeholder="e.g. Doe" value="{{ old('lastName') }}" aria-describedby="lastName-err">
              <span class="kr-err" id="lastName-err" data-msg="Please enter your last name."></span>
            </div>
            <div class="kr-field">
              <label for="email">Email address *</label>
              <input type="email" id="email" name="email" required autocomplete="email" placeholder="john.doe@example.com" value="{{ old('email') }}" aria-describedby="email-err">
              <span class="kr-err" id="email-err" data-msg="Please enter a valid email address."></span>
            </div>
            <div class="kr-field">
              <label for="phone">Phone number * <small>10 digits</small></label>
              <input type="tel" id="phone" name="phone" required inputmode="numeric" autocomplete="tel-national" maxlength="10" pattern="[0-9]{10}" placeholder="9876543210" value="{{ old('phone') }}" aria-describedby="phone-err">
              <span class="kr-err" id="phone-err" data-msg="Please enter a 10-digit phone number."></span>
            </div>
            <div class="kr-actions kr-only-js">
              <button type="button" class="kr-btn kr-btn--navy" id="kr-next">Continue <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
              <small>Step 1 of 2</small>
            </div>
          </fieldset>

          <fieldset class="kr-pane">
            <div class="kr-field kr-field--full">
              <label for="position">Position applying for *</label>
              <select id="position" name="position" required aria-describedby="position-err">
                <option value="" {{ old('position') ? '' : 'selected' }}>Select a position...</option>
                @foreach ($jobs as $job)
                <option value="{{ $job['key'] }}" data-meta="{{ $job['location'] }}, {{ $job['team'] }}" {{ old('position') === $job['key'] ? 'selected' : '' }}>{{ $job['title'] }}</option>
                @endforeach
                <option value="other" {{ old('position') === 'other' ? 'selected' : '' }}>Other / general application</option>
              </select>
              <span class="kr-err" id="position-err" data-msg="Please choose a position."></span>
            </div>
            <div class="kr-field kr-field--full">
              <label for="resume">Resume *</label>
              <div class="kr-drop" id="kr-drop">
                <i class="fa-solid fa-cloud-arrow-up" aria-hidden="true"></i>
                <div><b id="kr-drop-title">Drop your resume here, or click to browse</b><span id="kr-drop-hint">PDF, DOC or DOCX</span></div>
                <input type="file" id="resume" name="resume" required accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" aria-describedby="resume-err kr-drop-hint">
              </div>
              <span class="kr-err" id="resume-err" data-msg="Please attach your resume as a PDF, DOC or DOCX file."></span>
            </div>
            <div class="kr-field kr-field--full">
              <label for="coverLetter">Cover letter <small>optional</small></label>
              <textarea id="coverLetter" name="coverLetter" rows="4" placeholder="Tell us why you are a great fit for this role">{{ old('coverLetter') }}</textarea>
            </div>
            <div class="kr-actions">
              <button type="button" class="kr-btn kr-btn--ghost kr-only-js" id="kr-back"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back</button>
              <button type="submit" class="kr-btn" id="kr-send"><span>Submit application</span> <i class="fa-solid fa-paper-plane" aria-hidden="true"></i></button>
              <small>By submitting, you agree that KAN may contact you about this application.</small>
            </div>
          </fieldset>
        </form>
      </div>
    </div>
  </section>

  <div class="kr-floatbar" id="kr-floatbar">
    <span><span class="kr-dot"></span> {{ $roleCount }} <b>at KAN</b></span>
    <a class="kr-btn" href="#application-form">Apply now</a>
  </div>

</main>

@verbatim
<script type="application/ld+json">
{
 "@context": "https://schema.org",
 "@graph": [
  {
   "@type": "WebPage",
   "name": "Careers at KAN Infocom | Open Roles in India, UAE and Remote",
   "description": "Open roles at KAN Infocom in engineering, sales and HR. See current openings in Navi Mumbai, Dubai and remote, and apply online with your resume.",
   "url": "https://kaninfos.com/career",
   "isPartOf": {
    "@type": "WebSite",
    "name": "KAN Infocom",
    "url": "https://kaninfos.com/"
   }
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
     "name": "Careers",
     "item": "https://kaninfos.com/career"
    }
   ]
  }
 ]
}
</script>

<script>
(function () {
  var root = document.getElementById('kr-root'); if (!root) return;
  root.classList.add('kr-js');
  var $ = function (s, c) { return [].slice.call((c || root).querySelectorAll(s)); };
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var form = document.getElementById('kr-form'), sel = document.getElementById('position');

  /* reveal on scroll */
  var rv = $('[data-rv]');
  if ('IntersectionObserver' in window && !reduce) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); } });
    }, { threshold: 0.14, rootMargin: '0px 0px -6% 0px' });
    rv.forEach(function (el) { io.observe(el); });
  } else { rv.forEach(function (el) { el.classList.add('is-in'); }); }

  /* cursor spotlight on cards */
  $('.kr-spot').forEach(function (el) {
    el.addEventListener('pointermove', function (e) {
      var r = el.getBoundingClientRect();
      el.style.setProperty('--mx', (e.clientX - r.left) + 'px'); el.style.setProperty('--my', (e.clientY - r.top) + 'px');
    });
  });

  /* hero role cards tilt with the pointer */
  var hero = root.querySelector('.kr-hero'), stack = document.getElementById('kr-stack');
  if (hero && stack && !reduce && window.matchMedia('(hover: hover)').matches) {
    hero.addEventListener('pointermove', function (e) {
      var r = hero.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
      stack.style.setProperty('--ry', (-8 + x * 10).toFixed(2) + 'deg'); stack.style.setProperty('--rx', (-y * 8).toFixed(2) + 'deg');
    });
    hero.addEventListener('pointerleave', function () { stack.style.removeProperty('--ry'); stack.style.removeProperty('--rx'); });
  }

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

  /* hiring timeline fills as it scrolls into view */
  var line = document.getElementById('kr-line'), steps = line ? $('li', line) : [];
  function progress() {
    if (!line) return;
    var r = line.getBoundingClientRect(), vh = window.innerHeight;
    var p = Math.max(0, Math.min(1, (vh * .82 - r.top) / (r.height + vh * .3)));
    if (reduce) p = 1;
    line.style.setProperty('--p', p.toFixed(3));
    steps.forEach(function (s, i) { s.classList.toggle('is-done', p >= i / (steps.length - 1) - .02); });
  }

  /* floating apply bar: shown between the hero and the application form */
  var bar = document.getElementById('kr-floatbar'), applySec = document.getElementById('application-form');
  function floatbar() {
    if (!bar) return;
    var h = hero.getBoundingClientRect().bottom, a = applySec.getBoundingClientRect().top;
    bar.classList.toggle('is-on', h < 80 && a > window.innerHeight * .75);
  }
  var busy = false;
  function onScroll() { if (busy) return; busy = true; requestAnimationFrame(function () { progress(); floatbar(); busy = false; }); }
  window.addEventListener('scroll', onScroll, { passive: true }); window.addEventListener('resize', onScroll); progress(); floatbar();

  /* team filter */
  var chips = $('#kr-filter button'), jobs = $('.kr-job');
  chips.forEach(function (c) {
    c.addEventListener('click', function () {
      var t = c.getAttribute('data-team');
      chips.forEach(function (x) { x.setAttribute('aria-pressed', x === c ? 'true' : 'false'); });
      jobs.forEach(function (j) { j.hidden = t !== 'all' && j.getAttribute('data-team') !== t; j.classList.add('is-in'); });
    });
  });

  /* two-step form */
  var panes = $('.kr-pane'), marks = $('.kr-stepper li'), prog = document.getElementById('kr-prog');
  function step(n, focus) {
    panes.forEach(function (p, i) { p.classList.toggle('is-on', i === n); });
    marks.forEach(function (m, i) { m.classList.toggle('is-on', i <= n); if (i === n) m.setAttribute('aria-current', 'step'); else m.removeAttribute('aria-current'); });
    prog.style.width = ((n + 1) / panes.length * 100) + '%';
    if (focus) { var f = panes[n].querySelector('input:not([type=file]),select,textarea'); if (f) f.focus({ preventScroll: true }); }
  }
  step(0);

  /* role chosen from a card, the hero or the dropdown */
  var pTitle = document.getElementById('kr-picked-title'), pMeta = document.getElementById('kr-picked-meta');
  function show() {
    var o = sel.options[sel.selectedIndex];
    if (!o || !o.value) { pTitle.textContent = 'No role selected yet'; pMeta.textContent = 'Pick one from the list above, or choose it in step 2.'; return; }
    pTitle.textContent = o.textContent.trim();
    pMeta.textContent = o.getAttribute('data-meta') || 'Tell us in the cover letter what kind of role you are looking for.';
  }
  sel.addEventListener('change', function () { show(); check(sel); });
  $('[data-position]').forEach(function (a) {
    a.addEventListener('click', function () { sel.value = a.getAttribute('data-position'); show(); step(0); });
  });
  show();

  /* resume drop zone */
  var drop = document.getElementById('kr-drop'), file = document.getElementById('resume');
  var dTitle = document.getElementById('kr-drop-title'), dHint = document.getElementById('kr-drop-hint');
  function fileInfo() {
    var f = file.files && file.files[0];
    drop.classList.toggle('has-file', !!f);
    if (f) { dTitle.textContent = f.name; dHint.textContent = (f.size / 1048576).toFixed(1) + ' MB. Click to choose a different file.'; }
    else { dTitle.textContent = 'Drop your resume here, or click to browse'; dHint.textContent = 'PDF, DOC or DOCX'; }
  }
  file.addEventListener('change', function () { fileInfo(); check(file); });
  ['dragenter', 'dragover'].forEach(function (n) { drop.addEventListener(n, function () { drop.classList.add('is-over'); }); });
  ['dragleave', 'drop'].forEach(function (n) { drop.addEventListener(n, function () { drop.classList.remove('is-over'); }); });

  /* inline validation */
  var byId = function (id) { return document.getElementById(id); };
  var first = ['firstName', 'lastName', 'email', 'phone'].map(byId), second = ['position', 'resume'].map(byId);
  function check(el) {
    var ok = el.checkValidity(), err = byId(el.id + '-err'), box = el.closest('.kr-field');
    if (ok && el === file && file.files[0] && !/\.(pdf|docx?)$/i.test(file.files[0].name)) ok = false;
    box.classList.toggle('is-bad', !ok);
    el.setAttribute('aria-invalid', ok ? 'false' : 'true');
    err.textContent = ok ? '' : err.getAttribute('data-msg');
    return ok;
  }
  first.concat(second).forEach(function (el) {
    el.addEventListener('blur', function () { if (el.value) check(el); });
    el.addEventListener('input', function () { if (el.closest('.kr-field').classList.contains('is-bad')) check(el); });
  });
  var tel = byId('phone');
  tel.addEventListener('input', function () { tel.value = tel.value.replace(/\D/g, '').slice(0, 10); });
  function firstBad(list) { var bad = list.filter(function (el) { return !check(el); }); return bad[0]; }
  byId('kr-next').addEventListener('click', function () { var b = firstBad(first); if (b) { b.focus(); return; } step(1, true); });
  byId('kr-back').addEventListener('click', function () { step(0, true); });
  first.forEach(function (el) { el.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); byId('kr-next').click(); } }); });
  form.addEventListener('submit', function (e) {
    var b1 = firstBad(first), b2 = firstBad(second);
    if (b1) { e.preventDefault(); step(0); b1.focus(); return; }
    if (b2) { e.preventDefault(); step(1); b2.focus(); return; }
    var btn = byId('kr-send'); btn.disabled = true; btn.querySelector('span').textContent = 'Submitting…';
  });
  window.addEventListener('pageshow', function (e) {
    if (!e.persisted) return;
    var btn = byId('kr-send'); btn.disabled = false; btn.querySelector('span').textContent = 'Submit application';
  });
})();
</script>
@endverbatim

@endsection
