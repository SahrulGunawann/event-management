<?php


namespace Google\Service\Cloudchannel\Resource;

use Google\Service\Cloudchannel\GoogleCloudChannelV1ListSkusResponse;


class ProductsSkus extends \Google\Service\Resource
{
  
  public function listProductsSkus($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudChannelV1ListSkusResponse::class);
  }
}


class_alias(ProductsSkus::class, 'Google_Service_Cloudchannel_Resource_ProductsSkus');
