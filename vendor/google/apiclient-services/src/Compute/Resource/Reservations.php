<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\Policy;
use Google\Service\Compute\Reservation;
use Google\Service\Compute\ReservationAggregatedList;
use Google\Service\Compute\ReservationList;
use Google\Service\Compute\ReservationsPerformMaintenanceRequest;
use Google\Service\Compute\ReservationsResizeRequest;
use Google\Service\Compute\TestPermissionsRequest;
use Google\Service\Compute\TestPermissionsResponse;
use Google\Service\Compute\ZoneSetPolicyRequest;


class Reservations extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], ReservationAggregatedList::class);
  }
  
  public function delete($project, $zone, $reservation, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'reservation' => $reservation];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $zone, $reservation, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'reservation' => $reservation];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Reservation::class);
  }
  
  public function getIamPolicy($project, $zone, $resource, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'resource' => $resource];
    $params = array_merge($params, $optParams);
    return $this->call('getIamPolicy', [$params], Policy::class);
  }
  
  public function insert($project, $zone, Reservation $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listReservations($project, $zone, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ReservationList::class);
  }
  
  public function performMaintenance($project, $zone, $reservation, ReservationsPerformMaintenanceRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'reservation' => $reservation, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('performMaintenance', [$params], Operation::class);
  }
  
  public function resize($project, $zone, $reservation, ReservationsResizeRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'reservation' => $reservation, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('resize', [$params], Operation::class);
  }
  
  public function setIamPolicy($project, $zone, $resource, ZoneSetPolicyRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setIamPolicy', [$params], Policy::class);
  }
  
  public function testIamPermissions($project, $zone, $resource, TestPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], TestPermissionsResponse::class);
  }
  
  public function update($project, $zone, $reservation, Reservation $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'reservation' => $reservation, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Operation::class);
  }
}


class_alias(Reservations::class, 'Google_Service_Compute_Resource_Reservations');
