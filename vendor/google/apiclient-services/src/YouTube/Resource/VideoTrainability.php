<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\VideoTrainability as VideoTrainabilityModel;


class VideoTrainability extends \Google\Service\Resource
{
  
  public function get($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], VideoTrainabilityModel::class);
  }
}


class_alias(VideoTrainability::class, 'Google_Service_YouTube_Resource_VideoTrainability');
