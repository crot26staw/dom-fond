<?php
defined( 'ABSPATH' ) || exit;

return array(
    'label'  => 'Подвал и контакты',
    'fields' => array(
        'organization' => array( 'type' => 'textarea', 'label' => 'Название организации под логотипом', 'default' => 'Общественно полезный Благотвориетльгный фонд "Добровольно общество меценатов"' ),
        'email' => array( 'type' => 'email', 'label' => 'Email в подвале и мобильном меню', 'default' => 'info@dom-fund.ru' ),
        'address' => array( 'type' => 'textarea', 'label' => 'Адрес фонда', 'default' => '344064, Ростовская область, г. Ростов-на-Дону, ул. Немировича-Данченко, д. 76/1 кв.9' ),
        'telegram_label' => array( 'type' => 'text', 'label' => 'Подпись ссылки на Telegram', 'default' => 'Telegram @dom_fund' ),
        'telegram_url' => array( 'type' => 'url', 'label' => 'Ссылка на Telegram в контактах и меню', 'default' => 'https://t.me/dom_fund' ),
        'vk_url' => array( 'type' => 'url', 'label' => 'Ссылка на ВКонтакте в контактах и меню', 'default' => '' ),
        'instagram_url' => array( 'type' => 'url', 'label' => 'Ссылка на Instagram в контактах и меню', 'default' => '' ),
        'instagram_note' => array( 'type' => 'textarea', 'label' => 'Пометка об Instagram под иконками', 'default' => "*Instagram принадлежит компании Meta, признанной экстремистской\nорганизацией и запрещенной в РФ" ),
        'bank' => array( 'type' => 'textarea', 'label' => 'Банк и расчётный счёт', 'default' => "Банк ВТБ (ПАО)\nРасчетный счет 40701810500810018543" ),
        'correspondent' => array( 'type' => 'textarea', 'label' => 'БИК и корреспондентский счёт', 'default' => "БИК 044525411\nКорреспондентский счет 30101810145250000411" ),
        'registration' => array( 'type' => 'textarea', 'label' => 'ИНН, КПП и ОГРН', 'default' => "ИНН/КПП 6165245807/616501001\nОГРН 1266100012463" ),
        'nav_title' => array( 'type' => 'text', 'label' => 'Заголовок колонки меню', 'default' => 'Фонд' ),
        'support_title' => array( 'type' => 'text', 'label' => 'Заголовок колонки помощи', 'default' => 'Помочь' ),
        'contacts_title' => array( 'type' => 'text', 'label' => 'Заголовок колонки контактов', 'default' => 'Связь' ),
        'donate_link' => array( 'type' => 'text', 'label' => 'Первая ссылка на форму пожертвования', 'default' => 'Пожертвовать' ),
        'support_link' => array( 'type' => 'text', 'label' => 'Вторая ссылка на форму пожертвования', 'default' => 'Хочу помочь' ),
        'background' => array( 'type' => 'image', 'label' => 'Фон подвала', 'default' => 'src/assets/footer-component1.webp' ),
    ),
);
