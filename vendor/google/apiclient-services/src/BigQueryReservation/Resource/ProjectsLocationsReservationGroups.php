<?php


namespace Google\Service\BigQueryReservation\Resource;

use Google\Service\BigQueryReservation\BigqueryreservationEmpty;
use Google\Service\BigQueryReservation\ListReservationGroupsResponse;
use Google\Service\BigQueryReservation\ReservationGroup;


class ProjectsLocationsReservationGroups extends \Google\Service\Resource
{
  
  public function create($parent, ReservationGroup $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], ReservationGroup::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], BigqueryreservationEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ReservationGroup::class);
  }
  
  public function listProjectsLocationsReservationGroups($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListReservationGroupsResponse::class);
  }
}


class_alias(ProjectsLocationsReservationGroups::class, 'Google_Service_BigQueryReservation_Resource_ProjectsLocationsReservationGroups');
