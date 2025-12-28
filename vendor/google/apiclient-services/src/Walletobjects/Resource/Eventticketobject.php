<?php


namespace Google\Service\Walletobjects\Resource;

use Google\Service\Walletobjects\AddMessageRequest;
use Google\Service\Walletobjects\EventTicketObject as EventTicketObjectModel;
use Google\Service\Walletobjects\EventTicketObjectAddMessageResponse;
use Google\Service\Walletobjects\EventTicketObjectListResponse;
use Google\Service\Walletobjects\ModifyLinkedOfferObjectsRequest;


class Eventticketobject extends \Google\Service\Resource
{
  
  public function addmessage($resourceId, AddMessageRequest $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addmessage', [$params], EventTicketObjectAddMessageResponse::class);
  }
  
  public function get($resourceId, $optParams = [])
  {
    $params = ['resourceId' => $resourceId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], EventTicketObjectModel::class);
  }
  
  public function insert(EventTicketObjectModel $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], EventTicketObjectModel::class);
  }
  
  public function listEventticketobject($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], EventTicketObjectListResponse::class);
  }
  
  public function modifylinkedofferobjects($resourceId, ModifyLinkedOfferObjectsRequest $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('modifylinkedofferobjects', [$params], EventTicketObjectModel::class);
  }
  
  public function patch($resourceId, EventTicketObjectModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], EventTicketObjectModel::class);
  }
  
  public function update($resourceId, EventTicketObjectModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], EventTicketObjectModel::class);
  }
}


class_alias(Eventticketobject::class, 'Google_Service_Walletobjects_Resource_Eventticketobject');
