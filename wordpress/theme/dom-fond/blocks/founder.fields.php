<?php
return array(
    'label'  => 'Основатель',
    'fields' => array(
        'eyebrow' => array( 'type' => 'text', 'label' => 'Надзаголовок', 'default' => 'Основатель фонда «ДОМ»' ),
        'title' => array( 'type' => 'text', 'title_accent' => true, 'label' => 'Имя основателя', 'default' => 'Илья Марков' ),
        'intro' => array( 'type' => 'textarea', 'label' => 'Биография', 'default' => 'Более 15 лет работает в бизнесе и инвестициях. Идею фонда построил вокруг принципа: помощь должна быть не разовой, а системной и долгосрочной.' ),
        'detail' => array( 'type' => 'textarea', 'label' => 'Продолжение биографии для больших экранов', 'default' => 'Так появилась идея фонда «Дом» — системы помощи, рассчитанной на долгие годы' ),
        'quote' => array( 'type' => 'textarea', 'label' => 'Цитата', 'default' => '«Мы создали систему, в которой добро не заканчивается после одного пожертвования. Нам важно, чтобы помощь продолжалась — сегодня, завтра и через много лет»' ),
        'portrait' => array( 'type' => 'image', 'label' => 'Портрет', 'default' => 'src/assets/founder-img-man.webp' ),
        'background' => array( 'type' => 'image', 'label' => 'Фон раздела', 'default' => 'src/assets/founder-founder.webp' ),
    ),
);
