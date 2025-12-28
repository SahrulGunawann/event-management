<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Address;
use Google\Service\Compute\AddressList;
use Google\Service\Compute\GlobalAddressesMoveRequest;
use Google\Service\Compute\GlobalSetLabelsRequest;
use Google\Service\Compute\Operation;
use Google\Service\Compute\TestPermissionsRequest;
use Google\Service\Compute\TestPermissionsResponse;


class GlobalAddresses extends \Google\Service\Resource
{
  
  public function delete($project, $address, $optParams = [])
  {
    $params = ['project' => $project, 'address' => $address];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $address, $optParams = [])
  {
    $params = ['project' => $project, 'address' => $address];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Address::class);
  }
  
  public function insert($project, Address $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listGlobalAddresses($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AddressList::class);
  }
  
  public function move($project, $address, GlobalAddressesMoveRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'address' => $address, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('move', [$params], Operation::class);
  }
  
  public function setLabels($project, $resource, GlobalSetLabelsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setLabels', [$params], Operation::class);
  }
  
  public function testIamPermissions($project, $resource, TestPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], TestPermissionsResponse::class);
  }
}


class_alias(GlobalAddresses::class, 'Google_Service_Compute_Resource_GlobalAddresses');
