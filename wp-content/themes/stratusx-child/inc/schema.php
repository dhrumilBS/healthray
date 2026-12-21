<?php
// Healthray child theme: SITE SCHEMA (FAQ, ORG, YOAST EXTRA)
// Loaded by functions.php (section 8 of the old single file)

defined('ABSPATH') || exit;

// =============================================================================
// == 8. SITE SCHEMA (FAQ, ORG, YOAST EXTRA)
// =============================================================================

// PPC ads pages are noindex, nofollow: no schema at all (theme or Yoast)
add_filter('wpseo_json_ld_output', function ($output) {
	return hr_is_ppc_page() ? false : $output;
});

// FAQ and Organization schema
add_action('wp_head', 'healthray_head', 5);

function healthray_head()
{
	if (hr_is_ppc_page()) {
		return;
	}
	$page_url = home_url('/');
	$faqs = array();

	if (is_page_template('temp-home-new.php')) {
		$faqs = array(
			array('q' => 'What is a hospital management system (HMS)?', 'a' => "A hospital management system is software that runs a hospital's daily operations on one platform - patient registration, OPD and IPD workflows, electronic medical records, pharmacy, laboratory, billing, insurance and TPA claims, inventory and staff management. Healthray's HMS connects all of these so every department works from the same real-time data.",),
			array('q' => 'Is Healthray ABDM compliant?', 'a' => 'Yes. Healthray is NHA-approved and ABDM-compliant. You can create and verify ABHA IDs at registration, link health records to the Ayushman Bharat Digital Mission ecosystem, and support PMJAY workflows - all inside your normal OPD and IPD process.',),
			array('q' => 'How much does hospital management software cost in India?', 'a' => 'Pricing depends on hospital size, bed count and the modules you need - a small clinic pays far less than a 200-bed multi-speciality hospital. Healthray offers flexible plans for clinics, nursing homes and hospitals. Book a free demo and we will share a quote matched to your facility.',),
			array('q' => 'Can Healthray work for small clinics as well as large hospitals?', 'a' => 'Yes. A solo practitioner can start with appointments and EMR, a clinic can add pharmacy and lab, and a multi-speciality hospital can run full OPD/IPD, billing, TPA and HR on the same platform. You activate modules as you grow - no need to change software later.',),
			array('q' => 'Is patient data secure on a cloud-based hospital management system?', 'a' => 'Healthray uses encrypted storage and transmission, role-based access control and audit logs, with automatic cloud backups. Data handling follows Indian healthcare data-protection requirements, and standards such as FHIR, SNOMED CT and ICD-10/11 keep records interoperable and structured.',),
			array('q' => 'How long does it take to implement Healthray in a hospital?', 'a' => 'Most clinics go live within days; mid-size hospitals are typically operational in one to three weeks, including data migration, workflow setup and staff training. A dedicated onboarding team handles the transition so patient care is never interrupted.',),
		);
	} elseif (is_page_template('temp-emr-landing.php')) {
		$faqs = array(
			array('q' => 'What is EMR software?', 'a' => "EMR software (Electronic Medical Records software) is a digital system that replaces paper patient charts. Doctors use it to record consultations, write e-prescriptions, order lab tests and view a patient's complete medical history in one place. Healthray's EMR adds speciality-specific templates, ABDM/ABHA integration and billing, so the whole clinical workflow runs on a single screen."),
			array('q' => 'What is the difference between EMR and EHR?', 'a' => "An EMR (Electronic Medical Record) is the digital patient chart used within one practice or hospital - consultations, prescriptions and results recorded at the point of care. An EHR (Electronic Health Record) is broader: it is designed to travel with the patient and share records across multiple providers and systems. In short: EMR = one facility's clinical record; EHR = the patient's portable, interoperable health history. Healthray supports both - its EMR runs your facility, and HL7/FHIR plus ABDM linking give records EHR-grade portability."),
			array('q' => 'How much does EMR software cost in India?', 'a' => 'EMR software pricing in India depends on the number of doctors, locations and modules you need - a single-doctor clinic pays far less than a multi-speciality hospital. Healthray offers flexible plans with no cost penalty for small practices, plus a free trial. Book a demo and we will share a quote matched to your practice size.'),
			array('q' => "Is Healthray's EMR software ABDM compliant?", 'a' => 'Yes. Healthray is NHA-approved and ABDM-compliant. You can create and verify ABHA IDs during registration, link records to the Ayushman Bharat Digital Mission ecosystem, and generate e-prescriptions that follow MCI digital prescription guidelines - all inside the normal consultation workflow.'),
			array('q' => 'Which specialities does the EMR support?', 'a' => "Healthray's EMR ships with clinical templates for 28+ specialities, including cardiology, orthopedics, gastroenterology, gynaecology, pediatrics, urology, nephrology, pulmonology, oncology, dermatology, ENT, general and internal medicine, dental care, Ayurveda and homeopathy. Each speciality gets its own documentation flows rather than a generic form."),
			array('q' => 'How long does EMR implementation take?', 'a' => "Single-doctor clinics typically go live in about 7 days. Mid-size hospitals take 1–2 weeks, and large multi-speciality hospitals with complex departments take 3–4 weeks. Healthray's onboarding team handles data migration, workflow setup and staff training, so consultations continue without interruption."),
			array('q' => 'Is patient data secure in a cloud-based EMR?', 'a' => 'Yes. Healthray encrypts patient data in transit and at rest, enforces role-based access control, logs every view and edit in audit trails, and backs data up continuously on redundant cloud infrastructure with 99.9% uptime. Records are structured on HL7/FHIR, SNOMED CT and ICD-10/11 standards, and handling aligns with Indian data-protection requirements.'),
			array('q' => 'Is there a free trial or demo of the EMR software?', 'a' => "Yes. You can take a free trial of Healthray's EMR software, or book a free 30-minute demo where a product specialist walks through your speciality's workflows - appointments, clinical notes, e-prescriptions and billing. No credit card is required."),
		);
	} elseif (is_page_template('temp-ehr-software.php')) {
		$faqs = array(
			array('q' => 'What is EHR software?', 'a' => "EHR software (Electronic Health Records software) maintains a patient's complete, longitudinal health history - consultations, diagnoses, prescriptions, lab results and imaging - in one digital record designed to be shared across departments, branches and other healthcare providers. Unlike a paper file or an isolated digital chart, an EHR system follows the patient: every authorized clinician sees the same up-to-date record, wherever care happens."),
			array('q' => 'What is the difference between EHR and EMR software?', 'a' => "An EMR (Electronic Medical Record) is the digital chart used within a single practice or hospital for day-to-day consultations. An EHR (Electronic Health Record) is broader: it aggregates the patient's history across providers and locations, built on interoperability standards so records can move with the patient. If you run one clinic, an EMR may be enough; if you run multiple departments, branches or coordinate care with other providers, you need an EHR system. Healthray provides both on one platform."),
			array('q' => "Is Healthray's EHR software ABDM compliant?", 'a' => 'Yes. Healthray is NHA-approved and ABDM-compliant. Patients\' ABHA IDs are created and verified at registration, and their health records can be linked to the Ayushman Bharat Digital Mission ecosystem - so records created in your hospital become part of the patient\'s national digital health history, with patient consent.'),
			array('q' => 'Is Healthray NABH certified?', 'a' => 'Yes. Healthray is NABH-certified healthcare software, listed on the official portal of the National Accreditation Board for Hospitals & Healthcare Providers. For hospitals pursuing or maintaining NABH accreditation, using NABH-certified software supports your digital health standards compliance out of the box.',),
			array('q' => 'Can patient records be shared across hospital branches?', 'a' => 'Yes. Multi-branch hospitals and clinic networks run on one shared EHR: a patient registered at one branch can be treated at another with their full history, allergies, medications and reports already available. Role-based access ensures each staff member sees only what their role permits, and every access is logged.'),
			array('q' => 'How much does EHR software cost in India?', 'a' => 'EHR software pricing in India depends on the number of doctors, branches and modules you need - a single clinic pays far less than a multi-branch hospital network. Healthray offers flexible plans with a free trial, and pricing scales with your organization rather than penalizing growth. Book a demo and we will share a quote matched to your setup.'),
			array('q' => 'Is patient data secure in a cloud-based EHR system?', 'a' => 'Yes. Healthray encrypts health records in transit and at rest, enforces role-based access control, logs every view and edit in audit trails, and backs data up continuously on redundant cloud infrastructure with 99.9% uptime. Records follow HL7/FHIR, SNOMED CT and ICD-10/11 standards, and data handling aligns with Indian data-protection requirements including the DPDP Act.'),
			array('q' => 'How long does EHR implementation take?', 'a' => "A single facility typically goes live in 1–2 weeks. Multi-branch rollouts are phased - usually 2–4 weeks per wave including data migration from legacy systems, workflow configuration and staff training. Healthray's onboarding team manages the transition so patient care continues without interruption."),
			array('q' => 'Is there a free trial or demo of the EHR software?', 'a' => "Yes. You can take a free trial of Healthray's EHR software, or book a free 30-minute demo where a product specialist walks through your organization's setup - registration with ABHA, cross-department record sharing, referrals and reporting. No credit card is required."),
		);
	} elseif (is_page_template('temp-clinic-landing.php')) {
		$faqs = array(
			array('q' => 'What is clinic management software?', 'a' => "Clinic management software is a single platform that runs a clinic's daily operations: appointment booking and queues, patient registration, electronic medical records, e-prescriptions, billing and payments, pharmacy and lab coordination, and reporting. Instead of registers, spreadsheets and separate tools, the front desk, doctors and accounts all work from one system - so patient information is entered once and flows everywhere it's needed.",),
			array('q' => 'Is clinic management software the same as practice management software?', 'a' => "Largely, yes - the two terms describe the same category. 'Practice management software' emphasizes the administrative side of a doctor's practice (scheduling, billing, claims), while 'clinic management software' usually implies the full clinical picture too, including EMR and e-prescriptions. Healthray covers both: complete practice administration plus clinical records, on one platform, with a mobile app for doctors who manage their practice on the go.",),
			array('q' => 'What is the difference between clinic software and hospital management software?', 'a' => 'Clinic management software is built for outpatient practices - appointments, consultations, billing and day-to-day admin for one or a few doctors. Hospital management software (HMS) adds inpatient workflows: bed and ward management, IPD billing, operation theatre scheduling, TPA claims and multi-department coordination. Healthray runs on one platform across both, so a clinic that grows into a hospital activates the additional modules without migrating systems.',),
			array('q' => 'How much does clinic management software cost in India?', 'a' => 'Pricing depends on the number of doctors, locations and modules you need - a solo practitioner pays far less than a multi-doctor polyclinic. Healthray offers flexible plans that start small and scale with your practice, plus a free trial. Book a demo and we will share a quote matched to your clinic\'s size.',),
			array('q' => "Is Healthray's clinic software ABDM compliant?", 'a' => "Yes. Healthray is NHA-approved and ABDM-compliant. Your clinic can create and verify patients' ABHA IDs at registration and link health records to the Ayushman Bharat Digital Mission ecosystem - inside the normal front-desk workflow, without separate software.",),
			array('q' => 'Is Healthray NABH certified?', 'a' => 'Yes. Healthray is NABH-certified healthcare software, listed on the official portal of the National Accreditation Board for Hospitals & Healthcare Providers. For clinics pursuing NABH entry-level accreditation, using NABH-certified software supports your digital compliance requirements out of the box.',),
			array('q' => 'Does it work for a single-doctor clinic?', 'a' => 'Yes. A solo practitioner can start with appointments, EMR and billing - the modules a small clinic actually uses - at pricing that matches a small practice. As the clinic grows, pharmacy, laboratory, teleconsultation and additional locations can be switched on without changing systems or re-entering data.',),
			array('q' => 'How long does clinic software implementation take?', 'a' => "Most clinics go live in about 7 days, including data migration from registers or older software, workflow setup and staff training. Larger polyclinics with pharmacy and lab typically take 1–2 weeks. Healthray's onboarding team handles the transition so consultations continue without interruption.",),
			array('q' => 'Is there a free trial or demo of the clinic management software?', 'a' => "Yes. You can take a free trial of Healthray's clinic management software, or book a free 30-minute demo where a product specialist walks through your clinic's daily flow - booking, consultation, e-prescription and billing. No credit card is required.",),
		);
	} elseif (is_page_template('temp-lims-landing.php')) {
		$faqs = array(
			array('q' => 'What is LIMS software?', 'a' => "LIMS software (Laboratory Information Management System) runs a laboratory's entire operation on one platform: test orders and sample tracking, analyzer interfacing, result validation and reporting, quality control, inventory, billing and patient delivery. Instead of registers, Excel sheets and manual transcription from analyzers, every sample is traceable from collection to signed report - with fewer errors and faster turnaround times.",),
			array('q' => 'What is the difference between LIMS and LIS?', 'a' => 'The two terms overlap heavily. LIS (Laboratory Information System) traditionally describes patient-centric hospital lab systems, while LIMS (Laboratory Information Management System) is the broader term covering sample-centric workflows in diagnostic, research and industrial labs too. Healthray covers both: patient-centric reporting for clinical and hospital labs, plus sample-centric tracking, QC and inventory for every other lab type.',),
			array('q' => 'Is this pathology lab software?', 'a' => "Yes. Pathology labs are Healthray LIMS's largest user group in India - the platform handles pathology, biochemistry, hematology, microbiology and molecular workflows, along with radiology (RIS), blood bank and multi-branch diagnostic chains. If you searched for pathology lab software, this is the same category of product.",),
			array('q' => 'How much does LIMS software cost in India?', 'a' => "Pricing depends on your lab's size, branches and modules - a single collection center pays far less than a multi-branch diagnostic chain with blood bank and imaging. Healthray offers flexible plans with a free trial, and a 10% discount is currently available on premium plans. Book a demo and we will share a quote matched to your lab.",),
			array('q' => 'Does Healthray LIMS support NABL (ISO 15189) accreditation?', 'a' => 'Yes. The platform is built to support NABL (ISO 15189) accreditation workflows: automated QC tracking with Levey-Jennings and Westgard rules, document and SOP version control, complete audit trails, staff competency records, equipment calibration logs and inspection-ready compliance reports. Healthray itself is NABH-certified healthcare software, listed on the official NABH portal.',),
			array('q' => "Is Healthray's lab software ABDM compliant?", 'a' => "Yes. Healthray is NHA-approved and ABDM-compliant. Labs can verify patients' ABHA IDs at registration and, with patient consent, link reports to the Ayushman Bharat Digital Mission ecosystem - inside the normal front-desk workflow.",),
			array('q' => 'Should I choose cloud-based LIMS or on-premise?', 'a' => 'Most labs choose cloud: no server room, automatic updates, access from any branch or device, and automated backups with 99.9% uptime. On-premise and hybrid deployments are available for labs with specific infrastructure or policy requirements. Healthray supports all three models on the same platform.',),
			array('q' => 'How long does LIMS implementation take?', 'a' => "You can start printing bills and reports in about 10 minutes with the standard test catalog. Full implementation - custom test panels, reference ranges, analyzer interfacing and staff training - typically takes a few days to two weeks depending on lab size, with migration from registers or older software handled by Healthray's onboarding team.",),
			array('q' => 'Is there a free trial or free version of the lab software?', 'a' => 'Yes. You can take a free trial of Healthray\'s LIMS software, or book a free demo where a product specialist walks through your lab\'s daily flow - booking, sample tracking, result entry and report delivery. Small pathology labs can also explore our <a href="https://healthray.com/free-pathology-lab-software/">free pathology lab software</a> plan to get started at no cost.',),
		);
	} elseif (is_page_template('temp-pharmacy-landing.php')) {
		$faqs = array(
			array('q' => 'What is pharmacy software?', 'a' => "Pharmacy software runs a pharmacy's entire day on one platform: prescription intake, GST billing at the counter, inventory with batch and expiry tracking, purchase orders to wholesalers, regulatory registers, and end-of-day accounting. Instead of manual bill books, stock registers and separate accounting tools, every strip that enters or leaves the store is traceable - with faster billing, fewer expired losses and inspection-ready records.",),
			array('q' => 'Is this the same as medical store software or chemist shop software?', 'a' => 'Yes. Medical store software, chemist shop software, pharmacy management system and pharmacy software all describe the same category - software that runs a medicine retail counter and its stock. Healthray covers the full range: a single neighbourhood medical store, a chain of chemist shops, or a hospital\'s in-house pharmacy, on one platform.',),
			array('q' => 'How much does pharmacy software cost in India?', 'a' => 'Pricing depends on your setup - a single medical store pays far less than a multi-store chain or a hospital pharmacy with ward supply. Healthray offers flexible plans with a free trial, and a 10% discount is currently available on premium plans. Book a demo and we will share a quote matched to your pharmacy.',),
			array('q' => 'Does it handle GST billing and e-way bills?', 'a' => 'Yes. The billing counter generates GST-compliant invoices for retail and credit sales, supports UPI, card and cash payments, and produces GSTR-ready reports and e-way bill documentation. Stock movements sync to the accounting ledgers in real time, so your P&L and tax filings never need manual reconciliation.',),
			array('q' => 'Does it maintain Schedule H, H1 and narcotics registers?', 'a' => 'Yes. Sales of Schedule H, H1 and X drugs are recorded with prescription details, doctor information and patient records as required under the Drugs and Cosmetics Rules, and the software maintains the corresponding digital registers with complete audit trails - ready for drug inspector visits without paper registers.',),
			array('q' => 'Does it work for both retail pharmacies and hospital pharmacies?', 'a' => 'Yes. A retail medical store gets fast GST billing, expiry-safe inventory and wholesaler purchase management. A hospital pharmacy gets indent-based ward supply, doctor e-prescription integration and charges that post directly to patient bills. Both run on the same platform, so a pharmacy attached to a clinic or hospital shares one stock and one set of accounts.',),
			array('q' => "Is Healthray's pharmacy software ABDM compliant?", 'a' => 'Yes. Healthray is NHA-approved and ABDM-compliant, and it is NABH-certified healthcare software listed on the official NABH portal. Pharmacies connected to Healthray clinics and hospitals participate in the ABHA-linked digital health ecosystem, with patient consent, inside the normal workflow.',),
			array('q' => 'How long does implementation take?', 'a' => "A single medical store can start billing the same day - product masters for common Indian brands come preloaded, and your existing stock is imported from Excel or your old software. Multi-store chains and hospital pharmacies typically take a few days to two weeks including staff training, with migration handled by Healthray's onboarding team.",),
			array('q' => 'Is there a free trial or free version of the pharmacy software?', 'a' => 'Yes. You can take a free trial of Healthray\'s pharmacy software, or book a free demo where a product specialist walks through your counter\'s daily flow - billing, stock entry, expiry alerts and reports. Small medical stores can also explore our free pharmacy software plan to get started at no cost.',),
		);
	} elseif (is_page_template('temp-hims-landing.php')) {
		$faqs = array(
			array('q' => 'What does Healthray HIMS software include?', 'a' => 'Healthray HIMS covers the whole hospital on one system: registration with ABHA, OPD and queues, IPD with ward and bed management, operation theatre scheduling, emergency and casualty, billing with TPA and insurance claims, central stores and procurement, biomedical asset tracking, HR and payroll, MIS dashboards and multi-facility control. Clinical records, laboratory, radiology and pharmacy run as integrated modules on the same platform rather than as separate software.',),
			array('q' => 'HMS, HIMS or HMIS - which one does my hospital need?', 'a' => 'For hospital software the terms are used interchangeably in the market, and Healthray is one platform behind all three names. In practice, buyers say HMS when they mean day-to-day hospital operations, and HIMS or HMIS when the emphasis is on the information system itself - integration, data governance, reporting and IT architecture, which is the language most Indian hospital tenders use. Note that HMIS can also refer to the government\'s public health reporting portal, which is a different system altogether.',),
			array('q' => 'How much does HIMS software cost in India?', 'a' => 'Pricing depends on bed count, number of facilities, modules and deployment model - a 50-bed single hospital costs far less than a multi-city chain with on-premise servers. Healthray offers module-wise and enterprise plans with a free trial. Book a demo and we will share a quote matched to your hospital\'s size and rollout plan.',),
			array('q' => 'Can Healthray HIMS be deployed on-premise for government or trust hospitals?', 'a' => 'Yes. The same platform deploys on cloud, on-premise or hybrid, so hospitals with data-residency conditions, tender requirements or limited connectivity can run it inside their own infrastructure. Our team supports tender documentation, technical compliance sheets and phased institutional rollouts.',),
			array('q' => 'Does it support NABH accreditation documentation?', 'a' => 'Yes. Healthray is NABH-certified healthcare software, listed on the official NABH portal. The platform maintains the records accreditation assessors ask for - clinical documentation, consent forms, incident and audit trails, equipment and calibration logs, staff records and quality indicators - so evidence is generated by daily work instead of assembled before an assessment.',),
			array('q' => 'Is Healthray HIMS ABDM compliant?', 'a' => 'Yes. Healthray is NHA-approved and ABDM-compliant. Hospitals create and verify ABHA IDs at registration and, with patient consent, link records to the Ayushman Bharat Digital Mission ecosystem. PMJAY and government scheme workflows are supported inside the billing and claims modules.',),
			array('q' => 'Can one system run multiple hospitals or branches?', 'a' => 'Yes. Hospital chains run every facility on one platform with shared patient records, facility-level access control, and consolidated MIS across locations - while each hospital keeps its own tariffs, formulary, departments and reporting. Group management sees network-wide occupancy, revenue and utilization from a single dashboard.',),
			array('q' => 'How long does HIMS implementation take for a 200-bed hospital?', 'a' => 'A typical 200-bed hospital goes live in one to three weeks, phased department by department - registration and OPD first, then IPD and billing, then stores, HR and analytics. The timeline includes data migration from your existing system, tariff and formulary configuration, role-based staff training and a parallel-run period so patient care is never interrupted.',),
			array('q' => 'Can you migrate data from our existing hospital information system?', 'a' => 'Yes. Migration from legacy systems, spreadsheets or paper records is included in every implementation. Our team maps your existing patient master, tariffs, formulary and outstanding balances, runs a validation pass with your staff, and keeps the old system readable during the parallel-run period.',),
		);
	} elseif (is_singular('faq')) {
		// Single FAQ posts (/faqs/<slug>/): the questions shown on the page, from the Faqs Object field.
		$items = function_exists('get_field') ? json_decode((string) get_field('faqs_object'), true) : null;
		foreach (is_array($items) ? $items : array() as $item) {
			if (! empty($item['question']) && ! empty($item['answer'])) {
				$faqs[] = array(
					'q' => wp_strip_all_tags($item['question']),
					'a' => trim(wp_kses($item['answer'], array('p' => array(), 'a' => array('href' => array()), 'strong' => array(), 'ul' => array(), 'ol' => array(), 'li' => array(), 'br' => array()))),
				);
			}
		}
	}

	// Templates add FAQs via filter
	$faqs = apply_filters('hr_head_faqs', $faqs);

	$graph = array(
		array(
			'@type' => 'Organization',
			'@id' => $page_url . '#organization',
			'name' => 'Healthray Technologies',
			'url' => $page_url,
			'logo' => 'https://healthray.com/wp-content/uploads/2024/02/Healthray-Logo.svg',
			'contactPoint' => array(
				'@type' => 'ContactPoint',
				'telephone' => '+91-971-487-4435',
				'contactType' => 'sales',
				'areaServed' => 'IN',
				'availableLanguage' => array('English', 'Hindi', 'Gujarati'),
			),
			'sameAs' => array(
				'https://www.facebook.com/Healthraytechnologies/',
				'https://twitter.com/healthray_',
				'https://www.capterra.com/p/10014971/Healthray/',
				'https://www.softwaresuggest.com/healthray',
				'https://www.techjockey.com/detail/healthray-hmis',
				'https://technologycounter.com/products/healthray-hmis',
			),
			// Official ABDM certificate (lib/compliance-badges.php): integrated for M1, M2, M3 and NHCX, listed as an HMIS partner.
			'hasCredential' => array(
				'@type'              => 'EducationalOccupationalCredential',
				'name'               => 'ABDM integration certificate: M1, M2, M3 and NHCX (HMIS partner)',
				'credentialCategory' => 'certification',
				'url'                => defined('HR_ABDM_CERT_URL') ? HR_ABDM_CERT_URL : 'https://abdm.gov.in/strapicms/uploads/Healthray_Technologies_Pvt_Ltd_5522fc4084.pdf',
				'dateCreated'        => '2026-12-04',
				'recognizedBy'       => array(
					'@type' => 'GovernmentOrganization',
					'name'  => 'National Health Authority - Ayushman Bharat Digital Mission',
					'url'   => 'https://abdm.gov.in/',
				),
			),
		),
	);

	if (is_page_template('temp-contact.php')) {
		$contact_url = get_permalink();

		$graph[0]['email'] = 'contact@healthray.com';
		$graph[0]['telephone'] = '+91-971-487-4435';
		$graph[0]['address'] = array(
			'@type' => 'PostalAddress',
			'streetAddress' => '1st Floor, A - Millenium Point, Opp. Gabani Kidney Hospital, Station Road',
			'addressLocality' => 'Surat',
			'addressRegion' => 'Gujarat',
			'postalCode' => '395003',
			'addressCountry' => 'IN',
		);
		$graph[0]['contactPoint'] = array(
			array(
				'@type' => 'ContactPoint',
				'telephone' => '+91-971-487-4435',
				'email' => 'contact@healthray.com',
				'contactType' => 'sales',
				'areaServed' => 'IN',
				'availableLanguage' => array('English', 'Hindi', 'Gujarati'),
			),
			// Same as the Support page (temp-support.php): call or WhatsApp, day or night.
			array(
				'@type' => 'ContactPoint',
				'telephone' => '+91-89808-80819',
				'email' => 'support@healthray.com',
				'contactType' => 'customer support',
				'areaServed' => 'IN',
				'url' => $page_url . 'support/',
				'hoursAvailable' => array(
					'@type' => 'OpeningHoursSpecification',
					'dayOfWeek' => array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'),
					'opens' => '00:00',
					'closes' => '23:59',
				),
			),
		);

		$graph[] = array(
			'@type' => 'ContactPage',
			'@id' => $contact_url . '#contactpage',
			'url' => $contact_url,
			'name' => 'Contact Healthray',
			'description' => 'Tell us where you work: hospital, clinic, lab or pharmacy. Our team will call you and show Healthray in a free 30-minute demo. Office in Surat, Gujarat.',
			'inLanguage' => 'en-IN',
			'about' => array('@id' => $page_url . '#organization'),
			'significantLink' => array(
				$page_url . 'support/',
				$page_url . 'become-a-partner/',
				$page_url . 'pricing/',
			),
		);
	}

	if (!empty($faqs)) {
		$faq_entities = array();
		foreach ($faqs as $item) {
			$faq_entities[] = array(
				'@type' => 'Question',
				'name' => $item['q'],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text' => $item['a'],
				),
			);
		}
		$graph[] = array(
			'@type' => 'FAQPage',
			'@id' => get_permalink() . '#faq',
			'mainEntity' => $faq_entities,
		);
	}

	$schema = array(
		'@context' => 'https://schema.org',
		'@graph' => $graph,
	);

	echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}

// Per-post extra schema field
function hr_schema_extra()
{
	static $cache = null;
	if (null !== $cache) {
		return $cache;
	}
	$cache = array();
	if (!is_singular()) {
		return $cache;
	}
	$raw = get_post_meta(get_queried_object_id(), '_hr_schema_extra', true);
	$data = is_string($raw) && '' !== $raw ? json_decode($raw, true) : null;
	return $cache = is_array($data) ? $data : array();
}

// Merge extras into Yoast Article
add_filter('wpseo_schema_article', function ($data) {
	$extra = hr_schema_extra();
	if (!empty($extra['article']) && is_array($extra['article']) && is_array($data)) {
		unset($extra['article']['@id'], $extra['article']['@type']); // Keep Yoast's article identity
		$data = array_merge($data, hr_schema_drop_node_refs($extra['article'], $extra));
	}
	return $data;
}, 20);

// Drop Article/Dataset cross pointers
function hr_schema_drop_refs(array $props, array $ids)
{
	if (!$ids) {
		return $props;
	}
	$is_ref = static function ($value) use ($ids) {
		return is_array($value) && 1 === count($value) && isset($value['@id']) && isset($ids[(string) $value['@id']]);
	};

	foreach ($props as $key => $value) {
		if ('@id' === $key) {
			continue;
		}
		if ($is_ref($value)) {
			unset($props[$key]);
		} elseif (is_array($value) && $value && array_keys($value) === range(0, count($value) - 1)) { // A JSON list
			$kept = array_values(array_filter($value, static function ($item) use ($is_ref) {
				return !$is_ref($item);
			}));
			if ($kept) {
				$props[$key] = $kept;
			} else {
				unset($props[$key]);
			}
		}
	}
	return $props;
}

// Article side pointer drop
function hr_schema_drop_node_refs(array $props, array $extra)
{
	$node_ids = array();
	foreach ((array) ($extra['nodes'] ?? array()) as $node) {
		if (is_array($node) && !empty($node['@id'])) {
			$node_ids[(string) $node['@id']] = true;
		}
	}
	return hr_schema_drop_refs($props, $node_ids);
}

// Append extra nodes to graph
add_filter('wpseo_schema_graph', function ($graph) {
	$extra = hr_schema_extra();
	if (!empty($extra['nodes']) && is_array($extra['nodes']) && is_array($graph)) {
		// Yoast's Article @id(s)
		$article_ids = array();
		foreach ($graph as $piece) {
			if (is_array($piece) && !empty($piece['@id']) && in_array('Article', (array) ($piece['@type'] ?? array()), true)) {
				$article_ids[(string) $piece['@id']] = true;
			}
		}
		foreach ($extra['nodes'] as $node) {
			if (is_array($node) && !empty($node['@type'])) {
				$graph[] = hr_schema_drop_refs($node, $article_ids); // e.g. Dataset.isPartOf
			}
		}
	}
	return $graph;
}, 20);
