<?php


namespace Google\Service\AlertCenter\Resource;

use Google\Service\AlertCenter\Settings;


class V1beta1 extends \Google\Service\Resource
{
  
  public function getSettings($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('getSettings', [$params], Settings::class);
  }
  
  public function updateSettings(Settings $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateSettings', [$params], Settings::class);
  }
}


class_alias(V1beta1::class, 'Google_Service_AlertCenter_Resource_V1beta1');
