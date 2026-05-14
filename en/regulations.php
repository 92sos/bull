<?php include_once 'including/head.php'; ?>
  
  
                    <style>
        .regulation-tab-list {
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-pack: center;
            -ms-flex-pack: center;
            justify-content: center;
            -ms-flex-wrap: wrap;
            flex-wrap: wrap;
        }

        .regulation-tab-list {
            margin-left: 4rem;
            margin-right: 4rem;
        }

        .regulation-tab-item {
            padding: 0.625rem 0.78125rem;
        }

        .regulation-tab-item button {
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: center;
            width: 9.375rem;
            height: 3.125rem;
            color: #272727;
            outline: none;
        }

        .regulation-tab-item button:hover {
            background-color: #e2e6ea;
            color: #000;
        }

        .regulation-tab-item button.active {
            background-color: #0d6efd;
            color: #fff;
            font-weight: bold;
        }

        .regulation-tab-item button {
            border: none;
            background-color: #efefef;
            border-radius: 1.875rem;
            padding-left: 0.4375rem;
            padding-right: 0.4375rem;
            -webkit-transition: background-color 200ms ease, color 200ms ease;
            transition: background-color 200ms ease, color 200ms ease;
            cursor: pointer;
        }

        .regulation-tab-item button>img {
            height: 2.5rem;
            width: 2.5rem;
        }

        .nav-tabs {
            display: flex;
            border-bottom: 2px solid #ddd;
        }

        .nav-link {
            padding: 10px 15px;
            cursor: pointer;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-bottom: none;
            margin-right: 2px;
            text-decoration: none;
        }

        .nav-link.active {
            background: #fff;
            font-weight: bold;
        }

        .tab-pane {
            display: none;
            padding: 15px;
        }

        .tab-pane.active {
            display: block;
        }
    </style>
    <section>
        <section class="containerV2 containerV2--full-width top-banner theme--grey">
            <div class="ant-row container" style="row-gap: 0px;">
                <div class="ant-col top-banner__content ant-col-xs-24 ant-col-md-12">
                    <h1 class="text-white">Regulations</h1>
                    <p class="text-white">We have a range of trading tools to help you manage your trading risk, improve your
                        trading
                        strategies and stay in the know.</p>
                </div>
            </div>
        </section>
    </section>
    <article class="article-layout__container">
        <div class="ant-row ant-row-space-between" style="row-gap: 0px;">
            <div>
                <section class="lead-content mt-5 page__container">
                    <nav>
                        <div class="nav nav-tabs mb-3" id="nav-tab" role="tablist">
                            <div class="regulation-tab-list">
                                <div class="regulation-tab-item">
                                    <button id="nav-SEC-tab" data-bs-toggle="tab" data-bs-target="#nav-SEC" class="active">
                                        <img src="assets/us.png" srcset="/assets/us.png 1x, /assets/us@2x.png 2x"
                                            alt="MEX AUSTRALIA (MEX EXCHANGE)">
                                        <span>SEC</span>
                                    </button>
                                </div>
                                <div class="regulation-tab-item">
                                    <button id="nav-ASIC-tab" data-bs-toggle="tab" data-bs-target="#nav-ASIC">
                                        <img src="assets/au.png" srcset="/assets/au.png 1x, /assets/au@2x.png 2x"
                                            alt="MEX AUSTRALIA (MEX EXCHANGE)">
                                        <span>ASIC</span>
                                    </button>
                                </div>

                                <div class="regulation-tab-item">
                                    <button id="nav-AUSTRAC-tab" data-bs-toggle="tab" data-bs-target="#nav-AUSTRAC">
                                        <img src="assets/au.png" srcset="/assets/au.png 1x, /assets/au@2x.png 2x"
                                            alt="MEX DIGITAL PTY LTD (AUSTRALIA)">
                                        <span>AUSTRAC</span>
                                    </button>
                                </div>

                                <div class="regulation-tab-item">
                                    <button id="nav-BaFin-tab" data-bs-toggle="tab" data-bs-target="#nav-BaFin">
                                        <img src="assets/de.png" srcset="/assets/de.png 1x, /assets/de@2x.png 2x"
                                            alt="MEX ASSET MANAGEMENT (GERMANY)">
                                        <span>BaFin</span>
                                    </button>
                                </div>

                                <div class="regulation-tab-item">
                                    <button id="nav-CIMA-tab" data-bs-toggle="tab" data-bs-target="#nav-CIMA">
                                        <img src="assets/ky.png" srcset="/assets/ky.png 1x, /assets/ky@2x.png 2x"
                                            alt="MEX ATLANTIC CORPORATION">
                                        <span>CIMA</span>
                                    </button>
                                </div>

                                <div class="regulation-tab-item">
                                    <button id="nav-ESCA-tab" data-bs-toggle="tab" data-bs-target="#nav-ESCA">
                                        <img src="assets/ae.png" srcset="/assets/ae.png 1x, /assets/ae@2x.png 2x"
                                            alt="MEX GLOBAL FINANCIAL SERVICES LLC">
                                        <span>ESCA</span>
                                    </button>
                                </div>

                                <div class="regulation-tab-item">
                                    <button id="nav-FSC-tab" data-bs-toggle="tab" data-bs-target="#nav-FSC">
                                        <img src="assets/bvi.png" srcset="/assets/bvi.png 1x, /assets/bvi@2x.png 2x"
                                            alt="Oxtac Copy Trade FX INTERNATIONAL">
                                        <span>FSC</span>
                                    </button>
                                </div>

                                <div class="regulation-tab-item">
                                    <button id="nav-FMA-tab" data-bs-toggle="tab" data-bs-target="#nav-FMA">
                                        <img src="assets/at.png" srcset="/assets/at.png 1x, /assets/at@2x.png 2x"
                                            alt="MEX AUSTRIA">
                                        <span>FMA</span>
                                    </button>
                                </div>

                                <div class="regulation-tab-item">
                                    <button id="nav-MAS-tab" data-bs-toggle="tab" data-bs-target="#nav-MAS">
                                        <img src="assets/MS.png" srcset="/assets/MS.png 1x, /assets/MS@2x.png 2x"
                                            alt="MEX GLOBAL MARKETS PTE. LTD">
                                        <span>MAS</span>
                                    </button>
                                </div>

                                <div class="regulation-tab-item">
                                    <button id="nav-TFG-tab" data-bs-toggle="tab" data-bs-target="#nav-TFG">
                                        <img src="assets/cn.png" srcset="/assets/cn.png 1x, /assets/cn@2x.png 2x"
                                            alt="IKON FINANCIAL SERVICES CORPORATION LTD">
                                        <span>TFG</span>
                                    </button>
                                </div>

                                <div class="regulation-tab-item">
                                    <button id="nav-VFSC-tab" data-bs-toggle="tab" data-bs-target="#nav-VFSC">
                                        <img src="assets/vu.png" srcset="/assets/vu.png 1x, /assets/vu@2x.png 2x"
                                            alt="MEX PACIFIC">
                                        <span>VFSC</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </nav>


                    <div class="tab-content" id="nav-tabContent" style="display: block">
                        <div class="tab-pane fade active show" id="nav-SEC" role="tabpanel"
                            aria-labelledby="nav-ASIC-tab">
                            <h3 class="lead-content__header"><?php echo $sitename; ?> USA (<?php echo $sitename; ?>)
                            </h3>
                            <div class="lead-content__paragraph">
                                <p><?php echo $sitename; ?> is authorised and regulated by the Securities &
                                    Exchange
                                    Commission (“SEC”) with number 333-286021.</p>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="nav-ASIC" role="tabpanel" aria-labelledby="nav-ASIC-tab">
                            <h3 class="lead-content__header"><?php echo $sitename; ?> AUSTRALIA (<?php echo $sitename; ?>)
                            </h3>
                            <div class="lead-content__paragraph">
                                <p><?php echo $sitename; ?> is authorised and regulated by the Australian Securities &
                                    Investments
                                    Commission (“ASIC”) with AFSL number 416259.</p>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="nav-AUSTRAC" role="tabpanel" aria-labelledby="nav-AUSTRAC-tab">
                            <h3 class="lead-content__header"><?php echo $sitename; ?> DIGITAL PTY LTD (AUSTRALIA)</h3>
                            <div class="lead-content__paragraph">
                                <p><?php echo $sitename; ?> Digital Pty Ltd is licensed by ASIC as a Corporate Authorised
                                    Representative (AFS
                                    Representative Number 001285278) of <?php echo $sitename; ?> Australia Pty Ltd (AFSL
                                    416279)
                                    and
                                    is registered as a
                                    Digital Currency Exchange with AUSTRAC with Registration No. 100284469.</p>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="nav-BaFin" role="tabpanel" aria-labelledby="nav-BaFin-tab">
                            <h3 class="lead-content__header"><?php echo $sitename; ?> ASSET MANAGEMENT (GERMANY)</h3>
                            <div class="lead-content__paragraph">
                                <p><?php echo $sitename; ?> Asset Management GmbH is authorised and regulated by the German
                                    Federal
                                    Financial Supervisory
                                    Authority (“BaFin”) with license number HRB 73417.</p>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="nav-CIMA" role="tabpanel" aria-labelledby="nav-CIMA-tab">
                            <h3 class="lead-content__header"><?php echo $sitename; ?> ATLANTIC CORPORATION</h3>
                            <div class="lead-content__paragraph">
                                <p><?php echo $sitename; ?> Atlantic Corporation is authorised and regulated by the Cayman
                                    Islands Monetary Authority
                                    (“CIMA”) with license number 1811356.</p>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="nav-ESCA" role="tabpanel" aria-labelledby="nav-ESCA-tab">
                            <h3 class="lead-content__header"><?php echo $sitename; ?> GLOBAL FINANCIAL SERVICES LLC</h3>
                            <div class="lead-content__paragraph">
                                <p><?php echo $sitename; ?> Global Financial Services LLC of the UAE is regulated by the
                                    Securities and Commodities
                                    Authority of the UAE, as a Category 1 Trading Broker for Over-the-Counter Derivatives
                                    Contracts
                                    and Foreign Exchange Spot Markets, under ESCA license number 20200000088.</p>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="nav-FSC" role="tabpanel" aria-labelledby="nav-FSC-tab">
                            <h3 class="lead-content__header"><?php echo $sitename; ?> FX INTERNATIONAL</h3>
                            <div class="lead-content__paragraph">
                                <p><?php echo $sitename; ?> FX International Corporation is authorized and regulated by
                                    the
                                    Financial Services Commission of the British Virgin Islands (“FSC”) with license
                                    number
                                    SIBA/L/14/1098.</p>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="nav-FMA" role="tabpanel" aria-labelledby="nav-FMA-tab">
                            <h3 class="lead-content__header"><?php echo $sitename; ?> AUSTRIA</h3>
                            <div class="lead-content__paragraph">
                                <p><?php echo $sitename; ?> Asset Management GmbH-Austria branch is authorised and
                                    regulated by the Financial Markets
                                    Authority (“FMA”) with license number 491179z. </p>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="nav-MAS" role="tabpanel" aria-labelledby="nav-MAS-tab">
                            <h3 class="lead-content__header"><?php echo $sitename; ?> GLOBAL MARKETS PTE. LTD</h3>
                            <div class="lead-content__paragraph">
                                <p><?php echo $sitename; ?> Global Markets PTE. LTD. is authorised and regulated
                                    by the Monetary Authority of Singapore
                                    (“MAS”) with license number CMS101144.</p>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="nav-TFG" role="tabpanel" aria-labelledby="nav-TFG-tab">
                            <h3 class="lead-content__header">IKON FINANCIAL SERVICES CORPORATION LTD</h3>
                            <div class="lead-content__paragraph">
                                <p>Ikon Financial Services Corporation Ltd is regulated by the Tianjin
                                    Financial Government (“TFG”)
                                    under the registration number 120000400164019.</p>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="nav-VFSC" role="tabpanel" aria-labelledby="nav-VFSC-tab">
                            <h3 class="lead-content__header"><?php echo $sitename; ?> PACIFIC</h3>
                            <div class="lead-content__paragraph">
                                <p><?php echo $sitename; ?> Pacific (V) Ltd is authorised and regulated
                                    by the Vanuatu Financial Services Commission
                                    (“VFSC”) with license number 700497.</p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </article>
    <script>
        document.querySelectorAll('[data-bs-toggle="tab"]').forEach(tab => {
            tab.addEventListener('click', function(e) {
                e.preventDefault();

                // Remove active classes
                document.querySelectorAll('.regulation-tab-item button').forEach(link => link.classList.remove('active'));
                document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('active'));

                // Add active to clicked tab and corresponding pane
                this.classList.add('active');
                const target = document.querySelector(this.getAttribute('data-bs-target'));
                if (target) {
                    target.classList.add('active');
                }
            });
        });
    </script>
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