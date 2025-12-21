<?php


namespace Google\Service\WebRisk\Resource;

use Google\Service\WebRisk\GoogleCloudWebriskV1SearchHashesResponse;


class Hashes extends \Google\Service\Resource
{
  
  public function search($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], GoogleCloudWebriskV1SearchHashesResponse::class);
  }
}


class_alias(Hashes::class, 'Google_Service_WebRisk_Resource_Hashes');
