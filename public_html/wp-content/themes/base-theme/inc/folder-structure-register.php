<?php

function load_organized_page_templates($template)
{
    if (is_page()) {
        $page_template = get_page_template_slug();

        if (!empty($page_template)) {
            $template_name = str_replace('.php', '', $page_template);

            if (strpos($template_name, 'page-') === 0) {
                $page_folder = str_replace('page-', '', $template_name);
                $organized_template = get_template_directory() . '/pages/' . $page_folder . '/' . $template_name . '.php';

                if (file_exists($organized_template)) {
                    return $organized_template;
                }
            }
        }
    }
    return $template;
}
add_filter('template_include', 'load_organized_page_templates');

function register_organized_page_templates($templates)
{
    $pages_dir = get_template_directory() . '/pages/';

    if (is_dir($pages_dir)) {
        $page_folders = array_filter(glob($pages_dir . '*'), 'is_dir');

        foreach ($page_folders as $folder) {
            $folder_name = basename($folder);
            $template_file = $folder . '/page-' . $folder_name . '.php';

            if (file_exists($template_file)) {
                $template_content = file_get_contents($template_file);
                if (preg_match('/Template Name:\s*(.+)/', $template_content, $matches)) {
                    $template_display_name = trim($matches[1]);
                    $templates['page-' . $folder_name . '.php'] = $template_display_name;
                }
            }
        }
    }

    return $templates;
}
add_filter('theme_page_templates', 'register_organized_page_templates');

function get_page_template_part($slug, $name = null)
{
    if (is_page()) {
        $page_template = get_page_template_slug();
        if (!empty($page_template)) {
            $page_folder = str_replace(['page-', '.php'], '', $page_template);

            $template_name = $slug;
            if ($name) {
                $template_name .= '-' . $name;
            }

            $template_path = get_template_directory() . '/pages/' . $page_folder . '/template-parts/' . $template_name . '.php';

            if (file_exists($template_path)) {
                include $template_path;
                return true;
            }
        }
    }

    get_template_part($slug, $name);
    return false;
}

function get_global_template_part($slug, $name = null)
{
    $template_name = $slug;
    if ($name) {
        $template_name .= '-' . $name;
    }

    $template_path = get_template_directory() . '/template-parts/' . $template_name . '.php';

    if (file_exists($template_path)) {
        include $template_path;
        return true;
    }

    return false;
}

function extend_template_part_locations($templates, $slug, $name)
{
    if (is_page()) {
        $page_template = get_page_template_slug();
        if (!empty($page_template)) {
            $page_folder = str_replace(['page-', '.php'], '', $page_template);

            $template_name = $slug;
            if ($name) {
                $template_name .= '-' . $name;
            }
            $template_name .= '.php';

            $custom_template = 'pages/' . $page_folder . '/template-parts/' . $template_name;
            array_unshift($templates, $custom_template);
        }
    }

    return $templates;
}
add_filter('get_template_part_templates', 'extend_template_part_locations', 10, 3);
