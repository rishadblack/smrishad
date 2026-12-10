<!DOCTYPE html>
<html lang="en-GB">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="S M Rishad is a Senior Software Engineer in Turku, Finland, specialising in AI engineering (LLM agents, MCP, evaluations), Go and Laravel backends, CI/CD automation and cloud delivery.">
    <meta name="author" content="S M Rishad">
    <meta name="theme-color" content="#070b14">
    <meta property="og:title" content="S M Rishad | Senior Software Engineer">
    <meta property="og:description" content="Senior software engineer building AI-powered products, scalable backends and automated CI/CD delivery.">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_GB">
    <meta property="og:url" content="https://smrishad.com/">
    <meta property="og:image" content="https://smrishad.com/assets/img/profile.jpg">
    <link rel="canonical" href="https://smrishad.com/">
    <link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
    <link rel="manifest" href="site.webmanifest">
    <link rel="preload" href="assets/img/profile.jpg" as="image">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= @filemtime(__DIR__ . '/assets/css/style.css') ?: '1' ?>">
    <title>S M Rishad | Senior Software Engineer</title>
    <script>
        document.documentElement.classList.add('js');
        document.documentElement.dataset.theme = localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark');
    </script>
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Person",
            "name": "S M Rishad",
            "url": "https://smrishad.com/",
            "image": "https://smrishad.com/assets/img/profile.jpg",
            "jobTitle": "Senior Software Engineer",
            "email": "mailto:me@smrishad.com",
            "telephone": "+358458771008",
            "address": {
                "@type": "PostalAddress",
                "addressLocality": "Turku",
                "addressCountry": "FI"
            },
            "knowsLanguage": [
                { "@type": "Language", "name": "Bengali", "alternateName": "bn" },
                { "@type": "Language", "name": "English", "alternateName": "en" },
                { "@type": "Language", "name": "Finnish", "alternateName": "fi" }
            ],
            "sameAs": [
                "https://www.linkedin.com/in/s-m-rishad",
                "https://github.com/rishadblack",
                "https://www.facebook.com/s.m.rishad"
            ],
            "knowsAbout": [
                "AI Engineering",
                "Large Language Models",
                "AI Agents",
                "Model Context Protocol",
                "CI/CD",
                "Go",
                "PHP",
                "Laravel",
                "JavaScript",
                "React",
                "Vue.js",
                "Flutter",
                "MySQL",
                "PostgreSQL",
                "Azure",
                "AWS",
                "System Architecture"
            ]
        }
    </script>
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>

    <header class="site-header" id="site-header">
        <nav class="nav container" aria-label="Primary navigation">
            <a class="brand" href="#home" aria-label="S M Rishad home">
                <span class="brand-mark">SR</span>
                <span class="brand-text">S M Rishad</span>
            </a>

            <button class="nav-toggle" type="button" aria-label="Open navigation" aria-controls="nav-menu" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <div class="nav-menu" id="nav-menu">
                <a class="nav-link active" href="#home">Home</a>
                <a class="nav-link" href="#about">About</a>
                <a class="nav-link" href="#experience">Experience</a>
                <a class="nav-link" href="#skills">Skills</a>
                <a class="nav-link" href="#work">Work</a>
                <a class="nav-link" href="#education">Education</a>
                <a class="nav-link" href="#contact">Contact</a>
            </div>

            <div class="nav-actions">
                <button class="theme-toggle" type="button" aria-label="Switch to light theme">
                    <svg class="icon icon-sun" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 17a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm0-15v2m0 16v2M4.22 4.22l1.42 1.42m12.72 12.72 1.42 1.42M2 12h2m16 0h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
                    </svg>
                    <svg class="icon icon-moon" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z"/>
                    </svg>
                </button>
                <a class="btn btn-small btn-primary" href="#contact">Hire Me</a>
            </div>
        </nav>
    </header>

    <main id="main">
        <section class="hero section" id="home" aria-labelledby="hero-title">
            <div class="hero-bg" aria-hidden="true"></div>
            <div class="container hero-grid">
                <div class="hero-content reveal">
                    <p class="eyebrow"><span class="pulse-dot"></span> Senior Software Engineer in Turku, Finland</p>
                    <h1 id="hero-title">Building AI-powered products with reliable, automated delivery.</h1>
                    <p class="hero-lead">I’m S M Rishad, a full-stack software engineer with <span data-experience-years>12.1+</span> years of experience. I build AI assistants and agent workflows, Go and Laravel backends, and CI/CD pipelines that ship them safely to the cloud.</p>
                    <div class="hero-actions">
                        <a class="btn btn-primary" href="#contact">
                            Let’s Work Together
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                        </a>
                        <button class="btn btn-secondary" type="button" data-download-cv>
                            Download CV
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
                        </button>
                    </div>
                    <dl class="hero-stats" aria-label="Professional statistics">
                        <div>
                            <dt><span data-experience-years>12.1+</span></dt>
                            <dd>Years Experience</dd>
                        </div>
                        <div>
                            <dt>7</dt>
                            <dd>Engineering Roles</dd>
                        </div>
                        <div>
                            <dt>20+</dt>
                            <dd>Tools & Platforms</dd>
                        </div>
                    </dl>
                </div>

                <div class="hero-visual reveal reveal-delay-1">
                    <div class="profile-card">
                        <div class="profile-ring" aria-hidden="true"></div>
                        <img src="assets/img/profile.jpg" alt="Portrait of S M Rishad" width="760" height="744" fetchpriority="high">
                        <div class="profile-badge profile-badge-top">
                            <span class="badge-icon">AI</span>
                            <span>AI Engineering</span>
                        </div>
                        <div class="profile-badge profile-badge-bottom">
                            <span class="status-dot"></span>
                            <span>LLM Agents • Go • Laravel • CI/CD</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container stack-strip reveal reveal-delay-2" aria-label="Core technology stack">
                <div class="stack-track">
                    <span>AI Agents</span>
                    <span>LLMs</span>
                    <span>MCP</span>
                    <span>Go</span>
                    <span>Laravel</span>
                    <span>PHP</span>
                    <span>CI/CD</span>
                    <span>Azure DevOps</span>
                    <span>AWS Bedrock</span>
                    <span>Docker</span>
                    <span>PostgreSQL</span>
                    <span>Next.js</span>
                    <span aria-hidden="true">AI Agents</span>
                    <span aria-hidden="true">LLMs</span>
                    <span aria-hidden="true">MCP</span>
                    <span aria-hidden="true">Go</span>
                    <span aria-hidden="true">Laravel</span>
                    <span aria-hidden="true">PHP</span>
                    <span aria-hidden="true">CI/CD</span>
                    <span aria-hidden="true">Azure DevOps</span>
                    <span aria-hidden="true">AWS Bedrock</span>
                    <span aria-hidden="true">Docker</span>
                    <span aria-hidden="true">PostgreSQL</span>
                    <span aria-hidden="true">Next.js</span>
                </div>
            </div>
        </section>

        <section class="section about" id="about" aria-labelledby="about-title">
            <div class="container">
                <div class="section-heading reveal">
                    <p class="section-kicker">About Me</p>
                    <h2 id="about-title">AI engineering on solid backends, shipped by automated pipelines.</h2>
                    <p>I combine AI engineering, backend architecture and CI/CD automation to turn business requirements into dependable software that is tested, observable and easy to release.</p>
                </div>

                <div class="about-grid">
                    <article class="about-story reveal">
                        <h3>Professional Profile</h3>
                        <p>I am a senior software engineer focused on AI engineering and delivery automation. I design LLM-powered assistants and multi-agent workflows with tool calling, MCP servers, audited decisions and evaluation suites that run in CI. Underneath, I build Go and Laravel backends, payment and open-banking integrations, ERP and HRMS platforms, and the CI/CD pipelines that deploy them to Azure, AWS and Laravel Forge.</p>
                        <p>I enjoy working closely with cross-functional teams, translating business goals into clear technical plans, and maintaining a high standard of quality from database design through delivery.</p>
                        <div class="quote-card">
                            <svg class="quote-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 11H6a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v7a3 3 0 0 1-3 3m11-6h-4a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v7a3 3 0 0 1-3 3"/></svg>
                            <p>Committed to scalable architecture, thoughtful collaboration, and continuously learning new technologies.</p>
                        </div>
                    </article>

                    <div class="feature-grid reveal reveal-delay-1">
                        <article class="feature-card">
                            <div class="feature-icon">
                                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v3m0 12v3M3 12h3m12 0h3M7 7h10v10H7zM10 10h4v4h-4z"/></svg>
                            </div>
                            <h3>AI Engineering</h3>
                            <p>LLM assistants and multi-agent workflows with tool calling, MCP servers, guardrails, decision logs and multilingual evaluation sets in CI.</p>
                        </article>
                        <article class="feature-card">
                            <div class="feature-icon">
                                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h10M4 18h6m10-3-3 3 3 3"/></svg>
                            </div>
                            <h3>CI/CD & DevOps</h3>
                            <p>Azure DevOps pipelines, zero-downtime Laravel Forge releases, Docker, monorepo builds (moon, pnpm), code-signed app releases and SLO alerting.</p>
                        </article>
                        <article class="feature-card">
                            <div class="feature-icon">
                                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 4 7v6c0 4.5 3.4 7.4 8 8 4.6-.6 8-3.5 8-8V7l-8-4Zm0 6v4m0 4h.01"/></svg>
                            </div>
                            <h3>Backend Architecture</h3>
                            <p>Go and gRPC microservices, multi-tenant Laravel SaaS, payments, open banking, ERP/HRMS domains and REST APIs.</p>
                        </article>
                        <article class="feature-card">
                            <div class="feature-icon">
                                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M16 11a4 4 0 1 0-8 0m12 8a8 8 0 0 0-16 0m14-8h2M4 11H2m10-8v2m6.36 2.64 1.42-1.42M4.22 5.22l1.42 1.42"/></svg>
                            </div>
                            <h3>Technical Leadership</h3>
                            <p>Architecture decisions, code review, mentoring and turning business goals into clear technical plans.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="section experience" id="experience" aria-labelledby="experience-title">
            <div class="container">
                <div class="section-heading reveal">
                    <p class="section-kicker">Experience</p>
                    <h2 id="experience-title"><span data-experience-years>12.1+</span> years across engineering, architecture, and leadership.</h2>
                    <p>A career built on consistent delivery: from PHP internships to senior engineering and technical lead responsibilities.</p>
                </div>

                <div class="timeline">
                    <article class="timeline-item reveal">
                        <div class="timeline-marker" aria-hidden="true"></div>
                        <div class="timeline-card current-role">
                            <div class="timeline-header">
                                <div>
                                    <p class="timeline-date">Sep 2026 — Present</p>
                                    <h3>Senior Software Engineer</h3>
                                    <p class="company">Entreform Oy • Turku, Finland (Onsite)</p>
                                </div>
                                <span class="role-badge">Current</span>
                            </div>
                            <ul>
                                <li>Building AI assistant features for a Go and gRPC commerce platform in Finland and Estonia: delegated agent permissions, an audited decision log of replies and tool calls, and LLM access through AWS Bedrock.</li>
                                <li>Created multilingual AI evaluation sets (Finnish, Swedish, English, Estonian) that run automatically in the CI pipeline to catch regressions before release.</li>
                                <li>Built the Revolut Business banking connector: OAuth consent, account and transaction feeds, signed webhooks with replay protection and vault-stored tokens, used to reconcile Stripe payouts in accounting.</li>
                                <li>Delivered accounting (e-invoicing, commission invoices), fulfilment and dispatch, payment fraud controls and an operator audit trail.</li>
                                <li>Added SLO and burn-rate alerting and worked in a monorepo CI setup (moon, pnpm) across Go, TypeScript and Next.js services.</li>
                            </ul>
                            <div class="tag-row">
                                <span>AI Agents</span><span>LLM Evals</span><span>AWS Bedrock</span><span>Go</span><span>gRPC</span><span>Revolut API</span><span>CI/CD</span>
                            </div>
                        </div>
                    </article>

                    <article class="timeline-item reveal">
                        <div class="timeline-marker" aria-hidden="true"></div>
                        <div class="timeline-card">
                            <div class="timeline-header">
                                <div>
                                    <p class="timeline-date">Apr 2023 — Aug 2026</p>
                                    <h3>Senior Software Engineer</h3>
                                    <p class="company">Pounce Oy • Tampere, Finland (Remote)</p>
                                </div>
                            </div>
                            <ul>
                                <li>Built the back office, merchant portal (POS ordering, QR catalogue, KYC, sales reports) and services for a Finnish food-delivery marketplace with Laravel 12 and Livewire.</li>
                                <li>Built a Stripe Connect payment gateway microservice: partner and driver onboarding, KYC document upload and scheduled split settlements, behind Azure API Management.</li>
                                <li>Delivered an aggregation API with Twilio SMS one-time passwords, support chat, partner reviews and strong bank identification.</li>
                                <li>Owned CI/CD: Azure DevOps pipelines deploying to Azure App Service, with environment configuration and release automation.</li>
                                <li>Implemented WordPress plugins integrated with the Finnish Business Register API and contributed to Clever water treatment plant maintenance software.</li>
                            </ul>
                            <div class="tag-row">
                                <span>Laravel</span><span>Stripe Connect</span><span>Azure DevOps</span><span>CI/CD</span><span>Azure APIM</span><span>Twilio</span>
                            </div>
                        </div>
                    </article>

                    <article class="timeline-item reveal">
                        <div class="timeline-marker" aria-hidden="true"></div>
                        <div class="timeline-card">
                            <div class="timeline-header">
                                <div>
                                    <p class="timeline-date">Nov 2021 — Apr 2023</p>
                                    <h3>Senior Software Engineer</h3>
                                    <p class="company">Leotech • Dhaka, Bangladesh</p>
                                </div>
                            </div>
                            <ul>
                                <li>Designed and maintained databases and architecture for ERP and business systems.</li>
                                <li>Streamlined project planning, tracking, and collaboration workflows for multiple teams.</li>
                                <li>Worked with stakeholders to translate user needs into scalable, reliable product features.</li>
                            </ul>
                            <div class="tag-row">
                                <span>ERP Systems</span><span>Database Design</span><span>Project Planning</span><span>Architecture</span>
                            </div>
                        </div>
                    </article>

                    <article class="timeline-item reveal">
                        <div class="timeline-marker" aria-hidden="true"></div>
                        <div class="timeline-card">
                            <div class="timeline-header">
                                <div>
                                    <p class="timeline-date">Sep 2020 — Oct 2021</p>
                                    <h3>Senior Software Engineer</h3>
                                    <p class="company">Sylloo Innovation Ltd • Dhaka, Bangladesh</p>
                                </div>
                            </div>
                            <ul>
                                <li>Provided technical leadership across end-to-end software development projects.</li>
                                <li>Delivered a Courier Management System, Live Trading platform, and multi-tenant e-commerce application.</li>
                                <li>Led requirement analysis and ensured solutions met business, quality, and compliance expectations.</li>
                            </ul>
                            <div class="tag-row">
                                <span>Technical Lead</span><span>Requirement Analysis</span><span>SaaS</span><span>E-commerce</span>
                            </div>
                        </div>
                    </article>

                    <article class="timeline-item reveal">
                        <div class="timeline-marker" aria-hidden="true"></div>
                        <div class="timeline-card">
                            <div class="timeline-header">
                                <div>
                                    <p class="timeline-date">May 2017 — Apr 2020</p>
                                    <h3>Software Engineer</h3>
                                    <p class="company">Software Galaxy Ltd</p>
                                </div>
                            </div>
                            <ul>
                                <li>Designed, developed, and maintained Point of Sale, Accounting Management, and Project Management systems.</li>
                                <li>Built applications with PHP, Laravel, JavaScript, jQuery, and MySQL.</li>
                                <li>Owned debugging, quality assurance, and cross-functional requirement gathering.</li>
                            </ul>
                            <div class="tag-row">
                                <span>PHP</span><span>Laravel</span><span>MySQL</span><span>jQuery</span><span>QA</span>
                            </div>
                        </div>
                    </article>

                    <article class="timeline-item reveal">
                        <div class="timeline-marker" aria-hidden="true"></div>
                        <div class="timeline-card">
                            <div class="timeline-header">
                                <div>
                                    <p class="timeline-date">Feb 2015 — Apr 2017</p>
                                    <h3>Junior Software Engineer</h3>
                                    <p class="company">Samaj Unnayan Palli Sangstha (SDRS) • Dhaka, Bangladesh</p>
                                </div>
                            </div>
                            <ul>
                                <li>Designed and maintained websites and web applications using PHP, MySQL, WordPress, Joomla, CodeIgniter, and Laravel.</li>
                                <li>Improved interfaces, optimised performance, and followed current web development practices.</li>
                            </ul>
                            <div class="tag-row">
                                <span>PHP OOP</span><span>WordPress</span><span>Joomla</span><span>MySQL</span>
                            </div>
                        </div>
                    </article>

                    <article class="timeline-item reveal">
                        <div class="timeline-marker" aria-hidden="true"></div>
                        <div class="timeline-card">
                            <div class="timeline-header">
                                <div>
                                    <p class="timeline-date">Jun 2014 — Jan 2015</p>
                                    <h3>Software Development Intern</h3>
                                    <p class="company">Samaj Unnayan Palli Sangstha (SDRS) • Dhaka, Bangladesh</p>
                                </div>
                            </div>
                            <ul>
                                <li>Built foundational expertise in core PHP, MySQL, MVC frameworks, and website development.</li>
                                <li>Maintained WordPress and Joomla applications while expanding CMS knowledge.</li>
                            </ul>
                            <div class="tag-row">
                                <span>Core PHP</span><span>MVC</span><span>CMS</span><span>MySQL</span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="section skills" id="skills" aria-labelledby="skills-title">
            <div class="container">
                <div class="section-heading reveal">
                    <p class="section-kicker">Skills</p>
                    <h2 id="skills-title">A practical toolkit for modern product delivery.</h2>
                    <p>Technologies and capabilities I use to design, build, deploy, and maintain software systems.</p>
                </div>

                <div class="skill-layout reveal">
                    <div class="skill-nav" role="tablist" aria-label="Skill categories">
                        <button class="skill-tab active" type="button" data-filter="all" role="tab" aria-selected="true">All</button>
                        <button class="skill-tab" type="button" data-filter="ai" role="tab" aria-selected="false">AI Engineering</button>
                        <button class="skill-tab" type="button" data-filter="cicd" role="tab" aria-selected="false">CI/CD & Cloud</button>
                        <button class="skill-tab" type="button" data-filter="backend" role="tab" aria-selected="false">Backend</button>
                        <button class="skill-tab" type="button" data-filter="frontend" role="tab" aria-selected="false">Frontend</button>
                        <button class="skill-tab" type="button" data-filter="mobile" role="tab" aria-selected="false">Mobile</button>
                        <button class="skill-tab" type="button" data-filter="database" role="tab" aria-selected="false">Data</button>
                        <button class="skill-tab" type="button" data-filter="leadership" role="tab" aria-selected="false">Leadership</button>
                    </div>

                    <div class="skill-cloud" aria-live="polite">
                        <span class="skill-chip" data-category="ai">LLM application development</span>
                        <span class="skill-chip" data-category="ai">AI agents & tool calling</span>
                        <span class="skill-chip" data-category="ai">Multi-agent orchestration</span>
                        <span class="skill-chip" data-category="ai">Model Context Protocol (MCP)</span>
                        <span class="skill-chip" data-category="ai">LLM evaluation (evals) in CI</span>
                        <span class="skill-chip" data-category="ai">Prompt engineering</span>
                        <span class="skill-chip" data-category="ai">Guardrails & audit logging</span>
                        <span class="skill-chip" data-category="ai">OpenAI API</span>
                        <span class="skill-chip" data-category="ai">Anthropic Claude API</span>
                        <span class="skill-chip" data-category="ai">Google Gemini API</span>
                        <span class="skill-chip" data-category="ai">AWS Bedrock</span>
                        <span class="skill-chip" data-category="ai">Laravel AI SDK</span>
                        <span class="skill-chip" data-category="cicd">CI/CD pipelines</span>
                        <span class="skill-chip" data-category="cicd">Azure DevOps Pipelines</span>
                        <span class="skill-chip" data-category="cicd">Laravel Forge (zero-downtime)</span>
                        <span class="skill-chip" data-category="cicd">Docker</span>
                        <span class="skill-chip" data-category="cicd">Monorepo builds (moon, pnpm)</span>
                        <span class="skill-chip" data-category="cicd">Code-signed releases</span>
                        <span class="skill-chip" data-category="cicd">Azure App Service</span>
                        <span class="skill-chip" data-category="cicd">Azure API Management</span>
                        <span class="skill-chip" data-category="cicd">AWS</span>
                        <span class="skill-chip" data-category="cicd">DigitalOcean</span>
                        <span class="skill-chip" data-category="cicd">SLO & burn-rate alerting</span>
                        <span class="skill-chip" data-category="cicd">Git</span>
                        <span class="skill-chip" data-category="cicd">Linux server management</span>
                        <span class="skill-chip" data-category="backend">Go (Golang)</span>
                        <span class="skill-chip" data-category="backend">Python</span>
                        <span class="skill-chip" data-category="backend">gRPC</span>
                        <span class="skill-chip" data-category="backend">PHP (OOP)</span>
                        <span class="skill-chip" data-category="backend">Laravel</span>
                        <span class="skill-chip" data-category="backend">Livewire</span>
                        <span class="skill-chip" data-category="backend">REST API development</span>
                        <span class="skill-chip" data-category="backend">Stripe Connect</span>
                        <span class="skill-chip" data-category="backend">Open banking (PSD2)</span>
                        <span class="skill-chip" data-category="backend">WordPress</span>
                        <span class="skill-chip" data-category="backend">CodeIgniter</span>
                        <span class="skill-chip" data-category="frontend">JavaScript</span>
                        <span class="skill-chip" data-category="frontend">TypeScript</span>
                        <span class="skill-chip" data-category="frontend">React</span>
                        <span class="skill-chip" data-category="frontend">Next.js</span>
                        <span class="skill-chip" data-category="frontend">Vue.js</span>
                        <span class="skill-chip" data-category="frontend">Alpine.js</span>
                        <span class="skill-chip" data-category="frontend">HTML5</span>
                        <span class="skill-chip" data-category="frontend">CSS3</span>
                        <span class="skill-chip" data-category="frontend">Tailwind CSS</span>
                        <span class="skill-chip" data-category="frontend">Bootstrap</span>
                        <span class="skill-chip" data-category="mobile">Native Android</span>
                        <span class="skill-chip" data-category="mobile">Kotlin</span>
                        <span class="skill-chip" data-category="mobile">NativePHP (desktop & mobile)</span>
                        <span class="skill-chip" data-category="mobile">Flutter</span>
                        <span class="skill-chip" data-category="mobile">Dart</span>
                        <span class="skill-chip" data-category="database">PostgreSQL</span>
                        <span class="skill-chip" data-category="database">MySQL</span>
                        <span class="skill-chip" data-category="database">SQLite</span>
                        <span class="skill-chip" data-category="database">Redis</span>
                        <span class="skill-chip" data-category="database">Oracle Database</span>
                        <span class="skill-chip" data-category="leadership">System architecture</span>
                        <span class="skill-chip" data-category="leadership">Database design</span>
                        <span class="skill-chip" data-category="leadership">Technical leadership</span>
                        <span class="skill-chip" data-category="leadership">Code review</span>
                        <span class="skill-chip" data-category="leadership">Requirement analysis</span>
                        <span class="skill-chip" data-category="leadership">Project planning</span>
                        <span class="skill-chip" data-category="leadership">Communication</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="section work" id="work" aria-labelledby="work-title">
            <div class="container">
                <div class="section-heading reveal">
                    <p class="section-kicker">Selected Work</p>
                    <h2 id="work-title">AI, banking and platform systems in production.</h2>
                    <p>Representative projects across AI engineering, open banking, payments, HR and delivery automation.</p>
                </div>

                <div class="work-grid">
                    <article class="work-card reveal">
                        <div class="work-icon">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h7v7H4zm9 0h7v7h-7zM4 13h7v7H4zm9 0h7v7h-7z"/></svg>
                        </div>
                        <p class="work-type">Own SaaS Product • 2024 — Present</p>
                        <h3>Sylloo ERP</h3>
                        <p>Multi-tenant SaaS ERP I founded and lead: 26 modules (accounting, inventory, POS, CRM, HRMS, booking) on Laravel 13 and Livewire 4, with a multi-agent AI assistant, PSD2 open banking (Yapily), Peppol e-invoicing and zero-downtime Forge deployments.</p>
                        <div class="tag-row"><span>Laravel</span><span>AI Agents</span><span>Multi-tenant</span><span>CI/CD</span></div>
                    </article>

                    <article class="work-card reveal">
                        <div class="work-icon">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v3m0 12v3M3 12h3m12 0h3M7 7h10v10H7zM10 10h4v4h-4z"/></svg>
                        </div>
                        <p class="work-type">AI Engineering</p>
                        <h3>AI Assistant with Agent Guardrails</h3>
                        <p>Assistant features for a commerce platform with delegated agent permissions, a decision log of replies and tool calls, and multilingual evals in CI.</p>
                        <div class="tag-row"><span>AWS Bedrock</span><span>Go</span><span>LLM Evals</span></div>
                    </article>

                    <article class="work-card reveal reveal-delay-1">
                        <div class="work-icon">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 9h8M8 13h5M4 5h16v12H8l-4 4z"/></svg>
                        </div>
                        <p class="work-type">AI Engineering</p>
                        <h3>Multi-agent ERP Assistant</h3>
                        <p>For Sylloo ERP: router, documentation, reporting and templating agents with a chat API and MCP servers, switchable between OpenAI, Anthropic, Gemini and Bedrock.</p>
                        <div class="tag-row"><span>MCP</span><span>Multi-agent</span><span>Laravel AI</span></div>
                    </article>

                    <article class="work-card reveal reveal-delay-2">
                        <div class="work-icon">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 10h16M6 10V7l6-3 6 3v3M6 10v8m4-8v8m4-8v8m4-8v8M4 20h16"/></svg>
                        </div>
                        <p class="work-type">Open Banking</p>
                        <h3>Revolut Business Connector</h3>
                        <p>OAuth bank consent, account and transaction feeds, signed webhooks and vault-stored tokens, used to reconcile Stripe payouts.</p>
                        <div class="tag-row"><span>Revolut API</span><span>Go</span><span>Webhooks</span></div>
                    </article>

                    <article class="work-card reveal">
                        <div class="work-icon">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M16 11a4 4 0 1 0-8 0m12 8a8 8 0 0 0-16 0"/></svg>
                        </div>
                        <p class="work-type">HR Tech</p>
                        <h3>HRMS & Payroll</h3>
                        <p>Sylloo ERP module: attendance kiosks, rotas, leave, payroll and payslips with statutory rules for Finland, the EU, the UK and Bangladesh, plus GDPR tools.</p>
                        <div class="tag-row"><span>HRMS</span><span>Payroll</span><span>GDPR</span></div>
                    </article>

                    <article class="work-card reveal reveal-delay-1">
                        <div class="work-icon">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h10M4 18h6m10-3-3 3 3 3"/></svg>
                        </div>
                        <p class="work-type">CI/CD</p>
                        <h3>Automated Release Pipelines</h3>
                        <p>Azure DevOps pipelines to Azure App Service, zero-downtime Forge deploys, and code-signed desktop and Android releases.</p>
                        <div class="tag-row"><span>Azure DevOps</span><span>Laravel Forge</span><span>Docker</span></div>
                    </article>

                    <article class="work-card reveal reveal-delay-2">
                        <div class="work-icon">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11h18l-1.5 9h-15L3 11Zm4-7h10l2 7H5l2-7Zm2 11h6"/></svg>
                        </div>
                        <p class="work-type">Payments</p>
                        <h3>Stripe Connect Gateway</h3>
                        <p>Payment microservice for a delivery marketplace: partner and driver onboarding, KYC uploads and scheduled split settlements.</p>
                        <div class="tag-row"><span>Stripe Connect</span><span>Laravel</span><span>Azure APIM</span></div>
                    </article>

                    <article class="work-card reveal">
                        <div class="work-icon">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v4H4zM4 13h7v6H4zm11 0h5v6h-5z"/></svg>
                        </div>
                        <p class="work-type">API Integration</p>
                        <h3>Finnish Business Register</h3>
                        <p>WordPress plugins that automate company registration workflows through the Finnish Business Register API.</p>
                        <div class="tag-row"><span>WordPress</span><span>REST API</span><span>Automation</span></div>
                    </article>

                    <article class="work-card reveal reveal-delay-1">
                        <div class="work-icon">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h16v12H4zM8 20h8M12 16v4"/></svg>
                        </div>
                        <p class="work-type">Retail</p>
                        <h3>Offline-first POS</h3>
                        <p>Windows (NativePHP/Electron, SQLite) and Android tills that work offline and sync with the ERP in real time over Reverb.</p>
                        <div class="tag-row"><span>NativePHP</span><span>SQLite</span><span>Reverb</span></div>
                    </article>

                    <article class="work-card reveal reveal-delay-2">
                        <div class="work-icon">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7h18v10H3zM7 11h4m4 0h2"/></svg>
                        </div>
                        <p class="work-type">SaaS Commerce</p>
                        <h3>Multi-tenant E-commerce</h3>
                        <p>A subdomain-based commerce application supporting multiple storefronts from a shared platform.</p>
                        <div class="tag-row"><span>Laravel</span><span>SaaS</span><span>Multi-tenant</span></div>
                    </article>
                </div>
            </div>
        </section>

        <section class="section education" id="education" aria-labelledby="education-title">
            <div class="container">
                <div class="section-heading reveal">
                    <p class="section-kicker">Education & Training</p>
                    <h2 id="education-title">Strong foundations in computer science and engineering.</h2>
                </div>

                <div class="education-grid">
                    <article class="education-card reveal">
                        <span class="education-year">2017</span>
                        <h3>Bachelor of Science (BSc)</h3>
                        <p class="education-major">Computer Science & Engineering</p>
                        <p>The University of Comilla, Bangladesh</p>
                        <!-- <span class="education-result">CGPA 3.55 / 4.00</span> -->
                    </article>
                    <article class="education-card reveal reveal-delay-1">
                        <span class="education-year">2013</span>
                        <h3>Diploma in Engineering</h3>
                        <p class="education-major">Computer Engineering</p>
                        <p>Northern Institute of Science & Technology, Bangladesh</p>
                        <!-- <span class="education-result">CGPA 3.41 / 4.00</span> -->
                    </article>
                    <article class="education-card reveal reveal-delay-2">
                        <span class="education-year">2009</span>
                        <h3>Secondary School Certificate</h3>
                        <p class="education-major">Science</p>
                        <p>Gaibandha Islamia High School, Bangladesh</p>
                        <!-- <span class="education-result">GPA 3.81 / 5.00</span> -->
                    </article>
                </div>

                <div class="training-panel reveal">
                    <div>
                        <p class="section-kicker">Professional Training</p>
                        <h3>Continuous learning through focused certifications.</h3>
                    </div>
                    <div class="training-list">
                        <article>
                            <span>2017</span>
                            <div>
                                <h4>CISCO CCNA</h4>
                                <p>Daffodil International Professional Training Institute • 4 months</p>
                            </div>
                        </article>
                        <article>
                            <span>2014</span>
                            <div>
                                <h4>PHP MySQL Professional Course</h4>
                                <p>Udemy • 20 hours</p>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="section community" aria-labelledby="community-title">
            <div class="container community-grid reveal">
                <div>
                    <p class="section-kicker">Beyond Work</p>
                    <h2 id="community-title">Technology for culture and community.</h2>
                    <p>I volunteer as a System Developer and Working Council member with Bangladesh Theater Archives, helping preserve and present Bangladeshi theatre and cultural heritage through a digital archive platform.</p>
                </div>
                <div class="language-card">
                    <h3>Languages</h3>
                    <div class="language-row" data-native>
                        <span>Bangla</span>
                        <div class="language-bars" role="img" aria-label="Bangla: native"><span></span><span></span><span></span><span></span><span></span><span></span></div>
                        <small class="language-level">Native</small>
                    </div>
                    <div class="language-row" data-cefr="C1" data-cefr-speaking="B1" data-cefr-writing="B2">
                        <span>English</span>
                        <div class="language-bars" role="img" aria-label="English: understanding C1, speaking B1, writing B2"><span></span><span></span><span></span><span></span><span class="off"></span><span class="off"></span></div>
                        <small class="language-level">C1 · B1 · B2</small>
                    </div>
                    <div class="language-row" data-cefr="A1">
                        <span>Finnish</span>
                        <div class="language-bars" role="img" aria-label="Finnish: A1, currently studying"><span></span><span class="off"></span><span class="off"></span><span class="off"></span><span class="off"></span><span class="off"></span></div>
                        <small class="language-level">A1 · Studying</small>
                    </div>
                    <p class="language-note">CEFR levels. English: understanding C1, speaking B1, writing B2.</p>
                </div>
            </div>
        </section>

        <section class="section contact" id="contact" aria-labelledby="contact-title">
            <div class="container">
                <div class="contact-panel reveal">
                    <div class="contact-info">
                        <p class="section-kicker">Contact</p>
                        <h2 id="contact-title">Have a project or opportunity in mind?</h2>
                        <p>Send a message and I’ll get back to you. You can also reach me directly through email, phone, or social channels.</p>

                        <div class="contact-methods">
                            <a class="contact-method" href="mailto:me@smrishad.com">
                                <span class="contact-icon">
                                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16v12H4zM4 7l8 6 8-6"/></svg>
                                </span>
                                <span>
                                    <small>Email</small>
                                    me@smrishad.com
                                </span>
                            </a>
                            <a class="contact-method" href="tel:+358458771008">
                                <span class="contact-icon">
                                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>
                                </span>
                                <span>
                                    <small>Phone</small>
                                    +358 45 877 1008
                                </span>
                            </a>
                            <div class="contact-method">
                                <span class="contact-icon">
                                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Zm-8 3a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/></svg>
                                </span>
                                <span>
                                    <small>Location</small>
                                    Turku, Finland
                                </span>
                            </div>
                            <div class="contact-method" data-cv-detail>
                                <span class="contact-icon">
                                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16v12H4zM9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2m-6 6h6"/></svg>
                                </span>
                                <span>
                                    <small>Right to work in Finland</small>
                                    Yes (residence permit)
                                </span>
                            </div>
                        </div>

                        <div class="social-links" aria-label="Social profiles">
                            <a href="https://www.linkedin.com/in/s-m-rishad" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn profile">
                                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6ZM6 9H2v12h4zM4 6a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z"/></svg>
                            </a>
                            <a href="https://github.com/rishadblack" target="_blank" rel="noopener noreferrer" aria-label="GitHub profile">
                                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5-2.64-.5-5.36-.5-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.4 5.4 0 0 0 4 9c0 3.5 3 5.5 6 5.5A4.8 4.8 0 0 0 9 18v4"/></svg>
                            </a>
                            <a href="https://www.facebook.com/s.m.rishad" target="_blank" rel="noopener noreferrer" aria-label="Facebook profile">
                                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                            </a>
                        </div>
                    </div>

                    <form class="contact-form" id="contact-form" novalidate>
                        <div class="form-header">
                            <h3>Send a message</h3>
                            <p>This opens your email app with the message ready to send.</p>
                        </div>
                        <div class="form-group">
                            <label for="name">Your name</label>
                            <input type="text" id="name" name="name" autocomplete="name" required placeholder="Enter your name">
                        </div>
                        <div class="form-group">
                            <label for="email">Email address</label>
                            <input type="email" id="email" name="email" autocomplete="email" required placeholder="name@example.com">
                        </div>
                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <input type="text" id="subject" name="subject" required placeholder="Project inquiry">
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" rows="5" required placeholder="Tell me about your project or opportunity"></textarea>
                        </div>
                        <button class="btn btn-primary btn-full" type="submit">
                            Send Message
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4 20-7Zm0 0L11 13"/></svg>
                        </button>
                        <p class="form-status" id="form-status" role="status" aria-live="polite"></p>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <a class="brand" href="#home" aria-label="S M Rishad home">
                    <span class="brand-mark">SR</span>
                    <span class="brand-text">S M Rishad</span>
                </a>
                <p>Senior Software Engineer building AI-powered products and automated delivery pipelines.</p>
            </div>
            <div class="footer-links" aria-label="Footer navigation">
                <a href="#about">About</a>
                <a href="#experience">Experience</a>
                <a href="#work">Work</a>
                <a href="#contact">Contact</a>
            </div>
            <p class="copyright">© <span id="current-year">2026</span> S M Rishad. All rights reserved.</p>
            <p class="privacy-note" id="privacy">Privacy: this site uses no cookies, analytics or third-party services. The contact form opens your own email app and nothing is stored here; your light/dark theme choice is saved only in your browser. Questions about your data: <a href="mailto:me@smrishad.com">me@smrishad.com</a>.</p>
        </div>
    </footer>

    <button class="back-to-top" type="button" aria-label="Back to top">
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5m-6 6 6-6 6 6"/></svg>
    </button>

    <script src="assets/js/main.js?v=<?= @filemtime(__DIR__ . '/assets/js/main.js') ?: '1' ?>" defer></script>
    <script src="assets/js/cv.js?v=<?= @filemtime(__DIR__ . '/assets/js/cv.js') ?: '1' ?>" defer></script>
</body>
</html>
