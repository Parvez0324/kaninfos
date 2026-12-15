@extends('layouts.app')

@section('title', 'KAN Infocom - Privacy Policy')

@section('content')

@include('includes.header')

<style>
    /* Page Banner Styles */
    .page-banner {
        background: linear-gradient(135deg, #191946 0%, #29295c 100%);
        color: #ffffff;
        /* INCREASED TOP PADDING HERE TO 180px TO CLEAR THE FIXED HEADER */
        padding: 180px 20px 80px; 
        text-align: center;
        position: relative;
        border-bottom: 5px solid #ED1C24;
    }

    .page-banner h1 {
        font-size: 3rem;
        font-weight: 700;
        margin: 0 0 15px 0;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    .page-banner p {
        font-size: 1.2rem;
        color: #d1d1e4;
        margin: 0 0 20px 0;
        font-weight: 300;
    }

    .breadcrumbs {
        list-style: none;
        padding: 0;
        margin: 0;
        display: inline-flex;
        background: rgba(255, 255, 255, 0.1);
        padding: 8px 20px;
        border-radius: 30px;
        font-size: 0.95rem;
    }

    .breadcrumbs li {
        display: inline;
        color: #ffffff;
    }

    .breadcrumbs li a {
        color: #ED1C24;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .breadcrumbs li a:hover {
        color: #ffffff;
    }

    .breadcrumbs li::after {
        content: '\276F'; /* small right arrow */
        margin: 0 10px;
        color: #d1d1e4;
        font-size: 0.8rem;
    }

    .breadcrumbs li:last-child::after {
        content: '';
    }

    /* Privacy Policy Content Styles */
    .privacy-wrapper {
        background-color: #f8f9fa;
        padding: 60px 20px;
        font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        color: #333333;
        line-height: 1.7;
    }

    .privacy-container {
        max-width: 900px;
        margin: -100px auto 0; /* Pulls the container slightly up over the wrapper padding */
        background: #ffffff;
        padding: 50px 60px;
        border-radius: 12px;
        box-shadow: 0 15px 40px rgba(25, 25, 70, 0.1);
        position: relative;
        z-index: 10;
    }

    .privacy-header {
        text-align: right;
        margin-bottom: 30px;
        border-bottom: 2px solid #f1f1f1;
        padding-bottom: 15px;
    }

    .privacy-header p.effective-date {
        color: #191946;
        font-size: 1rem;
        font-weight: 600;
        background-color: #f8f9fa;
        display: inline-block;
        padding: 8px 20px;
        border-radius: 20px;
        border: 1px solid #e1e1e1;
        margin: 0;
    }

    .privacy-header p.effective-date span {
        color: #ED1C24;
    }

    .privacy-section {
        margin-bottom: 35px;
    }

    .privacy-section h2 {
        color: #191946;
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
    }

    .privacy-section h2::before {
        content: '';
        display: inline-block;
        width: 10px;
        height: 10px;
        background-color: #ED1C24;
        border-radius: 50%;
        margin-right: 12px;
    }

    .privacy-section p {
        margin-bottom: 15px;
        font-size: 1.05rem;
        color: #4a4a4a;
    }

    .privacy-list {
        list-style-type: none;
        padding-left: 0;
        margin-bottom: 20px;
    }

    .privacy-list li {
        position: relative;
        margin-bottom: 12px;
        padding-left: 30px;
        font-size: 1.05rem;
        color: #4a4a4a;
    }

    .privacy-list li::before {
        content: '✔';
        color: #ED1C24;
        font-size: 1rem;
        position: absolute;
        left: 0;
        top: 2px;
    }

    .privacy-list strong {
        color: #191946;
    }

    .privacy-contact {
        background-color: #f4f4f8;
        padding: 30px;
        border-left: 5px solid #ED1C24;
        border-radius: 0 8px 8px 0;
        margin-top: 50px;
    }

    .privacy-contact h3 {
        color: #191946;
        margin-top: 0;
        font-size: 1.4rem;
        margin-bottom: 15px;
    }

    .privacy-contact p {
        margin: 5px 0;
        font-size: 1.05rem;
    }

    .privacy-contact a {
        color: #ED1C24;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .privacy-contact a:hover {
        color: #191946;
        text-decoration: underline;
    }

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
        .page-banner {
            padding: 140px 20px 60px; /* Mobile adjustment */
        }
        .page-banner h1 {
            font-size: 2.2rem;
        }
        .privacy-container {
            padding: 30px 20px;
            margin-top: -60px;
        }
        .privacy-header {
            text-align: left;
        }
        .privacy-section h2 {
            font-size: 1.3rem;
        }
    }
</style>

<!-- Page Banner -->
<div class="page-banner full-width-section">
    <h1>Privacy Policy</h1>
    <p>Transparency and security for our users</p>
    <!--<ul class="breadcrumbs">-->
    <!--    <li><a href="/">Home</a></li>-->
    <!--    <li>Privacy Policy</li>-->
    <!--</ul>-->
</div>

<!-- Main Content -->
<div class="privacy-wrapper">
    <div class="privacy-container">
        
        <header class="privacy-header">
            <p class="effective-date"><span>Last Updated:</span> 01-July-2024</p>
        </header>

        <section class="privacy-section">
            <h2>1. Introduction</h2>
            <p><strong>KAN</strong> ("we," "us," or "our") is committed to safeguarding the privacy of visitors to our website, www.kaninfos.com. This Privacy Policy explains how we collect, use, disclose, and protect your personal information when you visit or interact with our website.</p>
        </section>

        <section class="privacy-section">
            <h2>2. Information We Collect</h2>
            <p>When you visit our website, we may collect the following types of information:</p>
            <ul class="privacy-list">
                <li><strong>Personal Information:</strong> Information you voluntarily provide when you contact us through our website forms, such as your name, email address, phone number, and any other information you choose to share.</li>
                <li><strong>Usage Data:</strong> Information about how you interact with our website, including your IP address, browser type, operating system, pages visited, time spent on pages, and referring URLs.</li>
                <li><strong>Cookies and Tracking Technologies:</strong> We use cookies and similar technologies to enhance your browsing experience, personalize content, and collect analytical data about website usage.</li>
            </ul>
        </section>

        <section class="privacy-section">
            <h2>3. How We Use Your Information</h2>
            <p>We use the information collected from our website for various purposes, including:</p>
            <ul class="privacy-list">
                <li><strong>Communication:</strong> To respond to your inquiries, requests, or feedback submitted through our website.</li>
                <li><strong>Website Improvement:</strong> To analyze website usage and improve the user experience.</li>
                <li><strong>Marketing:</strong> To send you promotional materials, updates, and other information that may be of interest, provided you have given your consent.</li>
                <li><strong>Security:</strong> To protect our website and users from fraud, unauthorized access, and other security risks.</li>
            </ul>
        </section>

        <section class="privacy-section">
            <h2>4. Information Sharing</h2>
            <p>We do not sell or rent your personal information to third parties. However, we may share your information in the following circumstances:</p>
            <ul class="privacy-list">
                <li><strong>Service Providers:</strong> We may share information with third-party service providers who assist us with website hosting, analytics, marketing, and other services.</li>
                <li><strong>Legal Compliance:</strong> We may disclose your information if required by law or in response to legal processes.</li>
                <li><strong>Protection:</strong> We may share information to protect the rights, property, or safety of KAN, our users, or others.</li>
            </ul>
        </section>

        <section class="privacy-section">
            <h2>5. Cookies and Tracking Technologies</h2>
            <p>Our website uses cookies and similar tracking technologies to collect information about your browsing activities. You can manage your cookie preferences through your browser settings, and you may choose to disable cookies, though this may affect the functionality of our website.</p>
        </section>

        <section class="privacy-section">
            <h2>6. Data Security</h2>
            <p>We implement industry-standard security measures to protect your personal information from unauthorized access, disclosure, alteration, or destruction. However, no method of transmission over the internet or electronic storage is completely secure.</p>
        </section>

        <section class="privacy-section">
            <h2>7. Third-Party Links</h2>
            <p>Our website may contain links to third-party websites or services that are not operated by us. We are not responsible for the privacy practices or content of these third-party sites, and we encourage you to review their privacy policies.</p>
        </section>

        <section class="privacy-section">
            <h2>8. Your Rights</h2>
            <p>Depending on your location, you may have the following rights regarding your personal information:</p>
            <ul class="privacy-list">
                <li><strong>Access:</strong> Request access to the personal information we hold about you.</li>
                <li><strong>Correction:</strong> Request corrections to any inaccurate or incomplete personal information.</li>
                <li><strong>Deletion:</strong> Request the deletion of your personal information, subject to certain exceptions.</li>
                <li><strong>Opt-Out:</strong> Opt-out of receiving marketing communications from us by following the unsubscribe instructions in the communication or contacting us directly.</li>
            </ul>
        </section>

        <section class="privacy-section">
            <h2>9. Changes to This Privacy Policy</h2>
            <p>We may update this Privacy Policy from time to time to reflect changes in our practices or legal requirements. Any changes will be posted on this page, and we encourage you to review the policy periodically.</p>
        </section>

        <section class="privacy-section privacy-contact">
            <h3>10. Contact Us</h3>
            <p>If you have any questions or concerns about this Privacy Policy or how we handle your personal information, please contact us at:</p>
            <br>
            <p><strong>KAN Infocom Solution India Private Limited</strong></p>
            <p>Email: <a href="mailto:connect@kaninfos.com">connect@kaninfos.com</a></p>
        </section>

    </div>
</div>

@endsection