<?php


namespace Google\Service\Directory\Resource;

use Google\Service\Directory\MobileDevice;
use Google\Service\Directory\MobileDeviceAction;
use Google\Service\Directory\MobileDevices as MobileDevicesModel;


class Mobiledevices extends \Google\Service\Resource
{
  
  public function action($customerId, $resourceId, MobileDeviceAction $postBody, $optParams = [])
  {
    $params = ['customerId' => $customerId, 'resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('action', [$params]);
  }
  
  public function delete($customerId, $resourceId, $optParams = [])
  {
    $params = ['customerId' => $customerId, 'resourceId' => $resourceId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($customerId, $resourceId, $optParams = [])
  {
    $params = ['customerId' => $customerId, 'resourceId' => $resourceId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], MobileDevice::class);
  }
  
  public function listMobiledevices($customerId, $optParams = [])
  {
    $params = ['customerId' => $customerId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], MobileDevicesModel::class);
  }
}


class_alias(Mobiledevices::class, 'Google_Service_Directory_Resource_Mobiledevices');
