<?php include_once 'including/head.php'; ?>
  
  
                    <div class="page-main">
        <section class="page-m-intro extr-hero">
            <div class="page__container extra-inner-bg"></div>
            <div class="page__container" style="position: absolute;z-index: 10;">
                <div class="page-m-intro__content">
                    <div class="page-m-intro__background page-m-intro__background--ltr" style="position: absolute;">
                        <h1 data-trans="about_page_intro_title" class="page-c-title page-m-intro__title">News</h1>
                        <p class="page-m-intro__description text" data-trans="about_page_intro_description">Latest Market
                            News</p>
                    </div>
                </div>
        </section>
        <section class="p-home-m-seo-become-a-trader p-home__section p-home-m-seo-become-a-trader--ltr"
            style="margin-top: 50px;background: #fff;
    border-radius: 8px;">
            <div class="page__container">
                <!-- TradingView Widget BEGIN -->
                <div class="tradingview-widget-container">
                    <div class="tradingview-widget-container__widget"></div>
                    <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-timeline.js" async>
                        {
                            "feedMode": "all_symbols",
                            "isTransparent": true,
                            "displayMode": "regular",
                            "width": "100%",
                            "height": 800,
                            "colorTheme": "light",
                            "locale": "en"
                        }
                    </script>
                </div>
                <!-- TradingView Widget END -->
        </section>
    </div>
            </div>
            <div class="home-page-pixe-container"></div>
            <style>
    .com-footer_dir_ltr {
        position: relative;
        z-index: 1;
    }

    .com-footer_dir_ltr::before {
        content: "";
        position: absolute;
        top: 0px;
        right: 0px;
        bottom: 0px;
        left: 0px;
        background-image: url('assets/header-campus.webp');
        z-index: -1;
        opacity: 0.9;
    }
</style>





<?php include_once 'including/footer.php'; ?>