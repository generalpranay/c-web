<?php
/**
 * Legal document content — Privacy Policy and Terms of Use.
 *
 * DRAFTING NOTE FOR THE SITE OWNER
 * --------------------------------
 * These documents were prepared to describe how this website actually behaves
 * (see sui_legal_effective_date below for the revision date). They are a
 * starting point, not legal advice, and have not been reviewed by a lawyer.
 * Have counsel familiar with PIPEDA and Northwest Territories law review them
 * before launch, and revisit them whenever the site starts collecting
 * information it does not collect today (analytics, newsletter sign-ups,
 * embedded video, a job application form, and so on).
 *
 * Content is held here as structured arrays so both documents share one
 * renderer and the wording lives in a single file.
 *
 * @package Sahtu_Institutional
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Revision date shown at the top of both documents.
 */
function sui_legal_effective_date() {
    return '6 August 2026';
}

/**
 * Privacy officer / accountable individual under PIPEDA.
 */
function sui_privacy_officer() {
    return array(
        'name'  => 'James Pope',
        'role'  => 'General Manager',
        'email' => 'gm@sahtu.org',
        'phone' => '867-621-0116',
    );
}

/**
 * Registered office address, as a list of lines.
 */
function sui_office_address_lines() {
    return array(
        'Sahtu United Incorporated',
        'P.O. Box 99',
        '5 Junkers Road',
        'Norman Wells, NT  X0E 0V0',
        'Canada',
    );
}

/**
 * Privacy Policy content.
 *
 * @return array{title:string,intro:string,sections:array}
 */
function sui_privacy_policy_content() {
    $officer = sui_privacy_officer();
    $contact = $officer['name'] . ', ' . $officer['role'];

    return array(
        'title' => 'Privacy Policy',
        'intro' => 'Sahtu United Incorporated respects the privacy of everyone who visits this website. This policy explains what information we collect through the site, why we collect it, who else can see it, and how you can ask us about it. It applies to this website only.',
        'sections' => array(

            array(
                'heading' => 'Who is responsible for your information',
                'blocks'  => array(
                    array( 'p' => 'Sahtu United Incorporated is responsible for personal information under its control. We have designated the following individual as accountable for our compliance with this policy and with Canada&rsquo;s <em>Personal Information Protection and Electronic Documents Act</em> (PIPEDA):' ),
                    array( 'contact' => true ),
                ),
            ),

            array(
                'heading' => 'Information you give us',
                'blocks'  => array(
                    array( 'p' => 'If you send us a message through the contact form on this website, we receive whatever you choose to put into it &mdash; typically your name, your email address, and the content of your message. The form sends that message to our office by email.' ),
                    array( 'p' => 'If you contact us directly by telephone or email instead, we receive whatever information you provide in the course of that correspondence.' ),
                    array( 'p' => 'We ask that you not send sensitive personal information through this website. Email is not a secure medium.' ),
                ),
            ),

            array(
                'heading' => 'Information collected automatically',
                'blocks'  => array(
                    array( 'p' => 'Like most websites, this site runs on a web server that keeps standard access logs. These typically record:' ),
                    array( 'ul' => array(
                        'the IP address of the device making the request',
                        'the date and time of the request',
                        'the page or file requested',
                        'the browser and operating system reported by your device',
                        'the page that referred you, if any',
                    ) ),
                    array( 'p' => 'We use these logs to keep the site running and secure. We do not use them to build a profile of you, and we do not attempt to identify individual visitors from them.' ),
                ),
            ),

            array(
                'heading' => 'Cookies and tracking',
                'blocks'  => array(
                    array( 'p' => 'This website sets no advertising cookies, no analytics cookies, and no tracking pixels. We do not use Google Analytics or any comparable service.' ),
                    array( 'p' => 'The site is built on WordPress, which sets cookies only for people who log in to the administration area. If you are simply reading the public pages, no WordPress cookie is set.' ),
                ),
            ),

            array(
                'heading' => 'Third-party services this site relies on',
                'blocks'  => array(
                    array( 'p' => 'Some parts of this website are loaded from other companies&rsquo; servers. When your browser fetches those files, that company necessarily receives your IP address and basic browser information. We do not control what they do with it. At present those services are:' ),
                    array( 'dl' => array(
                        array( 'Google Fonts', 'Supplies the typefaces and icons used across the site, from <em>fonts.googleapis.com</em>. Subject to Google&rsquo;s privacy policy.' ),
                        array( 'Tailwind CSS (CDN)', 'Supplies the styling framework, from <em>cdn.tailwindcss.com</em>.' ),
                        array( 'Unsplash', 'Supplies some of the photographs shown on the site, from <em>images.unsplash.com</em>.' ),
                    ) ),
                    array( 'p' => 'We are working to reduce our reliance on these services by hosting these files ourselves. This section will be updated when that happens.' ),
                    array( 'p' => 'If a contact form is in use on this site, it is provided by a WordPress plugin that transmits your message to our office by email. Message contents are not published anywhere on the site.' ),
                ),
            ),

            array(
                'heading' => 'Why we collect it',
                'blocks'  => array(
                    array( 'p' => 'We collect personal information through this website for these purposes only:' ),
                    array( 'ul' => array(
                        'to read and respond to enquiries you send us',
                        'to follow up on business, contracting, or joint venture discussions you have initiated',
                        'to keep the website available, secure, and working correctly',
                        'to meet legal or regulatory obligations that apply to us',
                    ) ),
                    array( 'p' => 'We will not use your information for a new purpose without asking you first, unless the law requires or permits it.' ),
                ),
            ),

            array(
                'heading' => 'Consent',
                'blocks'  => array(
                    array( 'p' => 'By sending us a message, you consent to our using the information in it to respond to you. You may withdraw that consent at any time, subject to legal and contractual restrictions and reasonable notice, by contacting the individual named above. Withdrawing consent may mean we are unable to continue a discussion with you.' ),
                ),
            ),

            array(
                'heading' => 'Who we share it with',
                'blocks'  => array(
                    array( 'p' => 'We do not sell, rent, or trade personal information. We do not share it for marketing purposes.' ),
                    array( 'p' => 'We may disclose personal information in these limited circumstances:' ),
                    array( 'ul' => array(
                        'to service providers who host this website or handle our email, and only so far as they need it to provide that service to us',
                        'to our professional advisors, where they are bound by confidentiality',
                        'where we are required or authorised to do so by law, or by a court or regulator with jurisdiction over us',
                    ) ),
                    array( 'p' => 'Some of these service providers may store or process information outside Canada, in which case it may be accessible to the courts and law enforcement of the country where it is held.' ),
                ),
            ),

            array(
                'heading' => 'How long we keep it',
                'blocks'  => array(
                    array( 'p' => 'We keep correspondence for as long as needed for the purpose it was collected for, and afterwards only as long as we are required to keep business records. When information is no longer needed, we destroy, erase, or anonymise it.' ),
                ),
            ),

            array(
                'heading' => 'How we protect it',
                'blocks'  => array(
                    array( 'p' => 'We apply safeguards appropriate to the sensitivity of the information, including restricting access to those who need it to do their work. No method of transmitting information over the internet is completely secure, and we cannot guarantee the security of information sent to us over the internet or by email.' ),
                ),
            ),

            array(
                'heading' => 'Your right to see and correct your information',
                'blocks'  => array(
                    array( 'p' => 'You may ask us whether we hold personal information about you, what we have, how we have used it, and who we have disclosed it to. You may ask us to correct anything inaccurate or incomplete.' ),
                    array( 'p' => 'Write to the individual named at the top of this policy. We will normally respond within thirty days. There is no charge for a routine request; if a request would involve significant cost, we will tell you the estimated cost before proceeding. We may need to verify your identity before releasing information, and in limited cases the law requires or permits us to withhold it &mdash; if so, we will explain why.' ),
                ),
            ),

            array(
                'heading' => 'Complaints',
                'blocks'  => array(
                    array( 'p' => 'If you are not satisfied with how we have handled your personal information, please raise it with us first, using the contact details above. We will investigate and respond.' ),
                    array( 'p' => 'If you remain dissatisfied, you may complain to the Office of the Privacy Commissioner of Canada, which oversees compliance with PIPEDA.' ),
                ),
            ),

            array(
                'heading' => 'Changes to this policy',
                'blocks'  => array(
                    array( 'p' => 'We may update this policy as our practices or the law change. The revision date at the top of the page shows when it was last changed. Material changes will be described on this page.' ),
                ),
            ),

            array(
                'heading' => 'How to reach us',
                'blocks'  => array(
                    array( 'p' => sprintf( 'Privacy enquiries should be addressed to %s at the registered office:', esc_html( $contact ) ) ),
                    array( 'address' => true ),
                ),
            ),
        ),
    );
}

/**
 * Terms of Use content.
 *
 * @return array{title:string,intro:string,sections:array}
 */
function sui_terms_content() {
    return array(
        'title' => 'Terms of Use',
        'intro' => 'These terms govern your use of the Sahtu United Incorporated website. By using the site, you accept them. If you do not accept them, please do not use the site.',
        'sections' => array(

            array(
                'heading' => 'What this website is for',
                'blocks'  => array(
                    array( 'p' => 'This website provides general information about Sahtu United Incorporated &mdash; who owns it, how it is governed, and the joint ventures it participates in. It is published for information only.' ),
                    array( 'p' => 'Nothing on this site is an offer, a solicitation, a tender, or a commitment to enter into any contract or business arrangement. Any work Sahtu United undertakes is governed by separate written agreements, and only those agreements bind us.' ),
                ),
            ),

            array(
                'heading' => 'Accuracy of the information',
                'blocks'  => array(
                    array( 'p' => 'We take reasonable care to keep this site accurate and current, but corporate information, ownership arrangements, personnel, and joint venture terms change. We do not warrant that everything on the site is complete, current, or free from error, and we may change or remove anything on it without notice.' ),
                    array( 'p' => 'If you need to rely on something you have read here, please confirm it with our office in writing first.' ),
                ),
            ),

            array(
                'heading' => 'No professional advice',
                'blocks'  => array(
                    array( 'p' => 'Nothing on this site constitutes legal, financial, technical, environmental, or other professional advice, and it should not be relied on as a substitute for advice from a qualified professional.' ),
                ),
            ),

            array(
                'heading' => 'Intellectual property',
                'blocks'  => array(
                    array( 'p' => 'The content of this site &mdash; text, layout, graphics, and the Sahtu United Incorporated name and logo &mdash; belongs to Sahtu United Incorporated or is used with permission, and is protected by copyright and trade-mark law.' ),
                    array( 'p' => 'You may view this site and print or download individual pages for your own personal, non-commercial reference. You may not otherwise reproduce, republish, distribute, or adapt any part of it without our written permission.' ),
                    array( 'p' => 'The names, marks, and corporate identities of our shareholder corporations and joint venture partners belong to those organisations and are used here with their permission.' ),
                ),
            ),

            array(
                'heading' => 'Acceptable use',
                'blocks'  => array(
                    array( 'p' => 'When using this site, you must not:' ),
                    array( 'ul' => array(
                        'harvest, scrape, or otherwise collect names, telephone numbers, or email addresses from the site for marketing, recruitment, or resale',
                        'send unsolicited commercial messages to any address published on this site',
                        'attempt to gain unauthorised access to the site, its server, or any connected system',
                        'introduce malicious code, or take any action that places an unreasonable load on the site',
                        'use the site for any unlawful purpose, or in any way that could damage or bring into disrepute Sahtu United Incorporated, its shareholders, or its partners',
                    ) ),
                ),
            ),

            array(
                'heading' => 'Links to other websites',
                'blocks'  => array(
                    array( 'p' => 'This site may link to websites operated by others. We provide those links for convenience only. We do not control those sites, do not endorse them, and are not responsible for their content or their privacy practices. Visiting them is at your own risk.' ),
                ),
            ),

            array(
                'heading' => 'Limitation of liability',
                'blocks'  => array(
                    array( 'p' => 'This site is provided on an &ldquo;as is&rdquo; and &ldquo;as available&rdquo; basis. To the fullest extent permitted by law, Sahtu United Incorporated, its directors, officers, employees, shareholders, and joint venture partners are not liable for any loss or damage &mdash; direct, indirect, incidental, consequential, or otherwise &mdash; arising from your use of, or inability to use, this site or anything on it.' ),
                    array( 'p' => 'We do not warrant that the site will be uninterrupted, error-free, or free of harmful components.' ),
                    array( 'p' => 'Nothing in these terms excludes or limits liability that cannot be excluded or limited under applicable law.' ),
                ),
            ),

            array(
                'heading' => 'Privacy',
                'blocks'  => array(
                    array( 'privacy_link' => true ),
                ),
            ),

            array(
                'heading' => 'Changes to these terms',
                'blocks'  => array(
                    array( 'p' => 'We may revise these terms at any time. The revision date at the top of the page shows when they were last changed. Continuing to use the site after a change means you accept the revised terms.' ),
                ),
            ),

            array(
                'heading' => 'Governing law',
                'blocks'  => array(
                    array( 'p' => 'These terms are governed by the laws of the Northwest Territories and the federal laws of Canada applicable there. You agree to the non-exclusive jurisdiction of the courts of the Northwest Territories in respect of any dispute arising out of your use of this site.' ),
                ),
            ),

            array(
                'heading' => 'How to reach us',
                'blocks'  => array(
                    array( 'p' => 'Questions about these terms may be sent to our registered office:' ),
                    array( 'address' => true ),
                ),
            ),
        ),
    );
}
