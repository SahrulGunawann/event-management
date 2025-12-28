<?php


namespace Google\Service\Walletobjects\Resource;

use Google\Service\Walletobjects\AddMessageRequest;
use Google\Service\Walletobjects\GiftCardObject as GiftCardObjectModel;
use Google\Service\Walletobjects\GiftCardObjectAddMessageResponse;
use Google\Service\Walletobjects\GiftCardObjectListResponse;


class Giftcardobject extends \Google\Service\Resource
{
  
  public function addmessage($resourceId, AddMessageRequest $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addmessage', [$params], GiftCardObjectAddMessageResponse::class);
  }
  
  public function get($resourceId, $optParams = [])
  {
    $params = ['resourceId' => $resourceId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GiftCardObjectModel::class);
  }
  
  public function insert(GiftCardObjectModel $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], GiftCardObjectModel::class);
  }
  
  public function listGiftcardobject($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GiftCardObjectListResponse::class);
  }
  
  public function patch($resourceId, GiftCardObjectModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GiftCardObjectModel::class);
  }
  
  public function update($resourceId, GiftCardObjectModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], GiftCardObjectModel::class);
  }
}


class_alias(Giftcardobject::class, 'Google_Service_Walletobjects_Resource_Giftcardobject');
