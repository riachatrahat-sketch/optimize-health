<?php
/**
 * ALL SITE CONTENT LIVES HERE.
 *
 * To change text, an image or a link on any page, edit this file.
 * Prices, Stripe links and video IDs for the test kits can ALSO be changed
 * without code in Appearance → Customize → "Test Kits" (that overrides this file).
 *
 * Images marked "EXTERNAL" are still loaded from another website (image2url.com,
 * lovable.app, unsplash.com). Upload them to Media Library and paste the new URL
 * here when you can, so they never break.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Shared external image hosts (EXTERNAL). */
function ohc_i2u( $file ) {
	return 'https://image2url.com/r2/default/images/' . $file;
}
function ohc_lovable( $file ) {
	return 'https://optimize-wellspring-page.lovable.app/assets/' . $file;
}

/* =====================================================================
 * CLINIC (defaults – editable in Customize → Clinic Settings)
 * ===================================================================== */
function ohc_clinic_defaults() {
	return array(
		'phone'      => '+1 330-333-5003',
		'email'      => 'info@optimizehealthclinic.com',
		'address'    => "4300 Belmont Ave,\nYoungstown, OH 44505",
		'hours_wk'   => '9:00 AM - 5:00 PM',
		'hours_sat'  => '10:00 AM - 2:00 PM',
		'hours_sun'  => 'Closed',
		'facebook'   => 'https://www.facebook.com/people/Optimize-Health-Clinic/61551634862850/',
		'instagram'  => 'https://www.instagram.com/optimizehealthclinic_/',
		'logo'       => 'logo.png', // assets/images/logo.png (Customize → Site Identity → Logo overrides it)
		// Homepage "Video Gallery": YouTube links or IDs, one per line or comma separated. Empty = section hidden.
		'home_videos'=> "https://www.youtube.com/watch?v=Xk55xLMekoM\nhttps://www.youtube.com/watch?v=_y559UX3sjY",
		'stat_patients' => '15k+',
		'stat_years'    => '15+',
	);
}

/* =====================================================================
 * HOME
 * ===================================================================== */
function ohc_home_content() {
	return array(
		'slides' => array(
			array(
				'badge' => '✦ Premium Healthcare',
				'title' => 'Optimize <span class="ohc-text-blue">Health</span> Clinic',
				'desc'  => 'Your Partner in Holistic Wellness & Peak Performance. Transform your life today with our dedicated medical team.',
				'btn1'  => array( 'Schedule Consultation', 'appointment' ),
				'btn2'  => array( 'Explore Services', 'services' ),
				'img'   => ohc_i2u( '1771355675021-b663bf77-c192-4c56-81f0-a1f2087216aa.jpg' ),
				'alt'   => 'Doctor consultation at Optimize Health Clinic',
				'badge_top' => '★ 4.9',
				'badge_big' => '15k+',
				'badge_small' => 'Happy Patients',
			),
			array(
				'badge' => '✦ Compassionate Care',
				'title' => 'Patient <span class="ohc-text-blue">First</span> Approach',
				'desc'  => 'We listen to your story. Our clinic is dedicated to understanding your unique history to provide truly personalized care.',
				'btn1'  => array( 'Schedule Consultation', 'appointment' ),
				'btn2'  => array( 'About Us', 'about' ),
				'img'   => ohc_i2u( '1769672259643-27f95bf4-bbbb-4a31-81d6-87d8d97cdbed.jpg' ),
				'alt'   => 'Doctor speaking with a patient',
				'badge_top' => '★ 4.9',
				'badge_big' => '100%',
				'badge_small' => 'Commitment',
			),
			array(
				'badge' => '✦ Medical Excellence',
				'title' => 'Advanced <span class="ohc-text-blue">Diagnostics</span>',
				'desc'  => 'Using state-of-the-art technology and modern medical protocols to ensure accurate assessments and lasting results.',
				'btn1'  => array( 'Book Checkup', 'appointment' ),
				'btn2'  => array( 'Learn More', 'advanced-diagnostic-laboratory' ),
				'img'   => ohc_i2u( '1769672201823-36c3758f-cc53-4e22-8498-ba8d467c896a.jpg' ),
				'alt'   => 'Treatment room at Optimize Health Clinic',
				'badge_top' => '★ 4.9',
				'badge_big' => 'Advanced',
				'badge_small' => 'Protocols',
			),
		),
		'about' => array(
			'badge' => 'About Us',
			'title' => 'Harmonizing <span class="ohc-text-gradient">Tradition</span> &amp; <span class="ohc-text-gradient ohc-text-gradient--blue">Innovation</span>',
			'desc'  => 'At Optimize Health Clinic, we move beyond traditional symptom management to uncover and treat the root causes of illness. Our integrative approach combines the best of cutting-edge medical science with time-tested holistic practices.',
			'cards' => array(
				array( 'heart', 'orange', 'Root-Cause Resolution', 'We delve deep to identify and address the underlying causes of health issues, not just the symptoms.' ),
				array( 'leaf', 'blue', 'Regenerative Medicine', 'Cutting-edge treatments that harness your body’s natural healing capabilities.' ),
				array( 'bolt', 'orange', 'Peak Performance', 'Optimize your physical and mental capabilities to achieve your highest potential.' ),
				array( 'shield', 'blue', 'Preventive Care', 'Proactive health strategies that prevent illness before it starts.' ),
				array( 'sparkle', 'orange', 'Personalized Protocols', 'Tailored treatment plans designed specifically for your unique biology.' ),
				array( 'users', 'blue', 'Holistic Approach', 'Integrating mind, body, and lifestyle for comprehensive wellness.' ),
			),
		),
	);
}

/* =====================================================================
 * ABOUT
 * ===================================================================== */
function ohc_about_content() {
	return array(
		'hero_badge' => 'Who We Are',
		'hero_title' => 'Redefining Wellness with <br><span class="ohc-text-blue">Innovation</span> &amp; <span class="ohc-text-orange">Care</span>',
		'hero_desc'  => 'Situated at the intersection of medical innovation and holistic wellness, Optimize Health Clinic delivers transformative, patient-centered care designed for longevity and vitality.',
		'mission_title' => 'Our Mission: <br>Empowering Through Purpose',
		'mission_text'  => array(
			'We focus on identifying the root causes of health concerns and crafting personalized regenerative solutions that support the body’s natural healing intelligence.',
			'Our mission is to empower individuals through bespoke, high-quality care. By addressing the underlying causes of health challenges, we help our patients achieve clarity, vitality, and sustainable well-being.',
		),
		// NOTE for manager: "Success Rate" is a medical claim – keep only if the clinic can back it up.
		'stats' => array(
			array( '15', 'k+', 'Happy Patients' ),
			array( '98', '%', 'Success Rate' ),
			array( '25', '+', 'Specialists' ),
		),
		'mission_img' => 'https://optimize-calm-flow.lovable.app/assets/clinic-welcome-BQx3-cCw.jpg', // EXTERNAL
		'values_title' => 'Unlocking the Path to Vibrant Living',
		'values_desc'  => 'We believe true wellness is not a quick fix—but a lifelong transformation guided by science and empathy.',
		'values' => array(
			array( 'heart', 'blue', 'Compassionate Care', 'Our role is to guide, support, and walk beside you throughout your journey toward optimal health, ensuring you never feel alone.' ),
			array( 'pulse', 'orange', 'Regenerative Therapies', 'Through state-of-the-art regenerative therapies, we activate the body’s intrinsic healing mechanisms for lasting recovery.' ),
			array( 'users', 'blue', 'Holistic Approach', 'We look beyond symptoms to understand the whole person, integrating physical, mental, and emotional well-being.' ),
		),
		'gallery_title' => 'A Space Designed for Healing',
		'gallery_desc'  => 'Every element of our clinic is intentionally designed to promote calm, comfort, and clarity—supporting both physical healing and mental well-being.',
		'gallery' => array(
			array( ohc_i2u( '1769672201823-36c3758f-cc53-4e22-8498-ba8d467c896a.jpg' ), 'Treatment room' ),
			array( ohc_i2u( '1769672235341-fbab6893-025e-4353-b89b-364294592e96.jpg' ), 'Calm hallway' ),
			array( ohc_i2u( '1769672259643-27f95bf4-bbbb-4a31-81d6-87d8d97cdbed.jpg' ), 'Doctor consultation' ),
			array( ohc_i2u( '1769672280768-45bce764-dd9e-422a-bf14-70a806c38082.jpg' ), 'Healing atmosphere' ),
		),
		'cta_title' => 'Begin Your Journey to Better Health',
	);
}

/* =====================================================================
 * SERVICES PAGE
 * ===================================================================== */
function ohc_services_page_content() {
	return array(
		'hero_title' => 'Optimize Health Clinic',
		'hero_desc'  => 'Tailored Healthcare Solutions for Your Vitality & Wellness',
		'hero_img'   => 'https://images.unsplash.com/photo-1758691462749-a95ce1bd7f96?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080', // EXTERNAL (Unsplash)
		'title'      => 'Our Services',
		'desc'       => 'Comprehensive wellness solutions designed to optimize your health and vitality through personalized care and advanced treatments.',
		'about_img'  => 'https://images.unsplash.com/photo-1761234852163-23f2ededd04e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080', // EXTERNAL (Unsplash)
		'about_title'=> 'A Sanctuary for Your Well-Being',
		'about_text' => array(
			'Optimize Health Clinic is a serene sanctuary, nurturing your well-being with innovative therapies and unwavering support, all devoted to your holistic restoration.',
			'Our team of dedicated healthcare professionals combines cutting-edge medical science with compassionate care to create personalized treatment plans.',
		),
	);
}

/* =====================================================================
 * SERVICE DETAIL PAGES (one shared template)
 * key = page slug
 * ===================================================================== */
function ohc_services_base() {
	$cta_note = 'Your consultation is completely confidential';

	return array(

		'hormone-replacement' => array(
			'menu'      => 'Hormone Replacement',
			'icon'      => 'drop',
			'card_sub'  => 'Bio-identical Hormone Replacement',
			'card_text' => 'Rejuvenating vitality through personalized hormone optimization therapy.',
			'card_img'  => ohc_i2u( '1770314619128-73d73209-b970-454f-ab24-ef7b98cf9134.png' ),
			'title'     => 'Hormone Replacement Therapy',
			'subtitle'  => 'Restore Balance. Reclaim Energy. Feel Like Yourself Again.',
			'desc'      => 'Personalized hormone optimization designed to support vitality, mood, metabolism, and long-term wellness for both men and women.',
			'hero_img'  => ohc_i2u( '1769836984380-e4c62a80-86de-4a7a-b6e3-134fd0c9fe9e.jpeg' ),
			'hero_alt'  => 'Hormone replacement therapy consultation',
			'info_title'=> 'What Is Hormone Replacement Therapy?',
			'info_text' => 'Hormone Replacement Therapy (HRT) helps restore optimal hormone levels that naturally decline with age or medical conditions. At Optimize Health Clinic, treatments are customized based on advanced testing, symptoms, and individual goals.',
			'info_points' => array( 'Evidence-based, personalized care' ),
			'info_img'  => ohc_i2u( '1771267896497-ede35dba-98be-432c-b235-91ad187547a9.jpg' ),
			'info_alt'  => 'Optimize Health Clinic laboratory',
			'benefits'  => array(
				'title' => 'How HRT Can Help You',
				'desc'  => 'Experience meaningful improvements across multiple aspects of your health and wellbeing.',
				'items' => array(
					array( 'bolt', 'Improved Energy & Stamina', 'Feel more energized throughout your day.' ),
					array( 'brain', 'Better Mood & Mental Clarity', 'Enhanced focus and emotional balance.' ),
					array( 'flame', 'Enhanced Metabolism', 'Support healthy weight management.' ),
					array( 'dumbbell', 'Increased Muscle Strength', 'Maintain lean muscle mass naturally.' ),
					array( 'moon', 'Improved Sleep Quality', 'Wake up feeling refreshed and restored.' ),
					array( 'heart', 'Support for Sexual Health', 'Restore intimacy and vitality.' ),
				),
			),
			'approach'  => array(
				'title' => 'Our Personalized Approach',
				'desc'  => 'Every treatment plan is medically guided, evidence-based, and continuously optimized for safety and results.',
				'img'   => ohc_lovable( 'doctor-tablet-C8FXH0He.jpg' ),
				'alt'   => 'Doctor reviewing results on a tablet',
				'steps' => array(
					array( 'Comprehensive Hormone Testing', 'Advanced lab analysis to understand your unique hormone profile' ),
					array( 'One-on-One Medical Consultation', 'Personalized discussion with our experienced medical team' ),
					array( 'Customized Treatment Plan', 'Tailored protocols designed specifically for your needs' ),
					array( 'Ongoing Monitoring & Adjustments', 'Regular follow-ups to optimize your results' ),
				),
			),
			'who_title' => 'Who Can Benefit From HRT?',
			'who_text'  => 'Hormone Replacement Therapy may be beneficial for adults experiencing fatigue, low libido, weight gain, mood changes, or age-related hormonal decline.',
			'who'       => array(
				array( 'users', 'Men & Women Welcome', 'Our treatments are designed for adults of all genders experiencing hormonal imbalances.' ),
				array( 'shield', 'Medically Supervised Care', 'All treatments are prescribed and monitored by licensed medical professionals.' ),
			),
			'who_img'   => ohc_lovable( 'patient-doctor-De8D8qzZ.jpg' ),
			'who_alt'   => 'Doctor consulting with a patient',
			'cta_title' => 'Take the First Step Toward Hormonal Balance',
			'cta_text'  => 'Schedule a confidential consultation to understand your hormone levels and explore personalized treatment options.',
			'cta_note'  => $cta_note,
		),

		'peptide-therapy' => array(
			'menu'      => 'Peptide Therapy',
			'icon'      => 'capsule',
			'card_sub'  => 'Cellular-enhancing peptides',
			'card_text' => 'Advanced peptide treatments for healing, recovery, and cellular regeneration.',
			'card_img'  => ohc_i2u( '1770317564945-09a62e8a-4ea8-4542-8412-3e8b8b6c748e.png' ),
			'title'     => 'Peptide Therapy',
			'subtitle'  => 'Advanced Cellular Support for Healing, Energy, and Longevity',
			'desc'      => 'Peptide Therapy uses targeted amino acid sequences to support natural healing, optimize cellular function, and enhance overall wellness.',
			'hero_img'  => ohc_i2u( '1770317564945-09a62e8a-4ea8-4542-8412-3e8b8b6c748e.png' ),
			'hero_alt'  => 'Peptide therapy at Optimize Health Clinic',
			'info_title'=> 'What Is Peptide Therapy?',
			'info_text' => 'Peptides are naturally occurring compounds in the body that act as signaling molecules. Peptide Therapy helps restore or enhance these signals to support tissue repair, metabolic balance, and healthy aging.',
			'info_points' => array( 'Science-backed cellular optimization' ),
			'info_img'  => ohc_lovable( 'peptide-lab-DdMjn_3u.jpg' ),
			'info_alt'  => 'Peptide laboratory research',
			'who_title' => 'Who May Benefit From Peptide Therapy?',
			'who_text'  => 'Peptide Therapy may be suitable for adults seeking improved recovery, metabolic support, performance optimization, or age-related wellness support.',
			'who'       => array(
				array( 'users', 'Performance & Recovery', 'Ideal for those focused on athletic performance, faster recovery, or enhanced vitality.' ),
				array( 'shield', 'Medically Supervised Care', 'Treatment suitability is determined through consultation with licensed medical professionals.' ),
			),
			'who_img'   => ohc_lovable( 'peptide-consultation-Db-gK6Ys.jpg' ),
			'who_alt'   => 'Doctor consulting with a patient about peptide therapy',
			'cta_title' => 'Optimize Your Body at the Cellular Level',
			'cta_text'  => 'Schedule a confidential consultation to explore whether Peptide Therapy is right for your health goals.',
			'cta_note'  => $cta_note,
		),

		'weight-loss' => array(
			'menu'      => 'Weight Loss',
			'icon'      => 'scale',
			'card_sub'  => 'Medically assisted programs',
			'card_text' => 'Personalized weight management strategies tailored to your unique metabolism.',
			'card_img'  => ohc_i2u( '1769673931379-dad358a3-d13d-423d-a1f2-4f43d31b0270.jfif' ),
			'title'     => 'Weight Loss',
			'subtitle'  => 'Medically Assisted Programs',
			'desc'      => 'Personalized weight management strategies tailored to your unique metabolism.',
			'hero_img'  => ohc_i2u( '1769844868149-34540d47-c131-4caa-8d41-2e1a02a3b2aa.jpg' ),
			'hero_alt'  => 'Medical weight loss program',
			'info_title'=> 'What Is Medical Weight Loss?',
			'info_text' => 'Medical weight loss is a physician-supervised approach designed to target the root causes of weight gain. It optimizes your metabolism through science-based nutrition, lifestyle changes, and targeted therapies to support sustainable fat loss and overall well-being.',
			'info_points' => array( 'Physician-supervised, personalized plans' ),
			'info_img'  => ohc_i2u( '1769847678874-088fb97a-33c9-4ffb-9bed-a0cce5b09b95.jpg' ),
			'info_alt'  => 'Weight loss program planning',
			'who_title' => 'Who May Benefit From Medical Weight Loss?',
			'who_text'  => 'Medical Weight Loss programs may be suitable for adults struggling with stubborn weight gain, metabolic slowdown, or those seeking a structured, safe path to improved body composition and overall vitality.',
			'who'       => array(
				array( 'users', 'Sustainable Fat Reduction', 'Ideal for individuals looking to break through weight loss plateaus, manage cravings, and achieve lasting results without crash dieting.' ),
				array( 'shield', 'Physician-Guided Support', 'Your journey is monitored by professionals to ensure safety, adjusting plans based on your unique biological needs and health goals.' ),
			),
			'who_img'   => ohc_i2u( '1769848816842-69c8e19d-609c-4908-9c0b-bdbaabb5580f.jpg' ),
			'who_alt'   => 'Doctor consulting with a weight loss patient',
			'cta_title' => 'Take the First Step Toward Sustainable Weight Loss',
			'cta_text'  => 'Schedule a confidential consultation to understand your metabolism and explore a personalized weight loss plan.',
			'cta_note'  => $cta_note,
		),

		'sexual-wellness' => array(
			'menu'      => 'Sexual Wellness',
			'icon'      => 'heart',
			'card_sub'  => 'Sensitive solutions',
			'card_text' => 'Compassionate care restoring confidence and intimate well-being.',
			'card_img'  => ohc_i2u( '1770130505355-c91c9ea9-30f6-4c3a-baa4-c9703bdbe25a.png' ),
			'title'     => 'Sexual Wellness',
			'subtitle'  => 'Sensitive Solutions',
			'desc'      => 'Compassionate care restoring confidence and intimate well-being.',
			'hero_img'  => ohc_i2u( '1769845582660-63060cb5-b2ff-47ab-8604-856bad09fa95.jpg' ),
			'hero_alt'  => 'Sexual wellness consultation',
			'info_title'=> 'What Is Sexual Wellness Therapy?',
			'info_text' => 'Sexual wellness therapy is a specialized medical approach designed to optimize physical intimacy and function. It utilizes advanced regenerative treatments to improve blood flow, nerve sensitivity, and hormonal balance, addressing the root causes of performance issues to restore vitality and confidence.',
			'info_points' => array( 'Discreet, physician-guided care' ),
			'info_img'  => ohc_i2u( '1769849108871-1fad36e3-120d-493e-93e8-489d5483fa95.jpg' ),
			'info_alt'  => 'Sexual wellness therapy',
			'who_title' => 'Who May Benefit From Sexual Wellness Therapy?',
			'who_text'  => 'Sexual Wellness treatments may be suitable for adults seeking to address changes in libido, performance anxiety, or physiological function due to aging, stress, or hormonal imbalances.',
			'who'       => array(
				array( 'users', 'Performance & Sensation', 'Ideal for individuals looking to enhance physical responsiveness, improve endurance, and overcome barriers to a satisfying intimate life.' ),
				array( 'shield', 'Regenerative Health Support', 'Focuses on repairing tissue health and vascular function to support long-term sexual well-being and renewed self-assurance.' ),
			),
			'who_img'   => ohc_i2u( '1769849565474-622c558f-c5d0-477e-9fb1-e5a9b12ea561.jpg' ),
			'who_alt'   => 'Doctor consulting with a patient',
			'cta_title' => 'Take the First Step Toward Renewed Confidence',
			'cta_text'  => 'Schedule a confidential consultation to discuss your concerns privately and explore personalized treatment options.',
			'cta_note'  => $cta_note,
		),

		'aesthetics' => array(
			'menu'      => 'Aesthetics',
			'icon'      => 'star',
			'card_sub'  => 'Minimally invasive procedures',
			'card_text' => 'Enhance your natural beauty with modern aesthetic treatments.',
			'card_img'  => ohc_i2u( '1769845734831-53003bc0-a41e-4472-bc31-3e312413fd41.jpg' ),
			'title'     => 'Aesthetics',
			'subtitle'  => 'Minimally Invasive Procedures',
			'desc'      => 'Enhance your natural beauty with modern aesthetic treatments.',
			'hero_img'  => ohc_i2u( '1769845734831-53003bc0-a41e-4472-bc31-3e312413fd41.jpg' ),
			'hero_alt'  => 'Aesthetic treatment',
			'info_title'=> 'What Is Medical Aesthetics?',
			'info_text' => 'Medical aesthetics encompasses advanced, non-surgical treatments designed to enhance natural beauty and combat signs of aging. It utilizes clinical-grade technology and injectables to restore volume, smooth texture, and rejuvenate skin health without the need for invasive surgery.',
			'info_points' => array( 'Non-surgical, natural-looking results' ),
			'info_img'  => ohc_i2u( '1769850401868-646db3df-c8a8-487e-9703-a864b62ef8cb.jpg' ),
			'info_alt'  => 'Medical aesthetics treatment',
			'who_title' => 'Who May Benefit From Aesthetics?',
			'who_text'  => 'Aesthetic treatments may be suitable for adults seeking to address skin laxity, fine lines, volume loss, or uneven texture, aiming for a refreshed, youthful, and natural-looking appearance.',
			'who'       => array(
				array( 'users', 'Age-Defying & Radiance', 'Ideal for those looking to smooth wrinkles, restore a youthful glow, and improve overall skin quality and tone.' ),
				array( 'shield', 'Personalized Enhancement', 'Tailored solutions for facial balancing, contouring, and preventative care to maintain long-term beauty and confidence.' ),
			),
			'who_img'   => ohc_i2u( '1769850615146-c9bd6fed-4bb2-468a-a1cf-33697814423a.jpg' ),
			'who_alt'   => 'Aesthetics consultation',
			'cta_title' => 'Take the First Step Toward Refreshed, Natural Results',
			'cta_text'  => 'Schedule a confidential consultation to discuss your goals and explore personalized aesthetic options.',
			'cta_note'  => $cta_note,
		),

		'hair-restoration' => array(
			'menu'      => 'Hair Restoration',
			'icon'      => 'sparkle',
			'card_sub'  => 'Advanced techniques',
			'card_text' => 'Innovative hair growth solutions to restore your confidence.',
			'card_img'  => ohc_i2u( '1769846031496-fa55658a-a719-4bf6-85d5-f341f061c117.jpg' ),
			'title'     => 'Hair Restoration',
			'subtitle'  => 'Advanced Techniques',
			'desc'      => 'Innovative hair growth solutions to restore your confidence.',
			'hero_img'  => ohc_i2u( '1769846031496-fa55658a-a719-4bf6-85d5-f341f061c117.jpg' ),
			'hero_alt'  => 'Hair restoration treatment',
			'info_title'=> 'What Is Hair Restoration?',
			'info_text' => 'Hair restoration refers to advanced medical treatments designed to combat hair loss and stimulate new growth. It utilizes regenerative techniques and biological growth factors to revitalize dormant follicles, increase hair density, and improve overall scalp health without relying solely on temporary solutions.',
			'info_points' => array( 'Regenerative, minimally invasive treatments' ),
			'info_img'  => ohc_i2u( '1769851462501-5f65b2b3-5456-4c38-8859-d251561c06ba.jpg' ),
			'info_alt'  => 'Hair restoration procedure',
			'who_title' => 'Who May Benefit From Hair Restoration?',
			'who_text'  => 'Hair Restoration treatments may be suitable for men and women experiencing thinning hair, receding hairlines, or pattern baldness who wish to regain volume and confidence through safe, effective procedures.',
			'who'       => array(
				array( 'users', 'Regrowth & Density', 'Ideal for individuals looking to reverse visible thinning, strengthen existing strands, and achieve a fuller, thicker appearance naturally.' ),
				array( 'shield', 'Scalp Health & Vitality', 'Focuses on optimizing the scalp environment and blood circulation to support sustainable hair cycles and long-term retention.' ),
			),
			'who_img'   => ohc_i2u( '1769851470957-b1c8e065-b8af-4ef2-b598-77f8a6d0aa40.jpg' ),
			'who_alt'   => 'Hair restoration consultation',
			'cta_title' => 'Take the First Step Toward Fuller, Healthier Hair',
			'cta_text'  => 'Schedule a confidential consultation to evaluate your hair loss and explore personalized restoration options.',
			'cta_note'  => $cta_note,
		),

		'advanced-diagnostic-laboratory' => array(
			'menu'      => 'Advanced Diagnostic & Laboratory',
			'icon'      => 'flask',
			'card_sub'  => 'State-of-the-art testing solutions',
			'card_text' => 'Precise health insights through comprehensive laboratory analysis and testing.',
			'card_img'  => ohc_i2u( '1771102834312-10751ea8-e35a-473c-aac7-f80e7a8d6672.blob' ),
			'title'     => 'Advanced Diagnostic & Laboratory',
			'subtitle'  => 'Precision Health Insights',
			'desc'      => 'Utilizing cutting-edge diagnostic tools to go beyond standard testing. Our comprehensive laboratory analysis identifies the root cause of your symptoms, enabling us to create a treatment plan tailored specifically to your unique biological needs.',
			'hero_img'  => ohc_i2u( '1770119495391-b8601203-f130-4ccf-ac8c-469b30ece991.jpg' ),
			'hero_alt'  => 'Advanced diagnostic laboratory testing',
			'info_title'=> 'What Is Advanced Diagnostic & Laboratory?',
			'info_text' => 'Advanced Diagnostic & Laboratory involves high-precision testing to analyze your body’s key biomarkers. These advanced screenings go beyond standard check-ups, providing a detailed roadmap of your internal health to detect imbalances, prevent disease, and guide personalized treatment strategies.',
			'info_points' => array( 'Comprehensive, high-precision lab analysis' ),
			'info_img'  => ohc_i2u( '1770116508278-f6a33956-29f9-4633-a858-00809445116b.jpg' ),
			'info_alt'  => 'Laboratory biomarker analysis',
			'who_title' => 'Who May Benefit From Advanced Diagnostic & Laboratory?',
			'who_text'  => 'Advanced Diagnostic & Laboratory services are essential for individuals seeking a deeper understanding of their internal health. Whether you are experiencing unexplained symptoms, managing a chronic condition, or simply want to optimize your physical performance, precise data leads to better health outcomes.',
			'who'       => array(
				array( 'users', 'Early Detection & Prevention', 'Ideal for identifying potential health risks before symptoms appear. Comprehensive testing allows for proactive measures to prevent chronic conditions and supports long-term longevity.' ),
				array( 'shield', 'Personalized Treatment Plans', 'Essential for those needing targeted care. Accurate lab data enables medical professionals to tailor therapies specifically to your body’s unique biological needs, ensuring more effective results.' ),
			),
			'who_img'   => ohc_i2u( '1770118440843-aa5efb99-0348-40ff-b049-7d9002050ab2.jpg' ),
			'who_alt'   => 'Doctor reviewing lab results with a patient',
			'cta_title' => 'Take the First Step Toward Precision Health Insights',
			'cta_text'  => 'Schedule a confidential consultation to review your health goals and find the right diagnostic testing for you.',
			'cta_note'  => $cta_note,
		),
	);
}

/* =====================================================================
 * SERVICE PHOTOS – sharp, fast Unsplash photos (free licence).
 * Each entry: hero, info ("What is…"), who ("Who may benefit"), card, approach (HRT only).
 * The original photos stay as automatic fallbacks if a photo ever fails to load.
 * To change a photo: find one on unsplash.com, copy the part after "photo-" from its image URL.
 * ===================================================================== */
function ohc_service_photos() {
	return array(
		'hormone-replacement' => array(
			'hero'     => ohc_us( '1758691461935-202e2ef6b69f' ), // doctor talking to patient
			'info'     => ohc_us( '1615461066159-fea0960485d5' ), // blood draw for hormone testing
			'approach' => ohc_us( '1666886573531-48d2e3c2b684' ), // doctor showing results on tablet
			'who'      => ohc_us( '1758691031787-90867cb6fb2c' ), // couple smiling together
		),
		'peptide-therapy' => array(
			'hero' => ohc_us( '1578308175085-444a1fbea0fe' ), // syringe and vial
			'info' => ohc_us( '1579165466949-3180a3d056d5' ), // scientist with pipette
			'who'  => ohc_us( '1599058917212-d750089bc07e' ), // performance & recovery
		),
		'weight-loss' => array(
			'hero' => ohc_us( '1675270444770-1a6d1f69aefc' ), // measuring waist
			'info' => ohc_us( '1764314484083-cbd0de7e512c' ), // doctor with patient on scale
			'who'  => ohc_us( '1675270882554-ab6817fb44f3' ), // nutrition consultation
		),
		'sexual-wellness' => array(
			'hero' => ohc_us( '1541089404510-5c9a779841fc' ), // couple embracing
			'info' => ohc_us( '1758691462878-6edc3d3da1be' ), // private consultation
			'who'  => ohc_us( '1762445422858-49a118151881' ), // smiling couple
		),
		'aesthetics' => array(
			'hero' => ohc_us( '1552693673-1bf958298935' ),    // facial skincare treatment
			'info' => ohc_us( '1713085085470-fba013d67e65' ), // facial peel by a doctor
			'who'  => ohc_us( '1728727217834-b190862837a3' ), // smiling woman, healthy skin
		),
		'hair-restoration' => array(
			'hero' => ohc_us( '1512663150964-d8f43c899f76' ), // man checking his hair
			'info' => ohc_us( '1633179963355-44f57f194d54' ), // hands through hair
			'who'  => ohc_us( '1631217868264-e5b90bb7e133' ), // doctor consultation
		),
		'advanced-diagnostic-laboratory' => array(
			'hero' => ohc_us( '1630959305790-4c956ce6c0b6' ), // microscope in lab
			'info' => ohc_us( '1606206591513-adbfbdd7a177' ), // blood collection tubes
			'who'  => ohc_us( '1758691461990-03b49d969495' ), // doctor reviewing chart
		),
	);
}

/** Services with the new photos applied (old photos kept as *_fb fallbacks). */
function ohc_services() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}
	$services = ohc_services_base();
	foreach ( ohc_service_photos() as $slug => $ph ) {
		if ( ! isset( $services[ $slug ] ) ) {
			continue;
		}
		$s = &$services[ $slug ];
		foreach ( array( 'hero' => 'hero_img', 'info' => 'info_img', 'who' => 'who_img' ) as $k => $field ) {
			if ( ! empty( $ph[ $k ] ) ) {
				$s[ $field . '_fb' ] = $s[ $field ];
				$s[ $field ]         = $ph[ $k ];
			}
		}
		$s['card_img_fb'] = $s['card_img'];
		$s['card_img']    = ! empty( $ph['card'] ) ? $ph['card'] : $s['hero_img'];
		if ( ! empty( $ph['approach'] ) && ! empty( $s['approach'] ) ) {
			$s['approach']['img_fb'] = $s['approach']['img'];
			$s['approach']['img']    = $ph['approach'];
		}
		unset( $s );
	}
	$cache = $services;
	return $cache;
}

/* =====================================================================
 * AT-HOME TEST KITS (one shared template)
 * key = page slug. price_old = '' means no discount shown.
 * stripe / prices / video can be overridden in Customize → Test Kits.
 * ===================================================================== */
function ohc_kits() {
	return array(

		'optimize-dna' => array(
			'name'       => 'Optimize DNA',
			'sub'        => 'Genetic Wellness Kit',
			'tag'        => 'Genetic Wellness',
			'icon'       => 'dna',
			'svc_sub'    => 'At-home genetic wellness kit',
			'svc_text'   => 'Understand how your unique genetics may influence aging, metabolism, hormones, and recovery across 10 core biological domains.',
			'card_text'  => 'One at-home genetic kit to help you understand how your unique genetics may influence longevity, metabolism, hormones, recovery and more across 10 core biological domains.',
			'img'        => 'optimize-dna-kit.jpg',
			'card_img'   => 'optimize-dna-card.jpg',
			'stripe'     => 'https://buy.stripe.com/9B614n7VYfiS9Bh1N86EU01',
			'price_old'  => '$599',
			'price_new'  => '$499',
			'price_tag'  => 'Launch Special',
			'price_note' => 'You save $100',
			'video'      => 'Xk55xLMekoM', // DUMMY – replace with the real Optimize DNA video ID
			'hero_badge' => '✦ Optimize DNA — Genetic Wellness Kit',
			'hero_title' => 'What if your DNA came with an <span class="ohc-text-gradient">owner’s manual?</span>',
			'hero_desc'  => 'One at-home genetic kit can help you better understand how your unique genetics may influence:',
			'features'   => array( 'Longevity & healthy aging', 'Brain performance & cognitive resilience', 'Inflammatory response', 'Methylation & MTHFR pathways', 'Metabolism & weight management', 'Mitochondrial energy', 'Nutrient utilization', 'Hormonal health', 'Recovery & physical performance', 'Detoxification & antioxidant pathways' ),
			'features_cols' => 2,
			'hook'       => 'Stop guessing. Start understanding your biology.',
			'float'      => array( array( '10', 'Core Domains', 'Biological systems' ), array( '44', 'Categories', 'Detailed insights' ) ),
			'order_btn'  => 'Order Optimize DNA — Genetic Wellness Kit',
			'order_short'=> 'Order Optimize DNA',
			'points'     => array( 'Simple, at-home testing', 'Personalized report', 'Secure checkout', 'Prepaid return mailer' ),
			'trust'      => 'Secure checkout powered by Stripe',
			'how_desc'   => 'From your doorstep to your personalized report — no clinic visit required.',
			'steps'      => array(
				array( 'cart', 'Order online', '' ),
				array( 'box', 'Kit arrives at home', '' ),
				array( 'swab', 'Collect sample', '' ),
				array( 'mail', 'Return it', '' ),
				array( 'dna', 'DNA analyzed', '' ),
				array( 'report', 'Personalized report delivered', '' ),
				array( 'doctor', 'Professional review', '', true ),
			),
			'bp_badge'   => 'What Your Blueprint Reveals',
			'bp_eyebrow' => 'A comprehensive look inside the 10 core biological systems that define your health',
			'bp_title'   => 'Not just a report. <span class="ohc-text-gradient">The answers to your biology.</span>',
			'bp_text'    => 'Most genetic tests give you raw data you can’t interpret. Optimize DNA - Genetic Wellness Kit translates your unique genome into actionable, lifelong wellness intelligence.',
			'bp_points'  => array(),
			'bp_note'    => array(),
			'pillars'    => array(
				array( 'search', 'Stop the Guesswork, End the Trial-and-Error', 'Gain clarity on selected genetic predispositions to make more informed nutrition and lifestyle choices alongside your healthcare provider.' ),
				array( 'network', 'Systems-Level Biological Mapping', 'Your body doesn’t work in isolation. We analyze how your genetic variants cross-communicate across energy systems, cellular defense, and hormone signaling.' ),
				array( 'check-square', 'Actionable Lifestyle & Nutritional Guidance', 'Clear, science-backed insights you can immediately bring to your functional healthcare practitioner or use to tailor your daily nutrition, sleep, and recovery routines.' ),
			),
			'scope_badge'=> 'Report Scope',
			'scope_title'=> '10 Core Biological Domains <span class="ohc-text-gradient">(44 Categories)</span>',
			'scope_desc' => 'Comprehensive Genetic Intelligence Across 10 Core Domains',
			'scope_stats'=> array( array( '10', 'Core Biological<br>Domains', true ), array( '44', 'Detailed<br>Categories', true ) ),
			'scope_label'=> 'Domain',
			'domains'    => array(
				array( 'brain', 'Cognitive Performance & Longevity', 'Understand predispositions for memory retention, neuroplasticity, BDNF signaling, and age-related brain resilience.' ),
				array( 'flame', 'Metabolism & Energy Expenditure', 'Explore selected genetic variations influencing lipid particle handling, blood glucose regulation, and metabolic rate.' ),
				array( 'hourglass', 'Cellular Longevity & Senescence', 'Decode telomere maintenance, NAD+ cellular energy pathways, and biological aging triggers.' ),
				array( 'dna', 'Methylation & MTHFR Pathways', 'Identify genetic bottlenecks in folate metabolism, homocysteine balance, and DNA repair capacity.' ),
				array( 'pulse', 'Hormonal & Androgen Balance', 'Evaluate testosterone synthesis, estrogen clearance, and endocrine receptivity for long-term vitality.' ),
				array( 'leaf', 'Food Sensitivity & Gut Barrier Integrity', 'Clarify gluten/lactose tolerance tendencies, intestinal mucosal strength, and microbiome responsiveness.' ),
				array( 'bolt', 'Mitochondrial Health & Cellular Defense', 'Understand genetic predispositions related to mitochondrial energy production, antioxidant defense mechanisms, and detoxification pathways.' ),
				array( 'shield', 'Inflammatory Response Regulation', 'Explore genetic variations influencing inflammatory response pathways and cellular recovery.' ),
				array( 'dumbbell', 'Musculoskeletal & Recovery Potential', 'Explore selected genetic variations associated with muscle mass maintenance, exercise response, and tissue recovery capacity.' ),
				array( 'sparkle', 'Dermatology & Skin Aesthetics', 'Uncover genetic markers for collagen integrity, photo-aging, and skin elasticity.' ),
			),
			'scope_note' => array(),
			'cta_badge'  => 'Launch Special',
			'cta_title'  => 'Stop guessing. <span class="ohc-cta-accent">Start understanding your biology.</span>',
			'cta_text'   => 'Optimize DNA — Genetic Wellness Kit. One at-home kit, 10 core biological domains, 44 categories.',
			'disclaimer' => 'Optimize DNA provides educational information about selected genetic variations. It does not diagnose disease, measure current nutrient or hormone levels, or establish a need for supplements, medications, or peptides. Consider findings alongside your health history and guidance from a qualified healthcare professional.',
		),

		'optimize-pgx' => array(
			'name'       => 'Optimize PGx',
			'sub'        => 'PGx Medication Genetics Kit',
			'tag'        => 'Medication Genetics',
			'icon'       => 'capsule',
			'svc_sub'    => 'Medication genetics kit',
			'svc_text'   => 'Understand how your genetics may affect certain medications, with a clinical report to review with your prescribing provider.',
			'card_text'  => 'One non-invasive cheek swab with genetic insights to help you and your prescribing provider evaluate how your body may metabolize and respond to specific medications.',
			'img'        => 'optimize-pgx-kit.jpg',
			'card_img'   => 'optimize-pgx-card.jpg',
			'stripe'     => 'https://buy.stripe.com/4gM9ATa464Ee14L8bw6EU02',
			'price_old'  => '$449',
			'price_new'  => '$349',
			'price_tag'  => 'Save $100',
			'price_note' => 'You save $100',
			'video'      => 'Xk55xLMekoM', // DUMMY – replace with the real Optimize PGx video ID
			'hero_badge' => '✦ Optimize PGx — PGx Medication Genetics Kit',
			'hero_title' => 'Understand How Your Genetics May Affect <span class="ohc-text-gradient">Certain Medications.</span>',
			'hero_desc'  => 'One non-invasive at-home cheek swab provides genetic insights to help you and your prescribing healthcare provider evaluate how your body may metabolize and respond to specific medications.',
			'features'   => array( 'Explore genetic variations influencing drug metabolism pathways', 'Help reduce the trial-and-error approach to select prescriptions', 'Comprehensive review covering cardiovascular, mental health, and pain response', 'Includes clinical report reviewed by a qualified healthcare professional', 'Evaluates key drug-metabolism pathways (including CYP450 family)' ),
			'features_cols' => 1,
			'hook'       => 'Stop the medication guesswork. Start personalizing your care with clinical genetic insights.',
			'float'      => array( array( '6', 'Clinical Categories', 'Therapeutic areas' ), array( 'CYP', 'CYP450 Pathways', 'Drug metabolism' ) ),
			'order_btn'  => 'Order Optimize PGx — Medication Genetics Kit',
			'order_short'=> 'Order Optimize PGx',
			'points'     => array( 'Non-invasive cheek swab', 'Clinical report', 'Professional review', 'CYP450 pathways' ),
			'trust'      => 'Secure & confidential clinical processing',
			'how_desc'   => 'Simple, at-home collection with licensed provider review',
			'steps'      => array(
				array( 'cart', 'Order online', '' ),
				array( 'box', 'Kit arrives at home', '' ),
				array( 'swab', 'Collect sample', '' ),
				array( 'mail', 'Return it', '' ),
				array( 'flask', 'Certified Lab Analysis', 'A CLIA-certified laboratory analyzes your key drug-metabolizing enzymes (CYP450 pathways).' ),
				array( 'report', 'Personalized report delivered', '' ),
				array( 'doctor', 'Professional review', '', true ),
			),
			'bp_badge'   => 'What Your PGx Blueprint Reveals',
			'bp_eyebrow' => 'A clinical look inside your genetic pathways to help your provider tailor medication strategies.',
			'bp_title'   => 'Not just a test. <span class="ohc-text-gradient">Clinical clarity for your medications.</span>',
			'bp_text'    => 'Every individual processes medications differently. Optimize PGx translates key genetic variants into clear, actionable insights your prescribing doctor can use to make more informed treatment decisions.',
			'bp_points'  => array(
				array( 'Reduce Prescription Trial-and-Error', 'Help your doctor anticipate how your liver enzymes may metabolize specific therapies before starting a new prescription.' ),
				array( 'Support Safer Prescribing Conversations', 'Identify genetic variations linked to standard, intermediate, poor, or ultra-rapid metabolism to help minimize unexpected adverse responses.' ),
				array( 'Actionable Provider Guidance', 'Clear, clinically structured reports designed specifically to be shared with and interpreted by your licensed prescribing healthcare provider.' ),
			),
			'bp_note'    => array( 'Important Safety Note', 'Optimize PGx is provided for educational and clinical decision-support purposes. Never start, stop, or change any medication or dosage without direct consultation with your prescribing healthcare provider.' ),
			'pillars'    => array(
				array( 'check-square', 'Informed Prescribing Support', 'Help reduce the trial-and-error approach by providing genetic insights into how your liver enzymes may metabolize specific prescription therapies.' ),
				array( 'network', 'Systems-Level Drug Pathway Mapping', 'Evaluate core pharmacokinetic pathways (including the CYP450 enzyme family) that directly influence drug clearance, activation, and breakdown.' ),
				array( 'report', 'Actionable Provider Guidance', 'Receive a clear, clinically structured report tailored for you to review directly with your prescribing physician or clinical pharmacist.' ),
			),
			'scope_badge'=> 'Clinical Scope',
			'scope_title'=> 'Key Drug-Gene <span class="ohc-text-gradient">Interaction Categories</span>',
			'scope_desc' => 'Comprehensive pharmacogenomic profiling across essential therapeutic areas to inform discussions with your prescribing healthcare provider.',
			'scope_stats'=> array( array( '6', 'Therapeutic<br>Categories', true ), array( 'CYP450', 'Core Enzyme<br>Pathways', false ) ),
			'scope_label'=> 'Category',
			'domains'    => array(
				array( 'brain', 'Mental Health & Neuropsychiatry', 'Explore genetic variations influencing the breakdown and transport of common antidepressants, mood stabilizers, and anxiolytics.' ),
				array( 'heart', 'Cardiovascular Therapeutics', 'Understand genetic factors associated with blood thinner response (including antiplatelet pathways), statin sensitivity, and blood pressure management.' ),
				array( 'pulse', 'Pain Management & Analgesics', 'Identify liver enzyme variations that may affect how your body metabolizes pain relief therapies and anti-inflammatory medications.' ),
				array( 'dna', 'Core Cytochrome P450 Enzymes (CYP450)', 'Profile essential metabolic pathways (such as CYP2D6, CYP2C19, CYP2C9, and CYP3A4) to evaluate standard, intermediate, poor, or rapid metabolizer status.' ),
				array( 'capsule', 'Gastrointestinal & Acid Reducers', 'Examine how your genetic profile interacts with common proton pump inhibitors (PPIs) and stomach acid control medications.' ),
				array( 'shield', 'Immune & Inflammatory Modulators', 'Evaluate genetic variations that help healthcare providers assess biological response to select immunosuppressants and targeted therapies.' ),
			),
			'scope_note' => array( 'Important Clinical Safety Notice', 'Optimize PGx provides genetic insights to inform medical discussions with your physician or clinical pharmacist. Results do not guarantee medication efficacy or completely prevent adverse events. Never start, stop, or adjust prescription dosages without consulting your prescribing healthcare provider.' ),
			'cta_badge'  => 'Clinical Genetic Insights',
			'cta_title'  => 'Stop the medication guesswork. <span class="ohc-cta-accent">Start personalizing your care.</span>',
			'cta_text'   => 'Optimize PGx — Medication Genetics Kit. One non-invasive cheek swab and a clinical report reviewed by a qualified healthcare professional.',
			'disclaimer' => 'Optimize PGx provides educational and clinical informational resources regarding selected genetic variations and drug metabolism pathways. It does not select a specific medication, guarantee therapeutic efficacy, or predict adverse drug reactions with certainty. Never start, stop, or change any medication or dosage without direct consultation and guidance from your prescribing healthcare professional.',
		),

		'optimize-sti' => array(
			'name'       => 'Optimize Sexual Health',
			'sub'        => 'At-Home STI Collection Kit',
			'tag'        => 'Sexual Health',
			'icon'       => 'shield',
			'svc_sub'    => 'At-home STI collection kit',
			'svc_text'   => 'Private, laboratory-supported screening for specific infections from home, with confidential digital results.',
			'card_text'  => 'Private, laboratory-supported screening for Chlamydia & Gonorrhea from home, delivered in plain packaging with confidential digital results.',
			'img'        => 'optimize-sti-kit.jpg',
			'card_img'   => 'optimize-sti-card.jpg',
			'stripe'     => 'https://buy.stripe.com/bJefZh3FI2w6dRxbnI6EU04',
			'price_old'  => '',
			'price_new'  => '$69',
			'price_tag'  => 'Lab & Report Included',
			'price_note' => 'Kit, Lab Processing & Digital Report Included',
			'video'      => 'Xk55xLMekoM', // DUMMY – replace with the real video ID (or empty '' to hide the video)
			'hero_badge' => '✦ Optimize Sexual Health — At-Home STI Collection Kit',
			'hero_title' => 'Private at-home collection. <span class="ohc-text-gradient">Clear next steps.</span>',
			'hero_desc'  => 'Laboratory-supported screening for specific infections from home. One kit provides confidential collection and clear reporting to help guide your sexual health discussions.',
			'features'   => array( 'Targeted laboratory screening for specified infections (Chlamydia & Gonorrhea)', 'Lab-supported collection method (urine or targeted swab based on panel requirements)', 'Delivered in plain, unmarked outer packaging for privacy', 'Confidential digital results delivered through a secure portal', 'Clear next steps and clinical care pathway guidance for positive findings', 'Includes prepaid return packaging directly to the analyzing laboratory' ),
			'features_cols' => 1,
			'hook'       => 'Take the guesswork out of routine screening with convenient at-home collection.',
			'float'      => array( array( '2', 'Targeted Infections', 'Lab-validated panel' ), array( 'icon:lock', 'Plain Packaging', 'Unmarked delivery' ) ),
			'order_btn'  => 'Order Optimize Sexual Health Kit',
			'order_short'=> 'Order Your Kit',
			'points'     => array( 'Plain outer packaging', 'Secure digital results', 'Accredited laboratory analysis', 'Prepaid return mailer included' ),
			'trust'      => 'Clear physician-guided follow-up pathways',
			'how_desc'   => 'Private collection, accredited lab analysis and secure digital results.',
			'steps'      => array(
				array( 'cart', 'Order online', '' ),
				array( 'box', 'Kit arrives in plain packaging', '' ),
				array( 'swab', 'Collect your specimen', '' ),
				array( 'mail', 'Return it to the lab (prepaid)', '' ),
				array( 'flask', 'Accredited lab analysis', '' ),
				array( 'lock', 'Secure digital results', '' ),
				array( 'doctor', 'Clear next steps if needed', '' ),
			),
			'bp_badge'   => 'What Your Testing Reveals',
			'bp_eyebrow' => 'Targeted laboratory screening designed for privacy, clinical clarity, and timely care.',
			'bp_title'   => 'Not just a test. <span class="ohc-text-gradient">Confidential clarity for your health.</span>',
			'bp_text'    => 'Many common infections show no early symptoms. Optimize Sexual Health provides access to laboratory-supported screening from home, giving you the facts you need to protect your health and your partner’s.',
			'bp_points'  => array(),
			'bp_note'    => array(),
			'pillars'    => array(
				array( 'lock', 'Private & Convenient Collection', 'Collect your specimen in the privacy of your home. Orders arrive and return in plain, unmarked outer packaging to protect your confidentiality.' ),
				array( 'flask', 'Targeted Laboratory Screening', 'Samples are processed by an accredited clinical laboratory using validated assays specifically calibrated for the infections listed in your panel.' ),
				array( 'check-square', 'Clear Follow-Up Pathways', 'Receive straightforward results through a secure portal, paired with clinical guidance and next steps if your findings indicate follow-up care is needed.' ),
			),
			'scope_badge'=> 'Testing Scope',
			'scope_title'=> 'Targeted <span class="ohc-text-gradient">Panel Coverage</span>',
			'scope_desc' => 'Specific infections analyzed in this collection panel using laboratory-validated assays.',
			'scope_stats'=> array( array( '2', 'Targeted<br>Infections', true ), array( 'Lab', 'Validated<br>Assays', false ) ),
			'scope_label'=> 'Panel Item',
			'domains'    => array(
				array( 'flask', 'Chlamydia trachomatis', 'Targeted molecular detection for one of the most common bacterial sexually transmitted infections, which frequently presents without noticeable symptoms.' ),
				array( 'search', 'Neisseria gonorrhoeae', 'Laboratory screening to identify the presence of gonorrhea bacteria, supporting timely clinical discussions and targeted treatment protocols.' ),
				array( 'report', 'Specimen Requirements & Assay Limits', 'Clear instructions based on supported home-collection methods (such as lab-approved urine collection or targeted swabs). Results reflect only the specific pathogens included in this panel.' ),
			),
			'scope_note' => array(),
			'cta_badge'  => 'Private & Confidential',
			'cta_title'  => 'Take the guesswork out of routine screening <span class="ohc-cta-accent">with convenient at-home collection.</span>',
			'cta_text'   => 'Optimize Sexual Health — At-Home STI Collection Kit.',
			'disclaimer' => 'Optimize Sexual Health provides laboratory testing for the specific infections listed in the selected panel. It does not screen for all sexually transmitted infections or replace regular in-person clinical examinations. A negative result reflects the specimen provided and the limits of the specific assay. In the event of a positive result, follow-up consultation and treatment with a licensed healthcare provider are required.',
		),
	);
}

/* =====================================================================
 * AT-HOME TESTING LISTING
 * ===================================================================== */
function ohc_testing_content() {
	return array(
		'badge' => 'Optimize Health Clinic',
		'title' => 'At-Home <span class="ohc-text-gradient">Testing</span>',
		'desc'  => 'Choose the test that fits your goals. Each kit is collected privately at home. Select a test to see full details and order.',
		'disclosure_title' => 'Important Clinical & Regulatory Disclosure',
		'disclosure' => 'At-home testing kits offered by Optimize Health Clinic provide educational and screening insights and do not replace professional medical care. Never start, stop, or change medications without consulting your prescribing healthcare provider. Results cover only specified markers or panel pathogens.',
	);
}
