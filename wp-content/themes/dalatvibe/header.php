<!DOCTYPE html>
<html <?php language_attributes(); ?> data-scroll-behavior="smooth">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="DalatVibe - Weather-aware travel recommendations, local insights, and community reviews for Dalat.">
	<meta property="og:title" content="DalatVibe - Discover Dalat Smarter">
	<meta property="og:description" content="Plan your Dalat journey with weather-aware suggestions, local eats, community reviews.">
	<meta property="og:image" content="https://antimatter.vn/wp-content/uploads/2022/06/hinh-anh-da-lat.jpg">
	<meta property="og:locale" content="vi_VN">
	<link rel="icon" href="<?php echo esc_url( DALATVIBE_URI . '/assets/images/logo.svg' ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'dv-body' ); ?>>
<?php wp_body_open(); ?>

<div class="dv-site-wrapper">
	<?php get_template_part( 'template-parts/navbar' ); ?>
