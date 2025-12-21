<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\PubsubNotificationSettings as PubsubNotificationSettingsModel;


class Pubsubnotificationsettings extends \Google\Service\Resource
{
  
  public function get($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PubsubNotificationSettingsModel::class);
  }
  
  public function update($merchantId, PubsubNotificationSettingsModel $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], PubsubNotificationSettingsModel::class);
  }
}


class_alias(Pubsubnotificationsettings::class, 'Google_Service_ShoppingContent_Resource_Pubsubnotificationsettings');
