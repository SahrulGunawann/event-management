<?php


namespace Google\Service\Walletobjects\Resource;

use Google\Service\Walletobjects\AddMessageRequest;
use Google\Service\Walletobjects\LoyaltyClass as LoyaltyClassModel;
use Google\Service\Walletobjects\LoyaltyClassAddMessageResponse;
use Google\Service\Walletobjects\LoyaltyClassListResponse;


class Loyaltyclass extends \Google\Service\Resource
{
  
  public function addmessage($resourceId, AddMessageRequest $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addmessage', [$params], LoyaltyClassAddMessageResponse::class);
  }
  
  public function get($resourceId, $optParams = [])
  {
    $params = ['resourceId' => $resourceId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], LoyaltyClassModel::class);
  }
  
  public function insert(LoyaltyClassModel $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], LoyaltyClassModel::class);
  }
  
  public function listLoyaltyclass($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], LoyaltyClassListResponse::class);
  }
  
  public function patch($resourceId, LoyaltyClassModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], LoyaltyClassModel::class);
  }
  
  public function update($resourceId, LoyaltyClassModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], LoyaltyClassModel::class);
  }
}


class_alias(Loyaltyclass::class, 'Google_Service_Walletobjects_Resource_Loyaltyclass');
