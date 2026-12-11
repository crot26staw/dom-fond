<?php
defined( 'ABSPATH' ) || exit;

return [
    'label'  => 'Проекты фонда',
    'fields' => [
        'cards' => [
            'type' => 'complex', 'label' => 'Карточки проектов',
            'fields' => [
                'title'       => [ 'type' => 'textarea', 'title_accent' => true, 'label' => 'Заголовок' ],
                'description' => [ 'type' => 'textarea', 'label' => 'Описание' ],
                'note'        => [ 'type' => 'textarea', 'label' => 'Подпись внизу карточки' ],
                'image'       => [ 'type' => 'image', 'label' => 'Фотография проекта' ],
                'video'       => [ 'type' => 'file', 'label' => 'Видео для просмотра' ],
                'video_title' => [ 'type' => 'text', 'label' => 'Название видео' ],
                'button'      => [ 'type' => 'text', 'label' => 'Текст кнопки просмотра', 'default' => 'Смотреть' ],
            ],
            'default' => [
                [
                    'title'       => "Здесь каждый день \nможно получить хлеб \nбесплатно",
                    'description' => "Каждый человек может получить \nсвежий хлеб и выпечку",
                    'note'        => "Без справок.\nБез анкет.\nБез объяснений.",
                    'image'       => 'src/assets/bread-frame2136143166.webp',
                    'video'       => 'src/assets/stories-video.mp4',
                    'video_title' => 'Видео о бесплатном хлебе',
                    'button'      => 'Смотреть',
                ],
                [
                    'title'       => "Здесь можно найти \nне только помощь, \nно и поддержку",
                    'description' => 'Мы помогаем людям обрести духовную опору, найти смысл и почувствовать, что они не одни.',
                    'note'        => "Для тех, кто ищет опору.\nСмысл и путь к Богу",
                    'image'       => 'src/assets/bread-img1.webp',
                    'video'       => 'src/assets/stories-video.mp4',
                    'video_title' => 'Видео о духовной поддержке',
                    'button'      => 'Смотреть',
                ],
            ],
        ],
    ],
];
