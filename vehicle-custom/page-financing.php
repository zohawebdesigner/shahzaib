<?php
/**
 * Template Name: Vehicle Financing
 *
 * Static page only. Introducing customers to third-party lenders for a fee is
 * a regulated credit-broking activity in the UK (FCA). The enquiry form below
 * does not submit anywhere and is not wired to any backend handler until the
 * site operator confirms the correct regulatory status/permissions.
 */
get_header();
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <div class="page-breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / Financing</div>
            <h1>Finance, arranged with a lender</h1>
            <p>MotorValidate can introduce a finance enquiry to third-party lenders. The rate, term and decision belong to the lender, not to us.</p>
        </div>
    </div>
</section>

<!-- What this is -->
<section class="info-section">
    <div class="container">
        <div class="info-grid">
            <div class="reveal">
                <div class="section-label">What this is</div>
                <h2>An introduction, not a loan from MotorValidate.</h2>
                <p>If you want to finance a vehicle, send a short enquiry. We pass it to lending partners. Approval depends on the lender's checks and their own criteria. A history report is a separate purchase and does not guarantee that finance will be offered.</p>
                <p>Terms run in the range already used on this page: 12 to 60 months. Nothing here is a personalised quotation.</p>
            </div>
            <div class="reveal">
                <div class="section-label">Before you apply</div>
                <h2>Check the registration first.</h2>
                <p>If you have a specific car in mind, check the registration first. Outstanding finance on the vehicle is a different question from the loan you are taking out to buy it.</p>
                <a href="<?php echo esc_url( home_url( '/#home' ) ); ?>" class="btn-primary" style="margin-top:20px;">Run a vehicle check</a>
            </div>
        </div>
    </div>
</section>

<!-- The path -->
<section class="process-section">
    <div class="container">
        <div style="text-align:center; max-width:600px; margin:0 auto;" class="reveal">
            <div class="section-label" style="justify-content:center;">The path</div>
            <h2>How an enquiry moves.</h2>
            <p style="color:var(--text-muted); font-size:0.9rem;">There is no stock list on this website. You name the vehicle. The lender decides whether to offer terms.</p>
        </div>
        <div class="process-steps">
            <div class="process-step">
                <div class="process-step-num">01</div>
                <div>
                    <h3>Tell us the outline</h3>
                    <p>Name, contact details, employment and the amount you have in mind. It is an enquiry, not a completed agreement.</p>
                </div>
            </div>
            <div class="process-step">
                <div class="process-step-num">02</div>
                <div>
                    <h3>A lender reviews it</h3>
                    <p>Credit checks and the offer, if any, are the lender's. We do not set the APR.</p>
                </div>
            </div>
            <div class="process-step">
                <div class="process-step-num">03</div>
                <div>
                    <h3>You choose the vehicle</h3>
                    <p>Use any approval with the seller you are already dealing with. We do not hold an inventory.</p>
                </div>
            </div>
            <div class="process-step">
                <div class="process-step-num">04</div>
                <div>
                    <h3>The lender completes it</h3>
                    <p>Documents and the funds are between you and the lender. Read their agreement before you sign.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Calculator (pure arithmetic, client-side only, no personal data) -->
<section class="calc-section">
    <div class="container">
        <div style="text-align:center; max-width:500px; margin:0 auto 40px;" class="reveal">
            <div class="section-label" style="justify-content:center;">Illustration</div>
            <h2>Estimate a monthly figure.</h2>
            <p style="color:var(--text-muted); font-size:0.88rem;">This calculator is arithmetic only. The 4.9% figure is an example you can change. It is not a rate MotorValidate offers, and it is not a quotation.</p>
        </div>
        <div class="calc-box reveal-scale">
            <div class="form-row">
                <div class="form-group">
                    <label for="calc-price">Vehicle price (£)</label>
                    <input type="number" id="calc-price" value="13000" min="0">
                </div>
                <div class="form-group">
                    <label for="calc-deposit">Deposit (£)</label>
                    <input type="number" id="calc-deposit" value="0" min="0">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="calc-term">Term (months)</label>
                    <input type="number" id="calc-term" value="36" min="12" max="60">
                </div>
                <div class="form-group">
                    <label for="calc-rate">Example interest rate (%)</label>
                    <input type="number" id="calc-rate" value="4.9" step="0.1" min="0">
                </div>
            </div>
            <div class="calc-result">
                <div class="calc-result-label">Illustrated monthly payment</div>
                <div class="calc-result-amount" id="calc-monthly">£389.04</div>
                <div class="calc-result-details">
                    <span id="calc-total">Total payable £14005.38</span>
                    <span id="calc-interest">Interest £1005.38</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Enquiry form — static only, does not submit anywhere yet -->
<section class="enquiry-section">
    <div class="container">
        <div class="enquiry-box reveal">
            <div class="section-label">Enquiry</div>
            <h2>Finance enquiry</h2>
            <p>This page is a preview of the finance enquiry flow. Submitting this form does not currently send an enquiry anywhere — it will be connected once the service is ready to go live.</p>
            <form onsubmit="return false;">
                <div class="form-row">
                    <div class="form-group">
                        <label>First name *</label>
                        <input type="text" required>
                    </div>
                    <div class="form-group">
                        <label>Last name *</label>
                        <input type="text" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Email address *</label>
                        <input type="email" required>
                    </div>
                    <div class="form-group">
                        <label>Phone number *</label>
                        <input type="tel" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Employment status *</label>
                        <select required>
                            <option value="">Select</option>
                            <option>Employed full-time</option>
                            <option>Employed part-time</option>
                            <option>Self-employed</option>
                            <option>Retired</option>
                            <option>Student</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Annual income (£) *</label>
                        <input type="number" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Vehicle of interest</label>
                    <input type="text" placeholder="e.g. 2020 Ford Focus 1.0 EcoBoost">
                </div>
                <div class="form-group">
                    <label>Amount you want to finance (£)</label>
                    <input type="number">
                </div>
                <div class="checkbox-group">
                    <input type="checkbox" id="terms-agree" required>
                    <label for="terms-agree">I agree to the terms and conditions and privacy policy.</label>
                </div>
                <div class="checkbox-group">
                    <input type="checkbox" id="updates">
                    <label for="updates">I would like occasional product updates.</label>
                </div>
                <button type="submit" class="btn-primary">Submit enquiry</button>
            </form>
            <div class="enquiry-static-note">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.5"/><path d="M8 7.5v4M8 5v.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                This form is a preview and does not send your details anywhere yet.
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
