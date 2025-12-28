<?php


namespace Google\Service\BigQueryReservation\Resource;

use Google\Service\BigQueryReservation\BiReservation;
use Google\Service\BigQueryReservation\SearchAllAssignmentsResponse;
use Google\Service\BigQueryReservation\SearchAssignmentsResponse;


class ProjectsLocations extends \Google\Service\Resource
{
  
  public function getBiReservation($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getBiReservation', [$params], BiReservation::class);
  }
  
  public function searchAllAssignments($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('searchAllAssignments', [$params], SearchAllAssignmentsResponse::class);
  }
  
  public function searchAssignments($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('searchAssignments', [$params], SearchAssignmentsResponse::class);
  }
  
  public function updateBiReservation($name, BiReservation $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateBiReservation', [$params], BiReservation::class);
  }
}


class_alias(ProjectsLocations::class, 'Google_Service_BigQueryReservation_Resource_ProjectsLocations');
