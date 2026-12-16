<!DOCTYPE html>
<html lang="en">

<head>
    {{-- SEO Metadata --}}
    @include('partials.seo')
    <!-- Google tag (gtag.js) -->
    <script id="ACXConnectScript" type="text/javascript" src="https://crm.kaninfos.com/websites/6a521c63e5521/connect.js"></script>
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-0T33DVK2BE"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-0T33DVK2BE');
    </script>
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-BQN181PND8"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', 'G-BQN181PND8');
    </script>
    
    <meta charset="UTF-8">

    <!-- Browser Tab Dynamic Favicon (Light: Blue, Dark: White) -->
    @php
        $kanFavLight = asset('images/kan-favicon-light.png') . '?v=' . (file_exists(public_path('images/kan-favicon-light.png')) ? filemtime(public_path('images/kan-favicon-light.png')) : '20261216');
        $kanFavDark = asset('images/kan-favicon-dark.png') . '?v=' . (file_exists(public_path('images/kan-favicon-dark.png')) ? filemtime(public_path('images/kan-favicon-dark.png')) : '20261216');
    @endphp
    <link rel="icon" type="image/png" sizes="64x64" href="{{ $kanFavLight }}" media="(prefers-color-scheme: light)">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ $kanFavDark }}" media="(prefers-color-scheme: dark)">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ $kanFavLight }}">
    <script>
        (function () {
            var lightHref = @json($kanFavLight);
            var darkHref = @json($kanFavDark);
            function applyKanFavicon(isDark) {
                var link = document.getElementById('kan-dynamic-favicon');
                if (!link) {
                    link = document.createElement('link');
                    link.id = 'kan-dynamic-favicon';
                    link.rel = 'icon';
                    link.type = 'image/png';
                    link.sizes = '64x64';
                    document.head.appendChild(link);
                }
                link.href = isDark ? darkHref : lightHref;
            }
            if (window.matchMedia) {
                var mq = window.matchMedia('(prefers-color-scheme: dark)');
                applyKanFavicon(mq.matches);
                if (mq.addEventListener) {
                    mq.addEventListener('change', function (e) { applyKanFavicon(e.matches); });
                } else if (mq.addListener) {
                    mq.addListener(function (e) { applyKanFavicon(e.matches); });
                }
            } else {
                applyKanFavicon(false);
            }
        })();
    </script>

    <title>@yield('title', 'KAN Infocom - IT Solutions & Services')</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Meta Description & Keywords -->
    <meta name="description"
        content="@yield('meta_description', 'KAN INFOCOM provides innovative IT solutions, Staffing, and HRMS services. Discover how our expertise in technology can help grow your business.')">
    <meta name="keywords"
        content="@yield('meta_keywords', 'KAN Infocom, IT Solutions, Business Intelligence, Data Analytics, IT Staffing, Staff Augmentation, HRMS Solutions, Cloud Analytics, Qlik Partner, Power BI Services, Digital Transformation, Application Development, Enterprise Software, Navi Mumbai, Dubai')">

    <!-- Social Media Open Graph (Using New Logo) -->
    <meta property="og:site_name" content="KAN Infocom">
    <meta property="og:title" content="@yield('title', 'KAN Infocom - IT Solutions & Services')">
    <meta property="og:description"
        content="@yield('meta_description', 'KAN INFOCOM provides innovative IT solutions and services. Discover how our expertise in technology can help grow your business.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/KANGlobal-CorporateLogo-Normal.png') }}">
    <meta property="og:locale" content="en_US">

    <!-- Twitter Card Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="KAN Infocom - IT Solutions & Services">
    <meta name="twitter:description"
        content="KAN Infocom provides innovative IT solutions and services globally.">
    <meta name="twitter:image" content="{{ asset('images/KANGlobal-CorporateLogo-Normal.png') }}">
    <!-- ======================================================= -->

    <!-- CSS and Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,700;1,700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    
    <!-- Website tracking --> <script>window.wt=window.wt||function(){(wt.q=wt.q||[]).push(arguments)};</script> <script async src="https://crm.kaninfos.com/wt/t.js?k=wt_3wwpabjjl3cmj2dgirlyudyjw4hhlxba"></script>

</head>


<body>

    @include('includes.header')

    @if (Route::currentRouteName() === 'home')

    {{-- ===== Home hero slider (services and products banners): resources/views/includes/home-hero-slider.blade.php ===== --}}
    @include('includes.home-hero-slider')

    {{-- ===== Home sections below the hero banner: resources/views/includes/home-sections.blade.php ===== --}}
    @include('includes.home-sections')

    @endif

    <div class="container-fluid">
        @yield('content')
    </div>

    <!-- 1. HTML for the Scroll to Top Button -->
    <a href="#" id="scrollToTopBtn" title="Go to top">
        <i class="fas fa-arrow-up"></i>
    </a>

<!-- ======================================================= -->
  <!-- KAN INFOS SMART CHAT (Standalone / No-Server Version) -->
  <!-- ======================================================= -->
<style>
    /* ======================================================= */
    /* BASE STYLES (DESKTOP) */
    /* ======================================================= */
    #kan-chat-widget {
        font-family: 'Inter', system-ui, sans-serif;
        position: fixed;
        bottom: 110px; /* Perfect position above scroll button */
        right: 35px;   /* Aligned horizontally */
        z-index: 99999;
        pointer-events: none; 
    }
    
    .kan-chat-launcher, .kan-chat-window { pointer-events: auto; }

    .kan-chat-launcher {
        width: 60px; height: 60px;
        background: linear-gradient(135deg, #007bff, #0056b3);
        border-radius: 50%;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; transition: transform 0.3s;
        color: white; position: absolute; bottom: 0; right: 0;
    }
    .kan-chat-launcher:hover { transform: scale(1.1); }
    .kan-chat-launcher svg { width: 30px; height: 30px; fill: white; }

    .kan-chat-window {
        position: absolute; bottom: 75px; right: 0;
        width: 350px; height: 450px; max-height: 60vh;
        background: white; border-radius: 16px;
        box-shadow: 0 5px 40px rgba(0,0,0,0.16);
        display: flex; flex-direction: column;
        overflow: hidden; opacity: 0; visibility: hidden;
        transform: translateY(20px) scale(0.95);
        transition: all 0.3s cubic-bezier(0.19, 1, 0.22, 1);
        border: 1px solid #f0f0f0;
    }
    .kan-chat-window.active { opacity: 1; visibility: visible; transform: translateY(0) scale(1); }

    .kan-chat-header {
        background: linear-gradient(135deg, #007bff, #0056b3);
        padding: 15px 20px; color: white; flex-shrink: 0;
    }
    .kan-header-title { font-weight: 700; font-size: 1.1rem; display: block; }
    .kan-header-subtitle { font-size: 0.85rem; opacity: 0.9; }
    .kan-close-btn { position: absolute; top: 15px; right: 15px; cursor: pointer; opacity: 0.7; font-size: 20px; }
    
    .kan-chat-body {
        flex: 1; padding: 20px; overflow-y: auto;
        background: #f8f9fa; display: flex; flex-direction: column; gap: 12px;
    }
    
    .kan-msg { max-width: 85%; padding: 10px 14px; font-size: 0.9rem; line-height: 1.4; position: relative; animation: kanFadeIn 0.3s; }
    .kan-msg.bot { background: white; color: #333; border-radius: 18px 18px 18px 2px; border: 1px solid #eee; align-self: flex-start; }
    .kan-msg.user { background: #007bff; color: white; border-radius: 18px 18px 2px 18px; align-self: flex-end; }
    
    .kan-chat-footer { padding: 12px; background: white; border-top: 1px solid #eee; display: flex; gap: 10px; flex-shrink: 0; }
    .kan-chat-input {
        flex: 1; padding: 10px 15px; border-radius: 25px; border: 1px solid #ddd;
        outline: none; background: #f9f9f9; font-size: 0.9rem;
    }
    .kan-chat-input:focus { background: white; border-color: #007bff; }
    .kan-chat-send {
        width: 40px; height: 40px; border-radius: 50%; background: #007bff;
        border: none; color: white; cursor: pointer; display: flex; align-items: center; justify-content: center;
        transition: background 0.2s;
    }
    .kan-chat-send:hover { background: #0056b3; }
    .kan-chat-send svg { width: 16px; height: 16px; fill: white; margin-left: 2px; }

    @keyframes kanFadeIn { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }

    /* ======================================================= */
    /* RESPONSIVE DESIGN (TABLETS & MOBILE) */
    /* ======================================================= */

    /* Tablets and Small Laptops */
    @media screen and (max-width: 768px) {
        #kan-chat-widget {
            bottom: 90px;
            right: 25px;
        }
        .kan-chat-window {
            width: 320px;
            max-height: 65vh;
        }
    }

    /* Mobile Phones */
    @media screen and (max-width: 480px) {
        #kan-chat-widget {
            bottom: 75px;
            right: 15px; /* Bring closer to edge */
        }
        
        /* Scale down the button slightly */
        .kan-chat-launcher {
            width: 55px; height: 55px;
        }
        .kan-chat-launcher svg {
            width: 26px; height: 26px;
        }

        /* Make chat window span the screen width */
        .kan-chat-window {
            width: calc(100vw - 30px); /* 100% width minus 15px margins on left/right */
            height: 500px;
            max-height: 75vh; /* Give it more height on mobile */
            bottom: 65px;     /* Move it closer to the button */
            right: 0;
            border-radius: 12px;
        }

        /* Optimize padding for smaller screens */
        .kan-chat-header {
            padding: 12px 15px;
        }
        .kan-chat-body {
            padding: 15px;
            gap: 10px;
        }
        .kan-chat-footer {
            padding: 10px;
        }
        .kan-chat-input {
            padding: 8px 12px;
        }
    }
</style>

<div id="kan-chat-widget">
    <div class="kan-chat-window" id="kanWindow">
        <div class="kan-chat-header">
            <div class="kan-header-info">
                <span class="kan-header-title">Kan Infos Support</span>
                <span class="kan-header-subtitle">We reply instantly!</span>
            </div>
            <span class="kan-close-btn" onclick="toggleKanChat()">&times;</span>
        </div>
        <div class="kan-chat-body" id="kanChatBody"></div>
        <div class="kan-chat-footer">
            <input type="text" id="kanInput" class="kan-chat-input" placeholder="Type a message...">
            <button class="kan-chat-send" onclick="sendKanMessage()">
                <svg viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"></path></svg>
            </button>
        </div>
    </div>

    <div class="kan-chat-launcher" onclick="toggleKanChat()">
        <svg viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"></path></svg>
    </div>
</div>

<script>
    // --- CONFIGURATION ---
    // IMPORTANT: Make sure this URL is correct. If you are testing locally, use http://localhost:8000/api/chat/public
    const CRM_API_URL = "https://crm.kaninfos.com/api/chat/public"; 

    // --- STATE ---
    let chatStage = 'init';
    let storedName = '';
    let isOpen = false;
    let hasInitialized = false;

    // --- UI ELEMENTS ---
    const kanWindow = document.getElementById('kanWindow');
    const kanBody = document.getElementById('kanChatBody');
    const kanInput = document.getElementById('kanInput');

    // --- FUNCTIONS ---
    function toggleKanChat() {
        isOpen = !isOpen;
        if (isOpen) {
            kanWindow.classList.add('active');
            setTimeout(() => kanInput.focus(), 300);
            if (!hasInitialized) {
                // Trigger initial bot greeting via API
                sendMessageToApi('', 'init');
                hasInitialized = true;
            }
        } else {
            kanWindow.classList.remove('active');
        }
    }

    function appendMessage(text, sender) {
        const div = document.createElement('div');
        div.className = `kan-msg ${sender}`;
        div.innerHTML = text.replace(/\n/g, '<br>');
        kanBody.appendChild(div);
        kanBody.scrollTop = kanBody.scrollHeight;
    }

    function sendKanMessage() {
        const text = kanInput.value.trim();
        if (!text) return;

        // Show User Message
        appendMessage(text, 'user');
        kanInput.value = '';

        // Send to API
        sendMessageToApi(text, chatStage, storedName);
    }

    kanInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendKanMessage();
    });

    // --- API CONNECTION ---
    async function sendMessageToApi(message, stage, name = '') {
        try {
            const response = await fetch(CRM_API_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    message: message,
                    stage: stage,
                    name: name
                })
            });

            if (!response.ok) {
                throw new Error(`Server Error: ${response.status}`);
            }

            const data = await response.json();

            // Update State from Server Response
            if (data.next_stage) chatStage = data.next_stage;
            if (data.save_name) storedName = data.save_name;

            // Show Bot Reply
            if (data.reply) {
                setTimeout(() => {
                    appendMessage(data.reply, 'bot');
                }, 500);
            }

        } catch (error) {
            console.error("Chat Error:", error);
            // Fallback message
            appendMessage("We are having trouble connecting to the server. Please email us directly.", 'bot');
        }
    }
</script>
  <!-- ======================================================= -->
    <!-- ======================================================= -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Include JS -->
    <script src="{{ asset('js/app.js') }}" defer></script>


    @include('includes.footer')
</body>

</html>