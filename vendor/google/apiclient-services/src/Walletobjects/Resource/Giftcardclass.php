<?php


namespace Google\Service\Walletobjects\Resource;

use Google\Service\Walletobjects\AddMessageRequest;
use Google\Service\Walletobjects\GiftCardClass as GiftCardClassModel;
use Google\Service\Walletobjects\GiftCardClassAddMessageResponse;
use Google\Service\Walletobjects\GiftCardClassListResponse;


class Giftcardclass extends \Google\Service\Resource
{
  
  public function addmessage($resourceId, AddMessageRequest $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addmessage', [$params], GiftCardClassAddMessageResponse::class);
  }
  
  public function get($resourceId, $optParams = [])
  {
    $params = ['resourceId' => $resourceId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GiftCardClassModel::class);
  }
  
  public function insert(GiftCardClassModel $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], GiftCardClassModel::class);
  }
  
  public function listGiftcardclass($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GiftCardClassListResponse::class);
  }
  
  public function patch($resourceId, GiftCardClassModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GiftCardClassModel::class);
  }
  
  public function update($resourceId, GiftCardClassModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], GiftCardClassModel::class);
  }
}


class_alias(Giftcardclass::class, 'Google_Service_Walletobjects_Resource_Giftcardclass');
