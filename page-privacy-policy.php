<?php
/**
 * Template Name: Privacy Policy
 *
 * Content lives in inc/legal-content.php; rendering in inc/legal-template.php.
 *
 * @package Sahtu_Institutional
 */

get_header();

sui_render_legal_document( sui_privacy_policy_content() );

get_footer();
