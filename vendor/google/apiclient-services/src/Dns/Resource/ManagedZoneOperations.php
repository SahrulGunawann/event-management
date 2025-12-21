<?php


namespace Google\Service\Dns\Resource;

use Google\Service\Dns\ManagedZoneOperationsListResponse;
use Google\Service\Dns\Operation;


class ManagedZoneOperations extends \Google\Service\Resource
{
  
  public function get($project, $managedZone, $operation, $optParams = [])
  {
    $params = ['project' => $project, 'managedZone' => $managedZone, 'operation' => $operation];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
  
  public function listManagedZoneOperations($project, $managedZone, $optParams = [])
  {
    $params = ['project' => $project, 'managedZone' => $managedZone];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ManagedZoneOperationsListResponse::class);
  }
}


class_alias(ManagedZoneOperations::class, 'Google_Service_Dns_Resource_ManagedZoneOperations');
