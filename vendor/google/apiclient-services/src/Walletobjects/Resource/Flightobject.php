<?php


namespace Google\Service\Walletobjects\Resource;

use Google\Service\Walletobjects\AddMessageRequest;
use Google\Service\Walletobjects\FlightObject as FlightObjectModel;
use Google\Service\Walletobjects\FlightObjectAddMessageResponse;
use Google\Service\Walletobjects\FlightObjectListResponse;


class Flightobject extends \Google\Service\Resource
{
  
  public function addmessage($resourceId, AddMessageRequest $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addmessage', [$params], FlightObjectAddMessageResponse::class);
  }
  
  public function get($resourceId, $optParams = [])
  {
    $params = ['resourceId' => $resourceId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], FlightObjectModel::class);
  }
  
  public function insert(FlightObjectModel $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], FlightObjectModel::class);
  }
  
  public function listFlightobject($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], FlightObjectListResponse::class);
  }
  
  public function patch($resourceId, FlightObjectModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], FlightObjectModel::class);
  }
  
  public function update($resourceId, FlightObjectModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], FlightObjectModel::class);
  }
}


class_alias(Flightobject::class, 'Google_Service_Walletobjects_Resource_Flightobject');
