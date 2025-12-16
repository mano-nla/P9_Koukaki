<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Fleurs_d\'oranger_&_Chats_errants
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'foce' ); ?></a>

    <header id="masthead" class="site-header">
        <div id="topnav" class="topnav">
            <a id="home_link" class="topnav_link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>

            <a id="topnav_hamburger_icon" href="javascript:void(0);" onclick="showResponsiveMenu()">
                <span></span>
                <span></span>
                <span></span>
            </a>

            <nav role="navigation" id="topnav_responsive_menu">
                <img class="decorative-element element1 menu_element--float" src="<?php echo get_stylesheet_directory_uri() . '/assets/cat_black.png'; ?> " alt="tête de chat noir">
                <img class="decorative-element element2 menu_element--float" src="<?php echo get_stylesheet_directory_uri() . '/assets/cat_orange.png'; ?> " alt="tête de chat orange">
                <img class="decorative-element element3 menu_element--float" src="<?php echo get_stylesheet_directory_uri() . '/assets/cat_purple.png'; ?> " alt="tête de chat violet">
                <img class="decorative-element element4 menu_flower--rotate" src="<?php echo get_stylesheet_directory_uri() . '/assets/flower_1.png'; ?> " alt="dessin d'une fleur orange">
                <img class="decorative-element element5 menu_flower--rotate" src="<?php echo get_stylesheet_directory_uri() . '/assets/flower_2.png'; ?> " alt="dessin d'une fleur violette">
                <img class="decorative-element element6 menu_flower--rotate" src="<?php echo get_stylesheet_directory_uri() . '/assets/flower_hibiscus.png'; ?> " alt="dessin d'une fleur d'hibiscus">
                <img class="decorative-element element7 menu_flower--rotate" src="<?php echo get_stylesheet_directory_uri() . '/assets/orchid.png'; ?> " alt="dessin d'une orchidée">
                <img class="decorative-element element8 menu_flower--rotate" src="<?php echo get_stylesheet_directory_uri() . '/assets/Sunflower.png'; ?> " alt="dessin d'une fleur de tournesol">
                <img src="<?php echo get_stylesheet_directory_uri() . '/assets/logo_small.png'; ?> " alt="petit logo Fleurs d'oranger & chats errants">
                <ul>
                    <li><a href="#story">Histoire</a></li>
                    <li><a href="#characters">Personnages</a></li>
                    <li><a href="#place">Lieu</a></li>
                    <li><a href="#studio">Studio Koukaki</a></li>
                </ul>
                <p>STUDIO KOUKAKI</p>
            </nav>
        </div>
    </header>