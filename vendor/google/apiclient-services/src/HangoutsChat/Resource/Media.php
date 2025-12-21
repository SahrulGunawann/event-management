<?php


namespace Google\Service\HangoutsChat\Resource;

use Google\Service\HangoutsChat\Media as MediaModel;
use Google\Service\HangoutsChat\UploadAttachmentRequest;
use Google\Service\HangoutsChat\UploadAttachmentResponse;


class Media extends \Google\Service\Resource
{
  
  public function download($resourceName, $optParams = [])
  {
    $params = ['resourceName' => $resourceName];
    $params = array_merge($params, $optParams);
    return $this->call('download', [$params], MediaModel::class);
  }
  
  public function upload($parent, UploadAttachmentRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('upload', [$params], UploadAttachmentResponse::class);
  }
}


class_alias(Media::class, 'Google_Service_HangoutsChat_Resource_Media');
