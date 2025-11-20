<?php
class shopGiftforuPluginSendEmailAction extends waJsonAction
{
    public function execute()
    {
        $email = waRequest::post('email', '', waRequest::TYPE_STRING_TRIM);
        $product_id = waRequest::post('product_id', 0, waRequest::TYPE_INT);

        if (!waValidate::email($email)) {
            $this->errors = array('email' => 'Неверный email');
            return;
        }

        if (!$product_id) {
            $this->errors = array('product' => 'Не указан товар');
            return;
        }

        $pm = new shopProductModel();
        $product = $pm->getById($product_id);
        if (!$product) {
            $this->errors = array('product' => 'Товар не найден');
            return;
        }

        // Подготовим данные для письма
        $product_name = $product['name'];
        $product_price = isset($product['price']) ? $product['price'] : '';
        $product_url = wa()->getRouteUrl('shop/frontend/product', array('id' => $product['id']), true);

        // Получаем HTML тела письма через view->fetch (шаблон mail/gift_mail.html)
        $view = wa()->getView();
        $view->assign('product_name', $product_name);
        $view->assign('product_price', $product_price);
        $view->assign('product_url', $product_url);
        $body = $view->fetch('plugins/giftforu/templates/mail/gift_mail.html');

        try {
            // Отправка через waMail
            $message = new waMailMessage();
            $message->setTo($email);
            $message->setSubject('Ваш подарок!');
            $message->setBody($body);
            waMail::send($message);
            $this->response = array('status' => 'ok');
        } catch (Exception $e) {
            $this->errors = array('mail' => 'Ошибка при отправке письма: '.$e->getMessage());
        }
    }
}
