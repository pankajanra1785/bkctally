<?php
/**
 * Demo CPT rows + Elementor home/contact trees (English, professional layout).
 *
 * @package BKC_Tally
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @param string $url URL.
 * @return array
 */
function bkc_tally_demo_el_url( $url ) {
	return array(
		'url'               => $url,
		'is_external'       => '',
		'nofollow'          => '',
		'custom_attributes' => '',
	);
}

/**
 * @return array
 */
function bkc_tally_demo_get_courses_data() {
	return array(
		array(
			'title'   => 'Tally Prime Professional Foundation',
			'slug'    => 'tally-prime-professional-foundation',
			'dur'     => '8 weeks',
			'price'   => '₹4,900',
			'short'   => 'Company creation, ledgers, vouchers, inventory, GST-ready invoicing, and core financial reports — built for first-job readiness.',
			'content' => '<p>Ideal for freshers and career switchers. Every module is taught on live data patterns used by SMEs in Delhi NCR. You will finish with a portfolio-ready set of books and confidence to operate independently in an accounts team.</p><ul><li>Company, groups, ledgers, and cost centres</li><li>Sales / purchase cycles with inventory</li><li>Bank reconciliation and shortcuts</li><li>Printing, exports, and backup discipline</li></ul>',
		),
		array(
			'title'   => 'Advanced Tally Prime with GST & E-Invoicing',
			'slug'    => 'advanced-tally-gst-einvoice',
			'dur'     => '12 weeks',
			'price'   => '₹7,200',
			'short'   => 'Deep GST configuration, e-way bill touchpoints, e-invoice awareness, and month-end close routines inside Tally.',
			'content' => '<p>Designed for working accountants who want fewer fire-fights at month-end. We stress reconciliation habits, ITC hygiene, and clean mapping between portal work and books.</p>',
		),
		array(
			'title'   => 'GST Return Filing Masterclass (Portal + Tally)',
			'slug'    => 'gst-return-filing-masterclass',
			'dur'     => '6 weeks',
			'price'   => '₹3,600',
			'short'   => 'GSTR-1 / 3B preparation, ITC matching concepts, notices 101, and practical checklists before you hit “Submit”.',
			'content' => '<p>Case-driven sessions for retailers, service providers, and job-work scenarios. You will understand what to verify before filing, not just which buttons to press.</p>',
		),
		array(
			'title'   => 'Income Tax, ITR & Tax Planning Essentials',
			'slug'    => 'income-tax-itr-essentials',
			'dur'     => '8 weeks',
			'price'   => '₹3,400',
			'short'   => 'Salary, house property, capital gains, and business income — form selection, documentation, and e-filing workflow.',
			'content' => '<p>Perfect for staff who support CA firms or in-house finance teams. We connect theory to the forms you will actually use.</p>',
		),
		array(
			'title'   => 'MS Excel for Finance & Accounts',
			'slug'    => 'ms-excel-finance-accounts',
			'dur'     => '5 weeks',
			'price'   => '₹2,600',
			'short'   => 'Tables, pivots, XLOOKUP / INDEX-MATCH, reconciliation models, and presentation-ready dashboards.',
			'content' => '<p>Built for accountants who live in spreadsheets. Bring your messy exports — we turn them into repeatable templates.</p>',
		),
		array(
			'title'   => 'Payroll, Statutory Deductions & Paysheets',
			'slug'    => 'payroll-statutory-paysheets',
			'dur'     => '4 weeks',
			'price'   => '₹2,800',
			'short'   => 'Salary structures, PF/ESI basics, payslip logic, and month-end payroll close in Tally / Excel.',
			'content' => '<p>Small teams and growing startups use this program to professionalise payroll without expensive software on day one.</p>',
		),
		array(
			'title'   => 'Accounting Fundamentals (Non-Commerce Welcome)',
			'slug'    => 'accounting-fundamentals-non-commerce',
			'dur'     => '8 weeks',
			'price'   => '₹3,200',
			'short'   => 'Debit/credit intuition, final accounts, and reading a balance sheet — no prior commerce background required.',
			'content' => '<p>We slow down where traditional colleges rush. You will practise until the language of accounts feels natural.</p>',
		),
		array(
			'title'   => 'E-Way Bill, E-Invoice & Compliance Timeline',
			'slug'    => 'eway-einvoice-compliance',
			'dur'     => '2 weeks',
			'price'   => '₹1,900',
			'short'   => 'When each instrument applies, common errors, and how to keep your trail audit-friendly.',
			'content' => '<p>Fast-track revision for business owners and semi-senior staff who need clarity without a three-month commitment.</p>',
		),
		array(
			'title'   => 'Certificate in Computerized Accounting (CCA)',
			'slug'    => 'certificate-computerized-accounting',
			'dur'     => '6 months',
			'price'   => '₹12,500',
			'short'   => 'Structured pathway: manual books → Tally → GST returns touchpoints → Excel → mock office projects.',
			'content' => '<p>Our flagship integrated track for students who want a single enrollment that mirrors real workplace sequencing. Includes periodic assessments and a capstone project.</p>',
		),
		array(
			'title'   => 'Weekend Executive Batch — Accounts Stack',
			'slug'    => 'weekend-executive-accounts-stack',
			'dur'     => '16 weekends',
			'price'   => '₹9,800',
			'short'   => 'For working professionals: condensed labs covering Tally, GST practicals, and Excel automation patterns.',
			'content' => '<p>Saturday–Sunday schedule at Dwarka Mor. Homework is designed to fit around full-time jobs.</p>',
		),
	);
}

/**
 * @return array
 */
function bkc_tally_demo_get_services_data() {
	return array(
		array(
			'title'   => 'Income Tax Return (ITR) Filing',
			'slug'    => 'itr-filing',
			'scope'   => 'Typically 3–7 working days',
			'fee'     => 'Fees on consultation',
			'short'   => 'Salaried, business, capital gains, and foreign assets disclosure support with clear document checklists.',
			'content' => '<p>We review income characterization, deductions, and carry-forwards before filing. You receive a concise summary of what was filed and why.</p>',
		),
		array(
			'title'   => 'GST Registration, Amendment & Cancellation',
			'slug'    => 'gst-registration-amendment',
			'scope'   => '5–12 working days (case dependent)',
			'fee'     => 'Govt. fees as applicable',
			'short'   => 'New registrations, core field amendments, voluntary cancellation, and transition planning.',
			'content' => '<p>Portal drafting, query handling, and post-approval steps so you are not stuck after the certificate arrives.</p>',
		),
		array(
			'title'   => 'GST Monthly / Quarterly Return Support',
			'slug'    => 'gst-return-support',
			'scope'   => 'Recurring',
			'fee'     => 'Retainer or per-return',
			'short'   => 'GSTR-1, GSTR-3B, reconciliation memos, and ITC hygiene reviews tied to your books.',
			'content' => '<p>We align filing calendars with your billing volume and software stack — Tally, Zoho, or others.</p>',
		),
		array(
			'title'   => 'Bookkeeping & Year-End Finalisation',
			'slug'    => 'bookkeeping-year-end',
			'scope'   => 'Monthly / annual',
			'fee'     => 'Scope-based',
			'short'   => 'Bank recs, ledgers, trial balance, and tax-ready working files for audit or ITR.',
			'content' => '<p>We can operate as an extension of your internal team or take over hygiene projects before statutory deadlines.</p>',
		),
		array(
			'title'   => 'Private Limited / LLP Incorporation Advisory',
			'slug'    => 'company-llp-incorporation',
			'scope'   => '10–25 working days',
			'fee'     => 'Stamping & govt. charges extra',
			'short'   => 'Name strategy, MOA/AOA basics, DIN, and first compliance calendar after incorporation.',
			'content' => '<p>Start-up friendly: we explain what you are signing, not just collect signatures.</p>',
		),
		array(
			'title'   => 'ROC Filings & Event-Based Compliances',
			'slug'    => 'roc-filings',
			'scope'   => 'As per MCA timeline',
			'fee'     => 'Per form / engagement',
			'short'   => 'ADT-1, DIR-12, MGT-7/AOC-4 where applicable — drafting support for smaller companies.',
			'content' => '<p>We focus on clean documentation packs that your board and auditors can follow.</p>',
		),
		array(
			'title'   => 'MSME / Udyam Registration',
			'slug'    => 'msme-udyam',
			'scope'   => '2–5 working days',
			'fee'     => 'Nominal professional fee',
			'short'   => 'Eligibility review, NIC mapping, and certificate download with next-step guidance.',
			'content' => '<p>We help you avoid the most common rejection reasons on the Udyam portal.</p>',
		),
		array(
			'title'   => 'TDS Returns, Certificates & 26AS Reconciliation',
			'slug'    => 'tds-returns-26as',
			'scope'   => 'Quarterly',
			'fee'     => 'Volume-based',
			'short'   => '24Q / 26Q / 27Q touchpoints, Form 16/16A coordination, and mismatch resolution playbooks.',
			'content' => '<p>Especially useful for SMEs that deduct TDS but lack a full-time compliance manager.</p>',
		),
		array(
			'title'   => 'Tax Notices — First Response Strategy',
			'slug'    => 'tax-notice-response',
			'scope'   => 'Urgent / planned',
			'fee'     => 'Matter-based',
			'short'   => 'Structured reply drafting support for common GST and income-tax queries (non-litigation stage).',
			'content' => '<p>We help you separate noise from risk, gather evidence, and respond with a clear narrative.</p>',
		),
		array(
			'title'   => 'Internal Controls & Process Documentation',
			'slug'    => 'internal-controls-documentation',
			'scope'   => 'Project-based',
			'fee'     => 'Proposal after scoping call',
			'short'   => 'Lightweight SOPs for billing, expenses, and month-end close — ideal before you scale headcount.',
			'content' => '<p>Founders use this when spreadsheets are no longer enough but a Big Four engagement is premature.</p>',
		),
	);
}

/**
 * @return array
 */
function bkc_tally_demo_build_contact_elements() {
	$addr = esc_html( get_theme_mod( 'bkc_address', 'Dwarka Mor, New Delhi' ) );
	return array(
		bkc_tally_demo_section_boxed(
			array(
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'heading',
					'settings'   => array(
						'title'       => 'Contact BKC Tally',
						'header_size' => 'h1',
						'align'       => 'center',
						'size'        => 'large',
					),
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'text-editor',
					'settings'   => array(
						'editor' => '<p style="text-align:center;max-width:640px;margin-left:auto;margin-right:auto;font-size:1.05rem;line-height:1.7;color:#475569;">Visit us at <strong>' . $addr . '</strong>. For course admissions and CA services, the fastest response is usually WhatsApp or phone — or use the form below.</p><p style="text-align:center;"><strong>Map area:</strong> embed Google Maps or drop a branded location image in place of the dashed placeholder.</p>',
					),
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'text-editor',
					'settings'   => array(
						'editor' => '<div style="min-height:260px;border:2px dashed #94a3b8;border-radius:16px;display:flex;align-items:center;justify-content:center;background:linear-gradient(180deg,#f8fafc,#f1f5f9);color:#64748b;text-align:center;padding:2rem;">Drop your <strong>Google Maps</strong> widget or a high-resolution exterior photo here.</div>',
					),
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'bkc_quick_inquiry',
					'settings'   => array(
						'heading' => 'Send a message',
						'context' => 'contact-page',
						'post_id' => 0,
					),
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'bkc_cta_buttons',
					'settings'   => array(
						'use_customizer'   => 'yes',
						'whatsapp_message' => 'Hello BKC Tally — I am writing from the contact page.',
					),
				),
			),
			array(
				'padding' => array(
					'unit'     => 'px',
					'top'      => '48',
					'bottom'   => '72',
					'left'     => '0',
					'right'    => '0',
					'isLinked' => false,
				),
			)
		),
	);
}

/**
 * @param string $courses_url  Archive URL.
 * @param string $services_url Archive URL.
 * @return array
 */
function bkc_tally_demo_build_home_elements( $courses_url, $services_url ) {
	$ticker = array(
		array( '_id' => bkc_tally_demo_eid(), 'line' => 'New Tally Prime & GST batches — Dwarka Mor, Delhi' ),
		array( '_id' => bkc_tally_demo_eid(), 'line' => 'Chartered accountant desk for ITR, GST, ROC & bookkeeping' ),
		array( '_id' => bkc_tally_demo_eid(), 'line' => 'Weekend executive programme for working professionals' ),
		array( '_id' => bkc_tally_demo_eid(), 'line' => 'Update phone, WhatsApp & address anytime in Appearance → Customize' ),
	);

	$trust_cols = array(
		array(
			array(
				'id'         => bkc_tally_demo_eid(),
				'elType'     => 'widget',
				'widgetType' => 'text-editor',
				'settings'   => array(
					'editor' => '<div style="text-align:center;padding:0.5rem;color:#f1f5f9;"><span style="display:block;font-size:0.75rem;letter-spacing:0.12em;text-transform:uppercase;color:#d4a84b;font-weight:700;">Institute</span><strong style="display:block;margin-top:0.35rem;font-size:1.05rem;">Hands-on lab training</strong><span style="opacity:0.88;font-size:0.9rem;">Real Tally workflows, not slide-only theory.</span></div>',
				),
			),
		),
		array(
			array(
				'id'         => bkc_tally_demo_eid(),
				'elType'     => 'widget',
				'widgetType' => 'text-editor',
				'settings'   => array(
					'editor' => '<div style="text-align:center;padding:0.5rem;color:#f1f5f9;"><span style="display:block;font-size:0.75rem;letter-spacing:0.12em;text-transform:uppercase;color:#d4a84b;font-weight:700;">Practice</span><strong style="display:block;margin-top:0.35rem;font-size:1.05rem;">CA-led compliance</strong><span style="opacity:0.88;font-size:0.9rem;">Disciplined filing calendars &amp; documentation.</span></div>',
				),
			),
		),
		array(
			array(
				'id'         => bkc_tally_demo_eid(),
				'elType'     => 'widget',
				'widgetType' => 'text-editor',
				'settings'   => array(
					'editor' => '<div style="text-align:center;padding:0.5rem;color:#f1f5f9;"><span style="display:block;font-size:0.75rem;letter-spacing:0.12em;text-transform:uppercase;color:#d4a84b;font-weight:700;">Location</span><strong style="display:block;margin-top:0.35rem;font-size:1.05rem;">Dwarka Mor</strong><span style="opacity:0.88;font-size:0.9rem;">Accessible for West Delhi learners &amp; SMEs.</span></div>',
				),
			),
		),
		array(
			array(
				'id'         => bkc_tally_demo_eid(),
				'elType'     => 'widget',
				'widgetType' => 'text-editor',
				'settings'   => array(
					'editor' => '<div style="text-align:center;padding:0.5rem;color:#f1f5f9;"><span style="display:block;font-size:0.75rem;letter-spacing:0.12em;text-transform:uppercase;color:#d4a84b;font-weight:700;">Support</span><strong style="display:block;margin-top:0.35rem;font-size:1.05rem;">Admissions &amp; desk</strong><span style="opacity:0.88;font-size:0.9rem;">Call, WhatsApp, or enquiry form — same day callback aim.</span></div>',
				),
			),
		),
	);

	$stat_cols = array(
		array(
			array(
				'id'         => bkc_tally_demo_eid(),
				'elType'     => 'widget',
				'widgetType' => 'counter',
				'settings'   => array(
					'starting_number' => 0,
					'ending_number'   => 15,
					'title'           => 'Years of combined training & advisory',
					'title_tag'       => 'div',
					'align'           => 'center',
				),
			),
		),
		array(
			array(
				'id'         => bkc_tally_demo_eid(),
				'elType'     => 'widget',
				'widgetType' => 'counter',
				'settings'   => array(
					'starting_number' => 0,
					'ending_number'   => 2000,
					'suffix'          => '+',
					'title'           => 'Learners trained (rolling)',
					'title_tag'       => 'div',
					'align'           => 'center',
				),
			),
		),
		array(
			array(
				'id'         => bkc_tally_demo_eid(),
				'elType'     => 'widget',
				'widgetType' => 'counter',
				'settings'   => array(
					'starting_number' => 0,
					'ending_number'   => 500,
					'suffix'          => '+',
					'title'           => 'Compliance files handled',
					'title_tag'       => 'div',
					'align'           => 'center',
				),
			),
		),
		array(
			array(
				'id'         => bkc_tally_demo_eid(),
				'elType'     => 'widget',
				'widgetType' => 'counter',
				'settings'   => array(
					'starting_number' => 0,
					'ending_number'   => 98,
					'suffix'          => '%',
					'title'           => 'Clients who renew retainers',
					'title_tag'       => 'div',
					'align'           => 'center',
				),
			),
		),
	);

	$why_cols = array(
		array(
			array(
				'id'         => bkc_tally_demo_eid(),
				'elType'     => 'widget',
				'widgetType' => 'icon-box',
				'settings'   => array(
					'selected_icon'    => array( 'value' => 'fas fa-layer-group', 'library' => 'fa-solid' ),
					'title_text'       => 'One roof: learn & comply',
					'description_text' => 'Students build job skills while founders next door can speak to the same team about GST, ITR, or ROC — fewer hand-offs, clearer accountability.',
					'view'             => 'stacked',
					'shape'            => 'rounded',
				),
			),
		),
		array(
			array(
				'id'         => bkc_tally_demo_eid(),
				'elType'     => 'widget',
				'widgetType' => 'icon-box',
				'settings'   => array(
					'selected_icon'    => array( 'value' => 'fas fa-user-check', 'library' => 'fa-solid' ),
					'title_text'       => 'Mentors who work on live files',
					'description_text' => 'Instructors bring current compliance and bookkeeping experience into class — you are not learning from a textbook frozen in 2015.',
					'view'             => 'stacked',
					'shape'            => 'rounded',
				),
			),
		),
		array(
			array(
				'id'         => bkc_tally_demo_eid(),
				'elType'     => 'widget',
				'widgetType' => 'icon-box',
				'settings'   => array(
					'selected_icon'    => array( 'value' => 'fas fa-shield-alt', 'library' => 'fa-solid' ),
					'title_text'       => 'Documentation-first mindset',
					'description_text' => 'Whether it is an exam project or a notice response, we train you to leave an audit trail you can defend.',
					'view'             => 'stacked',
					'shape'            => 'rounded',
				),
			),
		),
	);

	$process_cols = array(
		array(
			array(
				'id'         => bkc_tally_demo_eid(),
				'elType'     => 'widget',
				'widgetType' => 'icon-box',
				'settings'   => array(
					'selected_icon'    => array( 'value' => 'fas fa-phone-alt', 'library' => 'fa-solid' ),
					'title_text'       => '1. Discover',
					'description_text' => 'Call, WhatsApp, or submit the enquiry form. We recommend a course or service lane based on your goals.',
					'view'             => 'stacked',
					'shape'            => 'circle',
				),
			),
		),
		array(
			array(
				'id'         => bkc_tally_demo_eid(),
				'elType'     => 'widget',
				'widgetType' => 'icon-box',
				'settings'   => array(
					'selected_icon'    => array( 'value' => 'fas fa-clipboard-list', 'library' => 'fa-solid' ),
					'title_text'       => '2. Scope',
					'description_text' => 'For services: checklist of documents and timeline. For courses: batch calendar, fees, and certification path.',
					'view'             => 'stacked',
					'shape'            => 'circle',
				),
			),
		),
		array(
			array(
				'id'         => bkc_tally_demo_eid(),
				'elType'     => 'widget',
				'widgetType' => 'icon-box',
				'settings'   => array(
					'selected_icon'    => array( 'value' => 'fas fa-chalkboard-teacher', 'library' => 'fa-solid' ),
					'title_text'       => '3. Deliver',
					'description_text' => 'Classroom labs with individual practice time, or structured CA desk milestones with transparent status updates.',
					'view'             => 'stacked',
					'shape'            => 'circle',
				),
			),
		),
		array(
			array(
				'id'         => bkc_tally_demo_eid(),
				'elType'     => 'widget',
				'widgetType' => 'icon-box',
				'settings'   => array(
					'selected_icon'    => array( 'value' => 'fas fa-handshake', 'library' => 'fa-solid' ),
					'title_text'       => '4. Sustain',
					'description_text' => 'Alumni doubt windows, retainer clients, and optional upskill modules when regulations shift.',
					'view'             => 'stacked',
					'shape'            => 'circle',
				),
			),
		),
	);

	$faq_tabs = array(
		array(
			'_id'         => bkc_tally_demo_eid(),
			'tab_title'   => 'Do you offer weekend or evening batches?',
			'tab_content' => '<p>Yes. Our <strong>Weekend Executive</strong> track is designed around Saturday–Sunday labs. Weekday evening slots are opened per batch demand — ask on WhatsApp for the current calendar.</p>',
		),
		array(
			'_id'         => bkc_tally_demo_eid(),
			'tab_title'   => 'Can beginners join if they are not from a commerce background?',
			'tab_content' => '<p>Absolutely. The <em>Accounting Fundamentals</em> and <em>Tally Foundation</em> programmes assume zero prior exposure. We move from plain-language intuition to voucher discipline before touching advanced GST.</p>',
		),
		array(
			'_id'         => bkc_tally_demo_eid(),
			'tab_title'   => 'Is the CA desk the same as the institute?',
			'tab_content' => '<p>Same brand, coordinated teams. Training admissions are handled by the institute desk; statutory filings and retainers are managed under the CA practice workflow with appropriate engagement letters.</p>',
		),
		array(
			'_id'         => bkc_tally_demo_eid(),
			'tab_title'   => 'Do you help with internship or job references?',
			'tab_content' => '<p>We share curated vacancy alerts from partner SMEs and CA firms. Final placement depends on your assessment scores and interview readiness — we do not guarantee a job, but we coach CV and interview basics.</p>',
		),
		array(
			'_id'         => bkc_tally_demo_eid(),
			'tab_title'   => 'What should I prepare before my first compliance meeting?',
			'tab_content' => '<p>Bring prior returns (if any), GST login access (if applicable), bank statements for the period, purchase/sales summaries, and any notices received. A concise checklist is emailed after you book a slot.</p>',
		),
		array(
			'_id'         => bkc_tally_demo_eid(),
			'tab_title'   => 'How do I add my hero video or brand photos?',
			'tab_content' => '<p>Edit this page with Elementor. Drop your YouTube URL inside the <strong>BKC — Hero (YouTube + enquiry)</strong> widget, and replace grey placeholders with Image or Gallery widgets wherever noted.</p>',
		),
	);

	$grid_settings = array(
		'posts_per_page' => 10,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'columns'        => '3',
		'columns_tablet' => '2',
		'columns_mobile' => '1',
	);

	return array(
		bkc_tally_demo_section_full(
			array(
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'bkc_offer_ticker',
					'settings'   => array(
						'items'               => $ticker,
						'fallback_customizer' => 'yes',
						'speed'               => array( 'unit' => 's', 'size' => 42 ),
						'bg_color'            => '#0a1628',
						'text_color'          => '#f8fafc',
					),
				),
			)
		),
		bkc_tally_demo_section_cols_full(
			$trust_cols,
			array(
				'background_background' => 'classic',
				'background_color'      => '#0a1628',
				'padding'               => array(
					'unit'     => 'px',
					'top'      => '28',
					'bottom'   => '28',
					'left'     => '24',
					'right'    => '24',
					'isLinked' => false,
				),
			)
		),
		bkc_tally_demo_section_full(
			array(
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'text-editor',
					'settings'   => array(
						'editor' => '<p style="text-align:center;margin:0 auto 0.25rem;max-width:920px;padding:0.65rem 1rem;background:rgba(10,22,40,0.06);border-radius:10px;font-size:0.92rem;color:#334155;"><strong>Video slot:</strong> Edit the hero widget below and paste your <em>YouTube link or video ID</em> — a cinematic background will autoplay (muted) once added.</p>',
					),
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'bkc_hero_youtube',
					'settings'   => array(
						'youtube_url'      => '',
						'title_text'       => 'Chartered expertise. Practical training.',
						'subtitle_text'    => 'BKC Tally — CA Practice & Accounting Institute · Dwarka Mor, New Delhi',
						'description_text' => 'We help you build a career in accounts with hands-on Tally, GST, and Excel labs — and we help businesses stay compliant with disciplined CA-led filings, bookkeeping, and advisory. One trusted partner for education and execution.',
						'cta_text'         => 'Explore all courses',
						'cta_link'         => bkc_tally_demo_el_url( $courses_url ),
						'show_form'        => 'yes',
						'form_heading'     => 'Request a call-back',
						'form_context'     => 'hero',
						'overlay_color'    => 'rgba(8, 18, 36, 0.78)',
						'min_height'       => array( 'unit' => 'vh', 'size' => 90 ),
					),
				),
			)
		),
		bkc_tally_demo_section_boxed(
			array(
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'bkc_section_heading',
					'settings'   => array(
						'eyebrow'  => 'Snapshot',
						'title'    => 'Numbers that reflect how we operate',
						'subtitle' => 'Illustrative milestones — replace with your audited figures anytime. The counters are editable Elementor widgets.',
						'align'    => 'center',
					),
				),
			),
			array(
				'padding'               => array(
					'unit'     => 'px',
					'top'      => '64',
					'bottom'   => '24',
					'left'     => '0',
					'right'    => '0',
					'isLinked' => false,
				),
				'background_background' => 'classic',
				'background_color'      => '#f8fafc',
			)
		),
		bkc_tally_demo_section_cols(
			$stat_cols,
			array(
				'padding'               => array(
					'unit'     => 'px',
					'top'      => '0',
					'bottom'   => '56',
					'left'     => '0',
					'right'    => '0',
					'isLinked' => false,
				),
				'background_background' => 'classic',
				'background_color'      => '#f8fafc',
			)
		),
		bkc_tally_demo_section_boxed(
			array(
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'divider',
					'settings'   => array(),
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'bkc_section_heading',
					'settings'   => array(
						'eyebrow'  => 'Why BKC Tally',
						'title'    => 'Built for serious learners and growing businesses',
						'subtitle' => 'We combine structured classroom rigour with the pace and precision expected from a professional CA practice. That dual lens shows up in how we teach, how we file, and how we document.',
						'align'    => 'center',
					),
				),
			),
			array(
				'padding' => array(
					'unit'     => 'px',
					'top'      => '32',
					'bottom'   => '16',
					'left'     => '0',
					'right'    => '0',
					'isLinked' => false,
				),
			)
		),
		bkc_tally_demo_section_cols(
			$why_cols,
			array(
				'padding' => array(
					'unit'     => 'px',
					'top'      => '8',
					'bottom'   => '56',
					'left'     => '0',
					'right'    => '0',
					'isLinked' => false,
				),
			)
		),
		bkc_tally_demo_section_boxed(
			array(
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'heading',
					'settings'   => array(
						'title'       => 'Who we work with every day',
						'header_size' => 'h2',
						'align'       => 'center',
					),
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'text-editor',
					'settings'   => array(
						'editor' => '<div style="max-width:820px;margin:0 auto;font-size:1.05rem;line-height:1.85;color:#475569;"><p><strong>Students &amp; job seekers</strong> — graduates, B.Com pass-outs, career restarters, and store managers who want structured proof of skills before interviews.</p><p><strong>MSMEs &amp; family businesses</strong> — traders, manufacturers, service firms, and startups that need predictable GST and income-tax handling without building a full internal finance team overnight.</p><p><strong>CA article assistants &amp; account executives</strong> — professionals who want sharper Tally speed, cleaner working papers, and confidence when dealing with portal deadlines.</p><p style="margin-bottom:0;">Every engagement starts with a candid conversation about where you are today and what “done” looks like in ninety days.</p></div>',
					),
				),
			),
			array(
				'padding' => array(
					'unit'     => 'px',
					'top'      => '24',
					'bottom'   => '48',
					'left'     => '0',
					'right'    => '0',
					'isLinked' => false,
				),
			)
		),
		bkc_tally_demo_section_two_col(
			array(
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'heading',
					'settings'   => array(
						'title'       => 'Training institute — skill-first, job-aware',
						'header_size' => 'h2',
					),
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'text-editor',
					'settings'   => array(
						'editor' => '<p style="line-height:1.8;color:#475569;">Our curriculum is sequenced the way real accounting teams onboard newcomers: master data first, then operational vouchers, then statutory touchpoints, then reporting. Doubt sessions are scheduled, not rushed.</p><p style="line-height:1.8;color:#475569;">You will see how a retail distributor, a service agency, and a small manufacturer differ — so you are not frozen when the interview case study changes.</p><ul style="line-height:1.75;color:#475569;"><li>Printed workbooks &amp; digital templates</li><li>Assessment checkpoints &amp; attendance discipline</li><li>Optional CV clinic for graduating batches</li></ul>',
					),
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'button',
					'settings'   => array(
						'text' => 'View course catalogue',
						'link' => bkc_tally_demo_el_url( $courses_url ),
						'size' => 'md',
					),
				),
			),
			array(
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'heading',
					'settings'   => array(
						'title'       => 'CA practice — calm compliance, clear letters',
						'header_size' => 'h2',
					),
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'text-editor',
					'settings'   => array(
						'editor' => '<p style="line-height:1.8;color:#475569;">We prefer fewer surprises: agreed timelines, written scopes, and proactive reminders before due dates. Whether you need a one-time ITR or a quarterly GST retainer, you will know what we need from you and when.</p><p style="line-height:1.8;color:#475569;">Complex matters are escalated transparently — if litigation or specialised valuation is required, we help you brief the right expert instead of pretending every issue fits a template.</p><ul style="line-height:1.75;color:#475569;"><li>Engagement letters &amp; privacy discipline</li><li>Document vault suggestions for SMEs</li><li>Coordination with your existing auditor if needed</li></ul>',
					),
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'button',
					'settings'   => array(
						'text' => 'Browse CA services',
						'link' => bkc_tally_demo_el_url( $services_url ),
						'size' => 'md',
					),
				),
			)
		),
		bkc_tally_demo_section_boxed(
			array(
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'bkc_section_heading',
					'settings'   => array(
						'eyebrow'  => 'How it works',
						'title'    => 'A straightforward journey — admissions or advisory',
						'subtitle' => 'No jargon-heavy funnels. Four clear steps from first touch to ongoing relationship.',
						'align'    => 'center',
					),
				),
			),
			array(
				'background_background' => 'classic',
				'background_color'      => '#f1f5f9',
				'padding'               => array(
					'unit'     => 'px',
					'top'      => '56',
					'bottom'   => '24',
					'left'     => '0',
					'right'    => '0',
					'isLinked' => false,
				),
			)
		),
		bkc_tally_demo_section_cols(
			$process_cols,
			array(
				'background_background' => 'classic',
				'background_color'      => '#f1f5f9',
				'padding'               => array(
					'unit'     => 'px',
					'top'      => '0',
					'bottom'   => '56',
					'left'     => '0',
					'right'    => '0',
					'isLinked' => false,
				),
			)
		),
		bkc_tally_demo_section_boxed(
			array(
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'bkc_section_heading',
					'settings'   => array(
						'eyebrow'  => 'Programmes',
						'title'    => 'Flagship courses & short modules',
						'subtitle' => 'From zero-to-job foundations to executive weekend stacks. Pricing and duration appear on each course card — customise everything under Dashboard → Courses.',
						'align'    => 'center',
					),
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'bkc_courses_grid',
					'settings'   => $grid_settings,
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'button',
					'settings'   => array(
						'text'  => 'See full course list',
						'link'  => bkc_tally_demo_el_url( $courses_url ),
						'align' => 'center',
						'size'  => 'lg',
					),
				),
			),
			array(
				'padding' => array(
					'unit'     => 'px',
					'top'      => '48',
					'bottom'   => '40',
					'left'     => '0',
					'right'    => '0',
					'isLinked' => false,
				),
			)
		),
		bkc_tally_demo_section_boxed(
			array(
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'bkc_section_heading',
					'settings'   => array(
						'eyebrow'  => 'Advisory',
						'title'    => 'CA services tailored to Indian SMEs',
						'subtitle' => 'Registration, recurring compliance, books clean-up, and structured responses to notices — described in plain English on each service detail page.',
						'align'    => 'center',
					),
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'bkc_services_grid',
					'settings'   => $grid_settings,
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'button',
					'settings'   => array(
						'text'  => 'Explore all services',
						'link'  => bkc_tally_demo_el_url( $services_url ),
						'align' => 'center',
						'size'  => 'lg',
					),
				),
			),
			array(
				'background_background' => 'classic',
				'background_color'      => '#eef2f7',
				'padding'               => array(
					'unit'     => 'px',
					'top'      => '56',
					'bottom'   => '56',
					'left'     => '0',
					'right'    => '0',
					'isLinked' => false,
				),
			)
		),
		bkc_tally_demo_section_boxed(
			array(
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'bkc_section_heading',
					'settings'   => array(
						'eyebrow'  => 'Social proof',
						'title'    => 'What learners and founders tell us',
						'subtitle' => 'Replace with your own testimonials anytime — edit text and add portrait photos inside each testimonial widget.',
						'align'    => 'center',
					),
				),
			),
			array(
				'padding' => array(
					'unit'     => 'px',
					'top'      => '32',
					'bottom'   => '16',
					'left'     => '0',
					'right'    => '0',
					'isLinked' => false,
				),
			)
		),
		bkc_tally_demo_section_cols(
			array(
				array(
					array(
						'id'         => bkc_tally_demo_eid(),
						'elType'     => 'widget',
						'widgetType' => 'testimonial',
						'settings'   => array(
							'testimonial_content' => 'The GST module finally clicked — especially ITC matching. I joined as a store supervisor and now handle full Tally for two outlets.',
							'testimonial_name'    => 'Neha Sharma',
							'testimonial_job'     => 'Accounts Executive, Retail',
							'testimonial_image'   => array( 'url' => '', 'id' => '' ),
						),
					),
				),
				array(
					array(
						'id'         => bkc_tally_demo_eid(),
						'elType'     => 'widget',
						'widgetType' => 'testimonial',
						'settings'   => array(
							'testimonial_content' => 'BKC Tally speaks like practitioners, not YouTube stars. Our ROC filing pack was organised exactly how our auditor wanted it.',
							'testimonial_name'    => 'Rahul Mehta',
							'testimonial_job'     => 'Director, Logistics SME',
							'testimonial_image'   => array( 'url' => '', 'id' => '' ),
						),
					),
				),
				array(
					array(
						'id'         => bkc_tally_demo_eid(),
						'elType'     => 'widget',
						'widgetType' => 'testimonial',
						'settings'   => array(
							'testimonial_content' => 'Weekend batch fit my IT job. The Excel + Tally combo project went straight onto my LinkedIn and helped me switch roles.',
							'testimonial_name'    => 'Aman Khurana',
							'testimonial_job'     => 'Finance Ops, SaaS startup',
							'testimonial_image'   => array( 'url' => '', 'id' => '' ),
						),
					),
				),
			),
			array(
				'padding' => array(
					'unit'     => 'px',
					'top'      => '0',
					'bottom'   => '56',
					'left'     => '0',
					'right'    => '0',
					'isLinked' => false,
				),
			)
		),
		bkc_tally_demo_section_boxed(
			array(
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'bkc_section_heading',
					'settings'   => array(
						'eyebrow'  => 'FAQ',
						'title'    => 'Questions we hear before someone walks in',
						'subtitle' => 'Accordion below is fully editable — add regulatory disclaimers as your CA advises.',
						'align'    => 'center',
					),
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'accordion',
					'settings'   => array( 'tabs' => $faq_tabs ),
				),
			),
			array(
				'background_background' => 'classic',
				'background_color'      => '#ffffff',
				'padding'               => array(
					'unit'     => 'px',
					'top'      => '48',
					'bottom'   => '56',
					'left'     => '0',
					'right'    => '0',
					'isLinked' => false,
				),
			)
		),
		bkc_tally_demo_section_boxed(
			array(
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'heading',
					'settings'   => array(
						'title'       => 'Trusted by teams who outgrow spreadsheets',
						'header_size' => 'h3',
						'align'       => 'center',
					),
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'text-editor',
					'settings'   => array(
						'editor' => '<div style="min-height:120px;border:2px dashed #cbd5e1;border-radius:14px;display:flex;align-items:center;justify-content:center;background:#fff;color:#64748b;text-align:center;padding:1.5rem;max-width:900px;margin:0 auto;"><div><strong>Logo strip placeholder</strong><br/>Add monochrome client or partner logos (Image widget gallery or carousel) for instant credibility.</div></div>',
					),
				),
			),
			array(
				'padding' => array(
					'unit'     => 'px',
					'top'      => '24',
					'bottom'   => '48',
					'left'     => '0',
					'right'    => '0',
					'isLinked' => false,
				),
			)
		),
		bkc_tally_demo_section_two_col(
			array(
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'heading',
					'settings'   => array(
						'title'       => 'Inside our Dwarka Mor campus',
						'header_size' => 'h2',
					),
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'text-editor',
					'settings'   => array(
						'editor' => '<p style="line-height:1.85;color:#475569;">Bright classrooms, lab benches with dual monitors, and quiet corners for one-on-one doubt clearing. We invest in airflow and ergonomics because three-hour Tally drills need focus.</p><p style="line-height:1.85;color:#475569;margin-bottom:0;"><strong>Your story here:</strong> add founder note, faculty bios, or affiliation badges in this column.</p>',
					),
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'bkc_cta_buttons',
					'settings'   => array(
						'use_customizer'   => 'yes',
						'whatsapp_message' => 'Hello BKC Tally — I would like to visit the institute.',
					),
				),
			),
			array(
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'heading',
					'settings'   => array(
						'title'       => 'Photo / video gallery slot',
						'header_size' => 'h3',
					),
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'text-editor',
					'settings'   => array(
						'editor' => '<div style="min-height:320px;border:2px dashed #d4a84b;border-radius:16px;background:linear-gradient(145deg,#f8fafc,#eef2ff);display:flex;align-items:center;justify-content:center;text-align:center;padding:1.75rem;color:#0f172a;"><div><strong>Replace with Image, Gallery, or Video widget</strong><br/>Show classroom, faculty, student projects, or a guided virtual tour.</div></div>',
					),
				),
			)
		),
		bkc_tally_demo_section_boxed(
			array(
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'heading',
					'settings'   => array(
						'title'       => 'Certificates, awards & press (banner area)',
						'header_size' => 'h3',
						'align'       => 'center',
					),
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'text-editor',
					'settings'   => array(
						'editor' => '<div style="min-height:220px;background:linear-gradient(120deg,#0a1628 0%,#1e3a5f 50%,#0a1628 100%);color:#e2e8f0;display:flex;align-items:center;justify-content:center;border-radius:16px;text-align:center;padding:2.5rem 1.5rem;font-size:1.05rem;line-height:1.6;box-shadow:0 24px 60px rgba(10,22,40,0.25);"><div><strong style="color:#d4a84b;">Premium banner slot</strong><br/>Drop a single wide image (certificates collage, news clipping, or award photo) for maximum impact.</div></div>',
					),
				),
			),
			array(
				'padding' => array(
					'unit'     => 'px',
					'top'      => '32',
					'bottom'   => '48',
					'left'     => '0',
					'right'    => '0',
					'isLinked' => false,
				),
			)
		),
		bkc_tally_demo_section_boxed(
			array(
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'heading',
					'settings'   => array(
						'title'       => 'Visit, call, or write — we respond same business day',
						'header_size' => 'h2',
						'align'       => 'center',
					),
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'text-editor',
					'settings'   => array(
						'editor' => '<p style="text-align:center;max-width:720px;margin:0 auto 1.5rem;color:#64748b;line-height:1.75;"><strong>Front desk:</strong> Monday–Saturday, 10:00–19:00 (update as needed)<br/><strong>CA appointments:</strong> pre-booked slots recommended<br/>Phone &amp; WhatsApp pulled from <em>Appearance → Customize</em></p>',
					),
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'bkc_quick_inquiry',
					'settings'   => array(
						'heading' => 'Tell us what you need',
						'context' => 'home-footer',
						'post_id' => 0,
					),
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'divider',
					'settings'   => array(),
				),
				array(
					'id'         => bkc_tally_demo_eid(),
					'elType'     => 'widget',
					'widgetType' => 'text-editor',
					'settings'   => array(
						'editor' => '<p style="text-align:center;font-size:0.88rem;color:#94a3b8;max-width:640px;margin:0 auto;">BKC Tally provides training and professional services subject to applicable laws, engagement terms, and individual eligibility. Course outcomes depend on student effort; compliance results depend on facts and documentation provided by clients.</p>',
					),
				),
			),
			array(
				'background_background' => 'classic',
				'background_color'      => '#ffffff',
				'padding'               => array(
					'unit'     => 'px',
					'top'      => '56',
					'bottom'   => '80',
					'left'     => '0',
					'right'    => '0',
					'isLinked' => false,
				),
			)
		),
	);
}
