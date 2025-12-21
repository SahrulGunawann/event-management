<?php


namespace Google\Service\SA360\Resource;

use Google\Service\SA360\GoogleAdsSearchads360V0ServicesSearchSearchAds360Request;
use Google\Service\SA360\GoogleAdsSearchads360V0ServicesSearchSearchAds360Response;


class CustomersSearchAds360 extends \Google\Service\Resource
{
  
  public function search($customerId, GoogleAdsSearchads360V0ServicesSearchSearchAds360Request $postBody, $optParams = [])
  {
    $params = ['customerId' => $customerId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], GoogleAdsSearchads360V0ServicesSearchSearchAds360Response::class);
  }
}


class_alias(CustomersSearchAds360::class, 'Google_Service_SA360_Resource_CustomersSearchAds360');
