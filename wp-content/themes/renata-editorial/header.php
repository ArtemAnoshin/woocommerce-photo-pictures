<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

	<?php wp_body_open(); ?>

	<header class="site-header">
		<?php /* Логотип */ ?>
		<?php echo get_template_part('template-parts/common/header/logo'); ?>

		<?php /* Основное меню */ ?>
		<?php echo get_template_part('template-parts/common/header/menu'); ?>

		<?php /* Ссылка на статью */ ?>
		<?php echo get_template_part('template-parts/common/header/about-link'); ?>
		
		<button 
			class="menu-toggle" 
			type="button"
		>
			<span></span><span></span><span></span>
		</button>
	</header>
	
	<main id="primary" class="site-main">
