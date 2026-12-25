<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Home

*/

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New World</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&display=swap">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}">
    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('css/new-world.css') }}?v=nw2">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mw-icons-mind/line/style.css">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
</head>
<body class="NewWorld">

    <header class="nw-header" id="nw-top">
        <div class="container">
            <div class="nw-bar">
                <a class="nw-brand" href="/">
                    <img src="{{ template_asset('img/logo-dark.png') }}" alt="New World">
                </a>
                <button class="nw-toggle" type="button" aria-label="Menu" aria-expanded="false" aria-controls="nw-nav">
                    <span></span><span></span><span></span>
                </button>
                <ul class="nw-nav" id="nw-nav">
                    <li><a href="/">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#work">Our Work</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
                <a class="nw-btn nw-cta-link" href="#contact">Get Started</a>
            </div>
        </div>
    </header>

    <main>
        <div class="edit main-content" rel="content" field="content">

            <section class="nw-hero" id="home" style="background-image:url('{{ template_asset('img/slide-1.jpg') }}')">
                <div class="container">
                    <div class="nw-hero-copy">
                        <h1>This is the default<br>template of Microweber</h1>
                        <p class="lead">Drag and drop open-source website builder<br>and CMS of new generation.</p>
                        <a class="nw-btn light" href="#features">Call to action</a>
                    </div>
                </div>
            </section>

            <section class="nw-section" id="features">
                <div class="container">
                    <div class="nw-section-head">
                        <h2>Build a website, it's easy and free</h2>
                        <p>Professional developers can freely access the code, exchanging their knowledge and contributions with the rest of the open-source community</p>
                    </div>
                    <div class="row g-4">
                        <div class="col-sm-6 col-lg-4">
                            <div class="nw-card">
                                <div class="nw-stamp"><i class="mw-micon-Monitor-2"></i></div>
                                <h4>Beautiful Website</h4>
                                <p>It is a long established fact that a reader will be distracted by the readable content of a page.</p>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-4">
                            <div class="nw-card">
                                <div class="nw-stamp"><i class="mw-micon-Earphones"></i></div>
                                <h4>Modern Design</h4>
                                <p>It is a long established fact that a reader will be distracted by the readable content of a page.</p>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-4">
                            <div class="nw-card">
                                <div class="nw-stamp"><i class="mw-micon-Duplicate-Window"></i></div>
                                <h4>Easy Interface</h4>
                                <p>It is a long established fact that a reader will be distracted by the readable content of a page.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="nw-section nw-info" id="about">
                <div class="container">
                    <div class="row align-items-center g-5">
                        <div class="col-lg-6">
                            <div class="nw-info-img" style="background-image:url('{{ template_asset('img/info-1.png') }}')"></div>
                        </div>
                        <div class="col-lg-6">
                            <div class="nw-info-copy">
                                <span class="kicker">About the builder</span>
                                <h2>Do design and code</h2>
                                <p>The Website builder is an open-source content management system and website builder. It is based on the PHP programming language and the Laravel web application framework, using drag and drop and allowing users to quickly create content.</p>
                                <a class="nw-btn" href="#contact">More about this</a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="nw-cta" id="work" style="background-image:url('{{ template_asset('img/parallax.jpg') }}')">
                <div class="container">
                    <h2>Ready to build your new world?</h2>
                    <p>Launch a professional website in minutes, no code required.</p>
                    <a class="nw-btn light" href="#contact">Register Today</a>
                </div>
            </section>

            <section class="nw-section">
                <div class="container">
                    <div class="nw-quote">
                        <span class="kicker">Testimonials</span>
                        <blockquote>&ldquo;Microweber made it effortless to launch our site. The drag-and-drop builder is genuinely a joy to use every single day.&rdquo;</blockquote>
                        <p class="nw-quote-author">Logan Wilson &middot; CEO / Founder</p>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <footer class="nw-footer" id="contact">
        <div class="container">
            <div class="edit nodrop" field="newworld_footer" rel="global">
                <div class="row g-4">
                    <div class="col-lg-3 col-md-6 nw-foot-logo">
                        <img src="{{ template_asset('img/logo-footer.png') }}" alt="New World">
                        <p>Microweber is a free open-source drag and drop website builder and CMS, built on the Laravel PHP framework.</p>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h6>Navigation</h6>
                        <ul class="list-unstyled">
                            <li><a href="/">Home</a></li>
                            <li><a href="#about">About</a></li>
                            <li><a href="#features">Features</a></li>
                            <li><a href="#contact">Contact</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h6>Subscribe for Newsletter</h6>
                        <module type="contact_form" template="subscribe-1" id="footer_newsletter"/>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h6>Social Networks</h6>
                        <div class="nw-socials">
                            <a href="https://facebook.com/" aria-label="Facebook"><i class="mdi mdi-facebook"></i></a>
                            <a href="https://twitter.com/" aria-label="Twitter"><i class="mdi mdi-twitter"></i></a>
                            <a href="https://youtube.com/" aria-label="YouTube"><i class="mdi mdi-youtube"></i></a>
                            <a href="https://linkedin.com/" aria-label="LinkedIn"><i class="mdi mdi-linkedin"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="nw-copy edit" field="newworld_footer_copyright" rel="global">
                All Rights Reserved &copy; Your Brand Ltd.
            </div>
        </div>
    </footer>

    <script>
        (function () {
            var header = document.querySelector('.nw-header');
            var toggle = document.querySelector('.nw-toggle');
            var nav = document.getElementById('nw-nav');
            if (!header || !toggle || !nav) { return; }
            toggle.addEventListener('click', function () {
                var open = header.classList.toggle('nw-open');
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
            nav.addEventListener('click', function (event) {
                if (event.target.closest('a')) {
                    header.classList.remove('nw-open');
                    toggle.setAttribute('aria-expanded', 'false');
                }
            });
        })();
    </script>

</body>
</html>
