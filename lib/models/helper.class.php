<?php
class shopGiftforuPluginHelper
{
    public static function formatPrice($price)
    {
        if ($price === null || $price === '') {
            return '';
        }
        // Можно подключить shopCurrencyModel для форматирования валюты. Здесь простой вывод.
        return $price;
    }

    public static function getImageUrl($product)
    {
        if (!empty($product['image']['path'])) {
            return wa()->getDataUrl($product['image']['path'], true, 'shop');
        }
        if (!empty($product['images']) && is_array($product['images'])) {
            $first = reset($product['images']);
            if (!empty($first['path'])) {
                return wa()->getDataUrl($first['path'], true, 'shop');
            }
        }
        return null;
    }
}
