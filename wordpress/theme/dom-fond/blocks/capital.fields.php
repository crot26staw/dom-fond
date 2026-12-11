<?php
defined( 'ABSPATH' ) || exit;

return array(
    'label'  => 'Капитал',
    'fields' => array(
        'title'       => array( 'type' => 'textarea', 'title_accent' => true, 'label' => 'Заголовок', 'default' => "Капитал,\nкоторый работает вечно" ),
        'description' => array(
            'type'    => 'textarea',
            'label'   => 'Вводный текст',
            'default' => 'Каждый день возникают разные ситуации, в которых людям нужна поддержка. Ваши пожертвования позволяют фонду помогать там, где это необходимо',
        ),
        'amount'      => array( 'type' => 'text', 'label' => 'Сумма капитала', 'default' => '40 000 000 ₽' ),
        'caption'     => array( 'type' => 'text', 'label' => 'Подпись под суммой', 'default' => 'в эндуаменте капитала' ),
        'note'        => array(
            'type'    => 'textarea',
            'label'   => 'Пояснение к сумме',
            'default' => 'Долгосрочная финансовая опора, которая помогает сохранять устойчивость фонда',
        ),
        'cta'         => array( 'type' => 'text', 'label' => 'Текст кнопки пожертвования', 'default' => 'Помочь сейчас' ),
        'image'       => array( 'type' => 'image', 'label' => 'Иллюстрация на компьютере', 'default' => 'src/assets/capital-video.webp' ),
        'image_small' => array( 'type' => 'image', 'label' => 'Иллюстрация на планшете и телефоне', 'default' => 'src/assets/capital-tablet.webp' ),
    ),
);
