<?php
defined( 'ABSPATH' ) || exit;

return array(
    'label'  => 'Дом сегодня',
    'fields' => array(
        'eyebrow' => array( 'type' => 'text', 'label' => 'Надпись над заголовком', 'default' => 'Что мы уже сделали' ),
        'title'   => array( 'type' => 'textarea', 'title_accent' => true, 'label' => 'Заголовок', 'default' => 'Дом сегодня' ),
        'image'   => array( 'type' => 'image', 'label' => 'Изображение дома', 'default' => 'src/assets/numbers-img-house.webp' ),
        'cards'   => array(
            'type'    => 'complex',
            'label'   => 'Показатели',
            'fields'  => array(
                'prefix' => array( 'type' => 'text', 'label' => 'Текст перед значением, например «Более»' ),
                'amount' => array( 'type' => 'text', 'label' => 'Значение' ),
                'copy'   => array( 'type' => 'textarea', 'label' => 'Подпись' ),
            ),
            'default' => array(
                array( 'prefix' => 'Более', 'amount' => '40 000 000 ₽', 'copy' => 'в эндаумент-капитале фонда' ),
                array( 'prefix' => '', 'amount' => '3 500+', 'copy' => 'обращений обработано' ),
                array( 'prefix' => '', 'amount' => '1200+', 'copy' => 'людей получили помощь' ),
                array( 'prefix' => '', 'amount' => '240+', 'copy' => 'юридических вопросов решено' ),
            ),
        ),
    ),
);
