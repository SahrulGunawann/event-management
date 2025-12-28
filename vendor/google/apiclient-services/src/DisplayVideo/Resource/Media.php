<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\GoogleBytestreamMedia;


class Media extends \Google\Service\Resource
{
  
  public function download($resourceName, $optParams = [])
  {
    $params = ['resourceName' => $resourceName];
    $params = array_merge($params, $optParams);
    return $this->call('download', [$params], GoogleBytestreamMedia::class);
  }
  
  public function upload($resourceName, GoogleBytestreamMedia $postBody, $optParams = [])
  {
    $params = ['resourceName' => $resourceName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('upload', [$params], GoogleBytestreamMedia::class);
  }
}


class_alias(Media::class, 'Google_Service_DisplayVideo_Resource_Media');
