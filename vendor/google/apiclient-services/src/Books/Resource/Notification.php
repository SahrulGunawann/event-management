<?php


namespace Google\Service\Books\Resource;

use Google\Service\Books\Notification as NotificationModel;


class Notification extends \Google\Service\Resource
{
  
  public function get($notificationId, $optParams = [])
  {
    $params = ['notification_id' => $notificationId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], NotificationModel::class);
  }
}


class_alias(Notification::class, 'Google_Service_Books_Resource_Notification');
