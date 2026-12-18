<?php get_header(); ?>

<!-- HERO -->
<section class="hero" id="home">
    <div class="container">
        <div class="hero-grid">
            <div class="hero-content">
                <div class="hero-eyebrow">
                    <span></span>UK Vehicle History
                </div>
                <h1>Know the record before you buy the car.</h1>
                <p class="hero-sub">MotorValidate turns a UK registration into one report for private buyers and independent dealers: identity, mileage, MOT, finance, theft and write-off markers.</p>

                <div class="reg-lookup">
                    <div class="reg-input-wrap">
                        <label>UK Registration</label>
                        <input type="text" placeholder="AB12 CDE" maxlength="8" aria-label="Vehicle registration number" autocomplete="off" spellcheck="false">
                    </div>
                    <button type="button" class="reg-lookup-btn">Check vehicle</button>
                </div>

                <div class="hero-meta">
                    <div class="hero-meta-item">
                        <strong><?php echo esc_html( vehicle_get_report_price() ); ?> once</strong>
                        No subscription
                    </div>
                    <div class="hero-meta-item">
                        <strong>PDF by email</strong>
                        Usually within 1 business day
                    </div>
                    <div class="hero-meta-item">
                        <strong>All UK marques</strong>
                        Current &amp; historic
                    </div>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-car-showcase">
                    <span class="hero-sample-tag">Sample result — for illustration</span>
                    <img src="<?php echo esc_url( VEHICLE_THEME_URI . '/assets/images/mini-cooper.jpg' ); ?>" alt="Vehicle inspection showcase" class="hero-showcase-img" loading="eager">

                    <div class="hero-info-card hero-info-card--warranty">
                        <div class="hero-info-card-icon hero-info-card-icon--green">
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><path d="M9 1.5l5.25 2.25v4.5c0 3.75-2.25 6.75-5.25 8.25-3-1.5-5.25-4.5-5.25-8.25v-4.5L9 1.5z" stroke="#2ecc87" stroke-width="1.5" fill="none"/><path d="M6.5 9l1.5 1.5 3.5-3.5" stroke="#2ecc87" stroke-width="1.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <div>
                            <div class="hero-info-card-label">WARRANTY</div>
                            <div class="hero-info-card-value">Warranty / CPO active</div>
                        </div>
                        <svg class="hero-info-card-check" width="18" height="18" viewBox="0 0 18 18"><circle cx="9" cy="9" r="8" fill="#2ecc87"/><path d="M5.5 9l2.5 2.5 4.5-4.5" stroke="#fff" stroke-width="1.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>

                    <div class="hero-info-card hero-info-card--accident">
                        <div class="hero-info-card-icon hero-info-card-icon--red">
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><path d="M9 2l7 12H2L9 2z" stroke="#ef4444" stroke-width="1.5" fill="none"/><line x1="9" y1="7" x2="9" y2="10" stroke="#ef4444" stroke-width="1.5" stroke-linecap="round"/><circle cx="9" cy="12" r="0.75" fill="#ef4444"/></svg>
                        </div>
                        <div>
                            <div class="hero-info-card-label">ACCIDENT HISTORY</div>
                            <div class="hero-info-card-value hero-info-card-value--red">2 records found</div>
                        </div>
                        <div class="hero-info-card-alert">
                            <svg width="16" height="16" viewBox="0 0 16 16"><circle cx="8" cy="8" r="7" fill="#ef4444"/><text x="8" y="11.5" text-anchor="middle" fill="#fff" font-size="10" font-weight="700">!</text></svg>
                        </div>
                    </div>

                    <div class="hero-info-card hero-info-card--mileage">
                        <div class="hero-info-card-icon hero-info-card-icon--amber">
                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><circle cx="9" cy="9" r="7" stroke="#f59e0b" stroke-width="1.5" fill="none"/><path d="M9 5v4l2.5 1.5" stroke="#f59e0b" stroke-width="1.5" fill="none" stroke-linecap="round"/></svg>
                        </div>
                        <div>
                            <div class="hero-info-card-label">MILEAGE DISCREPANCY</div>
                            <div class="hero-info-card-value hero-info-card-value--amber">1 record found</div>
                        </div>
                        <div class="hero-info-card-alert">
                            <svg width="16" height="16" viewBox="0 0 16 16"><circle cx="8" cy="8" r="7" fill="#f59e0b"/><text x="8" y="11.5" text-anchor="middle" fill="#fff" font-size="10" font-weight="700">!</text></svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- COVERAGE -->
<section class="coverage" id="inspection">
    <div class="container">
        <div class="coverage-header reveal">
            <div class="section-label">Coverage</div>
            <h2>What a careful buyer actually needs on paper.</h2>
            <p>This report is a structured history, not a raw data dump. It is there so you can negotiate from the record rather than from the seller's word.</p>
        </div>
        <div class="coverage-grid">
            <div class="coverage-card">
                <div class="coverage-card-img-wrap">
                    <img src="<?php echo esc_url( VEHICLE_THEME_URI . '/assets/images/coverage-1.jpg' ); ?>" alt="Vehicle identity check" class="coverage-card-img" loading="lazy">
                </div>
                <div class="coverage-num">01</div>
                <h3>Identity</h3>
                <p>Make, model, colour, fuel and engine: checked against the registration.</p>
            </div>
            <div class="coverage-card">
                <div class="coverage-card-img-wrap">
                    <img src="<?php echo esc_url( VEHICLE_THEME_URI . '/assets/images/coverage-2.jpg' ); ?>" alt="MOT history check" class="coverage-card-img" loading="lazy" style="object-position: center 40%;">
                </div>
                <div class="coverage-num">02</div>
                <h3>MOT history</h3>
                <p>Tests, advisories and failures, chronologically, after points in the last full cycle.</p>
            </div>
            <div class="coverage-card">
                <div class="coverage-card-img-wrap">
                    <img src="<?php echo esc_url( VEHICLE_THEME_URI . '/assets/images/coverage-3.jpg' ); ?>" alt="Mileage verification" class="coverage-card-img" loading="lazy" style="object-position: center 60%;">
                </div>
                <div class="coverage-num">03</div>
                <h3>Mileage</h3>
                <p>Recorded readings, scored at key patterns that suggest clocking.</p>
            </div>
            <div class="coverage-card">
                <div class="coverage-card-img-wrap">
                    <img src="<?php echo esc_url( VEHICLE_THEME_URI . '/assets/images/coverage-4.jpg' ); ?>" alt="Finance and theft check" class="coverage-card-img" loading="lazy" style="object-position: center 70%;">
                </div>
                <div class="coverage-num">04</div>
                <h3>Finance and theft</h3>
                <p>Outstanding finance records, national theft markers, and markers on transfer identity.</p>
            </div>
            <div class="coverage-card">
                <div class="coverage-card-img-wrap">
                    <img src="<?php echo esc_url( VEHICLE_THEME_URI . '/assets/images/coverage-5.jpg' ); ?>" alt="Write-off status check" class="coverage-card-img" loading="lazy" style="object-position: center 80%;">
                </div>
                <div class="coverage-num">05</div>
                <h3>Write-off status</h3>
                <p>Insurance categories: a repair that exceeded a price from a liability standpoint.</p>
            </div>
            <div class="coverage-card">
                <div class="coverage-card-img-wrap">
                    <img src="<?php echo esc_url( VEHICLE_THEME_URI . '/assets/images/coverage-1.jpg' ); ?>" alt="Keeper history" class="coverage-card-img" loading="lazy" style="object-position: center 30%;">
                </div>
                <div class="coverage-num">06</div>
                <h3>Keepers</h3>
                <p>The keeper timeline shows how long the vehicle has been in someone's name: a quick turnover warrants more scrutiny.</p>
            </div>
        </div>
    </div>
</section>

<!-- INSIDE THE COMPLETE CHECK -->
<section class="document">
    <div class="container">
        <div class="document-grid">
            <div class="document-content reveal-left">
                <div class="section-label">The Document</div>
                <h2>Built to be read at the viewing, not decoded afterwards.</h2>
                <p>Private buyers use it before agreeing a price or signing. Independent dealers use it before they release stock or take a car in. The document puts the risk on the front pages and the supporting detail on the rest.</p>
                <p>MotorValidate is an independent vehicle data service. Our team compiles each report from the available official and industry records. We are not a part of, or affiliated with, DVLA or DVSA. A report reflects what those sources hold on the day of the check.</p>
            </div>
            <div class="doc-preview reveal-right">
                <div class="doc-preview-header">
                    <div>
                        <div class="doc-preview-title">Inside the Complete Check</div>
                    </div>
                    <div class="doc-preview-price"><?php echo esc_html( vehicle_get_report_price() ); ?> <small>Single report</small></div>
                </div>
                <div class="doc-preview-body">
                    <div class="document-list">
                        <div class="document-list-item">
                            <div class="doc-check"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>
                            <div>
                                <h4>Identity and specification</h4>
                                <p>Make, model, colour, fuel, engine and the keeper timeline.</p>
                            </div>
                        </div>
                        <div class="document-list-item">
                            <div class="doc-check"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>
                            <div>
                                <h4>Mileage verification</h4>
                                <p>Check recorded mileage readings for patterns that suggest clocking.</p>
                            </div>
                        </div>
                        <div class="document-list-item">
                            <div class="doc-check"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>
                            <div>
                                <h4>Accident and write-off history</h4>
                                <p>Insurance categories and write-off categories, flagged in plain language.</p>
                            </div>
                        </div>
                        <div class="document-list-item">
                            <div class="doc-check"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>
                            <div>
                                <h4>Finance, theft and police markers</h4>
                                <p>Outstanding finance, national theft records, and high-risk markers.</p>
                            </div>
                        </div>
                        <div class="document-list-item">
                            <div class="doc-check"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>
                            <div>
                                <h4>MOT, tax and road-worthiness</h4>
                                <p>Current status and the MOT history, including advisories.</p>
                            </div>
                        </div>
                        <div class="document-list-item">
                            <div class="doc-check"><svg viewBox="0 0 12 12"><polyline points="2 6 5 9 10 3"/></svg></div>
                            <div>
                                <h4>A readable PDF</h4>
                                <p>Colour-coded risk flags and plain summaries, emailed to you by our team.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section class="how-it-works">
    <div class="container">
        <div class="how-header reveal">
            <div>
                <div class="section-label">How it works</div>
                <h2>Four steps from plate to PDF.</h2>
            </div>
            <p>Current and historic UK registration formats are accepted. There is no account to create beyond your free My Account login, and no recurring charge.</p>
        </div>
        <div class="steps-row">
            <div class="step-card">
                <div class="step-num">1</div>
                <h3>Enter the plate</h3>
                <p>Type the registration in the lookup. We format it for you.</p>
            </div>
            <div class="step-card">
                <div class="step-num">2</div>
                <h3>We check the sources</h3>
                <p>Our team checks the available DVLA, DVSA, finance and industry records for the vehicle.</p>
            </div>
            <div class="step-card">
                <div class="step-num">3</div>
                <h3>Pay once</h3>
                <p>A single payment of <?php echo esc_html( vehicle_get_report_price() ); ?>. No subscription, no hidden fees.</p>
            </div>
            <div class="step-card">
                <div class="step-num">4</div>
                <h3>Read the report</h3>
                <p>The PDF is emailed to you, usually within 1 business day.</p>
            </div>
        </div>
    </div>
</section>

<!-- WHY CHOOSE -->
<section class="why-choose">
    <div class="container">
        <div class="why-choose-grid">
            <div class="why-choose-content reveal-left">
                <div class="section-label">Why choose us</div>
                <h2>Trusted by UK buyers and dealers.</h2>
                <p>MotorValidate delivers vehicle history reports compiled from official data sources. We built our service around accuracy, clarity and honest communication — the three things a buyer needs before agreeing a price.</p>
                <div class="why-choose-points">
                    <div class="why-choose-point">
                        <div class="why-choose-point-num">01</div>
                        <div>
                            <h4>UK vehicle data expertise</h4>
                            <p>Our team works with DVLA, DVSA, finance houses and insurance records to compile each report.</p>
                        </div>
                    </div>
                    <div class="why-choose-point">
                        <div class="why-choose-point-num">02</div>
                        <div>
                            <h4>Premium data quality</h4>
                            <p>Every data point sourced from official and regulated industry records. No guesswork, no estimates.</p>
                        </div>
                    </div>
                    <div class="why-choose-point">
                        <div class="why-choose-point-num">03</div>
                        <div>
                            <h4>Real support, not a bot</h4>
                            <p>Our team is here to help you understand your report and answer questions before or after your purchase.</p>
                        </div>
                    </div>
                </div>
                <a href="#home" class="btn-primary">Get your report</a>
            </div>
            <div class="why-choose-visual reveal-right">
                <div class="why-choose-img-wrap">
                    <img src="<?php echo esc_url( VEHICLE_THEME_URI . '/assets/images/car-why-choose.webp' ); ?>" alt="Vehicle on the road" loading="lazy">
                </div>
                <div class="why-choose-stats">
                    <div class="why-choose-stat">
                        <div class="why-choose-stat-num">1 day</div>
                        <div class="why-choose-stat-label">Usual Delivery</div>
                    </div>
                    <div class="why-choose-stat">
                        <div class="why-choose-stat-num">UK</div>
                        <div class="why-choose-stat-label">Based Team</div>
                    </div>
                    <div class="why-choose-stat">
                        <div class="why-choose-stat-num">1x</div>
                        <div class="why-choose-stat-label">One-Off Payment</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CAR BRANDS -->
<section class="brands">
    <div class="container">
        <div class="brands-header">
            <div class="section-label" style="color: var(--accent); justify-content: center;">UK Marques</div>
            <h2>The same check, across the marques on British roads.</h2>
            <p>These marks show the range of vehicles a registration check can cover. They are not client logos and they do not imply a partnership.</p>
        </div>
    </div>
    <div class="brands-marquee-wrap">
        <div class="brands-track" id="brandsTrack">
            <?php
            $vehicle_brands = array(
                'bmw'        => 'BMW',
                'mercedes'   => 'Mercedes',
                'audi'       => 'Audi',
                'toyota'     => 'Toyota',
                'nissan'     => 'Nissan',
                'ford'       => 'Ford',
                'honda'      => 'Honda',
                'vauxhall'   => 'Vauxhall',
                'volkswagen' => 'Volkswagen',
                'landrover'  => 'Land Rover',
                'hyundai'    => 'Hyundai',
                'kia'        => 'Kia',
            );
            // Rendered twice back-to-back for a seamless CSS marquee loop.
            for ( $loop = 0; $loop < 2; $loop++ ) :
                foreach ( $vehicle_brands as $slug => $label ) :
                    ?>
                    <div class="brand-item">
                        <div class="brand-logo"><img src="<?php echo esc_url( VEHICLE_THEME_URI . '/assets/images/' . $slug . '.svg' ); ?>" alt="<?php echo esc_attr( $label ); ?>" class="brand-logo-img"></div>
                        <span class="brand-name"><?php echo esc_html( $label ); ?></span>
                    </div>
                    <?php
                endforeach;
            endfor;
            ?>
        </div>
    </div>
</section>

<!-- PRICING -->
<section class="pricing">
    <div class="container">
        <div class="pricing-grid">
            <div class="pricing-content reveal-left">
                <div class="section-label" style="color: var(--navy);">One check. The full picture we can supply.</div>
                <h2>No fees and no upsell in the middle of checkout.</h2>
                <p>Everything listed here is in the <?php echo esc_html( vehicle_get_report_price() ); ?> Complete Check.</p>
            </div>
            <div class="pricing-box">
                <div class="pricing-box-header">
                    <div>
                        <div class="pricing-box-title">Complete Inspection Report</div>
                        <div class="pricing-box-desc">For a private purchase or a dealer appraisal, before you trade, before you transfer.</div>
                    </div>
                    <div class="pricing-amount">
                        <div class="price"><?php echo esc_html( vehicle_get_report_price() ); ?></div>
                        <div class="per">one-time payment</div>
                    </div>
                </div>
                <div class="pricing-features">
                    <div class="pricing-feature"><span class="pricing-feature-dot"></span> Vehicle use and specification</div>
                    <div class="pricing-feature"><span class="pricing-feature-dot"></span> Accounts and write-off source</div>
                    <div class="pricing-feature"><span class="pricing-feature-dot"></span> Theft and finance status</div>
                    <div class="pricing-feature"><span class="pricing-feature-dot"></span> MOT and tax status</div>
                    <div class="pricing-feature"><span class="pricing-feature-dot"></span> Mileage and keeper history</div>
                    <div class="pricing-feature"><span class="pricing-feature-dot"></span> Warranty and options data</div>
                    <div class="pricing-feature"><span class="pricing-feature-dot"></span> Colour-coded risk flags</div>
                    <div class="pricing-feature"><span class="pricing-feature-dot"></span> PDF by email</div>
                </div>
                <div class="pricing-actions">
                    <a href="#home" class="btn-primary">Buy report</a>
                    <a href="#inspection" class="btn-outline">See what is included</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- HOW TO USE -->
<section class="use-section">
    <div class="container">
        <div class="use-grid">
            <div class="use-img-wrap reveal-left">
                <div class="use-img-placeholder">
                    <img src="<?php echo esc_url( VEHICLE_THEME_URI . '/assets/images/car-road.jpg' ); ?>" alt="Vehicle ready for inspection" loading="lazy">
                </div>
            </div>
            <div class="use-content reveal-right">
                <div class="section-label">How to use it</div>
                <h2>Read the flags, then decide what the car is worth to you.</h2>
                <div class="use-steps">
                    <div class="use-step">
                        <div class="use-step-num">01</div>
                        <div>
                            <h3>Match the identity</h3>
                            <p>Colour, fuel and specification should agree with the car in front of you and with the V5C.</p>
                        </div>
                    </div>
                    <div class="use-step">
                        <div class="use-step-num">02</div>
                        <div>
                            <h3>Price the history</h3>
                            <p>A write-off category, outstanding finance or a mileage anomaly changes the registration, or what you should pay.</p>
                        </div>
                    </div>
                    <div class="use-step">
                        <div class="use-step-num">03</div>
                        <div>
                            <h3>Plan the next MOT</h3>
                            <p>Advisories are not failures, but they are what the car may need you to pay for in the first year.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="faq">
    <div class="container">
        <div class="faq-grid">
            <div class="faq-left reveal">
                <div class="section-label">Common Questions</div>
                <h2>Straight answers before you pay.</h2>
                <p>Data sources, delivery, and what the Complete Check covers.</p>

                <div class="faq-contact-box">
                    <h3>Ask before you order</h3>
                    <p>Questions about a report, a payment, or the data itself. Replies are typically within one business day.</p>
                    <p><a href="mailto:info@motorvalidate.co.uk">info@motorvalidate.co.uk</a></p>
                    <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="faq-contact-btn">Send a message</a>
                </div>
            </div>

            <div class="faq-list">
                <div class="faq-item">
                    <button class="faq-question">
                        What does a MotorValidate report include?
                        <span class="faq-icon"></span>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">Identity, MOT, mileage, finance, theft, write-off categories, keeper history, and specification. Everything is in one colour-coded PDF. The price is <?php echo esc_html( vehicle_get_report_price() ); ?> and there is nothing behind a paywall once the report is generated.</div>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">
                        Where does the data come from?
                        <span class="faq-icon"></span>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">We compile reports using official and industry records including DVLA, DVSA, finance houses, insurance write-off registers and police markers. We are an independent service and are not affiliated with DVLA or DVSA.</div>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">
                        How long until I receive the report?
                        <span class="faq-icon"></span>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">Each report is compiled by our team and is usually emailed to you within 1 business day as a PDF you can keep, print, or forward. On busier days it can take a little longer.</div>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">
                        Can I check more than one vehicle?
                        <span class="faq-icon"></span>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">Yes. Each check is a separate purchase. Sign in with your free My Account login, enter a registration, pay, and we will prepare the report. Repeat as needed.</div>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">
                        Is payment and personal data secure?
                        <span class="faq-icon"></span>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">Payments are processed through our WooCommerce checkout with your chosen payment method's own encrypted, PCI-compliant gateway. We do not store card details. Your personal data is handled in accordance with UK GDPR and our privacy policy.</div>
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-question">
                        Are you affiliated with DVLA or DVSA?
                        <span class="faq-icon"></span>
                    </button>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">No. MotorValidate is an independent vehicle data service. We use official records but we are not part of, or endorsed by, DVLA or DVSA.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-banner">
    <div class="container">
        <div class="cta-inner reveal">
            <h2>Check the registration before you agree a price.</h2>
            <div class="cta-right">
                <div class="cta-bullets">
                    <span><?php echo esc_html( vehicle_get_report_price() ); ?> once</span>
                    <span>PDF by email</span>
                    <span>No subscription</span>
                </div>
                <a href="#home" class="btn-primary">Start a vehicle check</a>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
