<?php


namespace Google\Service\Dns\Resource;

use Google\Service\Dns\ResourceRecordSet;
use Google\Service\Dns\ResourceRecordSetsDeleteResponse;
use Google\Service\Dns\ResourceRecordSetsListResponse;


class ResourceRecordSets extends \Google\Service\Resource
{
  
  public function create($project, $managedZone, ResourceRecordSet $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'managedZone' => $managedZone, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], ResourceRecordSet::class);
  }
  
  public function delete($project, $managedZone, $name, $type, $optParams = [])
  {
    $params = ['project' => $project, 'managedZone' => $managedZone, 'name' => $name, 'type' => $type];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ResourceRecordSetsDeleteResponse::class);
  }
  
  public function get($project, $managedZone, $name, $type, $optParams = [])
  {
    $params = ['project' => $project, 'managedZone' => $managedZone, 'name' => $name, 'type' => $type];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ResourceRecordSet::class);
  }
  
  public function listResourceRecordSets($project, $managedZone, $optParams = [])
  {
    $params = ['project' => $project, 'managedZone' => $managedZone];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ResourceRecordSetsListResponse::class);
  }
  
  public function patch($project, $managedZone, $name, $type, ResourceRecordSet $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'managedZone' => $managedZone, 'name' => $name, 'type' => $type, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], ResourceRecordSet::class);
  }
}


class_alias(ResourceRecordSets::class, 'Google_Service_Dns_Resource_ResourceRecordSets');
