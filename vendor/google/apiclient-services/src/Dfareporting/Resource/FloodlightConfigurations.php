<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\FloodlightConfiguration;
use Google\Service\Dfareporting\FloodlightConfigurationsListResponse;


class FloodlightConfigurations extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], FloodlightConfiguration::class);
  }
  
  public function listFloodlightConfigurations($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], FloodlightConfigurationsListResponse::class);
  }
  
  public function patch($profileId, $id, FloodlightConfiguration $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], FloodlightConfiguration::class);
  }
  
  public function update($profileId, FloodlightConfiguration $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], FloodlightConfiguration::class);
  }
}


class_alias(FloodlightConfigurations::class, 'Google_Service_Dfareporting_Resource_FloodlightConfigurations');
