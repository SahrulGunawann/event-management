<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\FloodlightActivity;
use Google\Service\DisplayVideo\ListFloodlightActivitiesResponse;


class FloodlightGroupsFloodlightActivities extends \Google\Service\Resource
{
  
  public function get($floodlightGroupId, $floodlightActivityId, $optParams = [])
  {
    $params = ['floodlightGroupId' => $floodlightGroupId, 'floodlightActivityId' => $floodlightActivityId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], FloodlightActivity::class);
  }
  
  public function listFloodlightGroupsFloodlightActivities($floodlightGroupId, $optParams = [])
  {
    $params = ['floodlightGroupId' => $floodlightGroupId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListFloodlightActivitiesResponse::class);
  }
}


class_alias(FloodlightGroupsFloodlightActivities::class, 'Google_Service_DisplayVideo_Resource_FloodlightGroupsFloodlightActivities');
