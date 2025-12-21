<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleCloudApigeeV1ListHybridIssuersResponse;


class HybridIssuers extends \Google\Service\Resource
{
  
  public function listHybridIssuers($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApigeeV1ListHybridIssuersResponse::class);
  }
}


class_alias(HybridIssuers::class, 'Google_Service_Apigee_Resource_HybridIssuers');
