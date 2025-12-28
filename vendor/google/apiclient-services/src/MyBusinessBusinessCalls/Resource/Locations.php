<?php


namespace Google\Service\MyBusinessBusinessCalls\Resource;

use Google\Service\MyBusinessBusinessCalls\BusinessCallsSettings;


class Locations extends \Google\Service\Resource
{
  
  public function getBusinesscallssettings($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getBusinesscallssettings', [$params], BusinessCallsSettings::class);
  }
  
  public function updateBusinesscallssettings($name, BusinessCallsSettings $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateBusinesscallssettings', [$params], BusinessCallsSettings::class);
  }
}


class_alias(Locations::class, 'Google_Service_MyBusinessBusinessCalls_Resource_Locations');
