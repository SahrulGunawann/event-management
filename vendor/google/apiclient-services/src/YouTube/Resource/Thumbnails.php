<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\ThumbnailSetResponse;


class Thumbnails extends \Google\Service\Resource
{
  
  public function set($videoId, $optParams = [])
  {
    $params = ['videoId' => $videoId];
    $params = array_merge($params, $optParams);
    return $this->call('set', [$params], ThumbnailSetResponse::class);
  }
}


class_alias(Thumbnails::class, 'Google_Service_YouTube_Resource_Thumbnails');
