<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\Placement;
use Google\Service\Dfareporting\PlacementsGenerateTagsResponse;
use Google\Service\Dfareporting\PlacementsListResponse;


class Placements extends \Google\Service\Resource
{
  
  public function generatetags($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('generatetags', [$params], PlacementsGenerateTagsResponse::class);
  }
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Placement::class);
  }
  
  public function insert($profileId, Placement $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Placement::class);
  }
  
  public function listPlacements($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PlacementsListResponse::class);
  }
  
  public function patch($profileId, $id, Placement $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Placement::class);
  }
  
  public function update($profileId, Placement $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Placement::class);
  }
}


class_alias(Placements::class, 'Google_Service_Dfareporting_Resource_Placements');
