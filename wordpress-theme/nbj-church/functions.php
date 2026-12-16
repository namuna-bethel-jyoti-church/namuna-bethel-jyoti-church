<?php
if (!defined('ABSPATH')) { exit; }
function nbj_church_setup() {
    load_theme_textdomain('nbj-church', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array('height'=>160,'width'=>160,'flex-height'=>true,'flex-width'=>true));
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
    register_nav_menus(array('primary'=>__('Primary Menu','nbj-church')));
}
add_action('after_setup_theme','nbj_church_setup');
function nbj_church_assets() {
    wp_enqueue_style('nbj-church-style', get_stylesheet_uri(), array(), '1.0.0');
    wp_enqueue_script('nbj-church-menu', get_template_directory_uri().'/assets/menu.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts','nbj_church_assets');
