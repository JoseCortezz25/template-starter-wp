<?php 

/*================== Support de thumbnails =========================*/
add_theme_support('post-thumbnails');

/*================== Disable WordPress admin bar =========================*/
show_admin_bar(false);

// Agregar una columna personalizada al listado de News
add_filter('manage_news_posts_columns', function ($columns) {
    // Reorganiza las columnas, añadiendo "Is Alert?" antes de la fecha
    $new_columns = [];
    foreach ($columns as $key => $value) {
        if ($key === 'title') {
            $new_columns[$key] = $value;
            $new_columns['is_alert'] = __('Alert', 'textdomain'); // Agregar columna "Is Alert?"
        } elseif ($key === 'date') {
            continue; // Saltar la fecha para añadirla al final
        } else {
            $new_columns[$key] = $value;
        }
    }
    $new_columns['date'] = $columns['date']; // Añadir la fecha al final
    return $new_columns;
});

// Mostrar el contenido de la columna personalizada
add_action('manage_news_posts_custom_column', function ($column, $post_id) {
    if ($column === 'is_alert') {
        $type_news = get_field('news_type', $post_id); 

        echo $type_news['is_alert_news'] ? __('Yes', 'textdomain') : __('No', 'textdomain');
    }
}, 10, 2);


?>