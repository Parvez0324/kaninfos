@extends('layouts.app')

@section('title', 'Contact KAN Infocom | Offices in India, UAE and USA')
@section('meta_description', 'Contact KAN Infocom about Qlik analytics, data integration, cloud, IT staffing, and the KAN CRM and ATS products. Offices in Mumbai, Dubai and Sheridan, Wyoming.')

@section('content')

@include('includes.header')

@verbatim
<style>
.kt{--navy:#191946;--deep:#0b0b26;--red:#ED1C24;--red-deep:#c5121a;--red-soft:#ff8a8e;--violet:#7c6cff;--ink:#14172b;--mute:#5a6178;--line:#e1e4ee;--soft:#f4f5fa;--ok:#0f7b4f;
  margin:0 calc(var(--bs-gutter-x,1.5rem) * -.5);font-family:Poppins,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--ink);font-size:1rem;line-height:1.6;background:#fff;-webkit-font-smoothing:antialiased}
.kt *,.kt *::before,.kt *::after{box-sizing:border-box}
.kt-wrap{max-width:1240px;margin:0 auto;padding:0 24px}
:where(.kt) :is(h1,h2,h3){font-family:inherit;margin:0}
:where(.kt) p{margin:0}
:where(.kt) :is(ul,ol,dl,dd){margin:0;padding:0;list-style:none}
.kt a{text-decoration:none}
.kt h2{font-size:clamp(1.7rem,2.8vw,2.3rem);font-weight:600;line-height:1.12;letter-spacing:-.03em;color:var(--navy);text-wrap:balance}
.kt-lead{color:var(--mute);font-size:1.02rem;max-width:58ch;margin-top:10px}
.kt-sec{padding:clamp(44px,4.6vw,68px) 0;scroll-margin-top:96px}
.kt-sec--soft{background:var(--soft)}
.kt :is(a,button,input,textarea):focus-visible{outline:3px solid var(--red-soft);outline-offset:2px}

/* ---------- Hero with the form ---------- */
.kt-hero{position:relative;color:#fff;padding:clamp(104px,8vw,116px) 0 clamp(36px,3.6vw,48px);background:
  radial-gradient(820px 520px at 96% -6%,rgb(237 28 36 / .42),transparent 62%),
  radial-gradient(620px 460px at -6% 108%,rgb(124 108 255 / .28),transparent 60%),var(--deep);overflow:hidden}
.kt-hero::before{content:"";position:absolute;inset:0;background-image:linear-gradient(rgb(255 255 255 / .045) 1px,transparent 1px),linear-gradient(90deg,rgb(255 255 255 / .045) 1px,transparent 1px);background-size:56px 56px;mask-image:radial-gradient(900px 600px at 20% 30%,#000,transparent 75%);-webkit-mask-image:radial-gradient(900px 600px at 20% 30%,#000,transparent 75%)}
.kt-hero-grid{position:relative;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,520px);gap:clamp(28px,5vw,72px);align-items:center}
.kt-hero h1{font-size:clamp(2rem,3.7vw,3.1rem);font-weight:600;line-height:1.08;letter-spacing:-.035em;color:#fff;text-wrap:balance;max-width:16ch}
.kt-hero-lead{font-size:1.08rem;color:rgb(255 255 255 / .84);max-width:50ch;margin-top:18px}
.kt-direct{display:flex;flex-wrap:wrap;gap:12px;margin-top:26px}
.kt-direct a{display:flex;align-items:center;gap:14px;padding:12px 20px 12px 14px;border-radius:16px;background:rgb(255 255 255 / .07);border:1px solid rgb(255 255 255 / .16);color:#fff;transition:background .2s,border-color .2s,transform .2s}
.kt-direct a:hover{background:rgb(255 255 255 / .13);border-color:rgb(255 255 255 / .34);transform:translateY(-2px)}
.kt-direct i{flex:none;width:42px;height:42px;border-radius:12px;display:grid;place-items:center;background:var(--red);font-size:.95rem}
.kt-direct span{display:block;font-size:.8rem;color:rgb(255 255 255 / .68);line-height:1.3}
.kt-direct b{display:block;font-weight:600;font-size:.98rem;line-height:1.35;white-space:nowrap}
.kt-next{margin-top:30px;padding-top:26px;border-top:1px solid rgb(255 255 255 / .14);max-width:560px}
.kt-next h2{font-size:1rem;font-weight:600;letter-spacing:0;color:#fff}
.kt-next ol{counter-reset:n;display:grid;gap:14px;margin-top:16px}
.kt-next li{counter-increment:n;display:grid;grid-template-columns:34px minmax(0,1fr);gap:14px;align-items:start;font-size:.95rem;color:rgb(255 255 255 / .8)}
.kt-next li::before{content:counter(n);width:34px;height:34px;border-radius:50%;display:grid;place-items:center;border:1px solid rgb(255 255 255 / .3);color:#fff;font-weight:600;font-size:.88rem}
.kt-next b{display:block;color:#fff;font-weight:600}

/* form card */
.kt-card{position:relative;background:#fff;color:var(--ink);border-radius:24px;padding:clamp(20px,2.2vw,28px);box-shadow:0 50px 100px -40px rgb(0 0 0 / .7);scroll-margin-top:104px}
.kt-card h2{font-size:1.45rem;letter-spacing:-.02em}
.kt-card>p{color:var(--mute);font-size:.95rem;margin-top:4px}
.kt-topics{margin-top:14px}
.kt-topics>span{display:block;font-size:.86rem;font-weight:600;color:var(--navy);margin-bottom:8px}
.kt-topics div{display:flex;flex-wrap:wrap;gap:8px}
.kt-topics button{font:inherit;font-size:.84rem;font-weight:500;padding:6px 13px;border-radius:99px;border:1px solid var(--line);background:#fff;color:var(--ink);cursor:pointer;transition:background .15s,border-color .15s,color .15s}
.kt-topics button:hover{border-color:var(--navy)}
.kt-topics button[aria-pressed="true"]{background:var(--navy);border-color:var(--navy);color:#fff}
.kt-form{display:grid;grid-template-columns:1fr 1fr;gap:12px 14px;margin-top:16px}
.kt-field{display:grid;gap:6px}
.kt-field--full{grid-column:1/-1}
.kt-field label{font-size:.86rem;font-weight:600;color:var(--navy)}
.kt-field label small{font-weight:400;color:var(--mute);font-size:.8rem}
.kt-field :is(input,textarea){width:100%;font:inherit;font-size:1rem;color:var(--ink);padding:10px 14px;border-radius:12px;border:1.5px solid var(--line);background:var(--soft);transition:border-color .15s,background .15s,box-shadow .15s}
.kt-field textarea{min-height:84px;resize:vertical}
.kt-field :is(input,textarea)::placeholder{color:#8b91a5}
.kt-field :is(input,textarea):hover{border-color:#c6cadb}
.kt-field :is(input,textarea):focus{outline:0;border-color:var(--navy);background:#fff;box-shadow:0 0 0 4px rgb(25 25 70 / .1)}
.kt-field.is-bad :is(input,textarea){border-color:var(--red);background:#fff7f7}
.kt-err{font-size:.82rem;color:var(--red-deep);min-height:0}
.kt-err:empty{display:none}
.kt-captcha{grid-column:1/-1;min-height:78px}
.kt-captcha-ph{width:304px;max-width:100%;height:78px;border-radius:4px;border:1px solid #d3d3d3;background:#f9f9f9;display:flex;align-items:center;gap:12px;padding:0 14px;font-size:.88rem;color:#555}
.kt-captcha-ph::before{content:"";width:26px;height:26px;border:2px solid #c1c1c1;border-radius:3px;background:#fff}
.kt-submit{grid-column:1/-1;display:flex;flex-wrap:wrap;align-items:center;gap:12px 18px}
.kt-btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:52px;padding:0 28px;border-radius:14px;font:inherit;font-weight:600;font-size:1rem;border:1.5px solid var(--red);background:var(--red);color:#fff;cursor:pointer;transition:background .2s,border-color .2s,transform .2s,box-shadow .2s}
.kt-btn:hover{background:var(--red-deep);border-color:var(--red-deep);color:#fff;transform:translateY(-2px);box-shadow:0 16px 30px -12px rgb(237 28 36 / .7)}
.kt-btn[disabled]{opacity:.7;cursor:progress;transform:none;box-shadow:none}
.kt-btn--navy{background:var(--navy);border-color:var(--navy)}
.kt-btn--navy:hover{background:#0f0f33;border-color:#0f0f33;box-shadow:0 16px 30px -14px rgb(25 25 70 / .8)}
.kt-btn--ghost{background:#fff;border-color:var(--line);color:var(--navy)}
.kt-btn--ghost:hover{background:#fff;border-color:var(--navy);color:var(--navy);box-shadow:none}
.kt-btn i{font-size:.85rem}
.kt-submit small{font-size:.82rem;color:var(--mute);flex:1 1 180px}
.kt-alert{margin-top:16px;padding:12px 16px;border-radius:12px;font-size:.93rem;display:flex;gap:10px;align-items:flex-start}
.kt-alert i{margin-top:4px}
.kt-alert--ok{background:#e8f6ef;color:var(--ok);border:1px solid #bfe5d2}
.kt-alert--bad{background:#fdecee;color:var(--red-deep);border:1px solid #f7c6c9}
.kt-alert ul{display:grid;gap:2px}

/* ---------- Offices ---------- */
.kt-tabs{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-top:26px}
.kt-tab{position:relative;overflow:hidden;font:inherit;text-align:left;display:flex;align-items:center;gap:16px;padding:16px 18px;border-radius:18px;border:1.5px solid var(--line);background:#fff;color:var(--ink);cursor:pointer;transition:border-color .2s,background .2s,transform .2s,box-shadow .2s}
.kt-tab::before{content:"";position:absolute;left:0;right:0;top:0;height:4px;background:linear-gradient(90deg,var(--navy),#2f5fd0);opacity:.9}
.kt-tab:last-child::before{background:linear-gradient(90deg,var(--red),#ff6a5f)}
.kt-tab:hover{border-color:var(--navy);transform:translateY(-3px);box-shadow:0 22px 36px -28px rgb(25 25 70 / .8)}
.kt-ico{flex:none;width:76px;height:76px;border-radius:50%;display:grid;place-items:center;color:var(--navy);background:linear-gradient(160deg,#fff,#eef0fa);border:1px solid var(--line);box-shadow:0 10px 20px -12px rgb(25 25 70 / .5),inset 0 0 0 5px #fff;transition:transform .25s,color .2s,box-shadow .2s}
.kt-ico svg{width:52px;height:52px;display:block}
.kt-tab:hover .kt-ico{transform:scale(1.05)}
.kt-tabtxt{display:grid;gap:1px;min-width:0}
.kt-tab small{font-size:.8rem;font-weight:600;color:var(--red-deep)}
.kt-tab b{font-size:1.25rem;font-weight:600;color:var(--navy);letter-spacing:-.02em;line-height:1.2}
.kt-tab time{font-size:.84rem;color:var(--mute)}
.kt-tab[aria-selected="true"]{background:linear-gradient(135deg,var(--navy),#23235f);border-color:var(--navy);box-shadow:0 26px 44px -26px rgb(25 25 70 / .95)}
.kt-tab[aria-selected="true"]::before{background:linear-gradient(90deg,var(--red),var(--violet));opacity:1}
.kt-tab[aria-selected="true"] :is(b,time){color:#fff}
.kt-tab[aria-selected="true"] small{color:var(--red-soft)}
.kt-tab[aria-selected="true"] .kt-ico{background:#fff;border-color:#fff;box-shadow:0 0 0 4px rgb(255 255 255 / .18)}
.kt-panel{display:grid;grid-template-columns:minmax(0,400px) minmax(0,1fr);margin-top:14px;border-radius:22px;border:1px solid var(--line);background:#fff;overflow:hidden}
.kt-panel[hidden]{display:none}
.kt-info{padding:clamp(22px,2.6vw,32px);display:flex;flex-direction:column}
.kt-info h3{font-size:1.3rem;font-weight:600;color:var(--navy);letter-spacing:-.02em}
.kt-info h3+p{font-size:.86rem;color:var(--mute);margin-top:2px}
.kt-info dl{display:grid;gap:14px;margin:20px 0 24px}
.kt-info dl div{display:grid;grid-template-columns:38px minmax(0,1fr);gap:12px;align-items:start}
.kt-info dt{width:38px;height:38px;border-radius:11px;display:grid;place-items:center;background:#fdecee;color:var(--red);font-size:.9rem}
.kt-info dd{font-size:.96rem;line-height:1.5;padding-top:2px}
.kt-info dd a{color:var(--navy);font-weight:600}
.kt-info dd a:hover{color:var(--red)}
.kt-acts{display:flex;flex-wrap:wrap;gap:10px;margin-top:auto}
.kt-acts .kt-btn{min-height:46px;padding:0 14px;font-size:.9rem;border-radius:12px;gap:8px}
.kt-map{min-height:340px;background:var(--soft)}
.kt-map iframe{display:block;width:100%;height:100%;min-height:340px;border:0}

/* ---------- Routes ---------- */
.kt-routes{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-top:26px}
.kt-routes a{display:flex;flex-direction:column;gap:6px;padding:22px;border-radius:18px;border:1px solid var(--line);background:#fff;color:var(--ink);transition:border-color .2s,transform .2s,box-shadow .2s}
.kt-routes a:hover{border-color:var(--navy);transform:translateY(-3px);box-shadow:0 26px 40px -30px rgb(25 25 70 / .7)}
.kt-routes i{width:44px;height:44px;border-radius:13px;display:grid;place-items:center;background:var(--navy);color:#fff;font-size:1rem;margin-bottom:8px}
.kt-routes b{font-weight:600;color:var(--navy);font-size:1.06rem}
.kt-routes span{font-size:.92rem;color:var(--mute);line-height:1.5}
.kt-routes em{font-style:normal;font-weight:600;font-size:.9rem;color:var(--red-deep);margin-top:auto;padding-top:10px}

@media (max-width:1040px){
  .kt-hero-grid{grid-template-columns:1fr}
  .kt-hero h1{max-width:22ch}
  .kt-routes{grid-template-columns:repeat(2,1fr)}
  .kt-panel{grid-template-columns:1fr}
}
@media (max-width:640px){
  .kt-wrap{padding:0 16px}
  .kt-hero{padding-top:100px}
  .kt-hero-grid>div:first-child{display:contents}
  .kt-hero-grid{gap:0}
  .kt-hero-grid>*,.kt-hero-grid>div:first-child>*{order:1}
  .kt-card{order:2!important;margin-top:24px}
  .kt-next{order:3!important}
  .kt-acts .kt-btn{white-space:nowrap;padding:0 10px;font-size:.86rem}
  .kt-direct a{flex:1 1 100%}
  .kt-direct,.kt-form{grid-template-columns:1fr}
  .kt-card{padding:20px 18px;border-radius:20px}
  .kt-tabs{gap:8px}
  .kt-tab{padding:16px 8px 12px;flex-direction:column;text-align:center;gap:8px}
  .kt-ico{width:58px;height:58px}
  .kt-ico svg{width:40px;height:40px}
  .kt-tab b{font-size:1rem}
  .kt-tab time{font-size:.76rem}
  .kt-routes{grid-template-columns:1fr}
  .kt-map,.kt-map iframe{min-height:280px}
  .kt-btn{width:100%}
  .kt-acts .kt-btn{width:auto;flex:1 1 140px}
}
@media (max-width:372px){.kt-captcha{transform:scale(.9);transform-origin:0 0}}
@media (prefers-reduced-motion:reduce){.kt *{transition:none!important}}
</style>
@endverbatim

<main class="kt" id="kt-root">

  <section class="kt-hero">
    <div class="kt-wrap kt-hero-grid">
      <div>
        <h1>Tell us what you need. We will take it from there.</h1>
        <p class="kt-hero-lead">Analytics, data integration, cloud, staffing, or our CRM and ATS products: send a note and the right KAN team will get back to you.</p>
        <div class="kt-direct">
          <a href="tel:+919664444786"><i class="fa-solid fa-phone" aria-hidden="true"></i><div><span>Call us</span><b>+91 96644 44786</b></div></a>
          <a href="mailto:connect@kaninfos.com"><i class="fa-solid fa-envelope" aria-hidden="true"></i><div><span>Email us</span><b>connect@kaninfos.com</b></div></a>
        </div>
        <div class="kt-next">
          <h2>What happens after you send the form</h2>
          <ol>
            <li><div><b>Your message reaches our team</b>It goes straight to the KAN inbox, with the topic you picked.</div></li>
            <li><div><b>The right specialist picks it up</b>Analytics, integration, staffing or product, depending on what you asked.</div></li>
            <li><div><b>We reply by email or phone</b>With answers, or a time for a call or demo if that is more useful.</div></li>
          </ol>
        </div>
      </div>

      <div class="kt-card" id="contact-hub">
        <h2>Send us a message</h2>
        @if (session('success'))
        <div class="kt-alert kt-alert--ok" role="status"><i class="fa-solid fa-circle-check" aria-hidden="true"></i><div>{{ session('success') }}</div></div>
        @endif
        @if (session('error'))
        <div class="kt-alert kt-alert--bad" role="alert"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i><div>{{ session('error') }}</div></div>
        @endif
        @if ($errors->any())
        <div class="kt-alert kt-alert--bad" role="alert"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
          <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
        @endif
        <div class="kt-topics" id="kt-topics">
          <span id="kt-topics-label">What is it about?</span>
          <div role="group" aria-labelledby="kt-topics-label"><button type="button" aria-pressed="false">Analytics and BI</button><button type="button" aria-pressed="false">Data integration</button><button type="button" aria-pressed="false">Cloud</button><button type="button" aria-pressed="false">IT staffing</button><button type="button" aria-pressed="false">KAN CRM</button><button type="button" aria-pressed="false">KAN ATS</button><button type="button" aria-pressed="false">Something else</button></div>
        </div>
        <form class="kt-form" id="kt-form" action="{{ url('/contact') }}" method="POST" novalidate>
          @csrf
          <div class="kt-field kt-field--full">
            <label for="name">Full name *</label>
            <input type="text" id="name" name="name" required autocomplete="name" placeholder="Your name" value="{{ old('name') }}" aria-describedby="name-err">
            <span class="kt-err" id="name-err" data-msg="Please enter your name."></span>
          </div>
          <div class="kt-field">
            <label for="email">Work email *</label>
            <input type="email" id="email" name="email" required autocomplete="email" placeholder="you@company.com" value="{{ old('email') }}" aria-describedby="email-err">
            <span class="kt-err" id="email-err" data-msg="Please enter a valid email address."></span>
          </div>
          <div class="kt-field">
            <label for="contactNo">Phone * <small>10 digits</small></label>
            <input type="tel" id="contactNo" name="contactNo" required inputmode="numeric" autocomplete="tel-national" maxlength="10" pattern="[0-9]{10}" placeholder="9876543210" value="{{ old('contactNo') }}" aria-describedby="contactNo-err">
            <span class="kt-err" id="contactNo-err" data-msg="Please enter a 10-digit phone number."></span>
          </div>
          <div class="kt-field kt-field--full">
            <label for="message">Message <small>optional</small></label>
            <textarea id="message" name="message" rows="3" placeholder="A line or two about what you are trying to do">{{ old('message') }}</textarea>
          </div>
          <div class="kt-captcha"><div class="g-recaptcha" data-sitekey="6LeN0SUsAAAAAMnHbpzSuVkDialfJvSyVcNmgI-l"></div></div>
          <div class="kt-submit">
            <button type="submit" class="kt-btn" id="kt-send"><span>Send message</span> <i class="fa-solid fa-paper-plane" aria-hidden="true"></i></button>
            <small>We use your details only to reply to this enquiry.</small>
          </div>
        </form>
      </div>
    </div>
  </section>

  <section class="kt-sec kt-sec--soft" id="offices">
    <div class="kt-wrap">
      <h2>Three offices, one team</h2>
      <p class="kt-lead">Pick an office to see its address, map and directions. The time shown is the local time there right now.</p>
      <div class="kt-tabs" role="tablist" aria-label="KAN offices" id="kt-tabs">
      <button type="button" class="kt-tab" role="tab" id="kt-tab-mumbai" aria-controls="kt-panel-mumbai" aria-selected="true">
        <span class="kt-ico"><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 41h40"/><path d="M7 41V25h8M41 41V25h-8"/><path d="M15 41V19h18v22"/><path d="M20 41V31a4 4 0 0 1 8 0v10"/><path d="M9.5 41v-8a1.5 1.5 0 0 1 3 0v8M35.5 41v-8a1.5 1.5 0 0 1 3 0v8"/><path d="M13.5 19h21M18 24h12"/><path d="M19 19a5 5 0 0 1 10 0"/><path d="M24 14v-4"/><path d="M15 19v-4M33 19v-4M7 25v-3M41 25v-3"/></svg></span>
        <span class="kt-tabtxt"><small>India</small><b>Mumbai</b><time data-tz="Asia/Kolkata"></time></span>
      </button>
      <button type="button" class="kt-tab" role="tab" id="kt-tab-dubai" aria-controls="kt-panel-dubai" aria-selected="false">
        <span class="kt-ico"><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 42h36"/><path d="M20 42V4"/><path d="M16.5 7h7"/><path d="M20 10c9 6 13.5 17 13.5 32"/><path d="M20 10c-1 12-3 22-6.5 32"/><path d="M18.6 22h9.200000000000001M17.4 28h13.6M16 34h16.6M19.4 16h5.6"/><path d="M27.5 15.500000000000002h5"/></svg></span>
        <span class="kt-tabtxt"><small>UAE</small><b>Dubai</b><time data-tz="Asia/Dubai"></time></span>
      </button>
      <button type="button" class="kt-tab" role="tab" id="kt-tab-sheridan" aria-controls="kt-panel-sheridan" aria-selected="false">
        <span class="kt-ico"><svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 43h26"/><path d="M15 43v-6h18v6"/><path d="M17.5 37l1.2-5h10.6l1.2 5"/><path d="M20 32c0-6 .8-10 2-13h5c1.4 4 2 8 2 13"/><circle cx="24.500000000000004" cy="15" r="2.6"/><path d="M22 12.8l-1.6-2M24.5 12V9.5M27 12.8l1.6-2"/><path d="M22 20l-4.4-9"/><path d="M15.6 11h3.6l-.6-2.200000000000001h-2.4z"/><path d="M17.4 8.8c-1.3-1.5-.5-3 0-4.300000000000001 1 1.3 1.3 2.8 0 4.300000000000001z"/><path d="M27.2 22l3.6 1-1 5-3.1-.8"/><path d="M23.2 23l-.8 9M26 24v8"/></svg></span>
        <span class="kt-tabtxt"><small>USA</small><b>Sheridan</b><time data-tz="America/Denver"></time></span>
      </button>
      </div>
    <div class="kt-panel" role="tabpanel" id="kt-panel-mumbai" aria-labelledby="kt-tab-mumbai" tabindex="0">
      <div class="kt-info">
        <h3>Mumbai, India</h3>
        <p>KAN Infocom, global headquarters</p>
        <dl>
          <div><dt><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span class="visually-hidden">Address</span></dt><dd data-addr>Unit 818, 8th Floor, The Wadhwa Gateway, Mulund Goregaon Link Road, Mulund (West), Mumbai 400080, India</dd></div>
          <div><dt><i class="fa-solid fa-phone" aria-hidden="true"></i><span class="visually-hidden">Phone</span></dt><dd><a href="tel:+919664444786">+91 96644 44786</a></dd></div>
          <div><dt><i class="fa-solid fa-envelope" aria-hidden="true"></i><span class="visually-hidden">Email</span></dt><dd><a href="mailto:connect@kaninfos.com">connect@kaninfos.com</a></dd></div>
        </dl>
        <div class="kt-acts">
          <a class="kt-btn kt-btn--navy" href="https://www.google.com/maps/dir/?api=1&amp;destination=The+Gateway+by+Wadhwa+Mulund+Mumbai" target="_blank" rel="noopener"><i class="fa-solid fa-diamond-turn-right" aria-hidden="true"></i> Get directions</a>
          <button type="button" class="kt-btn kt-btn--ghost" data-copy><i class="fa-regular fa-copy" aria-hidden="true"></i> <span>Copy address</span></button>
        </div>
      </div>
      <div class="kt-map"><iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3768.803735298886!2d72.94469387418629!3d19.160066549330047!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b96a35ee40bb%3A0x787d8434b856153a!2sThe%20Gateway%20by%20Wadhwa%20Mulund%20Mumbai!5e0!3m2!1sen!2sin!4v1771413992874!5m2!1sen!2sin" title="Map of the KAN Mumbai office" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>
    </div>
    <div class="kt-panel" role="tabpanel" id="kt-panel-dubai" aria-labelledby="kt-tab-dubai" tabindex="0">
      <div class="kt-info">
        <h3>Dubai, UAE</h3>
        <p>KAN Infos Information Technology Co. LLC</p>
        <dl>
          <div><dt><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span class="visually-hidden">Address</span></dt><dd data-addr>H-70 Al Barsha First Building (373-408), Plot No. 34-0, Dubai, United Arab Emirates</dd></div>
          <div><dt><i class="fa-solid fa-envelope" aria-hidden="true"></i><span class="visually-hidden">Email</span></dt><dd><a href="mailto:connect@kaninfos.com">connect@kaninfos.com</a></dd></div>
        </dl>
        <div class="kt-acts">
          <a class="kt-btn kt-btn--navy" href="https://www.google.com/maps/dir/?api=1&amp;destination=H-70+Al+Barsha+First+Building,+Plot+No.+34-0,+Dubai,+United+Arab+Emirates" target="_blank" rel="noopener"><i class="fa-solid fa-diamond-turn-right" aria-hidden="true"></i> Get directions</a>
          <button type="button" class="kt-btn kt-btn--ghost" data-copy><i class="fa-regular fa-copy" aria-hidden="true"></i> <span>Copy address</span></button>
        </div>
      </div>
      <div class="kt-map"><iframe data-src="https://www.google.com/maps?q=Al+Barsha+First,+Dubai,+United+Arab+Emirates&amp;z=14&amp;output=embed" title="Map of the KAN Dubai office" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>
    </div>
    <div class="kt-panel" role="tabpanel" id="kt-panel-sheridan" aria-labelledby="kt-tab-sheridan" tabindex="0">
      <div class="kt-info">
        <h3>Sheridan, Wyoming, USA</h3>
        <p>KAN Infos Information Technology LLC</p>
        <dl>
          <div><dt><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span class="visually-hidden">Address</span></dt><dd data-addr>30 N Gould St, Sheridan, WY 82801, United States</dd></div>
          <div><dt><i class="fa-solid fa-envelope" aria-hidden="true"></i><span class="visually-hidden">Email</span></dt><dd><a href="mailto:connect@kaninfos.com">connect@kaninfos.com</a></dd></div>
        </dl>
        <div class="kt-acts">
          <a class="kt-btn kt-btn--navy" href="https://www.google.com/maps/dir/?api=1&amp;destination=30+N+Gould+St,+Sheridan,+WY+82801" target="_blank" rel="noopener"><i class="fa-solid fa-diamond-turn-right" aria-hidden="true"></i> Get directions</a>
          <button type="button" class="kt-btn kt-btn--ghost" data-copy><i class="fa-regular fa-copy" aria-hidden="true"></i> <span>Copy address</span></button>
        </div>
      </div>
      <div class="kt-map"><iframe data-src="https://www.google.com/maps?q=30+N+Gould+St,+Sheridan,+WY+82801&amp;z=15&amp;output=embed" title="Map of the KAN Sheridan office" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>
    </div>
    </div>
  </section>

  <section class="kt-sec">
    <div class="kt-wrap">
      <h2>Looking for something specific?</h2>
      <div class="kt-routes">
        <a href="{{ url('/crm') }}"><i class="fa-solid fa-handshake" aria-hidden="true"></i><b>KAN CRM</b><span>See the product, download the brochure and ask for a demo.</span><em>View CRM</em></a>
        <a href="{{ url('/ats') }}"><i class="fa-solid fa-users-gear" aria-hidden="true"></i><b>KAN ATS</b><span>Our global HR platform for hiring and onboarding.</span><em>View ATS</em></a>
        <a href="{{ url('/career') }}"><i class="fa-solid fa-briefcase" aria-hidden="true"></i><b>Careers</b><span>Open roles at KAN and how to apply.</span><em>See open roles</em></a>
        <a href="{{ url('/industrysolutionmain') }}"><i class="fa-solid fa-chart-line" aria-hidden="true"></i><b>Case studies</b><span>How we solved data problems for finance and banking clients.</span><em>Read case studies</em></a>
      </div>
    </div>
  </section>

</main>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>

@verbatim
<script type="application/ld+json">
{
 "@context": "https://schema.org",
 "@graph": [
  {
   "@type": "ContactPage",
   "name": "Contact KAN Infocom | Offices in India, UAE and USA",
   "description": "Contact KAN Infocom about Qlik analytics, data integration, cloud, IT staffing, and the KAN CRM and ATS products. Offices in Mumbai, Dubai and Sheridan, Wyoming.",
   "url": "https://kaninfos.com/contact"
  },
  {
   "@type": "Organization",
   "name": "KAN Infocom",
   "url": "https://kaninfos.com",
   "logo": "https://kaninfos.com/images/KANGlobal-CorporateLogo-Normal.png",
   "email": "connect@kaninfos.com",
   "telephone": "+91-96644-44786",
   "contactPoint": {
    "@type": "ContactPoint",
    "contactType": "sales",
    "telephone": "+91-96644-44786",
    "email": "connect@kaninfos.com",
    "areaServed": [
     "IN",
     "AE",
     "US"
    ],
    "availableLanguage": "English"
   },
   "address": [
    {
     "@type": "PostalAddress",
     "streetAddress": "Unit 818, 8th Floor, The Wadhwa Gateway, Mulund Goregaon Link Road, Mulund (West)",
     "addressLocality": "Mumbai",
     "addressRegion": "Maharashtra",
     "postalCode": "400080",
     "addressCountry": "IN"
    },
    {
     "@type": "PostalAddress",
     "streetAddress": "H-70 Al Barsha First Building (373-408), Plot No. 34-0",
     "addressLocality": "Dubai",
     "addressCountry": "AE"
    },
    {
     "@type": "PostalAddress",
     "streetAddress": "30 N Gould St",
     "addressLocality": "Sheridan",
     "addressRegion": "WY",
     "postalCode": "82801",
     "addressCountry": "US"
    }
   ]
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
     "name": "Contact",
     "item": "https://kaninfos.com/contact"
    }
   ]
  }
 ]
}
</script>

<script>
(function () {
  var root = document.getElementById('kt-root'); if (!root) return;
  var form = document.getElementById('kt-form'), msg = document.getElementById('message');

  /* topic chips: the chosen topic is written into the first line of the message, so the form fields stay unchanged */
  var chips = [].slice.call(document.querySelectorAll('#kt-topics button')), TAG = /^\[Topic: [^\]]*\]\n?/;
  var m0 = (msg.value.match(TAG) || [''])[0].replace(/^\[Topic: |\]\n?$/g, '');
  msg.value = msg.value.replace(TAG, '');
  chips.forEach(function (c) {
    if (m0 && c.textContent === m0) c.setAttribute('aria-pressed', 'true');
    c.addEventListener('click', function () {
      var on = c.getAttribute('aria-pressed') === 'true';
      chips.forEach(function (x) { x.setAttribute('aria-pressed', 'false'); });
      c.setAttribute('aria-pressed', on ? 'false' : 'true');
    });
  });

  /* inline validation */
  var fields = ['name', 'email', 'contactNo'].map(function (id) { return document.getElementById(id); });
  function check(el) {
    var ok = el.checkValidity(), err = document.getElementById(el.id + '-err');
    el.parentNode.classList.toggle('is-bad', !ok);
    el.setAttribute('aria-invalid', ok ? 'false' : 'true');
    err.textContent = ok ? '' : err.getAttribute('data-msg');
    return ok;
  }
  fields.forEach(function (el) {
    el.addEventListener('blur', function () { if (el.value) check(el); });
    el.addEventListener('input', function () { if (el.parentNode.classList.contains('is-bad')) check(el); });
  });
  var tel = document.getElementById('contactNo');
  tel.addEventListener('input', function () { tel.value = tel.value.replace(/\D/g, '').slice(0, 10); });
  form.addEventListener('submit', function (e) {
    var bad = fields.filter(function (el) { return !check(el); });
    if (bad.length) { e.preventDefault(); bad[0].focus(); return; }
    var chip = chips.filter(function (c) { return c.getAttribute('aria-pressed') === 'true'; })[0];
    if (chip) msg.value = '[Topic: ' + chip.textContent + ']\n' + msg.value;
    var btn = document.getElementById('kt-send');
    btn.disabled = true; btn.querySelector('span').textContent = 'Sending…';
  });
  window.addEventListener('pageshow', function (e) {
    if (!e.persisted) return;
    var btn = document.getElementById('kt-send'); btn.disabled = false; btn.querySelector('span').textContent = 'Send message';
    msg.value = msg.value.replace(TAG, '');
  });

  /* office tabs */
  var tabs = [].slice.call(document.querySelectorAll('#kt-tabs .kt-tab'));
  function pick(i, focus) {
    tabs.forEach(function (t, n) {
      var on = n === i, p = document.getElementById(t.getAttribute('aria-controls'));
      t.setAttribute('aria-selected', on ? 'true' : 'false'); t.tabIndex = on ? 0 : -1; p.hidden = !on;
      if (on) { var f = p.querySelector('iframe[data-src]'); if (f) { f.src = f.getAttribute('data-src'); f.removeAttribute('data-src'); } }
    });
    if (focus) tabs[i].focus();
  }
  tabs.forEach(function (t, i) {
    t.addEventListener('click', function () { pick(i); });
    t.addEventListener('keydown', function (e) {
      var k = e.key, n = k === 'ArrowRight' ? i + 1 : k === 'ArrowLeft' ? i - 1 : k === 'Home' ? 0 : k === 'End' ? tabs.length - 1 : null;
      if (n === null) return; e.preventDefault(); pick((n + tabs.length) % tabs.length, true);
    });
  });
  pick(0);

  /* local time at each office */
  var clocks = [].slice.call(root.querySelectorAll('time[data-tz]'));
  function tick() {
    var now = new Date();
    clocks.forEach(function (c) {
      try { c.textContent = new Intl.DateTimeFormat('en-GB', { timeZone: c.getAttribute('data-tz'), weekday: 'short', hour: 'numeric', minute: '2-digit', hour12: true }).format(now).replace(',', ''); }
      catch (err) { c.textContent = ''; }
    });
  }
  tick(); setInterval(tick, 30000);

  /* copy address */
  [].slice.call(root.querySelectorAll('[data-copy]')).forEach(function (b) {
    if (!navigator.clipboard) { b.hidden = true; return; }
    b.addEventListener('click', function () {
      var label = b.querySelector('span'), text = b.closest('.kt-info').querySelector('[data-addr]').textContent;
      navigator.clipboard.writeText(text).then(function () {
        label.textContent = 'Address copied'; setTimeout(function () { label.textContent = 'Copy address'; }, 2000);
      });
    });
  });
})();
</script>
@endverbatim

@endsection
