<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\PlacementStrategiesListResponse;
use Google\Service\Dfareporting\PlacementStrategy;


class PlacementStrategies extends \Google\Service\Resource
{
  
  public function delete($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PlacementStrategy::class);
  }
  
  public function insert($profileId, PlacementStrategy $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], PlacementStrategy::class);
  }
  
  public function listPlacementStrategies($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PlacementStrategiesListResponse::class);
  }
  
  public function patch($profileId, $id, PlacementStrategy $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], PlacementStrategy::class);
  }
  
  public function update($profileId, PlacementStrategy $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], PlacementStrategy::class);
  }
}


class_alias(PlacementStrategies::class, 'Google_Service_Dfareporting_Resource_PlacementStrategies');
