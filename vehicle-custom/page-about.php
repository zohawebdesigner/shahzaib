<?php
/**
 * Template Name: About Us
 */
get_header();
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <div class="page-breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / About</div>
            <h1>Independent vehicle data, built for real buyers.</h1>
            <p>MotorValidate is a UK vehicle history service. We compile official and industry records into one document that a private buyer or an independent dealer can read before money changes hands.</p>
        </div>
    </div>
</section>

<!-- Honest stats: no fabricated figures, framed around delivery and service, not automated speed claims -->
<section class="stats-band">
    <div class="container">
        <div class="stats-row">
            <div class="stat-item">
                <div class="stat-num">UK</div>
                <div class="stat-label">Based team</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">1</div>
                <div class="stat-label">One-off payment, no subscription</div>
            </div>
            <div class="stat-item">
                <div class="stat-num" data-count="1" data-suffix=" day" data-prefix="">1 day</div>
                <div class="stat-label">Usual delivery time</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">PDF</div>
                <div class="stat-label">Delivered by email</div>
            </div>
        </div>
    </div>
</section>

<!-- Story -->
<section class="info-section">
    <div class="container">
        <div class="info-grid">
            <div class="reveal">
                <div class="section-label">Our story</div>
                <h2>Started because the existing options felt like data dumps.</h2>
                <p>When we first looked at buying a used car, the available reports felt like raw database exports wrapped in branding. Important flags were buried, the language was jargon-heavy, and there was no help for someone who had never read one before.</p>
                <p>So we built the report we wanted to receive. One document, structured around risk, written in plain English, with the supporting detail behind it. That approach became MotorValidate.</p>
            </div>
            <div class="reveal">
                <div class="section-label">How we work</div>
                <h2>Official sources, independent service.</h2>
                <p>Our team checks available records from DVLA, DVSA, finance houses, insurance write-off registers and police markers for each report we compile. We are not part of, or affiliated with, any government body.</p>
                <p>The report reflects what those sources hold on the day of the check. We do not advise on whether to buy a vehicle. We give you the structured record so you can make that call yourself.</p>
            </div>
        </div>
    </div>
</section>

<!-- Values -->
<section class="about-values">
    <div class="container">
        <div class="reveal" style="text-align:center; max-width:560px; margin:0 auto;">
            <div class="section-label" style="justify-content:center;">What we stand for</div>
            <h2>The principles behind the report.</h2>
        </div>
        <div class="values-grid">
            <div class="value-card">
                <div class="value-icon">
                    <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <h3>Accuracy first</h3>
                <p>Every data point in the report is sourced from official or regulated industry records. We do not estimate, infer or pad.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">
                    <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                </div>
                <h3>Clarity over volume</h3>
                <p>A shorter document that highlights what matters is more useful at a viewing than a 40-page data export. We write for people, not systems.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">
                    <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                </div>
                <h3>No hidden fees</h3>
                <p><?php echo esc_html( vehicle_get_report_price() ); ?> for the complete check. No subscription, no upsell tiers, no premium unlock. What you pay is what you get.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">
                    <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
                </div>
                <h3>Independence</h3>
                <p>We are not affiliated with DVLA, DVSA, any car dealer or any finance provider. The report serves the buyer, not the seller.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">
                    <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                </div>
                <h3>Prompt, honest turnaround</h3>
                <p>Reports are compiled by our team and are usually emailed within 1 business day — not an instant, automated result.</p>
            </div>
            <div class="value-card">
                <div class="value-icon">
                    <svg viewBox="0 0 24 24"><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/><path d="M12 6v6l4 2"/></svg>
                </div>
                <h3>UK-focused</h3>
                <p>Built for the UK used-car market. Current and historic registration formats. The data sources, the language and the format are all British.</p>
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
                <a href="<?php echo esc_url( home_url( '/#home' ) ); ?>" class="btn-primary">Start a vehicle check</a>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
