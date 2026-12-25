<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Home layout

*/

?>
<!DOCTYPE html>
<html lang="en" <?php print lang_attributes(); ?>>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{content_meta_title}</title>
    <meta name="keywords" content="{content_meta_keywords}">
    <meta name="description" content="{content_meta_description}">
    <meta property="og:title" content="{content_meta_title}">
    <meta property="og:type" content="{og_type}">
    <meta property="og:url" content="{content_url}">
    <meta property="og:image" content="{content_image}">
    <meta property="og:description" content="{og_description}">
    <meta property="og:site_name" content="{og_site_name}">

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="stylesheet" type="text/css"
          href="https://fonts.googleapis.com/css?family=Lato:300,400,700,900&display=swap">

    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/font-awesome/font-awesome.css" type="text/css">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('css/newworld.css') }}?v=nw2" type="text/css">
</head>
<body class="NewWorld">

<div class="main">

    <header class="navigation-holder sticky-nav not-transparent header_style_2">
        <nav class="navigation">
            <div class="container">
                <div class="navbar-header">
                    <module type="logo" class="logo" id="header-logo" data-alt-logo="false"/>

                    <div class="menu-overlay">
                        <div class="menu">
                            <div class="mw-module-container-center">
                                <module type="menu" name="header_menu" id="header_menu" template="navbar"/>
                            </div>
                        </div>
                    </div>

                    <ul class="member-nav main-member-nav visible-search">
                        <li class="dropdown btn-member">
                            <a href="{{ site_url() }}registration" class="btn btn-primary">Log in</a>
                        </li>
                        <li class="dropdown btn-cart">
                            <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" role="button"
                               aria-haspopup="true" aria-expanded="false">
                                <i class="mdi mdi-cart-outline mdi-20px"></i>
                                <span class="js-shopping-cart-quantity"></span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end shopping-cart">
                                <module type="shop/cart" template="small_modal" class="no-settings"/>
                            </div>
                        </li>
                        <li class="search btn-search">
                            <form class="d-flex flex-nowrap align-items-center" action="{{ site_url() }}search" method="get">
                                <button class="btn btn-search" type="submit" aria-label="Search">
                                    <i class="mdi mdi-magnify"></i>
                                </button>
                                <input type="search" placeholder="Search" id="keywords" name="keywords" class="d-none d-lg-inline-block">
                            </form>
                        </li>
                        <li class="toggle">
                            <a href="javascript:;" class="js-menu-toggle mobile-menu-btn" aria-label="Menu" aria-expanded="false">
                                <span></span>
                                <span></span>
                                <span></span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <div class="edit main-content" rel="content" field="content">
            <module type="layouts" template="home-banners/skin-1"/>
            <module type="layouts" template="skin-2"/>
            <module type="layouts" template="features/skin-1"/>
            <module type="layouts" template="features/skin-6"/>
            <module type="layouts" template="skin-3"/>
            <module type="layouts" template="info-blocks/skin-6"/>
            <module type="layouts" template="info-blocks/skin-7"/>
            <module type="layouts" template="skin-7"/>
            <module type="layouts" template="skin-2"/>
            <module type="layouts" template="info-blocks/skin-3"/>
            <module type="layouts" template="skin-2"/>
            <module type="layouts" template="blockquotes/skin-3"/>
            <module type="layouts" template="skin-8"/>
        </div>
    </main>

    <footer class="p-t-60 p-b-60">
        <div class="container">
            <div class="edit nodrop safe-mode" field="newworld_footer" rel="global">
                <div class="row">
                    <div class="col-12 col-lg-3 mx-auto logo-column text-center text-lg-start m-b-20 allow-drop">
                        <div class="m-b-10">
                            <img src="{{ template_asset('img/logo_footer.png') }}?v=2" alt="New World">
                        </div>
                    </div>

                    <div class="col-12 col-lg-5 mx-auto text-center text-lg-start m-b-40 allow-drop">
                        <module type="menu" template="simple" id="footer_menu" name="footer_menu"/>
                        <p>Microweber is a free open source drag and drop website builder and CMS. It is under the MIT license and built on the Laravel PHP framework.</p>
                    </div>

                    <div class="col-12 col-sm col-lg mx-auto allow-drop">
                        <h6 class="m-b-10 m-t-5">Subscribe for Newsletter</h6>
                        <module type="contact_form" template="footer" id="footer_newsletter"/>
                    </div>

                    <div class="col-12 col-sm col-lg mx-auto text-center text-sm-end allow-drop">
                        <h6 class="m-t-5">Social Networks</h6>
                        <module type="social_links" id="footer_socials"/>
                    </div>
                </div>
            </div>

            <div class="row copyright">
                <div class="col-md-6 text-center text-md-start edit" field="newworld_footer_copyright" rel="global">
                    <p>All Rights Reserved &copy; <?php print date('Y'); ?> - Your Brand Ltd.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p><?php print powered_by_link(); ?></p>
                </div>
            </div>
        </div>
    </footer>

</div>

<button id="to-top" class="btn" type="button" aria-label="Back to top"></button>

<script>
(function () {
    var toggle = document.querySelector('.js-menu-toggle');
    var overlay = document.querySelector('.navigation .menu-overlay');
    if (toggle && overlay) {
        toggle.addEventListener('click', function () {
            var open = overlay.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        overlay.addEventListener('click', function (event) {
            if (event.target.closest('a')) {
                overlay.classList.remove('open');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    }
    var toTop = document.getElementById('to-top');
    if (toTop) {
        toTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
})();
</script>

</body>
</html>
