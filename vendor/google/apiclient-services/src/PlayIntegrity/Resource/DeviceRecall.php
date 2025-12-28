<?php


namespace Google\Service\PlayIntegrity\Resource;

use Google\Service\PlayIntegrity\WriteDeviceRecallRequest;
use Google\Service\PlayIntegrity\WriteDeviceRecallResponse;


class DeviceRecall extends \Google\Service\Resource
{
  
  public function write($packageName, WriteDeviceRecallRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('write', [$params], WriteDeviceRecallResponse::class);
  }
}


class_alias(DeviceRecall::class, 'Google_Service_PlayIntegrity_Resource_DeviceRecall');
