<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
    <!-- <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;400;600;700&display=swap" rel="stylesheet"> -->
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header class="header">
        <img src="<?php echo get_stylesheet_directory_uri() . '/assets/images/penske-logo.png'; ?>">
        <div class="header-nav">
            Benefits Summary &nbsp; | &nbsp; Medical and Dental Plan Charts &nbsp; | &nbsp; PTO Details
        </div>
    </header>

    <!-- BANNER -->
    <div class="container">
        <section class="benefits-banner">
            <!-- <div class="banner-left">
                <h1>BENEFITS<br>SUMMARY</h1>
                <p>Please take a moment to review your personal benefits summary. Penske offers some great benefits and we want to highlight a few of them so you can make a well-informed decision.</p>
            </div> -->
            <div class="banner-right">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/banner-img-1.png" alt="Benefits Summary" class="banner-img">
            </div>
        </section>
    </div>