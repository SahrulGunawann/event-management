<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\RequestReviewShoppingAdsRequest;
use Google\Service\ShoppingContent\ShoppingAdsProgramStatus;


class Shoppingadsprogram extends \Google\Service\Resource
{
  
  public function get($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ShoppingAdsProgramStatus::class);
  }
  
  public function requestreview($merchantId, RequestReviewShoppingAdsRequest $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('requestreview', [$params]);
  }
}


class_alias(Shoppingadsprogram::class, 'Google_Service_ShoppingContent_Resource_Shoppingadsprogram');
