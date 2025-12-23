<?php
/**
 * CourtSync one-page landing layout.
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/cs-logo.svg' ); ?>" />
	<link rel="preconnect" href="https://fonts.googleapis.com" />
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
	<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet" />
	<?php wp_head(); ?>
	<style>
	:root {
		--cs-teal: #0a4f5a;
		--cs-deep: #073742;
		--cs-cream: #f7f0e9;
		--cs-sand: #f1e7dd;
		--cs-muted-bg: #f4f4f4;
		--cs-white: #ffffff;
		--cs-border: #d8dee3;
		--cs-mid: #4c5a62;
		--cs-text: #0d2430;
		--cs-accent: #118f9e;
		--cs-shadow: 0 12px 40px rgba(7, 55, 66, 0.08);
		--cs-radius: 14px;
		--cs-gap: 18px;
	}

	*,
	*::before,
	*::after {
		box-sizing: border-box;
	}

	html {
		scroll-behavior: smooth;
	}

	body {
		margin: 0;
		font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
		color: var(--cs-text);
		background: var(--cs-cream);
		line-height: 1.6;
	}

	a {
		color: inherit;
		text-decoration: none;
	}

	img {
		max-width: 100%;
		display: block;
	}

	.cs-container {
		max-width: 1200px;
		margin: 0 auto;
		padding: 0 24px;
	}

	section {
		scroll-margin-top: 100px;
	}

	.cs-nav {
		position: sticky;
		top: 0;
		z-index: 20;
		background: rgba(255, 255, 255, 0.98);
		backdrop-filter: blur(10px);
		border-bottom: 1px solid rgba(7, 55, 66, 0.06);
	}

	.cs-nav-inner {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 20px;
		padding: 14px 0;
	}

	.cs-brand {
		display: flex;
		align-items: center;
		gap: 10px;
		font-weight: 700;
		color: var(--cs-deep);
		letter-spacing: 0.2px;
	}

	.cs-logo-img {
		width: 34px;
		height: 34px;
	}

	.cs-nav-links {
		display: flex;
		align-items: center;
		gap: 16px;
		font-weight: 500;
		color: var(--cs-mid);
		margin-left: auto;
	}

	.cs-nav-links a {
		padding: 8px 10px;
		border-radius: 10px;
		transition: all 0.2s ease;
	}

	.cs-nav-links a:hover {
		background: rgba(17, 143, 158, 0.08);
		color: var(--cs-teal);
	}

	.cs-nav-actions {
		display: flex;
		align-items: center;
		gap: 12px;
	}

	.cs-btn {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		gap: 8px;
		padding: 11px 18px;
		border-radius: 12px;
		font-weight: 700;
		border: 1px solid transparent;
		cursor: pointer;
		transition: transform 0.1s ease, box-shadow 0.2s ease, background 0.2s ease;
		white-space: nowrap;
	}

	.cs-btn:active {
		transform: translateY(1px);
	}

	.cs-btn-primary {
		background: var(--cs-teal);
		color: var(--cs-white);
		box-shadow: 0 10px 30px rgba(10, 79, 90, 0.25);
	}

	.cs-btn-primary:hover {
		background: #0c5f6c;
	}

	.cs-btn-muted {
		background: var(--cs-white);
		color: var(--cs-mid);
		border: 1px solid var(--cs-border);
	}

	.cs-hero {
		background: var(--cs-cream);
		padding: 60px 0 40px;
		text-align: center;
	}

	.cs-pill {
		display: inline-flex;
		align-items: center;
		gap: 8px;
		padding: 8px 14px;
		border-radius: 999px;
		border: 1px solid var(--cs-border);
		background: var(--cs-white);
		color: var(--cs-mid);
		font-weight: 600;
		font-size: 14px;
		box-shadow: 0 6px 16px rgba(7, 55, 66, 0.06);
	}

	.cs-hero h1 {
		margin: 18px 0 12px;
		font-size: clamp(32px, 4vw, 40px);
		line-height: 1.2;
		font-family: 'Space Grotesk', 'Plus Jakarta Sans', system-ui, sans-serif;
	}

	.cs-hero h1 em {
		font-style: normal;
		color: var(--cs-teal);
	}

	.cs-hero p {
		max-width: 720px;
		margin: 0 auto 26px;
		color: var(--cs-mid);
		font-weight: 500;
	}

	.cs-hero-actions {
		display: flex;
		justify-content: center;
		gap: 12px;
		flex-wrap: wrap;
	}

	.cs-hero-actions .cs-btn-primary {
		min-width: 160px;
	}

	.cs-hero .cs-subnote {
		margin-top: 16px;
		display: inline-flex;
		gap: 12px;
		align-items: center;
		color: var(--cs-mid);
		font-weight: 600;
	}

	.cs-section {
		padding: 60px 0;
	}

	.cs-section.light {
		background: var(--cs-muted-bg);
	}

	.cs-section.sand {
		background: var(--cs-cream);
	}

	.cs-section.dark {
		background: var(--cs-teal);
		color: var(--cs-white);
	}

	.cs-section-header {
		text-align: center;
		margin-bottom: 28px;
	}

	.cs-section-header h2 {
		font-size: 26px;
		margin: 0 0 8px;
		font-family: 'Space Grotesk', 'Plus Jakarta Sans', system-ui, sans-serif;
	}

	.cs-section-header p {
		margin: 0 auto;
		max-width: 640px;
		color: inherit;
		opacity: 0.86;
	}

	.cs-grid {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
		gap: var(--cs-gap);
	}

	.cs-card {
		background: var(--cs-white);
		border-radius: var(--cs-radius);
		border: 1px solid var(--cs-border);
		padding: 18px;
		box-shadow: 0 8px 20px rgba(7, 55, 66, 0.06);
		transition: transform 0.15s ease, box-shadow 0.2s ease;
	}

	.cs-card:hover {
		transform: translateY(-2px);
		box-shadow: var(--cs-shadow);
	}

	.cs-card h3 {
		margin: 12px 0 6px;
		font-size: 17px;
	}

	.cs-card p {
		margin: 0;
		color: var(--cs-mid);
		font-size: 15px;
	}

	.cs-step-number {
		width: 34px;
		height: 34px;
		border-radius: 10px;
		border: 1px solid var(--cs-border);
		display: grid;
		place-items: center;
		font-weight: 700;
		color: var(--cs-teal);
	}

	.cs-service-card {
		position: relative;
	}

	.cs-service-card::before {
		content: '';
		position: absolute;
		top: 0;
		left: 0;
		right: 0;
		height: 5px;
		background: linear-gradient(90deg, var(--cs-teal), var(--cs-accent));
		border-radius: 12px 12px 0 0;
	}

	.cs-service-card h3 {
		margin-top: 10px;
	}

	.cs-bullets {
		display: grid;
		gap: 12px;
	}

	.cs-bullet {
		display: grid;
		grid-template-columns: auto 1fr;
		gap: 12px;
		align-items: start;
		padding: 14px;
		background: var(--cs-white);
		border: 1px solid var(--cs-border);
		border-radius: 12px;
		box-shadow: 0 4px 14px rgba(7, 55, 66, 0.05);
	}

	.cs-dot {
		width: 14px;
		height: 14px;
		border-radius: 50%;
		border: 3px solid var(--cs-teal);
		margin-top: 4px;
	}

	.cs-trusted {
		color: var(--cs-white);
	}

	.cs-quote-card {
		background: rgba(255, 255, 255, 0.06);
		border: 1px solid rgba(255, 255, 255, 0.12);
		color: var(--cs-white);
	}

	.cs-quote-card p {
		color: rgba(255, 255, 255, 0.85);
	}

	.cs-quote-name {
		font-weight: 700;
		margin-top: 10px;
	}

	.cs-pricing-grid {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
		gap: 18px;
	}

	.cs-price-card {
		text-align: center;
		padding-top: 26px;
	}

	.cs-price-badge {
		display: inline-flex;
		align-items: center;
		gap: 10px;
		justify-content: center;
		padding: 10px 16px;
		border-radius: 12px;
		background: var(--cs-muted-bg);
		color: var(--cs-text);
		font-weight: 700;
	}

	.cs-price-features {
		text-align: left;
		margin: 18px 0;
		display: grid;
		gap: 10px;
		color: var(--cs-mid);
	}

	.cs-check {
		color: var(--cs-teal);
		font-weight: 800;
		margin-right: 8px;
	}

	.cs-form {
		background: var(--cs-muted-bg);
		border: 1px solid var(--cs-border);
		border-radius: var(--cs-radius);
		padding: 22px;
		box-shadow: 0 10px 30px rgba(7, 55, 66, 0.07);
	}

	.cs-form-grid {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
		gap: 16px 18px;
		margin-top: 16px;
	}

	.cs-field label {
		display: block;
		font-weight: 700;
		font-size: 14px;
		color: var(--cs-mid);
		margin-bottom: 6px;
	}

	.cs-field input,
	.cs-field select,
	.cs-field textarea {
		width: 100%;
		padding: 12px 13px;
		border-radius: 10px;
		border: 1px solid var(--cs-border);
		background: var(--cs-white);
		font-family: inherit;
		font-size: 15px;
	}

	.cs-field textarea {
		min-height: 110px;
		resize: vertical;
	}

	.cs-form-note {
		margin-top: 14px;
		padding: 12px 14px;
		background: var(--cs-white);
		border: 1px solid var(--cs-border);
		border-radius: 10px;
		color: var(--cs-mid);
		font-size: 14px;
	}

	.cs-footer {
		background: var(--cs-deep);
		color: rgba(255, 255, 255, 0.8);
		padding: 28px 0 18px;
	}

	.cs-footer-grid {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
		gap: 18px;
		align-items: start;
	}

	.cs-footer h4 {
		margin: 0 0 10px;
		color: var(--cs-white);
	}

	.cs-footer a {
		color: inherit;
	}

	.cs-footer .cs-brand-icon {
		border-color: var(--cs-white);
		color: var(--cs-white);
	}

	.cs-footer-bottom {
		margin-top: 18px;
		padding-top: 14px;
		border-top: 1px solid rgba(255, 255, 255, 0.12);
		font-size: 14px;
		display: flex;
		justify-content: space-between;
		flex-wrap: wrap;
		gap: 8px;
	}

	@media (max-width: 900px) {
		.cs-nav-inner {
			flex-wrap: wrap;
			justify-content: center;
		}

		.cs-nav-actions {
			width: 100%;
			justify-content: center;
		}

		.cs-hero {
			padding: 48px 0 34px;
		}

		.cs-section {
			padding: 44px 0;
		}
	}
	</style>
</head>
<body <?php body_class( 'cs-landing' ); ?>>
	<?php wp_body_open(); ?>
	<header class="cs-nav">
		<div class="cs-container cs-nav-inner">
			<div class="cs-brand">
				<img class="cs-logo-img" src="<?php echo esc_url( get_template_directory_uri() . '/assets/cs-logo.svg' ); ?>" alt="CourtSync logo" />
				CourtSync
			</div>
			<nav class="cs-nav-links" aria-label="Primary">
				<a href="#how-it-works">How it works</a>
				<a href="#services">Services</a>
				<a href="#why">Why CourtSync</a>
				<a href="#pricing">Pricing</a>
			</nav>
			<div class="cs-nav-actions">
				<a class="cs-btn cs-btn-primary" href="#quote">Get a Quote</a>
			</div>
		</div>
	</header>

	<main>
		<section id="hero" class="cs-hero">
			<div class="cs-container">
				<div class="cs-pill">
					<span>Trusted court filings & delivery since 2010</span>
				</div>
				<h1>Secure Legal Document Delivery with <em>Court-Ready Proof</em></h1>
				<p>Submit your documents online and our registered process servers will deliver them with GPS proof and court-ready affidavits. We are efficient, reliable, and responsive.</p>
				<div class="cs-hero-actions">
					<a class="cs-btn cs-btn-primary" href="#quote">Get a quote</a>
					<a class="cs-btn cs-btn-muted" href="#why">Why CourtSync?</a>
				</div>
				<div class="cs-subnote">Real-time updates · Court-ready proof</div>
			</div>
		</section>

		<section id="how-it-works" class="cs-section light">
			<div class="cs-container">
				<div class="cs-section-header">
					<h2>How it works</h2>
					<p>Simple online submission with real-time tracking every step of the way.</p>
				</div>
				<div class="cs-grid">
					<div class="cs-card">
						<div class="cs-step-number">01</div>
						<h3>Submit or Upload</h3>
						<p>Upload documents or enter case details through the secure portal.</p>
					</div>
					<div class="cs-card">
						<div class="cs-step-number">02</div>
						<h3>Track in Real Time</h3>
						<p>GPS tracking and live status updates for every serve or filing.</p>
					</div>
					<div class="cs-card">
						<div class="cs-step-number">03</div>
						<h3>Secure Delivery</h3>
						<p>Registered, vetted servers deliver with compliance and speed.</p>
					</div>
					<div class="cs-card">
						<div class="cs-step-number">04</div>
						<h3>Court-Ready Proof</h3>
						<p>Receive court-ready affidavits, photos, and timestamps instantly.</p>
					</div>
				</div>
			</div>
		</section>

		<section id="services" class="cs-section sand">
			<div class="cs-container">
				<div class="cs-section-header">
					<h2>Comprehensive Legal Logistics Services</h2>
					<p>From standard serves to enterprise compliance, we handle deliveries nationwide.</p>
				</div>
				<div class="cs-grid">
					<div class="cs-card cs-service-card">
						<h3>Legal Document Delivery</h3>
						<p>Process serving with meticulous documentation and evidence.</p>
					</div>
					<div class="cs-card cs-service-card">
						<h3>Court Filings & Courier Service</h3>
						<p>Door-to-door couriers and same-day filings with proof of receipt.</p>
					</div>
					<div class="cs-card cs-service-card">
						<h3>Proof of Service & Affidavits</h3>
						<p>Digital affidavits, photos, and GPS proof uploaded to your case.</p>
					</div>
					<div class="cs-card cs-service-card">
						<h3>Rush & Priority Service</h3>
						<p>Expedited delivery windows with dedicated couriers.</p>
					</div>
					<div class="cs-card cs-service-card">
						<h3>Enterprise (Bulk Deploy)</h3>
						<p>High-volume document serving with centralized reporting.</p>
					</div>
					<div class="cs-card cs-service-card">
						<h3>Returns & Non-Service</h3>
						<p>Documented attempts, tenant verification, and reasoned returns.</p>
					</div>
				</div>
			</div>
		</section>

		<section id="why" class="cs-section">
			<div class="cs-container">
				<div class="cs-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); align-items: start; gap: 22px;">
					<div>
						<div class="cs-section-header" style="text-align: left; margin-bottom: 14px;">
							<h2>Why CourtSync?</h2>
							<p>Everything you need to keep matters moving: verified servers, real-time proofs, and enterprise-ready reporting.</p>
						</div>
						<div class="cs-card" style="margin-bottom: 12px;">
							<div style="font-weight: 700; margin-bottom: 6px; color: var(--cs-teal);">Know every attempt</div>
							<p style="margin: 0;">Every delivery attempt is recorded with date, time, and GPS coordinates for airtight proof of diligence.</p>
						</div>
						<a class="cs-btn cs-btn-primary" href="#pricing" style="width: 100%; max-width: 260px;">See pricing</a>
					</div>
					<div class="cs-bullets">
						<div class="cs-bullet">
							<div class="cs-dot"></div>
							<div>
								<div style="font-weight: 700;">Verified & Vetted Couriers</div>
								<p>Registered process servers with background checks and compliance training.</p>
							</div>
						</div>
						<div class="cs-bullet">
							<div class="cs-dot"></div>
							<div>
								<div style="font-weight: 700;">Documented Proof of Delivery</div>
								<p>Photos, timestamps, and GPS proof attached to every job.</p>
							</div>
						</div>
						<div class="cs-bullet">
							<div class="cs-dot"></div>
							<div>
								<div style="font-weight: 700;">Responsibility & Verification</div>
								<p>Mandatory checklist per serve ensures courtroom-ready affidavits.</p>
							</div>
						</div>
						<div class="cs-bullet">
							<div class="cs-dot"></div>
							<div>
								<div style="font-weight: 700;">Platform integrations</div>
								<p>Workflows tuned for Evictions, Foreclosure, and Debt Collection teams.</p>
							</div>
						</div>
						<div class="cs-bullet">
							<div class="cs-dot"></div>
							<div>
								<div style="font-weight: 700;">Enterprise-Grade Security</div>
								<p>Encrypted data handling and auditable delivery history.</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<section id="testimonials" class="cs-section dark">
			<div class="cs-container">
				<div class="cs-section-header">
					<h2 class="cs-trusted">Trusted by Legal Professionals</h2>
					<p>Firms and property teams rely on CourtSync for reliable service of process and affidavits.</p>
				</div>
				<div class="cs-grid">
					<div class="cs-card cs-quote-card">
						<h3>“</h3>
						<p>CourtSync has transformed how we serve legal documents. The proof of service they provide is accepted without question in every court.</p>
						<div class="cs-quote-name">Adebayo Okonkwo - Senior Partner, Legal Counsel</div>
					</div>
					<div class="cs-card cs-quote-card">
						<h3>“</h3>
						<p>As a realtor, serving notices to tenants was always a challenge. CourtSync makes it simple, secure, and legally sound.</p>
						<div class="cs-quote-name">Chioma Nwankwo - Real Estate Managing Director</div>
					</div>
					<div class="cs-card cs-quote-card">
						<h3>“</h3>
						<p>The geo-tagged delivery and recipient verification give us complete confidence in our compliance documentation.</p>
						<div class="cs-quote-name">Ibrahim Hassan - Compliance Officer, Financial Services</div>
					</div>
					<div class="cs-card cs-quote-card">
						<h3>“</h3>
						<p>We handle hundreds of statutory notices monthly. CourtSync's enterprise solution scaled perfectly with our needs.</p>
						<div class="cs-quote-name">Folake Adeleke - Operations Director, SME</div>
					</div>
				</div>
			</div>
		</section>

		<section id="pricing" class="cs-section light">
			<div class="cs-container">
				<div class="cs-section-header">
					<h2>Transparent Pricing</h2>
					<p>Straightforward pricing with dedicated account managers for enterprise needs.</p>
				</div>
				<div class="cs-pricing-grid">
					<div class="cs-card cs-price-card">
						<div class="cs-price-badge">Standard Delivery</div>
						<div class="cs-price-features">
							<div><span class="cs-check">•</span>Effective to process</div>
							<div><span class="cs-check">•</span>Rush available</div>
							<div><span class="cs-check">•</span>Same day available</div>
							<div><span class="cs-check">•</span>Affidavit provided</div>
							<div><span class="cs-check">•</span>Attempted verification</div>
						</div>
						<a class="cs-btn cs-btn-muted" href="#quote">Get started</a>
					</div>
					<div class="cs-card cs-price-card" style="border: 2px solid var(--cs-teal); box-shadow: var(--cs-shadow);">
						<div class="cs-price-badge">Popular</div>
						<div style="font-weight: 700; font-size: 18px; margin-top: 6px; color: var(--cs-teal);">Legal / Court Documents</div>
						<div class="cs-price-features">
							<div><span class="cs-check">•</span>Average delivery 48 hours</div>
							<div><span class="cs-check">•</span>Rush / same day available</div>
							<div><span class="cs-check">•</span>Photos, timestamps, GPS</div>
							<div><span class="cs-check">•</span>Affidavit on every serve</div>
							<div><span class="cs-check">•</span>Attempted verification</div>
						</div>
						<a class="cs-btn cs-btn-primary" href="#quote">Request a quote</a>
					</div>
					<div class="cs-card cs-price-card">
						<div class="cs-price-badge">Enterprise & Bulk</div>
						<div class="cs-price-features">
							<div><span class="cs-check">•</span>Volume discounts</div>
							<div><span class="cs-check">•</span>Dedicated account team</div>
							<div><span class="cs-check">•</span>Custom service-levels</div>
							<div><span class="cs-check">•</span>Site visits for verification</div>
							<div><span class="cs-check">•</span>Managed affidavits</div>
						</div>
						<a class="cs-btn cs-btn-muted" href="#quote">Talk with us</a>
					</div>
				</div>
			</div>
		</section>

		<section id="quote" class="cs-section sand">
			<div class="cs-container">
				<div class="cs-section-header">
					<h2>Get a Quote</h2>
					<p>Tell us about your job. We will confirm the turnaround and provide a transparent cost.</p>
				</div>
				<div class="cs-form">
					<?php
					$cs_quote_status = isset( $_GET['quote_status'] ) ? sanitize_text_field( wp_unslash( $_GET['quote_status'] ) ) : '';
					if ( 'success' === $cs_quote_status ) :
						?>
						<div class="cs-form-note" style="border-left: 4px solid var(--cs-teal); font-weight: 600;">Thanks! Your quote request was received. We will follow up shortly.</div>
						<?php
					elseif ( 'error' === $cs_quote_status ) :
						?>
						<div class="cs-form-note" style="border-left: 4px solid #b00020; font-weight: 600; color: #b00020;">We could not submit your request. Please try again.</div>
						<?php
					endif;
					?>
					<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
						<?php wp_nonce_field( 'cs_quote_submit', 'cs_quote_nonce' ); ?>
						<input type="hidden" name="action" value="cs_quote_submit" />
						<input type="hidden" name="redirect_to" value="<?php echo esc_url( home_url( '/' ) ); ?>" />
						<div class="cs-form-grid">
							<div class="cs-field">
								<label for="full-name">Full name</label>
								<input id="full-name" name="full-name" type="text" placeholder="Enter full name" />
							</div>
							<div class="cs-field">
								<label for="company">Company / Organization</label>
								<input id="company" name="company" type="text" placeholder="Company name" />
							</div>
							<div class="cs-field">
								<label for="email">Email</label>
								<input id="email" name="email" type="email" placeholder="name@email.com" />
							</div>
							<div class="cs-field">
								<label for="phone">Phone number</label>
								<input id="phone" name="phone" type="tel" placeholder="(555) 555-5555" />
							</div>
							<div class="cs-field">
								<label for="document">Document details</label>
								<input id="document" name="document" type="text" placeholder="Type of document" />
							</div>
							<div class="cs-field">
								<label for="service-type">Service type</label>
								<select id="service-type" name="service-type">
									<option>Legal delivery</option>
									<option>Process serving</option>
									<option>Court filing</option>
									<option>Courier</option>
									<option>Enterprise / bulk</option>
								</select>
							</div>
							<div class="cs-field" style="grid-column: 1 / -1;">
								<label for="address">Service address</label>
								<input id="address" name="address" type="text" placeholder="Street address, city, state, ZIP" />
							</div>
							<div class="cs-field" style="grid-column: 1 / -1;">
								<label for="notes">Job details</label>
								<textarea id="notes" name="notes" placeholder="Please confirm if the address or resident has changed, any special instructions, or deadlines."></textarea>
							</div>
						</div>
						<div class="cs-form-note">We respect your time. All fields above help us confirm pricing quickly and avoid follow-up questions.</div>
						<div style="margin-top: 16px; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
							<button type="submit" class="cs-btn cs-btn-primary">Submit request</button>
							<div style="font-size: 14px; color: var(--cs-mid);">Need to speak now? Call +2348161518567</div>
						</div>
					</form>
				</div>
			</div>
		</section>
	</main>

	<footer class="cs-footer">
		<div class="cs-container">
			<div class="cs-footer-grid">
				<div>
					<div class="cs-brand">
						<img class="cs-logo-img" src="<?php echo esc_url( get_template_directory_uri() . '/assets/cs-logo.svg' ); ?>" alt="CourtSync logo" />
						CourtSync
					</div>
					<p style="margin: 10px 0 0;">Legal document delivery and courier services with court-ready proof.</p>
				</div>
				<div>
					<h4>Contact</h4>
					<div>ebereokens@gmail.com</div>
					<div>+2348161518567</div>
					<div>E8, Abba Gana, Congress Court, Sunnyvale Estate, Lokogoma,<br />FCT-Abuja, Nigeria</div>
				</div>
				<div>
					<h4>Quick links</h4>
					<div><a href="#why">Why CourtSync</a></div>
					<div><a href="#services">Services</a></div>
					<div><a href="#pricing">Pricing</a></div>
					<div><a href="#quote">Get a quote</a></div>
				</div>
			</div>
			<div class="cs-footer-bottom">
				<span>© <?php echo date( 'Y' ); ?> CourtSync. All rights reserved. Developed by <a href="https://chojitechnologysolutions.com" target="_blank" rel="noopener noreferrer">CTS</a>.</span>
				<a href="#hero">Back to top</a>
			</div>
		</div>
	</footer>

	<?php wp_footer(); ?>
</body>
</html>
