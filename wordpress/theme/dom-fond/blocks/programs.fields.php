<?php
return array(
    'label'  => 'Программы',
    'fields' => array(
        'eyebrow' => array( 'type' => 'text', 'label' => 'Надзаголовок', 'default' => 'Направления нашей деятельности' ),
        'title' => array( 'type' => 'text', 'title_accent' => true, 'label' => 'Заголовок', 'default' => 'Здесь начинается помощь' ),
        'intro' => array( 'type' => 'textarea', 'label' => 'Вводный текст', 'default' => "Весь доход от целевого капитала идёт туда, где он нужен сейчас. \n5 направлений — один общий дом." ),
        'cards' => array(
            'type' => 'complex', 'label' => 'Направления помощи',
            'fields' => array(
                'title' => array( 'type' => 'text', 'label' => 'Название направления' ),
                'description' => array( 'type' => 'textarea', 'label' => 'Описание' ),
                'image' => array( 'type' => 'image', 'label' => 'Фотография' ),
                'image_mobile' => array(
                    'type' => 'image', 'label' => 'Фото для мобильной версии',
                    'help' => 'Для экранов шириной до 599 px. Если оставить поле пустым, карточка покажет основную фотографию.',
                ),
            ),
            'default' => array(
                array(
                    'title' => 'Дети и детские дома',
                    'description' => "Поддержка детей-сирот\nи воспитанников детских домов, приютов и замещающих семей",
                    'image' => 'src/assets/program-children.webp',
                ),
                array(
                    'title' => 'Люди в трудной ситуации',
                    'description' => 'Продукты, одежда, юридическая и психологическая помощь нуждающимся',
                    'image' => 'src/assets/program-hardship.webp',
                ),
                array(
                    'title' => 'Люди с особыми потребностями',
                    'description' => 'Поддержка пожилых людей, людей с инвалидностью и ограниченными возможностями',
                    'image' => 'src/assets/program-special-needs.webp',
                ),
                array(
                    'title' => 'Духовная поддержка',
                    'description' => 'Помощь в поиске веры, душевного спокойствия и опоры в трудные времена',
                    'image' => 'src/assets/program-spiritual-support.webp',
                ),
                array(
                    'title' => 'Юридическая клиника',
                    'description' => 'Бесплатная юридическая помощь людям в сложных жизненных ситуациях',
                    'image' => 'src/assets/program-legal-clinic.webp',
                ),
            ),
        ),
    ),
);
