<?php
defined( 'ABSPATH' ) || exit;

// Both donation forms start with the same presets. Each tab saves its own values.
$inline = ( require __DIR__ . '/donation.fields.php' )['fields'];
return [
    'label'  => 'Форма пожертвования',
    'fields' => [
        'title'             => [ 'type' => 'textarea', 'title_accent' => true, 'label' => 'Заголовок формы', 'default' => "Помогать — это\nсоздавать будущее" ],
        'email_label'       => [ 'type' => 'text', 'label' => 'Поле электронной почты', 'default' => 'Email' ],
        'once'              => $inline['once'],
        'monthly'           => $inline['monthly'],
        'start_amount'      => $inline['start_amount'],
        'presets'           => $inline['presets'],
        'other'             => $inline['other'],
        'impact_value'      => [ 'type' => 'text', 'label' => 'Пример годовой помощи', 'default' => '≈ 150 ₽/год' ],
        'impact_text'       => [ 'type' => 'textarea', 'label' => 'Пояснение к примеру', 'default' => "Столько может приносить ваш вклад\nв помощь тем, кто в ней нуждается" ],
        'privacy'           => [ 'type' => 'textarea', 'label' => 'Согласие на обработку данных', 'default' => 'Даю согласие на обработку персональных данных' ],
        'adult'             => [ 'type' => 'text', 'label' => 'Подтверждение возраста', 'default' => 'Подтверждаю, что мне исполнилось 18 лет' ],
        'submit'            => $inline['submit'],
        'payment_note'      => $inline['payment_note'],
        'unavailable'       => [ 'type' => 'text', 'label' => 'Сообщение при недоступной оплате', 'default' => 'Оплата пока недоступна.' ],
        'caption'           => [ 'type' => 'textarea', 'label' => 'Заголовок рядом с формой', 'default' => "Один вклад — помощь\nна долгие годы" ],
        'caption_lines'     => [ 'type' => 'textarea', 'label' => 'Подпись рядом с формой, по строкам', 'default' => "- Вы помогаете сегодня\n- Ваш вклад работает годами" ],
        'background'        => [ 'type' => 'file', 'mime' => 'video', 'label' => 'Фоновое видео для обеих форм', 'default' => 'fos-video.mp4' ],
        'background_poster' => [ 'type' => 'image', 'label' => 'Обложка фонового видео', 'default' => 'src/assets/donate-dialog-pop-up.webp' ],
        'poster'            => [ 'type' => 'image', 'label' => 'Обложка видео о фонде', 'default' => 'src/assets/donate-dialog-frame2136143244.webp' ],
        'video'             => [ 'type' => 'file', 'mime' => 'video', 'label' => 'Видео о фонде', 'default' => 'src/assets/stories-video.mp4' ],
        'video_title'       => [ 'type' => 'text', 'label' => 'Название видео', 'default' => 'Видео о фонде' ],
        'video_error'       => [ 'type' => 'text', 'label' => 'Сообщение при недоступном видео', 'default' => 'Не удалось загрузить видео.' ],
    ],
];
