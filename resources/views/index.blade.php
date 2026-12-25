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
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bookstore</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap">

    {{-- Shared Microweber CSS framework (Bootstrap 5 grid + token-driven components).
         Standalone pages do not inherit it from Base's master layout, so link it first,
         before the template's own identity CSS and design tokens. --}}
    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">

    {{-- Bookstore design tokens (warm sandy-orange palette + Jost) --}}
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}" type="text/css">

    {{-- Bookstore identity CSS (token to component bridge, scoped under body.Bookstore) --}}
    <link rel="stylesheet" href="{{ template_asset('css/bookstore.css') }}" type="text/css">

    {{-- Icon packs used by the ported layout skins + to-top control --}}
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mw-icons-mind/line/style.css">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
</head>
<body class="Bookstore">

    <header class="main">
        <div class="position-relative mw-header-sticky-nav">
            <div class="navigation-holder">
                <module type="layouts" template="menus/skin-1" template-filter="menus" id="header-layout"/>
            </div>
        </div>
    </header>

    <main>
        <div class="edit main-content" data-layout-container rel="content" field="content">
            <module type="layouts" template="header/skin-1"/>
            <module type="layouts" template="features/skin-2"/>
            <module type="layouts" template="videos/skin-1"/>
            <module type="layouts" template="gallery/skin-3"/>
            <module type="layouts" template="content/skin-2"/>
            <module type="layouts" template="blog/skin-1"/>
            <module type="layouts" template="testimonials/skin-3"/>
        </div>
    </main>

    <footer class="footer-background">
        <module type="layouts" template="footers/skin-19" id="footer-layout" template-filter="footers"/>
    </footer>

    <button id="to-top" class="btn btn-primary btn-square" type="button" aria-label="Back to top" style="display:none;">
        <i class="mdi mdi-arrow-up mdi-18px lh-1 m-0"></i>
    </button>

    <script>
        (function () {
            var toTop = document.getElementById('to-top');
            if (!toTop) {
                return;
            }
            var toggle = function () {
                toTop.style.display = window.pageYOffset > 400 ? 'block' : 'none';
            };
            window.addEventListener('scroll', toggle, { passive: true });
            toTop.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
            toggle();
        })();
    </script>

</body>
</html>
