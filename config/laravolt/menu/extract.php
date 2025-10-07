<?php

return [
    'Main' => [
        'order' => 1,
        'menu' => [
            'Home' => [
                'route' => '/home',
                'active' => '/home/*',
                'icon' => 'home',
                'permissions' => [\Laravolt\Platform\Enums\Permission::MANAGE_USER],
            ]
        ],
    ],
];