<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\DynamicProfile;
use Google\Service\Dfareporting\DynamicProfileGenerateCodeResponse;


class DynamicProfiles extends \Google\Service\Resource
{
  
  public function generateCode($dynamicProfileId, $optParams = [])
  {
    $params = ['dynamicProfileId' => $dynamicProfileId];
    $params = array_merge($params, $optParams);
    return $this->call('generateCode', [$params], DynamicProfileGenerateCodeResponse::class);
  }
  
  public function get($dynamicProfileId, $optParams = [])
  {
    $params = ['dynamicProfileId' => $dynamicProfileId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DynamicProfile::class);
  }
  
  public function insert(DynamicProfile $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], DynamicProfile::class);
  }
  
  public function publish($dynamicProfileId, $optParams = [])
  {
    $params = ['dynamicProfileId' => $dynamicProfileId];
    $params = array_merge($params, $optParams);
    return $this->call('publish', [$params]);
  }
  
  public function update(DynamicProfile $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], DynamicProfile::class);
  }
}


class_alias(DynamicProfiles::class, 'Google_Service_Dfareporting_Resource_DynamicProfiles');
