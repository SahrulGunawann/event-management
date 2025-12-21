<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\VideoCategoryListResponse;


class VideoCategories extends \Google\Service\Resource
{
  
  public function listVideoCategories($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], VideoCategoryListResponse::class);
  }
}


class_alias(VideoCategories::class, 'Google_Service_YouTube_Resource_VideoCategories');
