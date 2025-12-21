<?php


namespace Google\Service\PubsubLite\Resource;

use Google\Service\PubsubLite\ListReservationTopicsResponse;


class AdminProjectsLocationsReservationsTopics extends \Google\Service\Resource
{
  
  public function listAdminProjectsLocationsReservationsTopics($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListReservationTopicsResponse::class);
  }
}


class_alias(AdminProjectsLocationsReservationsTopics::class, 'Google_Service_PubsubLite_Resource_AdminProjectsLocationsReservationsTopics');
