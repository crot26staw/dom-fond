<?php
defined( 'ABSPATH' ) || exit;

return [
    'label'  => 'Форма обращения',
    'fields' => [
        'title'       => [ 'type' => 'textarea', 'title_accent' => true, 'label' => 'Заголовок формы', 'default' => "Расскажите, чем\nмы можем помочь" ],
        'description' => [
            'type' => 'textarea', 'label' => 'Описание',
            'default' => 'Если вы оказались в трудной жизненной ситуации, расскажите нам о ней. Мы внимательно рассмотрим обращение и сообщим, сможем ли помочь',
        ],
        'name_label'    => [ 'type' => 'text', 'label' => 'Поле имени', 'default' => 'Ваше имя' ],
        'phone_label'   => [ 'type' => 'text', 'label' => 'Поле телефона', 'default' => 'Телефон' ],
        'message_label' => [ 'type' => 'text', 'label' => 'Поле описания ситуации', 'default' => 'Какая помощь вам нужна?' ],
        'privacy'       => [ 'type' => 'textarea', 'label' => 'Согласие на обработку данных', 'default' => 'Даю согласие на обработку персональных данных' ],
        'submit'        => [ 'type' => 'text', 'label' => 'Кнопка отправки', 'default' => 'Отправить обращение' ],
        'unavailable'   => [ 'type' => 'text', 'label' => 'Сообщение при недоступной отправке', 'default' => 'Отправка обращений пока недоступна.' ],
    ],
];
