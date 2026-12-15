{{--
    Enterprise Data & AI Transformation  |  /enterprise-data-ai-transformation
    File: resources/views/enterprise-data-ai-transformation.blade.php

    The three lines below must match the way your other service pages start.
    Open resources/views/qlik.blade.php and, if its @extends / @section / navbar
    lines are different, copy them here. Nothing else in this file needs editing.
--}}
@extends('layouts.app')

@section('title', 'Enterprise Data & AI Transformation | KAN Infocom')
@section('meta_description', 'Enterprise data and AI transformation from KAN Infocom: real-time integration, cloud lakehouse migration, data governance, analytics and GenAI enablement, delivered by an authorised Qlik partner.')

@section('content')
@verbatim
<style>
.adp{--navy:#191946;--navy-deep:#0f0f30;--navy-mid:#2a2a6a;--red:#ED1C24;--red-deep:#c5121a;--red-soft:#ff8a8e;--iris:#9aa2ff;--ink:#1b1f33;--mute:#565d73;--line:#dfe2ec;--soft:#f5f6fa;
  margin:0 calc(var(--bs-gutter-x,1.5rem) * -.5);font-family:Poppins,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--ink);font-size:1rem;line-height:1.65;-webkit-font-smoothing:antialiased}
.adp *,.adp *::before,.adp *::after{box-sizing:border-box}
.adp-wrap{max-width:1200px;margin:0 auto;padding:0 24px}
.adp-sec{padding:clamp(64px,7.5vw,112px) 0;scroll-margin-top:96px}
.adp-sec--soft{background:var(--soft)}
.adp-sec--line{border-top:1px solid var(--line)}
:where(.adp) :is(h1,h2,h3,h4){font-family:inherit;margin:0}
.adp h2{font-size:clamp(1.75rem,2.9vw,2.5rem);font-weight:600;line-height:1.18;letter-spacing:-.022em;color:var(--navy);text-wrap:balance}
.adp h3{font-size:1.125rem;font-weight:600;line-height:1.35;letter-spacing:-.01em;color:var(--navy)}
:where(.adp) p{margin:0}
:where(.adp) :is(ul,ol){margin:0;padding:0;list-style:none}
.adp-label{display:flex;align-items:center;gap:12px;font-size:.875rem;font-weight:600;color:var(--red-deep);margin-bottom:18px}
.adp-label::before{content:"";width:28px;height:2px;background:var(--red)}
.adp-lead{font-size:1.0625rem;color:var(--mute);max-width:60ch;margin-top:18px}
.adp-head{display:grid;grid-template-columns:minmax(0,5fr) minmax(0,6fr);gap:clamp(24px,5vw,80px);align-items:end;margin-bottom:clamp(36px,4.5vw,60px)}
.adp-head .adp-lead{margin-top:0}

/* Buttons: 8px radius, same as the navbar "Request a Demo" button */
.adp-btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:50px;padding:0 24px;white-space:nowrap;border-radius:8px;font-weight:600;font-size:.975rem;text-decoration:none;border:1.5px solid var(--red);background:var(--red);color:#fff;transition:background .2s,border-color .2s,color .2s}
.adp-btn:hover{background:var(--red-deep);border-color:var(--red-deep);color:#fff}
.adp-btn--line{background:transparent;border-color:rgb(255 255 255 / .45);color:#fff}
.adp-btn--line:hover{background:#fff;border-color:#fff;color:var(--navy)}
.adp-btn--navy{background:var(--navy);border-color:var(--navy)}
.adp-btn--navy:hover{background:var(--navy-mid);border-color:var(--navy-mid)}
.adp-btn i{font-size:.8rem;transition:transform .2s}
.adp-btn:hover i{transform:translateX(3px)}
.adp a:focus-visible,.adp button:focus-visible,.adp summary:focus-visible{outline:3px solid var(--red-soft);outline-offset:3px;border-radius:6px}
.adp-tick li{position:relative;padding-left:30px;margin-top:12px}
.adp-tick li::before{content:"\f00c";font-family:"Font Awesome 6 Free";font-weight:900;font-size:.7rem;position:absolute;left:0;top:4px;width:18px;height:18px;border-radius:50%;display:grid;place-items:center;background:rgb(237 28 36 / .1);color:var(--red-deep)}
.adp-tick b{font-weight:600;color:var(--navy)}

/* ---------- Hero ---------- */
.adp-hero{position:relative;overflow:hidden;color:#fff;padding:clamp(136px,12vw,176px) 0 clamp(72px,8vw,104px);
  background:radial-gradient(900px 520px at 88% -8%,rgb(237 28 36 / .2),transparent 62%),radial-gradient(700px 520px at -6% 108%,rgb(92 100 255 / .26),transparent 60%),linear-gradient(180deg,var(--navy-deep),var(--navy) 70%)}
.adp-hero::before{content:"";position:absolute;inset:0;background-image:linear-gradient(rgb(255 255 255 / .045) 1px,transparent 1px),linear-gradient(90deg,rgb(255 255 255 / .045) 1px,transparent 1px);background-size:56px 56px;-webkit-mask-image:linear-gradient(180deg,#000,transparent 92%);mask-image:linear-gradient(180deg,#000,transparent 92%);pointer-events:none}
.adp-hero-grid{position:relative;display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,1fr);gap:clamp(32px,4.5vw,72px);align-items:center}
.adp-crumb{display:flex;gap:10px;align-items:center;font-size:.85rem;color:rgb(255 255 255 / .62);margin-bottom:26px}
.adp-crumb a{color:rgb(255 255 255 / .62);text-decoration:none}
.adp-crumb a:hover{color:#fff}
.adp-crumb i{font-size:.6rem}
.adp-crumb span{color:#fff}
.adp-kicker{display:flex;align-items:center;gap:12px;font-size:.95rem;font-weight:600;color:var(--red-soft);margin-bottom:20px}
.adp-kicker::before{content:"";width:28px;height:2px;background:var(--red)}
.adp-hero h1{font-size:clamp(2.2rem,4.4vw,3.55rem);font-weight:600;line-height:1.08;letter-spacing:-.03em;color:#fff;text-wrap:balance}
.adp-hero-copy>p:not(.adp-kicker){font-size:1.125rem;line-height:1.65;color:rgb(255 255 255 / .8);max-width:54ch;margin-top:24px}
.adp-hero-cta{display:flex;flex-wrap:wrap;gap:14px;margin-top:34px}
.adp-hero-proof{display:flex;flex-wrap:wrap;gap:10px 28px;margin-top:38px;padding-top:26px;border-top:1px solid rgb(255 255 255 / .14);font-size:.9rem;color:rgb(255 255 255 / .78)}
.adp-hero-proof li{display:flex;align-items:center;gap:9px}
.adp-hero-proof i{color:var(--red-soft);font-size:.85rem}

/* Blueprint diagram */
.adp-blue{border:1px solid rgb(255 255 255 / .14);border-radius:18px;background:linear-gradient(180deg,rgb(255 255 255 / .07),rgb(255 255 255 / .025));box-shadow:0 40px 80px -40px rgb(0 0 0 / .7);padding:18px 18px 14px;backdrop-filter:blur(6px)}
.adp-blue-bar{display:grid;grid-template-columns:150fr 212fr 150fr;gap:0 calc(34 / 580 * 100%);font-size:.78rem;font-weight:500;color:rgb(255 255 255 / .6);text-align:center;padding:0 0 10px;border-bottom:1px solid rgb(255 255 255 / .1);margin-bottom:6px}
.adp-blue svg{display:block;width:100%;height:auto;font-family:inherit}
.adp-blue .n{fill:rgb(255 255 255 / .055);stroke:rgb(255 255 255 / .2)}
.adp-blue .t{fill:#fff;font-size:12.5px;font-weight:500}
.adp-blue .s{fill:rgb(255 255 255 / .6);font-size:10px}
.adp-blue .core{fill:rgb(154 162 255 / .08);stroke:rgb(154 162 255 / .5)}
.adp-blue .band{fill:#fff}
.adp-blue .bt{fill:var(--navy);font-size:13px;font-weight:600}
.adp-blue .bs{fill:var(--mute);font-size:10.5px}
.adp-blue .wire{stroke:rgb(154 162 255 / .55);stroke-width:1.5;stroke-dasharray:3 5;fill:none}
.adp-blue .gov{fill:rgb(237 28 36 / .16);stroke:rgb(255 138 142 / .65)}
.adp-blue .gt{fill:#fff;font-size:11px;font-weight:500}
.adp-blue .dot{fill:var(--red-soft)}
.adp-blue .dot2{fill:#fff}
.adp-blue-foot{display:flex;justify-content:space-between;gap:12px;font-size:.78rem;color:rgb(255 255 255 / .55);padding-top:10px;border-top:1px solid rgb(255 255 255 / .1);margin-top:4px}
.adp-blue-foot span{display:flex;align-items:center;gap:7px}
.adp-blue-foot span::before{content:"";width:7px;height:7px;border-radius:50%;background:#4ade80;box-shadow:0 0 0 3px rgb(74 222 128 / .2)}

/* ---------- Client strip ---------- */
.adp-clients{border-bottom:1px solid var(--line);padding:30px 0}
.adp-clients .adp-wrap{display:flex;align-items:center;gap:clamp(20px,4vw,56px)}
.adp-clients p{flex:0 0 auto;font-size:.875rem;font-weight:500;color:var(--mute);max-width:150px;line-height:1.4}
.adp-clients ul{flex:1;display:flex;align-items:center;justify-content:space-between;gap:20px 36px;flex-wrap:wrap}
.adp-clients img{height:34px;width:auto;max-width:132px;object-fit:contain;filter:grayscale(1);opacity:.72;transition:filter .2s,opacity .2s}
.adp-clients img:hover{filter:none;opacity:1}

/* ---------- Comparison table ---------- */
.adp-table{width:100%;border-collapse:separate;border-spacing:0;border:1px solid var(--line);border-radius:14px;overflow:hidden;background:#fff}
.adp-table th,.adp-table td{padding:20px 24px;text-align:left;vertical-align:top;border-top:1px solid var(--line)}
.adp-table thead th{border-top:0;font-size:.875rem;font-weight:600;color:var(--mute);background:var(--soft)}
.adp-table thead th:last-child{background:var(--navy);color:#fff}
.adp-table tbody th{width:20%;font-weight:600;color:var(--navy)}
.adp-table td{width:40%;color:var(--mute)}
.adp-table td b{display:block;font-weight:600;color:var(--ink)}
.adp-table td:last-child{background:rgb(25 25 70 / .028);border-left:1px solid var(--line)}
.adp-table td:last-child b{color:var(--navy)}
.adp-table td:last-child b::before{content:"\f00c";font-family:"Font Awesome 6 Free";font-weight:900;font-size:.72rem;color:var(--red);margin-right:9px}
.adp-table td:nth-child(2) b{color:var(--mute)}

/* ---------- Architecture explorer ---------- */
.adp-dark{background:linear-gradient(180deg,var(--navy-deep),var(--navy));color:#fff}
.adp-dark h2{color:#fff}
.adp-dark .adp-label{color:var(--red-soft)}
.adp-dark .adp-lead{color:rgb(255 255 255 / .74)}
.adp-arch-tabs{display:grid;grid-template-columns:repeat(6,1fr);position:relative}
.adp-arch-tabs::before{content:"";position:absolute;left:calc(100% / 12);right:calc(100% / 12);top:22px;height:2px;background:linear-gradient(90deg,rgb(154 162 255 / .2),rgb(154 162 255 / .7),rgb(255 138 142 / .7))}
.adp-arch-tabs button{position:relative;display:flex;flex-direction:column;align-items:center;gap:12px;padding:0 6px 18px;font:inherit;color:rgb(255 255 255 / .68);background:none;border:0;border-bottom:2px solid transparent;cursor:pointer;text-align:center;transition:color .2s}
.adp-arch-tabs button i{width:46px;height:46px;border-radius:12px;display:grid;place-items:center;font-size:1rem;background:#1c1c50;border:1px solid rgb(255 255 255 / .2);color:#fff;transition:background .2s,border-color .2s,transform .2s}
.adp-arch-tabs button b{font-weight:600;font-size:.95rem;line-height:1.3}
.adp-arch-tabs button small{display:block;font-size:.78rem;font-weight:400;color:rgb(255 255 255 / .5);margin-top:2px}
.adp-arch-tabs button:hover{color:#fff}
.adp-arch-tabs button:hover i{border-color:rgb(255 255 255 / .55)}
.adp-arch-tabs button[aria-selected="true"]{color:#fff;border-bottom-color:var(--red)}
.adp-arch-tabs button[aria-selected="true"] i{background:var(--red);border-color:var(--red);transform:scale(1.08)}
.adp-arch-panel{display:grid;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr) minmax(0,1fr);gap:clamp(24px,4vw,56px);border:1px solid rgb(255 255 255 / .14);border-top:0;border-radius:0 0 16px 16px;background:rgb(255 255 255 / .04);padding:clamp(26px,3.4vw,44px)}
.adp-arch-panel[hidden]{display:none}
.adp-arch-panel h3{color:#fff;font-size:1.5rem;letter-spacing:-.02em;margin-bottom:12px}
.adp-arch-panel p{color:rgb(255 255 255 / .76)}
.adp-arch-panel h4{font-size:.85rem;font-weight:600;color:var(--red-soft);margin-bottom:6px}
.adp-arch-panel .adp-tick li{color:rgb(255 255 255 / .84);font-size:.95rem}
.adp-arch-panel .adp-tick li::before{background:rgb(255 138 142 / .16);color:var(--red-soft)}
.adp-tags{display:flex;flex-wrap:wrap;gap:8px;margin-top:14px}
.adp-tags li{font-size:.84rem;font-weight:500;padding:6px 13px;border-radius:6px;border:1px solid rgb(255 255 255 / .18);color:rgb(255 255 255 / .9);background:rgb(255 255 255 / .05)}

/* ---------- Services ledger ---------- */
.adp-ledger{display:grid;grid-template-columns:repeat(3,1fr);border:1px solid var(--line);border-radius:14px;overflow:hidden;background:var(--line);gap:1px}
.adp-ledger article{background:#fff;padding:34px 30px 30px;display:flex;flex-direction:column;transition:background .2s}
.adp-ledger article:hover{background:#fbfbfe}
.adp-ledger i.adp-glyph{font-size:1.35rem;color:var(--navy);margin-bottom:22px;transition:color .2s}
.adp-ledger article:hover i.adp-glyph{color:var(--red)}
.adp-ledger p{color:var(--mute);font-size:.96rem;margin-top:10px}
.adp-ledger dl{margin:auto 0 0;padding-top:22px}
.adp-ledger dt{font-size:.8rem;font-weight:600;color:var(--navy);margin-top:20px;padding-top:16px;border-top:1px solid var(--line)}
.adp-ledger dd{margin:4px 0 0;font-size:.88rem;color:var(--mute)}

/* ---------- Industries ---------- */
.adp-ind{display:grid;grid-template-columns:repeat(5,1fr);gap:0;border-top:1px solid var(--line)}
.adp-ind li{padding:28px 22px 4px 0;border-right:1px solid var(--line);margin-right:22px}
.adp-ind li:last-child{border-right:0;margin-right:0}
.adp-ind i{color:var(--red);font-size:1.15rem;margin-bottom:16px;display:block}
.adp-ind b{display:block;font-weight:600;color:var(--navy);font-size:1.02rem;margin-bottom:6px}
.adp-ind span{display:block;font-size:.9rem;color:var(--mute);line-height:1.55}

/* ---------- Roadmap ---------- */
.adp-road{display:grid;grid-template-columns:repeat(5,1fr);counter-reset:rd;position:relative}
.adp-road::before{content:"";position:absolute;left:0;right:0;top:19px;height:2px;background:var(--line)}
.adp-road li{counter-increment:rd;position:relative;padding:64px 28px 0 0}
.adp-road li::before{content:counter(rd);position:absolute;left:0;top:0;width:40px;height:40px;border-radius:50%;display:grid;place-items:center;background:#fff;border:2px solid var(--navy);color:var(--navy);font-weight:600;font-size:.95rem}
.adp-sec--soft .adp-road li::before{background:var(--soft)}
.adp-road li:last-child::before{background:var(--red);border-color:var(--red);color:#fff}
.adp-road b{display:block;font-size:1.15rem;font-weight:600;color:var(--navy);letter-spacing:-.01em}
.adp-road em{display:block;font-style:normal;font-size:.85rem;font-weight:500;color:var(--red-deep);margin:2px 0 10px}
.adp-road span{display:block;font-size:.92rem;color:var(--mute);line-height:1.6}

/* ---------- Split rows ---------- */
.adp-split{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:clamp(32px,6vw,96px);align-items:center}
.adp-split--top{align-items:start}
.adp-card{background:#fff;border:1px solid var(--line);border-radius:16px;box-shadow:0 30px 60px -40px rgb(25 25 70 / .45)}

/* Readiness check */
.adp-rc{padding:clamp(22px,2.6vw,32px)}
.adp-rc-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px}
.adp-rc-top h3{font-size:1rem}
.adp-rc-top span{font-size:.85rem;color:var(--mute)}
.adp-check{display:grid;gap:8px;border:0;padding:0;margin:0;min-width:0}
.adp-check label{position:relative;display:flex;gap:14px;align-items:flex-start;border:1px solid var(--line);border-radius:10px;padding:13px 16px;cursor:pointer;font-size:.94rem;line-height:1.5;transition:border-color .15s,background .15s}
.adp-check label:hover{border-color:#aeb4cc}
.adp-check input{position:absolute;opacity:0;width:1px;height:1px}
.adp-check label>i{flex:0 0 20px;height:20px;border-radius:5px;border:1.5px solid #aeb4cc;display:grid;place-items:center;color:transparent;font-size:.66rem;margin-top:2px;transition:.15s}
.adp-check label:has(input:checked){border-color:var(--navy);background:var(--soft)}
.adp-check label:has(input:checked)>i{background:var(--navy);border-color:var(--navy);color:#fff}
.adp-check label:has(input:focus-visible){outline:3px solid var(--red-soft);outline-offset:2px}
.adp-score{margin-top:22px;padding-top:20px;border-top:1px solid var(--line)}
.adp-meter{display:grid;grid-template-columns:repeat(6,1fr);gap:5px;margin-bottom:16px}
.adp-meter i{height:6px;border-radius:6px;background:#e2e5ef;transition:background .25s}
.adp-meter i.on{background:var(--navy)}
.adp-meter i.on:last-child{background:var(--red)}
.adp-score b{display:block;font-size:1.2rem;font-weight:600;color:var(--navy);letter-spacing:-.01em}
.adp-score p{font-size:.93rem;color:var(--mute);margin:6px 0 20px;min-height:3.1em}

/* Why KAN */
.adp-facts{display:grid;grid-template-columns:1fr 1fr;gap:1px;background:var(--line);overflow:hidden}
.adp-facts div{background:#fff;padding:26px 24px}
.adp-facts i{color:var(--red);font-size:1.1rem;margin-bottom:14px;display:block}
.adp-facts b{display:block;font-weight:600;color:var(--navy);line-height:1.35}
.adp-facts span{display:block;font-size:.88rem;color:var(--mute);margin-top:4px;line-height:1.5}
.adp-related{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-top:clamp(40px,5vw,64px)}
.adp-related a{display:flex;flex-direction:column;gap:6px;padding:22px 22px 20px;border:1px solid var(--line);border-radius:12px;background:#fff;text-decoration:none;color:var(--mute);font-size:.9rem;line-height:1.5;transition:border-color .2s,box-shadow .2s}
.adp-related a b{display:flex;justify-content:space-between;align-items:center;gap:10px;font-weight:600;font-size:1rem;color:var(--navy)}
.adp-related a b i{font-size:.75rem;color:var(--red);transition:transform .2s}
.adp-related a:hover{border-color:var(--navy);box-shadow:0 18px 34px -24px rgb(25 25 70 / .5)}
.adp-related a:hover b i{transform:translateX(4px)}

/* FAQ */
.adp-faqgrid{display:grid;grid-template-columns:minmax(0,4fr) minmax(0,7fr);gap:clamp(28px,6vw,96px);align-items:start}
.adp-faq details{border-bottom:1px solid var(--line)}
.adp-faq details:first-child{border-top:1px solid var(--line)}
.adp-faq summary{cursor:pointer;list-style:none;padding:22px 48px 22px 0;font-weight:600;font-size:1.05rem;color:var(--navy);position:relative}
.adp-faq summary::-webkit-details-marker{display:none}
.adp-faq summary::after{content:"\2b";font-family:"Font Awesome 6 Free";font-weight:900;font-size:.85rem;position:absolute;right:6px;top:50%;transform:translateY(-50%);color:var(--red-deep);transition:transform .2s}
.adp-faq details[open] summary::after{transform:translateY(-50%) rotate(45deg)}
.adp-faq summary:hover{color:var(--red-deep)}
.adp-faq details p{padding:0 48px 24px 0;color:var(--mute);max-width:68ch}

/* CTA */
.adp-cta{background:radial-gradient(700px 380px at 100% 0,rgb(237 28 36 / .28),transparent 65%),linear-gradient(180deg,var(--navy),var(--navy-deep));color:#fff;padding:clamp(56px,6.5vw,88px) 0}
.adp-cta .adp-wrap{display:grid;grid-template-columns:minmax(0,1.4fr) auto;gap:32px 64px;align-items:center}
.adp-cta h2{color:#fff}
.adp-cta p{color:rgb(255 255 255 / .78);font-size:1.0625rem;max-width:58ch;margin-top:14px}
.adp-cta-actions{display:flex;flex-wrap:wrap;gap:14px}
.adp-legal{font-size:.78rem;color:var(--mute);text-align:center;padding:20px 24px;margin:0;line-height:1.6}

@media (max-width:1099px){
  .adp-ind{grid-template-columns:repeat(3,1fr)}
  .adp-ind li:nth-child(3){border-right:0;margin-right:0}
  .adp-ind li:nth-child(n+4){border-top:1px solid var(--line)}
  .adp-related{grid-template-columns:repeat(2,1fr)}
}
@media (max-width:991px){
  .adp-hero-grid,.adp-head,.adp-split,.adp-faqgrid,.adp-cta .adp-wrap{grid-template-columns:minmax(0,1fr)}
  .adp-head{align-items:start;gap:16px}
  .adp-blue{max-width:620px}
  .adp-ledger{grid-template-columns:repeat(2,1fr)}
  .adp-arch-panel{grid-template-columns:minmax(0,1fr)}
  .adp-arch-tabs{display:flex;overflow-x:auto;gap:4px;scrollbar-width:thin;border-bottom:1px solid rgb(255 255 255 / .14)}
  .adp-arch-tabs::before{display:none}
  .adp-arch-tabs button{flex:0 0 112px;padding-top:4px}
  .adp-arch-tabs button small{display:none}
  .adp-arch-panel{border-radius:0 0 16px 16px}
  .adp-road{grid-template-columns:minmax(0,1fr);gap:0}
  .adp-road::before{left:19px;right:auto;top:0;bottom:0;width:2px;height:auto}
  .adp-road li{padding:6px 0 30px 64px}
  .adp-clients .adp-wrap{flex-direction:column;align-items:flex-start}
  .adp-clients p{max-width:none}
  .adp-clients ul{justify-content:flex-start}
}
@media (max-width:640px){
  .adp-wrap{padding:0 18px}
  .adp-hero{padding-top:116px}
  .adp-ledger,.adp-facts,.adp-related{grid-template-columns:minmax(0,1fr)}
  .adp-ind{grid-template-columns:minmax(0,1fr)}
  .adp-ind li{border-right:0;margin-right:0;padding:22px 0;border-top:1px solid var(--line)}
  .adp-ind li:first-child{border-top:0}
  .adp-btn{width:100%}
  .adp-hero-proof{flex-direction:column}
  .adp-blue{padding:12px 10px 10px;border-radius:14px}
  .adp-blue-bar,.adp-blue-foot{font-size:.68rem}
  /* table becomes stacked cards */
  .adp-table,.adp-table tbody,.adp-table tr,.adp-table th,.adp-table td{display:block;width:100%}
  .adp-table thead{display:none}
  .adp-table tbody th{background:var(--soft);padding:14px 18px;width:100%}
  .adp-table td{width:100%}
  .adp-table td{padding:14px 18px}
  .adp-table td:last-child{border-left:0}
  .adp-table td::before{content:attr(data-col);display:block;font-size:.76rem;font-weight:600;color:var(--mute);margin-bottom:2px}
}
@media (prefers-reduced-motion:reduce){
  .adp *{transition:none!important}
  .adp-blue .dot,.adp-blue .dot2{display:none}
  html{scroll-behavior:auto}
}
</style>
@endverbatim


<div class="adp">

  <!-- ================= HERO ================= -->
  <section class="adp-hero" aria-labelledby="adp-hero-title">
    <div class="adp-wrap adp-hero-grid">
      <div class="adp-hero-copy">
        <p class="adp-kicker">Enterprise Data &amp; AI Transformation</p>
        <h1 id="adp-hero-title">Modernise your data platform for the age of AI</h1>
        <p>AI is only as good as the data underneath it. KAN Infocom moves you from legacy warehouses, nightly batch jobs and static reports to an open, governed, real-time platform that analytics, machine learning and AI agents can all rely on.</p>
        <div class="adp-hero-cta">
          <a href="{{ url('/contact') }}" class="adp-btn">Book a platform assessment <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          <a href="#adp-architecture" class="adp-btn adp-btn--line">Explore the architecture</a>
        </div>
        <ul class="adp-hero-proof">
          <li><i class="fa-solid fa-certificate" aria-hidden="true"></i>Authorised Qlik partner</li>
          <li><i class="fa-solid fa-location-dot" aria-hidden="true"></i>Delivery centre in Navi Mumbai, office in Dubai</li>
          <li><i class="fa-solid fa-layer-group" aria-hidden="true"></i>From source system to AI, one team</li>
        </ul>
      </div>

      <div class="adp-blue" role="img" aria-label="Diagram: data flows from source systems through real-time ingestion, an open lakehouse and governed data products to dashboards, predictive models, AI assistants and business applications.">
        <div class="adp-blue-bar" aria-hidden="true"><span>Your systems</span><span>AI + data platform</span><span>Where it is used</span></div>
        <svg viewBox="0 0 580 404" aria-hidden="true" focusable="false">
          <path class="wire" id="adp-w1" d="M150 54H184"/><path class="wire" id="adp-w5" d="M396 54H430"/>
          <path class="wire" id="adp-w2" d="M150 138H184"/><path class="wire" id="adp-w6" d="M396 138H430"/>
          <path class="wire" id="adp-w3" d="M150 222H184"/><path class="wire" id="adp-w7" d="M396 222H430"/>
          <path class="wire" id="adp-w4" d="M150 306H184"/><path class="wire" id="adp-w8" d="M396 306H430"/>
          <g><rect class="n" x=".5" y="26" width="149" height="56" rx="10"/><text class="t" x="16" y="50">ERP and SAP</text><text class="s" x="16" y="67">Finance, operations</text></g>
          <g><rect class="n" x=".5" y="110" width="149" height="56" rx="10"/><text class="t" x="16" y="134">Core systems</text><text class="s" x="16" y="151">Policy and claims</text></g>
          <g><rect class="n" x=".5" y="194" width="149" height="56" rx="10"/><text class="t" x="16" y="218">CRM and SaaS</text><text class="s" x="16" y="235">Sales, service, HR</text></g>
          <g><rect class="n" x=".5" y="278" width="149" height="56" rx="10"/><text class="t" x="16" y="302">Files and streams</text><text class="s" x="16" y="319">APIs, IoT, documents</text></g>
          <rect class="core" x="184.5" y="12.5" width="211" height="336" rx="14"/>
          <g><rect class="band" x="198" y="28" width="184" height="84" rx="10"/><text class="bt" x="216" y="60">Real-time ingestion</text><text class="bs" x="216" y="78">Change data capture,</text><text class="bs" x="216" y="92">automated pipelines</text></g>
          <path class="wire" d="M290 112V138"/>
          <g><rect class="band" x="198" y="138" width="184" height="84" rx="10"/><text class="bt" x="216" y="170">Open lakehouse</text><text class="bs" x="216" y="188">Elastic cloud storage</text><text class="bs" x="216" y="202">and compute</text></g>
          <path class="wire" d="M290 222V248"/>
          <g><rect class="band" x="198" y="248" width="184" height="84" rx="10"/><text class="bt" x="216" y="280">Data products</text><text class="bs" x="216" y="298">Shared definitions,</text><text class="bs" x="216" y="312">ready for AI</text></g>
          <rect class="gov" x=".5" y="364.5" width="579" height="34" rx="9"/>
          <text class="gt" x="290" y="386" text-anchor="middle">Quality, lineage and access control across every layer</text>
          <g><rect class="n" x="430.5" y="26" width="149" height="56" rx="10"/><text class="t" x="446" y="50">Dashboards</text><text class="s" x="446" y="67">Self-service BI</text></g>
          <g><rect class="n" x="430.5" y="110" width="149" height="56" rx="10"/><text class="t" x="446" y="134">Predictive models</text><text class="s" x="446" y="151">Forecasts and risk</text></g>
          <g><rect class="n" x="430.5" y="194" width="149" height="56" rx="10"/><text class="t" x="446" y="218">AI assistants</text><text class="s" x="446" y="235">Ask in plain words</text></g>
          <g><rect class="n" x="430.5" y="278" width="149" height="56" rx="10"/><text class="t" x="446" y="302">Business apps</text><text class="s" x="446" y="319">Alerts, automation</text></g>
          <circle class="dot" r="3"><animateMotion dur="2.4s" begin="0.0s" repeatCount="indefinite"><mpath href="#adp-w1"/></animateMotion></circle>
          <circle class="dot" r="3"><animateMotion dur="2.4s" begin="-0.6s" repeatCount="indefinite"><mpath href="#adp-w2"/></animateMotion></circle>
          <circle class="dot" r="3"><animateMotion dur="2.4s" begin="-1.2s" repeatCount="indefinite"><mpath href="#adp-w3"/></animateMotion></circle>
          <circle class="dot" r="3"><animateMotion dur="2.4s" begin="-1.8s" repeatCount="indefinite"><mpath href="#adp-w4"/></animateMotion></circle>
          <circle class="dot2" r="3"><animateMotion dur="2.4s" begin="-0.3s" repeatCount="indefinite"><mpath href="#adp-w5"/></animateMotion></circle>
          <circle class="dot2" r="3"><animateMotion dur="2.4s" begin="-0.9s" repeatCount="indefinite"><mpath href="#adp-w6"/></animateMotion></circle>
          <circle class="dot2" r="3"><animateMotion dur="2.4s" begin="-1.5s" repeatCount="indefinite"><mpath href="#adp-w7"/></animateMotion></circle>
          <circle class="dot2" r="3"><animateMotion dur="2.4s" begin="-2.1s" repeatCount="indefinite"><mpath href="#adp-w8"/></animateMotion></circle>
        </svg>
        <div class="adp-blue-foot" aria-hidden="true"><span>Data moving as it changes</span><em style="font-style:normal">Reference blueprint</em></div>
      </div>
    </div>
  </section>

  <!-- ================= CLIENTS ================= -->
  <div class="adp-clients" id="adp-clients">
    <div class="adp-wrap">
      <p>Enterprises that work with KAN Infocom</p>
      <ul>
        <li><img src="{{ asset('ourclientimages/HDFC_ERGO_Logo_2025.png') }}" alt="HDFC ERGO General Insurance" loading="lazy" onerror="this.parentNode.remove()"></li>
        <li><img src="{{ asset('ourclientimages/Kotak_Mahindra_Bank_logo-scaled.png') }}" alt="Kotak Mahindra Bank" loading="lazy" onerror="this.parentNode.remove()"></li>
        <li><img src="{{ asset('ourclientimages/Axis_Bank_logo.svg.png') }}" alt="Axis Bank" loading="lazy" onerror="this.parentNode.remove()"></li>
        <li><img src="{{ asset('ourclientimages/tata-aia.png') }}" alt="Tata AIA Life Insurance" loading="lazy" onerror="this.parentNode.remove()"></li>
        <li><img src="{{ asset('ourclientimages/HDFCLife25Yearslogo.png') }}" alt="HDFC Life" loading="lazy" onerror="this.parentNode.remove()"></li>
        <li><img src="{{ asset('ourclientimages/piramal-pharma-logo.png') }}" alt="Piramal Pharma Solutions" loading="lazy" onerror="this.parentNode.remove()"></li>
        <li><img src="{{ asset('ourclientimages/LogoHolcim2021.svg.png') }}" alt="Holcim" loading="lazy" onerror="this.parentNode.remove()"></li>
      </ul>
    </div>
  </div>

  <!-- ================= WHY MODERNISE ================= -->
  <section class="adp-sec" id="adp-why">
    <div class="adp-wrap">
      <div class="adp-head">
        <div>
          <p class="adp-label">Why modernise now</p>
          <h2>Yesterday's platform was built for reports. Today's has to feed AI.</h2>
        </div>
        <p class="adp-lead">Most enterprise data estates were designed to answer last month's questions. AI needs data that is current, trusted and explained. This is the shift we help you make.</p>
      </div>
      <table class="adp-table">
        <thead><tr><th scope="col"><span class="visually-hidden">Area</span></th><th scope="col">Legacy data estate</th><th scope="col">Modern AI + data platform</th></tr></thead>
        <tbody>
          <tr><th scope="row">Data freshness</th><td data-col="Legacy data estate"><b>Nightly batch ETL</b>Data is a day old before anyone sees it.</td><td data-col="Modern AI + data platform"><b>Real-time pipelines</b>Changes flow from source to target as they happen.</td></tr>
          <tr><th scope="row">Infrastructure</th><td data-col="Legacy data estate"><b>On-premise warehouse</b>Fixed capacity, costly upgrades, closed formats.</td><td data-col="Modern AI + data platform"><b>Cloud lakehouse</b>Elastic compute on open table formats. Pay for what you use.</td></tr>
          <tr><th scope="row">Ownership</th><td data-col="Legacy data estate"><b>Silos and spreadsheets</b>Every team keeps its own version of the numbers.</td><td data-col="Modern AI + data platform"><b>Governed data products</b>Shared definitions, named owners, quality on the label.</td></tr>
          <tr><th scope="row">Analytics</th><td data-col="Legacy data estate"><b>Static dashboards</b>They show what happened and stop there.</td><td data-col="Modern AI + data platform"><b>Conversational and predictive</b>Ask in plain language and see what is likely next.</td></tr>
          <tr><th scope="row">AI</th><td data-col="Legacy data estate"><b>Pilots that stall</b>Models starved of clean, connected data.</td><td data-col="Modern AI + data platform"><b>AI in production</b>Assistants and agents grounded in data the business trusts.</td></tr>
        </tbody>
      </table>
    </div>
  </section>

  <!-- ================= ARCHITECTURE ================= -->
  <section class="adp-sec adp-dark" id="adp-architecture">
    <div class="adp-wrap">
      <div class="adp-head">
        <div>
          <p class="adp-label">Reference architecture</p>
          <h2>Six layers, one platform</h2>
        </div>
        <p class="adp-lead">Select a layer to see what it does and what we modernise in it. You do not have to rebuild all six at once. We start where the pain is.</p>
      </div>

      <div class="adp-arch-tabs" role="tablist" aria-label="Platform layers">
        <button type="button" role="tab" id="adp-tab-1" aria-controls="adp-panel-1" aria-selected="true"><i class="fa-solid fa-database" aria-hidden="true"></i><span><b>Sources</b><small>Where data is born</small></span></button>
        <button type="button" role="tab" id="adp-tab-2" aria-controls="adp-panel-2" aria-selected="false" tabindex="-1"><i class="fa-solid fa-right-left" aria-hidden="true"></i><span><b>Ingest</b><small>Move it as it changes</small></span></button>
        <button type="button" role="tab" id="adp-tab-3" aria-controls="adp-panel-3" aria-selected="false" tabindex="-1"><i class="fa-solid fa-cubes-stacked" aria-hidden="true"></i><span><b>Store</b><small>Lakehouse, warehouse</small></span></button>
        <button type="button" role="tab" id="adp-tab-4" aria-controls="adp-panel-4" aria-selected="false" tabindex="-1"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><span><b>Govern</b><small>Quality, lineage, access</small></span></button>
        <button type="button" role="tab" id="adp-tab-5" aria-controls="adp-panel-5" aria-selected="false" tabindex="-1"><i class="fa-solid fa-brain" aria-hidden="true"></i><span><b>Analyse</b><small>BI, ML, GenAI, agents</small></span></button>
        <button type="button" role="tab" id="adp-tab-6" aria-controls="adp-panel-6" aria-selected="false" tabindex="-1"><i class="fa-solid fa-bolt" aria-hidden="true"></i><span><b>Activate</b><small>Insight into action</small></span></button>
      </div>

      <div class="adp-arch-panel" role="tabpanel" id="adp-panel-1" aria-labelledby="adp-tab-1" tabindex="0">
        <div><h3>Sources</h3><p>Core systems hold the facts of your business, usually in formats and locations that were never meant to be shared. We connect them without disturbing the applications your operations depend on.</p></div>
        <div><h4>What we modernise</h4><ul class="adp-tick"><li>Inventory of systems, owners and data flows</li><li>Low-impact connectivity to production systems</li><li>Retirement of fragile file drops and manual extracts</li></ul></div>
        <div><h4>Typical sources</h4><ul class="adp-tags"><li>ERP and SAP</li><li>Core banking and policy systems</li><li>CRM and SaaS apps</li><li>Mainframe</li><li>Files and APIs</li><li>IoT and streams</li></ul></div>
      </div>
      <div class="adp-arch-panel" role="tabpanel" id="adp-panel-2" aria-labelledby="adp-tab-2" tabindex="0" hidden>
        <div><h3>Ingest and integrate</h3><p>Batch windows give way to continuous delivery. Change data capture reads changes from the source log and applies only those changes to the target, so data stays fresh and source systems stay fast.</p></div>
        <div><h4>What we modernise</h4><ul class="adp-tick"><li>Hand-coded ETL replaced with automated pipelines</li><li>Real-time replication alongside scheduled loads</li><li>Application and API integration with quality checks</li></ul></div>
        <div><h4>Typical technology</h4><ul class="adp-tags"><li>Qlik Talend Cloud</li><li>Qlik Replicate</li><li>Change data capture</li><li>ELT pipelines</li><li>Streaming</li></ul></div>
      </div>
      <div class="adp-arch-panel" role="tabpanel" id="adp-panel-3" aria-labelledby="adp-tab-3" tabindex="0" hidden>
        <div><h3>Store and transform</h3><p>One elastic foundation for structured and unstructured data. Open table formats mean any engine can query the same tables, and transformations run where the data lives.</p></div>
        <div><h4>What we modernise</h4><ul class="adp-tick"><li>Warehouse migration from on-premise to cloud</li><li>Lakehouse design with layered, reusable models</li><li>Cost and performance tuning of compute and storage</li></ul></div>
        <div><h4>Typical technology</h4><ul class="adp-tags"><li>Cloud data warehouse</li><li>Open lakehouse</li><li>Apache Iceberg</li><li>Warehouse automation</li><li>Push-down SQL</li></ul></div>
      </div>
      <div class="adp-arch-panel" role="tabpanel" id="adp-panel-4" aria-labelledby="adp-tab-4" tabindex="0" hidden>
        <div><h3>Trust and govern</h3><p>AI multiplies whatever it is given, including errors. This layer makes quality measurable and ownership visible, so people and models know how far each data set can be trusted.</p></div>
        <div><h4>What we modernise</h4><ul class="adp-tick"><li>Quality rules and scoring inside the pipeline</li><li>Catalogue, business glossary and lineage</li><li>Role-based access, masking and audit trails</li></ul></div>
        <div><h4>Typical capabilities</h4><ul class="adp-tags"><li>Data quality</li><li>Data catalogue</li><li>Lineage and impact analysis</li><li>Data products</li><li>Access policies</li></ul></div>
      </div>
      <div class="adp-arch-panel" role="tabpanel" id="adp-panel-5" aria-labelledby="adp-tab-5" tabindex="0" hidden>
        <div><h3>Analytics and AI</h3><p>The same governed data serves dashboards, predictive models and AI assistants. Business users ask questions in plain language and get answers they can trace back to source.</p></div>
        <div><h4>What we modernise</h4><ul class="adp-tick"><li>Legacy reports rebuilt as interactive analytics</li><li>No-code predictive models for analysts</li><li>GenAI assistants grounded in your own data</li></ul></div>
        <div><h4>Typical technology</h4><ul class="adp-tags"><li>Qlik Sense</li><li>Vizlib</li><li>Predictive AI</li><li>Conversational analytics</li><li>Retrieval-augmented generation</li><li>AI agents</li></ul></div>
      </div>
      <div class="adp-arch-panel" role="tabpanel" id="adp-panel-6" aria-labelledby="adp-tab-6" tabindex="0" hidden>
        <div><h3>Activate</h3><p>Insight earns its keep when it changes what happens next. We put analytics inside the applications people already use and trigger workflows when the data says something needs attention.</p></div>
        <div><h4>What we modernise</h4><ul class="adp-tick"><li>Embedded analytics in portals and products</li><li>Alerts and automated workflows on data events</li><li>Scheduled, governed report distribution</li></ul></div>
        <div><h4>Typical capabilities</h4><ul class="adp-tags"><li>Embedded analytics</li><li>Workflow automation</li><li>Alerting</li><li>Reporting</li><li>Reverse integration</li></ul></div>
      </div>
    </div>
  </section>

  <!-- ================= SERVICES ================= -->
  <section class="adp-sec" id="adp-services">
    <div class="adp-wrap">
      <div class="adp-head">
        <div>
          <p class="adp-label">What we deliver</p>
          <h2>Modernisation services, end to end</h2>
        </div>
        <p class="adp-lead">Take the whole programme or the one piece you need. Each service stands on its own and fits into the same target architecture.</p>
      </div>
      <div class="adp-ledger">
        <article><i class="adp-glyph fa-solid fa-compass-drafting" aria-hidden="true"></i><h3>Platform assessment and roadmap</h3><p>A clear view of where your data estate stands, a target architecture and a phased plan with costs and priorities.</p><dl><dt>You receive</dt><dd>Current-state audit, target architecture, business case</dd></dl></article>
        <article><i class="adp-glyph fa-solid fa-cloud-arrow-up" aria-hidden="true"></i><h3>Cloud and lakehouse migration</h3><p>Warehouses, marts and reporting databases moved to a cloud platform, validated at every step, with no surprise downtime.</p><dl><dt>You receive</dt><dd>Migrated workloads, reconciliation reports, cost baseline</dd></dl></article>
        <article><i class="adp-glyph fa-solid fa-right-left" aria-hidden="true"></i><h3>Real-time data integration</h3><p>Brittle batch jobs replaced with automated pipelines that keep analytics and AI supplied with current data.</p><dl><dt>You receive</dt><dd>Change data capture, ELT pipelines, API integration</dd></dl></article>
        <article><i class="adp-glyph fa-solid fa-shield-halved" aria-hidden="true"></i><h3>Data quality and governance</h3><p>Rules, ownership and lineage that make data trustworthy enough for regulators, executives and AI models alike.</p><dl><dt>You receive</dt><dd>Quality scoring, catalogue and lineage, data products</dd></dl></article>
        <article><i class="adp-glyph fa-solid fa-chart-line" aria-hidden="true"></i><h3>Analytics and BI modernisation</h3><p>Report sprawl consolidated into governed, interactive analytics that answer the next question as well as the first.</p><dl><dt>You receive</dt><dd>Rationalised reports, self-service BI, embedded analytics</dd></dl></article>
        <article><i class="adp-glyph fa-solid fa-wand-magic-sparkles" aria-hidden="true"></i><h3>AI and GenAI enablement</h3><p>Predictive models, conversational analytics and AI assistants built on governed data, with people in control of every decision.</p><dl><dt>You receive</dt><dd>Predictive models, AI assistants, agentic workflows</dd></dl></article>
      </div>
    </div>
  </section>

  <!-- ================= INDUSTRIES ================= -->
  <section class="adp-sec adp-sec--line" id="adp-industries">
    <div class="adp-wrap">
      <div class="adp-head">
        <div>
          <p class="adp-label">Where it pays off</p>
          <h2>Built around the questions your industry asks</h2>
        </div>
        <p class="adp-lead">The architecture is the same everywhere. The data products on top of it are shaped by the decisions each business has to make.</p>
      </div>
      <ul class="adp-ind">
        <li><i class="fa-solid fa-building-columns" aria-hidden="true"></i><b>Banking</b><span>Customer 360, risk and regulatory reporting on data that reconciles.</span></li>
        <li><i class="fa-solid fa-umbrella" aria-hidden="true"></i><b>Insurance</b><span>Claims, persistency and distribution analytics from policy systems in near real time.</span></li>
        <li><i class="fa-solid fa-flask" aria-hidden="true"></i><b>Pharma</b><span>Supply, quality and commercial data brought together with full traceability.</span></li>
        <li><i class="fa-solid fa-industry" aria-hidden="true"></i><b>Manufacturing</b><span>Plant, inventory and SAP data combined for demand and production planning.</span></li>
        <li><i class="fa-solid fa-truck-fast" aria-hidden="true"></i><b>Logistics</b><span>Shipment visibility and exception alerts across partners and platforms.</span></li>
      </ul>
    </div>
  </section>

  <!-- ================= ROADMAP ================= -->
  <section class="adp-sec adp-sec--soft" id="adp-roadmap">
    <div class="adp-wrap">
      <div class="adp-head">
        <div>
          <p class="adp-label">How we work</p>
          <h2>A phased roadmap that pays back early</h2>
        </div>
        <p class="adp-lead">No big-bang cutover. Each phase delivers something the business can use, and the old platform keeps running until the new one has proved itself.</p>
      </div>
      <ol class="adp-road">
        <li><b>Assess</b><em>Know where you stand</em><span>Audit sources, pipelines, reports and costs. Agree the outcomes that matter.</span></li>
        <li><b>Blueprint</b><em>Design the target</em><span>Target architecture, tooling choices, governance model and migration waves.</span></li>
        <li><b>Migrate</b><em>Move in waves</em><span>Shift workloads domain by domain, running old and new in parallel and reconciling results.</span></li>
        <li><b>Activate</b><em>Put AI to work</em><span>Launch analytics, predictive models and AI assistants on the new foundation.</span></li>
        <li><b>Operate</b><em>Keep it healthy</em><span>Monitoring, cost control, enablement and support for your own team.</span></li>
      </ol>
    </div>
  </section>

  <!-- ================= READINESS CHECK ================= -->
  <section class="adp-sec" id="adp-readiness">
    <div class="adp-wrap adp-split">
      <div>
        <p class="adp-label">Two-minute self-check</p>
        <h2>How AI-ready is your data platform?</h2>
        <p class="adp-lead">Tick each statement that is true for your organisation today. Your result updates as you go. Nothing you select is stored or sent anywhere.</p>
        <ul class="adp-tick" style="margin-top:22px">
          <li><b>An honest starting point</b> for an internal conversation.</li>
          <li><b>The six signals</b> we look at first in every assessment.</li>
          <li><b>A free follow-up:</b> we will walk through your result with you.</li>
        </ul>
      </div>
      <div class="adp-card adp-rc">
        <div class="adp-rc-top"><h3 id="adp-check-title">Readiness check</h3><span id="adp-score-count">0 of 6</span></div>
        <fieldset class="adp-check" id="adp-check" aria-labelledby="adp-check-title">
          <label><input type="checkbox"><i class="fa-solid fa-check" aria-hidden="true"></i><span>Our key data reaches analytics within minutes, without waiting for an overnight load.</span></label>
          <label><input type="checkbox"><i class="fa-solid fa-check" aria-hidden="true"></i><span>Our analytics data lives on a cloud platform that scales on demand.</span></label>
          <label><input type="checkbox"><i class="fa-solid fa-check" aria-hidden="true"></i><span>Teams work from one agreed definition of core metrics such as revenue or active customer.</span></label>
          <label><input type="checkbox"><i class="fa-solid fa-check" aria-hidden="true"></i><span>We measure data quality and can trace any number back to its source.</span></label>
          <label><input type="checkbox"><i class="fa-solid fa-check" aria-hidden="true"></i><span>Business users can explore data and get answers without raising a ticket with IT.</span></label>
          <label><input type="checkbox"><i class="fa-solid fa-check" aria-hidden="true"></i><span>At least one AI or predictive use case runs in production on governed data.</span></label>
        </fieldset>
        <div class="adp-score" aria-live="polite">
          <div class="adp-meter" id="adp-meter" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></div>
          <b id="adp-score-stage">Tick the statements above</b>
          <p id="adp-score-text">Your readiness stage and a suggested first step will appear here.</p>
          <a href="{{ url('/contact') }}" class="adp-btn adp-btn--navy">Discuss my result <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= WHY KAN ================= -->
  <section class="adp-sec adp-sec--soft" id="adp-why-kan">
    <div class="adp-wrap">
      <div class="adp-split">
        <div>
          <p class="adp-label">Why KAN Infocom</p>
          <h2>A partner for the whole journey, from source system to AI</h2>
          <p class="adp-lead">We combine data engineering, analytics and delivery talent under one roof, so you are not coordinating three vendors to finish one platform.</p>
          <p style="margin-top:28px"><a href="{{ url('/contact') }}" class="adp-btn">Talk to a data architect <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></p>
        </div>
        <div class="adp-card adp-facts">
          <div><i class="fa-solid fa-certificate" aria-hidden="true"></i><b>Authorised Qlik partner</b><span>Qlik Sense, Qlik Talend Cloud and Qlik Replicate, plus Vizlib.</span></div>
          <div><i class="fa-solid fa-earth-asia" aria-hidden="true"></i><b>Global delivery</b><span>Delivery centre in Navi Mumbai and an office in Dubai serving EMEA.</span></div>
          <div><i class="fa-solid fa-people-group" aria-hidden="true"></i><b>Talent on demand</b><span>Data engineers, BI developers and architects through our staffing practice.</span></div>
          <div><i class="fa-solid fa-vial-circle-check" aria-hidden="true"></i><b>Proof before commitment</b><span>A pilot on your own data before you decide to scale.</span></div>
        </div>
      </div>
      <div class="adp-related">
        <a href="{{ url('/qlik') }}"><b>Data integration and quality <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></b>Real-time movement, transformation, quality and the open lakehouse.</a>
        <a href="{{ url('/datavisualization') }}"><b>Data and advanced analytics <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></b>Agentic analytics, dashboards and predictive AI.</a>
        <a href="{{ url('/cloudanalytics') }}"><b>Cloud analytics <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></b>Cloud strategy, migration and managed infrastructure.</a>
        <a href="{{ url('/staffing') }}"><b>Staff augmentation <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></b>Skilled data professionals when your team needs them.</a>
      </div>
    </div>
  </section>

  <!-- ================= FAQ ================= -->
  <section class="adp-sec" id="adp-faq">
    <div class="adp-wrap adp-faqgrid">
      <div>
        <p class="adp-label">Questions</p>
        <h2>Frequently asked questions</h2>
        <p class="adp-lead">Not covered here? <a href="{{ url('/contact') }}" style="color:var(--red-deep);font-weight:600">Ask our team</a>.</p>
      </div>
      <div class="adp-faq">
        <details open><summary>What does enterprise data and AI transformation mean?</summary><p>It is the move from legacy warehouses, batch ETL and static reporting to a cloud-based, real-time and governed platform. The aim is one trusted foundation that serves dashboards, machine learning, generative AI and AI agents.</p></details>
        <details><summary>Do we have to replace our existing warehouse and BI tools?</summary><p>No. We start with an assessment and keep what still works. Modernisation is done in phases, and the existing platform keeps running in parallel until each workload has been moved and reconciled.</p></details>
        <details><summary>Which technologies do you work with?</summary><p>KAN Infocom is an authorised Qlik partner, covering Qlik Sense, Qlik Talend Cloud and Qlik Replicate, and a Vizlib partner. Qlik is cloud and vendor neutral, so pipelines can deliver to the cloud data platform you already use or plan to adopt.</p></details>
        <details><summary>How long does a modernisation programme take?</summary><p>It depends on the number of sources, the volume of reports and how much is being migrated. We begin with a short assessment and plan the work in waves, so the first use case goes live early and the rest follows in order of business value.</p></details>
        <details><summary>How do you keep the business running during migration?</summary><p>Old and new platforms run side by side. Each wave is validated by reconciling results between the two before users are switched over, and source systems are read with low-impact change data capture.</p></details>
        <details><summary>How is data governed and secured when it is used for AI?</summary><p>Quality rules, lineage, role-based access and masking are built into the pipelines. AI assistants are grounded in governed data products, so answers can be traced to source and people only see data they are entitled to.</p></details>
        <details><summary>How do we get started?</summary><p>Contact KAN Infocom to book a platform assessment. We review your current data estate, agree the outcomes that matter and return a target architecture with a practical first phase.</p></details>
      </div>
    </div>
  </section>

  <!-- ================= CTA ================= -->
  <section class="adp-cta">
    <div class="adp-wrap">
      <div>
        <h2>Start with a platform assessment</h2>
        <p>Tell us where your data lives today and what you want AI to do for the business. We will come back with a target architecture and a practical first phase.</p>
      </div>
      <div class="adp-cta-actions">
        <a href="{{ url('/contact') }}" class="adp-btn">Book a platform assessment <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
      </div>
    </div>
  </section>

  <p class="adp-legal">Qlik®, Qlik Sense®, Qlik Talend Cloud® and Qlik Replicate® are trademarks of QlikTech International AB. Vizlib is a trademark of Vizlib Ltd. Apache Iceberg is a trademark of the Apache Software Foundation. Client names and logos belong to their owners. KAN Infocom is an authorised Qlik partner.</p>
</div>

@verbatim
<script type="application/ld+json">
{
 "@context": "https://schema.org",
 "@graph": [
  {
   "@type": "Service",
   "name": "Enterprise Data & AI Transformation",
   "serviceType": "Data platform modernisation and AI enablement",
   "description": "Enterprise data and AI transformation from KAN Infocom: real-time integration, cloud lakehouse migration, data governance, analytics and GenAI enablement, delivered by an authorised Qlik partner.",
   "url": "https://kaninfos.com/enterprise-data-ai-transformation",
   "provider": {
    "@type": "Organization",
    "name": "KAN Infocom",
    "url": "https://kaninfos.com",
    "logo": "https://kaninfos.com/images/KANGlobal-CorporateLogo-Normal.png"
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
     "name": "Enterprise Data & AI Transformation",
     "item": "https://kaninfos.com/enterprise-data-ai-transformation"
    }
   ]
  },
  {
   "@type": "FAQPage",
   "mainEntity": [
    {
     "@type": "Question",
     "name": "What does enterprise data and AI transformation mean?",
     "acceptedAnswer": {
      "@type": "Answer",
      "text": "It is the move from legacy warehouses, batch ETL and static reporting to a cloud-based, real-time and governed platform. The aim is one trusted foundation that serves dashboards, machine learning, generative AI and AI agents."
     }
    },
    {
     "@type": "Question",
     "name": "Do we have to replace our existing warehouse and BI tools?",
     "acceptedAnswer": {
      "@type": "Answer",
      "text": "No. We start with an assessment and keep what still works. Modernisation is done in phases, and the existing platform keeps running in parallel until each workload has been moved and reconciled."
     }
    },
    {
     "@type": "Question",
     "name": "Which technologies do you work with?",
     "acceptedAnswer": {
      "@type": "Answer",
      "text": "KAN Infocom is an authorised Qlik partner, covering Qlik Sense, Qlik Talend Cloud and Qlik Replicate, and a Vizlib partner. Qlik is cloud and vendor neutral, so pipelines can deliver to the cloud data platform you already use or plan to adopt."
     }
    },
    {
     "@type": "Question",
     "name": "How long does a modernisation programme take?",
     "acceptedAnswer": {
      "@type": "Answer",
      "text": "It depends on the number of sources, the volume of reports and how much is being migrated. We begin with a short assessment and plan the work in waves, so the first use case goes live early and the rest follows in order of business value."
     }
    },
    {
     "@type": "Question",
     "name": "How do you keep the business running during migration?",
     "acceptedAnswer": {
      "@type": "Answer",
      "text": "Old and new platforms run side by side. Each wave is validated by reconciling results between the two before users are switched over, and source systems are read with low-impact change data capture."
     }
    },
    {
     "@type": "Question",
     "name": "How is data governed and secured when it is used for AI?",
     "acceptedAnswer": {
      "@type": "Answer",
      "text": "Quality rules, lineage, role-based access and masking are built into the pipelines. AI assistants are grounded in governed data products, so answers can be traced to source and people only see data they are entitled to."
     }
    },
    {
     "@type": "Question",
     "name": "How do we get started?",
     "acceptedAnswer": {
      "@type": "Answer",
      "text": "Contact KAN Infocom to book a platform assessment. We review your current data estate, agree the outcomes that matter and return a target architecture with a practical first phase."
     }
    }
   ]
  }
 ]
}
</script>

<script>
(function () {
  var root = document.querySelector('.adp');
  if (!root) return;

  /* Hide the client strip if no logo could be loaded */
  window.addEventListener('load', function () {
    var strip = document.getElementById('adp-clients');
    if (strip && !strip.querySelector('img')) strip.hidden = true;
  });

  /* Architecture explorer (ARIA tabs with arrow-key support) */
  var tabs = Array.prototype.slice.call(root.querySelectorAll('.adp-arch-tabs [role="tab"]'));
  function selectTab(tab, focus) {
    tabs.forEach(function (t) {
      var on = t === tab;
      t.setAttribute('aria-selected', on ? 'true' : 'false');
      t.tabIndex = on ? 0 : -1;
      var panel = document.getElementById(t.getAttribute('aria-controls'));
      if (panel) panel.hidden = !on;
    });
    if (focus) tab.focus();
  }
  tabs.forEach(function (tab, i) {
    tab.addEventListener('click', function () { selectTab(tab, false); });
    tab.addEventListener('keydown', function (e) {
      var k = e.key, n = null;
      if (k === 'ArrowRight' || k === 'ArrowDown') n = tabs[(i + 1) % tabs.length];
      else if (k === 'ArrowLeft' || k === 'ArrowUp') n = tabs[(i - 1 + tabs.length) % tabs.length];
      else if (k === 'Home') n = tabs[0];
      else if (k === 'End') n = tabs[tabs.length - 1];
      if (n) { e.preventDefault(); selectTab(n, true); }
    });
  });

  /* Readiness check (runs entirely in the browser) */
  var boxes = Array.prototype.slice.call(root.querySelectorAll('#adp-check input'));
  var segs = Array.prototype.slice.call(root.querySelectorAll('#adp-meter i'));
  var stage = document.getElementById('adp-score-stage');
  var count = document.getElementById('adp-score-count');
  var text = document.getElementById('adp-score-text');
  var levels = [
    ['Foundational', 'Most of the groundwork is still ahead. A platform assessment will show which move gives the fastest return.'],
    ['Emerging', 'Some building blocks are in place. Real-time integration and shared definitions usually unlock the next step.'],
    ['Scaling', 'A solid platform that is ready for more. Governance and data products will help you scale AI safely.'],
    ['AI-ready', 'A strong foundation. The opportunity now is putting more AI use cases into production.']
  ];
  function update() {
    var n = boxes.filter(function (b) { return b.checked; }).length;
    var level = n <= 1 ? 0 : n <= 3 ? 1 : n <= 5 ? 2 : 3;
    count.textContent = n + ' of ' + boxes.length;
    segs.forEach(function (s, i) { s.className = i < n ? 'on' : ''; });
    if (n === 0) {
      stage.textContent = 'Tick the statements above';
      text.textContent = 'Your readiness stage and a suggested first step will appear here.';
    } else {
      stage.textContent = 'Stage: ' + levels[level][0];
      text.textContent = levels[level][1];
    }
  }
  boxes.forEach(function (b) { b.addEventListener('change', update); });
  update();
})();
</script>
@endverbatim
@endsection
