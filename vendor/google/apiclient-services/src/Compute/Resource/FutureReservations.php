<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\FutureReservation;
use Google\Service\Compute\FutureReservationsAggregatedListResponse;
use Google\Service\Compute\FutureReservationsListResponse;
use Google\Service\Compute\Operation;


class FutureReservations extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], FutureReservationsAggregatedListResponse::class);
  }
  
  public function cancel($project, $zone, $futureReservation, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'futureReservation' => $futureReservation];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], Operation::class);
  }
  
  public function delete($project, $zone, $futureReservation, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'futureReservation' => $futureReservation];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $zone, $futureReservation, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'futureReservation' => $futureReservation];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], FutureReservation::class);
  }
  
  public function insert($project, $zone, FutureReservation $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listFutureReservations($project, $zone, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], FutureReservationsListResponse::class);
  }
  
  public function update($project, $zone, $futureReservation, FutureReservation $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'zone' => $zone, 'futureReservation' => $futureReservation, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Operation::class);
  }
}


class_alias(FutureReservations::class, 'Google_Service_Compute_Resource_FutureReservations');
