<?php
/**
 * Template Name: Contact
 */
get_header();
?>

<section class="page-hero">
    <div class="container">
        <span class="section-label">Get in Touch</span>
        <h1 class="page-hero__title">Contact Us</h1>
        <p class="page-hero__subtitle">Have a question or need help? Our UK-based team is here to assist you.</p>
    </div>
</section>

<section class="contact-section">
    <div class="container">
        <div class="contact__grid">
            <!-- Contact Form -->
            <div class="contact__form-wrap" data-anim="fade-up">
                <h2 class="contact__form-title">Send Us a Message</h2>
                <p class="contact__form-subtitle">Fill in the form below and we'll get back to you as soon as possible.</p>

                <?php
                /**
                 * Contact form plugin shortcode area.
                 * When WPForms or Contact Form 7 is configured, place the shortcode
                 * in a WordPress page using this template, or uncomment the line below:
                 *
                 * echo do_shortcode( '[wpforms id="YOUR_FORM_ID"]' );
                 * -- or --
                 * echo do_shortcode( '[contact-form-7 id="YOUR_FORM_ID" title="Contact"]' );
                 *
                 * Once the plugin form is working, the custom form below can be removed.
                 */
                $contact_shortcode = get_option( 'vehicle_contact_form_shortcode', '' );
                if ( ! empty( $contact_shortcode ) ) :
                    echo do_shortcode( wp_kses_post( $contact_shortcode ) );
                else :
                ?>

                <div class="form-message" id="contactMessage" role="alert" aria-live="polite"></div>

                <form class="contact-form" id="vehicle-contact-form" novalidate>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="contact-name" class="form-label">Full Name</label>
                            <input type="text" id="contact-name" name="name" class="form-input" placeholder="Your full name" required>
                        </div>
                        <div class="form-group">
                            <label for="contact-email" class="form-label">Email Address</label>
                            <input type="email" id="contact-email" name="email" class="form-input" placeholder="your@email.co.uk" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="contact-subject" class="form-label">Subject</label>
                        <input type="text" id="contact-subject" name="subject" class="form-input" placeholder="How can we help?">
                    </div>
                    <div class="form-group">
                        <label for="contact-message" class="form-label">Message</label>
                        <textarea id="contact-message" name="message" class="form-input form-input--textarea" rows="6" placeholder="Tell us more about your enquiry…" required></textarea>
                    </div>
                    <button type="submit" class="btn btn--primary btn--lg btn--full" id="contactSubmit">
                        <span class="btn__text">
                            Send Message
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        </span>
                        <span class="btn__spinner"></span>
                    </button>
                </form>

                <?php endif; ?>
            </div>

            <!-- Contact Info -->
            <div class="contact__info" data-anim="fade-up">
                <div class="contact__info-card">
                    <div class="contact__info-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--clr-primary)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <h3>Our Address</h3>
                    <p>[Your UK Business Address]<br>[City, Postcode]<br>United Kingdom</p>
                </div>

                <div class="contact__info-card">
                    <div class="contact__info-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--clr-primary)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    </div>
                    <h3>Phone</h3>
                    <p>[Your UK Phone Number]</p>
                </div>

                <div class="contact__info-card">
                    <div class="contact__info-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--clr-primary)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </div>
                    <h3>Email</h3>
                    <p>[your@email.co.uk]</p>
                </div>

                <div class="contact__info-card">
                    <div class="contact__info-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--clr-primary)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <h3>Business Hours</h3>
                    <p>Monday – Friday: 9:00 – 17:00 GMT<br>Saturday – Sunday: Closed</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
