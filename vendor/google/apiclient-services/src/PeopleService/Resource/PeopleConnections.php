<?php


namespace Google\Service\PeopleService\Resource;

use Google\Service\PeopleService\ListConnectionsResponse;


class PeopleConnections extends \Google\Service\Resource
{
  
  public function listPeopleConnections($resourceName, $optParams = [])
  {
    $params = ['resourceName' => $resourceName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListConnectionsResponse::class);
  }
}


class_alias(PeopleConnections::class, 'Google_Service_PeopleService_Resource_PeopleConnections');
