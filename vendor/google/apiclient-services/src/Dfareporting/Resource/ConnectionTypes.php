<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\ConnectionType;
use Google\Service\Dfareporting\ConnectionTypesListResponse;


class ConnectionTypes extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ConnectionType::class);
  }
  
  public function listConnectionTypes($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ConnectionTypesListResponse::class);
  }
}


class_alias(ConnectionTypes::class, 'Google_Service_Dfareporting_Resource_ConnectionTypes');
