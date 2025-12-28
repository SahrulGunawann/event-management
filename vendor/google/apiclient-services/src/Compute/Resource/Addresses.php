<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Address;
use Google\Service\Compute\AddressAggregatedList;
use Google\Service\Compute\AddressList;
use Google\Service\Compute\Operation;
use Google\Service\Compute\RegionAddressesMoveRequest;
use Google\Service\Compute\RegionSetLabelsRequest;
use Google\Service\Compute\TestPermissionsRequest;
use Google\Service\Compute\TestPermissionsResponse;


class Addresses extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], AddressAggregatedList::class);
  }
  
  public function delete($project, $region, $address, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'address' => $address];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $region, $address, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'address' => $address];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Address::class);
  }
  
  public function insert($project, $region, Address $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listAddresses($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AddressList::class);
  }
  
  public function move($project, $region, $address, RegionAddressesMoveRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'address' => $address, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('move', [$params], Operation::class);
  }
  
  public function setLabels($project, $region, $resource, RegionSetLabelsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setLabels', [$params], Operation::class);
  }
  
  public function testIamPermissions($project, $region, $resource, TestPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], TestPermissionsResponse::class);
  }
}


class_alias(Addresses::class, 'Google_Service_Compute_Resource_Addresses');
