<?php
/**
 * Template Name: About Us
 */
get_header();
?>

<section class="page-hero">
    <div class="container">
        <span class="section-label">About Us</span>
        <h1 class="page-hero__title">Who We Are</h1>
        <p class="page-hero__subtitle">A UK-based vehicle report service focused on transparency, simplicity, and trust.</p>
    </div>
</section>

<section class="about-content">
    <div class="container container--narrow">
        <div class="about-block" data-anim="fade-up">
            <h2 class="about-block__title">Our Mission</h2>
            <p>We believe that buying a used vehicle should not be a stressful experience. Our mission is to provide UK motorists with clear, comprehensive vehicle information so they can make more confident purchasing decisions.</p>
            <p>VehicleReport.uk was created to offer a straightforward, transparent vehicle history report service. We focus on what matters: giving you the information you need, in a clear format, with honest pricing.</p>
        </div>

        <div class="about-block" data-anim="fade-up">
            <h2 class="about-block__title">What We Do</h2>
            <p>We provide vehicle history reports for UK-registered vehicles. Our reports are designed to give you a comprehensive overview of a vehicle's background, helping you understand its history before making a purchase.</p>
            <p>Each report is carefully prepared by our team and delivered directly to your account and email, ensuring you have the information at your fingertips when you need it most.</p>
        </div>

        <div class="about-block" data-anim="fade-up">
            <h2 class="about-block__title">Our Values</h2>
            <div class="about-values">
                <div class="about-value">
                    <div class="about-value__icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--clr-primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <h3>Transparency</h3>
                    <p>We are upfront about our service, our pricing, and what our reports include. No hidden surprises.</p>
                </div>
                <div class="about-value">
                    <div class="about-value__icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--clr-primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <h3>Customer Focus</h3>
                    <p>Everything we do is designed with our customers in mind. From our website to our reports, simplicity is key.</p>
                </div>
                <div class="about-value">
                    <div class="about-value__icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--clr-primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                    </div>
                    <h3>UK-Based</h3>
                    <p>We are a genuine UK business. Our team operates from the United Kingdom, serving UK motorists.</p>
                </div>
            </div>
        </div>

        <div class="about-block" data-anim="fade-up">
            <h2 class="about-block__title">Our Business Details</h2>
            <div class="about-business-card">
                <p><strong>[Your Company Name Ltd]</strong></p>
                <p>[Your UK Business Address]</p>
                <p>[City, Postcode]</p>
                <p>Company No. [Your Company Number]</p>
                <p>Registered in England &amp; Wales</p>
                <p>Email: [your@email.co.uk]</p>
                <p>Phone: [Your UK Phone Number]</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container">
        <div class="cta-section__inner" data-anim="fade-up">
            <h2 class="cta-section__title">Ready to Get Your Vehicle Report?</h2>
            <p class="cta-section__text">Enter your vehicle registration number and get started today.</p>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>#hero" class="btn btn--primary btn--lg">
                Get Your Vehicle Report
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
        </div>
    </div>
</section>

<?php get_footer(); ?>
