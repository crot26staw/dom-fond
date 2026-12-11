<?php
defined( 'ABSPATH' ) || exit;

return [
    'label'  => 'Пожертвование',
    'fields' => [
        'intro' => [
            'type' => 'textarea', 'title_accent' => true, 'label' => 'Заголовок перед формой',
            'default' => "Чтобы изменить чью-то жизнь,\n не нужно многого. Достаточно\n не пройти мимо",
        ],
        'poster'       => [ 'type' => 'image', 'label' => 'Обложка видео о фонде', 'default' => 'src/assets/donation-video.webp' ],
        'video'        => [ 'type' => 'file', 'label' => 'Видео о фонде', 'default' => 'src/assets/stories-video.mp4' ],
        'video_title'  => [ 'type' => 'text', 'label' => 'Название видео', 'default' => 'Видео о фонде' ],
        'skip_label'   => [ 'type' => 'text', 'label' => 'Кнопка перехода к форме', 'default' => 'Перейти к форме пожертвования' ],
        'background'   => [ 'type' => 'file', 'label' => 'Фоновое видео формы', 'default' => 'fos-video.mp4' ],
        'backdrop'     => [ 'type' => 'image', 'label' => 'Обложка фонового видео', 'default' => 'src/assets/donate-dialog-pop-up.webp' ],
        'eyebrow'      => [ 'type' => 'text', 'label' => 'Надзаголовок формы', 'default' => 'Пожертвовать' ],
        'title'        => [ 'type' => 'textarea', 'title_accent' => true, 'label' => 'Заголовок формы', 'default' => 'Всё добро, которое вы делаете, обязательно к вам вернётся' ],
        'description'  => [
            'type' => 'textarea', 'label' => 'Описание формы',
            'default' => 'Выберите сумму и формат — разово или ежемесячно. Ваш вклад войдёт в эндаумент‑капитал фонда',
        ],
        'once'         => [ 'type' => 'text', 'label' => 'Подпись разового взноса', 'default' => 'Разовое пожертвование' ],
        'monthly'      => [ 'type' => 'text', 'label' => 'Подпись ежемесячного взноса', 'default' => 'Ежемесячная помощь' ],
        'start_amount' => [ 'type' => 'text', 'label' => 'Начальная сумма в рублях', 'default' => '1000' ],
        'presets'      => [
            'type' => 'complex', 'label' => 'Предлагаемые суммы',
            'fields' => [
                'amount' => [ 'type' => 'text', 'label' => 'Сумма в рублях' ],
                'label'  => [ 'type' => 'text', 'label' => 'Подпись кнопки' ],
            ],
            'default' => [
                [ 'amount' => '500', 'label' => '500' ],
                [ 'amount' => '1000', 'label' => '1000' ],
                [ 'amount' => '5000', 'label' => '5 000' ],
                [ 'amount' => '10000', 'label' => '10 000' ],
            ],
        ],
        'other'        => [ 'type' => 'text', 'label' => 'Кнопка ввода своей суммы', 'default' => 'Другое' ],
        'submit'       => [ 'type' => 'text', 'label' => 'Кнопка пожертвования', 'default' => 'Пожертвовать' ],
        'payment_note' => [ 'type' => 'text', 'label' => 'Подпись платёжных систем', 'default' => 'Безопасная оплата' ],
    ],
];
