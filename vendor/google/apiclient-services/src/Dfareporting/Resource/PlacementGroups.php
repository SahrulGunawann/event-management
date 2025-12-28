<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\PlacementGroup;
use Google\Service\Dfareporting\PlacementGroupsListResponse;


class PlacementGroups extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PlacementGroup::class);
  }
  
  public function insert($profileId, PlacementGroup $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], PlacementGroup::class);
  }
  
  public function listPlacementGroups($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PlacementGroupsListResponse::class);
  }
  
  public function patch($profileId, $id, PlacementGroup $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], PlacementGroup::class);
  }
  
  public function update($profileId, PlacementGroup $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], PlacementGroup::class);
  }
}


class_alias(PlacementGroups::class, 'Google_Service_Dfareporting_Resource_PlacementGroups');
