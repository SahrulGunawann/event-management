<?php


namespace Google\Service\YouTubeReporting\Resource;

use Google\Service\YouTubeReporting\GdataMedia;


class Media extends \Google\Service\Resource
{
  
  public function download($resourceName, $optParams = [])
  {
    $params = ['resourceName' => $resourceName];
    $params = array_merge($params, $optParams);
    return $this->call('download', [$params], GdataMedia::class);
  }
}


class_alias(Media::class, 'Google_Service_YouTubeReporting_Resource_Media');
