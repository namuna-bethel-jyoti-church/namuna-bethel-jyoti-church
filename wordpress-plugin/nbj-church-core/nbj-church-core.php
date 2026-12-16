<?php
/**
 * Plugin Name: NBJ Church Core
 * Description: Church song library content type and song metadata for NAMUNA BETHEL JYOTI CHURCH.
 * Version: 1.0.0
 * Author: NAMUNA BETHEL JYOTI CHURCH
 * Text Domain: nbj-church-core
 */
if (!defined('ABSPATH')) { exit; }
function nbj_register_song_content() {
    register_post_type('nbj_song', array(
        'labels'=>array('name'=>__('Church Songs','nbj-church-core'),'singular_name'=>__('Church Song','nbj-church-core'),'add_new_item'=>__('Add Church Song','nbj-church-core'),'edit_item'=>__('Edit Church Song','nbj-church-core')),
        'public'=>true,'show_in_rest'=>true,'has_archive'=>true,'rewrite'=>array('slug'=>'songs'),
        'menu_icon'=>'dashicons-format-audio','supports'=>array('title','editor','excerpt','thumbnail','revisions')
    ));
    register_taxonomy('nbj_song_category','nbj_song',array(
        'labels'=>array('name'=>__('Song Categories','nbj-church-core'),'singular_name'=>__('Song Category','nbj-church-core')),
        'public'=>true,'hierarchical'=>true,'show_in_rest'=>true,'rewrite'=>array('slug'=>'song-category')
    ));
    $terms=array('Praise Songs','Worship Songs','Hymns','Chorus');
    foreach($terms as $term){if(!term_exists($term,'nbj_song_category')){wp_insert_term($term,'nbj_song_category');}}
}
add_action('init','nbj_register_song_content');
function nbj_song_meta_box() {
    add_meta_box('nbj-song-details',__('Song Details','nbj-church-core'),'nbj_song_meta_box_html','nbj_song','side','default');
}
add_action('add_meta_boxes','nbj_song_meta_box');
function nbj_song_meta_box_html($post) {
    wp_nonce_field('nbj_save_song_details','nbj_song_nonce');
    $scale=get_post_meta($post->ID,'_nbj_scale',true);
    $time=get_post_meta($post->ID,'_nbj_time_signature',true);
    echo '<p><label for="nbj_scale">'.esc_html__('Scale / Key','nbj-church-core').'</label><input style="width:100%" id="nbj_scale" name="nbj_scale" value="'.esc_attr($scale).'"></p>';
    echo '<p><label for="nbj_time_signature">'.esc_html__('Time signature / rhythm','nbj-church-core').'</label><input style="width:100%" id="nbj_time_signature" name="nbj_time_signature" value="'.esc_attr($time).'"></p>';
}
function nbj_save_song_details($post_id) {
    if(!isset($_POST['nbj_song_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nbj_song_nonce'])),'nbj_save_song_details')) return;
    if(defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if(!current_user_can('edit_post',$post_id)) return;
    if(isset($_POST['nbj_scale'])) update_post_meta($post_id,'_nbj_scale',sanitize_text_field(wp_unslash($_POST['nbj_scale'])));
    if(isset($_POST['nbj_time_signature'])) update_post_meta($post_id,'_nbj_time_signature',sanitize_text_field(wp_unslash($_POST['nbj_time_signature'])));
}
add_action('save_post_nbj_song','nbj_save_song_details');
