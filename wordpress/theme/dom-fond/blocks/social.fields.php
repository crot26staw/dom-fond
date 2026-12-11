<?php
defined( 'ABSPATH' ) || exit;

return [
    'label'  => 'Соцсети',
    'fields' => [
        'title' => [ 'type' => 'textarea', 'title_accent' => true, 'label' => 'Заголовок', 'default' => 'Добрые истории заслуживают того, чтобы о них узнали' ],
        'description' => [
            'type' => 'textarea', 'label' => 'Описание',
            'default' => 'Подписывайтесь на наши социальные сети, следите за жизнью фонда и рассказывайте о нас тем, кто рядом.',
        ],
        'background' => [ 'type' => 'image', 'label' => 'Фоновое изображение', 'default' => 'src/assets/footer-component1.webp' ],
        'profiles' => [
            'type' => 'complex', 'label' => 'Профили фонда',
            'fields' => [
                'name'         => [ 'type' => 'text', 'label' => 'Название соцсети' ],
                'handle'       => [ 'type' => 'text', 'label' => 'Имя профиля' ],
                'url'          => [ 'type' => 'url', 'label' => 'Ссылка на профиль' ],
                'icon'         => [ 'type' => 'image', 'label' => 'Иконка' ],
                'compact_icon' => [ 'type' => 'image', 'label' => 'Иконка для планшета и телефона' ],
            ],
            'default' => [
                [
                    'name' => 'Vkontakte', 'handle' => '@domfond', 'url' => 'https://vk.com/',
                    'icon' => 'src/assets/social-icn-vk.svg', 'compact_icon' => 'src/assets/social-icn-vk-compact.svg',
                ],
                [
                    'name' => 'Instagram', 'handle' => '@domfond', 'url' => 'https://www.instagram.com/',
                    'icon' => 'src/assets/social-icn-inst.svg', 'compact_icon' => 'src/assets/social-icn-inst-compact.svg',
                ],
                [
                    'name' => 'Telegram', 'handle' => '@dom_fund', 'url' => 'https://t.me/dom_fund',
                    'icon' => 'src/assets/social-icn-telegram.svg', 'compact_icon' => 'src/assets/social-icn-telegram-compact.svg',
                ],
            ],
        ],
    ],
];
