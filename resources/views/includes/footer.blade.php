{{-- =====================================================================
     KAN Infocom global footer.
     Replaces the old <footer class="footer"> ... </footer> block.
     Classes are prefixed "kft-" so nothing clashes with css/style.css.
     Uses only what the layout already loads: Font Awesome 6.5.

     TO EDIT: the link lists and offices are defined once in the block below.
     ===================================================================== --}}
@php
$kftOfferings = [
    ['BI & Advanced Analytics',            '/bi'],
    ['Data Integration & Quality',         '/qlik'],
    ['Data & Advanced Analytics',          '/datavisualization'],
    ['Enterprise Data & AI Transformation','/enterprise-data-ai-transformation'],
    ['Cloud Analytics',                    '/cloudanalytics'],
    ['Business Solutions',                 '/businessolutions'],
    ['Staffing Augmentation',              '/staffing'],
    ['HRMS Solution',                      '/hrms'],
];
$kftProducts = [
    ['Customer Relationship Management (CRM)', '/crm'],
    ['Global HR Platform (ATS)',               '/ats'],
];
$kftCompany = [
    ['About Us',          '/about'],
    ['Industry Solutions','/industrysolutionmain'],
    ['Events & Blogs',    '/eventsandblogs'],
    ['Career',            '/career'],
    ['Contact',           '/contact'],
];
$kftOffices = [
    [
        'country' => 'India',
        'city'    => 'Mumbai',
        'entity'  => 'Global Headquarters',
        'address' => 'Unit 818, 8th Floor, The Wadhwa Gateway, Mulund Goregaon Link Road, Mulund (West), Mumbai 400080',
        'map'     => 'https://www.google.com/maps/dir/?api=1&destination=The+Gateway+by+Wadhwa+Mulund+Mumbai',
    ],
    [
        'country' => 'UAE',
        'city'    => 'Dubai',
        'entity'  => 'KAN INFOS Information Technology Co. LLC',
        'address' => 'H-70 Al Barsha First Building (373-408), Plot No. 34-0, Dubai, United Arab Emirates',
        'map'     => 'https://www.google.com/maps/dir/?api=1&destination=H-70+Al+Barsha+First+Building,+Plot+No.+34-0,+Dubai,+United+Arab+Emirates',
    ],
    [
        'country' => 'USA',
        'city'    => 'Wyoming',
        'entity'  => 'KAN INFOS Information Technology LLC',
        'address' => '30 N Gould St, Sheridan, WY 82801, United States',
        'map'     => 'https://www.google.com/maps/dir/?api=1&destination=30+N+Gould+St,+Sheridan,+WY+82801',
    ],
];
$kftSocials = [
    ['LinkedIn',  'fa-linkedin-in', 'https://www.linkedin.com/company/kan-infocom/'],
    ['YouTube',   'fa-youtube',     'https://www.youtube.com/@KANInfocomSolution'],
    ['Instagram', 'fa-instagram',   'https://www.instagram.com/kan.infocom/'],
    ['Facebook',  'fa-facebook-f',  'https://www.facebook.com/Kaninfos/'],
    ['X',         'fa-x-twitter',   'https://x.com/kan_india'],
];
$kftEmail = 'connect@kaninfos.com';
$kftPhone = '+91 96644 44786';
@endphp

<style>
.kft{--f-red:#ed1c24;--f-rose:#ff9aa0;--f-bg:#12123a;--f-bg2:#191946;--f-line:rgb(255 255 255 / .12);--f-text:rgb(255 255 255 / .74);
  position:relative;background:var(--f-bg);color:var(--f-text);font-family:Poppins,Montserrat,system-ui,sans-serif;font-size:.93rem;line-height:1.65;overflow:hidden}
.kft::before{content:"";position:absolute;inset:0 0 auto 0;height:3px;background:linear-gradient(90deg,var(--f-red),#7a1626 45%,transparent)}
.kft *{box-sizing:border-box}
.kft-wrap{max-width:1200px;margin:0 auto;padding:0 20px}
.kft a{color:var(--f-text);text-decoration:none;transition:color .2s,transform .2s,background .2s,border-color .2s}
.kft a:hover{color:#fff}
.kft a:focus-visible{outline:3px solid var(--f-rose);outline-offset:3px;border-radius:4px}
.kft h2{font-size:.78rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:#fff;margin:0 0 16px}
.kft h2::after{content:"";display:block;width:32px;height:2px;background:var(--f-red);margin-top:8px}
.kft ul{list-style:none;margin:0;padding:0}

/* Main grid */
.kft-main{display:grid;grid-template-columns:1.5fr 1.25fr 1.15fr 1.1fr;gap:40px;padding:52px 0 40px}
.kft-brand img{width:150px;height:auto;display:block;margin-bottom:16px}
.kft-brand p{margin:0 0 18px;max-width:340px}
.kft-links li{margin-bottom:9px}
.kft-links a{display:inline-block}
.kft-links a:hover{transform:translateX(4px)}
.kft-col + .kft-col h2:not(:first-child){margin-top:26px}
.kft-stack h2:not(:first-child){margin-top:26px}

/* Contact column */
.kft-contact li{display:flex;gap:12px;align-items:flex-start;margin-bottom:12px}
.kft-contact i{flex:0 0 34px;height:34px;border-radius:10px;display:grid;place-items:center;background:rgb(255 255 255 / .07);color:var(--f-rose);font-size:.85rem}
.kft-contact span{display:block;font-size:.74rem;letter-spacing:.06em;text-transform:uppercase;color:rgb(255 255 255 / .5)}
.kft-contact a{color:#fff;font-weight:500;word-break:break-word}
.kft-btn{display:inline-flex;align-items:center;gap:8px;margin-top:6px;padding:11px 22px;border-radius:50px;background:var(--f-red);color:#fff!important;font-weight:600;font-size:.88rem}
.kft-btn:hover{background:#c4131a;transform:translateY(-2px)}

/* Social */
.kft-social{display:flex;flex-wrap:wrap;gap:10px}
.kft-social a{width:38px;height:38px;border-radius:50%;display:grid;place-items:center;border:1px solid var(--f-line);color:#fff;font-size:.9rem}
.kft-social a:hover{background:var(--f-red);border-color:var(--f-red);transform:translateY(-3px)}

/* Offices */
.kft-offices{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;padding:26px 0;border-top:1px solid var(--f-line)}
.kft-office{padding:18px 20px;border:1px solid var(--f-line);border-radius:14px;background:rgb(255 255 255 / .03)}
.kft-office b{display:flex;align-items:center;gap:8px;color:#fff;font-size:.98rem;font-weight:600}
.kft-office b i{color:var(--f-red);font-size:.85rem}
.kft-office em{display:block;font-style:normal;font-size:.76rem;letter-spacing:.04em;color:var(--f-rose);margin:2px 0 8px}
.kft-office address{font-style:normal;margin:0 0 10px;font-size:.86rem;line-height:1.55}
.kft-office a{font-size:.82rem;font-weight:600;color:#fff}
.kft-office a i{font-size:.68rem;margin-left:5px}

/* Bottom bar */
.kft-bottom{background:#0d0d2b;border-top:1px solid var(--f-line);font-size:.82rem}
.kft-bottom .kft-wrap{display:flex;flex-wrap:wrap;gap:8px 24px;align-items:center;justify-content:space-between;padding-top:16px;padding-bottom:16px}
.kft-bottom p{margin:0}
.kft-bottom strong{color:#fff;font-weight:600}
.kft-legal{display:flex;flex-wrap:wrap;gap:6px 20px}

@media (max-width:991px){
  .kft-main{grid-template-columns:1fr 1fr;gap:32px;padding:44px 0 32px}
  .kft-offices{grid-template-columns:1fr}
}
@media (max-width:575px){
  .kft-main{grid-template-columns:1fr}
  .kft-bottom .kft-wrap{flex-direction:column;align-items:flex-start}
}
@media (prefers-reduced-motion:reduce){.kft a{transition:none}}
</style>

<footer class="kft">
  <div class="kft-wrap">
    <div class="kft-main">

      {{-- Brand --}}
      <div class="kft-brand">
        <a href="{{ url('/') }}" aria-label="KAN Infocom home">
          <img src="{{ asset('images/KANGlobal-CorporateLogo-White.png') }}" alt="KAN Infocom, Partner For Your Success" width="704" height="354" loading="lazy" decoding="async">
        </a>
        <p>KAN Infocom is a multi-technology company with its global delivery centre in Mumbai and offices in Dubai and the USA, delivering services and solutions across industries and verticals.</p>
        <ul class="kft-social" aria-label="KAN Infocom on social media">
          @foreach ($kftSocials as [$name, $icon, $href])
            <li><a href="{{ $href }}" target="_blank" rel="noopener" aria-label="{{ $name }} (opens in a new tab)"><i class="fa-brands {{ $icon }}" aria-hidden="true"></i></a></li>
          @endforeach
        </ul>
      </div>

      {{-- Offerings --}}
      <nav class="kft-col" aria-label="Offerings">
        <h2>Offerings</h2>
        <ul class="kft-links">
          @foreach ($kftOfferings as [$label, $path])
            <li><a href="{{ url($path) }}">{{ $label }}</a></li>
          @endforeach
        </ul>
      </nav>

      {{-- Products + Company --}}
      <nav class="kft-col kft-stack" aria-label="Products and company">
        <h2>Products</h2>
        <ul class="kft-links">
          @foreach ($kftProducts as [$label, $path])
            <li><a href="{{ url($path) }}">{{ $label }}</a></li>
          @endforeach
        </ul>
        <h2>Company</h2>
        <ul class="kft-links">
          @foreach ($kftCompany as [$label, $path])
            <li><a href="{{ url($path) }}">{{ $label }}</a></li>
          @endforeach
        </ul>
      </nav>

      {{-- Contact --}}
      <div class="kft-col">
        <h2>Get in touch</h2>
        <ul class="kft-contact">
          <li><i class="fa-solid fa-envelope" aria-hidden="true"></i><div><span>Email</span><a href="mailto:{{ $kftEmail }}">{{ $kftEmail }}</a></div></li>
          <li><i class="fa-solid fa-phone" aria-hidden="true"></i><div><span>Phone</span><a href="tel:{{ preg_replace('/[^0-9+]/', '', $kftPhone) }}">{{ $kftPhone }}</a></div></li>
        </ul>
        <a class="kft-btn" href="{{ url('/contact') }}">Request a Demo <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
      </div>
    </div>

    {{-- Offices --}}
    <div class="kft-offices" aria-label="Our offices">
      @foreach ($kftOffices as $o)
        <div class="kft-office">
          <b><i class="fa-solid fa-location-dot" aria-hidden="true"></i>{{ $o['city'] }}, {{ $o['country'] }}</b>
          <em>{{ $o['entity'] }}</em>
          <address>{{ $o['address'] }}</address>
          <a href="{{ $o['map'] }}" target="_blank" rel="noopener">Get directions<i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i><span class="visually-hidden"> to the {{ $o['city'] }} office (opens in a new tab)</span></a>
        </div>
      @endforeach
    </div>
  </div>

  {{-- Bottom bar --}}
  <div class="kft-bottom">
    <div class="kft-wrap">
      <p>&copy; {{ date('Y') }} <strong>KAN Infocom</strong>. All rights reserved.</p>
      <ul class="kft-legal">
        <li><a href="{{ url('/privacypolicy') }}">Privacy Policy</a></li>
        <li><a href="{{ url('/contact') }}">Contact</a></li>
      </ul>
    </div>
  </div>
</footer>
