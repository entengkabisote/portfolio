<!doctype html>
<html lang="en">
<head>
  <!-- Meta -->
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>EPR — Web Apps Developer (PHP • MySQL • Bootstrap)</title>
<meta name="description" content="Eric builds smart, secure, and scalable web applications using PHP, MySQL, HTML, CSS, JavaScript, and Bootstrap.">
<meta name="keywords" content="web apps developer, PHP, MySQL, Bootstrap, API integration, responsive design, Philippines">

<link rel="canonical" href="https://epratwork.smscorp.ph/">
<meta name="robots" content="index,follow">

<!-- Open Graph -->
<meta property="og:type" content="website">
<meta property="og:title" content="EPR — Web Apps Developer">
<meta property="og:description" content="Custom PHP & MySQL web apps. Secure, fast, and scalable.">
<meta property="og:url" content="https://epratwork.smscorp.ph/">
<meta property="og:image" content="https://epratwork.smscorp.ph/og-image.jpg">


  <!-- Favicon (replace the href when you have one) -->
  <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🛠️</text></svg>">

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Styles -->
  <style>
    :root{
      --brand:#0d6efd;
      --bg-soft:#f8f9fa;
    }
    html{scroll-behavior:smooth}
    .hero{
      background: radial-gradient(1200px 600px at 80% -10%, rgba(13,110,253,.15), transparent 60%),
                  linear-gradient(180deg, #fff, #f9fbff);
    }
    .badge-tech{border:1px solid #e9ecef}
    .shadow-soft{box-shadow:0 10px 25px rgba(0,0,0,.06)}
    .nav-link{font-weight:500}
    .section-title span{color:var(--brand)}
    .card h5{font-weight:700}
    .form-control, .form-select{padding:.7rem .9rem}
    .btn-round{border-radius:999px; padding:.7rem 1.1rem}
    .sticky-cta{
      position: fixed; bottom: 20px; right: 20px; z-index: 1030;
    }
    .offer-list li{font-size:.95rem; line-height:1.35}
    .offer-list i{font-size:1rem; color:#22c55e}

    [id]{ scroll-margin-top: 90px; }

    .hero{ padding-top:2.5rem !important; padding-bottom:2.5rem !important; }
    @media (min-width:992px){ .hero{ padding-top:3rem !important; padding-bottom:3rem !important; } }

  </style>

  <!-- Schema (JSON-LD) -->
  <script type="application/ld+json">
  {
    "@context":"https://schema.org",
    "@type":"Person",
    "name":"Eric",
    "jobTitle":"Web Applications Developer",
    "url":"https://epratwork.smscorp.ph/",
    "sameAs":[],
    "knowsAbout":["PHP","MySQL","Bootstrap","JavaScript","API Integration","Web Security","Responsive UI"],
    "hasOfferCatalog":{
      "@type":"OfferCatalog",
      "name":"Web App Services",
      "itemListElement":[
        {"@type":"Offer","name":"Custom Web Application Development"},
        {"@type":"Offer","name":"Database Design & Optimization"},
        {"@type":"Offer","name":"API Integration"},
        {"@type":"Offer","name":"Responsive UI with Bootstrap"},
        {"@type":"Offer","name":"Web App Security Enhancements"},
        {"@type":"Offer","name":"Maintenance & Feature Upgrades"}
      ]
    }
  }
  </script>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#"><i class="bi bi-code-slash me-2"></i>EPR @ Work Dev</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="#portfolio">Projects</a></li>
          <li class="nav-item"><a class="nav-link" href="#process">Process</a></li>
          <li class="nav-item"><a class="nav-link" href="#solutions">Solutions</a></li>
          <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
          <li class="nav-item ms-lg-3">
            <a class="btn btn-primary btn-round" href="#contact"><i class="bi bi-send me-1"></i> Get a Free Quote</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero -->
  <header class="hero py-5">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <h1 class="display-5 fw-bold mb-3">Building <span class="text-primary">Smart, Secure,</span> and <span class="text-primary">Scalable</span> Web Applications</h1>
          <p class="lead text-secondary mb-4">
            I’m Eric—PHP & MySQL developer crafting efficient systems with Bootstrap UI, solid security, and clean code.
          </p>
          <div class="d-flex gap-2">
            <a href="#portfolio" class="btn btn-primary btn-round"><i class="bi bi-eye me-1"></i> View My Work</a>
            <a href="#contact" class="btn btn-outline-primary btn-round"><i class="bi bi-telephone me-1"></i> Talk to Me</a>
          </div>
          <div class="mt-4 d-flex flex-wrap gap-2">
            <span class="badge rounded-pill bg-light text-dark badge-tech">PHP</span>
            <span class="badge rounded-pill bg-light text-dark badge-tech">MySQL</span>
            <span class="badge rounded-pill bg-light text-dark badge-tech">JavaScript</span>
            <span class="badge rounded-pill bg-light text-dark badge-tech">Bootstrap</span>
            <span class="badge rounded-pill bg-light text-dark badge-tech">REST APIs</span>
            <span class="badge rounded-pill bg-light text-dark badge-tech">Security</span>
          </div>

          <!-- INSERT inside Hero, left column (after the tech badges) -->
          <div class="what-we-offer mt-4">
            <h6 class="fw-semibold mb-2">What do we offer?</h6>
            <ul class="offer-list list-unstyled row row-cols-1 row-cols-md-2 gx-4 gy-2 mb-0">
              <li class="col d-flex"><i class="bi bi-check-circle-fill me-2"></i><span>Custom Web Applications (any industry)</span></li>
              <li class="col d-flex"><i class="bi bi-check-circle-fill me-2"></i><span>Database-Driven Systems (MySQL, CRUD)</span></li>
              <li class="col d-flex"><i class="bi bi-check-circle-fill me-2"></i><span>E-commerce & Booking Platforms</span></li>
              <li class="col d-flex"><i class="bi bi-check-circle-fill me-2"></i><span>Content Management Systems (CMS)</span></li>
              <li class="col d-flex"><i class="bi bi-check-circle-fill me-2"></i><span>Progressive Web Apps (PWA, offline-ready)</span></li>
              <li class="col d-flex"><i class="bi bi-check-circle-fill me-2"></i><span>API Integration (payments, maps, messaging)</span></li>
              <li class="col d-flex"><i class="bi bi-check-circle-fill me-2"></i><span>Inventory & Asset Management</span></li>
              <li class="col d-flex"><i class="bi bi-check-circle-fill me-2"></i><span>Media Apps (Videoke / Spotify-like)</span></li>
              <li class="col d-flex"><i class="bi bi-check-circle-fill me-2"></i><span>Maritime Solutions (PREMOS, Rest Hours, Inspections, CMS)</span></li>
              <li class="col d-flex"><i class="bi bi-check-circle-fill me-2"></i><span>Responsive UI (Bootstrap) & Security</span></li>
            </ul>
          </div>

        </div>
        <div class="col-lg-5">
          <div class="card shadow-soft">
            <div class="card-body p-4">
              <h5 class="fw-bold mb-2">Quick Project Brief</h5>
              <p class="text-secondary mb-3">Tell me what you need—I'll reply with options and a free estimate.</p>
              <form id="quickBriefForm" novalidate>
                <div class="mb-3">
                  <label class="form-label">Your Name</label>
                  <input type="text" class="form-control" name="name" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Email</label>
                  <input type="email" class="form-control" name="email" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">What do you want to build?</label>
                  <textarea class="form-control" rows="3" name="message" required></textarea>
                </div>
                <!-- Honeypot -->
                <input type="text" name="company" class="d-none" tabindex="-1" autocomplete="off">
                <button class="btn btn-primary w-100 btn-round" type="submit">
                  <i class="bi bi-lightning-charge me-1"></i> Get Free Estimate
                </button>
                <div class="form-text mt-2">No spam. I usually reply within the day.</div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Services -->
<section id="services" class="py-5 bg-white">
  <div class="container">
    <h2 class="section-title fw-bold mb-4">My <span>Services</span></h2>

    <!-- Generic services -->
    <div class="row g-4 mb-4">
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-soft">
          <div class="card-body">
            <div class="d-flex align-items-center mb-3">
              <i class="bi bi-window-sidebar fs-3 text-primary me-2"></i>
              <h5 class="mb-0">Custom Web Applications</h5>
            </div>
            <p class="text-secondary">End-to-end systems tailored to your workflow—secure, scalable, and fast.</p>
            <ul class="small mb-0">
              <li>Business process automation</li>
              <li>Role-based access control</li>
              <li>Audit trail & reporting</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-soft">
          <div class="card-body">
            <div class="d-flex align-items-center mb-3">
              <i class="bi bi-database fs-3 text-primary me-2"></i>
              <h5 class="mb-0">Database-Driven Systems</h5>
            </div>
            <p class="text-secondary">MySQL design, normalization, indexing, and optimization for speed & integrity.</p>
            <ul class="small mb-0">
              <li>Schema design & migrations</li>
              <li>Query tuning & caching</li>
              <li>Backups & maintenance</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-soft">
          <div class="card-body">
            <div class="d-flex align-items-center mb-3">
              <i class="bi bi-phone fs-3 text-primary me-2"></i>
              <h5 class="mb-0">Responsive Websites & CMS</h5>
            </div>
            <p class="text-secondary">Bootstrap sites with easy content management and SEO-friendly structure.</p>
            <ul class="small mb-0">
              <li>Custom CMS or headless-ready</li>
              <li>SEO meta & OpenGraph</li>
              <li>Fast load & accessibility</li>
            </ul>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-soft">
          <div class="card-body">
            <div class="d-flex align-items-center mb-3">
              <i class="bi bi-basket3 fs-3 text-primary me-2"></i>
              <h5 class="mb-0">E-commerce & Booking</h5>
            </div>
            <p class="text-secondary">Product catalogs, carts, orders, schedules, and secure flows.</p>
            <ul class="small mb-0">
              <li>Inventory & orders</li>
              <li>Booking calendars</li>
              <li>3rd-party API integration</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-soft">
          <div class="card-body">
            <div class="d-flex align-items-center mb-3">
              <i class="bi bi-plug fs-3 text-primary me-2"></i>
              <h5 class="mb-0">API Integration</h5>
            </div>
            <p class="text-secondary">Connect payments, messaging, maps, and analytics—done right.</p>
            <ul class="small mb-0">
              <li>REST/webhooks</li>
              <li>Retries & logging</li>
              <li>Error monitoring</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-soft">
          <div class="card-body">
            <div class="d-flex align-items-center mb-3">
              <i class="bi bi-shield-lock fs-3 text-primary me-2"></i>
              <h5 class="mb-0">Security & Maintenance</h5>
            </div>
            <p class="text-secondary">Harden existing apps and keep them stable with updates.</p>
            <ul class="small mb-0">
              <li>XSS/CSRF/SQLi defenses</li>
              <li>Session hardening</li>
              <li>Bug fixes & refactors</li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <div class="text-center">
      <a href="#solutions" class="btn btn-outline-primary btn-round"><i class="bi bi-grid-3x3-gap me-1"></i> See Ready-Made Solutions</a>
    </div>
  </div>
</section>

<!-- Solutions / Use Cases -->
<section id="solutions" class="py-5" style="background:var(--bg-soft)">
  <div class="container">
    <h2 class="section-title fw-bold mb-4">Ready-Made <span>Solutions</span></h2>
    <div class="row g-4">
      <!-- Maritime -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-soft">
          <div class="card-body">
            <h5 class="mb-1">Predictive Maintenance (PREMOS)</h5>
            <p class="text-secondary small mb-2">Logs, inspections, alerts, PDF/Email reports for vessels.</p>
            <span class="badge bg-light text-dark me-1">Maritime</span>
            <span class="badge bg-light text-dark me-1">PHP</span>
            <span class="badge bg-light text-dark me-1">MySQL</span>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-soft">
          <div class="card-body">
            <h5 class="mb-1">Maritime Inspection</h5>
            <p class="text-secondary small mb-2">Checklists, findings, corrective actions, exportable reports.</p>
            <span class="badge bg-light text-dark me-1">Maritime</span>
            <span class="badge bg-light text-dark me-1">Bootstrap</span>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-soft">
          <div class="card-body">
            <h5 class="mb-1">Rest Hours Logbook</h5>
            <p class="text-secondary small mb-2">Crew rest hours tracking with alerts and compliance view.</p>
            <span class="badge bg-light text-dark me-1">Maritime</span>
            <span class="badge bg-light text-dark me-1">Compliance</span>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-soft">
          <div class="card-body">
            <h5 class="mb-1">Crewing Management System (On-going)</h5>
            <p class="text-secondary small mb-2">Profiles, documents, roles/permissions, and activity logs.</p>
            <span class="badge bg-light text-dark me-1">Maritime</span>
            <span class="badge bg-light text-dark me-1">Role-based</span>
          </div>
        </div>
      </div>

      <!-- Generic -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-soft">
          <div class="card-body">
            <h5 class="mb-1">Inventory Management</h5>
            <p class="text-secondary small mb-2">Items, suppliers, stock movements, low-stock alerts, reports.</p>
            <span class="badge bg-light text-dark me-1">Generic</span>
            <span class="badge bg-light text-dark me-1">CRUD</span>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-soft">
          <div class="card-body">
            <h5 class="mb-1">Videoke / Spotify-like</h5>
            <p class="text-secondary small mb-2">Queue, history, playlists, local/remote media playback.</p>
            <span class="badge bg-light text-dark me-1">Media</span>
            <span class="badge bg-light text-dark me-1">PWA-ready</span>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-soft">
          <div class="card-body">
            <h5 class="mb-1">Website with CMS</h5>
            <p class="text-secondary small mb-2">Update pages, blogs, and media without touching code.</p>
            <span class="badge bg-light text-dark me-1">CMS</span>
            <span class="badge bg-light text-dark me-1">SEO</span>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-soft">
          <div class="card-body">
            <h5 class="mb-1">Progressive Web App (PWA)</h5>
            <p class="text-secondary small mb-2">Installable, offline-capable web apps for mobile and desktop.</p>
            <span class="badge bg-light text-dark me-1">PWA</span>
            <span class="badge bg-light text-dark me-1">Offline</span>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-soft">
          <div class="card-body">
            <h5 class="mb-1">E-commerce / Booking</h5>
            <p class="text-secondary small mb-2">Catalogs, carts, payments*, schedules, and confirmations.</p>
            <span class="badge bg-light text-dark me-1">Commerce</span>
            <span class="badge bg-light text-dark me-1">Booking</span>
            <div class="small text-secondary mt-1">*Payment gateway optional / per project</div>
          </div>
        </div>
      </div>
    </div>

    <div class="text-center mt-4">
      <a href="#contact" class="btn btn-primary btn-round"><i class="bi bi-send me-1"></i> Get a Free Consultation</a>
    </div>
  </div>
</section>


  <!-- Portfolio -->
  <section id="portfolio" class="py-5" style="background:var(--bg-soft)">
    <div class="container">
      <h2 class="section-title fw-bold mb-4">Selected <span>Projects</span></h2>
      <div class="row g-4">
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 shadow-soft">
            <img loading="lazy" src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?q=80&w=1600&auto=format&fit=crop" class="card-img-top" alt="Predictive Maintenance dashboard mockup">
            <div class="card-body">
              <h5>Predictive Maintenance (PREMOS)</h5>
              <p class="text-secondary small mb-3">Equipment logs, inspections, alerts, and PDF exports for maritime vessels.</p>
              <span class="badge bg-light text-dark me-1">PHP</span>
              <span class="badge bg-light text-dark me-1">MySQL</span>
              <span class="badge bg-light text-dark me-1">Bootstrap</span>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 shadow-soft">
            <img loading="lazy" src="https://images.unsplash.com/photo-1461749280684-dccba630e2f6?q=80&w=1600&auto=format&fit=crop" class="card-img-top" alt="Karaoke web app mockup">
            <div class="card-body">
              <h5>Videoke Web App</h5>
              <p class="text-secondary small mb-3">Queueing, history, and playlist features with local/file streaming.</p>
              <span class="badge bg-light text-dark me-1">PHP</span>
              <span class="badge bg-light text-dark me-1">JS</span>
              <span class="badge bg-light text-dark me-1">Bootstrap</span>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 shadow-soft">
            <img loading="lazy" src="https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?q=80&w=1600&auto=format&fit=crop" class="card-img-top" alt="Crew Management system mockup">
            <div class="card-body">
              <h5>Crew Management System</h5>
              <p class="text-secondary small mb-3">Secure, role-based access with logs, notifications, and forms.</p>
              <span class="badge bg-light text-dark me-1">PHP</span>
              <span class="badge bg-light text-dark me-1">MySQL</span>
              <span class="badge bg-light text-dark me-1">Bootstrap</span>
            </div>
          </div>
        </div>
      </div>
      <div class="text-center mt-4">
        <a href="#contact" class="btn btn-outline-primary btn-round"><i class="bi bi-briefcase me-1"></i> Need something similar?</a>
      </div>
    </div>
  </section>

  <!-- Process -->
  <section id="process" class="py-5">
    <div class="container">
      <h2 class="section-title fw-bold mb-4">How <span>I Work</span></h2>
      <div class="row g-4">
        <div class="col-md-6 col-lg-3">
          <div class="card h-100 shadow-soft">
            <div class="card-body">
              <h5><i class="bi bi-chat-dots me-2 text-primary"></i>1) Discovery</h5>
              <p class="text-secondary small mb-0">Gather goals, users, features, and constraints. Quick estimate follows.</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="card h-100 shadow-soft">
            <div class="card-body">
              <h5><i class="bi bi-diagram-3 me-2 text-primary"></i>2) Design</h5>
              <p class="text-secondary small mb-0">Schema + flows + UI. Agree on milestones & timeline.</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="card h-100 shadow-soft">
            <div class="card-body">
              <h5><i class="bi bi-braces-asterisk me-2 text-primary"></i>3) Build</h5>
              <p class="text-secondary small mb-0">Iterative dev with secure coding and frequent previews.</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="card h-100 shadow-soft">
            <div class="card-body">
              <h5><i class="bi bi-rocket-takeoff me-2 text-primary"></i>4) Launch</h5>
              <p class="text-secondary small mb-0">Deploy, docs, and handover. Post-launch support as needed.</p>
            </div>
          </div>
        </div>
      </div>      
    </div>
  </section>

  <!-- FAQ -->
  <section id="faq" class="py-5" style="background:var(--bg-soft)">
    <div class="container">
      <h2 class="section-title fw-bold mb-4">FAQs</h2>
      <div class="accordion" id="faqAcc">
        <div class="accordion-item">
          <h2 class="accordion-header" id="q1">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#a1">How much does a project cost?</button>
          </h2>
          <div id="a1" class="accordion-collapse collapse show" data-bs-parent="#faqAcc">
            <div class="accordion-body">Depends on scope. Small features can be fixed-price; larger apps use milestone billing after a detailed brief.</div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header" id="q2">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#a2">How long does it take?</button>
          </h2>
          <div id="a2" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
            <div class="accordion-body">Simple pages: days. Full apps: weeks. We set a realistic timeline after discovery.</div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header" id="q3">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#a3">Do you maintain existing systems?</button>
          </h2>
          <div id="a3" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
            <div class="accordion-body">Yes—bug fixes, refactors, security hardening, and feature upgrades without breaking current flows.</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact -->
  <section id="contact" class="py-5">
    <div class="container">
      <h2 class="section-title fw-bold mb-4">Contact <span>Me</span></h2>
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="card h-100 shadow-soft">
            <div class="card-body p-4">
              <h5 class="fw-bold mb-2">Let’s build your web app</h5>
              <p class="text-secondary">Send details below. I’ll reply with suggestions and a quote.</p>
              <form id="contactForm" novalidate>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label">Full Name</label>
                    <input type="text" class="form-control" name="full_name" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Phone (optional)</label>
                    <input type="text" class="form-control" name="phone">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Budget (optional)</label>
                    <select class="form-select" name="budget">
                      <option value="">Select</option>
                      <option>₱10k–₱25k</option>
                      <option>₱25k–₱60k</option>
                      <option>₱60k–₱120k</option>
                      <option>₱120k+</option>
                    </select>
                  </div>
                  <div class="col-12">
                    <label class="form-label">Project Details</label>
                    <textarea class="form-control" rows="4" name="details" required placeholder="What problem are we solving? Key features? Deadline?"></textarea>
                  </div>
                  <!-- Honeypot -->
                  <input type="text" name="website" class="d-none" tabindex="-1" autocomplete="off">
                  <div class="col-12">
                    <button class="btn btn-primary btn-round" type="submit"><i class="bi bi-envelope-paper me-1"></i> Send Inquiry</button>
                  </div>
                </div>
              </form>
              <div class="small text-secondary mt-3">By sending, you agree to be contacted about this inquiry.</div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="h-100 p-4 bg-light border rounded-3">
            <h6 class="text-uppercase text-secondary">Direct Contacts</h6>
            <p class="mb-1"><i class="bi bi-envelope me-2"></i><a href="mailto:developswebapp@gmail.com">developswebapp@gmail.com</a></p>
            <p class="mb-3"><i class="bi bi-telephone me-2"></i><a href="tel:+63XXXXXXXXXX">+63 995 332 0626</a></p>
            <h6 class="text-uppercase text-secondary mt-4">Social</h6>
            <div class="d-flex gap-3">
              <a href="https://github.com/yourhandle" target="_blank" rel="noopener" aria-label="GitHub"><i class="bi bi-github fs-4"></i></a>
              <a href="https://www.linkedin.com/in/yourhandle" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="bi bi-linkedin fs-4"></i></a>
              <a href="https://facebook.com/yourpage" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook fs-4"></i></a>

            </div>
            <hr>
            <p class="small text-secondary mb-0">Based in the Philippines. Available for remote projects worldwide.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Ads / Copy Blocks -->
<section id="ads" class="py-5">
  <div class="container">
    <h2 class="section-title fw-bold mb-4">Ready-to-Post <span>Ads</span></h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card h-100 shadow-soft">
          <div class="card-body">
            <h5 class="mb-3">Ad #1 — Direct Offer</h5>
            <pre class="small mb-3" id="ad1">🚀 Upgrade Your Business with Custom Web Applications! 🚀

Tired of doing everything manually?
It’s time to make your operations faster, smarter, and stress-free!

✅ Custom Web Applications
✅ Database-Driven Systems
✅ E-Commerce & Booking Platforms
✅ Mobile-Friendly Websites
✅ Progressive Web Apps (PWA)

📌 Special Offer: FREE consultation to find the right solution for your business!

📞 Message me now and let’s build your next project!
💬 [Messenger Link] | 📧 [Your Email]</pre>
            <button class="btn btn-outline-primary btn-sm btn-round" data-copy="#ad1"><i class="bi bi-clipboard-check me-1"></i>Copy</button>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 shadow-soft">
          <div class="card-body">
            <h5 class="mb-3">Ad #2 — Problem–Solution</h5>
            <pre class="small mb-3" id="ad2">💡 Still relying on spreadsheets or outdated tools?
That’s costing you TIME and MONEY.

I can help you with:
✔ Custom systems built for your workflow
✔ Secure, database-powered applications
✔ Mobile-optimized designs for easy access anywhere
✔ Seamless integration with your existing tools

Result?
Faster processes, better customer experience, and more revenue.

📌 Let’s talk about your project today!
💬 Send me a message or email [Your Email]</pre>
            <button class="btn btn-outline-primary btn-sm btn-round" data-copy="#ad2"><i class="bi bi-clipboard-check me-1"></i>Copy</button>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 shadow-soft">
          <div class="card-body">
            <h5 class="mb-3">Ad #3 — Social Proof</h5>
            <pre class="small mb-3" id="ad3">🎯 Trusted by businesses to deliver powerful web solutions

I develop:
✅ Tailor-made web applications
✅ Content management systems
✅ E-commerce platforms
✅ Responsive and mobile-friendly websites

If you need a system designed specifically for your needs, let’s talk!
📞 Contact me today — [Your Contact Link]</pre>
            <button class="btn btn-outline-primary btn-sm btn-round" data-copy="#ad3"><i class="bi bi-clipboard-check me-1"></i>Copy</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


  <!-- Footer -->
  <footer class="py-4 bg-white border-top">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center">
      <p class="mb-2 mb-md-0 small">© <span id="year"></span> Eric — Web Apps Developer. All rights reserved.</p>
      <div class="small">
        <a href="#services" class="me-3">Services</a>
        <a href="#portfolio" class="me-3">Projects</a>
        <a href="#contact">Contact</a>
      </div>
    </div>
  </footer>

  <!-- Sticky CTA -->
  <a href="#contact" class="btn btn-primary btn-round shadow sticky-cta">
    <i class="bi bi-chat-dots me-1"></i> Free Quote
  </a>

  <!-- Toast (form demo feedback) -->
  <div class="position-fixed bottom-0 start-50 translate-middle-x p-3" style="z-index:1080">
    <div id="toast" class="toast align-items-center text-bg-success border-0" role="status" aria-live="polite" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body"><i class="bi bi-check2-circle me-1"></i>Thanks! I’ll get back to you shortly.</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  // Year
  document.getElementById('year').textContent = new Date().getFullYear();

  const toastEl = document.getElementById('toast');
  const showToast = (msg = "Thanks! I’ll get back to you shortly.", success = true) => {
    if (!toastEl) return;
    const body = toastEl.querySelector('.toast-body');
    if (body) body.textContent = msg;
    toastEl.classList.toggle('text-bg-success', success);
    toastEl.classList.toggle('text-bg-danger', !success);
    new bootstrap.Toast(toastEl).show();
  };

  function injectCsrf(form, token) {
    let el = form.querySelector('input[name="csrf_token"]');
    if (!el) {
      el = document.createElement('input');
      el.type = 'hidden';
      el.name = 'csrf_token';
      form.appendChild(el);
    }
    el.value = token;
  }

  let CSRF_TOKEN = '';
  fetch('csrf_token.php', { credentials: 'same-origin' })
    .then(r => r.json())
    .then(d => {
      CSRF_TOKEN = d.token;
      document.querySelectorAll('form#quickBriefForm, form#contactForm').forEach(f => injectCsrf(f, CSRF_TOKEN));
    })
    .catch(() => {});

  async function handleSubmit(e) {
    e.preventDefault();
    const form = e.target;

    if (form.querySelector('[name="company"]')?.value || form.querySelector('[name="website"]')?.value) {
      showToast("Thanks!", true);
      form.reset();
      return;
    }

    if (!form.checkValidity()) {
      form.classList.add('was-validated');
      return;
    }

    injectCsrf(form, CSRF_TOKEN);

    try {
      const fd = new FormData(form);
      const res = await fetch('contact_process.php', {
        method: 'POST',
        body: fd,
        credentials: 'same-origin'
      });
      const data = await res.json();
      if (data.ok) {
        showToast(data.message || 'Sent!');
        form.reset();
        form.classList.remove('was-validated');
      } else {
        showToast(data.message || 'Failed to send.', false);
      }
    } catch (err) {
      showToast('Network error. Please try again.', false);
    }
  }

  document.getElementById('quickBriefForm')?.addEventListener('submit', handleSubmit);
  document.getElementById('contactForm')?.addEventListener('submit', handleSubmit);
  document.querySelectorAll('[data-copy]').forEach(btn=>{
    btn.addEventListener('click', async ()=>{
      const sel = btn.getAttribute('data-copy');
      const el = document.querySelector(sel);
      if (!el) return;
      try {
        await navigator.clipboard.writeText(el.textContent.trim());
        // Reuse your toast
        const t = document.querySelector('#toast .toast-body');
        if (t) t.textContent = 'Copied!';
        new bootstrap.Toast(document.getElementById('toast')).show();
      } catch(e){
        alert('Copy failed. You can select and copy manually.');
      }
    });
  });
</script>
</body>
</html>
