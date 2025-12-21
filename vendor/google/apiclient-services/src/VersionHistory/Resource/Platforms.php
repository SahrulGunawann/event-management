<?php


namespace Google\Service\VersionHistory\Resource;

use Google\Service\VersionHistory\ListPlatformsResponse;


class Platforms extends \Google\Service\Resource
{
  
  public function listPlatforms($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPlatformsResponse::class);
  }
}


class_alias(Platforms::class, 'Google_Service_VersionHistory_Resource_Platforms');
