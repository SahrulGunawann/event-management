<?php


namespace Google\Service\CloudSearch\Resource;

use Google\Service\CloudSearch\Media as MediaModel;


class Media extends \Google\Service\Resource
{
  
  public function upload($resourceName, MediaModel $postBody, $optParams = [])
  {
    $params = ['resourceName' => $resourceName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('upload', [$params], MediaModel::class);
  }
}


class_alias(Media::class, 'Google_Service_CloudSearch_Resource_Media');
