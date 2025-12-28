<?php


namespace Google\Service\Analytics\Resource;

use Google\Service\Analytics\Segments;


class ManagementSegments extends \Google\Service\Resource
{
  
  public function listManagementSegments($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], Segments::class);
  }
}


class_alias(ManagementSegments::class, 'Google_Service_Analytics_Resource_ManagementSegments');
