<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="header">
    <div class="container">
        <div class="header__content">

            <div class="header__logo">
                <?php if (has_custom_logo()): ?>
                    <?php the_custom_logo(); ?>
                <?php else: ?>
                    <a href="<?php echo home_url('/'); ?>" class="logo__text">
                        SimpleUp
                    </a>
                <?php endif; ?>
            </div>


            <nav class="header__nav">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_class' => 'nav-menu',
                    'container' => false,
                    'fallback_cb' => false
                ));
                ?>
            </nav>


            <div class="header__contacts">
                <a href="tel:+79508531784" class="header__phone">
                    +7 950 853 17 84
                </a>
                <div class="header__social">
                    <a href="https://t.me/your_telegram" target="_blank" rel="noopener noreferrer" class="social-icon social-icon--telegram" aria-label="Telegram">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/telegram.svg" alt="Telegram" />
                    </a>
                    <a href="https://wa.me/79508531784" target="_blank" rel="noopener noreferrer" class="social-icon social-icon--whatsapp" aria-label="WhatsApp">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/wazzup.svg" alt="WhatsApp" />
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

