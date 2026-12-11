<?php
defined( 'ABSPATH' ) || exit;

return array(
    'label'  => 'Как это работает',
    'fields' => array(
        'eyebrow' => array( 'type' => 'text', 'label' => 'Надпись над заголовком', 'default' => 'Как это работает' ),
        'title'   => array( 'type' => 'textarea', 'title_accent' => true, 'label' => 'Заголовок', 'default' => "Помощь, которая\nне заканчивается" ),
        'steps'   => array(
            'type'    => 'complex',
            'label'   => 'Шаги',
            'fields'  => array(
                'title' => array( 'type' => 'text', 'label' => 'Название шага' ),
                'copy'  => array( 'type' => 'textarea', 'label' => 'Описание' ),
                'image' => array( 'type' => 'image', 'label' => 'Иллюстрация' ),
            ),
            'default' => array(
                array(
                    'title' => 'Вы делаете вклад',
                    'copy'  => 'Любая сумма пополняет целевой капитал фонда, который строго контролируется и защищён законом (№ 275-ФЗ).',
                    'image' => 'src/assets/about-image1271224811.webp',
                ),
                array(
                    'title' => 'Капитал работает',
                    'copy'  => 'Средства передаются управляющей компании с лицензией ЦБ РФ и инвестируются в консервативные надёжные инструменты.',
                    'image' => 'src/assets/about-sprout.webp',
                ),
                array(
                    'title' => 'Доход идёт на помощь',
                    'copy'  => 'Вся прибыль от инвестиций регулярно превращается в реальную помощь. Ваш вклад становится вечным двигателем добра.',
                    'image' => 'src/assets/about-support.webp',
                ),
            ),
        ),
    ),
);
