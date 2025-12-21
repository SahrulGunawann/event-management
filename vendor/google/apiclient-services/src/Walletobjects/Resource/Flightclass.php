<?php


namespace Google\Service\Walletobjects\Resource;

use Google\Service\Walletobjects\AddMessageRequest;
use Google\Service\Walletobjects\FlightClass as FlightClassModel;
use Google\Service\Walletobjects\FlightClassAddMessageResponse;
use Google\Service\Walletobjects\FlightClassListResponse;


class Flightclass extends \Google\Service\Resource
{
  
  public function addmessage($resourceId, AddMessageRequest $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addmessage', [$params], FlightClassAddMessageResponse::class);
  }
  
  public function get($resourceId, $optParams = [])
  {
    $params = ['resourceId' => $resourceId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], FlightClassModel::class);
  }
  
  public function insert(FlightClassModel $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], FlightClassModel::class);
  }
  
  public function listFlightclass($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], FlightClassListResponse::class);
  }
  
  public function patch($resourceId, FlightClassModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], FlightClassModel::class);
  }
  
  public function update($resourceId, FlightClassModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], FlightClassModel::class);
  }
}


class_alias(Flightclass::class, 'Google_Service_Walletobjects_Resource_Flightclass');
