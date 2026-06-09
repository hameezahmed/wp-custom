<?php

/* enqueue scripts and style from parent theme */
   
function dc_styles() {
  wp_enqueue_style( 'designocracy-parent-style', get_stylesheet_directory_uri(). '/style.css', array(), rand(111,9999), 'all' );
  //wp_enqueue_script( 'designocracy-child-js', get_stylesheet_directory_uri(). '/custom.js', array(), rand(111,9999), true );
}
add_action( 'wp_enqueue_scripts', 'dc_styles');
