<?php
/*:::::::::::::Theme CSS and JS:::::::::::::::::*/
function mainlinks()
{
	// Register styles:
	wp_register_style('main_style', get_template_directory_uri() . '/assets/css/styles.css');

	// Register Scripts:
	// wp_register_script('ajax-documents', get_template_directory_uri() . '/assets/js/ajax-documents.js', ['jquery'], null, true);
	wp_register_script('mainscript', get_template_directory_uri() . '/assets/js/main.js');


	// Locate the ajaxurl variable for scripts ↓↓
	// wp_localize_script('ajax-documents', 'ajax_object', [
	// 	'ajax_url' => admin_url('admin-ajax.php'),
	// 	'nonce'    => wp_create_nonce('search_documents_nonce'),
	// ]);


	// Add Styles ↓↓:
	wp_enqueue_style('main_style');

	// Add Scripts ↓↓:
	wp_enqueue_script('mainscript');

	// Loading scripts on specific page ↓↓
	// if (is_post_type_archive('documents') || is_singular('documents') || is_page('home')) {
	// 	wp_enqueue_script('ajax-documents');
	// }

}
add_action('wp_enqueue_scripts', 'mainlinks', 10); //el 5 es la prioridad para no tener conflictos con js genericos de wordpress

/*==========================================================================*/
