<?php


namespace Google\Service\VersionHistory\Resource;

use Google\Service\VersionHistory\ListChannelsResponse;


class PlatformsChannels extends \Google\Service\Resource
{
  
  public function listPlatformsChannels($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListChannelsResponse::class);
  }
}


class_alias(PlatformsChannels::class, 'Google_Service_VersionHistory_Resource_PlatformsChannels');
