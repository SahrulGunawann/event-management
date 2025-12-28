<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\Policy;
use Google\Service\Compute\ReservationSubBlocksGetResponse;
use Google\Service\Compute\ReservationSubBlocksListResponse;
use Google\Service\Compute\ReservationSubBlocksReportFaultyRequest;
use Google\Service\Compute\TestPermissionsRequest;
use Google\Service\Compute\TestPermissionsResponse;
use Google\Service\Compute\ZoneSetNestedPolicyRequest;


class ReservationSubBlocks extends \Google\Service\Resource
{
  
  public function get($project, $zone, $parentName, $reservationSubBlock, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'parentName' => $parentName, 'reservationSubBlock' => $reservationSubBlock];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ReservationSubBlocksGetResponse::class);
  }
  
  public function getIamPolicy($project, $zone, $parentResource, $resource, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'parentResource' => $parentResource, 'resource' => $resource];
    $params = array_merge($params, $optParams);
    return $this->call('getIamPolicy', [$params], Policy::class);
  }
  
  public function listReservationSubBlocks($project, $zone, $parentName, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'parentName' => $parentName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ReservationSubBlocksListResponse::class);
  }
  
  public function performMaintenance($project, $zone, $parentName, $reservationSubBlock, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'parentName' => $parentName, 'reservationSubBlock' => $reservationSubBlock];
    $params = array_merge($params, $optParams);
    return $this->call('performMaintenance', [$params], Operation::class);
  }
  
  public function reportFaulty($project, $zone, $parentName, $reservationSubBlock, ReservationSubBlocksReportFaultyRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'parentName' => $parentName, 'reservationSubBlock' => $reservationSubBlock, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('reportFaulty', [$params], Operation::class);
  }
  
  public function setIamPolicy($project, $zone, $parentResource, $resource, ZoneSetNestedPolicyRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'parentResource' => $parentResource, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setIamPolicy', [$params], Policy::class);
  }
  
  public function testIamPermissions($project, $zone, $parentResource, $resource, TestPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'parentResource' => $parentResource, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], TestPermissionsResponse::class);
  }
}


class_alias(ReservationSubBlocks::class, 'Google_Service_Compute_Resource_ReservationSubBlocks');
