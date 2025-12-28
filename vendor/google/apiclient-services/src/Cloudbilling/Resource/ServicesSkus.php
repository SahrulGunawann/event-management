<?php


namespace Google\Service\Cloudbilling\Resource;

use Google\Service\Cloudbilling\ListSkusResponse;


class ServicesSkus extends \Google\Service\Resource
{
  
  public function listServicesSkus($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListSkusResponse::class);
  }
}


class_alias(ServicesSkus::class, 'Google_Service_Cloudbilling_Resource_ServicesSkus');
