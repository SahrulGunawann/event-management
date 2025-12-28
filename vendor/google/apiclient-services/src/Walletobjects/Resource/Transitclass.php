<?php


namespace Google\Service\Walletobjects\Resource;

use Google\Service\Walletobjects\AddMessageRequest;
use Google\Service\Walletobjects\TransitClass as TransitClassModel;
use Google\Service\Walletobjects\TransitClassAddMessageResponse;
use Google\Service\Walletobjects\TransitClassListResponse;


class Transitclass extends \Google\Service\Resource
{
  
  public function addmessage($resourceId, AddMessageRequest $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addmessage', [$params], TransitClassAddMessageResponse::class);
  }
  
  public function get($resourceId, $optParams = [])
  {
    $params = ['resourceId' => $resourceId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TransitClassModel::class);
  }
  
  public function insert(TransitClassModel $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], TransitClassModel::class);
  }
  
  public function listTransitclass($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], TransitClassListResponse::class);
  }
  
  public function patch($resourceId, TransitClassModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], TransitClassModel::class);
  }
  
  public function update($resourceId, TransitClassModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], TransitClassModel::class);
  }
}


class_alias(Transitclass::class, 'Google_Service_Walletobjects_Resource_Transitclass');
