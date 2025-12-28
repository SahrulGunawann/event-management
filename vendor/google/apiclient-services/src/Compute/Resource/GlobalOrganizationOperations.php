<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\OperationList;


class GlobalOrganizationOperations extends \Google\Service\Resource
{
  
  public function delete($operation, $optParams = [])
  {
    $params = ['operation' => $operation];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($operation, $optParams = [])
  {
    $params = ['operation' => $operation];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Operation::class);
  }
  
  public function listGlobalOrganizationOperations($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], OperationList::class);
  }
}


class_alias(GlobalOrganizationOperations::class, 'Google_Service_Compute_Resource_GlobalOrganizationOperations');
