<?php


namespace Google\Service\Chromewebstore\Resource;

use Google\Service\Chromewebstore\UploadItemPackageRequest;
use Google\Service\Chromewebstore\UploadItemPackageResponse;


class Media extends \Google\Service\Resource
{
  
  public function upload($name, UploadItemPackageRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('upload', [$params], UploadItemPackageResponse::class);
  }
}


class_alias(Media::class, 'Google_Service_Chromewebstore_Resource_Media');
