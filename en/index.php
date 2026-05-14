<?php include_once 'including/head.php'; ?>
  
  
  
  <div class="page-main" style="padding-top: 0">
        <style>
            .owl-carousel,
            .owl-stage-outer {
                height: 650px;
                /* Set the height of the carousel container */
            }

            .owl-carousel .item,
            .owl-stage,
            .owl-item {
                height: 100%;
                /* Make items fill the height of the container */
            }

            .owl-carousel .item .hero-m-img {
                width: 400px
            }

            .owl-carousel .item img {
                width: unset;
            }

            .hero-slider .item {
                width: 100%;
                /* height: 100vh; */
                min-height: 300px;
                background-size: cover;
                background-repeat: no-repeat;
            }

            .owl-dots .owl-dot span {
                width: 12px !important;
                height: 12px !important;
                margin: 0 5px !important;
                background: #ddd !important
            }

            .owl-dots .owl-dot.active span {
                background: #9055A2 !important
            }

            .owl-nav .owl-prev,
            .owl-nav .owl-next {
                background: none !important;
                color: #9055A2 !important;
                font-size: 2em !important
            }

            .owl-nav .owl-prev.disabled,
            .owl-nav .owl-next.disabled {
                color: #aaa !important
            }

            .hero-slider .owl-dots {
                position: absolute;
                width: 100%;
                bottom: 40px;
                left: 0
            }

            .hero-slider .owl-nav {
                width: 100%;
                position: absolute;
                top: 50%;
                left: 0;
                -webkit-transform: translateY(-50%);
                transform: translateY(-50%);
                height: 45px;
                margin-top: 0
            }

            .hero-slider .owl-nav .owl-next,
            .hero-slider .owl-nav .owl-prev {
                width: 45px;
                height: 45px;
                border-radius: 50%;
                background: #fff;
                color: #555 !important;
                text-align: center;
                line-height: 47px;
                -webkit-box-shadow: 2px 2px 2px rgba(0, 0, 0, 0.2);
                box-shadow: 2px 2px 2px rgba(0, 0, 0, 0.2);
                position: absolute;
                top: 0;
                left: 40px;
                background: #fff !important;
                z-index: 999;
                padding: 0;
                font-size: 1.4em !important;
                margin: 0
            }

            .hero-slider .owl-nav .owl-next {
                left: auto;
                right: 40px
            }

            .owl-nav {
                display: none
            }

            .blue-text {
                background: linear-gradient(to right, #2f96f0, #a2d4ff);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                font-size: 48px !important
            }

            .css-1alvbod {
                display: flex;
                align-items: center;
                margin-bottom: 20px;
            }

            .slider_bottom_bar {
                left: 0;
                right: 0;
                bottom: 0;
                text-align: center;
                display: flex;
                gap: 8px;
                padding: 60px 20px;
                justify-content: center;
            }

            ul.slider_bottom_bar li {
                position: relative;
                background: linear-gradient(262deg,#1c263bcc 5.02%,#121a2ecc 86.48%);
                display: inline-block;
                padding: 15px 5px 10px 5px;
                width: 100%;
                max-width: 179px;
                border-radius: 4px 4px 0px 0px;
            }

            @media (max-width: 1365.98px) {

                .slider_bottom_bar li:first-child:before,
                .slider_bottom_bar li:last-child:after {
                    min-width: auto !important;
                }
            }

            @media (max-width: 1540.98px) {
                ul.slider_bottom_bar li label {
                    font-size: 16px !important;
                }
            }

            ul.slider_bottom_bar li label {
                font-size: 16p !importantx;
                font-weight: 400;
            }

            @media (max-width: 1540.98px) {
                ul.slider_bottom_bar li p {
                    font-size: 12px;
                }
            }

            ul.slider_bottom_bar li p {
                margin: 0;
                font-size: 12px;
                font-weight: 300;
            }
        </style>










        <div class="hero-slider blue-bg" style="background-repeat: no-repeat;background-size: cover;padding: 100px 20px 0;">
            <div class="item has-pattern" style="padding: 0 50px;display:flex;width:100%;n">
                <div class="p-home-m-welcome__content" style="min-width:60%">
                    <h1 data-trans="home_welcome_title" class="page-c-title p-home-m-welcome__title fade-text blue-text">
                        Unlock Your Financial Potential with <?php echo $sitename; ?>
                    </h1>
                    <p class="com-c-description p-home-m-welcome__desc fade-text" data-trans="home_welcome_desc">
                        A trading platform that supports your financial goals by providing advanced tools, expert insights,
                        and a secure environment for your investments.
                    </p>
                    <div class=" css-1alvbod"><img alt="Facebook (META)" src="assets/asset-fb.svg" class="css-evu3zv"><img
                            alt="McDonalds" src="assets/asset-mcdonalds.svg" class="css-evu3zv"><img alt="Tesla"
                            src="assets/asset-tesla.svg" class="css-evu3zv"><img alt="Google"
                            src="assets/asset-google.svg" class="css-evu3zv"><img alt="Apple"
                            src="assets/asset-apple.svg" class="css-evu3zv">
                        <div class="css-1n9l6f5"><span><span
                                    style="background: rgba(44, 55, 83, 1);padding: 10px;border-radius: 15px;margin-left: 20px;">+100
                                    <i>assets</i></span></span></div>
                    </div>
                    <div style="display: flex;">
                        <a href="user/signup"
                            class="_633ZZh0WP6 com-c-button com-c-button_color_accent p-home-c-button-desktop p-home-m-devices__button"
                            type="button"
                            style="min-height: unset;margin-right:5px;background:#35e935;border-radius:8px">Register</a>
                        <a href="user/login"
                            class="_633ZZh0WP6 com-c-button com-c-button_color_accent p-home-c-button-desktop p-home-m-devices__button"
                            type="button"
                            style="min-height: unset;background: #fff;color: #0094ff;outline: 2px solid #0094ff;border-radius:8px">Login</a>
                    </div>
                </div>
                <div>
                    <img class="hero-m-img" src="assets/exclusive-funded-banner-graphic.svg" width="300" />
                </div>
            </div>
            <ul class="slider_bottom_bar">
                <li>
                    <label>0.0</label>
                    <p>Pip Spreads</p>
                </li>
                <li>
                    <label>1:2000</label>
                    <p>Leverage up to</p>
                </li>
                <li>
                    <label>0.01</label>
                    <p>Micro Lot Trading</p>
                </li>
                <li>
                    <label>Fast</label>
                    <p>Withdrawals</p>
                </li>
                <li>
                    <label>Negative</label>
                    <p>Balance Protection</p>
                </li>

            </ul>
        </div>
        <section class="fadein">
            <div class="white-patch">
                <div class="w-p-text">
                    <h2>Copy Trading with <?php echo $shorthand; ?></h2>
                    <p class="com-c-description p-home-m-new-features__desc fade-text">
                        Copy trading is an innovative investment strategy that allows you to automatically replicate the
                        trades of experienced and successful traders. Instead of making trading decisions on your own, you
                        can choose a professional trader to follow, and their trades will be mirrored in your account in
                        real-time.
                    </p>
                    <p class="fade-text">
                        This approach is ideal for beginners or those who lack the time to analyze markets, as it enables
                        you to benefit from the expertise of seasoned traders. You maintain full control—choose who to
                        follow, set your investment amount, and stop copying at any time.
                    </p>
                </div>
                <div class="w-p-text">
                    <video src="assets/anim.mp4" style="width: 600px" muted autoplay playsinline loop></video>
                    <p class="fade-text">
                        Copy trading provides transparency, flexibility, and the potential to diversify your portfolio by
                        following multiple strategies. Whether you are new to trading or looking to expand your investment
                        options, copy trading offers a simple and effective way to participate in the markets.
                    </p>
                </div>
            </div>
        </section>
        <section class="p-home-m-seo-become-a-trader p-home__section p-home-m-seo-become-a-trader--ltr fadein">
            <div class="page__container">
                <div class="p-home-m-seo-become-a-trader__content-wrap">
                    
                    <div class="p-home-m-seo-become-a-trader__content">
                        <div class="p-home-m-seo-become-a-trader__item-wrap blue-bg"
                            style="max-width: 100%;width: 100%;height: 100%;">
                            <div class="p-home-m-seo-become-a-trader__item-wrap-content" style="display: flex;">
                                <div style="width: 60%;">
                                    <h2 class="com-c-title p-home-m-seo-become-a-trader__item-head"
                                        data-trans="become_a_trader_item_1_head fade-text">Time to take action with the
                                        international
                                        <?php echo $sitename; ?> broker</h2>
                                    <p class="p-home-m-seo-become-a-trader__item-text fade-text"
                                        data-trans="become_a_trader_item_1_text_1">
                                        Trading will bring you profit with proper support, constant education, and a
                                        reasonable
                                        approach. <?php echo $sitename; ?> is a broker platform that has created all the
                                        conditions to help you
                                        improve your trading life in every possible way.</p>
                                    <p class="p-home-m-seo-become-a-trader__item-text fade-text"
                                        data-trans="become_a_trader_item_1_text_2">
                                        From educational broker’s tools, demo accounts, and 24/7 support to your financial
                                        success,
                                        <?php echo $sitename; ?> works tirelessly to remain at the forefront in trading
                                        online.
                                        Join now! Take full
                                        advantage of this online trading leader and make your way into the world of
                                        professional
                                        trading.</p>
                                    <a href="Compliance.pdf" target="_blank"
                                        class="_633ZZh0WP6 com-c-button com-c-button_color_accent p-home-c-button-desktop p-home-m-devices__button"
                                        type="button"
                                        style="min-height: unset;margin-right:5px;background:#35e935;border-radius:8px">Certificate
                                        of Incorporation</a>
                                </div>
                                <!-- <img src="assets/1_3leh0M048y_wZrfggrF9Qw.gif" width="200" height="200" /> -->
                                <div style="width: 40%;">
                                    <div class="w-full animate-fadeInSlideUp">
                                        <div class="relative h-[68.20vw] w-full tablet:h-[55.88vw] desktop:h-[23.96vw]">
                                            <img alt="Shares" fetchpriority="high" decoding="async" data-nimg="fill"
                                                class="object-contain blur-[70px] opacity-70 animate-none z-[-1] absolute"
                                                sizes="35vw, (max-width: 1023px) 100vw," src="assets/img-forexHeader.png"
                                                style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;"><img
                                                alt="Shares" fetchpriority="high" decoding="async" data-nimg="fill"
                                                class="animate-zoomOut absolute object-contain"
                                                sizes="35vw, (max-width: 1023px) 100vw," src="assets/img-forexHeader.png"
                                                style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                            <div
                                                class="skeleton-background left-0 top-0 h-full w-full animate-linearBackgroundMoving rounded-[4.27vw] !filter-none duration-300 tablet:rounded-[2vw] desktop:rounded-[0.83vw] absolute object-contain !hidden">
                                            </div>
                                        </div><br><br>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </section>
        <section class="p-home-m-seo-numbers p-home__section p-home-m-seo-numbers--ltr">
            <ul class="p-home-m-seo-numbers__list">
                <li class="p-home-m-seo-numbers-item p-home-m-seo-numbers-item--l fadein" style="background: transparent">
                    <div class="p-home-m-seo-numbers-item__content">
                        <div class="p-home-m-seo-numbers-item__textcontent">
                            <div class="p-home-m-seo-numbers-item__desc">
                                <p data-trans="numbers_section_countries_desc">At <?php echo $sitename; ?>, we provide an
                                    exceptional
                                    trading experience that empowers you to navigate the exciting world of cryptocurrencies
                                    with confidence and ease. By choosing to trade with us, you gain access to a secure,
                                    user-friendly platform designed to meet the needs of both beginners and experienced
                                    traders. Our advanced trading tools, including real-time charts, market analysis, and
                                    customizable features, ensure you stay ahead of market trends.
                                    We offer competitive fees, high liquidity, and fast execution, allowing you to maximize
                                    your trading potential. Additionally, our commitment to security means your assets are
                                    protected with state-of-the-art encryption and safeguards. With 24/7 support and a
                                    global network of users, we ensure you have the resources and assistance needed to
                                    thrive in the crypto space. Trade with us and take advantage of low barriers to entry, a
                                    diverse range of cryptocurrencies, and a trusted platform that prioritizes your success.
                                </p>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="p-home-m-seo-numbers-item p-home-m-seo-numbers-item--s fadein" style="background: transparent">
                    <img src="assets/euro-copy.webp" />
                </li>
                <li class="p-home-m-seo-numbers-item p-home-m-seo-numbers-item--s fadein"
                    style="background: linear-gradient(155.38deg, rgba(255, 255, 255, 0) -60.49%, #50d050 80.51%)">
                    <div class="p-home-m-seo-numbers-item__content">
                        <div class="p-home-m-seo-numbers-item__textcontent">
                            <div class="p-home-m-seo-numbers-item__head"> Global Market with Liquidity</div>
                            <div class="p-home-m-seo-numbers-item__desc">
                                <p data-trans="numbers_section_accounts_transactions_desc" style="color: #ffffff">
                                    With a global user base, crypto markets provide high liquidity, meaning you can execute
                                    large trades without significantly impacting the price. This liquidity ensures that you
                                    can enter and exit trades efficiently, no matter the size of your position. Whether
                                    you're trading in major cryptocurrencies or niche altcoins, liquidity is a key
                                    advantage, allowing for smoother transactions and less slippage.</p>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="p-home-m-seo-numbers-item p-home-m-seo-numbers-item--s fadein"
                    style="background: linear-gradient(155.38deg, rgba(255, 255, 255, 0) -60.49%, #50d050 80.51%)">
                    <div class="p-home-m-seo-numbers-item__content">
                        <div class="p-home-m-seo-numbers-item__textcontent">
                            <div class="p-home-m-seo-numbers-item__head">Low Barriers to Entry</div>
                            <div class="p-home-m-seo-numbers-item__desc">
                                <p data-trans="numbers_section_accounts_payouts_desc" style="color: #ffffff">Getting
                                    started in crypto trading is easier than ever, with low barriers to entry. Many
                                    exchanges allow you to begin trading with minimal capital, so even new traders can start
                                    with as little as a few dollars. Additionally, you can buy fractional amounts of
                                    cryptocurrencies, meaning you don’t need to purchase an entire coin. This makes the
                                    crypto market highly accessible to people from all walks of life, allowing anyone with
                                    an internet connection to participate and grow their portfolio.</p>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="p-home-m-seo-numbers-item p-home-m-seo-numbers-item--s fadein" style="background: transparent">
                    <img src="assets/users.webp" />
                </li>
            </ul>
        </section>
        <section class="p-home-m-seo-numbers p-home__section p-home-m-seo-numbers--ltr blue-bg">
            <ul class="p-home-m-seo-numbers__list">
                <li class="p-home-m-seo-numbers-item p-home-m-seo-numbers-item--l fadein">
                    <div class="p-home-m-seo-numbers-item__bg">
                        <div data-gatsby-image-wrapper="" class="gatsby-image-wrapper gatsby-image-wrapper-constrained"
                            style="height: 100%; width: 100%;">
                            <div style="max-width: 394px; display: block;"><img alt="" role="presentation"
                                    aria-hidden="true"
                                    src="data:image/svg+xml;charset=utf-8,%3Csvg height='794' width='394' xmlns='http://www.w3.org/2000/svg' version='1.1'%3E%3C/svg%3E"
                                    style="max-width: 100%; display: block; position: static;"></div>
                            <div aria-hidden="true" data-placeholder-image=""
                                style="opacity: 0; transition: opacity 500ms linear 0s; background-color: transparent; position: absolute; inset: 0px;">
                            </div>
                            <img src="assets/960.webp" alt="planet" style="object-fit: cover; opacity: 1;">
                        </div>
                    </div>
                    <div class="p-home-m-seo-numbers-item__content">
                        <div class="p-home-m-seo-numbers-item__icon"> <img
                                src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZmlsbC1ydWxlPSJldmVub2RkIiBjbGlwLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik00LjA2MTg5IDExSDcuMDIzMjhDNy4xMjY0MyA4Ljc5NTk3IDcuNTY3OTggNi43ODE5MSA4LjI1Nzc2IDUuMjI5OUM4LjMxODAyIDUuMDk0MzEgOC4zODA2NCA0Ljk2MTIyIDguNDQ1NjEgNC44MzA5OUM2LjA5NDg1IDUuOTk4NzQgNC4zOTk5OSA4LjI4ODcgNC4wNjE4OSAxMVpNMTIgMkM2LjQ3NzE1IDIgMiA2LjQ3NzE1IDIgMTJDMiAxNy41MjI4IDYuNDc3MTUgMjIgMTIgMjJDMTcuNTIyOCAyMiAyMiAxNy41MjI4IDIyIDEyQzIyIDYuNDc3MTUgMTcuNTIyOCAyIDEyIDJaTTEyIDRDMTEuNzczMSA0IDExLjQ4MTYgNC4wOTkzIDExLjEzMjQgNC40MzE2NkMxMC43NzggNC43Njg5MiAxMC40MTM0IDUuMzA0MjIgMTAuMDg1NCA2LjA0MjE4QzkuNTIzOTIgNy4zMDU0NiA5LjEyNzM2IDkuMDMzNDcgOS4wMjU2NyAxMUgxNC45NzQzQzE0Ljg3MjYgOS4wMzM0NyAxNC40NzYxIDcuMzA1NDYgMTMuOTE0NiA2LjA0MjE4QzEzLjU4NjYgNS4zMDQyMiAxMy4yMjIgNC43Njg5MiAxMi44Njc2IDQuNDMxNjZDMTIuNTE4NCA0LjA5OTMgMTIuMjI2OSA0IDEyIDRaTTE2Ljk3NjcgMTFDMTYuODczNiA4Ljc5NTk3IDE2LjQzMiA2Ljc4MTkxIDE1Ljc0MjIgNS4yMjk5QzE1LjY4MiA1LjA5NDMxIDE1LjYxOTQgNC45NjEyMiAxNS41NTQ0IDQuODMwOTlDMTcuOTA1MiA1Ljk5ODc0IDE5LjYgOC4yODg3IDE5LjkzODEgMTFIMTYuOTc2N1pNMTQuOTc0MyAxM0g5LjAyNTY3QzkuMTI3MzYgMTQuOTY2NSA5LjUyMzkyIDE2LjY5NDUgMTAuMDg1NCAxNy45NTc4QzEwLjQxMzQgMTguNjk1OCAxMC43NzggMTkuMjMxMSAxMS4xMzI0IDE5LjU2ODNDMTEuNDgxNiAxOS45MDA3IDExLjc3MzEgMjAgMTIgMjBDMTIuMjI2OSAyMCAxMi41MTg0IDE5LjkwMDcgMTIuODY3NiAxOS41NjgzQzEzLjIyMiAxOS4yMzExIDEzLjU4NjYgMTguNjk1OCAxMy45MTQ2IDE3Ljk1NzhDMTQuNDc2MSAxNi42OTQ1IDE0Ljg3MjYgMTQuOTY2NSAxNC45NzQzIDEzWk0xNS41NTQ0IDE5LjE2OUMxNS42MTk0IDE5LjAzODggMTUuNjgyIDE4LjkwNTcgMTUuNzQyMiAxOC43NzAxQzE2LjQzMiAxNy4yMTgxIDE2Ljg3MzYgMTUuMjA0IDE2Ljk3NjcgMTNIMTkuOTM4MUMxOS42IDE1LjcxMTMgMTcuOTA1MiAxOC4wMDEzIDE1LjU1NDQgMTkuMTY5Wk04LjQ0NTYxIDE5LjE2OUM4LjM4MDY0IDE5LjAzODggOC4zMTgwMiAxOC45MDU3IDguMjU3NzYgMTguNzcwMUM3LjU2Nzk4IDE3LjIxODEgNy4xMjY0MyAxNS4yMDQgNy4wMjMyOCAxM0g0LjA2MTg5QzQuMzk5OTkgMTUuNzExMyA2LjA5NDg1IDE4LjAwMTMgOC40NDU2MSAxOS4xNjlaIiBmaWxsPSIjMDA5NEZGIi8+Cjwvc3ZnPgo=" />
                        </div>
                        <div class="p-home-m-seo-numbers-item__textcontent">
                            <div class="p-home-m-seo-numbers-item__head"> <span
                                    data-trans="numbers_section_countries_head">130+
                                    <br /> countries</span></div>
                            <div class="p-home-m-seo-numbers-item__desc">
                                <p data-trans="numbers_section_countries_desc">We support all, so traders from all over
                                    the world could enjoy and profit anytime</p>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="p-home-m-seo-numbers-item p-home-m-seo-numbers-item--s fadein">
                    <div class="p-home-m-seo-numbers-item__content">
                        <div class="p-home-m-seo-numbers-item__icon"> <img
                                src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZmlsbC1ydWxlPSJldmVub2RkIiBjbGlwLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik0xMS45OTk5IDNDOS4yMzg1MSAzIDYuOTk5OTQgNS4yMzg1OCA2Ljk5OTk0IDhDNi45OTk5NCA5LjQyMDYgNy41OTIzOSAxMC43MDI4IDguNTQzNjkgMTEuNjEzMUM2LjY0OTM4IDEyLjM1MjQgNS4zNjk5OCAxMy42NTg1IDQuNTMzNzcgMTQuOTU5MkMzLjkwOTU0IDE1LjkzMDMgMy41MzIxNSAxNi44OTM4IDMuMzEwMjggMTcuNjEwNkMzLjE5ODgzIDE3Ljk3MDcgMy4xMjUxOCAxOC4yNzMyIDMuMDc4NzggMTguNDg5N0MzLjA1NTU2IDE4LjU5ODEgMy4wMzkwOCAxOC42ODUzIDMuMDI4MDUgMTguNzQ3OUMzLjAyMjU0IDE4Ljc3OTIgMy4wMTgzOSAxOC44MDQzIDMuMDE1NDMgMTguODIyOUwzLjAxMTg3IDE4Ljg0NThMMy4wMTA3MyAxOC44NTM1TDMuMDEwMzEgMTguODU2NEwzLjAwOTk5IDE4Ljg1ODZDMi45MzE4OSAxOS40MDUzIDMuMzExNzkgMTkuOTExOCAzLjg1ODUyIDE5Ljk5QzQuNDA0NCAyMC4wNjc5IDQuOTEwMTkgMTkuNjg5NCA0Ljk4OTUyIDE5LjE0NEw0Ljk5MDYyIDE5LjEzNjlDNC45OTE4OCAxOS4xMjkgNC45OTQxOSAxOS4xMTQ5IDQuOTk3NzEgMTkuMDk0OUM1LjAwNDc2IDE5LjA1NDkgNS4wMTY2IDE4Ljk5MTggNS4wMzQzOSAxOC45MDg3QzUuMDcwMDIgMTguNzQyNSA1LjEyOTE5IDE4LjQ5ODEgNS4yMjA4NiAxOC4yMDE5QzUuNDA1MjMgMTcuNjA2MiA1LjcxNTM1IDE2LjgxOTcgNi4yMTYxMiAxNi4wNDA4QzcuMTk3NDMgMTQuNTE0MyA4LjkwODU5IDEzIDExLjk5OTkgMTNDMTUuMDkxMyAxMyAxNi44MDI1IDE0LjUxNDMgMTcuNzgzOCAxNi4wNDA4QzE4LjI4NDUgMTYuODE5NyAxOC41OTQ3IDE3LjYwNjIgMTguNzc5IDE4LjIwMTlDMTguODcwNyAxOC40OTgxIDE4LjkyOTkgMTguNzQyNSAxOC45NjU1IDE4LjkwODdDMTguOTgzMyAxOC45OTE4IDE4Ljk5NTEgMTkuMDU0OSAxOS4wMDIyIDE5LjA5NDlDMTkuMDA0OCAxOS4xMDk4IDE5LjAwNjggMTkuMTIxNSAxOS4wMDgxIDE5LjEyOThDMTkuMDA4NiAxOS4xMzI1IDE5LjAwODkgMTkuMTM0OSAxOS4wMDkzIDE5LjEzNjlMMTkuMDEwMSAxOS4xNDIzTDE5LjAxMDQgMTkuMTQ0QzE5LjA4OTcgMTkuNjg5NCAxOS41OTU1IDIwLjA2NzkgMjAuMTQxNCAxOS45OUMyMC42ODgxIDE5LjkxMTggMjEuMDY4IDE5LjQwNTMgMjAuOTg5OSAxOC44NTg2TDIwLjk4OTYgMTguODU2NEwyMC45ODkyIDE4Ljg1MzVMMjAuOTg4IDE4Ljg0NThMMjAuOTg0NSAxOC44MjI5QzIwLjk4MTUgMTguODA0MyAyMC45NzczIDE4Ljc3OTIgMjAuOTcxOCAxOC43NDc5QzIwLjk2MDggMTguNjg1MyAyMC45NDQzIDE4LjU5ODEgMjAuOTIxMSAxOC40ODk3QzIwLjg3NDcgMTguMjczMiAyMC44MDExIDE3Ljk3MDcgMjAuNjg5NiAxNy42MTA2QzIwLjQ2NzcgMTYuODkzOCAyMC4wOTAzIDE1LjkzMDMgMTkuNDY2MSAxNC45NTkyQzE4LjYyOTkgMTMuNjU4NSAxNy4zNTA1IDEyLjM1MjQgMTUuNDU2MiAxMS42MTMxQzE2LjQwNzUgMTAuNzAyOCAxNi45OTk5IDkuNDIwNiAxNi45OTk5IDhDMTYuOTk5OSA1LjIzODU4IDE0Ljc2MTQgMyAxMS45OTk5IDNaTTguOTk5OTQgOEM4Ljk5OTk0IDYuMzQzMTUgMTAuMzQzMSA1IDExLjk5OTkgNUMxMy42NTY4IDUgMTQuOTk5OSA2LjM0MzE1IDE0Ljk5OTkgOEMxNC45OTk5IDkuNjU2ODUgMTMuNjU2OCAxMSAxMS45OTk5IDExQzEwLjM0MzEgMTEgOC45OTk5NCA5LjY1Njg1IDguOTk5OTQgOFoiIGZpbGw9IiMwMDk0RkYiLz4KPC9zdmc+Cg==" />
                        </div>
                        <div class="p-home-m-seo-numbers-item__textcontent">
                            <div class="p-home-m-seo-numbers-item__head"> <span
                                    data-trans="stats_users_registered">1M+</span>
                            </div>
                            <div class="p-home-m-seo-numbers-item__desc">
                                <p data-trans="numbers_section_accounts_desc">Trader accounts</p>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="p-home-m-seo-numbers-item p-home-m-seo-numbers-item--s fadein">
                    <div class="p-home-m-seo-numbers-item__content">
                        <div class="p-home-m-seo-numbers-item__icon"> <img
                                src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZmlsbC1ydWxlPSJldmVub2RkIiBjbGlwLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik04LjcwNzA3IDEyLjA1QzguMzE2NTUgMTEuNjU5NSA3LjY4MzM4IDExLjY1OTUgNy4yOTI4NiAxMi4wNUwzLjA1MDIyIDE2LjI5MjZDMi42NTk2OSAxNi42ODMxIDIuNjU5NjkgMTcuMzE2MyAzLjA1MDIyIDE3LjcwNjhMNy4yOTI4NiAyMS45NDk1QzcuNjgzMzggMjIuMzQgOC4zMTY1NSAyMi4zNCA4LjcwNzA3IDIxLjk0OTVDOS4wOTc2IDIxLjU1ODkgOS4wOTc2IDIwLjkyNTggOC43MDcwNyAyMC41MzUzTDYuMTcxNTQgMTcuOTk5N0wxMyAxNy45OTk3QzEzLjU1MjMgMTcuOTk5NyAxNCAxNy41NTIgMTQgMTYuOTk5N0MxNCAxNi40NDc0IDEzLjU1MjMgMTUuOTk5NyAxMyAxNS45OTk3TDYuMTcxNTQgMTUuOTk5N0w4LjcwNzA3IDEzLjQ2NDJDOS4wOTc2IDEzLjA3MzcgOS4wOTc2IDEyLjQ0MDUgOC43MDcwNyAxMi4wNVoiIGZpbGw9IiMwMDk0RkYiLz4KPHBhdGggZmlsbC1ydWxlPSJldmVub2RkIiBjbGlwLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik0xNS4yOTI5IDIuMDUwMUMxNS42ODM1IDEuNjU5NTcgMTYuMzE2NiAxLjY1OTU3IDE2LjcwNzEgMi4wNTAxTDIwLjk0OTggNi4yOTI3NEMyMS4zNDAzIDYuNjgzMjYgMjEuMzQwMyA3LjMxNjQyIDIwLjk0OTggNy43MDY5NUwxNi43MDcxIDExLjk0OTZDMTYuMzE2NiAxMi4zNDAxIDE1LjY4MzUgMTIuMzQwMSAxNS4yOTI5IDExLjk0OTZDMTQuOTAyNCAxMS41NTkxIDE0LjkwMjQgMTAuOTI1OSAxNS4yOTI5IDEwLjUzNTRMMTcuODI4NSA3Ljk5OTg0TDExIDcuOTk5ODRDMTAuNDQ3NyA3Ljk5OTg0IDEwIDcuNTUyMTMgMTAgNi45OTk4NEMxMCA2LjQ0NzU2IDEwLjQ0NzcgNS45OTk4NCAxMSA1Ljk5OTg0TDE3LjgyODUgNS45OTk4NEwxNS4yOTI5IDMuNDY0MzFDMTQuOTAyNCAzLjA3Mzc4IDE0LjkwMjQgMi40NDA2MiAxNS4yOTI5IDIuMDUwMVoiIGZpbGw9IiMwMDk0RkYiLz4KPC9zdmc+Cg==" />
                        </div>
                        <div class="p-home-m-seo-numbers-item__textcontent">
                            <div class="p-home-m-seo-numbers-item__head"> <span
                                    data-trans="stats_monthly_transactions">30M+</span></div>
                            <div class="p-home-m-seo-numbers-item__desc">
                                <p data-trans="numbers_section_accounts_transactions_desc">Monthly transactions</p>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="p-home-m-seo-numbers-item p-home-m-seo-numbers-item--s fadein">
                    <div class="p-home-m-seo-numbers-item__content">
                        <div class="p-home-m-seo-numbers-item__icon"> <img
                                src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZmlsbC1ydWxlPSJldmVub2RkIiBjbGlwLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik0xNyA0Ljc3NTA3QzE3IDQuMDkyNTEgMTYuMzMxMyAzLjYxMDU0IDE1LjY4MzggMy44MjYzOEw5LjE2MjI4IDYuMDAwMjJIMTdWNC43NzUwN1pNMTkgNi4wMDAyMlY0Ljc3NTA3QzE5IDIuNzI3NCAxNi45OTM5IDEuMjgxNDggMTUuMDUxMyAxLjkyOTAyTDQuMDUxMzIgNS41OTU2OEMyLjgyNjI5IDYuMDA0MDMgMiA3LjE1MDQ0IDIgOC40NDE3M1YxNy4wMDAyQzIgMTguNjU3MSAzLjM0MzE1IDIwLjAwMDIgNSAyMC4wMDAySDUuNUM2LjA1MjI4IDIwLjAwMDIgNi41IDE5LjU1MjUgNi41IDE5LjAwMDJDNi41IDE4LjQ0NzkgNi4wNTIyOCAxOC4wMDAyIDUuNSAxOC4wMDAySDVDNC40NDc3MiAxOC4wMDAyIDQgMTcuNTUyNSA0IDE3LjAwMDJWOS4wMDAyMkM0IDguNDQ3OTMgNC40NDc3MiA4LjAwMDIyIDUgOC4wMDAyMkgxOUMxOS41NTIzIDguMDAwMjIgMjAgOC40NDc5MyAyMCA5LjAwMDIyVjE3LjAwMDJDMjAgMTcuNTUyNSAxOS41NTIzIDE4LjAwMDIgMTkgMTguMDAwMkgxOC41QzE3Ljk0NzcgMTguMDAwMiAxNy41IDE4LjQ0NzkgMTcuNSAxOS4wMDAyQzE3LjUgMTkuNTUyNSAxNy45NDc3IDIwLjAwMDIgMTguNSAyMC4wMDAySDE5QzIwLjY1NjkgMjAuMDAwMiAyMiAxOC42NTcxIDIyIDE3LjAwMDJWOS4wMDAyMkMyMiA3LjM0MzM2IDIwLjY1NjkgNi4wMDAyMiAxOSA2LjAwMDIyWk0xMiAxMS4wMDAyQzEyLjU1MjMgMTEuMDAwMiAxMyAxMS40NDc5IDEzIDEyLjAwMDJWMTguNTk4OUwxNC4yOTU2IDE3LjMxMzFDMTQuNjg3NiAxNi45MjQxIDE1LjMyMDggMTYuOTI2NSAxNS43MDk4IDE3LjMxODVDMTYuMDk4OCAxNy43MTA1IDE2LjA5NjQgMTguMzQzNyAxNS43MDQ0IDE4LjczMjdMMTIuNzA0NCAyMS43MUMxMi4zMTQ1IDIyLjA5NyAxMS42ODU1IDIyLjA5NyAxMS4yOTU2IDIxLjcxTDguMjk1NTggMTguNzMyN0M3LjkwMzU4IDE4LjM0MzcgNy45MDExNyAxNy43MTA1IDguMjkwMjEgMTcuMzE4NUM4LjY3OTI1IDE2LjkyNjUgOS4zMTI0MSAxNi45MjQxIDkuNzA0NDIgMTcuMzEzMUwxMSAxOC41OTg5VjEyLjAwMDJDMTEgMTEuNDQ3OSAxMS40NDc3IDExLjAwMDIgMTIgMTEuMDAwMloiIGZpbGw9IiMwMDk0RkYiLz4KPC9zdmc+Cg==" />
                        </div>
                        <div class="p-home-m-seo-numbers-item__textcontent">
                            <div class="p-home-m-seo-numbers-item__head"> <span
                                    data-trans="stats_withdrawals_per_month">$16M+</span></div>
                            <div class="p-home-m-seo-numbers-item__desc">
                                <p data-trans="numbers_section_accounts_payouts_desc">Average monthly payouts</p>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="p-home-m-seo-numbers-item p-home-m-seo-numbers-item--s fadein">
                    <div class="p-home-m-seo-numbers-item__content">
                        <div class="p-home-m-seo-numbers-item__icon"> <img
                                src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjQiIGhlaWdodD0iMjQiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZmlsbC1ydWxlPSJldmVub2RkIiBjbGlwLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik0xMiA0QzcuNTgxNzIgNCA0IDcuNTgxNzIgNCAxMkM0IDE2LjQxODMgNy41ODE3MiAyMCAxMiAyMEMxNC4yMDc0IDIwIDE2LjIwNDUgMTkuMTA3MyAxNy42NTMgMTcuNjYwN0MxOC4wNDM4IDE3LjI3MDUgMTguNjc2OSAxNy4yNzA5IDE5LjA2NzIgMTcuNjYxN0MxOS40NTc0IDE4LjA1MjUgMTkuNDU3IDE4LjY4NTcgMTkuMDY2MiAxOS4wNzU5QzE3LjI1OCAyMC44ODE2IDE0Ljc1ODcgMjIgMTIgMjJDNi40NzcxNSAyMiAyIDE3LjUyMjggMiAxMkMyIDYuNDc3MTUgNi40NzcxNSAyIDEyIDJDMTYuMDkxIDIgMTkuNjA2OCA0LjQ3ODI4IDIxLjE1ODQgNy45OTk4NEwyMS44MDgyIDYuNDg4ODFDMjIuMDI2MyA1Ljk4MTQ0IDIyLjYxNDUgNS43NDcgMjMuMTIxOSA1Ljk2NTE3QzIzLjYyOTIgNi4xODMzMyAyMy44NjM3IDYuNzcxNDkgMjMuNjQ1NSA3LjI3ODg2TDIxLjg2NzkgMTEuNDEyOUMyMS42NDk3IDExLjkyMDIgMjEuMDYxNiAxMi4xNTQ3IDIwLjU1NDIgMTEuOTM2NUwxNi40MjAyIDEwLjE1ODlDMTUuOTEyOCA5Ljk0MDc0IDE1LjY3ODQgOS4zNTI1OCAxNS44OTY1IDguODQ1MjFDMTYuMTE0NyA4LjMzNzg1IDE2LjcwMjkgOC4xMDM0IDE3LjIxMDIgOC4zMjE1N0wxOS41MzQxIDkuMzIwODFDMTguNDIwNSA2LjIyNzY4IDE1LjQ2MTcgNCAxMiA0WiIgZmlsbD0iIzAwOTRGRiIvPgo8L3N2Zz4K" />
                        </div>
                        <div class="p-home-m-seo-numbers-item__textcontent">
                            <div class="p-home-m-seo-numbers-item__head"> <span
                                    data-trans="stats_monthly_trade_turnover">$211M</span></div>
                            <div class="p-home-m-seo-numbers-item__desc">
                                <p data-trans="numbers_section_accounts_turnover_desc">Monthly trade turnover</p>
                            </div>
                        </div>
                    </div>
                </li>
            </ul>
        </section>
        <section class="fadein">
            <div class="position-relative">
                
                <img src="assets/Trading-Platform_Cover_final_EN.jpg"
                    style="border-top: 15px solid #005066f7;border-bottom: 15px solid #005066f7;" />
            </div>
        </section>
        <section class="fadein">
            <div class="page__container trade-type-sec white-patch" style="color: #000">
                <div>
                    <h2>Everything you need to trade smarter</h2>
                    <p>
                        Providing traders with the tools, insights, and strategies to make informed decisions with
                        confidence. From real-time market data and advanced charting tools to AI-powered analysis and
                        customizable alerts, we offer everything you need to stay ahead of the curve. Whether you're
                        managing risk with sophisticated features like stop-loss orders or deepening your knowledge with
                        expert insights and educational resources, our platform ensures you have the resources to trade
                        efficiently and effectively. With seamless execution, low fees, and powerful analytics, you’re
                        equipped to navigate the markets with precision and confidence
                    </p>
                </div>
                <div class="vid-side">
                    <video muted playsinline autoplay loop>
                        <source src="assets/play_720p2.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            </div>
        </section>
        <section class="p-home-m-seoblog p-home__section page__container blue-bg">
            <div class="p-home-m-seoblog__head-wrap">
                <div class="p-home-m-seoblog__head-text-wrap">
                    <h2 class="com-c-title p-home-m-seoblog__title" data-trans="seoblog_title">Mirror Trading</h2>
                </div>
            </div>
            <div class="mirror-trade-sec">
                <img src="assets/app-men.png" class="fadein" style="width: 80%;margin-top: 60px;" />
                <div class="p-home-m-seoblog__list-wrap">
                    <ul class="p-home-m-seoblog__list" style="padding: 0;grid:unset;grid-template-columns:repeat(2, 1fr)">
                        <li class="p-home-m-seoblog__link fadein" style="border-bottom:5px solid rgb(70, 123, 255)"><a
                                href="option-trading" class="p-home-m-seoblog__link-card">
                                <div class="p-home-m-seoblog__link-card-img-wrap">
                                    <div class="p-home-m-seoblog__link-card-title-wrap"><span
                                            class="p-home-m-seoblog__link-card-title fade-text">Copy Option Trading </span>
                                        <br />
                                        <br />
                                        <p class="p-home-m-seo-become-a-trader__item-text fade-text">
                                            Copy trading is a type of trading where you copy the trades performed by
                                            another, more experienced trader. It can be manual, semi-automatic or fully
                                            automatic.
                                        </p>
                                    </div>
                            </a></li>
                        <li class="p-home-m-seoblog__link fadein" style="border-bottom:5px solid rgb(33, 203, 128)"><a
                                href="advance-trading" class="p-home-m-seoblog__link-card">
                                <div class="p-home-m-seoblog__link-card-title-wrap"><span
                                        class="p-home-m-seoblog__link-card-title fade-text">Advance Trading
                                    </span>
                                    <br />
                                    <br />
                                    <p class="p-home-m-seo-become-a-trader__item-text fade-text">
                                        Offers a high degree of control and customization. Ideal for those who want to
                                        manually
                                        replicate trading strategies.Involves manually copying trades from a master account
                                        to
                                        one or more follower accounts.

                                    </p>
                                </div>
                            </a></li>
                    </ul>
                </div>
            </div>
            <div class="mirror-trade-sec">
                <div class="p-home-m-seoblog__list-wrap">
                    <ul class="p-home-m-seoblog__list" style="padding: 0;grid:unset;grid-template-columns:repeat(2, 1fr)">
                        <li class="p-home-m-seoblog__link fadein" style="border-bottom:5px solid rgb(70, 123, 255)"><a
                                href="option-trading" class="p-home-m-seoblog__link-card">
                                <div class="p-home-m-seoblog__link-card-img-wrap">
                                    <div class="p-home-m-seoblog__link-card-title-wrap"><span
                                            class="p-home-m-seoblog__link-card-title fade-text">Copy Option Trading </span>
                                        <br />
                                        <br />
                                        <p class="p-home-m-seo-become-a-trader__item-text fade-text">
                                            Copy trading is a type of trading where you copy the trades performed by
                                            another, more experienced trader. It can be manual, semi-automatic or fully
                                            automatic.
                                        </p>
                                    </div>
                            </a></li>
                        <li class="p-home-m-seoblog__link fadein" style="border-bottom:5px solid rgb(33, 203, 128)"><a
                                href="advance-trading" class="p-home-m-seoblog__link-card">
                                <div class="p-home-m-seoblog__link-card-title-wrap"><span
                                        class="p-home-m-seoblog__link-card-title fade-text">Advance Trading
                                    </span>
                                    <br />
                                    <br />
                                    <p class="p-home-m-seo-become-a-trader__item-text fade-text">
                                        Offers a high degree of control and customization. Ideal for those who want to
                                        manually
                                        replicate trading strategies.Involves manually copying trades from a master account
                                        to
                                        one or more follower accounts.

                                    </p>
                                </div>
                            </a></li>
                    </ul>
                </div>
                <img src="assets/Contivio-Integration-Hero.png" class="fadein"
                    style="width: 80%;margin-top: 70px;margin-left: 20px;" />
            </div>

        </section>
        <section class="fadein">
            <div class="white-patch">
                <div class="w-p-text">
                    <h2>Great Investment requires great tools</h2>
                    <p>The right tools enable informed decision-making, efficient management, and optimal execution of
                        strategies. Whether it’s advanced data analytics software, powerful financial modeling tools, or
                        robust platforms for trading and tracking portfolios, these resources empower investors to make
                        smarter choices. With the ever-increasing complexity of global markets and the constant flow of new
                        information, the right tools help investors navigate uncertainty, assess risks, and capitalize on
                        opportunities.</p>
                </div>
                <video src="assets/play_720p.mp4" style="width: 600px" muted autoplay playsinline loop></video>
            </div>
        </section>
        <section class="p-home-m-seoblog p-home__section page__container">
            <div class="p-home-m-seoblog__head-wrap">
                <div class="p-home-m-seoblog__head-text-wrap">
                    <h2 class="com-c-title p-home-m-seoblog__title" style="color:#0b111d ">Stocks</h2>
                    <!-- <p class="com-c-description p-home-m-seoblog__desc" data-trans="seoblog_desc">All you need to become a
                                                                                                                                                                                                                                                                                                                                      trading guru gathered in one place: education, analytics, video lessons,<br /> trading tips, market
                                                                                                                                                                                                                                                                                                                                      news, and so much more!</p> -->
                </div>
            </div>
            <div class="p-home-m-seoblog__list-wrap">
                <ul class="p-home-m-seoblog__list" style="padding: 0;">
                    <li class="p-home-m-seoblog__link fadein" style="background: #0b111d"><a href="swing-trading"
                            class="p-home-m-seoblog__link-card">
                            <div class="p-home-m-seoblog__link-card-img-wrap">
                                <div class="p-home-m-seoblog__link-card-title-wrap"><span
                                        class="p-home-m-seoblog__link-card-title">Swing Trading <br /> Swing trading is a
                                        style of trading that attempts to capture short- to medium-term gains in a stock (or
                                        any financial instrument) over a period of a few days to several weeks. Swing
                                        traders primarily use technical analysis to look for trading opportunities.</span>
                                </div>
                        </a></li>
                    <li class="p-home-m-seoblog__link fadein" style="background: #0b111d"><a href="futures"
                            class="p-home-m-seoblog__link-card">
                            <div class="p-home-m-seoblog__link-card-title-wrap"><span
                                    class="p-home-m-seoblog__link-card-title">Futures <br />
                                    Futures contracts also exist for bonds and even bitcoin. Some traders like trading
                                    futures because they can take a substantial position (the amount invested) while putting
                                    up a relatively small amount of cash. That gives them greater potential for leverage
                                    than just owning the securities directly.
                                </span></div>
                        </a></li>
                    <li class="p-home-m-seoblog__link fadein" style="background: #0b111d"><a href="option-trading"
                            class="p-home-m-seoblog__link-card">
                            <div class="p-home-m-seoblog__link-card-title-wrap"><span
                                    class="p-home-m-seoblog__link-card-title">Options <br />
                                    Buying stocks and holding on to them with a view to making long term gains is after all,
                                    one of the more common investment strategies. It's also a perfectly sensible to way
                                    invest, providing you have some idea about which stocks
                                </span></div>
                        </a></li>
                    <li class="p-home-m-seoblog__link fadein" style="background: #0b111d"><a href="#"
                            class="p-home-m-seoblog__link-card">
                            <div class="p-home-m-seoblog__link-card-img-wrap">
                                <div class="p-home-m-seoblog__link-card-title-wrap"><span
                                        class="p-home-m-seoblog__link-card-title">Oil and Gas <br />
                                        Oil and gas trading involves buying and selling energy commodities such as crude
                                        oil, natural gas, and refined products.
                                        With <?php echo $sitename; ?>, you can access global energy markets, benefit from
                                        price volatility, and diversify your portfolio.
                                    </span>
                        </a></li>
                </ul>
            </div>
        </section>
        <section class="p-home-m-seodevices p-home__section fadein blue-bg">
            <div class="page__container">
                <div class="p-home-m-seodevices__head-wrap">
                    <div class="p-home-m-seodevices__head-text-wrap">
                        <h2 class="com-c-title p-home-m-seodevices__title" data-trans="seodevices_title">Trade on any
                            device
                        </h2>
                        <p class="com-c-description p-home-m-seodevices__desc" data-trans="seodevices_desc">Achieve your
                            financial ambitions on any device, anywhere, anytime</p>
                    </div>
                </div>
                <div class="milk videoContainer-z5YSpCnx mide" style="height: 700px">
                    <div class="videoSizer-z5YSpCnx">
                        <video class="video-z5YSpCnx" autoplay="" loop="" muted="">
                            <source src="assets/chart.c1cfe204b1c203ff7dd2.webm"
                                type="video/mp4;codecs=hvc1.1.0.L150.b0">
                        </video>
                    </div>
                </div>
            </div>
        </section>
        <section class="section-space-sm-y position-relative z-1 blue-bg">
            <div class="page_container">
                <h2 class="mb-0 clr-neutral-90 text-center animate-line-3d" style="margin: 30px 0;"> Open
                    an
                    account in 4 simple steps </h2>
            </div>
            <div class="page__container">
                <div class="row g-4 justify-content-center reg_steps">
                    <div class="gradient-card-reg-step top-shadow px-6 py-10 rounded-3 d-flex gap-5 flex-column justify-content-between h-100 fadein_bottom_20"
                        style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); opacity: 1; border-radius: 8px;padding: 2.5rem 1.5rem;">
                        <h1 class="clr-secondary-key">1</h1>
                        <div class="d-flex flex-column gap-3">
                            <h6 class="mb-0 clr-neutral-90 fs-18 reveal-text" style=""> Register </h6>
                            <p class="mb-0 clr-neutral-80 fs-14 reveal-text" style=""> Select your preferred
                                account type
                                and swiftly complete our secure registration form.</p>
                        </div>
                    </div>
                    <div class="gradient-card-reg-step top-shadow px-6 py-10 rounded-3 d-flex gap-5 flex-column justify-content-between h-100 fadein_bottom_20"
                        style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); opacity: 1; border-radius: 8px;padding: 2.5rem 1.5rem;">
                        <h1 class="clr-secondary-key">2</h1>
                        <div class="d-flex flex-column gap-3">
                            <h6 class="mb-0 clr-neutral-90 fs-18 reveal-text" style=""> Verify Account </h6>
                            <p class="mb-0 clr-neutral-80 fs-14 reveal-text" style=""> Utilize our digital
                                onboarding system
                                for swift verification. </p>
                        </div>
                    </div>
                    <div class="gradient-card-reg-step top-shadow px-6 py-10 rounded-3 d-flex gap-5 flex-column justify-content-between h-100 fadein_bottom_20"
                        style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); opacity: 1; border-radius: 8px;padding: 2.5rem 1.5rem;">
                        <h1 class="clr-secondary-key">3</h1>
                        <div class="d-flex flex-column gap-3">
                            <h6 class="mb-0 clr-neutral-90 fs-18 reveal-text" style=""> Fund Account </h6>
                            <p class="mb-0 clr-neutral-80 fs-14 reveal-text" style=""> Deposit funds into your
                                trading
                                account through an extensive array of funding methods. </p>
                        </div>
                    </div>
                    <div class="gradient-card-reg-step top-shadow px-6 py-10 rounded-3 d-flex gap-5 flex-column justify-content-between h-100 fadein_bottom_20"
                        style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); opacity: 1; border-radius: 8px;padding: 2.5rem 1.5rem;">
                        <h1 class="clr-secondary-key">4</h1>
                        <div class="d-flex flex-column gap-3">
                            <h6 class="mb-0 clr-neutral-90 fs-18 reveal-text" style=""> Copy Traders </h6>
                            <p class="mb-0 clr-neutral-80 fs-14 reveal-text" style=""> Choose a plan, start
                                copying top
                                traders while they trade. </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="fadein">
            <div style="position: relative">
                <h2 style="position: absolute;z-index: 2;width: 50%;padding: 20px">Comprehensive Risk Management Tools</h2>
                <p style="position: absolute;z-index: 2;font-size: 18px;width: 50%;padding: 20px;top: 40%;">Protect your
                    capital with advanced risk management features, including stop-loss orders, trailing stops, and position
                    sizing calculators. Stay in control, even in volatile markets.</p>
                <img src="assets/581f7e788ef1c08a97cc90c69e385468.jpg"
                    style="border-top: 15px solid #abedfff7;border-bottom: 15px solid #abedfff7;" />
            </div>
        </section>
        <section>
            <div class="page__container">
                <div class="p-home-m-seodevices__head-wrap">
                    <div class="p-home-m-seodevices__head-text-wrap">
                        <h2 class="com-c-title p-home-m-seodevices__title" style="margin: 30px 0;">Our Trading
                            Assets
                        </h2>
                    </div>
                </div>
            </div>
            <div class="page__container">
                <div class="trades_type fadein">
                    <div class="trade_intro">
                        <div class="trade_intro_inner d-flex flex-column flex-sm-row flex-md-column flex-xxl-row gap-6 gradient-card top-shadow rounded-3 p-4 p-xl-5 p-xxl-6 fadeIn_bottom"
                            style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); opacity: 1;">
                            <div class="rounded-3 overflow-hidden flex-shrink-0">
                                <img src="assets/Group_2793.png" width="150" alt="image" class="img-fluid">
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="mb-2 title">
                                    <a href="#" class="link d-block clr-neutral-90 :clr-primary-key">Futures
                                    </a>
                                </h5>
                                <p class="mb-5 clr-neutral-80 fs-14">Futures represent a highly sought-after
                                    category of CFDs. PrimaTrades presents a diverse selection of Futures
                                    from global markets, such as the ICE Dollar Index and CBOE VIX Index. Online
                                    Futures-based CFDs are available exclusively on PrimaTrades's MetaTrader
                                    4 Platform.</p>
                            </div>
                        </div>
                    </div>
                    <div class="trade_details">
                        <div class="trade_details_inner d-flex flex-column flex-sm-row flex-md-column flex-xxl-row gap-6 gradient-card top-shadow rounded-3 p-4 p-xl-5 p-xxl-6 fadeIn_bottom"
                            style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); opacity: 1;">
                            <div class="flex-grow-1">
                                <h5 class="mb-2">
                                    <a href="#" class="link d-block clr-neutral-90 :clr-primary-key">
                                        Futures
                                        Markets
                                    </a>
                                </h5>
                                <p class="mb-5 clr-neutral-80 fs-14">
                                </p>
                                <ul class="list gap-4 mt-8">
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">4 Global
                                                Futures available to trade</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">No
                                                commissions</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">Up to 1:200
                                                leverage</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">Deep
                                                Liquidity</span>
                                        </div>
                                    </li>
                                </ul>
                                <p></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="trades_type fadein">
                    <div class="trade_details">
                        <div class="trade_details_inner d-flex flex-column flex-sm-row flex-md-column flex-xxl-row gap-6 gradient-card top-shadow rounded-3 p-4 p-xl-5 p-xxl-6 fadeIn_bottom"
                            style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); opacity: 1;">
                            <div class="flex-grow-1">
                                <h5 class="mb-2">
                                    <a href="#" class="link d-block clr-neutral-90 :clr-primary-key">
                                        Stocks
                                        Markets
                                    </a>
                                </h5>
                                <p class="mb-5 clr-neutral-80 fs-14">
                                </p>
                                <ul class="list gap-4 mt-8">
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">+2100 stocks
                                                from ASX, Nasdaq &amp; NYSE</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">Earn
                                                dividends</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">MT5</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">Up to 1:20
                                                leverage</span>
                                        </div>
                                    </li>
                                </ul>
                                <p></p>
                            </div>
                        </div>
                    </div>
                    <div class="trade_intro">
                        <div class="trade_intro_inner d-flex flex-column flex-sm-row flex-md-column flex-xxl-row gap-6 gradient-card top-shadow rounded-3 p-4 p-xl-5 p-xxl-6 fadeIn_bottom"
                            style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); opacity: 1;">
                            <div class="rounded-3 overflow-hidden flex-shrink-0">
                                <img src="assets/Group_215.png" width="150" alt="image" class="img-fluid">
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="mb-2">
                                    <a href="#" class="link d-block clr-neutral-90 :clr-primary-key">Stocks
                                        CFD
                                    </a>
                                </h5>
                                <p class="mb-5 clr-neutral-80 fs-14">Explore a comprehensive array of more than
                                    2100 large-cap Stocks CFDs spanning the ASX, NYSE, and NASDAQ exchanges.
                                    We've curated a selection of the globe's most renowned companies to provide
                                    you with optimal trading prospects.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="trades_type fadein">
                    <div class="trade_intro">
                        <div class="trade_intro_inner d-flex flex-column flex-sm-row flex-md-column flex-xxl-row gap-6 gradient-card top-shadow rounded-3 p-4 p-xl-5 p-xxl-6 fadeIn_bottom"
                            style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); opacity: 1;">
                            <div class="rounded-3 overflow-hidden flex-shrink-0">
                                <img src="assets/crypto.png" width="100px" alt="image" class="img-fluid">
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="mb-2">
                                    <a href="#" class="link d-block clr-neutral-90 :clr-primary-key">Cryptocurrency
                                        CFD
                                    </a>
                                </h5>
                                <p class="mb-5 clr-neutral-80 fs-14">Participate in both long and short
                                    positions across our extensive selection of the world's largest and most
                                    widely traded Cryptocurrencies. Engage in trading against fellow retail
                                    traders every day of the week, where price fluctuations are predominantly
                                    influenced by fear, greed, news, and prevailing sentiment. Benefit from
                                    trading with leverage of up to 1:200 and mitigate Cryptocurrency Exchange
                                    risk by trading with an FSA-regulated CFD Provider.</p>
                            </div>
                        </div>
                    </div>
                    <div class="trade_details">
                        <div class="trade_details_inner d-flex flex-column flex-sm-row flex-md-column flex-xxl-row gap-6 gradient-card top-shadow rounded-3 p-4 p-xl-5 p-xxl-6 fadeIn_bottom"
                            style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); opacity: 1;">
                            <div class="flex-grow-1">
                                <h5 class="mb-2">
                                    <a href="#" class="link d-block clr-neutral-90 :clr-primary-key">
                                        Cryptocurrency
                                        Markets
                                    </a>
                                </h5>
                                <p class="mb-5 clr-neutral-80 fs-14">
                                </p>
                                <ul class="list gap-4 mt-8">
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">57 of the most
                                                popular Cryptocurrency</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">Trade the
                                                market 7 days a week</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">Long or
                                                short</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">1:200 Leverage
                                                MetaTrader4/MT5
                                                1:5 Leverage</span>
                                        </div>
                                    </li>
                                </ul>
                                <p></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="trades_type fadein">
                    <div class="trade_details">
                        <div class="trade_details_inner d-flex flex-column flex-sm-row flex-md-column flex-xxl-row gap-6 gradient-card top-shadow rounded-3 p-4 p-xl-5 p-xxl-6 fadeIn_bottom"
                            style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); opacity: 1;">
                            <div class="flex-grow-1">
                                <h5 class="mb-2">
                                    <a href="#" class="link d-block clr-neutral-90 :clr-primary-key">
                                        Commodities
                                        Markets
                                    </a>
                                </h5>
                                <p class="mb-5 clr-neutral-80 fs-14">
                                </p>
                                <ul class="list gap-4 mt-8">
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">Over 20 CFDs
                                                on
                                                Commodities to trade</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">Energy,
                                                agriculture and metals</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">Spot and
                                                Futures CFDs</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">Up to 1:1000
                                                leverage</span>
                                        </div>
                                    </li>
                                </ul>
                                <p></p>
                            </div>
                        </div>
                    </div>
                    <div class="trade_intro">
                        <div class="trade_intro_inner d-flex flex-column flex-sm-row flex-md-column flex-xxl-row gap-6 gradient-card top-shadow rounded-3 p-4 p-xl-5 p-xxl-6 fadeIn_bottom"
                            style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); opacity: 1;">
                            <div class="rounded-3 overflow-hidden flex-shrink-0">
                                <img src="assets/Mask_Group_136.png" width="150" alt="image" class="img-fluid">
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="mb-2">
                                    <a href="#" class="link d-block clr-neutral-90 :clr-primary-key">Commodities
                                        CFD
                                    </a>
                                </h5>
                                <p class="mb-5 clr-neutral-80 fs-14">Engage in trading energy, agriculture, and
                                    metals products akin to currency pairs against the USD or as Futures CFDs.
                                    We've merged tight pricing with adaptable lot sizes ranging from 10 cents
                                    per point, providing you with a single, potent product.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="trades_type fadein">
                    <div class="trade_intro">
                        <div class="trade_intro_inner d-flex flex-column flex-sm-row flex-md-column flex-xxl-row gap-6 gradient-card top-shadow rounded-3 p-4 p-xl-5 p-xxl-6 fadeIn_bottom"
                            style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); opacity: 1;">
                            <div class="rounded-3 overflow-hidden flex-shrink-0">
                                <img src="assets/Group_2648.png" width="150" alt="image" class="img-fluid">
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="mb-2">
                                    <a href="#" class="link d-block clr-neutral-90 :clr-primary-key">Bonds
                                        CFD
                                    </a>
                                </h5>
                                <p class="mb-5 clr-neutral-80 fs-14">Bonds provide traders with a chance to
                                    speculate on interest rates and global risk sentiment, while also offering a
                                    hedge against equities exposure and an avenue to diversify their strategy.
                                    Select from a variety of Bonds issued by governments worldwide, including
                                    those from Japan, Europe, the U.K., and the U.S.</p>
                            </div>
                        </div>
                    </div>
                    <div class="trade_details">
                        <div class="trade_details_inner d-flex flex-column flex-sm-row flex-md-column flex-xxl-row gap-6 gradient-card top-shadow rounded-3 p-4 p-xl-5 p-xxl-6 fadeIn_bottom"
                            style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); opacity: 1;">
                            <div class="flex-grow-1">
                                <h5 class="mb-2">
                                    <a href="#" class="link d-block clr-neutral-90 :clr-primary-key">
                                        Bonds
                                        Markets
                                    </a>
                                </h5>
                                <p class="mb-5 clr-neutral-80 fs-14">
                                </p>
                                <ul class="list gap-4 mt-8">
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">Over 9 Bonds
                                                available to trade</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">No
                                                commissions</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">Up to 1:200
                                                leverage</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">Deep
                                                Liquidity</span>
                                        </div>
                                    </li>
                                </ul>
                                <p></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="trades_type fadein">
                    <div class="trade_details">
                        <div class="trade_details_inner d-flex flex-column flex-sm-row flex-md-column flex-xxl-row gap-6 gradient-card top-shadow rounded-3 p-4 p-xl-5 p-xxl-6 fadeIn_bottom"
                            style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); opacity: 1;">
                            <div class="flex-grow-1">
                                <h5 class="mb-2">
                                    <a href="#" class="link d-block clr-neutral-90 :clr-primary-key">
                                        Commodities
                                        Markets
                                    </a>
                                </h5>
                                <p class="mb-5 clr-neutral-80 fs-14">
                                </p>
                                <ul class="list gap-4 mt-8">
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">61 currency
                                                pairs</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">Tight spreads
                                                from 0.0 pips</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">Up to 1:1000
                                                leverage</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">Deep
                                                liquidity</span>
                                        </div>
                                    </li>
                                </ul>
                                <p></p>
                            </div>
                        </div>
                    </div>
                    <div class="trade_intro">
                        <div class="trade_intro_inner d-flex flex-column flex-sm-row flex-md-column flex-xxl-row gap-6 gradient-card top-shadow rounded-3 p-4 p-xl-5 p-xxl-6 fadeIn_bottom"
                            style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); opacity: 1;">
                            <img src="assets/forex.png" width="100px" alt="image" class="img-fluid">
                            <div class="flex-grow-1">
                                <h5 class="mb-2">
                                    <a href="#" class="link d-block clr-neutral-90 :clr-primary-key">Forex
                                        CFD
                                    </a>
                                </h5>
                                <p class="mb-5 clr-neutral-80 fs-14">The Forex market offers traders the chance
                                    to engage in trading activities 24 hours a day, 5 days a week, within the
                                    world's most liquid financial market. Traders can capitalize on
                                    exceptionally tight spreads, superior execution, and extensive liquidity
                                    across 61 currency pairs.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="trades_type fadein">
                    <div class="trade_intro">
                        <div class="trade_intro_inner d-flex flex-column flex-sm-row flex-md-column flex-xxl-row gap-6 gradient-card top-shadow rounded-3 p-4 p-xl-5 p-xxl-6 fadeIn_bottom"
                            style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); opacity: 1;">
                            <div class="rounded-3 overflow-hidden flex-shrink-0">
                                <img src="assets/indices.png" width="100px" alt="image" class="img-fluid">
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="mb-2">
                                    <a href="#" class="link d-block clr-neutral-90 :clr-primary-key">Indices
                                        CFD
                                    </a>
                                </h5>
                                <p class="mb-5 clr-neutral-80 fs-14">Access the world's largest equity markets
                                    through PrimaTrades's global Indices CFDs offering. With spreads starting
                                    from 0.4 points on 25 Indices, traders can adopt a broader perspective on
                                    equities markets while benefiting from commission-free and 24/5 trading
                                    availability across major markets.</p>
                            </div>
                        </div>
                    </div>
                    <div class="trade_details">
                        <div class="trade_details_inner d-flex flex-column flex-sm-row flex-md-column flex-xxl-row gap-6 gradient-card top-shadow rounded-3 p-4 p-xl-5 p-xxl-6 fadeIn_bottom"
                            style="translate: none; rotate: none; scale: none; transform: translate(0px, 0px); opacity: 1;">
                            <div class="flex-grow-1">
                                <h5 class="mb-2">
                                    <a href="#" class="link d-block clr-neutral-90 :clr-primary-key">
                                        Bonds
                                        Markets
                                    </a>
                                </h5>
                                <p class="mb-5 clr-neutral-80 fs-14">
                                </p>
                                <ul class="list gap-4 mt-8">
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">25 Indices to
                                                trade from across the globe</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">Up to 1:200
                                                leverage</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">No
                                                commissions</span>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="d-flex align-items-center gap-3 item">
                                            <span class="d-block fs-14 clr-neutral-80 fw-medium">MT4,
                                                MetaTrader
                                                5</span>
                                        </div>
                                    </li>
                                </ul>
                                <p></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section>
            <div class="page__container" style="background: #0b111d; padding-top: 60px">
                <h2 class="com-c-title p-home-m-seodevices__title" style="margin-bottom: 36px">What we offer</h2>
                <div class="css-svs2l8">
                    <div class="css-ch64yh"><img alt="/assets/products_futures.svg" loading="lazy" width="124"
                            height="124" decoding="async" data-nimg="1" src="assets/products_futures.svg"
                            style="color: transparent;">
                        <h3 class="MuiTypography-root MuiTypography-body1 css-w3sjq8">Futures</h3>
                        <h4 class="MuiTypography-root MuiTypography-body1 css-cajgdv">
                            <p>We offer a range of futures trading opportunities for those looking to take advantage of
                                market volatility. Futures allow traders to agree to buy or sell an asset at a predetermined
                                price at a specified time in the future. This enables participants to speculate on price
                                movements, hedge their positions, and manage risk more effectively. Whether you’re new to
                                futures or an experienced trader, our platform provides the tools, resources, and education
                                you need to navigate these markets confidently.
                            </p>
                        </h4>
                    </div>
                    <div class="css-ch64yh"><img alt="/assets/products_copy.svg" loading="lazy" width="124"
                            height="124" decoding="async" data-nimg="1" src="assets/products_copy.svg"
                            style="color: transparent;">
                        <h3 class="MuiTypography-root MuiTypography-body1 css-w3sjq8">Copy Trading</h3>
                        <h4 class="MuiTypography-root MuiTypography-body1 css-cajgdv">
                            <p>Copy trading is a powerful feature that allows you to automatically copy the trades of
                                experienced traders. If you’re new to crypto or don’t have the time to monitor markets, you
                                can choose professional traders whose strategies align with your investment goals. Once you
                                select a trader to copy, their trades are replicated in your account in real-time, so you
                                can potentially benefit from their expertise without needing to actively manage your
                                investments.</p>
                        </h4>
                    </div>
                    <div class="css-ch64yh"><img alt="/assets/products_staking.svg" loading="lazy" width="124"
                            height="124" decoding="async" data-nimg="1" src="assets/products_staking.svg"
                            style="color: transparent;">
                        <h3 class="MuiTypography-root MuiTypography-body1 css-w3sjq8">Staking</h3>
                        <h4 class="MuiTypography-root MuiTypography-body1 css-cajgdv">
                            <p>Staking is a way to earn rewards by participating in the validation process of a blockchain
                                network. By staking your cryptocurrency, you contribute to the security and decentralization
                                of the network while earning passive income in the form of additional tokens. We offer a
                                variety of staking options across different blockchain platforms, allowing you to grow your
                                holdings while helping to support the networks you believe in.</p>
                        </h4>
                    </div>
                    <div class="css-ch64yh"><img alt="/assets/products_alerts.svg" loading="lazy" width="124"
                            height="124" decoding="async" data-nimg="1" src="assets/products_alerts.svg"
                            style="color: transparent;">
                        <h3 class="MuiTypography-root MuiTypography-body1 css-w3sjq8">Decentralized Finance</h3>
                        <h4 class="MuiTypography-root MuiTypography-body1 css-cajgdv">
                            <p>Decentralized Finance, or DeFi, is a revolutionary approach to traditional financial
                                services, allowing you to borrow, lend, trade, and earn interest on your crypto assets
                                without the need for banks or centralized intermediaries. With DeFi, you can access a range
                                of services like liquidity pools, yield farming, decentralized exchanges (DEXs), and
                                more—all directly on the blockchain. We provide easy-to-use tools and tutorials to help you
                                navigate this rapidly growing ecosystem and take full advantage of its benefits, such as
                                increased privacy, control over your assets, and potentially higher returns.

                            </p>
                        </h4>
                    </div>
                    <div class="css-ch64yh"><img alt="/assets/products_crypto.svg" loading="lazy" width="124"
                            height="124" decoding="async" data-nimg="1" src="assets/products_crypto.svg"
                            style="color: transparent;">
                        <h3 class="MuiTypography-root MuiTypography-body1 css-w3sjq8">Buy Crypto</h3>
                        <h4 class="MuiTypography-root MuiTypography-body1 css-cajgdv">
                            <p>We provide access to a wide range of cryptocurrencies, from well-established coins like
                                Bitcoin and Ethereum to up-and-coming altcoins. Whether you’re looking to buy, sell, or
                                trade, we offer a secure and user-friendly platform to manage your digital assets. Our
                                crypto services also include portfolio tracking, market insights, and educational resources
                                to help you stay informed and make smarter decisions in the ever-evolving world of digital
                                currencies.</p>
                        </h4>
                    </div>
                    <div class="css-ch64yh"><img alt="/assets/products_mobile.svg" loading="lazy" width="124"
                            height="124" decoding="async" data-nimg="1" src="assets/products_mobile.svg"
                            style="color: transparent;">
                        <h3 class="MuiTypography-root MuiTypography-body1 css-w3sjq8">Asset secuirty</h3>
                        <h4 class="MuiTypography-root MuiTypography-body1 css-cajgdv">
                            <p>Security is our top priority. We use state-of-the-art encryption and multi-factor
                                authentication to safeguard your assets. Our platform also employs cold storage solutions
                                for long-term crypto storage, ensuring that the majority of funds remain offline and away
                                from potential cyber threats. Additionally, we monitor accounts for suspicious activity and
                                provide insurance options for added peace of mind, so you can trade with confidence knowing
                                your assets are protected.

                            </p>
                        </h4>
                    </div>
                </div>
            </div>
        </section>
        <section class="p-home-m-seo-for-everyone p-home__section page__container">
            <h2 class="com-c-title p-home-m-seo-for-everyone__title" data-trans="seo_for_everyone_title">Find Yourself
                on <?php echo $sitename; ?></h2>
            <div class="p-home-m-seo-for-everyone__list-wrap">
                <ul style="display: flex;padding:0;flex-wrap: wrap;">
                    <div style="width: 50%;">
                        <li class="p-home-m-seo-for-everyone__item fadein"
                            style="margin-right: 10px;margin-bottom:15px;background-image: url('assets/social-bg.jpg') !important">
                            <h3 class="p-home-m-seo-for-everyone__item-head">Clear Investment Processes</h3>
                            <p class="p-home-m-seo-for-everyone__item-list" style="padding: 0;">
                                Our transparent investment processes detail how each investment team identifies and
                                implements investment opportunities and the risk/return profile to be expected. We believe
                                that strict adherence to these guidelines is one of the most effective forms of risk
                                management.
                            </p>
                        </li>
                    </div>
                    <div style="width: 50%;">
                        <li class="p-home-m-seo-for-everyone__item fadein"
                            style="margin-left: 10px;margin-bottom:15px;background-image: url('assets/chat-bg.jpg') !important">
                            <h3 class="p-home-m-seo-for-everyone__item-head" style="color: #000">ESG Integration</h3>
                            <p class="p-home-m-seo-for-everyone__item-list" style="padding: 0;color: #000">
                                As a signatory of the United Nations-supported Principles for Responsible Investment (UN
                                PRI) initiative, we're committed to investing responsibly and supported by a global team of
                                dedicated ESG specialists whose recommendations help shape the investment process.
                            </p>
                        </li>
                    </div>
                    <div style="width: 50%;">
                        <li class="p-home-m-seo-for-everyone__item fadein"
                            style="margin-right: 10px;margin-bottom:15px;background-image: url('assets/social-bg.jpg') !important">
                            <h3 class="p-home-m-seo-for-everyone__item-head">Robust Oversight</h3>
                            <p class="p-home-m-seo-for-everyone__item-list" style="padding: 0;">
                                Portfolio risk management is supplemented by our independent risk and quantitative analytics
                                team—which partners with investment teams to measure behavioral biases and other risks but
                                reports to senior investment management—and an operational risk management function that
                                assesses risk across the complex.
                            </p>
                        </li>
                    </div>
                    <div style="width: 50%;">
                        <li class="p-home-m-seo-for-everyone__item fadein"
                            style="margin-left: 10px;margin-bottom:15px;background-image: url('assets/chat-bg.jpg') !important">
                            <h3 class="p-home-m-seo-for-everyone__item-head" style="color: #000">High-Conviction,
                                Risk-Aware Portfolios</h3>
                            <p class="p-home-m-seo-for-everyone__item-list" style="padding: 0;color: #000">
                                Our focus on proprietary, security-level research allows us to build high-conviction,
                                differentiated portfolios. Our risk management processes provide valuable insight to help
                                our teams understand potential outcomes.
                            </p>
                        </li>
                    </div>
                </ul>
            </div>
        </section>

        <section class="p-home-m-seo-become-a-trader p-home__section p-home-m-seo-become-a-trader--ltr blue-bg">
            <div class="page__container">
                <div class="p-home-m-seo-become-a-trader__content-wrap">
                    <h2 class="com-c-title p-home-m-seo-become-a-trader__title" data-trans="become_a_trader_title">Start
                        Your Trading Journey with <?php echo $sitename; ?></h2>
                    <div class="p-home-m-seo-become-a-trader__content">
                        <div class="p-home-m-seo-become-a-trader__item-wrap fadein" style="height: 500px;">
                            <div class="p-home-m-seo-become-a-trader__item-wrap-mask">
                                <div class="p-home-m-seo-become-a-trader__item-wrap-content">
                                    <h2 class="com-c-title p-home-m-seo-become-a-trader__item-head"
                                        data-trans="become_a_trader_item_2_head">Build Your Success on a Trusted Trading
                                        Platform</h2>
                                    <p class="p-home-m-seo-become-a-trader__item-text"
                                        data-trans="become_a_trader_item_2_text_1">
                                        For traders, achieving success starts with a secure and dependable platform.
                                        Protecting your funds and trading in a safe environment are essential for peace of
                                        mind and long-term growth. New traders often compare various online trading
                                        platforms to find the best fit.
                                    </p>
                                    <p class="p-home-m-seo-become-a-trader__item-text"
                                        data-trans="become_a_trader_item_2_text_2">
                                        The most successful platforms are recognized for their global reputation, consistent
                                        reliability, dedicated support, and innovative trading features. <?php echo $sitename; ?>
                                         brings all these advantages together, offering an award-winning broker and
                                        electronic trading platform you can trust.
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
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