<?php

declare(strict_types=1);

// URI pattern => controller/action/parameters
return [
    '' => 'news/index',
    'news/index' => 'news/index',
    'news/create/new' => 'news/create',
    'news/delete/([0-9]+)' => 'news/delete/$1',
    'news/view/([0-9]+)' => 'news/view/$1',
];
