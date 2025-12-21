<?php


namespace Google\Service\WebRisk\Resource;

use Google\Service\WebRisk\GoogleCloudWebriskV1SearchUrisResponse;


class Uris extends \Google\Service\Resource
{
  
  public function search($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], GoogleCloudWebriskV1SearchUrisResponse::class);
  }
}


class_alias(Uris::class, 'Google_Service_WebRisk_Resource_Uris');
