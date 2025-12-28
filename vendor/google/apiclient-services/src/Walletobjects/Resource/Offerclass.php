<?php


namespace Google\Service\Walletobjects\Resource;

use Google\Service\Walletobjects\AddMessageRequest;
use Google\Service\Walletobjects\OfferClass as OfferClassModel;
use Google\Service\Walletobjects\OfferClassAddMessageResponse;
use Google\Service\Walletobjects\OfferClassListResponse;


class Offerclass extends \Google\Service\Resource
{
  
  public function addmessage($resourceId, AddMessageRequest $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addmessage', [$params], OfferClassAddMessageResponse::class);
  }
  
  public function get($resourceId, $optParams = [])
  {
    $params = ['resourceId' => $resourceId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], OfferClassModel::class);
  }
  
  public function insert(OfferClassModel $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], OfferClassModel::class);
  }
  
  public function listOfferclass($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], OfferClassListResponse::class);
  }
  
  public function patch($resourceId, OfferClassModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], OfferClassModel::class);
  }
  
  public function update($resourceId, OfferClassModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], OfferClassModel::class);
  }
}


class_alias(Offerclass::class, 'Google_Service_Walletobjects_Resource_Offerclass');
