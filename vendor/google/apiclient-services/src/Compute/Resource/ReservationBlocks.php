<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\Policy;
use Google\Service\Compute\ReservationBlocksGetResponse;
use Google\Service\Compute\ReservationBlocksListResponse;
use Google\Service\Compute\ReservationsBlocksPerformMaintenanceRequest;
use Google\Service\Compute\TestPermissionsRequest;
use Google\Service\Compute\TestPermissionsResponse;
use Google\Service\Compute\ZoneSetNestedPolicyRequest;


class ReservationBlocks extends \Google\Service\Resource
{
  
  public function get($project, $zone, $reservation, $reservationBlock, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'reservation' => $reservation, 'reservationBlock' => $reservationBlock];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ReservationBlocksGetResponse::class);
  }
  
  public function getIamPolicy($project, $zone, $parentResource, $resource, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'parentResource' => $parentResource, 'resource' => $resource];
    $params = array_merge($params, $optParams);
    return $this->call('getIamPolicy', [$params], Policy::class);
  }
  
  public function listReservationBlocks($project, $zone, $reservation, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'reservation' => $reservation];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ReservationBlocksListResponse::class);
  }
  
  public function performMaintenance($project, $zone, $reservation, $reservationBlock, ReservationsBlocksPerformMaintenanceRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'reservation' => $reservation, 'reservationBlock' => $reservationBlock, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('performMaintenance', [$params], Operation::class);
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


class_alias(ReservationBlocks::class, 'Google_Service_Compute_Resource_ReservationBlocks');
