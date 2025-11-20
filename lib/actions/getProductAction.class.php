<?php
class shopGiftforuPluginGetProductAction extends waJsonAction
{
    public function execute()
    {
        $plugin = wa('shop')->getPlugin('giftforu');
        $settings = $plugin->getSettings();
        $set_id = !empty($settings['set_id']) ? (int)$settings['set_id'] : 0;

        if (!$set_id) {
            $this->errors = array('error' => 'Не задан ID списка товаров в настройках плагина');
            return;
        }

        try {
            $collection = new shopProductsCollection('set/'.$set_id);
            // получаем все продукты (ограничим 1000)
            $products = $collection->getProducts('id', 0, 1000);
        } catch (Exception $e) {
            $this->errors = array('error' => 'Не удалось получить список товаров: '.$e->getMessage());
            return;
        }

        if (empty($products)) {
            $this->errors = array('error' => 'Список товаров пуст');
            return;
        }

        // Выбираем случайный товар
        $keys = array_keys($products);
        $rand_key = $keys[array_rand($keys)];
        $product = $products[$rand_key];

        // Подготовим поля (format price с использованием shopCurrencyModel можно добавить)
        $image = null;
        if (!empty($product['image']['path'])) {
            $image = wa()->getDataUrl($product['image']['path'], true, 'shop');
        } elseif (!empty($product['images']) && is_array($product['images'])) {
            // fallback
            $first = reset($product['images']);
            if (!empty($first['path'])) {
                $image = wa()->getDataUrl($first['path'], true, 'shop');
            }
        }

        $product_data = array(
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => isset($product['price']) ? $product['price'] : '',
            'image' => $image,
            'url' => wa()->getRouteUrl('shop/frontend/product', array('id' => $product['id']), true)
        );

        $this->response = array('product' => $product_data);
    }
}
