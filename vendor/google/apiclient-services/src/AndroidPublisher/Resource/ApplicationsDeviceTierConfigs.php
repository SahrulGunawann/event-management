<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\DeviceTierConfig;
use Google\Service\AndroidPublisher\ListDeviceTierConfigsResponse;


class ApplicationsDeviceTierConfigs extends \Google\Service\Resource
{
  
  public function create($packageName, DeviceTierConfig $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], DeviceTierConfig::class);
  }
  
  public function get($packageName, $deviceTierConfigId, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'deviceTierConfigId' => $deviceTierConfigId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DeviceTierConfig::class);
  }
  
  public function listApplicationsDeviceTierConfigs($packageName, $optParams = [])
  {
    $params = ['packageName' => $packageName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDeviceTierConfigsResponse::class);
  }
}


class_alias(ApplicationsDeviceTierConfigs::class, 'Google_Service_AndroidPublisher_Resource_ApplicationsDeviceTierConfigs');
