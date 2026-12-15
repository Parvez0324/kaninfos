@extends('layouts.app')

@section('content')

@include('includes.header')


<section class="embedded-analytics-section">
    <div class="embedded-analytics-container">
        <div class="embedded-analytics-grid">

            <div class="embedded-analytics-text">
                <h2 class="embedded-analytics-heading animate-on-load">Embedded Analytics</h2>
                <p class="embedded-analytics-description animate-on-load">
                    Examples, benefits, and best practices. This guide provides practical advice to help you create world-class embedded analytics of your own.
                </p>
                <a href="#" class="embedded-analytics-cta animate-on-load">Get Embedded Analytics eBook</a>
            </div>

            <div class="embedded-analytics-visual animate-on-load">
                <div class="decorative-shape"></div>
                <img src="https://images.unsplash.com/photo-1542744095-291d1f67b221?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" 
                     alt="A team collaborating around a digital analytics dashboard"
                     class="embedded-analytics-image">
            </div>

        </div>
    </div>
</section>

<style>
.embedded-analytics-section {
    font-family: 'Roboto', sans-serif;
    padding: clamp(60px, 10vw, 100px) clamp(20px, 5vw, 60px);
    background-color: #ffffff; 
    overflow: hidden;
}

.embedded-analytics-container {
    max-width: 1100px;
    margin: 0 auto;
}

.embedded-analytics-grid {
    display: grid;
    grid-template-columns: 1fr; /* Default to 1 column for mobile */
    align-items: center;
    gap: 40px;
}

/* --- TEXT & CTA --- */
.embedded-analytics-heading {
    font-size: clamp(2em, 5vw, 3.2em); /* Smaller max size to stay on one line */
    font-weight: 700; /* Reduced from 900 */
    line-height: 1.2;
    color: #191946;
    margin-top: 0;
    margin-bottom: 25px;
    white-space: nowrap; /* Prevent line break on larger screens */
}

.embedded-analytics-description {
    font-size: 1rem;
    line-height: 1.7;
    color: #333;
    margin-bottom: 40px;
    max-width: 550px;
}

.embedded-analytics-cta {
    display: inline-block;
    background-color: #191946;
    color: #ffffff;
    font-size: 1.1em;
    font-weight: bold;
    text-decoration: none;
    padding: 16px 36px;
    border-radius: 50px;
    transition: all 0.3s ease;
    box-shadow: 0 8px 20px rgba(25, 25, 70, 0.2);
}

.embedded-analytics-cta:hover {
    background-color: #ED1C24; /* Updated hover color */
    transform: translateY(-4px);
    box-shadow: 0 14px 28px rgba(237, 28, 36, 0.25);
}

/* --- VISUAL ELEMENTS --- */
.embedded-analytics-visual {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
}

.decorative-shape {
    position: absolute;
    width: 90%;
    height: 90%;
    background-color: #eef2ff;
    border-radius: 24px;
    z-index: 1;
}

.embedded-analytics-image {
    position: relative;
    width: 100%;
    height: auto;
    border-radius: 16px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    z-index: 2;
}

/* --- ANIMATION --- */
.animate-on-load {
    opacity: 0;
    transform: translateY(20px);
    animation: fadeInUp 0.8s ease forwards;
}
.embedded-analytics-heading { animation-delay: 0.2s; }
.embedded-analytics-description { animation-delay: 0.4s; }
.embedded-analytics-cta { animation-delay: 0.6s; }
.embedded-analytics-visual { animation-delay: 0.5s; }

@keyframes fadeInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* --- RESPONSIVE DESIGN --- */
@media (min-width: 900px) {
    .embedded-analytics-grid {
        grid-template-columns: 1fr 0.8fr;
        gap: 60px;
    }
    .embedded-analytics-text {
        text-align: left;
    }
    .embedded-analytics-image {
        transform: translateX(-40px); /* Creates the overlap */
    }
}

@media (max-width: 899px) {
    .embedded-analytics-heading {
        margin-top: 25px; /* Fix heading spacing on mobile */
        text-align: center;
        white-space: normal;
        font-size: 1.8em;
    }
    .embedded-analytics-description,
    .embedded-analytics-cta {
        text-align: center;
        display: block;
        margin-left: auto;
        margin-right: auto;
    }
}

</style>


@endsection