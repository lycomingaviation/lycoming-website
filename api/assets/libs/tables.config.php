<?php
    include_once("db.config.php");
    $PREFIX = DB_PREFIX;
    defined('TBL_ADMIN') ? null : define('TBL_ADMIN', $PREFIX . 'admin');
    defined('TBL_ACADEMY') ? null : define('TBL_ACADEMY', $PREFIX . 'academy');
    defined('TBL_EVENT') ? null : define('TBL_EVENT', $PREFIX . 'event');
    defined('TBL_GALLERY') ? null : define('TBL_GALLERY', $PREFIX . 'gallery');
    defined('TBL_GALLERY_ATTACHEMENT') ? null : define('TBL_GALLERY_ATTACHEMENT', $PREFIX . 'gallery_attachement');
    defined('TBL_GALLERY_LINK') ? null : define('TBL_GALLERY_LINK', $PREFIX . 'gallery_link');
    defined('TBL_TESTIMONIAL') ? null : define('TBL_TESTIMONIAL', $PREFIX . 'testimonial');
    defined('TBL_CONTACT') ? null : define('TBL_CONTACT', $PREFIX . 'contact');
    defined('TBL_REGISTER') ? null : define('TBL_REGISTER', $PREFIX . 'register');
    defined('TBL_SEMINAR_REGISTRATION') ? null : define('TBL_SEMINAR_REGISTRATION', $PREFIX . 'seminar_registration');
