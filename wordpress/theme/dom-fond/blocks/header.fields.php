<?php
defined( 'ABSPATH' ) || exit;

return array(
    'label'  => 'Шапка и меню',
    'fields' => array(
        'navigation' => array(
            'type' => 'complex', 'label' => 'Пункты меню',
            'help' => 'Порядок ссылок общий для шапки, мобильного меню и подвала.',
            'fields' => array(
                'label' => array( 'type' => 'text', 'label' => 'Название' ),
                'target' => array( 'type' => 'url', 'label' => 'Ссылка или якорь на главной', 'help' => 'Например, #programs или полный адрес страницы.' ),
            ),
            'default' => array(
                array( 'label' => 'Программы', 'target' => '#programs' ),
                array( 'label' => 'О фонде', 'target' => '#foundation' ),
                array( 'label' => 'Отчетность', 'target' => '#transparency' ),
                array( 'label' => 'Вопросы', 'target' => '#faq' ),
            ),
        ),
        'donate_button' => array( 'type' => 'text', 'label' => 'Кнопка пожертвования в шапке и подвале', 'default' => 'Помочь' ),
        'help_button' => array( 'type' => 'text', 'label' => 'Кнопка обращения за помощью', 'default' => 'Нужна помощь' ),
        'logo' => array( 'type' => 'image', 'label' => 'Логотип для компьютера', 'default' => 'src/assets/header-logo.svg' ),
        'logo_compact' => array( 'type' => 'image', 'label' => 'Логотип для планшета и телефона', 'default' => 'src/assets/header-logo-compact.svg' ),
        'music' => array( 'type' => 'file', 'label' => 'Фоновая музыка', 'mime' => 'audio', 'default' => '60655cdca47ed56e7802f58.mp3' ),
    ),
);
