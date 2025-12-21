<?php


namespace Google\Service\Dns\Resource;

use Google\Service\Dns\Change;
use Google\Service\Dns\ChangesListResponse;


class Changes extends \Google\Service\Resource
{
  
  public function create($project, $managedZone, Change $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'managedZone' => $managedZone, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Change::class);
  }
  
  public function get($project, $managedZone, $changeId, $optParams = [])
  {
    $params = ['project' => $project, 'managedZone' => $managedZone, 'changeId' => $changeId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Change::class);
  }
  
  public function listChanges($project, $managedZone, $optParams = [])
  {
    $params = ['project' => $project, 'managedZone' => $managedZone];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ChangesListResponse::class);
  }
}


class_alias(Changes::class, 'Google_Service_Dns_Resource_Changes');
