<?php


namespace Google\Service\Walletobjects\Resource;

use Google\Service\Walletobjects\AddMessageRequest;
use Google\Service\Walletobjects\TransitObject as TransitObjectModel;
use Google\Service\Walletobjects\TransitObjectAddMessageResponse;
use Google\Service\Walletobjects\TransitObjectListResponse;


class Transitobject extends \Google\Service\Resource
{
  
  public function addmessage($resourceId, AddMessageRequest $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addmessage', [$params], TransitObjectAddMessageResponse::class);
  }
  
  public function get($resourceId, $optParams = [])
  {
    $params = ['resourceId' => $resourceId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TransitObjectModel::class);
  }
  
  public function insert(TransitObjectModel $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], TransitObjectModel::class);
  }
  
  public function listTransitobject($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], TransitObjectListResponse::class);
  }
  
  public function patch($resourceId, TransitObjectModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], TransitObjectModel::class);
  }
  
  public function update($resourceId, TransitObjectModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], TransitObjectModel::class);
  }
}


class_alias(Transitobject::class, 'Google_Service_Walletobjects_Resource_Transitobject');
