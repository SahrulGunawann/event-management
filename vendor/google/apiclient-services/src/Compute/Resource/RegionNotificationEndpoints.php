<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\NotificationEndpoint;
use Google\Service\Compute\NotificationEndpointList;
use Google\Service\Compute\Operation;


class RegionNotificationEndpoints extends \Google\Service\Resource
{
  
  public function delete($project, $region, $notificationEndpoint, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'notificationEndpoint' => $notificationEndpoint];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $region, $notificationEndpoint, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'notificationEndpoint' => $notificationEndpoint];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], NotificationEndpoint::class);
  }
  
  public function insert($project, $region, NotificationEndpoint $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listRegionNotificationEndpoints($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], NotificationEndpointList::class);
  }
}


class_alias(RegionNotificationEndpoints::class, 'Google_Service_Compute_Resource_RegionNotificationEndpoints');
