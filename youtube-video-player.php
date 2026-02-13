<?php
/**
 * Plugin Name: YouTube Video Player
 * Description: A simple YouTube video player for WordPress.
 * Version: 1.0.0
 * Author: xblackdevilx4-prog
 * License: GPL2
 */

// Exit if accessed directly.
if ( !defined( 'ABSPATH' ) ) exit;

function yvp_enqueue_scripts() {
    // Enqueue necessary scripts and styles for the player
    wp_enqueue_script('yvp-script', plugins_url('/js/player.js', __FILE__), array('jquery'), null, true);
    wp_enqueue_style('yvp-style', plugins_url('/css/style.css', __FILE__));
}
add_action( 'wp_enqueue_scripts', 'yvp_enqueue_scripts' );

function yvp_display_video($video_id) {
    // Output the HTML for the video
    return '<div class="youtube-video-player"><iframe src="https://www.youtube.com/embed/' . esc_attr($video_id) . '" frameborder="0" allowfullscreen></iframe></div>';
}
