<?php


namespace Google\Service\Walletobjects\Resource;

use Google\Service\Walletobjects\AddMessageRequest;
use Google\Service\Walletobjects\EventTicketClass as EventTicketClassModel;
use Google\Service\Walletobjects\EventTicketClassAddMessageResponse;
use Google\Service\Walletobjects\EventTicketClassListResponse;


class Eventticketclass extends \Google\Service\Resource
{
  
  public function addmessage($resourceId, AddMessageRequest $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addmessage', [$params], EventTicketClassAddMessageResponse::class);
  }
  
  public function get($resourceId, $optParams = [])
  {
    $params = ['resourceId' => $resourceId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], EventTicketClassModel::class);
  }
  
  public function insert(EventTicketClassModel $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], EventTicketClassModel::class);
  }
  
  public function listEventticketclass($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], EventTicketClassListResponse::class);
  }
  
  public function patch($resourceId, EventTicketClassModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], EventTicketClassModel::class);
  }
  
  public function update($resourceId, EventTicketClassModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], EventTicketClassModel::class);
  }
}


class_alias(Eventticketclass::class, 'Google_Service_Walletobjects_Resource_Eventticketclass');
