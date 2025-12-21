<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\ImagesDeleteAllResponse;
use Google\Service\AndroidPublisher\ImagesListResponse;
use Google\Service\AndroidPublisher\ImagesUploadResponse;


class EditsImages extends \Google\Service\Resource
{
  
  public function delete($packageName, $editId, $language, $imageType, $imageId, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId, 'language' => $language, 'imageType' => $imageType, 'imageId' => $imageId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function deleteall($packageName, $editId, $language, $imageType, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId, 'language' => $language, 'imageType' => $imageType];
    $params = array_merge($params, $optParams);
    return $this->call('deleteall', [$params], ImagesDeleteAllResponse::class);
  }
  
  public function listEditsImages($packageName, $editId, $language, $imageType, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId, 'language' => $language, 'imageType' => $imageType];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ImagesListResponse::class);
  }
  
  public function upload($packageName, $editId, $language, $imageType, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'editId' => $editId, 'language' => $language, 'imageType' => $imageType];
    $params = array_merge($params, $optParams);
    return $this->call('upload', [$params], ImagesUploadResponse::class);
  }
}


class_alias(EditsImages::class, 'Google_Service_AndroidPublisher_Resource_EditsImages');
