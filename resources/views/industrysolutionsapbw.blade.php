@extends('layouts.app')

@section('title', 'SAP BW and SAP Analytics Cloud Integration Case Study | KAN Infocom')
@section('meta_description', 'How KAN Infocom implemented SAP BW/4HANA with SAP Analytics Cloud to standardize CXO dashboards, migrate legacy data to the cloud and give management live business insight.')

@section('content')

@include('includes.header')

@verbatim
<style>
.kc{--navy:#191946;--deep:#0b0b26;--navy-mid:#2a2a6a;--red:#ED1C24;--red-deep:#c5121a;--red-soft:#ff8a8e;--violet:#7c6cff;--ink:#14172b;--mute:#5a6178;--line:#e1e4ee;--soft:#f4f5fa;--r:24px;
  margin:0 calc(var(--bs-gutter-x,1.5rem) * -.5);font-family:Poppins,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--ink);font-size:1rem;line-height:1.65;background:#fff;-webkit-font-smoothing:antialiased}
.kc *,.kc *::before,.kc *::after{box-sizing:border-box}
.kc-wrap{max-width:1240px;margin:0 auto;padding:0 24px}
.kc-sec{padding:clamp(40px,4.4vw,64px) 0;scroll-margin-top:96px;position:relative}
.kc-sec--soft{background:var(--soft)}
:where(.kc) :is(h1,h2,h3,h4){font-family:inherit;margin:0}
.kc h2{font-size:clamp(1.75rem,3vw,2.5rem);font-weight:600;line-height:1.1;letter-spacing:-.03em;color:var(--navy);text-wrap:balance}
.kc h3{font-size:1.18rem;font-weight:600;line-height:1.3;letter-spacing:-.015em;color:var(--navy)}
:where(.kc) p{margin:0}
:where(.kc) :is(ul,ol,dl){margin:0;padding:0;list-style:none}
.kc img{max-width:100%;display:block}
.kc a{text-decoration:none}
.kc-chip{display:inline-flex;align-items:center;gap:9px;font-size:.82rem;font-weight:600;color:var(--navy);padding:7px 14px 7px 12px;border-radius:99px;background:#fff;border:1px solid var(--line);margin-bottom:14px}
.kc-chip::before{content:"";width:8px;height:8px;border-radius:50%;background:var(--red);box-shadow:0 0 0 4px rgb(237 28 36 / .16)}
.kc-lead{font-size:1.04rem;color:var(--mute);max-width:56ch;margin-top:18px}
.kc-head{display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,1fr);gap:clamp(20px,5vw,72px);align-items:end;margin-bottom:clamp(22px,2.6vw,34px)}
.kc-head .kc-lead{margin-top:0}
.kc-btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:50px;padding:0 24px;white-space:nowrap;border-radius:14px;font-weight:600;font-size:1rem;border:1.5px solid var(--red);background:var(--red);color:#fff;cursor:pointer;font-family:inherit;transition:background .2s,border-color .2s,color .2s,transform .2s,box-shadow .2s}
.kc-btn:hover{background:var(--red-deep);border-color:var(--red-deep);color:#fff;transform:translateY(-2px);box-shadow:0 16px 30px -12px rgb(237 28 36 / .7)}
.kc-btn--line{background:rgb(255 255 255 / .08);border-color:rgb(255 255 255 / .38);color:#fff;backdrop-filter:blur(6px)}
.kc-btn--line:hover{background:#fff;border-color:#fff;color:var(--navy);box-shadow:none}
.kc-btn i{font-size:.85rem;transition:transform .2s}
.kc-btn:hover i.fa-arrow-right{transform:translateX(3px)}
.kc a:focus-visible,.kc button:focus-visible{outline:3px solid var(--red-soft);outline-offset:3px;border-radius:14px}

/* reveal: classes are added by script, so everything is visible without JavaScript */
.kc-js .kc-reveal{opacity:0;transform:translateY(26px);transition:opacity .7s cubic-bezier(.2,.7,.2,1),transform .7s cubic-bezier(.2,.7,.2,1);transition-delay:var(--d,0s)}
.kc-js .kc-reveal.is-in{opacity:1;transform:none}

/* reading progress */
.kc-progress{position:fixed;left:0;top:0;height:3px;width:100%;z-index:10000;background:linear-gradient(90deg,var(--red),var(--violet));transform:scaleX(0);transform-origin:left;pointer-events:none}

/* ---------- Hero ---------- */
.kc-hero{position:relative;overflow:hidden;color:#fff;padding:clamp(116px,9.4vw,136px) 0 clamp(104px,9vw,128px);background:var(--deep)}
.kc-hero-bg{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.5;transform:scale(1.06)}
.kc-hero::after{content:"";position:absolute;inset:0;background:radial-gradient(900px 560px at 92% 0,rgb(237 28 36 / .42),transparent 62%),linear-gradient(90deg,rgb(11 11 38 / .96) 0%,rgb(11 11 38 / .82) 45%,rgb(25 25 70 / .5) 100%),linear-gradient(180deg,transparent 55%,var(--deep))}
.kc-hero .kc-wrap{position:relative;z-index:1}
.kc-back{display:inline-flex;align-items:center;gap:9px;font-size:.9rem;font-weight:500;color:rgb(255 255 255 / .75);margin-bottom:16px;transition:color .2s}
.kc-back:hover{color:#fff}
.kc-back i{font-size:.72rem;transition:transform .2s}
.kc-back:hover i{transform:translateX(-3px)}
.kc-tags{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px}
.kc-tags span{font-size:.78rem;font-weight:600;padding:5px 13px;border-radius:99px;background:rgb(255 255 255 / .1);border:1px solid rgb(255 255 255 / .22);color:#fff;backdrop-filter:blur(6px)}
.kc-tags span:first-child{background:var(--red);border-color:var(--red)}
.kc-hero h1{font-size:clamp(1.7rem,2.9vw,2.5rem);font-weight:600;line-height:1.16;letter-spacing:-.028em;color:#fff;max-width:30ch;text-wrap:balance}
.kc-hero-lead{font-size:1.06rem;color:rgb(255 255 255 / .84);max-width:64ch;margin-top:16px}
.kc-hero-cta{display:flex;flex-wrap:wrap;gap:12px;margin-top:26px}

/* highlights card overlapping the hero */
.kc-hi{position:relative;z-index:2;margin-top:clamp(-76px,-5.6vw,-60px)}
.kc-hi-card{border-radius:22px;background:#fff;border:1px solid var(--line);box-shadow:0 50px 90px -50px rgb(11 11 38 / .7);overflow:hidden}
.kc-hi-top{display:grid;grid-template-columns:repeat(3,1fr)}
.kc-hi-top li{padding:clamp(18px,2vw,26px) clamp(20px,2.6vw,32px);border-left:1px solid var(--line)}
.kc-hi-top li:first-child{border-left:0}
.kc-hi-top b{display:block;font-size:clamp(1.4rem,2.2vw,1.9rem);font-weight:600;letter-spacing:-.04em;line-height:1.05;background:linear-gradient(100deg,var(--red),var(--violet));-webkit-background-clip:text;background-clip:text;color:transparent}
.kc-hi-top span{display:block;margin-top:6px;font-size:.92rem;color:var(--mute);line-height:1.5}
.kc-glance{display:grid;grid-template-columns:repeat(var(--n,4),1fr);background:var(--soft);border-top:1px solid var(--line)}
.kc-glance div{padding:12px clamp(20px,2.6vw,32px)}
.kc-glance dt{font-size:.78rem;font-weight:600;color:var(--red-deep)}
.kc-glance dd{margin:0;font-weight:600;color:var(--navy);font-size:.95rem;line-height:1.4}

/* ---------- Challenges ---------- */
.kc-chal{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.kc-chal li{position:relative;overflow:hidden;padding:22px 22px 20px;border-radius:var(--r);background:#fff;border:1px solid var(--line);transition:transform .25s,box-shadow .25s,border-color .25s}
.kc-chal li::after{content:"";position:absolute;left:0;right:0;top:0;height:3px;background:linear-gradient(90deg,var(--red),var(--violet));transform:scaleX(0);transform-origin:left;transition:transform .4s cubic-bezier(.2,.7,.2,1)}
.kc-chal li:hover{transform:translateY(-6px);box-shadow:0 30px 54px -34px rgb(25 25 70 / .6);border-color:#c9cee0}
.kc-chal li:hover::after{transform:scaleX(1)}
.kc-chal i{width:44px;height:44px;border-radius:13px;display:grid;place-items:center;background:#fdecee;color:var(--red);font-size:1rem;margin-bottom:14px;transition:background .25s,color .25s}
.kc-chal li:hover i{background:var(--red);color:#fff}
.kc-chal b{display:block;font-weight:600;color:var(--navy);font-size:1.08rem;letter-spacing:-.015em;line-height:1.3;margin-bottom:8px}
.kc-chal span{display:block;font-size:.93rem;color:var(--mute);line-height:1.6}

/* ---------- Solutions (dark) ---------- */
.kc-dark{color:#fff;background:radial-gradient(900px 520px at 88% 0,rgb(237 28 36 / .2),transparent 60%),radial-gradient(800px 620px at 0 100%,rgb(124 108 255 / .22),transparent 60%),var(--deep)}
.kc-dark h2{color:#fff}
.kc-dark .kc-lead{color:rgb(255 255 255 / .74)}
.kc-dark .kc-chip{background:rgb(255 255 255 / .07);border-color:rgb(255 255 255 / .18);color:#fff}
.kc-pipe{display:grid;grid-template-columns:minmax(0,1fr) 70px minmax(0,1.05fr) 70px minmax(0,1fr);align-items:center;padding:clamp(18px,2.2vw,26px);border-radius:22px;border:1px solid rgb(255 255 255 / .14);background:rgb(255 255 255 / .04);margin-bottom:clamp(18px,2vw,24px)}
.kc-pipe h3{font-size:.84rem;font-weight:600;color:rgb(255 255 255 / .6);margin-bottom:12px}
.kc-pipe ul{display:grid;gap:8px}
.kc-pipe li{display:flex;align-items:center;gap:12px;padding:9px 14px;border-radius:14px;border:1px solid rgb(255 255 255 / .16);background:rgb(255 255 255 / .06);font-weight:500;font-size:.95rem;color:#fff}
.kc-pipe li i{color:var(--red-soft);font-size:.9rem;width:18px;text-align:center}
.kc-wire{position:relative;height:2px;margin:0 8px;background:repeating-linear-gradient(90deg,rgb(255 255 255 / .5) 0 5px,transparent 5px 11px)}
.kc-wire::after{content:"";position:absolute;top:-4px;left:0;width:10px;height:10px;border-radius:50%;background:var(--red-soft);box-shadow:0 0 0 5px rgb(255 138 142 / .2);animation:kc-run 2s linear infinite}
.kc-wire:nth-of-type(2)::after{animation-delay:1s}
@keyframes kc-run{to{left:calc(100% - 10px)}}
.kc-engine{border-radius:18px;padding:20px;background:linear-gradient(150deg,#fff,#f0f1fb);color:var(--ink);box-shadow:0 0 0 1px rgb(255 255 255 / .3),0 30px 70px -30px rgb(237 28 36 / .65)}
.kc .kc-engine h3{color:var(--red-deep);margin-bottom:4px}
.kc-engine>b{display:block;font-size:1.3rem;font-weight:600;color:var(--navy);letter-spacing:-.02em;line-height:1.2;margin-bottom:14px}
.kc-engine ul{gap:6px}
.kc-engine li{background:#fff;border-color:var(--line);color:var(--navy);padding:9px 12px;font-size:.9rem}
.kc-engine li i{color:var(--red)}
.kc-steps{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;counter-reset:st}
.kc-steps li{counter-increment:st;position:relative;padding:20px 22px 20px;border-radius:var(--r);border:1px solid rgb(255 255 255 / .13);background:rgb(255 255 255 / .045);transition:border-color .25s,transform .25s,background .25s}
.kc-steps li:hover{border-color:rgb(255 255 255 / .36);transform:translateY(-5px);background:rgb(255 255 255 / .07)}
.kc-steps li::before{content:"0" counter(st);display:block;font-size:1.9rem;font-weight:600;letter-spacing:-.05em;line-height:1;color:transparent;-webkit-text-stroke:1.2px var(--red-soft);margin-bottom:12px}
.kc-steps b{display:block;font-size:1.06rem;font-weight:600;color:#fff;letter-spacing:-.015em;line-height:1.3;margin-bottom:8px}
.kc-steps span{display:block;font-size:.92rem;color:rgb(255 255 255 / .74);line-height:1.6}
.kc-figs{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:22px}
.kc-figs figure{margin:0;border-radius:20px;overflow:hidden;background:#fff;border:1px solid rgb(255 255 255 / .2)}
.kc-figs img{width:100%;height:auto}

/* ---------- Before / after ---------- */
.kc-ba{display:grid;gap:8px}
.kc-ba-head,.kc-ba-row{display:grid;grid-template-columns:minmax(0,1fr) 56px minmax(0,1fr);align-items:stretch}
.kc-ba-head span{font-size:.86rem;font-weight:600;color:var(--mute);padding:0 26px}
.kc-ba-head span:last-child{color:var(--red-deep)}
.kc-ba-row>div{display:flex;align-items:center;gap:14px;padding:13px 22px;border-radius:14px;font-size:.97rem;line-height:1.45}
.kc-ba-row>div:first-child{background:#fff;border:1px dashed #c3c8dc;color:var(--mute)}
.kc-ba-row>div:first-child i{color:#a3a9c0}
.kc-ba-row>div:last-child{background:var(--navy);color:#fff;font-weight:500;box-shadow:0 24px 44px -30px rgb(25 25 70 / .9)}
.kc-ba-row>div:last-child i{color:var(--red-soft)}
.kc-ba-row>i{align-self:center;justify-self:center;width:36px;height:36px;border-radius:50%;display:grid;place-items:center;background:var(--red);color:#fff;font-size:.8rem}

/* ---------- Outcomes ---------- */
.kc-out{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.kc-out li{padding:22px 22px;border-radius:var(--r);background:linear-gradient(160deg,#fff,var(--soft));border:1px solid var(--line);transition:transform .25s,box-shadow .25s}
.kc-out li:hover{transform:translateY(-5px);box-shadow:0 30px 54px -34px rgb(25 25 70 / .6)}
.kc-out i{width:40px;height:40px;border-radius:50%;display:grid;place-items:center;background:linear-gradient(135deg,var(--red),var(--violet));color:#fff;font-size:.85rem;margin-bottom:12px}
.kc-out b{display:block;font-weight:600;color:var(--navy);font-size:1.08rem;letter-spacing:-.015em;line-height:1.3;margin-bottom:8px}
.kc-out span{display:block;font-size:.93rem;color:var(--mute);line-height:1.6}
.kc-tools{margin-top:16px;padding:clamp(20px,2.4vw,28px);border-radius:var(--r);border:1px solid var(--line);background:#fff}
.kc-tools ul{display:grid;grid-template-columns:repeat(3,1fr);gap:14px 28px;margin-top:14px}
.kc-tools li{font-size:.92rem;color:var(--mute);line-height:1.55;padding-left:16px;border-left:2px solid var(--red)}
.kc-tools b{display:block;font-weight:600;color:var(--navy);font-size:1rem}

/* ---------- Download ---------- */
.kc-dl{position:relative;overflow:hidden;display:grid;grid-template-columns:auto minmax(0,1fr) auto;gap:24px 32px;align-items:center;padding:clamp(24px,3vw,38px);border-radius:26px;color:#fff;
  background:radial-gradient(640px 420px at 100% 0,rgb(237 28 36 / .55),transparent 62%),radial-gradient(560px 420px at 0 100%,rgb(124 108 255 / .45),transparent 62%),linear-gradient(150deg,var(--deep),var(--navy))}
.kc-dl>i{width:68px;height:68px;border-radius:20px;display:grid;place-items:center;background:rgb(255 255 255 / .1);border:1px solid rgb(255 255 255 / .2);font-size:1.7rem;color:#fff}
.kc .kc-dl h2{color:#fff;font-size:clamp(1.45rem,2.4vw,2rem)}
.kc-dl p{color:rgb(255 255 255 / .8);font-size:1rem;margin-top:8px;max-width:50ch}
.kc-dl-actions{display:flex;flex-direction:column;gap:12px;min-width:240px}

/* ---------- More case studies ---------- */
.kc-relhead{display:flex;flex-wrap:wrap;align-items:end;justify-content:space-between;gap:12px 24px;margin-bottom:20px}
.kc .kc-relhead h2{font-size:clamp(1.6rem,2.6vw,2.1rem)}
.kc-relhead a{font-weight:600;font-size:.98rem;color:var(--red-deep);display:inline-flex;align-items:center;gap:8px}
.kc-relhead a i{font-size:.72rem;transition:transform .2s}
.kc-relhead a:hover i{transform:translateX(4px)}
.kc-rel{display:grid;grid-template-columns:1fr 1fr;gap:20px}
.kc-rel a{position:relative;display:flex;flex-direction:column;justify-content:flex-end;min-height:280px;padding:26px;border-radius:22px;overflow:hidden;color:#fff;background:var(--deep)}
.kc-rel img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .7s cubic-bezier(.2,.7,.2,1)}
.kc-rel a::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgb(11 11 38 / .15) 0%,rgb(11 11 38 / .55) 45%,rgb(11 11 38 / .95) 100%)}
.kc-rel a>*:not(img){position:relative;z-index:1}
.kc-rel .kc-tags{margin-bottom:14px}
.kc .kc-rel h3{color:#fff;font-size:clamp(1.2rem,1.7vw,1.4rem);line-height:1.2;letter-spacing:-.02em;max-width:24ch}
.kc-rel p{color:rgb(255 255 255 / .8);font-size:.92rem;margin-top:8px;max-width:52ch}
.kc-rel em{font-style:normal;font-weight:600;font-size:.94rem;margin-top:18px;display:inline-flex;align-items:center;gap:8px}
.kc-rel em i{font-size:.72rem;transition:transform .2s}
.kc-rel a:hover img{transform:scale(1.07)}
.kc-rel a:hover em i{transform:translateX(5px)}
.kc-rel a:hover{color:#fff}

/* ---------- Sticky action bar ---------- */
.kc-bar{position:fixed;left:50%;bottom:22px;z-index:9000;transform:translate(-50%,140%);display:flex;align-items:center;gap:14px;padding:8px 8px 8px 22px;border-radius:99px;background:rgb(11 11 38 / .92);backdrop-filter:blur(10px);border:1px solid rgb(255 255 255 / .16);box-shadow:0 24px 50px -20px rgb(0 0 0 / .7);color:#fff;transition:transform .45s cubic-bezier(.2,.7,.2,1);max-width:calc(100vw - 150px)}
.kc-bar.is-on{transform:translate(-50%,0)}
.kc-bar span{font-size:.92rem;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.kc-bar a{display:inline-flex;align-items:center;gap:8px;min-height:42px;padding:0 18px;border-radius:99px;font-size:.9rem;font-weight:600;white-space:nowrap;color:#fff;background:rgb(255 255 255 / .12);transition:background .2s}
.kc-bar a:hover{background:rgb(255 255 255 / .22);color:#fff}
.kc-bar a.is-main{background:var(--red)}
.kc-bar a.is-main:hover{background:var(--red-deep)}

@media (max-width:1099px){
  .kc-chal,.kc-out,.kc-steps{grid-template-columns:repeat(2,1fr)}
  .kc-tools ul{grid-template-columns:repeat(2,1fr)}
}
@media (max-width:991px){
  .kc-head,.kc-dl{grid-template-columns:minmax(0,1fr)}
  .kc-head{align-items:start;gap:14px}
  .kc-pipe{grid-template-columns:minmax(0,1fr);gap:0}
  .kc-wire{width:2px;height:34px;margin:8px auto;background:repeating-linear-gradient(180deg,rgb(255 255 255 / .5) 0 5px,transparent 5px 11px)}
  .kc-wire::after{display:none}
  .kc-pipe ul{grid-template-columns:1fr 1fr}
  .kc-engine ul{grid-template-columns:1fr}
  .kc-hi-top{grid-template-columns:minmax(0,1fr)}
  .kc-hi-top li{border-left:0;border-top:1px solid var(--line)}
  .kc-hi-top li:first-child{border-top:0}
  .kc-glance{grid-template-columns:1fr 1fr}
  .kc-dl-actions{flex-direction:row;flex-wrap:wrap}
  .kc-bar span{display:none}
  .kc-bar{padding:8px;max-width:calc(100vw - 110px)}
}
@media (max-width:640px){
  .kc-wrap{padding:0 18px}
  .kc-hero{padding:108px 0 92px}
  .kc-hi{margin-top:-56px}
  .kc-chal,.kc-out,.kc-steps,.kc-rel,.kc-tools ul,.kc-figs{grid-template-columns:minmax(0,1fr)}
  .kc-pipe ul{grid-template-columns:1fr}
  .kc-btn{width:100%}
  .kc-ba-head{display:none}
  .kc-ba-row{grid-template-columns:minmax(0,1fr);gap:0;margin-bottom:8px}
  .kc-ba-row>i{transform:rotate(90deg);margin:-8px 0;z-index:1}
  .kc-ba-row>div{padding:16px 18px;font-size:.96rem}
  .kc-rel a{min-height:260px;padding:20px;border-radius:20px}
  .kc-dl{border-radius:24px}
  .kc-hi-card{border-radius:22px}
  .kc-bar{left:14px;right:auto;transform:translate(0,140%);bottom:16px}
  .kc-bar.is-on{transform:none}
  .kc-bar a{padding:0 14px;font-size:.84rem}
}
@media (prefers-reduced-motion:reduce){
  .kc *,.kc *::before,.kc *::after{transition:none!important;animation:none!important}
  .kc-js .kc-reveal{opacity:1;transform:none}
  html{scroll-behavior:auto}
}
</style>
@endverbatim

<div class="kc" id="kc-page">
  <div class="kc-progress" id="kc-progress" aria-hidden="true"></div>

  <!-- ================= HERO ================= -->
  <section class="kc-hero" aria-labelledby="kc-hero-title">
    <img class="kc-hero-bg" src="{{ asset('images/beautiful-cryptocurrwncy-concept.jpg') }}" alt="" width="1600" height="900" fetchpriority="high" decoding="async">
    <div class="kc-wrap">
      <a href="{{ url('/industrysolutionmain') }}" class="kc-back"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Industry solutions</a>
      <div class="kc-tags"><span>Application</span><span>Banking</span><span>Case study</span></div>
      <h1 id="kc-hero-title">Powering Real-Time Insights and Modern Analytics by Integrating SAP BW with SAP Analytics Cloud</h1>
      <p class="kc-hero-lead">SAP BW/4HANA and SAP Analytics Cloud implemented across multiple entities and business functions, with standardized CXO dashboards and live information for management.</p>
      <div class="kc-hero-cta">
        <a href="{{ asset('images/SAP Analytics Cloud with SAP BW Integration - Case Study.pdf') }}" class="kc-btn" target="_blank" rel="noopener"><i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i> Download case study</a>
        <a href="{{ url('/contact') }}" class="kc-btn kc-btn--line">Request a demo <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
      </div>
    </div>
  </section>

  <!-- ================= HIGHLIGHTS ================= -->
  <div class="kc-hi">
    <div class="kc-wrap">
      <div class="kc-hi-card">
        <ul class="kc-hi-top"><li><b>One year</b><span>Delivered within a defined timeframe of one year.</span></li><li><b>Cloud migration</b><span>Legacy data migrated onto the AWS Cloud.</span></li><li><b>Standard dashboards</b><span>CXO dashboards standardized across entities.</span></li></ul>
        <dl class="kc-glance" style="--n:4"><div><dt>Domain</dt><dd>Banking</dd></div><div><dt>Technology</dt><dd>SAP BW/4HANA, SAP Analytics Cloud</dd></div><div><dt>Cloud</dt><dd>Legacy data migrated to AWS</dd></div><div><dt>Timeframe</dt><dd>One year</dd></div></dl>
      </div>
    </div>
  </div>

  <!-- ================= CHALLENGES ================= -->
  <section class="kc-sec" id="kc-challenges">
    <div class="kc-wrap">
      <div class="kc-head kc-reveal">
        <div><p class="kc-chip">01 Challenges</p><h2>What stood in the way</h2></div>
        <p class="kc-lead">Implementing SAP is inherently challenging, involving a lengthy process and substantial investment.</p>
      </div>
      <ul class="kc-chal"><li class="kc-reveal" style="--d:0.00s"><i class="fa-solid fa-diagram-project" aria-hidden="true"></i><b>Multiple entities and functions</b><span>Implementing SAP BW involves a lengthy process across multiple entities and business functions.</span></li><li class="kc-reveal" style="--d:0.07s"><i class="fa-solid fa-clock" aria-hidden="true"></i><b>Live reporting within fixed timeframes</b><span>SAP data warehousing implementation and live reporting availability had to be carefully planned and executed within specified timeframes.</span></li><li class="kc-reveal" style="--d:0.14s"><i class="fa-solid fa-gauge-high" aria-hidden="true"></i><b>Standardizing the CXO dashboard</b><span>Different entities had to be integrated and the CXO dashboard standardized.</span></li><li class="kc-reveal" style="--d:0.00s"><i class="fa-solid fa-database" aria-hidden="true"></i><b>Data migration and master data</b><span>Data migration, customization and master data management.</span></li><li class="kc-reveal" style="--d:0.07s"><i class="fa-solid fa-users" aria-hidden="true"></i><b>People and change</b><span>User training and change management.</span></li><li class="kc-reveal" style="--d:0.14s"><i class="fa-solid fa-gears" aria-hidden="true"></i><b>Running the platform</b><span>Performance optimization, security, system integration, cost control and continuous upgrades.</span></li></ul>
    </div>
  </section>

  <!-- ================= SOLUTIONS ================= -->
  <section class="kc-sec kc-dark" id="kc-solutions">
    <div class="kc-wrap">
      <div class="kc-head kc-reveal">
        <div><p class="kc-chip">02 Solutions</p><h2>What we built</h2></div>
        <p class="kc-lead">Tackling these challenges demands thorough planning, active engagement of stakeholders and adherence to established best practices for SAP solutions.</p>
      </div>
      <div class="kc-pipe kc-reveal" role="img" aria-label="Data flows from data sources through SAP BW/4HANA with SAP Analytics Cloud to delivered to the business."><div><h3>Data sources</h3><ul><li><i class="fa-solid fa-building" aria-hidden="true"></i>In-house applications</li><li><i class="fa-solid fa-star-half-stroke" aria-hidden="true"></i>Third-party rating data</li><li><i class="fa-solid fa-share-nodes" aria-hidden="true"></i>Social sites</li><li><i class="fa-solid fa-box-archive" aria-hidden="true"></i>Legacy data</li></ul></div><span class="kc-wire"></span><div class="kc-engine"><h3>Analytics platform</h3><b>SAP BW/4HANA with SAP Analytics Cloud</b><ul><li><i class="fa-solid fa-check" aria-hidden="true"></i>Master data governance</li><li><i class="fa-solid fa-check" aria-hidden="true"></i>Security and access</li><li><i class="fa-solid fa-check" aria-hidden="true"></i>Legacy data on AWS Cloud</li></ul></div><span class="kc-wire"></span><div><h3>Delivered to the business</h3><ul><li><i class="fa-solid fa-gauge-high" aria-hidden="true"></i>Standardized CXO dashboards</li><li><i class="fa-solid fa-bolt" aria-hidden="true"></i>Live reporting</li></ul></div></div>
      <ol class="kc-steps"><li class="kc-reveal" style="--d:0.00s"><b>Planning and stakeholder engagement</b><span>We planned the work and engaged the respective stakeholders to accomplish the task within a defined timeframe of one year.</span></li><li class="kc-reveal" style="--d:0.07s"><b>Integrating data sources</b><span>In-house applications, third-party rating data such as BARC and social sites were integrated.</span></li><li class="kc-reveal" style="--d:0.14s"><b>Migration to the cloud</b><span>Legacy data was migrated onto the AWS Cloud.</span></li><li class="kc-reveal" style="--d:0.00s"><b>Standardized CXO dashboards</b><span>CXO dashboards were standardized through meticulous data migration and customization following best practices.</span></li><li class="kc-reveal" style="--d:0.07s"><b>Governance and security</b><span>Stringent master data governance and robust security measures.</span></li><li class="kc-reveal" style="--d:0.14s"><b>Training and continuous improvement</b><span>Thorough user training, proactive change management, ongoing performance optimization, cost control and regular upgrades.</span></li></ol>
      
    </div>
  </section>

  <!-- ================= BEFORE / AFTER ================= -->
  <section class="kc-sec kc-sec--soft" id="kc-change">
    <div class="kc-wrap">
      <div class="kc-head kc-reveal">
        <div><p class="kc-chip">Before and after</p><h2>The difference it made</h2></div>
        <p class="kc-lead">The same business, the same data, a very different way of working.</p>
      </div>
      <div class="kc-ba" role="table" aria-label="Before and after comparison">
        <div class="kc-ba-head" role="row"><span role="columnheader">Before</span><span></span><span role="columnheader">After</span></div>
        <div class="kc-ba-row kc-reveal" role="row"><div role="cell"><i class="fa-solid fa-xmark" aria-hidden="true"></i>Reporting spread across entities and business functions</div><i class="fa-solid fa-arrow-right" aria-hidden="true"></i><div role="cell"><i class="fa-solid fa-check" aria-hidden="true"></i>Standardized CXO dashboards</div></div><div class="kc-ba-row kc-reveal" role="row"><div role="cell"><i class="fa-solid fa-xmark" aria-hidden="true"></i>Legacy data outside the cloud</div><i class="fa-solid fa-arrow-right" aria-hidden="true"></i><div role="cell"><i class="fa-solid fa-check" aria-hidden="true"></i>Legacy data migrated onto the AWS Cloud</div></div><div class="kc-ba-row kc-reveal" role="row"><div role="cell"><i class="fa-solid fa-xmark" aria-hidden="true"></i>No live reporting</div><i class="fa-solid fa-arrow-right" aria-hidden="true"></i><div role="cell"><i class="fa-solid fa-check" aria-hidden="true"></i>Live information and business insights</div></div><div class="kc-ba-row kc-reveal" role="row"><div role="cell"><i class="fa-solid fa-xmark" aria-hidden="true"></i>Sales, budget, marketing and cost managed separately</div><i class="fa-solid fa-arrow-right" aria-hidden="true"></i><div role="cell"><i class="fa-solid fa-check" aria-hidden="true"></i>Streamlined management and forecasting</div></div>
      </div>
    </div>
  </section>

  <!-- ================= OUTCOMES ================= -->
  <section class="kc-sec" id="kc-outcomes">
    <div class="kc-wrap">
      <div class="kc-head kc-reveal">
        <div><p class="kc-chip">03 Outcomes</p><h2>What changed for the business</h2></div>
        <p class="kc-lead">Management now possesses live information and business insights.</p>
      </div>
      <ul class="kc-out"><li class="kc-reveal" style="--d:0.00s"><i class="fa-solid fa-bolt" aria-hidden="true"></i><b>Prompt, data-led decisions</b><span>Business users are empowered to make prompt decisions by referring to in-line data.</span></li><li class="kc-reveal" style="--d:0.07s"><i class="fa-solid fa-hand-sparkles" aria-hidden="true"></i><b>Lower cost</b><span>Unnecessary costs are minimized through the migration of data to the cloud.</span></li><li class="kc-reveal" style="--d:0.14s"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><b>An integrated media business</b><span>The media business is integrated, enabling stakeholders to oversee processes and align production costs efficiently.</span></li><li class="kc-reveal" style="--d:0.00s"><i class="fa-solid fa-expand" aria-hidden="true"></i><b>Integrated manufacturing process</b><span>The manufacturing process is tightly integrated, so the business can keep an eye on process stakeholders and align production cost.</span></li><li class="kc-reveal" style="--d:0.07s"><i class="fa-solid fa-gauge-high" aria-hidden="true"></i><b>Easier management and forecasting</b><span>Managing sales, budget allocation, marketing, production costs and profit is streamlined.</span></li></ul>
      
    </div>
  </section>

  <!-- ================= DOWNLOAD ================= -->
  <section class="kc-sec" style="padding-top:0">
    <div class="kc-wrap">
      <div class="kc-dl kc-reveal">
        <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
        <div><h2>Want the same result for your business?</h2><p>Download the full case study, or talk to our team about a similar challenge in your organization.</p></div>
        <div class="kc-dl-actions">
          <a href="{{ url('/contact') }}" class="kc-btn">Request a demo <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <a href="{{ asset('images/SAP Analytics Cloud with SAP BW Integration - Case Study.pdf') }}" class="kc-btn kc-btn--line" target="_blank" rel="noopener"><i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i> Download PDF</a>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= MORE CASE STUDIES ================= -->
  <section class="kc-sec kc-sec--soft" id="kc-end">
    <div class="kc-wrap">
      <div class="kc-relhead"><h2>More case studies</h2><a href="{{ url('/industrysolutionmain') }}">View all industry solutions <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
      <div class="kc-rel"><a href="{{ url('/industrysolution') }}" class="kc-reveal"><img src="{{ asset('images/dsbuilds.jpg') }}" alt="" loading="lazy" decoding="async" width="800" height="500"><div class="kc-tags"><span>Talend</span><span>Finance</span></div><h3>Talend Case Study: Automation of Data Preparation and Upload Process</h3><p>How Talend Data Integration automated end-to-end data preparation and uploads, replacing a manual, Excel-based process and enabling planning at weekly and daily frequency.</p><em>Read the case study <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></em></a><a href="{{ url('/industrysolutiondatalake') }}" class="kc-reveal"><img src="{{ asset('images/delivieringexcellentcustomer.jpg') }}" alt="" loading="lazy" decoding="async" width="800" height="500"><div class="kc-tags"><span>BI</span><span>Banking</span></div><h3>Architecting a Unified Data Lake &amp; BI Platform for Real-Time Decisions</h3><p>Sales, finance, payroll, HR, budgeting and service-desk data from separate applications, brought into one architecture that gives management live, centralized insight.</p><em>Read the case study <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></em></a></div>
    </div>
  </section>

  <!-- ================= STICKY ACTIONS ================= -->
  <div class="kc-bar" id="kc-bar">
    <span>Powering Real-Time Insights by Integrating SAP BW with SAP Analytics Cloud</span>
    <a href="{{ asset('images/SAP Analytics Cloud with SAP BW Integration - Case Study.pdf') }}" target="_blank" rel="noopener"><i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i> PDF</a>
    <a href="{{ url('/contact') }}" class="is-main">Request a demo</a>
  </div>
</div>

@verbatim
<script type="application/ld+json">
{
 "@context": "https://schema.org",
 "@graph": [
  {
   "@type": "Article",
   "headline": "Powering Real-Time Insights and Modern Analytics by Integrating SAP BW with SAP Analytics Cloud",
   "description": "How KAN Infocom implemented SAP BW/4HANA with SAP Analytics Cloud to standardize CXO dashboards, migrate legacy data to the cloud and give management live business insight.",
   "url": "https://kaninfos.com/industrysolutionsapbw",
   "image": "https://kaninfos.com/images/beautiful-cryptocurrwncy-concept.jpg",
   "author": {
    "@type": "Organization",
    "name": "KAN Infocom",
    "url": "https://kaninfos.com"
   },
   "publisher": {
    "@type": "Organization",
    "name": "KAN Infocom",
    "logo": {
     "@type": "ImageObject",
     "url": "https://kaninfos.com/images/KANGlobal-CorporateLogo-Normal.png"
    }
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
     "name": "Industry Solutions",
     "item": "https://kaninfos.com/industrysolutionmain"
    },
    {
     "@type": "ListItem",
     "position": 3,
     "name": "Powering Real-Time Insights by Integrating SAP BW with SAP Analytics Cloud",
     "item": "https://kaninfos.com/industrysolutionsapbw"
    }
   ]
  }
 ]
}
</script>

<script>
(function () {
  var root = document.getElementById('kc-page');
  if (!root) return;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* Reveal on scroll */
  if ('IntersectionObserver' in window && !reduce) {
    root.classList.add('kc-js');
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.06 });
    Array.prototype.forEach.call(root.querySelectorAll('.kc-reveal'), function (el) { io.observe(el); });
  }

  /* Reading progress and sticky action bar */
  var bar = document.getElementById('kc-progress');
  var actions = document.getElementById('kc-bar');
  var hero = root.querySelector('.kc-hero');
  var end = document.getElementById('kc-end');
  var ticking = false;
  function update() {
    ticking = false;
    var doc = document.documentElement;
    var max = doc.scrollHeight - window.innerHeight;
    var y = window.pageYOffset || doc.scrollTop;
    if (bar) bar.style.transform = 'scaleX(' + (max > 0 ? Math.min(1, y / max) : 0) + ')';
    if (actions && hero && end) {
      var past = hero.getBoundingClientRect().bottom < 80;
      var atEnd = end.getBoundingClientRect().top < window.innerHeight;
      actions.classList.toggle('is-on', past && !atEnd);
    }
  }
  window.addEventListener('scroll', function () {
    if (!ticking) { ticking = true; window.requestAnimationFrame(update); }
  }, { passive: true });
  window.addEventListener('resize', update);
  update();
})();
</script>
@endverbatim

@endsection
