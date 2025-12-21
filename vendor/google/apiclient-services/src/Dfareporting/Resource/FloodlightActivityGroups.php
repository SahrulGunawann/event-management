<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\FloodlightActivityGroup;
use Google\Service\Dfareporting\FloodlightActivityGroupsListResponse;


class FloodlightActivityGroups extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], FloodlightActivityGroup::class);
  }
  
  public function insert($profileId, FloodlightActivityGroup $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], FloodlightActivityGroup::class);
  }
  
  public function listFloodlightActivityGroups($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], FloodlightActivityGroupsListResponse::class);
  }
  
  public function patch($profileId, $id, FloodlightActivityGroup $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], FloodlightActivityGroup::class);
  }
  
  public function update($profileId, FloodlightActivityGroup $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], FloodlightActivityGroup::class);
  }
}


class_alias(FloodlightActivityGroups::class, 'Google_Service_Dfareporting_Resource_FloodlightActivityGroups');
