<?php
return array(
    'label'  => 'Истории',
    'fields' => array(
        'eyebrow' => array( 'type' => 'text', 'label' => 'Надзаголовок', 'default' => 'Направления нашей деятельности' ),
        'eyebrow_mobile' => array( 'type' => 'text', 'label' => 'Надзаголовок для телефона', 'default' => 'Кому мы помогаем' ),
        'title' => array( 'type' => 'textarea', 'title_accent' => true, 'label' => 'Заголовок (переносы для телефона)', 'default' => "Когда казалось,\n что помощи ждать неоткуда" ),
        'cards' => array(
            'type' => 'complex', 'label' => 'Карточки историй',
            'fields' => array(
                'title' => array( 'type' => 'textarea', 'label' => 'Имена героев' ),
                'description' => array( 'type' => 'textarea', 'label' => 'История' ),
                'poster' => array( 'type' => 'image', 'label' => 'Обложка' ),
                'video' => array( 'type' => 'file', 'label' => 'Видео' ),
                'video_label' => array( 'type' => 'text', 'label' => 'Подпись кнопки для экранного диктора' ),
            ),
            'default' => array(
                array(
                    'title' => "Альбина\n и Дмитрий",
                    'description' => 'Помогаем Дмитрию пройти реабилитацию, восстановить здоровье и вернуться к полноценной жизни',
                    'poster' => 'src/assets/stories-poster.webp', 'video' => 'src/assets/stories-video.mp4',
                    'video_label' => 'Смотреть видео фонда к истории Альбины и Дмитрия',
                ),
                array(
                    'title' => "Полина\n Ивановна",
                    'description' => 'Помогаем Полине Ивановне, оставшейся без жилья. Обеспечили её временным домом и продолжаем окружать заботой и вниманием',
                    'poster' => 'src/assets/stories-polina.webp', 'video' => 'src/assets/stories-video.mp4',
                    'video_label' => 'Смотреть видео фонда к истории Полины Ивановны',
                ),
                array(
                    'title' => "Татьяна\n и Нина",
                    'description' => 'Помогли 16-летней Нине пройти генетическое обследование для выяснения причин эпилепсии и подбора лечения',
                    'poster' => 'src/assets/stories-nina.webp', 'video' => 'src/assets/stories-video.mp4',
                    'video_label' => 'Смотреть видео фонда к истории Татьяны и Нины',
                ),
                array(
                    'title' => "Мария\n Аркадьевна",
                    'description' => 'Помогаем семье Марии Аркадьевны: обеспечили мужа необходимыми лекарствами и продолжаем поддерживать семью.',
                    'poster' => 'src/assets/stories-maria.webp', 'video' => 'src/assets/stories-video.mp4',
                    'video_label' => 'Смотреть видео фонда к истории Марии Аркадьевны',
                ),
            ),
        ),
        'gallery' => array(
            'type' => 'complex', 'label' => 'Фотографии фоновой галереи',
            'fields' => array(
                'photo' => array( 'type' => 'image', 'label' => 'Фотография' ),
            ),
            'default' => array(
                array( 'photo' => 'src/assets/stories-rectangle39987.webp' ),
                array( 'photo' => 'src/assets/stories-rectangle39988.webp' ),
                array( 'photo' => 'src/assets/stories-gallery-glasses.webp' ),
                array( 'photo' => 'src/assets/stories-gallery-pink.webp' ),
                array( 'photo' => 'src/assets/stories-gallery-floral.webp' ),
            ),
        ),
    ),
);
