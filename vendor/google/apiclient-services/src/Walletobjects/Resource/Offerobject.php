<?php


namespace Google\Service\Walletobjects\Resource;

use Google\Service\Walletobjects\AddMessageRequest;
use Google\Service\Walletobjects\OfferObject as OfferObjectModel;
use Google\Service\Walletobjects\OfferObjectAddMessageResponse;
use Google\Service\Walletobjects\OfferObjectListResponse;


class Offerobject extends \Google\Service\Resource
{
  
  public function addmessage($resourceId, AddMessageRequest $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addmessage', [$params], OfferObjectAddMessageResponse::class);
  }
  
  public function get($resourceId, $optParams = [])
  {
    $params = ['resourceId' => $resourceId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], OfferObjectModel::class);
  }
  
  public function insert(OfferObjectModel $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], OfferObjectModel::class);
  }
  
  public function listOfferobject($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], OfferObjectListResponse::class);
  }
  
  public function patch($resourceId, OfferObjectModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], OfferObjectModel::class);
  }
  
  public function update($resourceId, OfferObjectModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], OfferObjectModel::class);
  }
}


class_alias(Offerobject::class, 'Google_Service_Walletobjects_Resource_Offerobject');
