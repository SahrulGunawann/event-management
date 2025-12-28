<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\ConvertRegionPricesRequest;
use Google\Service\AndroidPublisher\ConvertRegionPricesResponse;


class Monetization extends \Google\Service\Resource
{
  
  public function convertRegionPrices($packageName, ConvertRegionPricesRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('convertRegionPrices', [$params], ConvertRegionPricesResponse::class);
  }
}


class_alias(Monetization::class, 'Google_Service_AndroidPublisher_Resource_Monetization');
