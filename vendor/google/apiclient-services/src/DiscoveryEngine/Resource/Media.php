<?php


namespace Google\Service\DiscoveryEngine\Resource;

use Google\Service\DiscoveryEngine\GdataMedia;


class Media extends \Google\Service\Resource
{
  
  public function download($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('download', [$params], GdataMedia::class);
  }
}


class_alias(Media::class, 'Google_Service_DiscoveryEngine_Resource_Media');
