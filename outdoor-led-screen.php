<!DOCTYPE html>

<html lang="en">
<head>

<script>
    function toggleFaq(trigger) {

        const item = trigger.closest('.faq-item');
        const faqList = trigger.closest('.faq-list');

        const isOpen = item.classList.contains('open');

        // Close all FAQ items
        faqList.querySelectorAll('.faq-item').forEach(function (faqItem) {

            faqItem.classList.remove('open');

            const faqTrigger = faqItem.querySelector('.faq-trigger');

            faqTrigger.classList.remove('active');
            faqTrigger.setAttribute('aria-expanded', 'false');

            const iconSvg = faqTrigger.querySelector('.faq-icon svg');

            // Change icon to plus
            iconSvg.innerHTML =
                '<line x1="12" y1="5" x2="12" y2="19"></line>' +
                '<line x1="5" y1="12" x2="19" y2="12"></line>';

        });

        // Open clicked FAQ item
        if (!isOpen) {

            item.classList.add('open');

            trigger.classList.add('active');

            trigger.setAttribute('aria-expanded', 'true');

            const iconSvg = trigger.querySelector('.faq-icon svg');

            // Change icon to minus
            iconSvg.innerHTML =
                '<line x1="5" y1="12" x2="19" y2="12"></line>';

        }

    }

    // Open first FAQ automatically
    document.addEventListener('DOMContentLoaded', function () {

        const firstFaqTrigger =
            document.querySelector('#faq .faq-trigger');

        if (firstFaqTrigger) {
            toggleFaq(firstFaqTrigger);
        }

    });
</script>

<style>
/* FAQ Section */
#faq .faq-wrap{max-width:860px;margin:0 auto}
#faq .faq-list{display:flex;flex-direction:column;gap:14px}
#faq .faq-item{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.12);border-radius:14px;overflow:hidden;transition:border-color .25s,background .25s,box-shadow .25s}
#faq .faq-item:hover{border-color:rgba(0,217,255,.45)}
#faq .faq-item.open{background:rgba(0,217,255,.06);border-color:var(--accent-cyan,#00D9FF);box-shadow:0 10px 30px rgba(0,0,0,.25)}
#faq .faq-trigger{width:100%;display:flex;align-items:center;justify-content:space-between;gap:18px;padding:20px 24px;background:transparent;border:0;color:#fff;text-align:left;font-family:'Poppins','Inter',sans-serif;font-size:1.02rem;font-weight:600;line-height:1.5;cursor:pointer}
#faq .faq-q-text{flex:1}
#faq .faq-icon{flex:0 0 32px;width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;border:1px solid rgba(255,255,255,.3);color:#fff;transition:background .25s,color .25s,border-color .25s}
#faq .faq-trigger.active .faq-icon{background:var(--accent-cyan,#00D9FF);border-color:var(--accent-cyan,#00D9FF);color:#050B2D}
#faq .faq-icon svg{width:14px;height:14px;stroke-width:2.2;stroke-linecap:round}
#faq .faq-body{display:none;padding:0 24px 22px;color:rgba(255,255,255,.78);font-size:.98rem;line-height:1.8}
#faq .faq-item.open .faq-body{display:block}
@media(max-width:600px){#faq .faq-trigger{padding:16px;font-size:.95rem}#faq .faq-body{padding:0 16px 18px;font-size:.92rem}}
</style>
<meta charset="utf-8"/>
<base href="/"/>
<link rel="canonical" href="https://www.pixonglobal.com/products/outdoor-led-screen" />
<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "BreadcrumbList",
  "itemListElement": [{
    "@type": "ListItem",
    "position": 1,
    "name": "Home",
    "item": "https://www.pixonglobal.com/"
  },{
    "@type": "ListItem",
    "position": 2,
    "name": "Products",
    "item": "https://www.pixonglobal.com/products"
  },{
    "@type": "ListItem",
    "position": 3,
    "name": "Outdoor LED Screen",
    "item": "https://www.pixonglobal.com/products/outdoor-led-screen"
  }]
}
</script>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<meta content="Durable outdoor LED screens for advertising with bright, high-quality visuals, weather-resistant performance, and reliable displays for businesses and events." name="description"/>
<meta content="indoor LED screen, high-resolution display, retail LED, corporate display, event screen, shopping mall LED" name="keywords"/>
<meta content="PIXON TECHNOLOGIES" name="author"/>
<title>Durable Outdoor LED Screens for Advertising - Pixon</title>
<link href="assets/favicon.png" rel="icon" type="image/png" />
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&amp;family=Poppins:wght@300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet"/>
<link href="style.css?v=3" rel="stylesheet"/>


</head>
<body>
<?php include 'header.php'; ?>
<main>
<!-- ============================================================
             HERO SECTION - Product Banner
             ============================================================ -->
<section aria-label="Hero Section" id="hero" style="display: flex; flex-direction: column; justify-content: center; height: auto !important; min-height: 55vh !important; padding-top: 120px; padding-bottom: 40px; position: relative; background-image: url('assets/product-bg.webp'); background-size: cover; background-position: center; background-repeat: no-repeat;">
<div style="position: absolute; inset: 0; background: rgba(3, 7, 18, 0.72); z-index: 0;"></div>
<div class="hero-bg" style="position: absolute; inset: 0; z-index: 1;">
<div class="hero-mesh"></div>
<div class="orb orb-1" style="background: radial-gradient(circle, var(--accent-cyan) 0%, transparent 70%); top: -10%; left: 10%;"></div>
</div>
<div class="hero-content" style="position: relative; z-index: 2;">
<div class="container">
<div class="animate-fade-in-up" style="max-width: 800px; margin: 0 auto; text-align: center;">
<h1 class="hero-title" style="font-size: clamp(32px, 4.5vw, 52px); margin-bottom: 16px;">
                            Outdoor LED Screen
                        </h1>
<p class="hero-sub" style="margin-bottom: 36px; max-width: 720px; margin-left: auto; margin-right: auto;">
                            Command attention from highways to stadiums with heavy-duty outdoor LED screens. Featuring up to 10,000 nits of brightness and IP68 sealed cabinets to survive the harshest climates.
                        </p>
</div>
</div>
</div>
</section>
<!-- ============================================================
             SECTION 1: KEY FEATURES & BENEFITS
             ============================================================ -->
<section class="section light-section">
<div class="container">
<div class="section-header text-center">
<div class="section-label">KEY HIGHLIGHTS</div>
<h2 class="section-title">Key Features &amp; <span class="hero-title-accent">Benefits</span></h2>
<p class="section-sub">Discover what makes Outdoor LED Screen the ideal choice for your business</p>
</div>
<div class="features-grid">
<!-- Feature 1 -->
<div class="feature-card reveal">
<div class="feature-icon">
<svg fill="none" height="40" stroke="var(--accent-cyan)" stroke-width="1.5" viewbox="0 0 24 24" width="40"><rect height="18" rx="2" ry="2" width="18" x="3" y="3"></rect><line x1="3" x2="21" y1="9" y2="9"></line></svg>
</div>
<h3 class="feature-title">Extreme Brightness</h3>
<p class="feature-desc">Up to 10,000 nits output ensures content slices through the harshest direct sunlight.</p>
</div>
<!-- Feature 2 -->
<div class="feature-card reveal reveal-delay-1">
<div class="feature-icon">
<svg fill="none" height="40" stroke="var(--accent-cyan)" stroke-width="1.5" viewbox="0 0 24 24" width="40"><circle cx="12" cy="12" r="10"></circle><path d="M12 6v6l4 2"></path></svg>
</div>
<h3 class="feature-title">IP68 Weatherproofing</h3>
<p class="feature-desc">Fully sealed cabinets resist torrential rain, dust storms, and coastal salt spray.</p>
</div>
<!-- Feature 3 -->
<div class="feature-card reveal reveal-delay-2">
<div class="feature-icon">
<svg fill="none" height="40" stroke="var(--accent-cyan)" stroke-width="1.5" viewbox="0 0 24 24" width="40"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2m0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z"></path></svg>
</div>
<h3 class="feature-title">Thermal Management</h3>
<p class="feature-desc">Intelligent aluminum heat sinks and forced air keep components cool in +60°C climates.</p>
</div>
<!-- Feature 4 -->
<div class="feature-card reveal reveal-delay-3">
<div class="feature-icon">
<svg fill="none" height="40" stroke="var(--accent-cyan)" stroke-width="1.5" viewbox="0 0 24 24" width="40"><path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2m0 18a8 8 0 1 1 0-16 8 8 0 0 1 0 16z"></path></svg>
</div>
<h3 class="feature-title">Vandal Resistant</h3>
<p class="feature-desc">Reinforced front masks and robust chassis protect against physical impact in public spaces.</p>
</div>
<!-- Feature 5 -->
<div class="feature-card reveal reveal-delay-4">
<div class="feature-icon">
<svg fill="none" height="40" stroke="var(--accent-cyan)" stroke-width="1.5" viewbox="0 0 24 24" width="40"><path d="M9 3H5a2 2 0 0 0-2 2v4m0 0H3m2 0v4a2 2 0 0 0 2 2h4m0 0v2m0-2h4a2 2 0 0 0 2-2v-4m0 0h2m-2 0v-4a2 2 0 0 0-2-2h-4"></path></svg>
</div>
<h3 class="feature-title">Smart Dimming</h3>
<p class="feature-desc">Automatic ambient light sensors adjust brightness to save power and prevent night glare.</p>
</div>
<!-- Feature 6 -->
<div class="feature-card reveal reveal-delay-5">
<div class="feature-icon">
<svg fill="none" height="40" stroke="var(--accent-cyan)" stroke-width="1.5" viewbox="0 0 24 24" width="40"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2m0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z"></path></svg>
</div>
<h3 class="feature-title">Remote Diagnostics</h3>
<p class="feature-desc">Cloud-based monitoring tracks individual cabinet health and temperature in real-time.</p>
</div>
<!-- Feature 7 -->
<div class="feature-card reveal">
<div class="feature-icon">
<svg fill="none" height="40" stroke="var(--accent-cyan)" stroke-width="1.5" viewbox="0 0 24 24" width="40"><circle cx="12" cy="12" r="5"></circle><line x1="12" x2="12" y1="1" y2="3"></line><line x1="12" x2="12" y1="21" y2="23"></line><line x1="4.22" x2="5.64" y1="4.22" y2="5.64"></line><line x1="18.36" x2="19.78" y1="18.36" y2="19.78"></line><line x1="1" x2="3" y1="12" y2="12"></line><line x1="21" x2="23" y1="12" y2="12"></line><line x1="4.22" x2="5.64" y1="19.78" y2="18.36"></line><line x1="18.36" x2="19.78" y1="5.64" y2="4.22"></line></svg>
</div>
<h3 class="feature-title">Anti-UV Coating</h3>
<p class="feature-desc">Prevents color fading and panel degradation under harsh sunlight.</p>
</div>
<!-- Feature 8 -->
<div class="feature-card reveal reveal-delay-1">
<div class="feature-icon">
<svg fill="none" height="40" stroke="var(--accent-cyan)" stroke-width="1.5" viewbox="0 0 24 24" width="40"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
</div>
<h3 class="feature-title">Intelligent Brightness Adjustment</h3>
<p class="feature-desc">Auto-dims at night to comply with city light regulations.</p>
</div>
</div>
</div>
</section>
<!-- ============================================================
             SECTION 3: APPLICATIONS & USE CASES
             ============================================================ -->
<section class="section">
<div class="container">
<div class="section-header text-center">
<div class="section-label">Applications</div>
<h2 class="section-title">Perfect For <span class="hero-title-accent">Every Industry</span></h2>
<p class="section-sub">Versatile applications across multiple sectors and environments</p>
</div>
<div class="applications-grid">
<!-- Application 1 -->
<div class="application-card reveal">
<div class="application-icon">
<svg fill="none" height="48" stroke="var(--accent-cyan)" stroke-width="1.5" viewbox="0 0 24 24" width="48"><path d="M18 8H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V10a2 2 0 0 0-2-2z"></path><line x1="9" x2="15" y1="13" y2="13"></line></svg>
</div>
<h3 class="application-title">Digital Billboards</h3>
<p class="application-desc">Maximize advertising revenue with eye-catching, long-distance visibility.</p>
</div>
<!-- Application 2 -->
<div class="application-card reveal reveal-delay-1">
<div class="application-icon">
<svg fill="none" height="48" stroke="var(--accent-cyan)" stroke-width="1.5" viewbox="0 0 24 24" width="48"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
</div>
<h3 class="application-title">Stadiums &amp; Arenas</h3>
<p class="application-desc">Energize fans with massive scoreboards and perimeter displays.</p>
</div>
<!-- Application 3 -->
<div class="application-card reveal reveal-delay-2">
<div class="application-icon">
<svg fill="none" height="48" stroke="var(--accent-cyan)" stroke-width="1.5" viewbox="0 0 24 24" width="48"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"></path></svg>
</div>
<h3 class="application-title">Building Facades</h3>
<p class="application-desc">Transform architecture into a dynamic canvas for branding and art.</p>
</div>
<!-- Application 4 -->
<div class="application-card reveal reveal-delay-3">
<div class="application-icon">
<svg fill="none" height="48" stroke="var(--accent-cyan)" stroke-width="1.5" viewbox="0 0 24 24" width="48"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
</div>
<h3 class="application-title">Theme Parks</h3>
<p class="application-desc">Entertain guests with weatherproof digital attractions and signage.</p>
</div>
<!-- Application 5 -->
<div class="application-card reveal reveal-delay-4">
<div class="application-icon">
<svg fill="none" height="48" stroke="var(--accent-cyan)" stroke-width="1.5" viewbox="0 0 24 24" width="48"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
</div>
<h3 class="application-title">Highway Signage</h3>
<p class="application-desc">Ensure critical information is visible under harsh sunlight and extreme weather.</p>
</div>
<!-- Application 6 -->
<div class="application-card reveal reveal-delay-5">
<div class="application-icon">
<svg fill="none" height="48" stroke="var(--accent-cyan)" stroke-width="1.5" viewbox="0 0 24 24" width="48"><rect height="18" rx="2" ry="2" width="18" x="3" y="3"></rect><line x1="9" x2="15" y1="9" y2="9"></line><line x1="9" x2="15" y1="15" y2="15"></line></svg>
</div>
<h3 class="application-title">Retail Plazas</h3>
<p class="application-desc">Draw foot traffic from the street with high-impact promotional screens.</p>
</div>
<!-- Application 7 -->
<div class="application-card reveal">
<div class="application-icon">
<svg fill="none" height="48" stroke="var(--accent-cyan)" stroke-width="1.5" viewbox="0 0 24 24" width="48"><rect height="12" rx="2" ry="2" width="18" x="3" y="3"></rect><line x1="8" x2="8" y1="21" y2="15"></line><line x1="16" x2="16" y1="21" y2="15"></line></svg>
</div>
<h3 class="application-title">Highway Billboards</h3>
<p class="application-desc">High-impact advertising visible to thousands of daily commuters.</p>
</div>
<!-- Application 8 -->
<div class="application-card reveal reveal-delay-1">
<div class="application-icon">
<svg fill="none" height="48" stroke="var(--accent-cyan)" stroke-width="1.5" viewbox="0 0 24 24" width="48"><rect height="20" rx="2.18" ry="2.18" width="20" x="2" y="2"></rect><line x1="7" x2="7" y1="2" y2="22"></line><line x1="17" x2="17" y1="2" y2="22"></line><line x1="2" x2="22" y1="12" y2="12"></line><line x1="2" x2="7" y1="7" y2="7"></line><line x1="2" x2="7" y1="17" y2="17"></line><line x1="17" x2="22" y1="17" y2="17"></line><line x1="17" x2="22" y1="7" y2="7"></line></svg>
</div>
<h3 class="application-title">Drive-in Movie Theaters</h3>
<p class="application-desc">Brilliant outdoor cinema experiences even before total darkness.</p>
</div>
</div>
</div>
</section>
<!-- ============================================================
             SECTION 4: GALLERY / IMAGE SHOWCASE
             ============================================================ -->
<section class="light-section section gallery-section" id="gallery">
<div class="container">
<div class="section-header text-center">
<div class="section-label">Reference Images</div>
<h2 class="section-title">Outdoor LED Screen <span class="hero-title-accent">References</span></h2>
</div>
<div class="bento-gallery">
<!-- Gallery Image 1 -->
<div class="bento-item reveal">
<img alt="Sports LED Display" src="assetss/Outdoor Products/outdoor led/sports-led-display-1000x1000.webp"/>

</div>
<!-- Gallery Image 2 -->
<div class="bento-item reveal reveal-delay-1">
<img alt="Outdoor LED Installation" src="assetss/Outdoor Products/outdoor led/new outdoor (1).webp"/>

</div>
<!-- Gallery Image 3 -->
<div class="bento-item reveal reveal-delay-2">
<img alt="Outdoor LED Installation" src="assetss/Outdoor Products/outdoor led/new outdoor (2).webp"/>

</div>
<!-- Gallery Image 4 -->
<div class="bento-item reveal reveal-delay-3">
<img alt="Outdoor LED Installation" src="assetss/Outdoor Products/outdoor led/new outdoor (3).webp"/>

</div>
<!-- Gallery Image 5 -->
<div class="bento-item reveal reveal-delay-4">
<img alt="Outdoor LED Installation" src="assetss/Outdoor Products/outdoor led/new outdoor (4).webp"/>

</div>
<!-- Gallery Image 6 -->
<div class="bento-item reveal reveal-delay-5">
<img alt="Outdoor LED Installation" src="assetss/Outdoor Products/outdoor led/new outdoor (5).webp"/>

</div>
<!-- Gallery Image 7 -->
<div class="bento-item reveal">
<img alt="Outdoor LED Installation" src="assetss/Outdoor Products/outdoor led/new outdoor (6).webp"/>

</div>
<!-- Gallery Image 8 -->
<div class="bento-item reveal reveal-delay-1">
<img alt="Outdoor LED Installation" src="assetss/Outdoor Products/outdoor led/new outdoor (7).webp"/>

</div>
<!-- Gallery Image 9 -->
<div class="bento-item reveal reveal-delay-2">
<img alt="Outdoor LED Installation" src="assetss/Outdoor Products/outdoor led/new outdoor (8).webp"/>

</div>
</div>
</div>
</section>

<!-- ============================================================
             SECTION 5: FAQ
             ============================================================ -->
<section class="section" id="faq">
<div class="container">
<div class="section-header text-center">
<div class="section-label">FAQ</div>
<h2 class="section-title">Frequently Asked <span class="hero-title-accent">Questions</span></h2>
</div>

<div class="faq-wrap">
<div class="faq-list">

<div class="faq-item">
<button class="faq-trigger" type="button" aria-expanded="false" onclick="toggleFaq(this)">
<span class="faq-q-text">Can outdoor LED screens withstand the UAE’s heat and dust?</span>
<div class="faq-icon">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
<line x1="12" y1="5" x2="12" y2="19"></line>
<line x1="5" y1="12" x2="19" y2="12"></line>
</svg>
</div>
</button>
<div class="faq-body">
Yes. A weatherproof, high-brightness screen with proper cooling performs well in UAE conditions. PIXON recommends the right solution based on your site.
</div>
</div>

<div class="faq-item">
<button class="faq-trigger" type="button" aria-expanded="false" onclick="toggleFaq(this)">
<span class="faq-q-text">Which pixel pitch is best for an outdoor LED screen?</span>
<div class="faq-icon">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
<line x1="12" y1="5" x2="12" y2="19"></line>
<line x1="5" y1="12" x2="19" y2="12"></line>
</svg>
</div>
</button>
<div class="faq-body">
It depends on the viewing distance. P3–P4 suits close viewing, while P6–P10 is better for billboards and large venues.
</div>
</div>

<div class="faq-item">
<button class="faq-trigger" type="button" aria-expanded="false" onclick="toggleFaq(this)">
<span class="faq-q-text">Do I need a permit for an outdoor LED screen in the UAE?</span>
<div class="faq-icon">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
<line x1="12" y1="5" x2="12" y2="19"></line>
<line x1="5" y1="12" x2="19" y2="12"></line>
</svg>
</div>
</button>
<div class="faq-body">
Outdoor advertising screens generally need approval. Requirements vary by emirate and location, so check with the relevant authority before installation.
</div>
</div>

</div>
</div>

</div>
</section>

<!-- ============================================================
             SECTION 6: CTA / GET STARTED
             ============================================================ -->
    <!-- ============================================================
         SECTION 7: CTA
         ============================================================ -->
    <section aria-labelledby="cta-heading" class="section cta-section" id="contact" style="padding: 0;">
    <div style="background: transparent; padding: 100px 20px; position: relative; overflow: hidden; display: flex; justify-content: center; align-items: center; text-align: center;">
        
        <!-- Left curved lines -->
        <svg width="300" height="100%" viewBox="0 0 300 400" preserveAspectRatio="none" style="position: absolute; left: 0; top: 0; opacity: 0.5; pointer-events: none;">
            <path d="M0,0 C120,80 150,250 0,400" fill="none" stroke="#ffffff" stroke-width="1.5"/>
            <path d="M0,0 C160,100 190,270 0,400" fill="none" stroke="#ffffff" stroke-width="1"/>
            <path d="M0,0 C200,120 230,290 0,400" fill="none" stroke="#ffffff" stroke-width="0.5"/>
        </svg>

        <!-- Right curved lines -->
        <svg width="300" height="100%" viewBox="0 0 300 400" preserveAspectRatio="none" style="position: absolute; right: 0; bottom: 0; opacity: 0.5; pointer-events: none;">
            <path d="M300,400 C180,320 150,150 300,0" fill="none" stroke="#ffffff" stroke-width="1.5"/>
            <path d="M300,400 C140,300 110,130 300,0" fill="none" stroke="#ffffff" stroke-width="1"/>
            <path d="M300,400 C100,280 70,110 300,0" fill="none" stroke="#ffffff" stroke-width="0.5"/>
        </svg>

        <div class="container" style="position: relative; z-index: 2; max-width: 1000px;">
            <div class="cta-label" style="color: rgba(255,255,255,0.8); text-transform: uppercase; letter-spacing: 2px; font-size: 0.85rem; font-weight: 700; margin-bottom: 15px;">UPGRADE TODAY</div>
            <h2 id="cta-heading" style="color: #ffffff; font-size: clamp(20px, 2.8vw, 30px); font-weight: 500; margin-bottom: 20px; font-family: 'Inter', sans-serif;">Ready To Upgrade Your Display Experience?</h2>
            <p style="color: rgba(255, 255, 255, 0.95); font-size: 1.1rem; line-height: 1.6; margin-bottom: 40px; font-weight: 400; max-width: 650px; margin-left: auto; margin-right: auto;">
                From precise LED module calibrations to massive commercial LED meshes, PIXON TECHNOLOGIES's engineering team is ready to design and calibrate your layout.
            </p>
            <div style="display: flex; justify-content: center; gap: 20px; flex-wrap: wrap;">
                <a href="contact.php" class="cta-btn-solid">
                    Contact Our Team
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
                <a href="contact.php" class="cta-btn-outline">
                    Schedule Consultation
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
        </div>
    </div>


    
</section>
</main>
<!-- ======================== FOOTER ======================== -->
<?php include 'footer.php'; ?>
</body>
</html>