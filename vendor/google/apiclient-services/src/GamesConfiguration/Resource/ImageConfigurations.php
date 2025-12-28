<?php


namespace Google\Service\GamesConfiguration\Resource;

use Google\Service\GamesConfiguration\ImageConfiguration;


class ImageConfigurations extends \Google\Service\Resource
{
  
  public function upload($resourceId, $imageType, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'imageType' => $imageType];
    $params = array_merge($params, $optParams);
    return $this->call('upload', [$params], ImageConfiguration::class);
  }
}


class_alias(ImageConfigurations::class, 'Google_Service_GamesConfiguration_Resource_ImageConfigurations');
