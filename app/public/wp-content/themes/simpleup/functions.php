<?php

function simpleup_scripts() {
  
    wp_enqueue_style('simpleup-style', get_stylesheet_uri());
    

    wp_enqueue_style('simpleup-main', get_template_directory_uri() . '/assets/css/main.css');
    

    wp_enqueue_script('simpleup-main-js', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0', true);
}
add_action('wp_enqueue_scripts', 'simpleup_scripts');


function simpleup_setup() {

    load_theme_textdomain('simpleup', get_template_directory() . '/languages');
    

    add_theme_support('title-tag');
    

    add_theme_support('post-thumbnails');
    

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'simpleup'),
        'footer' => __('Footer Menu', 'simpleup')
    ));
    

    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
}
add_action('after_setup_theme', 'simpleup_setup');

function simpleup_add_google_fonts() {
    wp_enqueue_style('simpleup-google-fonts', 'https://fonts.googleapis.com/css2?family=Unbounded:wght@300;400;500;600;700&family=Nunito+Sans:ital,opsz,wght@0,6..12,300;0,6..12,400;0,6..12,500;0,6..12,600;0,6..12,700;1,6..12,300;1,6..12,400&family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600&display=swap', array(), null);
}
add_action('wp_enqueue_scripts', 'simpleup_add_google_fonts');


function simpleup_register_menus() {
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'simpleup'),
    ));
}
add_action('after_setup_theme', 'simpleup_register_menus');


function simpleup_header_scripts() {
    wp_enqueue_script(
        'simpleup-header',
        get_template_directory_uri() . '/assets/js/header.js',
        array(),
        '1.0.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'simpleup_header_scripts');


function simpleup_customize_register($wp_customize) {

    $wp_customize->add_section('hero_section', array(
        'title' => __('Hero Section', 'simpleup'),
        'priority' => 30,
    ));
    

    $wp_customize->add_setting('hero_title');
    $wp_customize->add_control('hero_title_control', array(
        'label' => __('Hero Title', 'simpleup'),
        'section' => 'hero_section',
        'settings' => 'hero_title',
        'type' => 'textarea'
    ));
    

}
add_action('customize_register', 'simpleup_customize_register');

function simpleup_prepare_stat_value($mod_key, $default) {
    $text = get_theme_mod($mod_key, $default);
    $number = 0;
    $suffix = '';

    if (preg_match('/([\d.,]+)/', $text, $matches)) {
        $number = str_replace(',', '', $matches[1]);
        $suffix = trim(str_replace($matches[1], '', $text));
    }

    return array(
        'text' => $text,
        'number' => $number,
        'suffix' => $suffix,
    );
}

function simpleup_get_industry_items() {
    $items = array(
        array('title' => 'Медицина', 'text' => 'Услуги, которые были использованы'),
        array('title' => 'Недвижимость', 'text' => 'Услуги, которые были использованы'),
        array('title' => 'Доставка', 'text' => 'Услуги, которые были использованы'),
        array('title' => 'Медицина', 'text' => 'Услуги, которые были использованы'),
        array('title' => 'Доставка', 'text' => 'Услуги, которые были использованы'),
        array('title' => 'Финансы', 'text' => 'Услуги, которые были использованы'),
    );

    return apply_filters('simpleup_industry_items', $items);
}

function simpleup_shortcode_hero() {
    $stat1 = simpleup_prepare_stat_value('stat_1_number', '95%');
    $stat2 = simpleup_prepare_stat_value('stat_2_number', '95%');
    $stat3 = simpleup_prepare_stat_value('stat_3_number', '95%');
    $stat_defaults = array(
        'клиентов остаются с нами надолго (отток <5% в год)',
        'средний рост трафика за 3-4 месяца - +%',
        'рост лидов / конверсий - +%',
    );

    ob_start();
    ?>
    <section class="hero">
        <div class="container">
            <div class="hero__grid">
                <div class="hero__content">
                    <div class="hero__tag">SEO КЕЙСЫ ++</div>
                    <h1 class="hero__title">
                        <?php echo get_theme_mod('hero_title', 'УВЕЛИЧИВАЕМ ПРОДАЖИ И ПОМОГАЕМ БРЕНДАМ ПОЛНОСТЬЮ РЕАЛИЗОВАТЬ ПОТЕНЦИАЛ DIGITAL-KOMMYНИКАЦИИ'); ?>
                    </h1>
                    <p class="hero__description">
                        <?php echo get_theme_mod('hero_description', 'Смотрите самые актуальные кейсы по продвижению от нашей digital-компании'); ?>
                    </p>
                    <a href="<?php echo get_theme_mod('hero_button_link', '#'); ?>" class="button button--primary">
                        <?php echo get_theme_mod('hero_button_text', 'СМОТРЕТЬ КЕЙСЫ'); ?>
                    </a>
                </div>
            </div>
        </div>
        <div class="hero__stats">
            <div class="hero__stats-inner">
                <div class="stats-grid">
                    <?php foreach (array($stat1, $stat2, $stat3) as $index => $stat): ?>
                        <div class="stat-item">
                            <div class="stat-number"
                                 data-target="<?php echo esc_attr($stat['number']); ?>"
                                 data-suffix="<?php echo esc_attr($stat['suffix']); ?>"
                                 data-original="<?php echo esc_attr($stat['text']); ?>">
                                <?php echo esc_html($stat['text']); ?>
                            </div>
                            <div class="stat-label">
                                <?php
                                $default_label = isset($stat_defaults[$index]) ? $stat_defaults[$index] : '';
                                echo esc_html(get_theme_mod('stat_' . ($index + 1) . '_text', $default_label));
                                ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}

function simpleup_shortcode_pain() {
    ob_start();
    ?>
    <section class="pain-section">
        <div class="container">
            <div class="pain-section__content">
                <h2 class="pain-section__title">
                    Почему Ваш бизнес теряет новых клиентов и бюджет?
                </h2>
                <div class="pain-grid">
                    <div class="pain-card pain-card--with-image">
                        <div>
                            <h3>Сайт не приносит клиентов</h3>
                            <p>Он есть, но заявок нет</p>
                        </div>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/question_mark.png" alt="Вопросы" />
                    </div>
                    <div class="pain-card">
                        <h3>Реклама сливает бюджет</h3>
                        <p>Траты есть, продаж почти нет</p>
                    </div>
                    <div class="pain-card pain-card--with-image">
                        <div>
                            <h3>SEO без результатов</h3>
                            <p>Подрядчики обещали рост, но трафика нет</p>
                        </div>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sleepy.png" alt="Нет результата" />
                    </div>
                    <div class="pain-card">
                        <h3>Хаос в бизнес-процессах</h3>
                        <p>CRM, сайт и реклама не связаны</p>
                    </div>
                    <div class="pain-card pain-card--with-image">
                        <div>
                            <h3>Сомнения и недоверие</h3>
                            <p>А вдруг снова не получится?</p>
                        </div>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/pointing.png" alt="Сомнения" />
                    </div>
                    <div class="pain-card">
                        <h3>Нет стратегии</h3>
                        <p>Все делается кусками, без общей цели</p>
                    </div>
                </div>
                <div class="pain-cta">
                    <img class="pain-cta__bg" src="<?php echo get_template_directory_uri(); ?>/assets/images/fortext.svg" alt="Фон текста" />
                    <div class="pain-cta__text">
                        Мы понимаем эти боли и каждый день решаем их для бизнеса наших клиентов
                    </div>
                    <div class="pain-cta__icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/pointer.svg" alt="Указатель" />
                    </div>
                    <div class="pain-cta__question">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/question_mark.png" alt="?" />
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}

function simpleup_shortcode_industry() {
    $items = simpleup_get_industry_items();
    ob_start();
    ?>
    <section class="industry-section">
        <div class="container">
            <div class="industry-section__header">
                <h2 class="industry-section__title">Отраслевая экспертиза</h2>
            </div>
            <div class="industry-slider" data-visible="3">
                <div class="industry-slider__viewport">
                    <div class="industry-slider__track">
                        <?php foreach ($items as $item): ?>
                            <div class="industry-card">
                                <div class="industry-card__top">
                                    <div class="industry-card__title"><?php echo esc_html($item['title']); ?></div>
                                    <div class="industry-card__icon">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/pointer.svg" alt="Подробнее">
                                    </div>
                                </div>
                                <div class="industry-card__body">
                                    <?php echo esc_html($item['text']); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}

function simpleup_shortcode_cost_form() {
    ob_start();
    ?>
    <section class="cost-section">
        <div class="container">
            <div class="cost-card">
                <div class="cost-card__text">
                    <h2>Хотите узнать, сколько будет стоить продвижение вашего сайта?</h2>
                    <p>Обратитесь к нам за индивидуальным расчетом.</p>
                </div>
                <form class="cost-card__form">
                    <div class="cost-card__fields">
                        <input type="text" name="cost-name" placeholder="Имя" required>
                        <input type="tel" name="cost-phone" placeholder="+7 (999) 999-99-99" required>
                        <input type="url" name="cost-site" placeholder="Ссылка на ваш сайт">
                        <select name="cost-contact">
                            <option value="">Как с вами связаться</option>
                            <option value="telegram">Telegram</option>
                            <option value="whatsapp">WhatsApp</option>
                            <option value="phone">Позвонить</option>
                        </select>
                    </div>
                    <label class="cost-card__policy">
                        <input type="checkbox" required checked>
                        <span>Нажимая на кнопку вы соглашаетесь с политикой конфиденциальности</span>
                    </label>
                    <button type="submit" class="cost-card__submit">Узнать стоимость продвижения</button>
                </form>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}

function simpleup_register_shortcodes() {
    add_shortcode('simpleup_hero', 'simpleup_shortcode_hero');
    add_shortcode('simpleup_pain', 'simpleup_shortcode_pain');
    add_shortcode('simpleup_industry', 'simpleup_shortcode_industry');
    add_shortcode('simpleup_cost', 'simpleup_shortcode_cost_form');
}
add_action('init', 'simpleup_register_shortcodes');
?>