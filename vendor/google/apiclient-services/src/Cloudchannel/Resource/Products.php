<?php


namespace Google\Service\Cloudchannel\Resource;

use Google\Service\Cloudchannel\GoogleCloudChannelV1ListProductsResponse;


class Products extends \Google\Service\Resource
{
  
  public function listProducts($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudChannelV1ListProductsResponse::class);
  }
}


class_alias(Products::class, 'Google_Service_Cloudchannel_Resource_Products');
