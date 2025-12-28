<?php


namespace Google\Service\Walletobjects\Resource;

use Google\Service\Walletobjects\AddMessageRequest;
use Google\Service\Walletobjects\LoyaltyObject as LoyaltyObjectModel;
use Google\Service\Walletobjects\LoyaltyObjectAddMessageResponse;
use Google\Service\Walletobjects\LoyaltyObjectListResponse;
use Google\Service\Walletobjects\ModifyLinkedOfferObjectsRequest;


class Loyaltyobject extends \Google\Service\Resource
{
  
  public function addmessage($resourceId, AddMessageRequest $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addmessage', [$params], LoyaltyObjectAddMessageResponse::class);
  }
  
  public function get($resourceId, $optParams = [])
  {
    $params = ['resourceId' => $resourceId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], LoyaltyObjectModel::class);
  }
  
  public function insert(LoyaltyObjectModel $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], LoyaltyObjectModel::class);
  }
  
  public function listLoyaltyobject($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], LoyaltyObjectListResponse::class);
  }
  
  public function modifylinkedofferobjects($resourceId, ModifyLinkedOfferObjectsRequest $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('modifylinkedofferobjects', [$params], LoyaltyObjectModel::class);
  }
  
  public function patch($resourceId, LoyaltyObjectModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], LoyaltyObjectModel::class);
  }
  
  public function update($resourceId, LoyaltyObjectModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], LoyaltyObjectModel::class);
  }
}


class_alias(Loyaltyobject::class, 'Google_Service_Walletobjects_Resource_Loyaltyobject');
