<?php
/**
 * Static content ported from the Gradulon React app.
 *
 * @package Gradulon
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Programme cards used on home + programmes pages.
 *
 * @return array<int, array<string, string>>
 */
function gradulon_programmes(): array {
	return [
		[
			'slug'     => 'honorary-doctorate',
			'name'     => 'Honorary Doctorate',
			'category' => 'Recognition',
			'number'   => '01',
			'short'    => 'Recognising a lifetime of meaningful contribution.',
			'icon'     => 'award',
		],
		[
			'slug'     => 'phd',
			'name'     => 'PhD',
			'category' => 'Research doctorate',
			'number'   => '02',
			'short'    => 'Turn your questions into original knowledge.',
			'icon'     => 'graduation',
		],
		[
			'slug'     => 'dba',
			'name'     => 'DBA',
			'category' => 'Professional doctorate',
			'number'   => '03',
			'short'    => 'Bring research-led thinking to real business challenges.',
			'icon'     => 'briefcase',
		],
		[
			'slug'     => 'agentic-ai',
			'name'     => 'Agentic AI',
			'category' => 'Specialist training',
			'number'   => '04',
			'short'    => 'Build the skills for the next generation of AI.',
			'icon'     => 'cpu',
		],
		[
			'slug'     => 'cybersecurity',
			'name'     => 'Cybersecurity',
			'category' => 'Specialist training',
			'number'   => '05',
			'short'    => 'Develop the expertise to protect what matters.',
			'icon'     => 'shield-check',
		],
	];
}

/**
 * Why Gradulon feature grid.
 *
 * @return array<int, array<string, string>>
 */
function gradulon_features(): array {
	return [
		[
			'icon'        => 'compass',
			'title'       => 'Individual Pathway Guidance',
			'description' => 'Every learner’s journey is different. We take time to understand your goals, background and aspirations before suggesting a direction.',
		],
		[
			'icon'        => 'eye',
			'title'       => 'Clarity Before Commitment',
			'description' => 'Explore your options and understand what each pathway involves before you decide. No pressure — just informed guidance.',
		],
		[
			'icon'        => 'graduation',
			'title'       => 'Professional and Academic Development',
			'description' => 'Whether advancing research or strengthening professional expertise, our guidance supports meaningful growth at every stage.',
		],
		[
			'icon'        => 'clock',
			'title'       => 'Flexible Learning Opportunities',
			'description' => 'We recognise that learning fits around life. Pathways can accommodate working professionals and varied commitments.',
		],
		[
			'icon'        => 'globe',
			'title'       => 'Global Educational Perspective',
			'description' => 'We approach education with an international outlook, helping you navigate pathways across institutions and borders.',
		],
		[
			'icon'        => 'shield',
			'title'       => 'Responsible and Transparent Guidance',
			'description' => 'We are honest about what we can and cannot offer. Admissions decisions always remain with the relevant awarding institution.',
		],
	];
}

/**
 * How it works steps.
 *
 * @return array<int, array<string, string>>
 */
function gradulon_process_steps(): array {
	return [
		[
			'title'       => 'Initial Consultation',
			'description' => 'A conversation about your goals, experience and what you hope to achieve.',
		],
		[
			'title'       => 'Profile and Eligibility Assessment',
			'description' => 'We review your background to help identify pathways that may suit your aspirations.',
		],
		[
			'title'       => 'Pathway Exploration',
			'description' => 'We discuss suitable options, what each involves and how they align with your goals.',
		],
		[
			'title'       => 'Application and Guidance',
			'description' => 'Where you choose to proceed, we offer guidance through the next steps, with admissions decisions made by the awarding institution.',
		],
	];
}

/**
 * Homepage FAQs.
 *
 * @return array<int, array<string, string>>
 */
function gradulon_faqs(): array {
	return [
		[
			'question' => 'What programmes does Gradulon offer?',
			'answer'   => 'Gradulon provides guidance across five areas: Honorary Doctorate recognition, PhD and DBA doctoral pathways, and specialist training in Agentic AI and Cybersecurity. Each has its own dedicated page explaining what it involves.',
		],
		[
			'question' => 'Is Gradulon a degree-awarding institution?',
			'answer'   => 'No. Gradulon does not imply accreditation or degree-awarding powers. We provide guidance and help you explore pathways; admissions and any awarding decisions belong to the relevant awarding institution.',
		],
		[
			'question' => 'What is an honorary doctorate?',
			'answer'   => 'An honorary doctorate is a recognition award for distinguished professional achievement, leadership and contribution to society. It is not an earned research degree and does not replace a PhD, confer a professional licence or establish academic eligibility.',
		],
		[
			'question' => 'What is the difference between a PhD and a DBA?',
			'answer'   => 'A PhD is a research-led doctoral pathway focused on developing an original contribution to knowledge. A DBA is an applied professional doctorate that connects advanced research with real business challenges, strategy and leadership.',
		],
		[
			'question' => 'Who are the Agentic AI and Cybersecurity programmes for?',
			'answer'   => 'These specialist training pathways are for technology professionals, business innovators and learners who want practical foundations in goal-directed AI systems or in digital security, risk management and resilience.',
		],
		[
			'question' => 'How do I book a consultation?',
			'answer'   => 'Use the “Book a consultation” or “Book a conversation” links throughout the site. You’ll be taken to a short form where you can share your goals and preferred time, and our team will follow up to arrange a conversation.',
		],
		[
			'question' => 'Does Gradulon guarantee admission?',
			'answer'   => 'No. We provide guidance to help you explore and prepare. Admission, eligibility and awarding decisions are always made by the relevant awarding institution, not by Gradulon.',
		],
	];
}

/**
 * Insights cards for home + archive.
 *
 * @return array<int, array<string, mixed>>
 */
function gradulon_insights(): array {
	return [
		[
			'slug'        => 'choosing-your-doctoral-pathway',
			'title'       => 'PhD or DBA: finding your doctoral pathway',
			'category'    => 'Doctoral Education',
			'date'        => '30 October 2026',
			'read'        => '4 min read',
			'intro'       => 'Two doctoral pathways. Different purposes. Start with the questions you want to answer.',
			'image'       => 'doctoral-pathway.jpg',
			'image_alt'   => 'Students collaborating around books in a university setting',
			'forthcoming' => false,
		],
		[
			'slug'        => 'understanding-agentic-ai',
			'title'       => 'Beyond prompts: understanding Agentic AI',
			'category'    => 'Agentic AI and Automation',
			'date'        => '27 October 2026',
			'read'        => '3 min read',
			'intro'       => 'From generating answers to coordinating actions: what changes when AI becomes agentic?',
			'image'       => 'agentic-ai.jpg',
			'image_alt'   => 'Abstract visualisation of artificial intelligence networks',
			'forthcoming' => false,
		],
		[
			'slug'        => 'cybersecurity-is-everyones-responsibility',
			'title'       => 'Cybersecurity starts with everyday decisions',
			'category'    => 'Cybersecurity',
			'date'        => '23 October 2026',
			'read'        => '3 min read',
			'intro'       => 'A resilient organisation starts with informed people, not just stronger technology.',
			'image'       => 'cybersecurity.jpg',
			'image_alt'   => 'Digital security and cybersecurity technology close-up',
			'forthcoming' => false,
		],
		[
			'slug'        => 'phd-vs-dba-which-pathway-is-right-for-you',
			'title'       => 'PhD vs DBA: Which Pathway Is Right for You?',
			'category'    => 'Doctoral Education',
			'date'        => null,
			'read'        => '5 min read',
			'intro'       => 'A practical comparison of two doctoral pathways and the questions that help you choose.',
			'image'       => 'phd-vs-dba.jpg',
			'image_alt'   => 'Notebook and laptop on a desk during focused study',
			'forthcoming' => true,
		],
		[
			'slug'        => 'what-is-an-honorary-doctorate',
			'title'       => 'What Is an Honorary Doctorate?',
			'category'    => 'Honorary Recognition',
			'date'        => null,
			'read'        => '4 min read',
			'intro'       => 'Understanding honorary recognition, how it differs from an earned degree, and what it does not confer.',
			'image'       => 'honorary-doctorate.jpg',
			'image_alt'   => 'Professionals celebrating achievement together',
			'forthcoming' => true,
		],
		[
			'slug'        => 'understanding-doctoral-education',
			'title'       => 'Understanding Doctoral Education',
			'category'    => 'Doctoral Education',
			'date'        => null,
			'read'        => '5 min read',
			'intro'       => 'What doctoral study involves, the forms it takes, and how to think about whether it is right for you.',
			'image'       => 'doctoral-education.jpg',
			'image_alt'   => 'University library shelves filled with academic books',
			'forthcoming' => true,
		],
	];
}
