<?php
return array(
    'label'  => 'Первый экран',
    'fields' => array(
        'title' => array( 'type' => 'textarea', 'title_accent' => true, 'label' => 'Заголовок', 'default' => '*Дом*, который оберегает каждого' ),
        'subtitle' => array( 'type' => 'text', 'label' => 'Подзаголовок', 'default' => 'Благотворительный фонд «ДОМ»' ),
        'donate_button' => array( 'type' => 'text', 'label' => 'Кнопка пожертвования', 'default' => 'Помочь' ),
        'help_button' => array( 'type' => 'text', 'label' => 'Кнопка обращения', 'default' => 'Нужна помощь' ),
        'sound_hint' => array( 'type' => 'textarea', 'label' => 'Подсказка про звук на заставке', 'default' => "Включите звук для наилучшего\nпогружения" ),
    ),
);
