<?php
class shopGiftforuPluginFrontendGiftAction extends waViewAction
{
    public function execute()
    {
        $plugin = wa('shop')->getPlugin('giftforu');
        $settings = $plugin->getSettings();
        $this->view->assign('settings', $settings);

        // Путь к ресурсам плагина
        $plugin_url = wa()->getAppUrl('shop') . 'plugins/giftforu/';
        $this->view->assign('plugin_url', $plugin_url);

        // отобразим шаблон
        $this->display('plugins/giftforu/templates/frontend/gift.html');
    }
}
