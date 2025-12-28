<?php


namespace Google\Service\SmartDeviceManagement\Resource;

use Google\Service\SmartDeviceManagement\GoogleHomeEnterpriseSdmV1ListRoomsResponse;
use Google\Service\SmartDeviceManagement\GoogleHomeEnterpriseSdmV1Room;


class EnterprisesStructuresRooms extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleHomeEnterpriseSdmV1Room::class);
  }
  
  public function listEnterprisesStructuresRooms($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleHomeEnterpriseSdmV1ListRoomsResponse::class);
  }
}


class_alias(EnterprisesStructuresRooms::class, 'Google_Service_SmartDeviceManagement_Resource_EnterprisesStructuresRooms');
