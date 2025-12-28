<?php


namespace Google\Service\Solar\Resource;

use Google\Service\Solar\HttpBody;


class GeoTiff extends \Google\Service\Resource
{
  
  public function get($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], HttpBody::class);
  }
}


class_alias(GeoTiff::class, 'Google_Service_Solar_Resource_GeoTiff');
