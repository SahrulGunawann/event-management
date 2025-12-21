<?php


namespace Google\Service\MyBusinessNotificationSettings\Resource;

use Google\Service\MyBusinessNotificationSettings\NotificationSetting;


class Accounts extends \Google\Service\Resource
{
  
  public function getNotificationSetting($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getNotificationSetting', [$params], NotificationSetting::class);
  }
  
  public function updateNotificationSetting($name, NotificationSetting $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateNotificationSetting', [$params], NotificationSetting::class);
  }
}


class_alias(Accounts::class, 'Google_Service_MyBusinessNotificationSettings_Resource_Accounts');
