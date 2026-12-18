<?php
/**
 * Template Name: Contact
 */
get_header();
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <div class="page-breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / Contact</div>
            <h1>Get in touch with the team.</h1>
            <p>Questions about a report, a payment, or the data we use. Replies are typically within one business day.</p>
        </div>
    </div>
</section>

<section class="info-section">
    <div class="container">
        <div class="contact-grid">
            <div class="reveal-left">
                <div class="contact-info-card">
                    <h3>General enquiries</h3>
                    <div class="contact-info-row">
                        <svg class="contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <div>
                            <div style="font-weight:500; color:var(--navy);">Email</div>
                            <a href="mailto:info@motorvalidate.co.uk" style="color:var(--accent);">info@motorvalidate.co.uk</a>
                        </div>
                    </div>
                </div>

                <div class="contact-info-card">
                    <h3>Registered address</h3>
                    <div class="contact-info-row">
                        <svg class="contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <div>
                            <div style="font-weight:500; color:var(--navy);">Address</div>
                            <span>85 Great Portland Street, First Floor,<br>London, W1W 7LT</span>
                        </div>
                    </div>
                </div>

                <div class="contact-info-card">
                    <h3>Opening hours</h3>
                    <div class="contact-info-row">
                        <svg class="contact-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <div>
                            <div style="font-weight:500; color:var(--navy);">Monday – Friday</div>
                            <span>09:00 – 17:30 GMT</span>
                            <div style="font-weight:500; color:var(--navy); margin-top:8px;">Saturday</div>
                            <span>10:00 – 14:00 GMT</span>
                            <div style="font-weight:500; color:var(--navy); margin-top:8px;">Sunday</div>
                            <span>Closed</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="contact-form-box reveal-right">
                <h3 style="font-size:1.5rem; color:var(--navy); margin-bottom:8px;">Send us a message</h3>
                <p style="font-size:0.88rem; color:var(--text-muted); margin-bottom:28px;">Fill in the form and we will get back to you within one business day.</p>

                <?php
                $contact_shortcode = get_option( 'vehicle_contact_form_shortcode', '' );
                if ( ! empty( $contact_shortcode ) ) :
                    echo do_shortcode( wp_kses_post( $contact_shortcode ) );
                else :
                ?>

                <div class="form-message" id="contactMessage" role="alert" aria-live="polite"></div>

                <form novalidate id="vehicle-contact-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label>First name *</label>
                            <input type="text" id="contact-first-name" required>
                        </div>
                        <div class="form-group">
                            <label>Last name *</label>
                            <input type="text" id="contact-last-name" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Email address *</label>
                        <input type="email" id="contact-email" required>
                    </div>
                    <div class="form-group">
                        <label>Subject</label>
                        <select id="contact-subject">
                            <option value="">Select a topic</option>
                            <option>Report enquiry</option>
                            <option>Payment issue</option>
                            <option>Finance enquiry</option>
                            <option>Partnership</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Your message *</label>
                        <textarea id="contact-message" required placeholder="How can we help?"></textarea>
                    </div>
                    <button type="submit" class="btn-primary" style="width:100%;" id="contactSubmit">Send message</button>
                </form>

                <?php endif; ?>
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
