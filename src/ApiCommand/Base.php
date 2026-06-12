<?php
/**
 * Этот файл является частью расширения модуля веб-приложения RosGear.
 * 
 * @link https://rosgear.ru/
 * @copyright Copyright (c) 2015 RosGear
 * @license https://rosgear.ru/license/
 */

 namespace Rg\Backend\Marketplace\ApiCommand;

use Ge;
use Ge\Api\ServerCommand;

/**
 * Базовый класс запросов от каталога Маркетплейс к API серверу.
 * 
 * @author Anton Tivonenko <anton.tivonenko@gmail.com>
 * @package Rg\Backend\Marketplace\ApiCommand
 * @since 1.0
 */
class Base extends ServerCommand
{
    /**
     * {@inheritdoc}
     */
    public function getUrl(): ?string
    {
        return Ge::$app->config->apiMarketplaceServer['url'];
    }
}
