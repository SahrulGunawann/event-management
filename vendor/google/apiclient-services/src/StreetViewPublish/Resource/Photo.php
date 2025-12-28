<?php


namespace Google\Service\StreetViewPublish\Resource;

use Google\Service\StreetViewPublish\Photo as PhotoModel;
use Google\Service\StreetViewPublish\StreetviewpublishEmpty;
use Google\Service\StreetViewPublish\UploadRef;


class Photo extends \Google\Service\Resource
{
  
  public function create(PhotoModel $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], PhotoModel::class);
  }
  
  public function delete($photoId, $optParams = [])
  {
    $params = ['photoId' => $photoId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], StreetviewpublishEmpty::class);
  }
  
  public function get($photoId, $optParams = [])
  {
    $params = ['photoId' => $photoId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PhotoModel::class);
  }
  
  public function startUpload(StreetviewpublishEmpty $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('startUpload', [$params], UploadRef::class);
  }
  
  public function update($id, PhotoModel $postBody, $optParams = [])
  {
    $params = ['id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], PhotoModel::class);
  }
}


class_alias(Photo::class, 'Google_Service_StreetViewPublish_Resource_Photo');
