<?php
defined( 'ABSPATH' ) || exit;

$document_titles = array(
    'Устав фонда'                                     => '',
    'Оферта на пожертвование'                         => "Оферта на\nпожертвование",
    'Лист записи ЕГРЮЛ'                               => "Лист записи\nЕГРЮЛ",
    'Выписка из ЕГРН'                                 => "Выписка\nиз ЕГРН",
    'Политика обработки персональных данных'          => "Политика\nконфиденциальности",
    'Реквизиты компании'                              => "Реквизиты\nкомпании",
    'Форма отзыва согласия на обработку персональных данных' => "Отзыв согласия\nна обработку\nданных",
    'Согласие на обработку персональных данных'       => "Согласие\nна обработку\nданных",
);
$documents = array();
foreach ( $document_titles as $title => $preview_title ) {
    $documents[] = array(
        'title'   => $title,
        'date'    => 'от 17.10.2026',
        'details' => 'PDF · 2,7 MB',
        'preview' => $preview_title,
        'file'    => '',
    );
}

return array(
    'label'  => 'Прозрачность и документы',
    'fields' => array(
        'title'           => array( 'type' => 'textarea', 'title_accent' => true, 'label' => 'Заголовок', 'default' => "Добро должно быть\nпрозрачным" ),
        'description'     => array(
            'type'    => 'textarea',
            'label'   => 'Вводный текст',
            'default' => 'Публикуем отчёты и заключения. Независимый аудит. Полная открытость — для каждого мецената',
        ),
        'image'           => array( 'type' => 'image', 'label' => 'Фон раздела', 'default' => 'src/assets/transparency-frame2136143303.webp' ),
        'cards'           => array(
            'type'    => 'complex',
            'label'   => 'Карточки принципов работы',
            'fields'  => array(
                'title' => array( 'type' => 'textarea', 'label' => 'Название' ),
                'copy'  => array( 'type' => 'textarea', 'label' => 'Пояснение' ),
            ),
            'default' => array(
                array( 'title' => "Средствами управляет\nлицензированная компания", 'copy' => '— чтобы капитал находился под профессиональным управлением' ),
                array( 'title' => "Целевой\nкапитал защищен законом", 'copy' => '— и может использоваться только в рамках установленных правил' ),
                array( 'title' => "Проводится независисый\nаудит", 'copy' => '— чтобы подтвердить достоверность финансовой отчётности' ),
            ),
        ),
        'documents_title' => array( 'type' => 'text', 'label' => 'Заголовок списка документов', 'default' => 'Каждый рубль — на виду' ),
        'documents'       => array(
            'type'    => 'complex',
            'label'   => 'Документы',
            'fields'  => array(
                'title'   => array( 'type' => 'text', 'label' => 'Название документа' ),
                'file'    => array( 'type' => 'file', 'label' => 'PDF для скачивания', 'mime' => 'application/pdf' ),
                'date'    => array( 'type' => 'text', 'label' => 'Дата документа' ),
                'details' => array( 'type' => 'text', 'label' => 'Формат и размер файла' ),
                'preview' => array( 'type' => 'textarea', 'label' => 'Короткое название при наведении (по желанию)' ),
            ),
            'default' => $documents,
        ),
        'preview_caption' => array( 'type' => 'text', 'label' => 'Подпись при наведении', 'default' => 'ред. 2026' ),
    ),
);
