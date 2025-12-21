<?php


namespace Google\Service\VersionHistory\Resource;

use Google\Service\VersionHistory\ListReleasesResponse;


class PlatformsChannelsVersionsReleases extends \Google\Service\Resource
{
  
  public function listPlatformsChannelsVersionsReleases($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListReleasesResponse::class);
  }
}


class_alias(PlatformsChannelsVersionsReleases::class, 'Google_Service_VersionHistory_Resource_PlatformsChannelsVersionsReleases');
