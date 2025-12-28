<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\VideoFormat;
use Google\Service\Dfareporting\VideoFormatsListResponse;


class VideoFormats extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], VideoFormat::class);
  }
  
  public function listVideoFormats($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], VideoFormatsListResponse::class);
  }
}


class_alias(VideoFormats::class, 'Google_Service_Dfareporting_Resource_VideoFormats');
