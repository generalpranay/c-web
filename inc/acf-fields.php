<?php
/**
 * ACF local field groups for the Sahtu Institutional theme.
 *
 * Registered only when ACF is active. Templates read values through
 * sui_get_field() so the theme degrades gracefully without ACF.
 *
 * @package Sahtu_Institutional
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'acf/init', 'sui_register_acf_field_groups' );

function sui_register_acf_field_groups() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }

    /* 1) Home Page Settings — front-page template ------------------------- */
    acf_add_local_field_group( array(
        'key'      => 'group_sui_home',
        'title'    => 'Home Page Settings',
        'fields'   => array(
            array( 'key' => 'f_hero_badge', 'label' => 'Hero Badge Text', 'name' => 'hero_badge_text', 'type' => 'text', 'default_value' => 'Annual Report 2024 Available' ),
            array( 'key' => 'f_hero_title', 'label' => 'Hero Title', 'name' => 'hero_title', 'type' => 'text', 'default_value' => 'Stewards of Our Shared Legacy.' ),
            array( 'key' => 'f_hero_subtext', 'label' => 'Hero Subtext', 'name' => 'hero_subtext', 'type' => 'textarea', 'rows' => 3, 'default_value' => 'A constitutionally mandated body committed to the disciplined stewardship of regional heritage, resources, and prosperity.' ),
            array( 'key' => 'f_hero_image', 'label' => 'Hero Image', 'name' => 'hero_image', 'type' => 'image', 'return_format' => 'array' ),
            array( 'key' => 'f_hero_b1_label', 'label' => 'Button 1 Label', 'name' => 'hero_btn1_label', 'type' => 'text', 'default_value' => 'Partner with Us' ),
            array( 'key' => 'f_hero_b1_link', 'label' => 'Button 1 Link', 'name' => 'hero_btn1_link', 'type' => 'url', 'default_value' => '/contact' ),
            array( 'key' => 'f_hero_b2_label', 'label' => 'Button 2 Label', 'name' => 'hero_btn2_label', 'type' => 'text', 'default_value' => 'Read Annual Report' ),
            array( 'key' => 'f_hero_b2_link', 'label' => 'Button 2 Link', 'name' => 'hero_btn2_link', 'type' => 'url', 'default_value' => '#' ),
            array( 'key' => 'f_bento_community_img', 'label' => 'Community Card Image', 'name' => 'bento_community_image', 'type' => 'image', 'return_format' => 'array' ),
        ),
        'location' => array(
            array( array( 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ) ),
        ),
    ) );

    /* 2) Stats Bar — Options Page ----------------------------------------- */
    $stat_defaults = array(
        array( '40+', 'Years of Heritage', 'Continuous stewardship since incorporation' ),
        array( '$120M', 'Assets Managed', 'Diversified across real estate & resources' ),
        array( '5', 'Districts Served', 'Comprehensive regional representation' ),
        array( '100%', 'Compliance', 'Flawless regulatory reporting record' ),
    );
    $stat_fields = array();
    foreach ( $stat_defaults as $i => $d ) {
        $n = $i + 1;
        $stat_fields[] = array( 'key' => "f_stat_{$n}_number", 'label' => "Stat {$n} Number", 'name' => "stat_{$n}_number", 'type' => 'text', 'default_value' => $d[0], 'wrapper' => array( 'width' => '33' ) );
        $stat_fields[] = array( 'key' => "f_stat_{$n}_label", 'label' => "Stat {$n} Label", 'name' => "stat_{$n}_label", 'type' => 'text', 'default_value' => $d[1], 'wrapper' => array( 'width' => '33' ) );
        $stat_fields[] = array( 'key' => "f_stat_{$n}_desc", 'label' => "Stat {$n} Description", 'name' => "stat_{$n}_desc", 'type' => 'text', 'default_value' => $d[2], 'wrapper' => array( 'width' => '34' ) );
    }
    acf_add_local_field_group( array(
        'key'      => 'group_sui_stats',
        'title'    => 'Stats Bar',
        'fields'   => $stat_fields,
        'location' => array(
            array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'site-settings' ) ),
        ),
    ) );

    /* 3) About Us Settings — About template ------------------------------- */
    acf_add_local_field_group( array(
        'key'      => 'group_sui_about',
        'title'    => 'About Us Settings',
        'fields'   => array(
            array( 'key' => 'f_about_title', 'label' => 'Hero Title', 'name' => 'about_hero_title', 'type' => 'text', 'default_value' => 'A Legacy of Excellence' ),
            array( 'key' => 'f_about_text', 'label' => 'Hero Text', 'name' => 'about_hero_text', 'type' => 'textarea', 'rows' => 4, 'default_value' => 'Sahtu United Incorporated was founded on the principle that enduring institutions are built through disciplined governance, transparent stewardship, and unwavering commitment to the communities they serve.' ),
            array( 'key' => 'f_about_logo', 'label' => 'Logo Image', 'name' => 'about_logo_image', 'type' => 'image', 'return_format' => 'array' ),
            array( 'key' => 'f_about_mtitle', 'label' => 'Mission Title', 'name' => 'about_mission_title', 'type' => 'text', 'default_value' => 'Our Mission' ),
            array( 'key' => 'f_about_mbody', 'label' => 'Mission Body', 'name' => 'about_mission_body', 'type' => 'textarea', 'rows' => 4, 'default_value' => 'To steward regional assets and heritage with uncompromising integrity, generating sustainable prosperity for present and future generations.' ),
            array( 'key' => 'f_about_vtitle', 'label' => 'Vision Title', 'name' => 'about_vision_title', 'type' => 'text', 'default_value' => 'Our Vision' ),
            array( 'key' => 'f_about_vbody', 'label' => 'Vision Body', 'name' => 'about_vision_body', 'type' => 'textarea', 'rows' => 4, 'default_value' => 'A thriving region where responsible resource development, ecological integrity, and community prosperity reinforce one another in perpetuity.' ),
            array(
                'key' => 'f_core_values', 'label' => 'Core Values', 'name' => 'core_values', 'type' => 'repeater',
                'button_label' => 'Add Value', 'layout' => 'block',
                'sub_fields' => array(
                    array( 'key' => 'f_cv_icon', 'label' => 'Icon SVG', 'name' => 'icon_svg', 'type' => 'textarea', 'rows' => 3 ),
                    array( 'key' => 'f_cv_title', 'label' => 'Title', 'name' => 'title', 'type' => 'text' ),
                    array( 'key' => 'f_cv_body', 'label' => 'Body', 'name' => 'body', 'type' => 'textarea', 'rows' => 3 ),
                    array( 'key' => 'f_cv_chip', 'label' => 'Chip Label', 'name' => 'chip_label', 'type' => 'text' ),
                ),
            ),
            array( 'key' => 'f_hist_title', 'label' => 'Historical Title', 'name' => 'hist_title', 'type' => 'text', 'default_value' => 'Historical Precedent' ),
            array( 'key' => 'f_hist_body', 'label' => 'Historical Body', 'name' => 'hist_body', 'type' => 'wysiwyg' ),
        ),
        'location' => array(
            array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-about.php' ) ),
        ),
    ) );

    /* 4) Team Member Details — sui_team_member ---------------------------- */
    acf_add_local_field_group( array(
        'key'      => 'group_sui_team',
        'title'    => 'Team Member Details',
        'fields'   => array(
            array( 'key' => 'f_tm_photo', 'label' => 'Photo', 'name' => 'photo', 'type' => 'image', 'return_format' => 'array' ),
            array( 'key' => 'f_tm_role', 'label' => 'Role', 'name' => 'role', 'type' => 'text', 'placeholder' => 'Executive Director' ),
            array(
                'key' => 'f_tm_dept', 'label' => 'Department', 'name' => 'department', 'type' => 'select',
                'choices' => array( 'executive' => 'Executive', 'board' => 'Board' ),
                'default_value' => 'executive', 'return_format' => 'value',
            ),
            array(
                'key' => 'f_tm_tags', 'label' => 'Tags', 'name' => 'tags', 'type' => 'repeater',
                'button_label' => 'Add Tag', 'layout' => 'table',
                'sub_fields' => array(
                    array( 'key' => 'f_tm_tag_label', 'label' => 'Tag', 'name' => 'tag_label', 'type' => 'text' ),
                ),
            ),
            array( 'key' => 'f_tm_bio', 'label' => 'Short Bio', 'name' => 'short_bio', 'type' => 'textarea', 'rows' => 4 ),
            array( 'key' => 'f_tm_page', 'label' => 'Full Bio Page', 'name' => 'full_bio_page', 'type' => 'page_link', 'allow_null' => 1 ),
        ),
        'location' => array(
            array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'sui_team_member' ) ),
        ),
    ) );

    /* 5) Newsletter Settings — Options Page ------------------------------- */
    acf_add_local_field_group( array(
        'key'      => 'group_sui_newsletter',
        'title'    => 'Newsletter Settings',
        'fields'   => array(
            array( 'key' => 'f_boardroom_photo', 'label' => 'Boardroom Photo', 'name' => 'boardroom_photo', 'type' => 'image', 'return_format' => 'array' ),
            array( 'key' => 'f_boardroom_quote', 'label' => 'Boardroom Quote', 'name' => 'boardroom_quote', 'type' => 'textarea', 'rows' => 3, 'default_value' => 'Our fiduciary duty is not merely to preserve capital, but to compound the trust placed in us by every community we serve.' ),
            array( 'key' => 'f_boardroom_attr', 'label' => 'Boardroom Attribution', 'name' => 'boardroom_attribution', 'type' => 'text', 'default_value' => 'The Executive Committee' ),
            array( 'key' => 'f_brand_tagline', 'label' => 'Brand Tagline', 'name' => 'brand_tagline', 'type' => 'text', 'default_value' => 'Committed to transparent governance and sustainable enterprise since 1984.' ),
            array(
                'key' => 'f_archived_reports', 'label' => 'Archived Reports', 'name' => 'archived_reports', 'type' => 'repeater',
                'button_label' => 'Add Report', 'layout' => 'table',
                'sub_fields' => array(
                    array( 'key' => 'f_ar_label', 'label' => 'Report Label', 'name' => 'report_label', 'type' => 'text' ),
                    array( 'key' => 'f_ar_file', 'label' => 'Report File', 'name' => 'report_file', 'type' => 'file', 'return_format' => 'url' ),
                ),
            ),
        ),
        'location' => array(
            array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'site-settings' ) ),
        ),
    ) );

    /* 5b) Newsletter Page — Newsletter template --------------------------- */
    acf_add_local_field_group( array(
        'key'      => 'group_sui_newsletter_page',
        'title'    => 'Newsletter Page',
        'fields'   => array(
            array( 'key' => 'f_nl_title', 'label' => 'Page Title', 'name' => 'newsletter_title', 'type' => 'text', 'default_value' => 'The Sahtu Report' ),
            array( 'key' => 'f_nl_subtitle', 'label' => 'Page Subtitle', 'name' => 'newsletter_subtitle', 'type' => 'textarea', 'rows' => 3, 'default_value' => 'News and updates from Sahtu United Incorporated.' ),
        ),
        'location' => array(
            array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-newsletter.php' ) ),
        ),
    ) );

    /* 6) Contact Page Settings — Contact template ------------------------- */
    acf_add_local_field_group( array(
        'key'      => 'group_sui_contact',
        'title'    => 'Contact Page Settings',
        'fields'   => array(
            array( 'key' => 'f_contact_title', 'label' => 'Contact Title', 'name' => 'contact_title', 'type' => 'text', 'default_value' => 'Get in Touch' ),
            array( 'key' => 'f_contact_intro', 'label' => 'Contact Intro', 'name' => 'contact_intro', 'type' => 'textarea', 'rows' => 3, 'default_value' => 'For partnership inquiries, media requests, or general correspondence, our office welcomes your message.' ),
            array(
                'key' => 'f_contact_details', 'label' => 'Contact Details', 'name' => 'contact_details', 'type' => 'repeater',
                'button_label' => 'Add Detail', 'layout' => 'block',
                'sub_fields' => array(
                    array( 'key' => 'f_cd_icon', 'label' => 'Icon Type', 'name' => 'icon_type', 'type' => 'select', 'choices' => array( 'address' => 'Address', 'phone' => 'Phone', 'email' => 'Email' ), 'default_value' => 'address' ),
                    array( 'key' => 'f_cd_label', 'label' => 'Label', 'name' => 'label', 'type' => 'text' ),
                    array( 'key' => 'f_cd_value', 'label' => 'Value', 'name' => 'value', 'type' => 'text' ),
                ),
            ),
            array(
                'key' => 'f_social_links', 'label' => 'Social Links', 'name' => 'social_links', 'type' => 'repeater',
                'button_label' => 'Add Link', 'layout' => 'table',
                'sub_fields' => array(
                    array( 'key' => 'f_sl_label', 'label' => 'Label', 'name' => 'label', 'type' => 'text' ),
                    array( 'key' => 'f_sl_url', 'label' => 'URL', 'name' => 'url', 'type' => 'url' ),
                ),
            ),
        ),
        'location' => array(
            array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-contact.php' ) ),
        ),
    ) );
}
