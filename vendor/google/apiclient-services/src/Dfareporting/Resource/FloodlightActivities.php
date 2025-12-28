<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\FloodlightActivitiesGenerateTagResponse;
use Google\Service\Dfareporting\FloodlightActivitiesListResponse;
use Google\Service\Dfareporting\FloodlightActivity;


class FloodlightActivities extends \Google\Service\Resource
{
  
  public function delete($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function generatetag($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('generatetag', [$params], FloodlightActivitiesGenerateTagResponse::class);
  }
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], FloodlightActivity::class);
  }
  
  public function insert($profileId, FloodlightActivity $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], FloodlightActivity::class);
  }
  
  public function listFloodlightActivities($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], FloodlightActivitiesListResponse::class);
  }
  
  public function patch($profileId, $id, FloodlightActivity $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], FloodlightActivity::class);
  }
  
  public function update($profileId, FloodlightActivity $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], FloodlightActivity::class);
  }
}


class_alias(FloodlightActivities::class, 'Google_Service_Dfareporting_Resource_FloodlightActivities');
