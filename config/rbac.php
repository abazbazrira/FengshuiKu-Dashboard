<?php

return [
    'route_prefix' => 'admin.',

    'menu_groups' => [
        'access' => [
            'header' => 'ADMINISTRATION',
            'label' => 'Access Control',
            'icon'  => 'fas fa-shield-alt',
            'flat'  => true,
        ],
        'subscriptions' => [
            'header' => 'SUBSCRIPTIONS',
            'label' => 'Subscriptions',
            'icon'  => 'fas fa-shopping-cart',
            'flat'  => true,
        ],
        'plans' => [
            'header' => 'PLANS',
            'label' => 'Plans',
            'icon'  => 'fas fa-shopping-cart',
            'flat'  => true,
        ],
        'content' => [
            'header' => 'CONTENT',
            'label' => 'Content Management',
            'icon'  => 'fas fa-folder-open',
            'flat'  => true,
        ],
        'ai' => [
            'header' => 'AI',
            'label' => 'AI & Analytics',
            'icon'  => 'fas fa-robot',
            'flat'  => true,
        ],
    ],

    'modules' => [
        'users' => [
            'label' => 'Users',
            'icon'  => 'fas fa-users',
            'index_route' => 'admin.users.index',
            'group' => 'access',
        ],
        'roles' => [
            'label' => 'Roles',
            'icon'  => 'fas fa-user-shield',
            'index_route' => 'admin.roles.index',
            'group' => 'access',
        ],
        'permissions' => [
            'label' => 'Permissions',
            'icon'  => 'fas fa-key',
            'index_route' => 'admin.permissions.index',
            'group' => 'access',
        ],
        'members' => [
            'label' => 'Members',
            'icon'  => 'fas fa-users',
            'index_route' => 'admin.members.index',
            'group' => 'subscriptions',
        ],
        'payments' => [
            'label' => 'Payments',
            'icon'  => 'fas fa-credit-card',
            'index_route' => 'admin.payments.index',
            'group' => 'subscriptions',
        ],
        'subscription-plans' => [
            'label' => 'Subscription Plans',
            'icon'  => 'fas fa-clipboard-list',
            'index_route' => 'admin.subscription-plans.index',
            'group' => 'plans',
        ],
        'promo-codes' => [
            'label' => 'Promo Codes',
            'icon'  => 'fas fa-ticket-alt',
            'index_route' => 'admin.promo-codes.index',
            'group' => 'plans',
        ],
        'banners' => [
            'label' => 'Banners',
            'icon'  => 'fas fa-image',
            'index_route' => 'admin.banners.index',
            'group' => 'content',
        ],
        'knowledges' => [
            'label' => 'Knowledges',
            'icon'  => 'fas fa-book',
            'index_route' => 'admin.knowledges.index',
            'group' => 'ai',
        ],
        'ai-configs' => [
            'label' => 'AI Configuration',
            'icon'  => 'fas fa-brain',
            'index_route' => 'admin.ai-configs.index',
            'group' => 'ai',
        ],
        'chat-logs' => [
            'label' => 'Chat Logs',
            'icon'  => 'fas fa-comments',
            'index_route' => 'admin.chat-logs.index',
            'group' => 'ai',
        ],
    ],

    'role_presets' => [
        'Admin' => [
            'dashboard'   => 'read',
            'users'       => 'all',
            'roles'       => 'all',
            'permissions' => 'all',
            'subscription-plans' => 'all',
            'promo-codes' => 'all',
            'members' => 'all',
            'banners' => 'all',
            'knowledges' => 'all',
            'ai-configs' => 'all',
            'chat-logs' => 'read',
            'payments' => 'read',
        ],
        'Staff' => [
            'dashboard' => 'read',
            'users'     => 'read',
            'roles'     => 'read',
            'permissions' => 'read',
            'subscription-plans' => 'read',
            'promo-codes' => 'read',
            'members' => 'read',
            'banners' => 'read',
            'knowledges' => 'read',
        ],
    ],

    'read_only_roles' => ['Staff'],

    'write_methods' => ['POST', 'PUT', 'PATCH', 'DELETE'],
];
