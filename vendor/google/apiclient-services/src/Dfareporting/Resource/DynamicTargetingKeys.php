<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\DynamicTargetingKey;
use Google\Service\Dfareporting\DynamicTargetingKeysListResponse;


class DynamicTargetingKeys extends \Google\Service\Resource
{
  
  public function delete($profileId, $objectId, $name, $objectType, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'objectId' => $objectId, 'name' => $name, 'objectType' => $objectType];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function insert($profileId, DynamicTargetingKey $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], DynamicTargetingKey::class);
  }
  
  public function listDynamicTargetingKeys($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], DynamicTargetingKeysListResponse::class);
  }
}


class_alias(DynamicTargetingKeys::class, 'Google_Service_Dfareporting_Resource_DynamicTargetingKeys');
