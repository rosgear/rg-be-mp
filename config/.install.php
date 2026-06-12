<?php
/**
 * Этот файл является частью модуля веб-приложения RosGear.
 * 
 * Файл конфигурации установки модуля.
 * 
 * @link https://rosgear.ru/
 * @copyright Copyright (c) 2015 RosGear
 * @license https://rosgear.ru/license/
 */

return [
    'use'         => BACKEND,
    'id'          => 'rg.be.mp',
    'name'        => 'Application Marketplace',
    'description' => 'Installing ready-made modules and extensions',
    'expandable'  => true,
    'namespace'   => 'Rg\Backend\Marketplace',
    'path'        => '/rg/rg.be.mp',
    'route'       => 'marketplace',
    'routes'      => [
        [
            'type'    => 'extensions',
            'options' => [
                'module'      => 'rg.be.mp',
                'route'       => 'marketplace[/:extension[/:controller[/:action[/:id]]]]',
                'prefix'      => BACKEND,
                'constraints' => [
                    'id' => '[0-9_-]+'
                ],
                'redirect' => [
                    'info:*@*' => ['info', '*', null]
                ]
            ]
        ]
    ],
    'locales'     => ['ru_RU', 'en_GB'],
    'permissions' => ['any', 'extension', 'info'],
    'events'      => [],
    'required'    => [
        ['php', 'version' => '8.2'],
        ['app', 'code' => 'RG Workspace'],
        ['app', 'code' => 'RG CMS'],
        ['app', 'code' => 'RG CRM'],
        ['module', 'id' => 'rg.be.mp']
    ]
];
