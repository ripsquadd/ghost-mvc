<?php
error_reporting(E_ALL & ~E_DEPRECATED); // убрать потом
require_once __DIR__ . '/public/index.php';
// это для websrv
// на самом деле костыль для nginx, который ищёт index.php в корне проекта,
// и не заглядывает в public/index.php

// и ч.с.х. работает и для apache! (04.12.2026)

//Листинг 4.7. Файл views/site/signup.php (стр 50)